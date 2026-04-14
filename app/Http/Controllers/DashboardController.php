<?php

namespace App\Http\Controllers;

use App\Models\User;                   // Modèle Eloquent pour la table 'users'
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;  // Facade Auth : permet d'accéder à l'utilisateur connecté

/**
 * DashboardController
 *
 * Gère les deux tableaux de bord de l'application :
 * - dashboard         → réservé aux Coachs  (vue admin)
 * - dashboard-sportif → réservé aux Sportifs (vue personnelle)
 *
 * Le middleware 'role.redirect' (RedirectBasedOnRole) s'assure que
 * chaque utilisateur est bien redirigé vers le bon dashboard selon son rôle.
 */
class DashboardController extends Controller
{
    /**
     * Tableau de bord principal — vue Coach / Admin.
     *
     * Route      : GET /dashboard
     * Middleware : auth, verified, role.redirect
     *
     * Charge tous les coachs avec leurs sportifs associés (relation hasMany via coach_id).
     * Charge tous les sportifs avec leur coach associé (relation belongsTo via coach_id).
     *
     * whereHas() filtre les utilisateurs selon la relation 'role' :
     * seuls ceux dont le role.nom == 'Coach' (ou 'Sportif') sont retournés.
     *
     * with() fait du eager loading : évite le problème N+1 en chargeant
     * les relations en une seule requête SQL supplémentaire.
     */
    public function index()
    {
        // Récupère tous les coachs avec leurs sportifs en eager loading
        // SQL équivalent : SELECT * FROM users WHERE role.nom = 'Coach'
        //                + SELECT * FROM users WHERE coach_id IN (...)
        $coachs = User::whereHas('role', function($query) {
            $query->where('nom', 'Coach');
        })->with('sportifs')->get();

        // Récupère tous les sportifs avec leur coach en eager loading
        $sportifs = User::whereHas('role', function($query) {
            $query->where('nom', 'Sportif');
        })->with('coach')->get();

        // compact() crée un tableau associatif ['coachs' => $coachs, 'sportifs' => $sportifs]
        // Ces variables sont accessibles dans la vue via $coachs et $sportifs
        return view('dashboard', compact('coachs', 'sportifs'));
    }

    /**
     * Tableau de bord Sportif — vue personnelle de l'athlète connecté.
     *
     * Route      : GET /dashboard-sportif
     * Middleware : auth, verified, role.redirect
     *
     * Charge le sportif connecté avec :
     * - son coach (relation belongsTo)
     * - ses programmes (relation belongsToMany via programme_user)
     * - les exercices de chaque programme (relation belongsToMany via exercice_programme)
     *
     * findOrFail() lève une exception 404 si l'utilisateur n'existe pas en base.
     */
    public function dashboardSportif()
    {
        // Récupère l'utilisateur actuellement connecté via la session
        $user = Auth::user();

        // Chargement en profondeur (nested eager loading) :
        // 'coach'              → 1 requête pour charger le coach du sportif
        // 'programmes.exercices' → 1 requête pour les programmes + 1 pour les exercices de chaque programme
        $sportif = User::with([
            'coach',
            'programmes.exercices' // Notation pointée = charge la relation imbriquée
        ])->findOrFail($user->id);

        // Passe le sportif enrichi à la vue du dashboard sportif
        return view('dashboard-sportif', compact('sportif'));
    }
}
