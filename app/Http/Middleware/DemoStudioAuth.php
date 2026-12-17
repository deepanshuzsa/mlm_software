<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class DemoStudioAuth
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->session()->get('DEMO_STUDIO_AUTHORIZED') !== true) {
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Demo Studio session is locked. Unlock with your password first.',
                ], 401);
            }

            return redirect()->route('demo-studio.index');
        }

        return $next($request);
    }
}
