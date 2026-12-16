# User Management API

API REST de gestion des utilisateurs construite avec Laravel 13, PHP, SQLite et une authentification JWT.

## Fonctionnalités

- Inscription et connexion des utilisateurs
- Authentification par jeton JWT
- Consultation du profil connecté
- Déconnexion avec invalidation du jeton
- CRUD des utilisateurs
- Validation des données côté serveur
- Base de données SQLite prête pour le développement local

## Prérequis

- PHP 8.3 ou supérieur
- Composer
- L'extension PHP SQLite activée
- Node.js et npm (uniquement pour les ressources frontend)

## Installation

Depuis le dossier du projet :

```bash
composer install
```

Si la dépendance JWT n'est pas déjà présente dans votre installation, ajoutez-la :

```bash
composer require php-open-source-saver/jwt-auth
php artisan vendor:publish --provider="PHPOpenSourceSaver\JWTAuth\Providers\LaravelServiceProvider"
```

Créez un fichier `.env` à la racine du projet, puis configurez au minimum les paramètres suivants :

```env
APP_NAME="User Management API"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=sqlite
DB_DATABASE=database/database.sqlite

JWT_SECRET=
JWT_ALGO=HS256
JWT_TTL=60
```

Créez ensuite la base SQLite, générez les clés Laravel et JWT :

```bash
type nul > database\database.sqlite
php artisan key:generate
php artisan jwt:secret
```

Exécutez les migrations et les données initiales :

```bash
php artisan migrate --force
php artisan db:seed
```

## Lancement

Démarrez le serveur Laravel :

```bash
php artisan serve
```

L'API est disponible sur `http://127.0.0.1:8000/api`.

Pour démarrer également l'environnement frontend avec Vite :

```bash
npm install
npm run dev
```

## Compte initial

Le seeder crée notamment ce compte de démonstration :

- E-mail : `jean@gmail.com`
- Mot de passe : `password`

## Authentification

### Inscription

```http
POST /api/register
Content-Type: application/json

{
  "name": "Nom complet",
  "email": "utilisateur@example.com",
  "phone": "+229 01 00 00 00 00",
  "password": "secret123"
}
```

La réponse contient l'utilisateur et un champ `token`.

### Connexion

```http
POST /api/login
Content-Type: application/json

{
  "email": "jean@gmail.com",
  "password": "password"
}
```

Utilisez le jeton obtenu dans les routes protégées :

```http
Authorization: Bearer <token>
```

### Profil et déconnexion

- `GET /api/me` : utilisateur actuellement authentifié
- `POST /api/logout` : invalide le jeton courant

La route `GET /api/me` et toutes les routes `/api/users` nécessitent une authentification JWT.

## Routes utilisateurs

| Méthode | Endpoint | Description | Body |
|---|---|---|---|
| `GET` | `/api/users` | Liste tous les utilisateurs | - |
| `GET` | `/api/users/{id}` | Retourne un utilisateur | - |
| `POST` | `/api/users` | Crée un utilisateur | `name`, `email`, `phone` |
| `PUT` | `/api/users/{id}` | Modifie un utilisateur | `name`, `email`, `phone` |
| `DELETE` | `/api/users/{id}` | Supprime un utilisateur | - |

Exemple de création :

```json
{
  "name": "Jean Dupont",
  "email": "jean.dupont@example.com",
  "phone": "+229 01 11 11 11 11"
}
```

Exemple avec `curl` :

```bash
curl -X GET "http://127.0.0.1:8000/api/users" ^
  -H "Accept: application/json" ^
  -H "Authorization: Bearer <token>"
```

## Tests

Exécutez la suite de tests :

```bash
php artisan test
```

## Structure principale

- `app/Http/Controllers/Api/` : contrôleurs d'authentification et des utilisateurs
- `app/Models/User.php` : modèle utilisateur compatible JWT
- `routes/api.php` : définition des routes API
- `database/migrations/` : migrations de la base de données
- `database/seeders/` : données initiales
- `config/jwt.php` : configuration JWT

## Remarques

- Les réponses utilisent le format JSON.
- Les erreurs de validation sont renvoyées avec les détails des champs invalides.
- Supprimer `database/database.sqlite` puis relancer les migrations recrée une base vide.
