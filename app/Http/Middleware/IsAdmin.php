<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class IsAdmin
{
    /**
     * Niveau de privilège minimum requis pour accéder aux routes admin.
     * Plus le chiffre est élevé, plus le niveau de privilège est élevé.
     *
     * Niveaux définis dans la table `roles` :
     *  1 = user       (utilisateur standard)
     *  2 = moderator  (modérateur)
     *  3 = admin      (administrateur)
     */
    public const ADMIN_LEVEL = 3;

    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next, int $minLevel = self::ADMIN_LEVEL): Response
    {
        // Vérifie que l'utilisateur est authentifié
        if (! $request->user()) {
            return redirect()->route('login');
        }

        /*
        $userRole = (int) ($request->user()->role ?? 0);
        
        if ($userRole < $minLevel) {
            return redirect()->route('login');
        }
        */

        return $next($request);
    }
}
