<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Modèle ExerciceProgramme
 *
 * Représente la table pivot enrichie entre Exercice et Programme.
 * C'est un modèle pivot "étendu" : il a sa propre clé primaire 'id'
 * et des colonnes supplémentaires au-delà des simples clés étrangères.
 *
 * Table BDD : exercice_programme
 * Colonnes :
 * - id
 * - exercice_id    : clé étrangère vers exercices.id
 * - programme_id   : clé étrangère vers programmes.id
 * - ordre          : ordre d'exécution de l'exercice dans le programme (nullable)
 * - duree_proposee : durée suggérée en minutes par le coach (ex: 15)
 * - heure_debut    : heure de début réelle renseignée par le sportif (nullable)
 * - duree_effectuee: durée réellement effectuée par le sportif en minutes (nullable)
 * - duree          : autre colonne de durée ajoutée plus tard (nullable)
 * - created_at, updated_at
 *
 * Ce modèle permet de :
 * 1. Enregistrer les métadonnées d'un exercice dans un programme (ordre, durée proposée)
 * 2. Tracer l'exécution réelle de l'exercice par un sportif (heure_debut, duree_effectuee)
 *    via la table exercice_programme_user
 */
class ExerciceProgramme extends Model
{
    use HasFactory;

    /**
     * Champs autorisés pour le mass-assignment.
     */
    protected $fillable = [
        'exercice_id',     // Référence à l'exercice
        'programme_id',    // Référence au programme
        'ordre',           // Position dans le programme (1, 2, 3...)
        'duree_proposee',  // Durée suggérée en minutes par le coach
        'heure_debut',     // Heure de début renseignée lors de la réalisation
        'duree_effectuee', // Durée réellement effectuée par le sportif
    ];

    // =========================================================================
    // RELATIONS ELOQUENT
    // =========================================================================

    /**
     * Relation : Cette ligne de pivot appartient à un Exercice (Many-to-One).
     *
     * SQL : SELECT * FROM exercices WHERE id = exercice_programme.exercice_id
     *
     * Utilisation : $exerciceProgramme->exercice → objet Exercice
     */
    public function exercice()
    {
        return $this->belongsTo(Exercice::class);
    }

    /**
     * Relation : Cette ligne de pivot appartient à un Programme (Many-to-One).
     *
     * SQL : SELECT * FROM programmes WHERE id = exercice_programme.programme_id
     *
     * Utilisation : $exerciceProgramme->programme → objet Programme
     */
    public function programme()
    {
        return $this->belongsTo(Programme::class);
    }
}
