<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Log;
use Exception;

class SportifService
{
    public function assignerCoach(int $sportifId, int $coachId): void
    {
        // 1. On récupère le sportif (ou erreur 404 si introuvable)
        $sportif = User::findOrFail($sportifId);

        // 2. On récupère le coach pour vérifier son rôle
        $coach = User::findOrFail($coachId);

        // Vérification de sécurité : on s'assure que l'utilisateur choisi est bien un Coach
        if ($coach->role->nom !== 'Coach') {
            throw new Exception("L'utilisateur sélectionné n'est pas un coach valide.");
        }

        // 3. On met à jour la relation (clé étrangère coatch_id)
        $sportif->coatch_id = $coachId;
        $sportif->save(); // Sauvegarde en base de données

        // 4. On log l'action pour garder une trace
        Log::info("Coach assigné au sportif {$sportif->id}", [
            'sportif_nom' => $sportif->name,
            'coach_id' => $coachId
        ]);
    }

    /** Supprimer un sportif de la base de données **/
    public function supprimerSportif(int $sportifId): string
    {
        // 1. Récupération du sportif
        $sportif = User::findOrFail($sportifId);

        // 2. Vérification de sécurité : on ne veut pas supprimer un admin ou un coach par erreur
        if ($sportif->role->nom !== 'Sportif') {
            throw new Exception("Action interdite : Vous ne pouvez supprimer que des profils 'Sportif' !");
        }

        // On garde le nom en mémoire pour le message de confirmation avant de supprimer l'objet
        $nomComplet = $sportif->name . ' ' . $sportif->prenom;

        // 3. Suppression effective (les relations comme les programmes seront gérées par la BDD si configuré en cascade)
        $sportif->delete();

        Log::info("Sportif supprimé définitivement", [
            'sportif_id' => $sportifId,
            'nom' => $nomComplet
        ]);

        return $nomComplet;
    }

    /**
     * Mettre à jour la liste des programmes d'un sportif
     *
     * @param int $sportifId L'ID du sportif
     * @param array|null $programmeIds Tableau des IDs de programmes à assigner (ex: [1, 3])
     */
    public function assignerProgrammes(int $sportifId, ?array $programmeIds): void
    {
        $sportif = User::findOrFail($sportifId);

        // La méthode sync() est très puissante :
        // - Elle ajoute les nouveaux programmes
        // - Elle supprime ceux qui ne sont plus dans la liste
        // - Si $programmeIds est null, elle détache tout (grâce au ?? [])
        $sportif->programmes()->sync($programmeIds ?? []);

        Log::info("Mise à jour des programmes du sportif {$sportif->id}", [
            'sportif' => $sportif->name,
            'nouveaux_programmes' => $programmeIds
        ]);
    }
}
