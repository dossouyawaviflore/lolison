# Guide de déploiement temporaire sur Render — LOLI'SON GLOBAL

> Objectif : permettre à votre client de tester l'application **sans passer par GitHub**, via une image Docker publiée sur **Docker Hub** et un service Web **Render** connecté à une **base MySQL externe**.
>
> **Aucun déploiement n'a été effectué.** Le `.env` local, la base locale XAMPP et le code applicatif existant n'ont pas été modifiés.

---

## 0. Résumé de l'analyse du projet

| Élément | Valeur relevée dans le code |
|---|---|
| Framework | **Laravel 13.21.1** (`composer.lock`) — `composer.json` exige `php: ^8.3` |
| PHP | **8.4** validé (image `php:8.4-apache-bookworm`) ✅ correspond aux exigences réelles |
| Frontend | **Vite 8.1.5**, `laravel-vite-plugin 3.1.3`, Tailwind CSS 3 (`postcss.config.js`), `@tailwindcss/vite` 4, Alpine.js, Font Awesome, SweetAlert2 |
| Node | **22** (`node:22-bookworm-slim`) — Vite 8 exige `^20.19.0 \|\| >=22.12.0` |
| Base locale (`.env`) | `mysql`, `127.0.0.1:3306`, `lolison_shop`, `root`, mot de passe vide (XAMPP) |
| Sessions / Cache / Queue | **`database`** pour les trois → les tables `sessions`, `cache`, `cache_locks`, `jobs`, `failed_jobs` sont indispensables |
| Fichiers téléversés | `Storage::disk('public')` → `storage/app/public` + lien `public/storage` ; **5 images déjà présentes** (banners, categories, products) |
| Images statiques | `public/images/lolison/*` (logo, bannières accueil) |
| Envoi de mail | `MAIL_MAILER=log`, `Mail::to(...)->send(new OrderProcessingMail(...))` synchrone dans `OrderStatusService.php:85` |
| Files d'attente | `QUEUE_CONNECTION=database` configuré, **aucun Job dispatché** dans le code → pas de worker nécessaire |
| Tâches planifiées | **Aucune** (`routes/console.php` contient uniquement `inspire`) |
| Stockage local XAMPP | Aucun chemin `C:\...` ni `localhost` codé en dur dans `app/`, `routes/`, `database/` ou `config/` |
| Point d'entrée | `public/index.php`, racine web = `public/`, réécriture via `public/.htaccess` |
| Health check | `/up` défini dans `bootstrap/app.php:15` (répond 200, sans dépendance DB) |
| Particularité à connaître | `app/Providers/AppServiceProvider.php:31` force le schéma `http` si `APP_ENV=local` → **mettre `APP_ENV=production` sur Render** |
| Routes avec closures | `routes/web.php:53` et `routes/web.php:121` → Laravel 13 les serialise, `route:cache` fonctionne (vérifié) |

---

## 1. Ce qui est DÉJÀ configuré (fichiers créés)

Aucun fichier existant n'a été modifié ni supprimé. Les fichiers suivants ont été **ajoutés** à la racine du projet :

| Fichier | Rôle |
|---|---|
| `Dockerfile` | Build multi-stage : `composer install --no-dev`, `npm ci && npm run build`, image finale `php:8.4-apache-bookworm` |
| `.dockerignore` | Exclut `.git`, `.env*`, `vendor`, `node_modules`, `public/build`, logs/debugbar et caches ; **conserve `storage/app/public` et `public/images`** |
| `docker/entrypoint.sh` | Écoute sur `$PORT` fourni par Render, droits `storage`/`bootstrap/cache`, `storage:link`, `package:discover`, `config:cache`, `route:cache`, `view:cache`, migrations optionnelles |
| `docker/apache/lolison.conf` | VirtualHost pointant sur `/var/www/html/public`, `AllowOverride All` pour `.htaccess`, `ServerName` |
| `docker/php/lolison.ini` | `upload_max_filesize=16M`, `post_max_size=20M`, `memory_limit=256M`, OPcache activé |
| `.env.render.example` | Modèle de variables d'environnement pour Render (placeholders uniquement, **aucun secret**) |
| `GUIDE_DEPLOIEMENT_RENDER.md` | Ce document |

Extensions PHP compilées dans l'image : `pdo_mysql`, `gd` (freetype/jpeg/webp), `zip`, `bcmath`, `opcache` + extensions incluses (`mbstring`, `openssl`, `fileinfo`, `ctype`, `filter`, `hash`, `session`, `tokenizer`, `iconv`, `dom`, `libxml`, `curl`, `json`).

**Vérifications déjà réalisées localement :**
- `composer validate` → valide
- `php -l` sur 229 fichiers PHP → 0 erreur
- `npx vite build` → succès (assets générés : `app-*.css`, `app-*.js`, polices Font Awesome)
- `docker build` → succès (contexte 5,27 Mo, image ~807 Mo disque / ~195 Mo contenu)
- Démarrage conteneur avec `PORT=10000` → `GET /up` = **HTTP 200**, CSS compilé = **HTTP 200**, `public/storage` → `storage/app/public`, images téléversées présentes, caches Laravel générés, **aucun fichier `.env` embarqué dans l'image**

---

## 2. Ce qui devra être fait MANUELLEMENT

1. Créer un compte **Docker Hub** (si ce n'est pas déjà fait) et connaître votre nom d'utilisateur.
2. Créer un compte **Render** et disposer d'une **base MySQL/MariaDB accessible publiquement** (Render Managed MySQL, Aiven, Railway, VPS, etc.).
3. Exporter votre base locale XAMPP puis l'importer dans la base distante.
4. Construire, taguer et pousser l'image vers Docker Hub.
5. Créer le service Web sur Render ("Existing Image") et renseigner les variables d'environnement.
6. Récupérer l'URL `https://<votre-service>.onrender.com` et la renseigner dans `APP_URL`.

---

## 3. Logiciels et comptes nécessaires

**Sur votre poste :**
- Docker Desktop (déjà installé : Docker 29.9.3)
- Client `mysql` / `mysqldump` (celui de XAMPP : `C:\xampp\mysql\bin\`) pour exporter/importer la base
- Un navigateur pour tester

**Comptes :**
- **Docker Hub** : https://hub.docker.com (pour héberger l'image)
- **Render** : https://dashboard.render.com (pour le service Web)
- **Hébergeur MySQL** : base MySQL 5.7+/8.0 ou MariaDB 10.x avec accès public (port 3306 ouvert) et utilisateur dédié

---

## 4. Commandes PowerShell exactes à exécuter

### 4.1 Se placer dans le projet

```powershell
Set-Location "C:\Users\FLORE\Desktop\LOLI'SON Group"
```

### 4.2 Construire l'image localement

Remplacez `<VOTRE_USER_DOCKERHUB>` par votre identifiant Docker Hub :

```powershell
docker build -t <VOTRE_USER_DOCKERHUB>/lolison-shop:latest .
```

> Pour vérifier avant de pousser (sans base de données, le `/up` et les assets répondent quand même) :
> ```powershell
> docker run --rm -p 8080:8080 `
>   -e PORT=8080 `
>   -e APP_ENV=production `
>   -e APP_DEBUG=false `
>   -e APP_KEY="<COLLER_VOTRE_APP_KEY_DU_ENV_LOCAL>" `
>   -e APP_URL="http://127.0.0.1:8080" `
>   <VOTRE_USER_DOCKERHUB>/lolison-shop:latest
> ```
> Puis ouvrir `http://127.0.0.1:8080/up` dans un navigateur.

### 4.3 Exporter la base MySQL locale (XAMPP)

```powershell
$dump = "$env:USERPROFILE\Desktop\lolison_shop.sql"
& "C:\xampp\mysql\bin\mysqldump.exe" -u root --single-transaction --quick lolison_shop > $dump
Get-Item $dump | Select-Object FullName, Length
```

> Adaptez le chemin `C:\xampp\mysql\bin\` si XAMPP est installé ailleurs. Cette commande est **lecture seule** : elle ne modifie pas votre base locale.

### 4.4 Importer la base dans le MySQL distant

```powershell
Get-Content -Raw "$env:USERPROFILE\Desktop\lolison_shop.sql" | `
  & "C:\xampp\mysql\bin\mysql.exe" -h <HOTE_MYSQL_DISTANT> -P <PORT_MYSQL> -u <UTILISATEUR_MYSQL> -p <NOM_BASE_DISTANTE>
```

Le mot de passe sera demandé en interactif (ne l'écrivez pas en clair dans PowerShell).

---

## 5. Commandes Docker Hub

```powershell
docker login
docker push <VOTRE_USER_DOCKERHUB>/lolison-shop:latest
docker images <VOTRE_USER_DOCKERHUB>/lolison-shop
```

- Laissez le dépôt **Public** pour simplifier ce test temporaire, ou **Private** et renseignez alors les identifiants Docker Hub dans Render (`Docker Hub Credentials`).
- Utilisez un tag versionné si vous refaites plusieurs essais : `docker build -t <USER>/lolison-shop:v1 .` puis `docker push <USER>/lolison-shop:v1`, et mettez à jour l'image dans Render.

---

## 6. Procédure de création du service Render

1. Connectez-vous sur https://dashboard.render.com
2. **New +** → **Web Service**
3. Choisir **Deploy an existing image from a registry** ("Existing Image")
4. Renseigner :
   - **Image URL** : `docker.io/<VOTRE_USER_DOCKERHUB>/lolison-shop:latest`
   - **Registry Credentials** : uniquement si l'image est privée (sinon laisser vide)
   - **Name** : `lolison-shop-test`
   - **Region** : la plus proche de votre base MySQL (latence)
   - **Instance Type** : `Free` suffit pour un test (ou `Starter` si Free indisponible pour les images Docker)
5. **Health Check Path** : `/up`
6. **Port** : ne pas forcer — Render injecte automatiquement la variable `PORT` (généralement `10000`) et l'entrypoint fait écouter Apache dessus
7. Ajouter toutes les **variables d'environnement** du § 7 avant de lancer le déploiement
8. **Create Web Service**
9. Attendre le premier déploiement, puis ouvrir l'URL `https://lolison-shop-test.onrender.com/up` (doit afficher `OK`)
10. Tester `/`, `/boutique`, `/login` (`admin@lolison.com` / `password` si vous avez importé vos données de démonstration)

> Les logs applicatifs (`LOG_CHANNEL=stderr`) et les logs Apache apparaissent directement dans l'onglet **Logs** de Render.

---

## 7. Variables d'environnement à renseigner dans Render

Reprenez `.env.render.example` comme base. **Ne copiez jamais votre mot de passe MySQL dans un fichier commité.**

| Variable | Valeur à mettre | Remarque |
|---|---|---|
| `APP_NAME` | `"LOLI'SON GLOBAL"` | Identique au local |
| `APP_ENV` | `production` | **Obligatoire** : évite `URL::forceScheme('http')` (`AppServiceProvider.php:31`) |
| `APP_DEBUG` | `false` | Ne pas exposer les traces d'erreur au client |
| `APP_KEY` | Votre clé `base64:...` du `.env` local | Pour que cookies/sessions de la base importée restent compatibles ; pour une vraie production, générez une nouvelle clé |
| `APP_URL` | `https://lolison-shop-test.onrender.com` | **À adapter** à l'URL réelle attribuée par Render ; sert aussi au lien `/storage` |
| `APP_LOCALE` / `APP_FALLBACK_LOCALE` | `fr` | Comme en local |
| `APP_FAKER_LOCALE` | `fr_FR` | Comme en local |
| `BCRYPT_ROUNDS` | `12` | Comme en local |
| `LOG_CHANNEL` | `stderr` | Rend les logs visibles dans Render (au lieu de `storage/logs/laravel.log`) |
| `LOG_LEVEL` | `error` (ou `debug` pendant le test) | |
| `DB_CONNECTION` | `mysql` | |
| `DB_HOST` | Hôte public du MySQL distant | `127.0.0.1` ne fonctionnera **pas** depuis Render |
| `DB_PORT` | `3306` (ou le port fourni) | |
| `DB_DATABASE` | `lolison_shop` | Nom de la base importée |
| `DB_USERNAME` | Utilisateur MySQL distant | |
| `DB_PASSWORD` | Mot de passe MySQL distant | Marquer comme **Secret** dans Render |
| `MYSQL_ATTR_SSL_CA` | *(optionnel)* `/etc/ssl/certs/ca-certificates.crt` | Uniquement si le fournisseur MySQL impose SSL via une CA système |
| `SESSION_DRIVER` | `database` | Table `sessions` requise |
| `CACHE_STORE` | `database` | Tables `cache`, `cache_locks` requises |
| `QUEUE_CONNECTION` | `database` | Table `jobs` requise |
| `FILESYSTEM_DISK` | `local` | Images servies via `public/storage` |
| `MAIL_MAILER` | `log` | Les e-mails de commande sont écrits dans les logs Render |
| `MAIL_FROM_ADDRESS` / `MAIL_FROM_NAME` | `"hello@example.com"` / `"${APP_NAME}"` | |
| `RUN_MIGRATIONS` | `false` | `true` uniquement si la base distante est **vide** |
| `PORT` | *(ne pas définir)* | Injecté automatiquement par Render |

> Render fournit aussi `APP_ENV`/`PORT` : ne mettez **pas** de `.env` dans l'image (aucun n'est embarqué, vérifié). Laravel lit directement les variables d'environnement du conteneur.

---

## 8. Procédure de connexion à MySQL

1. Récupérez dans le dashboard de votre hébergeur MySQL : **Host**, **Port**, **Database**, **User**, **Password**, et l'éventuel **certificat SSL**.
2. Vérifiez que le pare-feu de l'hébergeur autorise l'IP/la sortie de Render (généralement `0.0.0.0/0` avec SSL obligatoire).
3. Testez depuis votre poste avant de déployer :

```powershell
& "C:\xampp\mysql\bin\mysql.exe" -h <HOTE_MYSQL_DISTANT> -P <PORT_MYSQL> -u <UTILISATEUR_MYSQL> -p -e "SELECT VERSION(), DATABASE();" <NOM_BASE_DISTANTE>
```

4. Renseignez ces valeurs dans les variables `DB_*` de Render.

> **Important :** la base MySQL locale de XAMPP (`127.0.0.1`) n'est pas accessible depuis Render. Il faut importer un dump dans une base distante (§ 4.4).

---

## 9. Procédure d'importation de la base de données

**Option A — Recommandée pour ce test (conservation exacte de vos données) :**
1. Exporter le dump local (§ 4.3) : il contient **les données + la table `migrations`**.
2. Créer la base vide `lolison_shop` chez l'hébergeur distant.
3. Importer le dump (§ 4.4).
4. Laisser `RUN_MIGRATIONS=false` : l'application démarre immédiatement avec vos produits, catégories, bannières, commandes et utilisateurs.
5. Les 5 images présentes dans `storage/app/public/` sont **déjà intégrées à l'image Docker**, donc les chemins `storage/...` enregistrés en base s'afficheront correctement.

**Option B — Base distante vide (schéma neuf) :**
1. Définir `RUN_MIGRATIONS=true` dans Render (ou lancer `php artisan migrate --force` via le Shell Render).
2. Pour charger les comptes de démonstration (`admin@lolison.com` / `password`, `client@test.com` / `password`) : `php artisan db:seed --force` via le Shell Render.
3. Les images de démonstration référencées par les seeders ne correspondront pas aux fichiers présents dans `storage/app/public` → préférer l'**Option A** pour un rendu fidèle.

> **Ne jamais lancer `php artisan migrate:fresh` sur la base distante contenant des données.** Aucune commande destructive n'est exécutée automatiquement au démarrage (`RUN_MIGRATIONS=false` par défaut).

---

## 10. Problèmes restant à résoudre / points de vigilance

| Sujet | État | Action recommandée |
|---|---|---|
| **Persistance des nouveaux uploads** | ⚠️ Non persistée | Le disque de Render est éphémère : les images ajoutées depuis l'admin disparaissent au redéploiement/restart. Pour ce test, acceptable (les images existantes sont dans l'image). Pour une vraie production : attacher un **Persistent Disk** Render sur `/var/www/html/storage/app/public` (et y copier les images initiales) ou passer `disks.public` sur S3 (nécessitera d'adapter les `asset('storage/...')` des vues). |
| **MySQL externe obligatoire** | ⚠️ À fournir | XAMPP en local n'est pas joignable depuis Render. Prévoir un hébergeur MySQL avec accès public + SSL. |
| **Certificat SSL MySQL custom** | ⚠️ Non configuré | `config/database.php` lit `MYSQL_ATTR_SSL_CA`. Si votre hébergeur fournit une CA privée, il faudra l'ajouter à l'image (ou utiliser une CA publique déjà dans `/etc/ssl/certs/ca-certificates.crt`). |
| **E-mails réels** | ⚠️ Non configuré | `MAIL_MAILER=log` : les e-mails de confirmation de commande sont visibles dans les logs Render. Pour envoyer de vrais mails, renseigner `MAIL_MAILER=smtp` + `MAIL_HOST`/`MAIL_PORT`/`MAIL_USERNAME`/`MAIL_PASSWORD`. |
| **Files d'attente** | ✅ Pas de worker requis | `QUEUE_CONNECTION=database` est fonctionnel, mais aucun Job n'est dispatché dans le code actuel. |
| **Tâches planifiées** | ✅ Aucune | `routes/console.php` ne définit aucun `Schedule`. |
| **Ressources externes** | ℹ️ Info | Google Fonts et SweetAlert2 sont chargés depuis des CDN dans les layouts Blade ; nécessite un accès Internet du navigateur du client. |
| **Taille de l'image** | ℹ️ Info | ~807 Mo sur le disque (~195 Mo compressé) à cause des deux stages PHP avec GD/OPcache. Compatible avec le quota Docker Hub gratuit pour un dépôt. |
| **Plan Render** | ℹ️ Info | Le plan Free peut être indisponible pour les "Existing Image" selon la région ; basculer sur `Starter` si nécessaire, puis supprimer le service après le test. |

---

## Checklist rapide

- [ ] `docker build -t <USER>/lolison-shop:latest .` ✅ testé en local
- [ ] `docker login` + `docker push <USER>/lolison-shop:latest`
- [ ] Base MySQL distante créée + dump local importé
- [ ] Service Render "Existing Image" créé avec l'URL de l'image
- [ ] Variables d'environnement renseignées (dont `APP_ENV=production`, `APP_KEY`, `APP_URL` HTTPS, `DB_*`)
- [ ] Health Check Path = `/up` → HTTP 200
- [ ] Test client : accueil, boutique, connexion admin, commande, images `/storage/...`
- [ ] Suppression du service Render temporaire après la recette
