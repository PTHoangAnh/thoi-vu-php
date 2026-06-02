<?php

namespace App\Services;

class MailService
{
    private string $clientId;
    private string $clientSecret;
    private string $refreshToken;
    private string $senderEmail;

    public function __construct()
    {
        $this->clientId = (string)(getenv('CLIENT_ID') ?: '');
        $this->clientSecret = (string)(getenv('CLIENT_SECRET') ?: '');
        $this->refreshToken = (string)(getenv('REFRESH_TOKEN') ?: '');
        $this->senderEmail = (string)(getenv('SENDER_EMAIL') ?: '');
    }

    public function isConfigured(): bool
    {
        return $this->clientId !== ''
            && $this->clientSecret !== ''
            && $this->refreshToken !== ''
            && $this->senderEmail !== '';
    }

    public function sendPasswordReset(string $toEmail, string $toName, string $newPassword): bool
    {
        $token = $this->getAccessToken();
        if ($token === null) {
            return false;
        }

        $subject = 'Thông báo đặt lại mật khẩu';
        $body = "Xin chào {$toName},<br><br>" .
            "Hệ thống đã đặt lại mật khẩu của bạn. Mật khẩu mới là: <strong>{$newPassword}</strong><br>" .
            "Vui lòng đăng nhập và đổi mật khẩu ngay sau khi sử dụng.<br><br>" .
            'Trân trọng.';

        $rawMessage = $this->buildRawMessage($toEmail, $subject, $body, 'text/html; charset=UTF-8');

        $payload = json_encode(['raw' => $rawMessage]);
        if ($payload === false) {
            return false;
        }

        $ch = curl_init('https://gmail.googleapis.com/gmail/v1/users/me/messages/send');
        curl_setopt_array($ch, [
            CURLOPT_POST => true,
            CURLOPT_HTTPHEADER => [
                'Authorization: Bearer ' . $token,
                'Content-Type: application/json',
            ],
            CURLOPT_POSTFIELDS => $payload,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 15,
        ]);
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        return $response !== false && $httpCode >= 200 && $httpCode < 300;
    }

    private function buildRawMessage(string $toEmail, string $subject, string $body, string $contentType): string
    {
        $encodedSubject = $this->encodeHeader($subject);
        $headers = [
            'From: ' . $this->senderEmail,
            'To: ' . $toEmail,
            'Subject: ' . $encodedSubject,
            'MIME-Version: 1.0',
            'Content-Type: ' . $contentType,
        ];

        $raw = implode("\r\n", $headers) . "\r\n\r\n" . $body;
        return $this->base64UrlEncode($raw);
    }

    private function base64UrlEncode(string $data): string
    {
        return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
    }

    private function encodeHeader(string $value): string
    {
        $encoded = mb_encode_mimeheader($value, 'UTF-8', 'B', "\r\n");
        return $encoded !== false ? $encoded : $value;
    }

    private function getAccessToken(): ?string
    {
        $payload = http_build_query([
            'client_id' => $this->clientId,
            'client_secret' => $this->clientSecret,
            'refresh_token' => $this->refreshToken,
            'grant_type' => 'refresh_token',
        ]);

        $ch = curl_init('https://oauth2.googleapis.com/token');
        curl_setopt_array($ch, [
            CURLOPT_POST => true,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POSTFIELDS => $payload,
            CURLOPT_HTTPHEADER => ['Content-Type: application/x-www-form-urlencoded'],
            CURLOPT_TIMEOUT => 15,
        ]);
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($response === false || $httpCode < 200 || $httpCode >= 300) {
            return null;
        }

        $data = json_decode($response, true);
        if (!is_array($data) || empty($data['access_token'])) {
            return null;
        }

        return (string)$data['access_token'];
    }
}
