# Plan d'implémentation : Comptes et validation des projets (lot 1)

**Branche** : `001-comptes-projets-validation` | **Date** : 2027-01-01 | **Spécification** : [spec.md](./spec.md)

**Note** : ce plan décrit la conception du lot 1. Aucun fichier applicatif n'est modifié par
`/speckit.plan` ; l'implémentation sera découpée en petits commits lors de `/speckit.tasks` puis de
l'exécution.

## Résumé

Le lot 1 livre le socle de Sahel Innov : inscription publique limitée au rôle porteur, connexion et
déconnexion, gestion paginée des comptes et des rôles par l'administrateur, création et modification
d'un brouillon de projet par son porteur, soumission, examen par l'administrateur avec validation
ou rejet motivé, et correction/resoumission d'un projet rejeté. Le tout repose sur l'authentification
native de Laravel (sessions, hachage, validation, limitation de débit) écrite simplement en Blade,
sans Breeze, Jetstream, Fortify ni aucun paquet supplémentaire. Le schéma PostgreSQL reproduit
fidèlement `docs/Sahel_Innov_base.sql`. Le statut `valide` est enregistré mais aucune vitrine
publique n'est exposée dans ce lot.

## Contexte technique

**Langage / version** : PHP 8.3+, Laravel 13 (versions déjà présentes dans `composer.json`)

**Dépendances principales** : Laravel, Blade, Tailwind CSS (déjà installés via `package.json`), PHPUnit.
Aucune dépendance supplémentaire (pas de starter kit d'authentification, pas de package de rôles,
pas de bibliothèque de formulaire).

**Stockage** : PostgreSQL (base principale `sahel_innov` en local, base de test dédiée
`sahel_innov_test`). Sessions Laravel en base via la table d'infrastructure `sessions` déjà
présente. Aucun fichier joint dans ce lot.

**Tests** : PHPUnit, base PostgreSQL de test distincte configurée dans `phpunit.xml` et
`.env.testing` (non versionné). Les tests utilisent `RefreshDatabase` uniquement sur la base de
test ; la base principale ne doit jamais être effacée ni utilisée par les tests.

**Plateforme cible** : application web Laravel rendue côté serveur, navigateurs récents sur
ordinateur et mobile dès 360 px, déployée sur Railway (Linux).

**Type de projet** : application web monolithique MVC Laravel (Blade + Tailwind).

**Objectifs de performance** : pages principales affichées en moins de 3 secondes dans
l'environnement de démonstration ; listes paginées (15 comptes/page, 10 projets/page).

**Contraintes** : interface intégralement en français ; utilisable dès 360 px ; CSRF sur tous les
formulaires ; autorisations côté serveur par policies ; validation par form requests ; limitation
des tentatives de connexion et des inscriptions ; PostgreSQL uniquement ; aucun secret dans Git ;
un commit par étape ; accord préalable avant toute action destructive.

**Échelle** : plateforme académique ENSPM, quelques centaines de comptes et projets, un seul
développeur, démonstration le 5 janvier 2027.

## Contrôle de constitution

*PORTE : doit passer avant la phase 0, puis être revérifié après la phase 1.*

| Principe | Statut | Justification |
|----------|--------|---------------|
| I. Périmètre maîtrisé | PASS | F01 à F04 et RG01 à RG07 uniquement ; exclusions explicites respectées ; pas de vitrine |
| II. Stack imposée et minimaliste | PASS | Laravel, Blade, Tailwind, PostgreSQL, PHPUnit déjà présents ; aucun paquet ajouté |
| III. Simplicité et lisibilité | PASS | Auth native, contrôleurs fins, form requests, policies, constantes de statuts |
| IV. Conformité des données et RG | PASS | Schéma SQL reproduit à l'identique ; RG01 à RG07 couvertes par contraintes et policies |
| V. Sécurité par défaut | PASS | Policies, form requests, CSRF Blade, hachage, régénération de session, limitation de débit |
| VI. Tests sur base PostgreSQL dédiée | PASS | `phpunit.xml` basculé sur PostgreSQL de test ; un test par règle RG01–RG07 |
| VII. Interface en français et accessible | PASS | Libellés français, Tailwind, mise en page dès 360 px, listes paginées |
| VIII. Déploiement maîtrisé | PASS | Aucun secret versionné ; configuration Railway par variables d'environnement |
| IX. Méthode incrémentale et prudence | PASS | Découpage en étapes commitables ; aucune réinitialisation de la base principale |

Aucune violation à justifier.

## Structure du projet

### Documentation (cette fonctionnalité)

```text
specs/001-comptes-projets-validation/
├── spec.md
├── plan.md
├── research.md
├── data-model.md
├── quickstart.md
├── contracts/
│   └── web-routes.md
└── checklists/
    └── requirements.md
```

### Code source (racine du dépôt)

```text
app/
├── Http/
│   ├── Controllers/
│   │   ├── AuthController.php
│   │   ├── ProjetController.php
│   │   └── Admin/
│   │       ├── CompteController.php
│   │       └── ValidationProjetController.php
│   ├── Middleware/              # middlewares natifs Laravel, pas de middleware custom si inutile
│   └── Requests/
│       ├── RegisterRequest.php
│       ├── LoginRequest.php
│       ├── StoreProjetRequest.php
│       ├── UpdateProjetRequest.php
│       ├── RejectProjetRequest.php
│       └── UpdateRoleRequest.php
├── Models/
│   ├── User.php
│   ├── Domaine.php
│   └── Projet.php
└── Policies/
    ├── ProjetPolicy.php
    └── UserPolicy.php

database/
├── factories/
│   ├── UserFactory.php
│   ├── DomaineFactory.php
│   └── ProjetFactory.php
├── migrations/
│   ├── 0001_01_01_000000_create_users_table.php     # existant, complété ou ajusté par migration
│   └── ..._align_sahel_innov_schema.php            # schéma métier conforme au SQL
└── seeders/
    └── DatabaseSeeder.php

resources/
├── css/app.css
└── views/
    ├── layouts/app.blade.php
    ├── auth/
    │   ├── register.blade.php
    │   └── login.blade.php
    ├── projets/
    │   ├── index.blade.php
    │   ├── create.blade.php
    │   ├── edit.blade.php
    │   └── show.blade.php
    └── admin/
        ├── comptes/index.blade.php
        └── projets/index.blade.php

routes/web.php
phpunit.xml
tests/
├── Feature/
│   ├── AuthTest.php
│   ├── ComptesRolesTest.php
│   ├── ProjetPorteurTest.php
│   └── ProjetValidationTest.php
└── Unit/
    └── ProjetStatutTest.php
```

**Décision de structure** : application Laravel monolithique existante, sans couche service ni
repository. Contrôleurs fins + form requests + policies + modèles Eloquent. Routes web nommées en
français, noms de classes en conventions Laravel.

## Décisions de conception clés

### Authentification

- Guard `web` standard de Laravel (`Auth::attempt`, `Auth::login`, `Auth::logout`).
- Inscription : formulaire Blade avec `name`, `email`, `password`, `password_confirmation`, case à
  cocher des conditions non requise pour ce lot. Rôle forcé à `porteur` côté serveur, jamais lu
  depuis la requête (RG02).
- Connexion : formulaire `email` et `password`, régénération de session après succès, message
  d'erreur générique en cas d'échec.
- Déconnexion : `POST` protégé CSRF, invalidation et régénération du jeton de session.
- Limitation : `RateLimiter` natif pour la connexion (par combinaison e-mail/IP, 5 tentatives par
  minute) et middleware `throttle` natif sur l'inscription (10 tentatives par minute par IP).
- Aucun paquet d'authentification supplémentaire, aucune réinitialisation de mot de passe, aucune
  vérification d'e-mail (hors périmètre de la spécification).

### Rôles et autorisations

- Rôles stockés en base : `porteur`, `mentor`, `administrateur` (contrainte `CHECK` PostgreSQL).
- Contrôle côté serveur par `ProjetPolicy` (voir, modifier, soumettre, examiner) et `UserPolicy`
  (lister les comptes, changer un rôle).
- Un administrateur ne peut pas modifier son propre rôle (garde-fou contre la perte du dernier
  administrateur).
- Toute route protégée exige une session authentifiée ; un visiteur est redirigé vers la connexion.

### Schéma de données PostgreSQL

- Les migrations créent/alignent les six tables métier exactement comme `docs/Sahel_Innov_base.sql` :
  types, longueurs, `BIGSERIAL`, clés étrangères, `ON DELETE RESTRICT/SET NULL/CASCADE`, index et
  contraintes `CHECK` (`role`, `statut`, `rejet_motive`, `mentor_si_valide`).
- L'unicité de l'e-mail sans tenir compte de la casse (RG01) est assurée par l'index unique
  d'expression `users_email_unique ON users (LOWER(email))`, créé par SQL brut dans la migration, et
  par la normalisation des e-mails en minuscules dans les form requests.
- La migration existante `users` a déjà été exécutée sur la base principale locale. Pour ne jamais
  effacer la base principale, la conformité est apportée par une nouvelle migration incrémentale :
  ajout de `telephone` et `role`, passage de `name` à `VARCHAR(150)`, remplacement de l'index unique
  `email` par l'index d'expression. Le retrait de la colonne `email_verified_at` et de l'index
  devenu inutile est planifié dans cette migration mais son exécution sur la base principale sera
  confirmée avec le responsable avant toute suppression (principe IX) ; la base de test, elle, est
  construite depuis zéro et ne contient que le schéma conforme.
- Les tables d'infrastructure Laravel nécessaires (`sessions`, `cache`, `jobs`) restent en place
  pour le fonctionnement du framework ; elles ne font pas partie des six tables métier.
- Les tables `jalons`, `commentaires` et `demandes_contact`, sans usage dans le lot 1, sont créées
  conformément au schéma SQL pour que la base soit complète, mais aucune route ni vue ne les expose.

### Statuts et transitions

- Statuts stockés exactement comme dans le SQL : `brouillon`, `soumis`, `valide`, `rejete`.
  L'interface affiche les libellés français « brouillon », « soumis », « validé », « rejeté ».
- Transitions autorisées : `brouillon → soumis`, `rejete → soumis` (efface `motif_rejet`),
  `soumis → valide`, `soumis → rejete` (motif obligatoire).
- Toute autre transition est refusée côté serveur (403 via policy ou contrôle de statut).
- `mentor_id` reste nul dans ce lot ; le contrôle `mentor_si_valide` est présent en base pour le
  lot 2.

### Interface et pagination

- Layout Blade unique avec Tailwind CSS déjà configuré par Vite, en français, responsive dès
  360 px (navigation empilée, tableaux remplacés par des cartes/listes sur petit écran).
- Formulaires avec `@csrf`, labels explicites, messages d'erreur Laravel en français
  (`lang/fr/validation.php` ou messages personnalisés sans paquet externe).
- Listes paginées avec pagination Laravel et query string conservée.

### Données de démonstration

- `DatabaseSeeder` idempotent via `firstOrCreate`/`updateOrCreate` : un administrateur, un porteur,
  un mentor, trois domaines et plusieurs projets couvrant `brouillon`, `soumis`, `valide`, `rejete`
  avec motif.
- Identifiants de démonstration fictifs documentés dans `quickstart.md` et surchargeables par
  variables d'environnement ; aucun secret réel versionné.

### Tests

- `phpunit.xml` configure `DB_CONNECTION=pgsql` et `DB_DATABASE=sahel_innov_test` ; les identifiants
  proviennent de `.env.testing` (ignoré par Git) ou des variables de CI.
- Tests fonctionnels avec `RefreshDatabase` uniquement sur la base de test :
  - `AuthTest` : inscription (rôle porteur forcé, e-mail invalide, doublon de casse), connexion,
    déconnexion, limitation des tentatives, accès protégé.
  - `ComptesRolesTest` : liste paginée, changement de rôle, refus pour non-administrateur, refus
    d'auto-modification du rôle, rôle invalide (RG02).
  - `ProjetPorteurTest` : création brouillon, validation des champs, modification autorisée en
    brouillon/rejeté (RG04), refus en soumis/validé, soumission (RG03, RG06), motif visible après
    rejet (RG05), accès d'un autre porteur refusé (RG09 anticipée sur le propriétaire).
  - `ProjetValidationTest` : liste des soumis, validation (RG03), rejet motivé (RG05), rejet sans
    motif refusé, resoumission après rejet (RG06), refus pour non-administrateur, double traitement
    refusé, contrôle `valide` uniquement visible côté administration (RG07).
  - `ProjetStatutTest` (unitaire) : constantes/libellés de statuts et calcul de transition.
- Chaque règle RG01 à RG07 possède au moins un test qui échoue si la règle est violée.

## Phase 0 : Recherche et décisions

Voir [research.md](./research.md). Toutes les inconnues du contexte technique sont résolues
(aucun `NEEDS CLARIFICATION` restant).

## Phase 1 : Modèle de données, contrats et guide de validation

- [data-model.md](./data-model.md) : entités, attributs, relations, contraintes et transitions.
- [contracts/web-routes.md](./contracts/web-routes.md) : routes web, accès, validation, réponses.
- [quickstart.md](./quickstart.md) : préparation de la base de test, lancement, scénarios de
  validation et données de démonstration.

## Contrôle de constitution après conception

| Principe | Statut | Vérification |
|----------|--------|--------------|
| I. Périmètre maîtrisé | PASS | Contrats limités à F01–F04, RG01–RG07 ; aucune route vitrine/jalon/contact/fichier |
| II. Stack imposée | PASS | Aucun paquet ajouté ; Tailwind et Laravel existants uniquement |
| III. Simplicité | PASS | Pas de service/repository, contrôleurs fins, form requests et policies natifs |
| IV. Conformité données | PASS | Schéma SQL repris champ par champ, index d'expression et contraintes CHECK |
| V. Sécurité | PASS | Policies, form requests, CSRF, hachage, sessions régénérées, limitation de débit |
| VI. Tests PostgreSQL dédié | PASS | Base `sahel_innov_test` distincte, tests RG01–RG07 prévus |
| VII. Interface française 360 px | PASS | Layout Tailwind responsive, textes français, pagination |
| VIII. Déploiement sans secret | PASS | Variables d'environnement, `.env` ignoré, démo fictive documentée |
| IX. Méthode incrémentale | PASS | Étapes commitables ; retrait de colonne soumis à accord préalable |

## Suivi de complexité

Aucune violation de la constitution. Aucune abstraction ou dépendance supplémentaire n'est
introduite.
