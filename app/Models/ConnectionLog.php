<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Modèle ConnectionLog
 *
 * Enregistre les logs de connexion et déconnexion des utilisateurs.
 * Permet de tracer les accès à l'application pour audit ou sécurité.
 *
 * Table BDD : connection_logs
 * Colonnes :
 * - id
 * - user_id    : référence vers l'utilisateur connecté (clé étrangère vers users)
 * - ip_address : adresse IP depuis laquelle la connexion a été établie
 * - login_time : date/heure de connexion
 * - logout_time: date/heure de déconnexion (nullable si session encore active)
 * - status     : état de la connexion (ex: 'active', 'expired', 'logout')
 * - created_at, updated_at
 */
class ConnectionLog extends Model
{
    // Note : 'use HasFactory' doit être en majuscule (HasFactory), pas 'hasFactory' minuscule
    // Il y a un bug de casse ici dans le code original (hasFactory vs HasFactory)
    use HasFactory;

    protected $table = 'connection_logs'; // Nom de la table BDD

    /**
     * Champs autorisés pour le mass-assignment.
     * Tous les champs métier du log sont remplissables.
     */
    protected $fillable = [
        'user_id',     // Clé étrangère vers users.id
        'ip_address',  // Ex: "192.168.1.1" ou "::1" en local
        'login_time',  // Timestamp de connexion
        'logout_time', // Timestamp de déconnexion (null si encore connecté)
        'status',      // Statut de la session
    ];
}
