<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory; // Trait pour utiliser ExerciceFactory dans les tests
use Illuminate\Database\Eloquent\Model;

/**
 * Modèle Exercice
 *
 * Représente un exercice de natation dans l'application.
 * Les exercices sont créés par les coachs et peuvent être
 * associés à plusieurs programmes d'entraînement.
 *
 * Table BDD : exercices
 * Colonnes :
 * - id
 * - nom_exercice  : nom de l'exercice (ex: "Crawl endurance")
 * - description   : description détaillée (nullable)
 * - duree         : durée estimée en minutes (nullable)
 * - type_exercice : catégorie (ex: "endurance", "technique", "vitesse", "fractionné")
 * - objectifs     : objectifs pédagogiques (nullable)
 * - notes         : notes additionnelles du coach (nullable)
 * - created_at, updated_at
 *
 * Relations :
 * - Plusieurs Programmes via la table pivot 'exercice_programme' (Many-to-Many)
 */
class Exercice extends Model
{
    use HasFactory; // Active Exercice::factory() pour les seeders et tests

    /**
     * Champs autorisés pour le mass-assignment (create() et update()).
     * Tout champ absent de cette liste sera ignoré lors d'un create() ou fill().
     */
    protected $fillable = [
        'nom_exercice',  // Obligatoire
        'duree',         // Optionnel : durée en minutes
        'type_exercice', // Obligatoire : catégorisation de l'exercice
        'objectifs',     // Optionnel : objectifs pédagogiques
        'notes',         // Optionnel : notes libres du coach
        'description',   // Optionnel : description détaillée
    ];

    // =========================================================================
    // RELATIONS ELOQUENT
    // =========================================================================

    /**
     * Relation : Un Exercice appartient à plusieurs Programmes (Many-to-Many).
     *
     * Table pivot : exercice_programme
     * Colonnes pivot accessibles : duree (durée spécifique à ce programme)
     *
     * withPivot('duree') expose la colonne 'duree' de la table pivot lors
     * de l'accès à la relation, via $exercice->pivot->duree
     *
     * SQL équivalent :
     * SELECT programmes.* FROM programmes
     * JOIN exercice_programme ON exercice_programme.programme_id = programmes.id
     * WHERE exercice_programme.exercice_id = {this.id}
     *
     * Utilisation :
     * $exercice->programmes              → Collection de Programmes
     * $exercice->programmes[0]->pivot->duree → durée de l'exercice dans ce programme
     */
    public function programmes()
    {
        return $this->belongsToMany(
            Programme::class,      // Modèle cible
            'exercice_programme',  // Nom de la table pivot
            'exercice_id',         // Clé étrangère de CE modèle dans la table pivot
            'programme_id'         // Clé étrangère du modèle CIBLE dans la table pivot
        )->withPivot('duree');     // Charge aussi la colonne 'duree' depuis la table pivot
    }
}
