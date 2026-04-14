<?php

namespace App\Services;

use App\Models\User;                    // Modèle Eloquent pour manipuler les utilisateurs
use Illuminate\Support\Facades\Log;    // Facade Log pour tracer les actions importantes
use Exception;                          // Classe d'exception PHP de base

/**
 * SportifService — Couche Service (Service Layer)
 *
 * Contient toute la logique métier liée à la gestion des sportifs.
 * Sépare la logique métier des controllers (principe de séparation des responsabilités).
 *
 * Pourquoi un Service Layer ?
 * - Le controller gère uniquement la requête HTTP et la réponse
 * - Le service contient les règles métier (validations, effets de bord, logs)
 * - Facilite les tests unitaires (on peut tester le service sans HTTP)
 * - Si la même logique est nécessaire dans plusieurs controllers, elle est centralisée ici
 *
 * Ce service est injecté dans UserController via le constructeur (injection de dépendance).
 */
class SportifService
{
    /**
     * Assigne un coach à un sportif.
     *
     * @param int $sportifId  ID du sportif à qui on assigne un coach
     * @param int $coachId    ID du coach à assigner
     * @throws Exception      Si l'utilisateur sélectionné n'est pas un coach
     *
     * Processus :
     * 1. Charge le sportif (404 si introuvable)
     * 2. Charge le coach et vérifie son rôle (sécurité)
     * 3. Met à jour la clé étrangère coach_id du sportif
     * 4. Journalise l'action
     */
    public function assignerCoach(int $sportifId, int $coachId): void
    {
        // findOrFail() retourne le User ou lève une ModelNotFoundException (→ 404)
        $sportif = User::findOrFail($sportifId);

        // Charge le coach pour vérification de rôle
        $coach = User::findOrFail($coachId);

        // Règle métier : on ne peut assigner que des vrais coaches
        // Empêche d'assigner un sportif comme "coach" d'un autre sportif
        if ($coach->role->nom !== 'Coach') {
            throw new Exception("L'utilisateur sélectionné n'est pas un coach valide.");
        }

        // Met à jour la clé étrangère coach_id sur le sportif
        // Eloquent génère : UPDATE users SET coach_id = {coachId} WHERE id = {sportifId}
        $sportif->coach_id = $coachId;
        $sportif->save(); // Sauvegarde l'objet modifié en base de données

        // Trace l'action dans les logs Laravel (fichier storage/logs/laravel.log)
        Log::info("Coach assigné au sportif {$sportif->id}", [
            'sportif_nom' => $sportif->name,
            'coach_id'    => $coachId
        ]);
    }

    /**
     * Supprime définitivement un sportif de la base de données.
     *
     * @param int $sportifId  ID du sportif à supprimer
     * @return string         Nom complet du sportif supprimé (pour le message de confirmation)
     * @throws Exception      Si l'utilisateur n'est pas un 'Sportif' (protection contre suppression de coach)
     *
     * Processus :
     * 1. Charge le sportif (404 si introuvable)
     * 2. Vérifie que c'est bien un Sportif (sécurité — interdit de supprimer un Coach ici)
     * 3. Mémorise le nom avant suppression
     * 4. Supprime l'enregistrement
     * 5. Retourne le nom pour le message flash de confirmation
     */
    public function supprimerSportif(int $sportifId): string
    {
        $sportif = User::findOrFail($sportifId);

        // Règle de sécurité : seuls les profils 'Sportif' peuvent être supprimés via cette méthode
        // Évite de supprimer accidentellement un coach depuis cette route
        if ($sportif->role->nom !== 'Sportif') {
            throw new Exception("Action interdite : Vous ne pouvez supprimer que des profils 'Sportif' !");
        }

        // Mémorise le nom avant delete() car après suppression l'objet n'est plus utilisable
        $nomComplet = $sportif->name . ' ' . $sportif->prenom;

        // Supprime l'enregistrement : DELETE FROM users WHERE id = {sportifId}
        // Les relations (programmes) sont gérées par les contraintes FK de la BDD
        $sportif->delete();

        Log::info("Sportif supprimé définitivement", [
            'sportif_id' => $sportifId,
            'nom'        => $nomComplet
        ]);

        // Retourne le nom pour que le controller puisse l'inclure dans le message flash
        return $nomComplet;
    }

    /**
     * Synchronise la liste des programmes assignés à un sportif.
     *
     * @param int        $sportifId   ID du sportif
     * @param array|null $programmeIds Tableau des IDs de programmes à assigner (ex: [1, 3, 5])
     *                                 Si null ou tableau vide → désassigne tous les programmes
     *
     * La méthode sync() de Laravel est très puissante :
     * - Ajoute les nouvelles associations (INSERT dans programme_user)
     * - Supprime les associations qui ne sont plus dans la liste (DELETE de programme_user)
     * - Ne fait rien pour celles qui existent déjà (pas de doublon)
     *
     * Exemple :
     * Avant sync : sportif a les programmes [1, 2, 3]
     * Appel avec : [1, 4]
     * Après sync : sportif a les programmes [1, 4]  (2 et 3 supprimés, 4 ajouté)
     */
    public function assignerProgrammes(int $sportifId, ?array $programmeIds): void
    {
        $sportif = User::findOrFail($sportifId);

        // sync() avec ?? [] : si $programmeIds est null (aucune case cochée), on passe un tableau vide
        // → détache tous les programmes du sportif
        // Si $programmeIds = [1, 3], → synchronise en gardant seulement ces deux programmes
        $sportif->programmes()->sync($programmeIds ?? []);

        Log::info("Mise à jour des programmes du sportif {$sportif->id}", [
            'sportif'             => $sportif->name,
            'nouveaux_programmes' => $programmeIds
        ]);
    }
}
