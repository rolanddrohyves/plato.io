<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminAuth
{
    public function handle(Request $request, Closure $next)
    {
        // Vérifier si l'utilisateur est connecté
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Veuillez vous connecter');
        }
        
        // Vérifier si l'utilisateur a le rôle admin ou manager
        if (!in_array(Auth::user()->role, ['admin', 'manager'])) {
            abort(403, 'Accès non autorisé. Vous devez être administrateur.');
        }
        
        return $next($request);
    }
}
