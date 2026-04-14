<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory; // Trait pour utiliser les factories (données de test)
use Illuminate\Foundation\Auth\User as Authenticatable; // Classe de base Laravel pour les modèles authentifiables
use Illuminate\Support\Facades\Hash;                    // Facade Hash pour le hachage bcrypt des mots de passe
use App\Models\Role;
use App\Models\Programme;
use App\Models\Adresse;

/**
 * Modèle User
 *
 * Représente un utilisateur de l'application (Coach ou Sportif).
 * Hérite de Authenticatable (et non Model) car les users se connectent via l'auth Laravel.
 *
 * Table BDD : users
 * Colonnes clés :
 * - id, name, prenom, email, password (haché)
 * - numero_de_telephone
 * - role_id    → clé étrangère vers la table 'roles'
 * - coach_id   → clé étrangère auto-référentielle vers 'users' (le coach d'un sportif)
 * - adresse_id → clé étrangère vers la table 'adresses'
 */
class User extends Authenticatable
{
    use HasFactory; // Active la méthode User::factory() pour générer des données de test

    protected $table      = 'users';       // Nom explicite de la table (Laravel le déduit automatiquement, mais ici c'est clair)
    protected $primaryKey = 'id';          // Clé primaire (défaut Laravel, déclaré pour clarté)

    /**
     * Champs autorisés pour le mass-assignment (create() et fill()).
     * Tout champ absent de $fillable sera ignoré même s'il est envoyé.
     * Cela protège contre les injections de champs non désirés (ex: is_admin).
     */
    protected $fillable = [
        'password',
        'name',
        'numero_de_telephone',
        'prenom',
        'email',
        'adresse_id',
        'role_id',
        'coach_id',
    ];

    /**
     * Champs masqués lors de la sérialisation JSON (ex: réponses API).
     * password et remember_token ne seront jamais exposés dans un toJson() ou toArray().
     */
    protected $hidden = ['password', 'remember_token'];

    public $timestamps = true; // Active created_at et updated_at (c'est la valeur par défaut)

    // =========================================================================
    // MUTATEURS (Mutators)
    // =========================================================================

    /**
     * Mutateur pour le mot de passe.
     *
     * Un mutateur se déclenche automatiquement lors de l'assignation d'un attribut.
     * Convention de nommage : set{NomAttributEnPascalCase}Attribute()
     *
     * Ici, chaque fois qu'on fait $user->password = 'valeur' ou User::create(['password' => ...]),
     * Laravel appelle automatiquement cette méthode qui hache le mot de passe avec bcrypt.
     * Le mot de passe en clair n'est jamais stocké en base de données.
     */
    public function setPasswordAttribute($value)
    {
        // Hash::make() utilise bcrypt avec 12 tours de hachage par défaut
        $this->attributes['password'] = Hash::make($value);
    }

    // =========================================================================
    // RELATIONS ELOQUENT
    // =========================================================================

    /**
     * Relation : Un User appartient à un Role (Many-to-One).
     *
     * SQL équivalent : SELECT * FROM roles WHERE id = users.role_id
     *
     * Utilisation : $user->role        → retourne l'objet Role
     *               $user->role->nom   → retourne 'Coach' ou 'Sportif'
     */
    public function role()
    {
        return $this->belongsTo(Role::class, 'role_id');
    }

    /**
     * Relation : Un Sportif appartient à un Coach (auto-référentielle Many-to-One).
     *
     * La clé étrangère 'coach_id' pointe vers la colonne 'id' de la même table 'users'.
     * C'est une relation récursive : un User peut être le "parent" d'un autre User.
     *
     * SQL équivalent : SELECT * FROM users WHERE id = users.coach_id
     *
     * Utilisation : $sportif->coach        → retourne l'objet User du coach
     *               $sportif->coach->name  → retourne le nom du coach
     */
    public function coach()
    {
        return $this->belongsTo(User::class, 'coach_id');
    }

    /**
     * Relation : Un Coach a plusieurs Sportifs (auto-référentielle One-to-Many).
     *
     * Inverse de la relation coach() ci-dessus.
     * La clé étrangère 'coach_id' dans la table 'users' pointe vers ce User.
     *
     * SQL équivalent : SELECT * FROM users WHERE coach_id = {this.id}
     *
     * Utilisation : $coach->sportifs          → retourne une Collection de Users
     *               $coach->sportifs->count() → nombre de sportifs du coach
     */
    public function sportifs()
    {
        return $this->hasMany(User::class, 'coach_id');
    }

    /**
     * Relation : Un User a plusieurs Programmes (Many-to-Many).
     *
     * Table pivot : programme_user (user_id, programme_id, created_at, updated_at)
     * withTimestamps() active les colonnes created_at/updated_at dans la table pivot.
     *
     * SQL équivalent :
     * SELECT programmes.* FROM programmes
     * JOIN programme_user ON programme_user.programme_id = programmes.id
     * WHERE programme_user.user_id = {this.id}
     *
     * Utilisation :
     * $user->programmes              → Collection de Programmes
     * $user->programmes()->attach(1) → Assigne le programme ID=1 au user
     * $user->programmes()->sync([1,3]) → Synchronise les programmes
     * $user->programmes()->detach(1) → Retire le programme ID=1
     */
    public function programmes()
    {
        return $this->belongsToMany(Programme::class, 'programme_user', 'user_id', 'programme_id')
            ->withTimestamps(); // Gère automatiquement created_at/updated_at dans la table pivot
    }

    /**
     * Relation : Un User appartient à une Adresse (Many-to-One).
     *
     * La clé étrangère 'adresse_id' pointe vers la table 'adresses'.
     *
     * SQL équivalent : SELECT * FROM adresses WHERE id = users.adresse_id
     *
     * Utilisation : $user->adresse          → objet Adresse
     *               $user->adresse->commune → nom de la ville
     */
    public function adresse()
    {
        return $this->belongsTo(Adresse::class, 'adresse_id');
    }
}
