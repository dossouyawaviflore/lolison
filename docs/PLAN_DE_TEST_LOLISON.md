# Dossier de Test — LOLI'SON Online Shop

> **Rôle du document :** squelette professionnel à compléter par l'équipe de test.
> Les sections marquées `{{ ... }}` sont à remplir. Les cas de test pré-remplis (section 14)
> sont fournis comme base : le testeur les exécute, les adapte et consigne les résultats.

---

## 1. Contrôle du document

| Champ | Valeur |
|---|---|
| Nom du projet | LOLI'SON Online Shop (boutique en ligne) |
| Type de document | Plan de test / Dossier de recette |
| Identifiant | `DT-LOLISON-{{ 001 }}` |
| Version | `{{ 1.0 }}` |
| Date | `{{ JJ/MM/AAAA }}` |
| Rédacteur (Chef de test) | `{{ Nom }}` |
| Relecteur | `{{ Nom }}` |
| Valideur (Client / PO) | `{{ Nom }}` |
| Statut | `{{ Brouillon / En revue / Approuvé }}` |
| Classification | `{{ Interne / Confidentiel }}` |

### Historique des révisions

| Version | Date | Auteur | Description |
|---|---|---|---|
| 1.0 | `{{ date }}` | `{{ nom }}` | Création initiale |
| | | | |

### Destinataires

| Nom | Rôle | Pour action / information |
|---|---|---|
| | Chef de projet | Information |
| | Développeur(s) | Pour action (corrections) |
| | Testeur(s) | Pour action (exécution) |
| | Client / PO | Validation |

---

## 2. Introduction

Ce document définit la **stratégie, le périmètre, les moyens et les cas de test** de la
plateforme e-commerce LOLI'SON. Il sert de référence unique pour l'exécution des tests
fonctionnels, non fonctionnels et de régression, et pour la décision de mise en production.

### Objectifs

1. Vérifier que chaque fonctionnalité répond aux exigences métier.
2. Garantir l'intégrité du tunnel d'achat (produit → panier → commande → suivi).
3. Valider la sécurité des zones protégées (compte client, back-office admin).
4. Contrôler la qualité perçue : ergonomie, responsive, accessibilité, cohérence visuelle.
5. Fournir une preuve de test traçable et reproductible.

### Public visé

Testeurs QA, développeurs, chef de projet, product owner et client final.

---

## 3. Périmètre

### 3.1 Inclus

| Domaine | Contenu |
|---|---|
| Vitrine | Accueil, carrousel, sections solutions/secteurs, formulaire de contact |
| Catalogue | Boutique, filtre par catégorie, recherche, tri, pagination |
| Fiche produit | Galerie, prix, stock, description, produits associés, ajout panier |
| Panier | Ajout/modification/suppression, compteur, persistance session |
| Commande | Checkout (coordonnées, livraison, paiement), confirmation, numéro de commande |
| Suivi client | Suivi par numéro (public), « Mes commandes » (connecté) |
| Comptes | Inscription, connexion, mot de passe oublié/réinitialisation, vérification e-mail, profil |
| Back-office | Tableau de bord, produits, catégories, stocks, inventaire, lots, commandes, utilisateurs, bannières, paramètres, notifications |
| Non-fonctionnel | Responsive, performance perçue, sécurité, accessibilité de base, compatibilité navigateurs |

### 3.2 Exclus (hors périmètre de cette campagne)

- Intégrations de paiement réelles (mode `cash` / simulation) hors passerelles live.
- Envoi réel d'e-mails (le mailer est en mode `log` en environnement de test).
- Tests de charge à grande échelle (> 100 utilisateurs simultanés).
- Audit de sécurité offensif (pentest) — campagne dédiée séparée.
- Applications mobiles natives (non concernées).

---

## 4. Références

| Réf. | Document / élément |
|---|---|
| REF-01 | Cahier des charges fonctionnel LOLI'SON `{{ lien }}` |
| REF-02 | Maquettes UI/UX `{{ lien }}` |
| REF-03 | Code source : dépôt Git du projet |
| REF-04 | Documentation technique (routes, modèles, migrations) |
| REF-05 | Normes : ISO/IEC/IEEE 29119 (test logiciel), WCAG 2.1 AA (accessibilité) |

---

## 5. Terminologie et échelles

### 5.1 Sévérité (impact technique/métier du défaut)

| Niveau | Définition | Exemple |
|---|---|---|
| **S1 – Bloquant** | Empêche l'usage d'une fonctionnalité majeure, aucune contournement. | Impossible de valider une commande. |
| **S2 – Majeur** | Fonctionnalité dégradée, contournement difficile. | Le total du panier est erroné. |
| **S3 – Mineur** | Défaut gênant mais contournable. | Tri indisponible sur mobile. |
| **S4 – Cosmétique** | Esthétique/typo, sans impact fonctionnel. | Faute d'orthographe, espacement. |

### 5.2 Priorité (urgence de correction)

| Niveau | Définition |
|---|---|
| **P1 – Immédiate** | À corriger avant toute mise en production. |
| **P2 – Haute** | À corriger dans le sprint en cours. |
| **P3 – Moyenne** | À planifier. |
| **P4 – Basse** | Backlog, si le temps le permet. |

> Règle : Sévérité = impact technique ; Priorité = urgence métier. Les deux se renseignent séparément.

### 5.3 Statuts d'exécution d'un cas de test

`Non exécuté` → `En cours` → `Réussi` / `Échoué` / `Bloqué` / `Non applicable`

### 5.4 Cycle de vie d'une anomalie

`Nouveau` → `Assigné` → `En cours` → `Corrigé` → `À retester` → `Clôturé` (ou `Rouvert` / `Rejeté`).

---

## 6. Stratégie de test

### 6.1 Niveaux de test

| Niveau | Responsable | Objectif | Outil |
|---|---|---|---|
| Unitaire | Développeur | Vérifier fonctions/classes | PHPUnit (`php artisan test`) |
| Intégration | Développeur/QA | Routes + contrôleurs + BDD | PHPUnit Feature tests |
| Système / E2E | QA | Parcours utilisateur de bout en bout | Manuel + navigateur |
| Recette (UAT) | Client / PO | Conformité au besoin métier | Manuel |

### 6.2 Types de test

- **Fonctionnel** : cas de test de la section 14.
- **Régression** : checklist section 15 après chaque correction.
- **Sécurité** : contrôle d'accès, CSRF, validation des entrées, énumération.
- **Compatibilité** : Chrome, Firefox, Edge, Safari (desktop + mobile).
- **Responsive** : 360px, 768px, 1024px, 1440px.
- **Accessibilité** : contrastes, navigation clavier, labels, alternatives images (WCAG 2.1 AA, niveau de base).
- **Performance perçue** : temps de chargement < 3 s sur les pages clés.

### 6.3 Approche

Test **boîte noire**, **basé sur les risques** (les parcours à fort impact business sont
priorisés : commande, paiement, stock, back-office). Chaque anomalie est documentée et
rattachée à un cas de test via la matrice de traçabilité.

---

## 7. Environnements et données de test

### 7.1 Environnements

| Env. | URL | Base de données | Usage |
|---|---|---|---|
| Local / Dev | `http://localhost` (ou `http://lolison.test`) | MySQL `lolison_shop` | Tests fonctionnels |
| Recette / Staging | `{{ url }}` | `{{ bdd }}` | UAT |
| Production | `{{ url }}` | `{{ bdd }}` | Interdit aux tests destructifs |

### 7.2 Comptes et jeux de données

| Élément | Valeur |
|---|---|
| Admin | `test@lolison.com` / `{{ mot de passe }}` — rôle `admin` |
| Client | à créer via inscription — rôle `customer` |
| Catégories | au moins 3 catégories actives |
| Produits | au moins 6 produits actifs, dont 1 en rupture et 1 sans gestion de stock |
| Commande existante | numéro de type `CMD-XXXXXX` pour tester le suivi |

> **Important :** ne jamais utiliser de données de production. Réinitialiser l'environnement
> entre deux campagnes (`php artisan migrate:fresh --seed` si disponible).

### 7.3 Prérequis techniques

```bash
composer install
npm install && npm run build
php artisan migrate --force
php artisan config:clear && php artisan view:clear
php artisan serve
php artisan test          # suite automatisée (doit être verte)
```

---

## 8. Rôles et responsabilités

| Activité | Chef de test | Testeur | Développeur | Chef de projet | Client/PO |
|---|---|---|---|---|---|
| Rédiger le plan | R/A | C | I | I | I |
| Concevoir les cas | R/A | C | C | I | I |
| Exécuter les tests | A | R | I | I | I |
| Corriger les défauts | I | I | R/A | I | I |
| Valider les corrections | A | R | C | I | I |
| Décision de mise en prod | C | I | I | R | A |

`R` = Réalise, `A` = Approuve, `C` = Consulté, `I` = Informé.

---

## 9. Critères d'entrée, de sortie et de suspension

### 9.1 Critères d'entrée (Ready)

- Build déployé sur l'environnement de test.
- Migrations exécutées, données de test disponibles.
- Suite automatisée verte (`php artisan test`).
- Cas de test relus et approuvés.

### 9.2 Critères de sortie (Done)

- 100 % des cas **P1** exécutés, 100 % réussis.
- ≥ 95 % des cas **P2** exécutés, ≥ 90 % réussis.
- Aucun défaut **S1/S2** ouvert.
- Taux de réussite global ≥ 95 %.
- Rapport d'exécution signé.

### 9.3 Suspension / reprise

Suspension si : environnement indisponible, défaut bloquant généralisé, données corrompues.
Reprise après correction et validation du point bloquant.

---

## 10. Analyse des risques

| ID | Risque | Prob. | Impact | Mitigation |
|---|---|---|---|---|
| R1 | Régression sur le tunnel d'achat | Moyenne | Élevé | Checklist de régression systématique |
| R2 | Calcul erroné des totaux (frais de livraison) | Moyenne | Élevé | Cas dédiés + vérification manuelle |
| R3 | Fuite d'accès back-office | Faible | Critique | Tests de contrôle d'accès (rôle/route) |
| R4 | Rupture de stock non gérée | Moyenne | Moyen | Tests de stock/lots |
| R5 | Problèmes d'encodage des accents | Faible | Moyen | Vérification UTF-8 sur toutes les pages |
| R6 | Incompatibilité mobile | Moyenne | Moyen | Tests responsive multi-écrans |

---

## 11. Livrables

1. Ce plan de test (versionné).
2. Jeu de cas de test (section 14) complété.
3. Rapport d'exécution (section 13.5).
4. Liste des anomalies (section 13.3).
5. Matrice de traçabilité (section 13.4).
6. Procès-verbal de recette signé (section 17).

---

## 12. Calendrier (exemple)

| Phase | Durée | Livrable |
|---|---|---|
| Conception des cas | `{{ 2 j }}` | Cas de test |
| Exécution fonctionnelle | `{{ 4 j }}` | Rapport d'exécution |
| Corrections + retest | `{{ 3 j }}` | Anomalies clôturées |
| UAT client | `{{ 2 j }}` | PV de recette |

---

## 13. Modèles à utiliser

### 13.1 Modèle de cas de test

| Champ | Valeur |
|---|---|
| **ID** | `{{ MODULE-XX }}` |
| **Titre** | `{{ ... }}` |
| **Priorité** | `{{ P1..P4 }}` |
| **Préconditions** | `{{ ... }}` |
| **Données** | `{{ ... }}` |
| **Étapes** | 1. … 2. … 3. … |
| **Résultat attendu** | `{{ ... }}` |
| **Résultat obtenu** | `{{ ... }}` |
| **Statut** | `{{ Réussi / Échoué / Bloqué }}` |
| **Anomalie liée** | `{{ BUG-XX }}` |
| **Preuve** | `{{ capture / vidéo }}` |

### 13.2 Modèle de session / campagne

| Champ | Valeur |
|---|---|
| Campagne | `{{ nom }}` |
| Build / version | `{{ vX.Y }}` |
| Environnement | `{{ Local / Staging }}` |
| Testeur | `{{ nom }}` |
| Date | `{{ date }}` |
| Navigateur / OS | `{{ ... }}` |
| Cas exécutés | `{{ n }}` |
| Réussis / Échoués / Bloqués | `{{ n }} / {{ n }} / {{ n }}` |

### 13.3 Modèle d'anomalie (bug)

| Champ | Valeur |
|---|---|
| ID | `BUG-{{ 001 }}` |
| Titre | `{{ court et explicite }}` |
| Environnement | `{{ navigateur / OS / URL }}` |
| Sévérité / Priorité | `S{{ 1-4 }} / P{{ 1-4 }}` |
| Cas lié | `{{ MODULE-XX }}` |
| Préconditions | `{{ ... }}` |
| Étapes de reproduction | 1. … 2. … 3. … |
| Résultat attendu | `{{ ... }}` |
| Résultat observé | `{{ ... }}` |
| Récurrence | `{{ Systématique / Intermittent }}` |
| Pièces jointes | `{{ captures, logs }}` |
| Statut | `{{ Nouveau }}` |

### 13.4 Matrice de traçabilité (extrait)

| Exigence | Cas de test | Statut | Anomalie |
|---|---|---|---|
| Tunnel d'achat complet | CART-01 → CHK-05 | `{{ }}` | `{{ }}` |
| Recherche produit | CAT-02 | `{{ }}` | `{{ }}` |
| Suivi de commande | TRK-01 | `{{ }}` | `{{ }}` |
| Accès back-office sécurisé | SEC-01 | `{{ }}` | `{{ }}` |

### 13.5 Modèle de rapport d'exécution

| Indicateur | Valeur |
|---|---|
| Cas prévus / exécutés | `{{ n }} / {{ n }}` |
| Réussis | `{{ n }} ({{ % }})` |
| Échoués | `{{ n }}` |
| Bloqués | `{{ n }}` |
| Anomalies ouvertes S1/S2/S3/S4 | `{{ n }}/{{ n }}/{{ n }}/{{ n }}` |
| Conclusion | `{{ Go / No-Go }}` |

---

## 14. Catalogue de cas de test (pré-rempli)

> Légende module : **AUTH** (comptes), **HOME** (accueil/contact), **CAT** (catalogue/recherche),
> **PRD** (fiche produit), **CART** (panier), **CHK** (commande), **TRK** (suivi), **ACC** (compte/profil),
> **ADM** (back-office), **SEC** (sécurité), **UX** (responsive/accessibilité).

### 14.1 Accueil & contact

| ID | Titre | Priorité | Étapes | Résultat attendu |
|---|---|---|---|---|
| HOME-01 | Chargement de l'accueil | P1 | Ouvrir `/` | Page 200, carrousel, sections visibles, aucun `�` |
| HOME-02 | Navigation menu | P2 | Cliquer chaque lien du header/footer | Toutes les pages cibles se chargent |
| HOME-03 | Contact valide | P1 | Remplir nom/e-mail/message → Envoyer | Message de succès, redirection `/#contact`, message enregistré + notification admin |
| HOME-04 | Contact champs vides | P2 | Soumettre le formulaire vide | Erreurs de validation, aucun enregistrement |
| HOME-05 | Contact e-mail invalide | P2 | Saisir `abc` comme e-mail | Erreur de validation e-mail |

### 14.2 Catalogue & recherche

| ID | Titre | Priorité | Étapes | Résultat attendu |
|---|---|---|---|---|
| CAT-01 | Boutique affichée | P1 | Ouvrir `/boutique` | Grille produits, compteur, pastilles catégories, tri |
| CAT-02 | Recherche simple | P1 | Saisir un terme dans la barre → Entrer | Résultats filtrés, terme affiché, `X produit(s)` |
| CAT-03 | Recherche sans résultat | P2 | Saisir `zzzzzz` | État vide « Aucun produit trouvé » + bouton retour |
| CAT-04 | Filtre catégorie | P1 | Cliquer une pastille catégorie | Produits de la catégorie uniquement, pastille active |
| CAT-05 | Tri prix croissant/décroissant | P2 | Choisir un tri | Ordre des prix correct, page conservée |
| CAT-06 | Tri A→Z et populaires | P3 | Choisir tri nom / populaires | Ordre alphabétique / vues correct |
| CAT-07 | Pagination | P2 | Cliquer page 2 | Nouvelle page, filtres (`q`, `sort`) conservés |
| CAT-08 | Effacer filtres | P2 | Cliquer « Réinitialiser » | Retour à la boutique complète |

### 14.3 Fiche produit

| ID | Titre | Priorité | Étapes | Résultat attendu |
|---|---|---|---|---|
| PRD-01 | Affichage produit | P1 | Ouvrir `/produit/{slug}` | Nom, prix, image, description, stock, catégorie |
| PRD-02 | Produits associés | P3 | Faire défiler | Jusqu'à 4 produits de la même catégorie |
| PRD-03 | Produit inactif | P2 | Ouvrir l'URL d'un produit désactivé | Réponse 404 |
| PRD-04 | Ajout panier depuis fiche | P1 | Choisir quantité → Ajouter | Compteur panier mis à jour, message succès |

### 14.4 Panier

| ID | Titre | Priorité | Étapes | Résultat attendu |
|---|---|---|---|---|
| CART-01 | Ajouter un produit | P1 | Ajouter depuis catalogue | Article listé, sous-total correct, compteur +1 |
| CART-02 | Modifier quantité | P1 | Changer la quantité puis appliquer | Sous-total recalculé, compteur à jour |
| CART-03 | Supprimer une ligne | P1 | Cliquer supprimer | Ligne retirée, totaux recalculés |
| CART-04 | Vider le panier | P2 | Cliquer « Vider » | Panier vide, compteur à 0 |
| CART-05 | Persistance session | P2 | Ajouter, naviguer, revenir | Panier conservé |
| CART-06 | Quantité invalide | P2 | Saisir 0 ou négatif | Refus/validation, pas de total incohérent |
| CART-07 | Produit en rupture | P2 | Tenter d'ajouter un produit en rupture | Message clair, ajout bloqué ou limité |

### 14.5 Commande (checkout)

| ID | Titre | Priorité | Étapes | Résultat attendu |
|---|---|---|---|---|
| CHK-01 | Accès checkout panier vide | P2 | Aller à `/commander` panier vide | Redirection/ message, pas de commande possible |
| CHK-02 | Commande valide (cash) | P1 | Remplir coordonnées + livraison + paiement → Valider | Commande créée, page de confirmation, numéro affiché |
| CHK-03 | Calcul total | P1 | Panier 2×5000 + livraison 1000 | Total = 11 000 FCFA affiché et enregistré |
| CHK-04 | Champs obligatoires | P1 | Valider avec champs vides | Erreurs de validation, aucune commande |
| CHK-05 | E-mail/téléphone invalides | P2 | Saisir formats incorrects | Erreurs de validation adaptées |
| CHK-06 | Modes de paiement | P2 | Tester cash / tmoney / flooz / card | Mode enregistré correctement |
| CHK-07 | Confirmation accessible | P2 | Ouvrir `/commande/{num}` | Détail de commande cohérent |

### 14.6 Suivi de commande

| ID | Titre | Priorité | Étapes | Résultat attendu |
|---|---|---|---|---|
| TRK-01 | Suivi par numéro valide | P1 | Footer → saisir un numéro existant | Statut et détail affichés |
| TRK-02 | Numéro inexistant | P2 | Saisir `CMD-NOTEXIST` | Message « introuvable » / 404 géré proprement |
| TRK-03 | Mes commandes (connecté) | P1 | Se connecter → `/mes-commandes` | Liste des commandes du client uniquement |
| TRK-04 | Mes commandes (anonyme) | P2 | Ouvrir `/mes-commandes` déconnecté | Redirection vers `/login` |

### 14.7 Comptes & profil

| ID | Titre | Priorité | Étapes | Résultat attendu |
|---|---|---|---|---|
| AUTH-01 | Inscription valide | P1 | Créer un compte | Compte créé, connexion, accès `/dashboard` |
| AUTH-02 | Inscription e-mail existant | P2 | Réutiliser un e-mail | Erreur « déjà utilisé » |
| AUTH-03 | Connexion valide | P1 | Se connecter | Redirection correcte (client → dashboard) |
| AUTH-04 | Connexion invalide | P1 | Mauvais mot de passe | Message d'erreur, pas de connexion |
| AUTH-05 | Mot de passe oublié | P2 | Demander un lien | Message de confirmation, e-mail loggé |
| AUTH-06 | Réinitialisation | P2 | Ouvrir `/reset-password/{token}` avec token valide | Formulaire affiché, mot de passe changé |
| AUTH-07 | Déconnexion | P1 | Cliquer « Déconnexion » | Session fermée, retour accueil |
| ACC-01 | Modifier profil | P2 | Changer nom/e-mail → Enregistrer | Données mises à jour |
| ACC-02 | Changer mot de passe | P2 | Ancien + nouveau valides | Mot de passe modifié |
| ACC-03 | Supprimer compte | P3 | Confirmer suppression | Compte supprimé, déconnexion |

### 14.8 Back-office admin

| ID | Titre | Priorité | Étapes | Résultat attendu |
|---|---|---|---|---|
| ADM-01 | Accès admin | P1 | Connexion admin → `/admin` | Tableau de bord accessible |
| ADM-02 | CRUD produit | P1 | Créer/modifier/supprimer un produit | Opérations persistées, liste à jour |
| ADM-03 | Images produit | P2 | Ajouter/supprimer/définir principale | Galerie correcte côté boutique |
| ADM-04 | CRUD catégorie | P2 | Créer/modifier/supprimer | Catégorie visible côté boutique |
| ADM-05 | Gestion stocks | P1 | Ajuster le stock d'un produit | Stock et mouvement enregistrés |
| ADM-06 | Inventaire & lots | P2 | Consulter `/admin/inventaire`, lots | Données cohérentes |
| ADM-07 | Commandes admin | P1 | Ouvrir une commande, changer statut | Statut mis à jour, visible côté client |
| ADM-08 | Utilisateurs | P2 | Créer/modifier un utilisateur | Rôle/statut enregistrés |
| ADM-09 | Paramètres | P2 | Modifier nom/frais de livraison | Appliqué au site/checkout |
| ADM-10 | Notifications | P2 | Nouveau message contact → cloche | Notification présente, « tout marquer lu » |
| ADM-11 | Bannières | P3 | CRUD bannière | Affichage accueil conforme |

### 14.9 Sécurité & contrôle d'accès

| ID | Titre | Priorité | Étapes | Résultat attendu |
|---|---|---|---|---|
| SEC-01 | Admin accessible sans rôle | P1 | Client connecté → `/admin` | Accès refusé (403/redirection) |
| SEC-02 | Admin sans connexion | P1 | Anonyme → `/admin` | Redirection vers `/login` |
| SEC-03 | Protection CSRF | P2 | Soumettre un POST sans jeton | Requête rejetée (419) |
| SEC-04 | XSS basique | P2 | Injecter `<script>` dans contact/profil | Contenu échappé, script non exécuté |
| SEC-05 | Accès commande d'autrui | P2 | Client A ouvre commande de B via `/commande/{num}` | Comportement défini (masquage/refus) |
| SEC-06 | Injection SQL (champ recherche) | P2 | Saisir `' OR 1=1 --` | Aucune fuite, résultats normaux |

### 14.10 UX, responsive & accessibilité

| ID | Titre | Priorité | Étapes | Résultat attendu |
|---|---|---|---|---|
| UX-01 | Mobile 360px | P1 | Ouvrir les pages clés en 360px | Aucun débordement horizontal, boutons tactiles |
| UX-02 | Tablette 768px | P2 | Vérifier la grille | 2 colonnes cohérentes |
| UX-03 | Desktop 1440px | P2 | Vérifier la grille | 4 colonnes, alignements corrects |
| UX-04 | Navigation clavier | P2 | Tabuler sur recherche/menu/panier | Focus visible, ordre logique |
| UX-05 | Contrastes | P3 | Vérifier texte/fond | Ratio ≥ 4.5:1 (WCAG AA) |
| UX-06 | Encodage accents | P2 | Parcourir toutes les pages | Aucun caractère `�` ou `Ã©` |
| UX-07 | Images | P3 | Vérifier carrousel/produits | Images chargées, `alt` présents |

---

## 15. Checklist de régression (après chaque correction)

- [ ] Accueil + carrousel OK
- [ ] Recherche simple OK
- [ ] Filtre catégorie + tri OK
- [ ] Fiche produit + ajout panier OK
- [ ] Panier (modifier/supprimer/vider) OK
- [ ] Checkout + total + confirmation OK
- [ ] Suivi commande (public) OK
- [ ] Connexion / inscription / déconnexion OK
- [ ] « Mes commandes » OK
- [ ] Back-office (produits, commandes, stocks) OK
- [ ] `php artisan test` vert
- [ ] Aucun `�` sur les pages

---

## 16. Procédure d'exécution pour le testeur

1. Lire le plan et préparer l'environnement (section 7).
2. Pour chaque cas de la section 14 : noter l'ID, exécuter les étapes, comparer au résultat attendu.
3. Consigner `Réussi` / `Échoué` / `Bloqué` + preuve (capture/vidéo).
4. En cas d'échec : créer une anomalie (section 13.3), la rattacher au cas.
5. Mettre à jour la matrice de traçabilité (13.4).
6. En fin de campagne : remplir le rapport d'exécution (13.5).
7. Ne pas passer en prod tant que les critères de sortie (9.2) ne sont pas atteints.

### Bonnes pratiques

- Un cas = un objectif vérifiable.
- Reproduire un bug **2 fois** avant de le déclarer.
- Toujours indiquer navigateur, OS, URL et compte utilisé.
- Ne jamais modifier les données de production.

---

## 17. Critères de recette & sign-off

| Critère | Seuil | Atteint ? |
|---|---|---|
| Cas P1 réussis | 100 % | `{{ Oui/Non }}` |
| Cas P2 réussis | ≥ 90 % | `{{ Oui/Non }}` |
| Défauts S1/S2 ouverts | 0 | `{{ Oui/Non }}` |
| Taux de réussite global | ≥ 95 % | `{{ Oui/Non }}` |
| Suite automatisée | Verte | `{{ Oui/Non }}` |

**Décision :** `{{ GO / NO-GO }}`

| Rôle | Nom | Date | Signature |
|---|---|---|---|
| Chef de test | | | |
| Chef de projet | | | |
| Client / PO | | | |

---

## 18. Annexes

### 18.1 Cartographie des routes publiques

| Fonction | Méthode | URL |
|---|---|---|
| Accueil | GET | `/` |
| Boutique | GET | `/boutique` |
| Catégorie | GET | `/categorie/{slug}` |
| Produit | GET | `/produit/{slug}` |
| Recherche | GET | `/recherche?q=` |
| Contact | POST | `/contact` |
| Panier | GET | `/panier` |
| Ajouter panier | POST | `/panier/ajouter` |
| Modifier panier | POST | `/panier/modifier` |
| Supprimer panier | POST | `/panier/supprimer` |
| Vider panier | GET | `/panier/supprimer-tout` |
| Nombre panier | GET | `/panier/nombre` |
| Checkout | GET | `/commander` |
| Traiter commande | POST | `/commander/traiter` |
| Confirmation | GET | `/commande/{num}` |
| Suivi | GET | `/suivi-commande/{num}` |
| Mes commandes | GET | `/mes-commandes` (auth) |
| Profil | GET/PATCH/DELETE | `/profile` (auth) |

### 18.2 Routes back-office (préfixe `/admin`, middleware `auth` + `admin`)

`/admin` · `/admin/categories` · `/admin/products` · `/admin/inventaire` · `/admin/batches`
`/admin/stocks` · `/admin/stock-mouvements` · `/admin/orders` · `/admin/users`
`/admin/parametres` · `/admin/banners` · `/admin/notifications/read`

### 18.3 Référentiels métier

**Statuts de commande :** `pending`, `confirmed`, `processing`, `preparation`, `shipped`, `delivered`, `cancelled`.

**Modes de paiement :** `cash`, `tmoney`, `flooz`, `card`.

**Statuts de paiement :** `pending`, `paid`, `failed`, `refunded`.

### 18.4 Test automatisé existant

- Suite PHPUnit : `php artisan test` (tests Feature/Unit).
- Fichier de parcours métier : `tests/Feature/StoreFlowTest.php`
  (accueil, contact, panier + commande, catalogue/recherche).

---

*Fin du document.*
