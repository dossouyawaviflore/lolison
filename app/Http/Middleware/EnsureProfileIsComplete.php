<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureProfileIsComplete
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user || $user->isAdmin() || $user->hasCompleteProfile()) {
            return $next($request);
        }

        $fields = implode(', ', $user->missingProfileFields());
        $message = 'Veuillez compléter vos informations ('.$fields.') avant d\'ajouter un produit au panier.';
        $redirect = route('profile.edit');

        if ($request->expectsJson()) {
            return response()->json([
                'success' => false,
                'message' => $message,
                'redirect' => $redirect,
            ], 422);
        }

        return redirect()->to($redirect)->with('warning', $message);
    }
}
