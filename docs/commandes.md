# Commandes — LOLI'SON GLOBAL (Online_shop)

Ce document explique comment installer, démarrer et tester l'application.

## 1. Prérequis

- PHP 8.3+ (extensions: `pdo_mysql` ou `pdo_sqlite`, `mbstring`, `openssl`, `fileinfo`, `gd`)
- Composer 2+
- Node.js 20+ et npm
- MySQL/MariaDB (recommandé) ou SQLite
- (Optionnel) un serveur mail local type Mailpit pour tester les emails

## 2. Installation (première fois)

Depuis la racine du projet (`Online_shop`) :

```powershell
composer install
copy .env.example .env
php artisan key:generate
npm install
```

### Configurer la base de données

Ouvrez `.env` puis configurez la DB.

**Option A — MySQL/MariaDB (recommandé, proche production) :**
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=lolison_shop
DB_USERNAME=root
DB_PASSWORD=
```
Créez la base `lolison_shop` dans votre SGBD, puis :
```powershell
php artisan migrate --seed
php artisan storage:link
```

**Option B — SQLite (rapide, local) :**
```env
DB_CONNECTION=sqlite
# DB_DATABASE= (laisser vide pour database/database.sqlite)
```
Puis :
```powershell
New-Item -ItemType File -Path database\database.sqlite -Force
php artisan migrate --seed
php artisan storage:link
```

> `migrate --seed` crée les tables et charge les données de démo (admin, client, catégories, produits, etc.). Ne PAS utiliser `migrate:fresh` sur une base contenant des données réelles.

## 3. Démarrer l'application

Ouvrez **2 terminaux** dans `Online_shop` :

**Terminal 1 — serveur Laravel :**
```powershell
php artisan serve
```
Application accessible sur : http://127.0.0.1:8000

**Terminal 2 — assets Vite (développement, hot reload) :**
```powershell
npm run dev
```

> Pour un usage sans Vite dev server (assets compilés) :
> ```powershell
> npm run build
> php artisan serve
> ```

### (Optionnel) File d'attente / mails
Les notifications utilisent la file `database`/`sync` selon `.env`. Pour traiter la queue manuellement :
```powershell
php artisan queue:work
```

## 4. Comptes de démonstration (après seed)

| Rôle  | Email                | Mot de passe |
|-------|----------------------|--------------|
| Admin | admin@lolison.com    | password     |
| Client| client@test.com      | password     |

## 5. Accès rapides

- Boutique (accueil) : http://127.0.0.1:8000/
- Catalogue : http://127.0.0.1:8000/catalogue
- Recherche : http://127.0.0.1:8000/recherche?q=paracetamol
- Panier : http://127.0.0.1:8000/panier
- Connexion : http://127.0.0.1:8000/login
- Inscription : http://127.0.0.1:8000/register
- Espace client / commandes : http://127.0.0.1:8000/mes-commandes (connecté)
- Dashboard admin : http://127.0.0.1:8000/admin/dashboard (compte admin)

## 6. Tester les fonctionnalités (manuel)

### 6.1 Parcours client (front)
1. **Accueil** : vérifier hero, catégories, produits populaires, footer (coordonnées).
2. **Catalogue** : ouvrir `/catalogue`, tester filtres (catégorie, prix min/max, disponibilité, tri) et la réinitialisation.
3. **Recherche** : rechercher par nom, DCI, code ou code-barres (ex. un code produit). Vérifier les résultats.
4. **Fiche produit** : ouvrir un produit. Vérifier nom, DCI, prix, disponibilité, code produit, poids (g), composition, description, images, produits associés.
5. **Panier** : cliquer « Ajouter au panier » (depuis carte ou fiche). Vérifier compteur header, page panier, modification quantité, suppression, total.
6. **Checkout (connecté)** : se connecter (`client@test.com` / `password`), aller au panier ? Commander. Remplir adresse/téléphone ? Confirmer. Vérifier page de confirmation + numéro de commande.
7. **Suivi / historique** : ouvrir « Mes commandes », puis « Suivre ». Vérifier le statut et l'historique.
8. **Stock insuffisant** : tenter d'ajouter/commander une quantité > stock disponible ? message d'erreur clair, pas de commande créée.

### 6.2 Administration (back-office)
Se connecter avec `admin@lolison.com` / `password`.

1. **Dashboard** : KPI (CA, commandes, clients, produits), commandes récentes, produits en stock bas, stats statuts.
2. **Catégories** : créer/modifier/activer-désactiver une catégorie.
3. **Produits** :
   - Créer un produit avec : nom, code, DCI, composition, catégorie, prix, poids (g), seuil alerte, statut, images.
   - Ajouter plusieurs codes-barres (cocher le principal). Enregistrer.
   - Modifier le produit, vérifier la persistance des champs/barcodes.
   - Rechercher/filtrer la liste (le code s'affiche).
4. **Inventaire** : consulter les stocks, rechercher, filtrer (faible/rupture/expiré).
5. **Stocks** : ajuster un stock (entrée/sortie/ajustement), vérifier la mise à jour.
6. **Lots & péremptions** : créer un lot (quantité, date péremption), voir statuts (OK / proche / expiré), ajuster la quantité d'un lot.
7. **Mouvements** : vérifier la traçabilité (création lot, ajustement, déduction commande).
8. **Commandes** : lister/filtrer, ouvrir une commande, changer le statut (pending ? confirmed ? processing ? shipped ? delivered). Vérifier l'historique.
9. **Clients** : lister/activer-désactiver un client.
10. **Bannières / Paramètres** : modifier et vérifier l'affichage sur le front.

### 6.3 Scénarios métier critiques (à valider)

- **Déduction stock à la commande (atomique)** : noter le stock d'un produit géré en stock, passer une commande ? le stock diminue du montant commandé ; un mouvement `out` est créé. Refaire en parallèle/rapidement ne doit pas rendre le stock négatif.
- **Annulation = libération stock** : annuler une commande payée/en cours (admin) ? le stock revient et un mouvement de libération est tracé. Annuler deux fois ne double pas la libération.
- **FEFO lots** : produit avec plusieurs lots (dates différentes) ? la déduction consomme d'abord le lot qui expire le plus tôt.
- **Poids en grammes** : les poids produits sont stockés/affichés en g (la migration convertit les anciens kg × 1000).
- **Code unique / barcodes uniques** : tenter de créer un produit avec un code ou barcode déjà utilisé ? erreur de validation.
- **Accès admin** : un compte client ne peut pas accéder à `/admin/*` (403/redirection).

## 7. Tests automatisés

```powershell
# Tous les tests
php artisan test

# Suite Feature uniquement
php artisan test --testsuite=Feature

# Tests ciblés stock/commandes
php artisan test --filter=StockServiceTest
php artisan test --filter=OrderStatusServiceTest
```

Les tests utilisent SQLite en mémoire (`phpunit.xml`) et `RefreshDatabase` : ils ne touchent pas votre base de développement.

## 8. Build production

```powershell
composer install --optimize-autoloader --no-dev
npm run build
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

Configurer `.env` : `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL=https://votre-domaine`, DB/MAIL réels, puis `php artisan migrate --force`.

## 9. Notes importantes

- Les migrations fournies sont **additives** (aucune suppression de données). Ne pas exécuter de `migrate:fresh` en production.
- Les paniers sont persistés (session + DB) pour préparer les rappels de paniers abandonnés.
- L'architecture SMS est prévue côté notifications/logs; l'envoi SMS réel nécessite un provider (à configurer).
- En cas de souci de cache : `php artisan optimize:clear`.
