<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest; // Form Request dédiée à la mise à jour du profil
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;        // Facade Auth pour accéder à l'utilisateur connecté et le déconnecter
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

/**
 * ProfileController
 *
 * Gère les actions liées au profil de l'utilisateur connecté :
 * - Afficher le formulaire d'édition du profil
 * - Mettre à jour les informations du profil
 * - Supprimer le compte utilisateur
 *
 * Ce controller est fourni par Laravel Breeze et légèrement adapté.
 * Toutes les routes nécessitent d'être authentifié (middleware 'auth').
 */
class ProfileController extends Controller
{
    /**
     * Affiche le formulaire d'édition du profil de l'utilisateur connecté.
     *
     * Route : GET /profile
     *
     * load('adresse') fait un eager loading de la relation adresse sur l'utilisateur
     * connecté, pour pouvoir afficher ses informations d'adresse dans le formulaire.
     */
    public function edit(Request $request): View
    {
        return view('profile.edit', [
            // $request->user() retourne l'utilisateur actuellement authentifié
            // load() charge la relation 'adresse' en une requête supplémentaire
            'user' => $request->user()->load('adresse'),
        ]);
    }

    /**
     * Met à jour les informations du profil de l'utilisateur.
     *
     * Route  : PATCH /profile
     * Entrée : ProfileUpdateRequest (validation : name, prenom, email, etc.)
     *
     * Si l'email est modifié, on remet email_verified_at à null :
     * l'utilisateur devra re-vérifier sa nouvelle adresse email.
     * isDirty('email') retourne true si le champ 'email' a été modifié
     * mais pas encore sauvegardé en base (état "sale").
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        // fill() remplit le modèle avec les données validées sans sauvegarder
        $request->user()->fill($request->validated());

        // Si l'email a changé, on invalide la vérification email
        // L'utilisateur devra cliquer sur le lien de vérification du nouvel email
        if ($request->user()->isDirty('email')) {
            $request->user()->email_verified_at = null;
        }

        // Sauvegarde définitive en base de données (UPDATE SQL)
        $request->user()->save();

        // Redirige vers le profil avec un statut flash 'profile-updated'
        // Ce statut peut être utilisé dans la vue pour afficher un message de confirmation
        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }

    /**
     * Supprime le compte de l'utilisateur connecté.
     *
     * Route  : DELETE /profile
     * Entrée : mot de passe actuel pour confirmation avant suppression
     *
     * Processus :
     * 1. Validation du mot de passe (protection contre la suppression accidentelle)
     * 2. Déconnexion de la session courante
     * 3. Suppression de l'enregistrement en base
     * 4. Invalidation de la session (supprime les données de session)
     * 5. Régénération du token CSRF (protection CSRF)
     * 6. Redirection vers la page d'accueil
     */
    public function destroy(Request $request): RedirectResponse
    {
        // validateWithBag() valide et stocke les erreurs dans le "bag" 'userDeletion'
        // Utile pour afficher les erreurs dans un formulaire spécifique de la page
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'], // Vérifie que le mot de passe correspond au compte
        ]);

        $user = $request->user();

        // Déconnecte l'utilisateur AVANT de supprimer (important pour libérer la session)
        Auth::logout();

        // Supprime l'utilisateur de la base de données (DELETE SQL)
        $user->delete();

        // Invalide la session courante (supprime toutes les données de session)
        $request->session()->invalidate();

        // Régénère le token CSRF pour éviter les attaques cross-site request forgery
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}
