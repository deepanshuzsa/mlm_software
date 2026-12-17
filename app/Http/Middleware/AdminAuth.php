<?php

namespace App\Http\Middleware;

use App\Models\Admin;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Symfony\Component\HttpFoundation\Response;

class AdminAuth
{
    public function handle(Request $request, Closure $next): Response
    {
        $isLoggedIn = $request->session()->get('ADMIN_LOGIN') === true;
        $adminId = $request->session()->get('ADMIN_ID');

        $validAdmin = $isLoggedIn && !empty($adminId);

        if ($validAdmin && Schema::hasTable('admins')) {
            $validAdmin = Admin::whereKey($adminId)->exists();
        }

        if (!$validAdmin) {
            $request->session()->forget(['ADMIN_LOGIN', 'ADMIN_ID']);

            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized admin access. Please sign in as an administrator.',
                ], 401);
            }

            return redirect()->guest('/admin')->with('loginmsg', 'Please login to access this page.');
        }

        return $next($request);
    }
}
