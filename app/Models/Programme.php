<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory; // Trait pour ProgrammeFactory
use Illuminate\Database\Eloquent\Model;

/**
 * Modèle Programme
 *
 * Représente un programme d'entraînement de natation.
 * Un programme est créé par un coach et peut être assigné à plusieurs sportifs.
 * Il contient un ensemble d'exercices avec un ordre et des durées proposées.
 *
 * Table BDD : programmes
 * Colonnes :
 * - id
 * - titre      : nom du programme (ex: "Programme débutant — initiation nage")
 * - date_debut : date de début du programme (format DATE)
 * - date_fin   : date de fin du programme (format DATE)
 * - created_at, updated_at
 *
 * Relations :
 * - Plusieurs Exercices via 'exercice_programme' (Many-to-Many avec pivot)
 * - Plusieurs Users (sportifs) via 'programme_user' (Many-to-Many)
 */
class Programme extends Model
{
    use HasFactory; // Active Programme::factory() pour les seeders et tests

    protected $table      = 'programmes'; // Nom explicite de la table
    protected $primaryKey = 'id';

    /**
     * Champs autorisés pour le mass-assignment.
     * Les dates sont stockées en format string 'YYYY-MM-DD' (type DATE en SQL).
     */
    protected $fillable = [
        'titre',       // Nom du programme
        'date_debut',  // Date de début (ex: "2026-04-01")
        'date_fin',    // Date de fin (ex: "2026-04-30")
    ];

    public $timestamps = true; // Active created_at et updated_at (valeur par défaut)

    // =========================================================================
    // RELATIONS ELOQUENT
    // =========================================================================

    /**
     * Relation : Un Programme contient plusieurs Exercices (Many-to-Many).
     *
     * Table pivot : exercice_programme (programme_id, exercice_id, duree, ordre, etc.)
     * withPivot('duree') rend la colonne 'duree' de la table pivot accessible.
     *
     * SQL équivalent :
     * SELECT exercices.* FROM exercices
     * JOIN exercice_programme ON exercice_programme.exercice_id = exercices.id
     * WHERE exercice_programme.programme_id = {this.id}
     *
     * Utilisation :
     * $programme->exercices                   → Collection d'Exercices
     * $programme->exercices[0]->pivot->duree  → durée de l'exercice dans CE programme
     * $programme->exercices()->attach(1, ['duree' => 30]) → ajoute un exercice avec durée
     * $programme->exercices()->sync([1 => ['duree' => 30]]) → synchronise
     * $programme->exercices()->updateExistingPivot(1, ['heure_debut' => now()]) → met à jour pivot
     */
    public function exercices()
    {
        return $this->belongsToMany(
            Exercice::class,      // Modèle cible
            'exercice_programme', // Table pivot
            'programme_id',       // Clé étrangère de CE modèle dans la table pivot
            'exercice_id'         // Clé étrangère du modèle CIBLE dans la table pivot
        )->withPivot('duree');    // Expose la colonne 'duree' de la table pivot
    }

    /**
     * Relation : Un Programme est assigné à plusieurs Users/Sportifs (Many-to-Many).
     *
     * Table pivot : programme_user (programme_id, user_id, created_at, updated_at)
     * withTimestamps() gère automatiquement les colonnes de date dans la table pivot.
     *
     * SQL équivalent :
     * SELECT users.* FROM users
     * JOIN programme_user ON programme_user.user_id = users.id
     * WHERE programme_user.programme_id = {this.id}
     *
     * Utilisation :
     * $programme->users             → Collection d'Users (sportifs assignés)
     * $programme->users()->attach(5) → assigne le sportif ID=5 à ce programme
     */
    public function users()
    {
        return $this->belongsToMany(
            User::class,       // Modèle cible
            'programme_user',  // Table pivot
            'programme_id',    // Clé étrangère de CE modèle
            'user_id'          // Clé étrangère du modèle cible
        )->withTimestamps();   // Gère created_at/updated_at dans la table pivot
    }
}
