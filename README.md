# Natation app
Application, de suivi sportif à distance.

- l'entraîneur peut ajouter des exercices, des programmes, et le sportif a son emploi du temps pour faire ses exercices.

## Prérequis
- PHP 8.2 ou supérieur
- Composer
- Xdebug
@todo, ajouter npm

# Instalation
 1 . Cloner le dépot: 
```sh
git clone https://github.com/axelleroy/NatationApp.git
```

2 . Installer les dépendances PHP: 
```sh
composer install
```
3 . Copier le fichier d'environnement:
```sh
cp .env.example .env
```

4 . Configurer la base de données dans le fichier .env :
```php
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=nom_de_votre_base
DB_USERNAME=votre_user
DB_PASSWORD=votre_mot_de_passe
```

5 . Lancer le serveur de développement :
```sh
php artisan serv
```
# Tests
pour lancer les teste en ligne de comande 
```sh
php ./vendor/bin/phpunit --coverage-html document/phpunit
```
#### vérifier que Xdebug est présent d'abord !

## Sous Linux 
```sh
php -i | grep xdebug
```
Si la commande n'indique rien installer xdebug

### Instalation xdebug : 
```sh
Sudo apt install xdebug
```
Modifier le fichier php.init
```sh
sudo nano /etc/php/8.4/cli/conf.d/20-xdebug.ini
```
Ajouter les lignes
```ini
zend_extension=xdebug.so
xdebug.mode=develop,coverage
````
## Sous MAC @TODO

## Sous Windows #TODO

