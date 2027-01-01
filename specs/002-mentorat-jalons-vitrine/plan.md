# Plan d'implémentation : Mentorat, jalons et vitrine publique (lot 2)

**Branche** : `002-mentorat-jalons-vitrine` | **Date** : 2027-01-01 | **Spécification** : [spec.md](./spec.md)

**Note** : ce plan décrit la conception du lot 2. Aucun fichier applicatif n'est modifié par
`/speckit.plan` ; l'implémentation sera découpée en 25 tâches maximum lors de `/speckit.tasks` puis
exécutée par petits commits.

## Résumé

Le lot 2 active le suivi des projets validés et leur valorisation publique. Un administrateur
attribue ou remplace un mentor sur un projet validé ; le porteur crée, modifie et coche des jalons ;
le mentor attribué consulte ses projets et commente les jalons ; l'avancement est calculé à partir
des jalons. Le suivi reste privé (porteur, mentor attribué, administrateur), et un mentor encore
attribué ne peut pas changer de rôle. Une vitrine publique, accessible sans connexion, liste et
recherche uniquement les projets validés, avec filtre de domaine, pagination et fiche projet sans
e-mail ni téléphone.

Le schéma PostgreSQL du lot 1 contient déjà les tables `jalons` et `commentaires`, la colonne
`projets.mentor_id` et les contraintes associées : **aucune nouvelle migration n'est nécessaire**.
L'implémentation reste en Laravel/Blade/Tailwind natif, sans dépendance supplémentaire.

## Contexte technique

**Langage / version** : PHP 8.3+, Laravel 13 (versions déjà présentes dans `composer.json`)

**Dépendances principales** : Laravel, Blade, Tailwind CSS (déjà installés via `package.json`),
PHPUnit. Aucune dépendance supplémentaire.

**Stockage** : PostgreSQL (`sahel_innov` en local, `sahel_innov_test` pour les tests). Les tables
`jalons`, `commentaires` et `projets.mentor_id` existent déjà avec les index, clés étrangères et
contraintes `CHECK` (`mentor_si_valide`, `statut`, etc.). Aucun stockage de fichiers.

**Tests** : PHPUnit avec `RefreshDatabase`, uniquement sur la base PostgreSQL dédiée
`sahel_innov_test` protégée par `tests/TestCase.php`. Aucune commande destructive sur
`sahel_innov`.

**Plateforme cible** : application web Laravel monolithique rendue côté serveur (Blade +
Tailwind), utilisable dès 360 px, déployée sur Railway.

**Type de projet** : application web monolithique MVC Laravel.

**Objectifs de performance** : pages principales en moins de 3 secondes dans l'environnement de
démonstration ; vitrine paginée par 9 projets, listes administratives par 15, listes mentor par 10 ;
calcul de l'avancement sans colonne stockée (chargement groupé des jalons pour éviter les requêtes
par projet).

**Contraintes** : interface en français ; responsive 360 px ; CSRF ; validation par form requests ;
autorisations par policies côté serveur ; aucune dépendance ajoutée ; aucun secret dans Git ; un
commit par étape ; aucune action destructive sans accord ; découpage en 25 tâches maximum.

**Échelle** : plateforme académique ENSPM, quelques centaines de comptes et projets, un seul
développeur, démonstration le 5 janvier 2027.

## Contrôle de constitution

*PORTE : doit passer avant la phase 0, puis être revérifié après la phase 1.*

| Principe | Statut | Justification |
|----------|--------|---------------|
| I. Périmètre maîtrisé | PASS | F05–F08 et RG07–RG11 uniquement ; demande de contact, pièces jointes, tableau de bord exclus |
| II. Stack imposée et minimaliste | PASS | Laravel, Blade, Tailwind, PostgreSQL, PHPUnit existants ; aucune dépendance ajoutée |
| III. Simplicité et lisibilité | PASS | Modèles Eloquent simples, contrôleurs fins, form requests, policies, calcul dans `Projet::avancement()` |
| IV. Conformité des données et RG | PASS | Réutilisation du schéma SQL existant et de la contrainte `mentor_si_valide` ; RG07–RG11 contrôlées en base, policies et requêtes |
| V. Sécurité par défaut | PASS | Policies serveur, form requests, CSRF, scoping des jalons, requêtes publiques sans coordonnées |
| VI. Tests sur base PostgreSQL dédiée | PASS | Tests PHPUnit sur `sahel_innov_test`, un test par RG07–RG11 et par cas d'autorisation |
| VII. Interface en français et accessible | PASS | Composants Blade existants, libellés français, 360 px, pagination, états vides explicites |
| VIII. Déploiement maîtrisé | PASS | Aucun secret ni dépendance ajoutés ; configuration Railway inchangée |
| IX. Méthode incrémentale et prudence | PASS | Plan découpable en ≤ 25 tâches commitables ; aucune migration ni réinitialisation |

Aucune violation à justifier.

## Structure du projet

### Documentation (cette fonctionnalité)

```text
specs/002-mentorat-jalons-vitrine/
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
│   │   ├── ProjetController.php                 # ajout du lien/accès au suivi (existant)
│   │   ├── SuiviProjetController.php            # affichage du suivi privé
│   │   ├── JalonController.php                  # création, modification, cochage des jalons
│   │   ├── CommentaireController.php            # commentaire du mentor
│   │   ├── VitrineController.php                # vitrine publique et fiche projet
│   │   ├── Mentor/
│   │   │   └── ProjetController.php             # liste des projets attribués au mentor
│   │   └── Admin/
│   │       ├── MentorProjetController.php       # attribution/remplacement du mentor
│   │       └── CompteController.php             # garde-fou rôle mentor attribué (existant)
│   └── Requests/
│       ├── UpdateMentorRequest.php
│       ├── StoreJalonRequest.php
│       ├── UpdateJalonRequest.php
│       └── StoreCommentaireRequest.php
├── Models/
│   ├── Projet.php                               # relations jalons/mentor, avancement()
│   ├── Jalon.php                                # nouveau modèle
│   ├── Commentaire.php                          # nouveau modèle
│   └── User.php                                 # relation projets encadrés
└── Policies/
    ├── ProjetPolicy.php                         # suivre, gererJalons, commenter, attribuerMentor
    └── UserPolicy.php                           # refus changement de rôle mentor attribué

database/
├── factories/
│   ├── JalonFactory.php                         # nouveau
│   └── CommentaireFactory.php                   # nouveau
└── seeders/                                     # aucune modification requise dans ce lot

resources/
└── views/
    ├── layouts/app.blade.php                    # liens Vitrine, suivi mentor et attribution admin
    ├── projets/
    │   ├── index.blade.php                      # bouton Suivi pour projet validé
    │   └── show.blade.php                       # bouton Suivi pour projet validé
    ├── suivi/
    │   └── show.blade.php                       # suivi, jalon, commentaires, avancement
    ├── mentor/
    │   └── projets/index.blade.php              # projets attribués au mentor
    ├── admin/
    │   └── mentors/index.blade.php              # attribution/remplacement du mentor
    └── vitrine/
        ├── index.blade.php                      # liste publique, recherche, filtre, pagination
        └── show.blade.php                       # fiche publique sans coordonnées

routes/web.php                                   # routes publiques, suivi, mentor et administration
docs/design.md                                   # mise à jour de la navigation (lien Vitrine)
tests/
├── Feature/
│   ├── MentoratTest.php
│   ├── JalonTest.php
│   ├── CommentaireTest.php
│   ├── SuiviAccesTest.php
│   ├── VitrineTest.php
│   └── ComptesRolesTest.php                     # cas mentor attribué ajouté
└── Unit/
    └── ProjetAvancementTest.php
```

**Décision de structure** : application Laravel existante, sans couche service ni repository. La
logique d'avancement reste dans le modèle `Projet`, les autorisations dans les policies existantes
étendues, les validations dans des form requests dédiés et les contrôleurs restent fins.

## Décisions de conception clés

### Mentorat (F05, RG08)

- `ProjetPolicy::attribuerMentor()` autorise uniquement un administrateur sur un projet `valide` ;
  une page d'administration dédiée liste les projets validés et les comptes ayant le rôle `mentor`.
- `UpdateMentorRequest` exige `mentor_id` obligatoire, entier, existant et de rôle `mentor`. Aucune
  suppression sans remplacement n'est proposée : on attribue ou on remplace.
- La contrainte PostgreSQL `mentor_si_valide` reste le filet de sécurité en base.
- `UserPolicy::updateRole()` refuse le changement de rôle d'un compte dès qu'il est référencé comme
  mentor d'au moins un projet (`projetsEncadres()->exists()`), en plus du refus d'auto-modification
  déjà présent. Le formulaire est masqué avec un message explicite dans la liste des comptes ; le
  contrôle serveur reste prioritaire.

### Jalons et avancement (F06, RG10)

- Un jalon appartient à un projet (`belongsTo`), un projet a plusieurs jalons (`hasMany`).
- Seul le porteur propriétaire d'un projet `valide` peut créer, modifier ou cocher un jalon
  (`ProjetPolicy::gererJalons()`). Les routes imbriquées utilisent le scoping Laravel pour garantir
  que le jalon appartient au projet de l'URL.
- Validation : `titre` requis, chaîne de 200 caractères maximum et non composé uniquement d'espaces ;
  `echeance` facultative et date valide. Un nouveau jalon est créé avec `termine = false`.
- `Projet::avancement(): int` calcule `total === 0 ? 0 : round(termines / total * 100)` à partir des
  jalons, sans stockage. L'interface affiche le pourcentage et une barre de progression accessible.

### Mentor et suivi (F07, RG09)

- `ProjetPolicy::suivre()` autorise le porteur, le mentor attribué et l'administrateur uniquement
  lorsque le projet est `valide`.
- `ProjetPolicy::commenter()` réserve l'ajout de commentaire au mentor actuellement attribué au
  projet validé. `StoreCommentaireRequest` exige un contenu non vide après suppression des espaces.
- Un mentor consulte uniquement ses projets attribués via une route et une page dédiées.
- Les commentaires affichent l'auteur (nom) et la date, jamais l'adresse e-mail ni le téléphone.
- Le remplacement du mentor met à jour `mentor_id` : l'ancien mentor perd immédiatement l'accès
  (les policies comparent `mentor_id` à l'utilisateur courant).

### Vitrine publique (F08, RG07, RG11)

- Les routes publiques n'ont pas de middleware `auth`. La requête de liste filtre strictement
  `statut = valide` et ne charge que `domaine` (jamais la relation `porteur`).
- Recherche `recherche` insensible à la casse et partielle sur `titre`, `resume` et `equipe`
  (`ILIKE` PostgreSQL), filtre `domaine` par identifiant, combinables. Pagination 9 projets/page avec
  conservation de la query string.
- La fiche publique renvoie `404` si le projet n'est pas `valide` et n'affiche que titre, résumé,
  équipe et domaine. Aucun e-mail ni téléphone n'est rendu.
- La fiche publique n'expose ni jalons, ni commentaires, ni avancement : ces éléments restent dans
  le suivi privé.

### Interface et navigation

- Toutes les vues utilisent les composants existants (`x-button`, `x-field`, `x-card`,
  `x-alert`, `x-status-badge`) et le layout unique.
- Ajout d'un lien `Vitrine` pour tous ; `Mes projets` mène à `mentor.projets.index` pour un mentor ;
  un administrateur accède à l'attribution des mentors depuis l'espace d'administration.
- Les formulaires de jalon/commentaire sont visibles selon les policies ; les messages d'erreur et
  de succès sont en français ; les listes vides ont un message explicite.

### Tests

- Tests fonctionnels avec `RefreshDatabase` sur `sahel_innov_test` :
  - `MentoratTest` : attribution, remplacement, rôle mentor obligatoire, projet non validé refusé,
    non-administrateur refusé (RG08).
  - `JalonTest` : ajout, modification, cochage/décochage, titre vide refusé, projet non validé ou
    autre porteur refusé, scoping des jalons.
  - `ProjetAvancementTest` : 0 %, 1/3 arrondi, 1/2, 100 % et absence de stockage (RG10).
  - `CommentaireTest` : commentaire du mentor attribué, contenu vide refusé, autres rôles refusés,
    ancien mentor remplacé refusé (F07, RG09).
  - `SuiviAccesTest` : accès porteur/mentor attribué/administrateur, refus des autres et redirection
    des visiteurs, projet non validé refusé (RG09).
  - `VitrineTest` : accès public, seuls les validés, recherche, filtre, pagination avec paramètres,
    fiche publique sans e-mail/téléphone, accès direct non validé refusé, états vides (RG07, RG11).
  - `ComptesRolesTest` : refus de changer le rôle d'un mentor attribué, puis autorisation après
    remplacement.
- Chaque règle RG07 à RG11 possède au moins un test qui échoue si elle est violée.

## Phase 0 : Recherche et décisions

Voir [research.md](./research.md). Toutes les inconnues techniques sont résolues ; aucun
`NEEDS CLARIFICATION` ne subsiste.

## Phase 1 : Modèle de données, contrats et guide de validation

- [data-model.md](./data-model.md) : entités, colonnes SQL existantes, relations, contraintes,
  règles d'avancement et de validation.
- [contracts/web-routes.md](./contracts/web-routes.md) : routes publiques, de suivi, mentor et
  administration, accès, validation, réponses et paramètres de recherche.
- [quickstart.md](./quickstart.md) : scénarios de validation manuels et automatisés sur base dédiée.

## Contrôle de constitution après conception

| Principe | Statut | Vérification |
|----------|--------|--------------|
| I. Périmètre maîtrisé | PASS | Contrats limités à F05–F08, RG07–RG11 ; aucune route contact/fichier/dashboard |
| II. Stack imposée | PASS | Aucune dépendance ajoutée ; Laravel, Blade, Tailwind, PostgreSQL et PHPUnit existants |
| III. Simplicité | PASS | Pas de service/repository ; contrôleurs fins, policies étendues, modèle `Projet::avancement()` |
| IV. Conformité données | PASS | Schéma existant réutilisé sans migration ; contrainte `mentor_si_valide` et RG respectées |
| V. Sécurité | PASS | Policies, form requests, CSRF, scoping des jalons, requêtes publiques sans coordonnées |
| VI. Tests PostgreSQL dédié | PASS | `sahel_innov_test` uniquement, couverture RG07–RG11 et autorisations |
| VII. Interface française 360 px | PASS | Vues Tailwind existantes, composants réutilisés, pagination et messages français |
| VIII. Déploiement sans secret | PASS | Aucun secret ni configuration supplémentaire ; pas de fichiers joints |
| IX. Méthode incrémentale | PASS | Découpage prévu en 25 tâches maximum, sans migration ni action destructive |

## Suivi de complexité

Aucune violation de la constitution. Aucune abstraction, dépendance ou table supplémentaire n'est
introduite.
