<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Cookie;
use Symfony\Component\HttpFoundation\Cookie as SymfonyCookie;

class JwtService
{
    public const COOKIE_NAME = 'rizal_jwt';
    public const TTL_SECONDS = 86400; // 24 jam
    public const TTL_MINUTES = 1440;  // 24 jam

    private function secret(): string
    {
        $secret = (string) env('JWT_SECRET', config('app.key'));

        if (str_starts_with($secret, 'base64:')) {
            $decoded = base64_decode(substr($secret, 7), true);
            if ($decoded !== false) {
                return $decoded;
            }
        }

        return $secret;
    }

    private function base64UrlEncode(string $data): string
    {
        return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
    }

    private function base64UrlDecode(string $data): string|false
    {
        $remainder = strlen($data) % 4;
        if ($remainder) {
            $data .= str_repeat('=', 4 - $remainder);
        }

        return base64_decode(strtr($data, '-_', '+/'), true);
    }

    /**
     * Buat token JWT HS256 dengan masa berlaku tepat 24 jam.
     */
    public function issueToken(User $user, ?int $ttlSeconds = null): string
    {
        $now = time();
        $exp = $now + ($ttlSeconds ?? self::TTL_SECONDS);

        $header = [
            'alg' => 'HS256',
            'typ' => 'JWT',
        ];

        $payload = [
            'iss'   => config('app.url', 'rizalcell'),
            'sub'   => $user->id,
            'email' => $user->email,
            'role'  => $user->role,
            'iat'   => $now,
            'exp'   => $exp,
        ];

        $headerEncoded  = $this->base64UrlEncode(json_encode($header, JSON_UNESCAPED_SLASHES));
        $payloadEncoded = $this->base64UrlEncode(json_encode($payload, JSON_UNESCAPED_SLASHES));

        $signature = hash_hmac('sha256', "{$headerEncoded}.{$payloadEncoded}", $this->secret(), true);
        $signatureEncoded = $this->base64UrlEncode($signature);

        return "{$headerEncoded}.{$payloadEncoded}.{$signatureEncoded}";
    }

    /**
     * Verifikasi signature HS256 & masa berlaku exp. Kembalikan payload jika valid, null jika tidak valid / expired.
     */
    public function verifyToken(?string $token): ?array
    {
        if (!$token || substr_count($token, '.') !== 2) {
            return null;
        }

        [$headerEncoded, $payloadEncoded, $signatureEncoded] = explode('.', $token);

        $expectedSig = $this->base64UrlEncode(
            hash_hmac('sha256', "{$headerEncoded}.{$payloadEncoded}", $this->secret(), true)
        );

        if (!hash_equals($expectedSig, $signatureEncoded)) {
            return null;
        }

        $headerJson  = $this->base64UrlDecode($headerEncoded);
        $payloadJson = $this->base64UrlDecode($payloadEncoded);

        if ($headerJson === false || $payloadJson === false) {
            return null;
        }

        $header  = json_decode($headerJson, true);
        $payload = json_decode($payloadJson, true);

        if (!is_array($header) || !is_array($payload)) {
            return null;
        }

        if (($header['alg'] ?? null) !== 'HS256') {
            return null;
        }

        if (empty($payload['sub']) || empty($payload['exp'])) {
            return null;
        }

        // Cek expired (hard limit 24 jam)
        if ((int) $payload['exp'] <= time()) {
            return null;
        }

        return $payload;
    }

    /**
     * Buat HttpOnly cookie JWT berlaku tepat 24 jam.
     */
    public function makeCookie(User $user): SymfonyCookie
    {
        $token = $this->issueToken($user);
        $secure = request()->isSecure() || app()->environment('production');

        return Cookie::make(
            self::COOKIE_NAME,
            $token,
            self::TTL_MINUTES,
            '/',
            null,
            $secure,
            true,  // HttpOnly (aman dari XSS)
            false,
            'lax'
        );
    }

    /**
     * Hapus cookie JWT saat logout atau saat token expired.
     */
    public function forgetCookie(): SymfonyCookie
    {
        return Cookie::forget(self::COOKIE_NAME, '/');
    }
}
