<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Modèle Role
 *
 * Représente un rôle utilisateur dans l'application.
 * L'application comporte exactement 2 rôles :
 * - "Coach"   → accès au dashboard admin, gestion des sportifs/exercices/programmes
 * - "Sportif" → accès au dashboard personnel, visualisation des programmes assignés
 *
 * Table BDD : roles
 * Colonnes :
 * - id
 * - nom (unique) : nom du rôle ('Coach' ou 'Sportif')
 *
 * Note : pas de timestamps (created_at/updated_at) dans cette table.
 *
 * Relations :
 * - Un Role a plusieurs Users (hasMany, non déclarée ici mais possible via User::whereHas('role'))
 */
class Role extends Model
{
    /**
     * Seul le champ 'nom' est remplissable via create() ou fill().
     */
    protected $fillable = ['nom'];

    /**
     * Désactive les colonnes created_at et updated_at.
     * La table 'roles' ne possède pas ces colonnes en base de données.
     * Sans cette ligne, Eloquent essaierait d'écrire dans ces colonnes → erreur SQL.
     */
    public $timestamps = false;
}
