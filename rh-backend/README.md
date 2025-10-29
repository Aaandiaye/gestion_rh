Système de Gestion RH Simplifié – Guide Technique

1. Prérequis

PHP ≥ 8.2

Composer

MySQL

Node.js et NPM 

2. Installation du projet

git clone https://github.com/ton-compte/gestion-rh.git
cd gestion-rh
composer install
cp .env.example .env
php artisan key:generate


3. Configuration .env

Modifier les paramètres de la base de données :

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=gestion_rh
DB_USERNAME=root
DB_PASSWORD=


4. Base de données

Importer le script SQL fourni :

mysql -u root -p gestion_rh < gestion_rh.sql

5. Installer les dépendances front-end (Tailwind, etc.)

npm install

6. Lancer le build Tailwind

npm run dev

7. Lancer le serveur Laravel

php artisan serve


L’application sera disponible sur http://127.0.0.1:8000.

8. Commandes artisan utiles

php artisan migrate : exécuter les migrations 

php artisan db:seed : remplir avec données de test

php artisan tinker : tester les modèles en console

9. Déploiement

Copier le projet sur le serveur

Configurer le .env et la base de données

Exécuter les migrations et seeders

Lancer le build Tailwind

Lancer le serveur Laravel 

10. Spécification technique

L’application comporte deux interfaces front-end :

Front-end React : développé pour offrir une expérience utilisateur moderne et dynamique.
Cependant, à ce stade du projet, ce front n’est pas encore pleinement fonctionnel.

Front-end Blade (Laravel) : sert de solution de secours stable et opérationnelle.
C’est cette version qui a été utilisée pour la démonstration finale et les tests utilisateurs.





