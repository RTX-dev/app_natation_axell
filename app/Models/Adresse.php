<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory; // Trait pour utiliser AdresseFactory dans les tests/seeders
use Illuminate\Database\Eloquent\Model;                 // Classe de base Eloquent ORM

/**
 * Modèle Adresse
 *
 * Représente une adresse postale dans l'application.
 * Les adresses sont créées lors de l'enregistrement d'un utilisateur
 * grâce à l'API de géocodage api-adresse.data.gouv.fr (dans UserController).
 *
 * Table BDD : adresses
 * Colonnes :
 * - id
 * - numero_rue        : numéro de rue (ex: "12")
 * - nom_voie          : nom de la rue (ex: "Rue de la Paix")
 * - complement_adresse: complément facultatif (ex: "Appt 3B")
 * - code_postal       : code postal sur 5 chiffres (ex: "75001")
 * - commune           : nom de la ville (ex: "Paris")
 * - latitude          : coordonnée GPS latitude (ex: 48.8566)
 * - longitude         : coordonnée GPS longitude (ex: 2.3522)
 * - created_at, updated_at (gérés automatiquement par Eloquent)
 *
 * Relations :
 * - Un User hasOne/belongsTo une Adresse (via adresse_id dans la table users)
 */
class Adresse extends Model
{
    use HasFactory; // Permet d'utiliser Adresse::factory() dans les seeders et tests

    protected $table      = 'adresses'; // Nom explicite de la table BDD
    protected $primaryKey = 'id';       // Clé primaire (valeur par défaut Laravel)

    /**
     * Champs autorisés pour le mass-assignment (create() et fill()).
     * Tous les champs d'une adresse sont remplissables via create().
     */
    protected $fillable = [
        'numero_rue',
        'nom_voie',
        'complement_adresse', // Nullable : peut être null si non renseigné
        'code_postal',
        'commune',
        'latitude',           // Nullable : rempli par l'API de géocodage
        'longitude',          // Nullable : rempli par l'API de géocodage
    ];
}
