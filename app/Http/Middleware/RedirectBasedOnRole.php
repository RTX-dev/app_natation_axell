<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;             // Facade Auth pour accéder à l'utilisateur connecté
use Symfony\Component\HttpFoundation\Response;

/**
 * Middleware : RedirectBasedOnRole
 *
 * Intercepte les requêtes vers les dashboards et redirige les utilisateurs
 * vers le bon tableau de bord selon leur rôle.
 *
 * Enregistré dans bootstrap/app.php sous l'alias 'role.redirect'.
 * Utilisé dans routes/web.php sur les routes /dashboard et /dashboard-sportif.
 *
 * Règles de redirection :
 * - Un Sportif qui tente d'accéder à /dashboard → redirigé vers /dashboard-sportif
 * - Un Coach qui tente d'accéder à /dashboard-sportif → redirigé vers /dashboard
 * - Tout autre cas → la requête passe normalement ($next($request))
 *
 * Un middleware fonctionne comme un "filtre" dans le pipeline HTTP de Laravel :
 * Requête → Middleware 1 → Middleware 2 → ... → Controller → Réponse
 */
class RedirectBasedOnRole
{
    /**
     * Traite la requête entrante.
     *
     * @param Request  $request  La requête HTTP entrante
     * @param Closure  $next     Le prochain middleware ou le controller à appeler
     * @return Response          La réponse HTTP (redirect ou passage au suivant)
     *
     * Convention Laravel : retourner $next($request) = laisser passer la requête
     *                       retourner redirect() = bloquer et rediriger
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Si l'utilisateur n'est pas connecté, on laisse passer (le middleware 'auth' gérera le reste)
        if (!Auth::check()) {
            return $next($request);
        }

        $user = Auth::user(); // Récupère l'utilisateur connecté depuis la session

        // ?? null : si $user->role est null (pas de rôle assigné), on retourne null pour éviter une erreur
        $userRole = $user->role->nom ?? null;

        // Règle 1 : Un Sportif ne peut pas accéder au dashboard Admin
        // $request->is('dashboard') vérifie si l'URL courante est exactement '/dashboard'
        if ($request->is('dashboard') && $userRole === 'Sportif') {
            return redirect()->route('dashboard.sportif'); // Route nommée vers /dashboard-sportif
        }

        // Règle 2 : Un Coach ne peut pas accéder au dashboard Sportif
        if ($request->is('dashboard-sportif') && $userRole === 'Coach') {
            return redirect()->route('dashboard'); // Route nommée vers /dashboard
        }

        // Aucune règle déclenchée : on laisse passer la requête vers le controller
        return $next($request);
    }
}
