<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class HanyaPetani
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->user()?->adalahAdmin()) {
            return redirect()->route('admin.index')->with('info', 'Halaman itu khusus petani. Kamu masuk sebagai admin.');
        }

        return $next($request);
    }
}