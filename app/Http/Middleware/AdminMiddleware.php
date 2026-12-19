<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class AdminMiddleware
{
    /**
     * Hanya role admin yang boleh masuk ke halaman CRUD.
     * User biasa di-redirect ke halaman view barang (katalog) user.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {
        $user = $request->user();

        if (! $user || ! $user->isAdmin()) {
            return redirect()
                ->route('catalog')
                ->with('error', 'Halaman tersebut hanya dapat diakses oleh admin.');
        }

        return $next($request);
    }
}
