# DeepBlue — Application de suivi d'entraînement natation

Plateforme web permettant à un coach de gérer ses sportifs, créer des programmes d'entraînement et suivre les performances. Les sportifs accèdent à leurs séances et peuvent enregistrer leurs résultats.

## Fonctionnalités

- Gestion des comptes (Coach / Sportif)
- Création et assignation de programmes d'entraînement
- Bibliothèque d'exercices (type, durée, objectifs)
- Assignation coach <-> sportif
- Logs de connexion
- Page de confidentialité / mentions légales

---

## Prérequis

| Outil | Version minimale |
|---|---|
| PHP | 8.2+ |
| Composer | 2.x |
| Node.js | 18+ |
| npm | 9+ |
| MySQL | 8.0+ |

---

## Installation

### 1. Cloner le dépôt

```bash
git clone https://github.com/axelleroy/NatationApp.git
cd NatationApp
```

### 2. Installer les dépendances PHP

```bash
composer install
```

### 3. Installer les dépendances JavaScript

```bash
npm install
```

### 4. Configurer l'environnement

```bash
cp .env.example .env
php artisan key:generate
```

Ouvrir `.env` et renseigner les informations de la base de données :

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=appnatation
DB_USERNAME=votre_utilisateur
DB_PASSWORD=votre_mot_de_passe
```

### 5. Créer la base de données

Se connecter à MySQL et créer la base :

```sql
CREATE DATABASE appnatation CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### 6. Lancer les migrations et les seeders

```bash
php artisan migrate --seed
```

Cela crée toutes les tables et insère les données de base (rôles, exercices, programmes, utilisateurs de démonstration).

### 7. Créer le compte coach principal

```bash
php artisan create:coach
```

Cette commande crée le compte administrateur/coach par défaut.

### 8. Compiler les assets (CSS / JS)

Pour le développement (avec hot reload) :

```bash
npm run dev
```

Pour la production :

```bash
npm run build
```

### 9. Lancer le serveur de développement

```bash
php artisan serve
```

L'application est accessible sur [http://localhost:8000](http://localhost:8000).

---

## Lancer les tests

Les tests utilisent **SQLite en mémoire** — aucune configuration de base de données supplémentaire n'est nécessaire.

```bash
php artisan test
```

Pour un rapport de couverture de code (nécessite Xdebug) :

```bash
php artisan test --coverage
```

Ou avec PHPUnit directement :

```bash
php ./vendor/bin/phpunit --coverage-html reports/coverage
```

### Installer Xdebug (pour la couverture)

**macOS (Homebrew)**
```bash
pecl install xdebug
```

Ajouter dans `php.ini` :
```ini
zend_extension=xdebug.so
xdebug.mode=develop,coverage
```

**Linux (Ubuntu/Debian)**
```bash
sudo apt install php-xdebug
sudo nano /etc/php/8.x/cli/conf.d/20-xdebug.ini
```

Ajouter :
```ini
zend_extension=xdebug.so
xdebug.mode=develop,coverage
```

**Windows**

Télécharger le `.dll` correspondant à votre version PHP sur [xdebug.org](https://xdebug.org/download) et l'ajouter dans `php.ini` :
```ini
zend_extension=C:\path\to\php_xdebug.dll
xdebug.mode=develop,coverage
```

---

## Structure du projet

```
app/
├── Console/Commands/     # Commandes Artisan (create:coach)
├── Http/
│   ├── Controllers/      # Logique métier
│   └── Requests/         # Validation des formulaires
├── Models/               # Modèles Eloquent
└── Services/             # Services (SportifService)

database/
├── factories/            # Factories pour les tests
├── migrations/           # Schéma de la base de données
└── seeders/              # Données initiales

resources/views/          # Templates Blade
routes/web.php            # Définition des routes
tests/                    # Tests Feature et Unit
```

---

## Variables d'environnement principales

| Variable | Description | Valeur par défaut |
|---|---|---|
| `APP_ENV` | Environnement (`local`, `production`) | `local` |
| `APP_DEBUG` | Affichage des erreurs détaillées | `true` |
| `DB_CONNECTION` | Driver de base de données | `mysql` |
| `DB_PORT` | Port MySQL | `3306` |
| `SESSION_DRIVER` | Driver de session | `database` |
| `QUEUE_CONNECTION` | Driver de file d'attente | `database` |

---

## Licence

Projet réalisé dans un cadre pédagogique. Tous droits réservés © {{ date('Y') }} Axel Leroy.
