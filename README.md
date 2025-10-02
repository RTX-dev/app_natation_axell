# Natation app
Application, de suivi sportif à distance.

- l'entraîneur peut ajouter des exercices, des programmes, et le sportif a son emploi du temps pour faire ses exercices.

## Prérequis
- PHP 8.1 ou supérieur
- Composer

# Instalation
 1 . Cloner le dépot: 
```
git clone https://github.com/axelleroy/NatationApp.git
```

2 . Installer les dépendances PHP: 
```
user composer install
```
3 . Copier le fichier d'environnement:
```
cp .env.example .env
```

4 . Configurer la base de données dans le fichier .env :
```php
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=nom_de_votre_base
DB_USERNAME=votre_utilisateur
DB_PASSWORD=votre_mot_de_passe
```

5 . Lancer le serveur de développement :
```php
php artisan serv
```

