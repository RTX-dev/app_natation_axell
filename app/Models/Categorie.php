<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Modèle Categorie
 *
 * Représente une catégorie dans l'application.
 * Ce modèle est présent en base de données mais n'est pas encore
 * utilisé activement dans les controllers (fonctionnalité prévue).
 *
 * Table BDD : categorie
 * Colonnes :
 * - id
 * - nom (unique) : nom de la catégorie (ex: "Natation", "Aquagym")
 *
 * Note : pas de timestamps (pas de created_at / updated_at dans cette table).
 */
class Categorie extends Model
{
    protected $table      = 'categorie'; // Nom de la table (singulier, contrairement à la convention Laravel)
    protected $primaryKey = 'id';

    /**
     * Seul le champ 'nom' est remplissable via create() ou fill().
     */
    protected $fillable = ['nom'];
}
