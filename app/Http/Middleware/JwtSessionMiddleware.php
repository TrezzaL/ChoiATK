<?php

namespace App\Http\Middleware;

use App\Models\User;
use App\Services\JwtService;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use Symfony\Component\HttpFoundation\Response;

class JwtSessionMiddleware
{
    public function __construct(private JwtService $jwt)
    {
    }

    /**
     * Sinkronkan autentikasi web dengan JWT Cookie (masa berlaku 24 jam):
     * - Jika JWT valid: otomatis login (tidak perlu login ulang selama 24 jam).
     * - Jika JWT tidak ada / sudah lewat 24 jam (expired): otomatis logout paksa.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $token = $request->cookie(JwtService::COOKIE_NAME);
        $payload = $this->jwt->verifyToken($token);

        if ($payload !== null) {
            $userId = (int) $payload['sub'];

            if (!Auth::check() || Auth::id() !== $userId) {
                $user = User::find($userId);
                if ($user) {
                    Auth::login($user, false);
                } else {
                    Auth::logout();
                    Cookie::queue($this->jwt->forgetCookie());
                }
            }
        } else {
            // Token tidak ada atau sudah expired > 24 jam: reset sesi login
            if (Auth::check()) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();
            }

            if ($token !== null) {
                Cookie::queue($this->jwt->forgetCookie());
            }
        }

        return $next($request);
    }
}
