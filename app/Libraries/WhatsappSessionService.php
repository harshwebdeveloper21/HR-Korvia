<?php

namespace App\Libraries;

/**
 * HTTP / UNIX-socket bridge client for the local Baileys Personal WhatsApp server
 * (whatsapp-session-server). Mirrors CRM's WhatsappSessionService in CodeIgniter 4.
 */
class WhatsappSessionService
{
    private string $baseUrl;
    private string $secretKey;
    private int $messageTimeout;
    private string $socketPath;

    public function __construct()
    {
        $this->baseUrl        = rtrim((string) (env('WHATSAPP_SESSION_URL') ?: 'http://127.0.0.1:3004'), '/');
        $this->secretKey      = trim((string) (env('WHATSAPP_SESSION_SECRET') ?? ''));
        $timeout              = (int) (env('WHATSAPP_TIMEOUT') ?? 5);
        $this->messageTimeout = max(2, min(15, $timeout > 0 ? $timeout : 5));
        $this->socketPath     = trim((string) (env('WHATSAPP_SESSION_SOCKET') ?? ''));
    }

    public function hasSecret(): bool
    {
        return $this->secretKey !== '';
    }

    private function resolveSocketPath(): ?string
    {
        if (DIRECTORY_SEPARATOR === '\\') {
            return null;
        }
        $candidates = array_filter([
            $this->socketPath,
            '/tmp/korvia_hr_wa_session.sock',
            rtrim(ROOTPATH, DIRECTORY_SEPARATOR) . '/whatsapp-session-server/whatsapp.sock',
        ]);
        foreach ($candidates as $path) {
            if (strlen($path) < 100 && file_exists($path)) {
                return $path;
            }
        }
        return null;
    }

    private function request(string $method, string $endpoint, array $data = [], ?int $timeout = null): array
    {
        if (!function_exists('curl_init')) {
            return ['ok' => false, 'http_code' => 0, 'data' => null, 'raw' => null, 'error' => 'PHP cURL extension is missing.'];
        }

        $timeoutSec = $timeout ?? $this->messageTimeout;
        $socketPath = $this->resolveSocketPath();

        if ($socketPath !== null) {
            $res = $this->execCurl($method, 'http://localhost' . $endpoint, $data, $timeoutSec, $socketPath);
            if ($res['ok'] || $res['http_code'] > 0) {
                return $res;
            }
        }

        return $this->execCurl($method, $this->baseUrl . $endpoint, $data, $timeoutSec, null);
    }

    private function execCurl(string $method, string $url, array $data, int $timeoutSec, ?string $unixSocket): array
    {
        $ch      = curl_init($url);
        $methodU = strtoupper($method);
        $headers = [
            'Accept: application/json',
        ];
        if ($this->secretKey !== '') {
            $headers[] = 'x-session-secret: ' . $this->secretKey;
        }

        $opts = [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CONNECTTIMEOUT => 2,
            CURLOPT_TIMEOUT        => $timeoutSec,
            CURLOPT_CUSTOMREQUEST  => $methodU,
            CURLOPT_PROXY          => '',
        ];

        if ($unixSocket !== null && defined('CURLOPT_UNIX_SOCKET_PATH')) {
            $opts[CURLOPT_UNIX_SOCKET_PATH] = $unixSocket;
        }

        if (in_array($methodU, ['POST', 'PUT'], true)) {
            $headers[]                = 'Content-Type: application/json';
            $opts[CURLOPT_POSTFIELDS] = json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        }

        $opts[CURLOPT_HTTPHEADER] = $headers;
        curl_setopt_array($ch, $opts);

        $raw      = curl_exec($ch);
        $curlErr  = curl_error($ch);
        $httpCode = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($raw === false || $curlErr !== '') {
            return [
                'ok'        => false,
                'http_code' => $httpCode,
                'data'      => null,
                'raw'       => null,
                'error'     => $curlErr ?: 'WhatsApp bridge unreachable',
            ];
        }

        $decoded = json_decode((string) $raw, true);
        $ok      = ($httpCode >= 200 && $httpCode < 300);

        return [
            'ok'        => $ok,
            'http_code' => $httpCode,
            'data'      => is_array($decoded) ? $decoded : null,
            'raw'       => (string) $raw,
            'error'     => is_array($decoded) ? (string) ($decoded['message'] ?? $decoded['error'] ?? '') : '',
        ];
    }

    public function health(): array
    {
        $res = $this->request('GET', '/health', [], 3);
        if ($res['ok'] && is_array($res['data']) && ($res['data']['status'] ?? '') === 'ok') {
            return [
                'online'            => true,
                'uptime'            => $res['data']['uptime'] ?? 0,
                'active_sessions'   => $res['data']['active_sessions'] ?? 0,
                'secret_configured' => !empty($res['data']['secret_configured']),
            ];
        }
        return ['online' => false, 'error' => $res['error'] ?: 'Offline'];
    }

    public function initSession(string $sessionId): array
    {
        $res = $this->request('POST', '/sessions/init', ['session_id' => $sessionId], 12);
        if ($res['ok'] && is_array($res['data'])) {
            return ['success' => true, ...$res['data']];
        }
        return [
            'success' => false,
            'status'  => 'error',
            'message' => $res['error'] ?: 'Failed to start QR session on bridge.',
        ];
    }

    public function getSessionStatus(string $sessionId): array
    {
        $res = $this->request('GET', '/sessions/' . rawurlencode($sessionId) . '/status', [], 4);
        if ($res['ok'] && is_array($res['data'])) {
            return ['success' => true, ...$res['data']];
        }
        return [
            'success'      => false,
            'is_connected' => false,
            'status'       => 'disconnected',
            'message'      => $res['error'] ?: 'Could not read WhatsApp status.',
        ];
    }

    public function deleteSession(string $sessionId): array
    {
        $res = $this->request('DELETE', '/sessions/' . rawurlencode($sessionId), [], 5);
        return [
            'success' => $res['ok'],
            'message' => ($res['data']['message'] ?? '') ?: ($res['error'] ?: 'Disconnected.'),
        ];
    }

    public function sendMessage(string $sessionId, string $toPhone, string $text): array
    {
        $res = $this->request('POST', '/sessions/' . rawurlencode($sessionId) . '/send-message', [
            'to'   => preg_replace('/\D+/', '', $toPhone),
            'text' => $text,
        ], $this->messageTimeout);

        if ($res['ok'] && !empty($res['data']['status'])) {
            return [
                'success'      => true,
                'message_id'   => $res['data']['message_id'] ?? null,
                'from'         => $res['data']['from'] ?? null,
                'raw_response' => $res['raw'],
            ];
        }

        return [
            'success'      => false,
            'raw_response' => $res['raw'],
            'message'      => $res['error'] ?: ('Bridge HTTP ' . $res['http_code']),
        ];
    }
}
