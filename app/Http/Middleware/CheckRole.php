<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\Role;

class CheckRole
{
    public function handle(Request $request, Closure $next, string $role): Response
    {
        \Log::info('Request Details', [
            'path' => $request->path(),
            'method' => $request->method(),
            'all_params' => $request->all(),
            'route' => $request->route()->getName(),
            'intended_url' => $request->url()
        ]);

        if (!$request->user()) {
            return redirect()->route('auth.login')
                           ->with('error', 'Silakan login terlebih dahulu.');
        }

        $userRole = Role::find($request->user()->role_id);
        
        \Log::info('User Role Check', [
            'user_id' => $request->user()->id,
            'role_id' => $request->user()->role_id,
            'user_role' => $userRole ? $userRole->slug : null,
            'required_role' => $role,
            'current_url' => $request->url(),
            'previous_url' => $request->header('referer'),
            'route_name' => $request->route()->getName()
        ]);
        
        if (!$userRole) {
            return redirect()->route('auth.login')
                           ->with('error', 'Akun Anda belum memiliki role.');
        }

        // Jika role tidak sesuai, redirect ke halaman yang sesuai
        if ($userRole->slug !== $role) {
            \Log::warning('Role Mismatch', [
                'user_role' => $userRole->slug,
                'required_role' => $role,
                'path' => $request->path(),
                'intended_url' => $request->url()
            ]);

            // Jika mencoba akses profile, redirect ke profile yang sesuai
            if (str_contains($request->path(), 'profile')) {
                if ($userRole->slug === 'teacher') {
                    return redirect()->route('jurnal.teacher.profile.show');
                } else {
                    return redirect()->route('jurnal.student.profile.show');
                }
            }

            // Jika bukan profile, redirect ke dashboard
            if ($userRole->slug === 'teacher') {
                return redirect()->route('jurnal.teacher.dashboard')
                               ->with('error', 'Anda tidak memiliki akses ke halaman tersebut.');
            } else {
                return redirect()->route('jurnal.student.dashboard')
                               ->with('error', 'Anda tidak memiliki akses ke halaman tersebut.');
            }
        }

        return $next($request);
    }
}
