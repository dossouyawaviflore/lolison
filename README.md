# LOLI'SON GLOBAL — Boutique en ligne

Application e-commerce complète pour **LOLI'SON GLOBAL** : une vitrine publique pour les clients et un
back-office d'administration pour gérer produits, stocks, commandes et contenus.

> Développée avec **Laravel 13** (PHP 8.3+), **Blade**, **Tailwind CSS**, **Alpine.js**, **Vite** et
> **Laravel Breeze** pour l'authentification. Interface entièrement en **français**.

---

## Sommaire

- [Fonctionnalités](#fonctionnalités)
- [Stack technique](#stack-technique)
- [Architecture du projet](#architecture-du-projet)
- [Prérequis](#prérequis)
- [Installation](#installation)
- [Configuration de la base de données](#configuration-de-la-base-de-données)
- [Lancer l'application](#lancer-lapplication)
- [Comptes de démonstration](#comptes-de-démonstration)
- [Routes principales](#routes-principales)
- [Tests](#tests)
- [Déploiement en production](#déploiement-en-production)
- [Documentation](#documentation)

---

## Fonctionnalités

### Boutique publique
- Page d'accueil (hero, catégories, produits populaires, promotions)
- Catalogue avec filtres (catégorie, prix, disponibilité, tri) et pagination
- Recherche par nom, DCI, code produit ou code-barres
- Fiche produit : galerie d'images, prix, disponibilité, poids, composition, produits associés
- Panier persistant (ajout, modification, suppression, compteur)
- Commande pour clients connectés et en mode invité
- Choix du mode de paiement (espèces, Mixx, Flooz, carte)
- Confirmation de commande avec numéro unique
- Suivi de commande public et historique « Mes commandes »
- Formulaire de contact et lien WhatsApp

### Gestion des produits et des stocks
- Catégories, produits, images multiples avec image principale
- Prix, promotions, statut, seuil d'alerte et gestion de stock
- DCI, composition, code produit et code-barres
- Lots (numéro, dates de réception/péremption, coût, fournisseur)
- Mouvements de stock, inventaire et traçabilité
- Alertes de stock bas et de péremption

### Administration
- Tableau de bord (CA, commandes, clients, produits, stocks bas)
- Gestion des produits, catégories, bannières et utilisateurs
- Gestion des commandes et changement de statut (historique)
- Gestion des stocks, lots et inventaire
- Paramètres du site (logo, favicon, coordonnées, réseaux, livraison)
- Notifications administrateur

### Sécurité
- Middleware admin dédié, Form Requests et validation
- Protection CSRF et XSS, requêtes Eloquent (anti-injection)
- Transactions de base de données pour les commandes
- Uploads d'images sécurisés

---

## Stack technique

| Élément | Technologie |
|---|---|
| Framework | Laravel 13.21 |
| Langage | PHP 8.3+ |
| Base de données | MySQL / MariaDB (ou SQLite en local) |
| Front | Blade, Tailwind CSS, Alpine.js, Font Awesome |
| Build | Vite |
| Authentification | Laravel Breeze |
| Images | intervention/image-laravel |
| Tests | PHPUnit |

---

## Architecture du projet

Architecture **Laravel standard** — le point d'entrée web est le dossier `public/`.

```
.
├─ app/
│  ├─ Http/
│  │  ├─ Controllers/{Admin,Auth,Front}/
│  │  ├─ Middleware/
│  │  └─ Requests/{Admin,Auth}/
│  ├─ Models/
│  ├─ Services/          # CartService, OrderStatusService, StockService
│  └─ View/Components/   # Composants Blade (admin, layout, product-card…)
├─ bootstrap/            # Démarrage de l'application
├─ config/               # Configuration
├─ database/
│  ├─ factories/
│  ├─ migrations/
│  └─ seeders/
├─ docs/                 # Cahier des charges, plan de test, maquette, commandes
├─ public/               # Racine web (index.php, assets, images, storage)
├─ resources/
│  ├─ css/  js/
│  └─ views/{admin,auth,components,emails,front,layouts,profile}/
├─ routes/               # web.php, auth.php, console.php
├─ storage/              # Logs, caches, uploads
├─ tests/                # Feature & Unit
├─ artisan
├─ composer.json
└─ package.json
```

---

## Prérequis

- **PHP 8.3+** avec les extensions `pdo_mysql` (ou `pdo_sqlite`), `mbstring`, `openssl`, `fileinfo`, `gd`
- **Composer 2+**
- **Node.js 20+** et **npm**
- **MySQL / MariaDB** (recommandé) ou **SQLite**
- (Optionnel) un serveur mail local type Mailpit pour tester les emails

---

## Installation

Depuis la racine du projet :

```bash
composer install
cp .env.example .env        # Windows PowerShell : copy .env.example .env
php artisan key:generate
npm install
```

Dans le fichier `.env`, adaptez au minimum :

```env
APP_NAME="LOLI'SON GLOBAL"
APP_URL=http://localhost:8000
```

---

## Configuration de la base de données

### Option A — MySQL / MariaDB (recommandé)

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=lolison_shop
DB_USERNAME=root
DB_PASSWORD=
```

Créez la base `lolison_shop`, puis :

```bash
php artisan migrate --seed
php artisan storage:link
```

### Option B — SQLite (local, rapide)

```env
DB_CONNECTION=sqlite
# DB_DATABASE= (vide => database/database.sqlite)
```

```bash
# Windows PowerShell
New-Item -ItemType File -Path database\database.sqlite -Force
php artisan migrate --seed
php artisan storage:link
```

> `migrate --seed` crée les tables et charge les données de démonstration.
> N'utilisez **pas** `migrate:fresh` sur une base contenant des données réelles.

---

## Lancer l'application

**Développement** (deux terminaux) :

```bash
# Terminal 1 — serveur Laravel
php artisan serve

# Terminal 2 — assets Vite (hot reload)
npm run dev
```

Application accessible sur **http://127.0.0.1:8000**.

**Ou** avec les assets compilés :

```bash
npm run build
php artisan serve
```

> Le serveur web doit pointer sur le dossier `public/` en production.

---

## Comptes de démonstration

Après `migrate --seed` :

| Rôle | Email | Mot de passe |
|---|---|---|
| Admin | `admin@lolison.com` | `password` |
| Client | `client@test.com` | `password` |

---

## Routes principales

| Page | URL |
|---|---|
| Accueil | `/` |
| Boutique / catalogue | `/boutique` |
| Catégorie | `/categorie/{slug}` |
| Produit | `/produit/{slug}` |
| Recherche | `/recherche` |
| Panier | `/panier` |
| Commande | `/commander` |
| Suivi de commande | `/suivi-commande/{numero}` |
| Mes commandes | `/mes-commandes` |
| Connexion / inscription | `/login` · `/register` |
| Administration | `/admin` · `/admin/dashboard` |

---

## Tests

```bash
php artisan test
```

La suite s'exécute sur SQLite en mémoire (voir `phpunit.xml`). Elle couvre notamment le parcours
boutique, le panier, les commandes, l'inventaire et les stocks.

---

## Déploiement en production

1. Pointer la racine web sur `public/`.
2. Configurer `.env` : `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL` réel, identifiants DB.
3. Optimiser :

```bash
composer install --optimize-autoloader --no-dev
npm ci
npm run build
php artisan migrate --force
php artisan storage:link
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

---

## Documentation

Le dossier [`docs/`](docs) contient :

- `cahier-des-charges.txt` — description fonctionnelle du projet
- `PLAN_DE_TEST_LOLISON.md` — plan de test / dossier de recette
- `commandes.md` — commandes d'installation et de test détaillées
- `prompt.txt` — brief de développement initial
- `reference-design-lolison.html` — maquette de référence

---

## Licence

Projet privé — © LOLI'SON GLOBAL. Tous droits réservés.
