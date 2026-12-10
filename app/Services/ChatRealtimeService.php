<?php

namespace App\Services;

class ChatRealtimeService
{
    private string $httpBaseUrl;
    private string $internalSecret;

    public function __construct()
    {
        $port = (int) (env('CHAT_WS_PORT') ?: getenv('CHAT_WS_PORT') ?: 3001);
        $this->httpBaseUrl = "http://127.0.0.1:{$port}";
        $this->internalSecret = trim((string) (env('CHAT_WS_SECRET') ?: getenv('CHAT_WS_SECRET') ?: 'korvia-chat-internal-2026'));
    }

    /**
     * Broadcast an event to connected WebSocket clients (fails silently if WS server is offline).
     */
    public function broadcast(string $event, int $conversationId, array $targetUserIds, array $payload = []): void
    {
        if (empty($targetUserIds)) {
            return;
        }

        $body = json_encode([
            'event'           => $event,
            'conversation_id' => $conversationId,
            'target_user_ids' => array_values(array_unique(array_map('intval', $targetUserIds))),
            'payload'         => $payload,
        ]);

        if ($body === false) {
            return;
        }

        try {
            if (function_exists('curl_init')) {
                $ch = curl_init($this->httpBaseUrl . '/internal/broadcast');
                curl_setopt_array($ch, [
                    CURLOPT_POST           => true,
                    CURLOPT_POSTFIELDS     => $body,
                    CURLOPT_RETURNTRANSFER => true,
                    CURLOPT_CONNECTTIMEOUT_MS => 150,
                    CURLOPT_TIMEOUT_MS     => 250,
                    CURLOPT_HTTPHEADER     => [
                        'Content-Type: application/json',
                        'x-chat-secret: ' . $this->internalSecret,
                    ],
                ]);
                @curl_exec($ch);
                curl_close($ch);
            } else {
                $ctx = stream_context_create([
                    'http' => [
                        'method'        => 'POST',
                        'header'        => "Content-Type: application/json\r\nx-chat-secret: {$this->internalSecret}\r\n",
                        'content'       => $body,
                        'timeout'       => 0.25,
                        'ignore_errors' => true,
                    ],
                ]);
                @file_get_contents($this->httpBaseUrl . '/internal/broadcast', false, $ctx);
            }
        } catch (\Throwable $e) {
            // Non-fatal fallback: polling will still pick up the event cleanly
        }
    }

    /**
     * Trigger push notification to unmuted recipients cleanly.
     */
    public function pushMessageNotifications(
        int $conversationId,
        int $senderId,
        string $senderName,
        string $conversationName,
        string $conversationType,
        string $previewBody,
        ?int $messageId = null,
        ?string $timeStr = null
    ): void {
        try {
            $db = \Config\Database::connect();
            $rows = $db->table('conversation_members cm')
                ->select('cm.employee_id')
                ->join('users u', 'u.id = cm.employee_id', 'inner')
                ->where('cm.conversation_id', $conversationId)
                ->where('cm.left_at IS NULL', null, false)
                ->where('cm.is_muted', 0)
                ->where('cm.employee_id !=', $senderId)
                ->where('u.is_deleted', 0)
                ->get()
                ->getResultArray();

            if (empty($rows)) {
                return;
            }

            helper('company');
            $recipientIds = array_map(static fn ($r) => (int) $r['employee_id'], $rows);
            $timeLabel = $timeStr ?: formatChatDisplayTime(date('Y-m-d H:i:s'));
            $title = ($conversationType === 'direct')
                ? ("New Message - " . $senderName)
                : ($conversationName ?: 'Group Chat');
            $snippet = mb_strimwidth($previewBody, 0, 110, '...');
            $body = ($conversationType === 'direct')
                ? "{$snippet} at {$timeLabel}"
                : "{$senderName}: {$snippet} at {$timeLabel}";
            $tag = $messageId ? ('korvia-chat-msg-' . $messageId) : ('korvia-chat-conv-' . $conversationId);
            $iconUrl = base_url(env('ImagePath') . 'assets/images/fab_fav_icon.png');

            $push = new PushNotificationService();
            $push->notifyUserIds($recipientIds, $title, $body, [
                'type'            => 'chat_message',
                'conversation_id' => $conversationId,
                'message_id'      => $messageId,
                'tag'             => $tag,
                'icon'            => $iconUrl,
                'badge'           => $iconUrl,
                'url'             => base_url('chat?conversation=' . $conversationId),
            ]);
        } catch (\Throwable $e) {
            log_message('warning', 'Chat push notification skipped: ' . $e->getMessage());
        }
    }
}
