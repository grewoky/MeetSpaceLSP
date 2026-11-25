<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EmployeeMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!$request->user() || $request->user()->role !== 'karyawan') {
            abort(403, 'Akses ditolak. Halaman ini hanya dapat diakses oleh Karyawan.');
        }

        return $next($request);
    }
}
