<?php

namespace App\Http\Middleware;

use App\Models\Produk;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureCustomerAuthenticated
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::guard('web')->check()) {
            $produk = $request->route('produk');

            abort_unless($produk instanceof Produk, 404);

            session(['url.intended' => route('product.show', $produk->slug)]);

            return redirect()->route('login');
        }

        return $next($request);
    }
}