<?php

namespace App\Http\Middleware;

use App\Models\Kurir;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AksesKurirApi
{
    public function handle(Request $request, Closure $next): Response
    {
        $kurir = $request->user();

        if (!$kurir instanceof Kurir || !$kurir->aktif) {
            return response()->json(['message' => 'Akun kurir nonaktif. Hubungi Admin.'], 403);
        }

        if ($kurir->wajib_ganti_password) {
            return response()->json([
                'message' => 'Anda wajib mengganti password terlebih dahulu.',
                'wajib_ganti_password' => true,
            ], 403);
        }

        return $next($request);
    }
}