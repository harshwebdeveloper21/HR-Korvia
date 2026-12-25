<?php

namespace App\Services;

use CodeIgniter\HTTP\Exceptions\HTTPException;
use Config\Helpline;
use JsonException;

/**
 * Fetches dynamic Helpline Support and HRMS Legal Policies from Admin Products API
 * with caching and config/helpline.php fallback.
 */
class AdminProductPortalService
{
    private ?Helpline $helplineConfig = null;
    private string $apiUrl = '';
    private int $productId = 5;
    private int $cacheSeconds = 300;

    /** @var array<string, string> */
    private array $defaults = [
        'helpline_number'      => '+91 79846 34531',
        'whatsapp_support'     => '+91 79846 34531',
        'support_email'        => 'info@fableadtechnolabs.com',
        'monday_friday_timing' => '10:00 AM – 6:00 PM',
        'saturday_timing'      => '10:00 AM – 1:00 PM',
        'sunday_timing'        => 'Closed',
        'helpline_active'      => '1',
    ];

    public function __construct()
    {
        $cfg = config('Helpline');
        if (!$cfg instanceof Helpline) {
            if (!class_exists(Helpline::class, false) && defined('APPPATH') && is_file(APPPATH . 'Config/Helpline.php')) {
                require_once APPPATH . 'Config/Helpline.php';
            }
            if (class_exists(Helpline::class)) {
                $cfg = new Helpline();
            }
        }

        if ($cfg instanceof Helpline) {
            $this->helplineConfig = $cfg;
            $this->apiUrl = rtrim((string) ($cfg->apiUrl ?? env('ADMIN_PRODUCTS_API_URL', '')), '/');
            $this->productId = max(1, (int) ($cfg->productId ?? env('ADMIN_PRODUCT_ID', 5)));
            $this->cacheSeconds = max(60, (int) ($cfg->cacheSeconds ?? $cfg->cacheTtl ?? env('HELPLINE_CACHE_SECONDS', 300)));
            if (!empty($cfg->defaults) && is_array($cfg->defaults)) {
                $this->defaults = array_merge($this->defaults, $cfg->defaults);
            }
        } else {
            $this->apiUrl = rtrim((string) env('ADMIN_PRODUCTS_API_URL', ''), '/');
            $this->productId = max(1, (int) env('ADMIN_PRODUCT_ID', 5));
            $this->cacheSeconds = max(60, (int) env('HELPLINE_CACHE_SECONDS', 300));
        }
    }

    /**
     * Resolves Admin Products API base URL using ADMIN_PRODUCTS_API_URL,
     * TENANT_API_URL (stripping trailing /tenant), or host-aware fallback.
     */
    public function getAdminApiUrl(): string
    {
        $configured = rtrim($this->apiUrl, '/');
        if ($configured !== '') {
            return $configured;
        }

        $tenantUrl = rtrim((string) env('TENANT_API_URL', ''), '/');
        if ($tenantUrl !== '') {
            $stripped = (string) preg_replace('#/tenant/?$#i', '', $tenantUrl);
            if ($stripped !== '') {
                return rtrim($stripped, '/');
            }
        }

        $host = strtolower((string) ($_SERVER['HTTP_HOST'] ?? ''));
        if (str_contains($host, 'localhost') || str_contains($host, '127.0.0.1')) {
            return 'http://127.0.0.1:8000/api';
        }

        return 'https://admin-products.fableadtech.com/services/public/api';
    }

    public function getProductId(): int
    {
        return $this->productId;
    }

    /**
     * Returns customer helpline & support metadata.
     *
     * @return array<string, string>
     */
    public function getHelpline(bool $fresh = false): array
    {
        $cache = \Config\Services::cache();
        $cacheKey = 'admin_portal_helpline_data';
        $staleKey = 'admin_portal_helpline_stale';

        if (!$fresh) {
            $cached = $cache->get($cacheKey);
            if (is_array($cached) && !empty($cached)) {
                return array_merge($this->defaults, $cached);
            }
        }

        $body = $this->fetchJson('/helpline', [], 3);
        if (is_array($body) && !empty($body['success']) && is_array($body['data'] ?? null)) {
            $data = array_merge($this->defaults, $body['data']);
            $cache->save($cacheKey, $data, $this->cacheSeconds);
            $cache->save($staleKey, $data, 86400);
            return $data;
        }

        $stale = $cache->get($staleKey);
        if (is_array($stale) && !empty($stale)) {
            return array_merge($this->defaults, $stale);
        }

        return $this->defaults;
    }

    /**
     * Returns HRMS (product_id=5) legal policy HTML sections.
     *
     * @return array<string, mixed>
     */
    public function getLegalPolicies(bool $fresh = false): array
    {
        $productId = $this->getProductId();
        $cache = \Config\Services::cache();
        $cacheKey = 'admin_portal_legal_policies_p' . $productId;
        $staleKey = 'admin_portal_legal_policies_stale_p' . $productId;

        if (!$fresh) {
            $cached = $cache->get($cacheKey);
            if (is_array($cached) && !empty($cached['data'])) {
                return $cached;
            }
        }

        $body = $this->fetchJson('/legal-policies', ['product_id' => $productId], 5);
        if (is_array($body) && !empty($body['success']) && is_array($body['data'] ?? null)) {
            $result = [
                'success'    => true,
                'product_id' => (int) ($body['product_id'] ?? $productId),
                'data'       => [
                    'terms_and_conditions'       => (string) ($body['data']['terms_and_conditions'] ?? ''),
                    'privacy_policy'             => (string) ($body['data']['privacy_policy'] ?? ''),
                    'refund_cancellation_policy' => (string) ($body['data']['refund_cancellation_policy'] ?? ''),
                ],
            ];
            $cache->save($cacheKey, $result, $this->cacheSeconds);
            $cache->save($staleKey, $result, 86400);
            return $result;
        }

        $stale = $cache->get($staleKey);
        if (is_array($stale) && !empty($stale['data'])) {
            return $stale;
        }

        $helpline = $this->getHelpline();
        $email = htmlspecialchars($helpline['support_email'] ?? 'info@fableadtechnolabs.com', ENT_QUOTES, 'UTF-8');
        $phone = htmlspecialchars($helpline['helpline_number'] ?? '+91 79846 34531', ENT_QUOTES, 'UTF-8');
        $fallbackHtml = '<p>Unable to load policy details right now. Please contact support at '
            . '<a href="mailto:' . $email . '">' . $email . '</a> or '
            . '<a href="tel:' . preg_replace('/[^+\d]/', '', $phone) . '">' . $phone . '</a>.</p>';

        return [
            'success'    => false,
            'product_id' => $productId,
            'data'       => [
                'terms_and_conditions'       => '<h2>Terms &amp; Conditions — Fablead HRMS</h2>' . $fallbackHtml,
                'privacy_policy'             => '<h2>Privacy Policy — Fablead HRMS</h2>' . $fallbackHtml,
                'refund_cancellation_policy' => '<h2>No Refund &amp; Cancellation Policy — Fablead HRMS</h2>' . $fallbackHtml,
            ],
        ];
    }

    /**
     * Performs a short-timeout GET JSON request to Admin Products API.
     */
    private function fetchJson(string $path, array $query = [], int $timeout = 4): ?array
    {
        $url = $this->getAdminApiUrl() . $path;

        try {
            $response = \Config\Services::curlrequest()->request('GET', $url, [
                'headers'     => ['Accept' => 'application/json'],
                'query'       => $query,
                'timeout'     => $timeout,
                'http_errors' => false,
            ]);
        } catch (HTTPException $exception) {
            log_message('warning', 'AdminProductPortalService request failed: ' . $exception->getMessage(), [
                'url' => $url,
            ]);
            return null;
        } catch (\Throwable $exception) {
            log_message('warning', 'AdminProductPortalService error: ' . $exception->getMessage(), [
                'url' => $url,
            ]);
            return null;
        }

        if ($response->getStatusCode() >= 400) {
            return null;
        }

        try {
            $decoded = json_decode($response->getBody(), true, 512, JSON_THROW_ON_ERROR);
            return is_array($decoded) ? $decoded : null;
        } catch (JsonException $exception) {
            return null;
        }
    }
}
