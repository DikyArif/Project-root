<?php

namespace App\Support;

use App\Models\User;
use Illuminate\Http\Request;

class JwtToken
{
    public function issue(User $user): string
    {
        $header = $this->encode(['alg' => 'HS256', 'typ' => 'JWT']);
        $payload = $this->encode([
            'sub' => $user->id,
            'role' => $user->role,
            'iat' => time(),
            'exp' => time() + (8 * 60 * 60),
        ]);

        $signature = $this->sign($header, $payload);

        return "{$header}.{$payload}.{$signature}";
    }

    public function userFromRequest(Request $request): ?User
    {
        $token = $request->bearerToken();
        if (!$token) {
            return null;
        }

        $claims = $this->verify($token);
        if (!$claims || empty($claims['sub'])) {
            return null;
        }

        return User::find($claims['sub']);
    }

    public function verify(string $token): ?array
    {
        $segments = explode('.', $token);
        if (count($segments) !== 3) {
            return null;
        }

        [$header, $payload, $signature] = $segments;
        if (!hash_equals($this->sign($header, $payload), $signature)) {
            return null;
        }

        $claims = json_decode($this->decode($payload), true);
        if (!is_array($claims) || ($claims['exp'] ?? 0) < time()) {
            return null;
        }

        return $claims;
    }

    private function sign(string $header, string $payload): string
    {
        return $this->encode(hash_hmac('sha256', "{$header}.{$payload}", config('app.key'), true));
    }

    private function encode(string|array $value): string
    {
        $rawValue = is_array($value) ? json_encode($value) : $value;

        return rtrim(strtr(base64_encode($rawValue), '+/', '-_'), '=');
    }

    private function decode(string $value): string
    {
        return base64_decode(strtr($value, '-_', '+/')) ?: '';
    }
}
