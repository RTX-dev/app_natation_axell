<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Exercice;                  // Modèle Eloquent pour la table 'exercices'
use App\Models\Programme;                 // Modèle Eloquent pour la table 'programmes'
use App\Http\Requests\ProgrammeRequest;  // Form Request : valide titre, date_debut, date_fin
use Illuminate\Support\Facades\Log;      // Facade Log pour journaliser les erreurs et infos

/**
 * ProgrammeController
 *
 * Gère le cycle de vie des programmes d'entraînement :
 * - Afficher le formulaire de création
 * - Créer un nouveau programme avec ses exercices associés
 * - Afficher le formulaire de modification
 * - Modifier un programme existant et synchroniser ses exercices
 *
 * Un programme est lié à des exercices via une relation Many-to-Many
 * (table pivot 'exercice_programme' avec colonne 'duree').
 */
class ProgrammeController extends Controller
{
    /**
     * Affiche le formulaire de création d'un programme.
     *
     * Route : GET /ajout-programme
     * Vue   : resources/views/ajout-programme-modern.blade.php
     *
     * Tous les exercices sont chargés pour remplir la liste de sélection
     * dans le formulaire (checkboxes ou select multiple).
     */
    public function formAjoutProgramme()
    {
        // Récupère tous les exercices disponibles pour les afficher dans le formulaire
        $exercices = Exercice::all();

        // compact() crée ['exercices' => $exercices] accessible dans la vue via $exercices
        return view('ajout-programme-modern', compact('exercices'));
    }

    /**
     * Crée un nouveau programme et l'associe aux exercices sélectionnés.
     *
     * Route  : POST /ajout-programme
     * Entrée : ProgrammeRequest (validation des champs titre, date_debut, date_fin)
     *
     * Processus :
     * 1. Crée le programme en base (INSERT dans 'programmes')
     * 2. Récupère les IDs d'exercices cochés dans le formulaire
     * 3. Attache les exercices au programme via la table pivot 'exercice_programme'
     *    avec une durée par défaut de 7 minutes
     *
     * attach() insère des lignes dans la table pivot sans supprimer les existantes.
     * Différence avec sync() : attach() ajoute, sync() remplace tout.
     */
    public function ajoutProgramme(ProgrammeRequest $request)
    {
        // Récupère toutes les données de la requête (dont les exercices et le token CSRF)
        $values = $request->all();

        // Journalise les données reçues pour faciliter le débogage
        Log::info('Données reçues pour insertion : ', $values);

        try {
            // Crée le programme en base de données
            // Programme::create() utilise le $fillable du modèle pour la sécurité
            $programme = Programme::create($values);

            // Récupère uniquement le tableau d'IDs d'exercices cochés
            // Ex: ['exercices' => [1, 3, 5]]
            $exercice = $request->only('exercices');

            // Attache les exercices au programme dans la table pivot 'exercice_programme'
            // avec la donnée pivot 'duree' = 7 (valeur par défaut, modifiable ensuite)
            // SQL : INSERT INTO exercice_programme (programme_id, exercice_id, duree) VALUES (...)
            $programme->exercices()->attach($exercice['exercices'], ['duree' => 7]);

        } catch (\Exception $exception) {
            Log::error($exception->getMessage());
            return redirect('/ajout-programme')->with('error', 'Erreur lors de l\'ajout !');
        }

        return redirect('/ajout-programme')->with('success', 'Programme ajouté !');
    }

    /**
     * Affiche le formulaire de modification d'un programme existant.
     *
     * Route  : GET /modifier-programme/{id}
     * Entrée : $id — identifiant du programme à modifier
     *
     * findOrFail() lève une exception 404 si l'ID n'existe pas en base.
     * with('exercices') charge les exercices actuellement liés au programme
     * pour pré-cocher les bonnes cases dans le formulaire.
     */
    public function formModifierProgramme(int $id)
    {
        // Charge le programme avec ses exercices déjà associés (eager loading)
        $programme = Programme::with('exercices')->findOrFail($id);

        // Charge tous les exercices disponibles pour le formulaire
        $exercices = Exercice::all();

        // La même vue que pour la création est réutilisée
        // Elle détecte la présence de $programme pour savoir si c'est une création ou modification
        return view('ajout-programme-modern', compact('programme', 'exercices'));
    }

    /**
     * Met à jour un programme existant et synchronise ses exercices.
     *
     * Route  : POST /modifier-programme
     * Entrée : ProgrammeRequest (mêmes validations que pour la création)
     *          + programme_id dans le corps du formulaire
     *
     * Différence clé avec ajoutProgramme() :
     * - On utilise sync() au lieu de attach()
     * - sync() met à jour la table pivot de façon déclarative :
     *   il ajoute les nouvelles associations ET supprime celles qui ne sont plus présentes
     *   Ex: si l'exercice 3 était lié et n'est plus coché, sync() le détache automatiquement
     *
     * La donnée pivot 'duree' = 7 est passée pour chaque exercice dans le tableau.
     */
    public function ModifierProgramme(ProgrammeRequest $request)
    {
        $values = $request->all();
        Log::info('Données reçues pour modification : ', $values);

        try {
            // Récupère le programme à modifier via son ID caché dans le formulaire
            $programme = Programme::find($values['programme_id']);

            if ($programme) {
                // Met à jour les colonnes titre, date_debut, date_fin
                $programme->update($values);

                // Construit le tableau pour sync() avec les données pivot
                // Format attendu par sync() : [exercice_id => ['colonne_pivot' => valeur]]
                // Ex: [1 => ['duree' => 7], 3 => ['duree' => 7]]
                $exercicesAvecDuree = [];
                foreach ($request->exercices as $exerciceId) {
                    $exercicesAvecDuree[$exerciceId] = ['duree' => 7];
                }

                // sync() compare la liste actuelle et la nouvelle :
                // - Ajoute les exercices nouvellement cochés
                // - Supprime ceux qui ont été décochés
                // - Met à jour les données pivot si nécessaire
                $programme->exercices()->sync($exercicesAvecDuree);
            } else {
                return redirect('/ajout-programme')->with('error', 'Programme non trouvé !');
            }
        } catch (\Exception $exception) {
            Log::error($exception->getMessage());
            return redirect('/ajout-programme')->with('error', 'Erreur lors de la modification !');
        }

        return redirect('/ajout-programme')->with('success', 'Programme modifié !');
    }
}
