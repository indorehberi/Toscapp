<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RedirectByRole
{
    public function handle(Request $request, Closure $next): Response
    {
        // Jika belum login, lanjutkan
        if (!auth()->check()) {
            return $next($request);
        }
        
        $user = auth()->user();
        $currentPath = $request->path();
        
        // List dashboard untuk setiap role
        $roleDashboards = [
            'admin' => 'admin/dashboard',
            'guru' => 'guru/dashboard',
            'siswa' => 'siswa/dashboard'
        ];
        
        // Jika user mengakses "/dashboard", redirect ke dashboard sesuai role
        if ($currentPath === 'dashboard') {
            return redirect('/' . $roleDashboards[$user->role]);
        }
        
        // Jika user ADMIN mencoba akses dashboard GURU/SISWA, redirect ke admin dashboard
        if ($user->role === 'admin') {
            if (in_array($currentPath, ['guru/dashboard', 'siswa/dashboard'])) {
                return redirect('/admin/dashboard');
            }
        }
        
        // Jika user GURU mencoba akses dashboard ADMIN/SISWA, redirect ke guru dashboard
        if ($user->role === 'guru') {
            if (in_array($currentPath, ['admin/dashboard', 'siswa/dashboard'])) {
                return redirect('/guru/dashboard');
            }
        }
        
        // Jika user SISWA mencoba akses dashboard ADMIN/GURU, redirect ke siswa dashboard
        if ($user->role === 'siswa') {
            if (in_array($currentPath, ['admin/dashboard', 'guru/dashboard'])) {
                return redirect('/siswa/dashboard');
            }
        }
        
        // Untuk route selain dashboard, lanjutkan normal
        return $next($request);
    }
}