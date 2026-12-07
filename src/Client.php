<?php

namespace SautiPro;

/**
 * Sauti Pro API client.
 *
 *   $sp = new \SautiPro\Client('SP-your-key');
 *   $sp->sms('254712345678', 'Your order has shipped', ['sender_id' => 'ACMEFOODS']);
 */
class Client
{
    public const VERSION = '1.0.0';

    private string $baseUrl;

    public function __construct(
        private string $apiKey,
        ?string $baseUrl = null,
        private int $timeout = 30,
    ) {
        $this->baseUrl = rtrim($baseUrl ?: 'https://api.sautipro.co.ke', '/');
    }

    // ---- SMS -------------------------------------------------------------------------------------------------------

    /** Options: sender_id, send_at (ISO date, up to 90 days ahead), dry_run (price it without sending). */
    public function sms(string $to, string $message, array $options = []): array
    {
        return $this->post('/api/sms/send', ['to' => $to, 'message' => $message] + $options);
    }

    public function smsList(array $query = []): array
    {
        return $this->get('/api/sms/list', $query);
    }

    // ---- WhatsApp --------------------------------------------------------------------------------------------------

    /** Options: send_at, dry_run. Messages are queued and paced to keep the number safe. */
    public function whatsapp(string $sessionId, string $to, string $message, array $options = []): array
    {
        return $this->post('/api/whatsapp/send', ['session_id' => $sessionId, 'to' => $to, 'message' => $message] + $options);
    }

    /** $type: image, video, audio or document. Options: caption, filename. */
    public function whatsappMedia(string $sessionId, string $to, string $type, string $url, array $options = []): array
    {
        return $this->post('/api/whatsapp/send-media', ['session_id' => $sessionId, 'to' => $to, 'type' => $type, 'url' => $url] + $options);
    }

    /** WhatsApp first, SMS if WhatsApp can't. Options: sender_id, whatsapp_session_id. */
    public function notify(string $to, string $message, array $options = []): array
    {
        return $this->post('/api/notifications/send', ['to' => $to, 'message' => $message] + $options);
    }

    // ---- One-time codes --------------------------------------------------------------------------------------------

    /** Options: channel (auto|whatsapp|sms|voice), length, expiry_minutes, message, sender_id, session_id, reference. */
    public function sendOtp(string $to, array $options = []): array
    {
        return $this->post('/api/otp/send', ['to' => $to] + $options);
    }

    /** Pass the otp_id from sendOtp(), or the phone number. Returns ['verified' => true, ...] or throws. */
    public function verifyOtp(string $otpIdOrPhone, string $code): array
    {
        $key = str_starts_with(strtoupper($otpIdOrPhone), 'OTP') ? 'otp_id' : 'to';

        return $this->post('/api/otp/verify', [$key => $otpIdOrPhone, 'code' => $code]);
    }

    /** Like verifyOtp(), but answers true/false instead of throwing for a wrong or expired code. */
    public function checkOtp(string $otpIdOrPhone, string $code): bool
    {
        try {
            return (bool) ($this->verifyOtp($otpIdOrPhone, $code)['verified'] ?? false);
        } catch (SautiProException $e) {
            if ($e->errorCode !== null && str_starts_with($e->errorCode, 'otp_')) {
                return false;
            }
            throw $e;
        }
    }

    // ---- Scheduled -------------------------------------------------------------------------------------------------

    public function scheduled(array $query = []): array
    {
        return $this->get('/api/scheduled/list', $query);
    }

    public function cancelScheduled(string $scheduledId): array
    {
        return $this->post('/api/scheduled/cancel/' . rawurlencode($scheduledId));
    }

    // ---- Account ---------------------------------------------------------------------------------------------------

    public function balance(): array
    {
        return $this->get('/api/account/balance');
    }

    public function account(): array
    {
        return $this->get('/api/account/details');
    }

    // ---- Anything else ---------------------------------------------------------------------------------------------

    public function get(string $path, array $query = []): array
    {
        return $this->request('GET', $path . ($query ? '?' . http_build_query($query) : ''));
    }

    public function post(string $path, array $body = []): array
    {
        return $this->request('POST', $path, $body);
    }

    public function request(string $method, string $path, ?array $body = null): array
    {
        $ch = curl_init($this->baseUrl . '/' . ltrim($path, '/'));
        curl_setopt_array($ch, [
            CURLOPT_CUSTOMREQUEST => $method,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => $this->timeout,
            CURLOPT_HTTPHEADER => [
                'X-API-Key: ' . $this->apiKey,
                'Accept: application/json',
                'Content-Type: application/json',
                'User-Agent: sautipro-php/' . self::VERSION,
            ],
        ]);
        if ($body !== null && $method !== 'GET') {
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($body, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
        }

        $raw = curl_exec($ch);
        $status = (int) curl_getinfo($ch, CURLINFO_RESPONSE_CODE);
        $err = curl_error($ch);
        curl_close($ch);

        if ($raw === false) {
            throw new SautiProException('Could not reach Sauti Pro: ' . $err);
        }
        $json = json_decode((string) $raw, true);
        if (!is_array($json)) {
            throw new SautiProException("Unexpected response (HTTP {$status})", $status);
        }
        if ($status >= 400 || ($json['success'] ?? true) === false) {
            $message = $json['error'] ?? $json['message'] ?? "Request failed (HTTP {$status})";
            throw new SautiProException(is_string($message) ? $message : json_encode($message), $status, $json['status'] ?? null, $json);
        }

        return $json;
    }
}
