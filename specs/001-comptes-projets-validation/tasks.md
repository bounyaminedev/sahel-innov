---

description: "Liste des tâches d'implémentation du lot 1"
---

# Tâches : Comptes et validation des projets (lot 1)

**Entrée** : Documents de conception dans `specs/001-comptes-projets-validation/`
(`plan.md`, `spec.md`, `research.md`, `data-model.md`, `contracts/web-routes.md`)

**Prérequis** : `plan.md`, `spec.md`, `research.md`, `data-model.md`,
`contracts/web-routes.md`, `quickstart.md`, `.specify/memory/constitution.md`

**Tests** : les tests sont OBLIGATOIRES (constitution, principe VI : chaque règle RG01–RG07 a un
test PHPUnit sur une base PostgreSQL de test dédiée). Les tests des histoires 1 à 4 sont écrits
d'abord et doivent échouer avant l'implémentation correspondante.

**Organisation** : les tâches sont regroupées par histoire utilisateur dans l'ordre de priorité de
`spec.md`. Chaque étape est petite et destinée à un commit Git dédié (principe IX) ; aucune action
destructive sur la base principale (`sahel_innov`) n'est autorisée sans accord préalable.

## Format : `[ID] [P?] [Story] Description`

- **[P]** : tâche parallélisable (fichiers distincts, sans dépendance sur une tâche incomplète)
- **[Story]** : histoire utilisateur associée (`US1` à `US5`)
- Chaque tâche indique un chemin de fichier exact
- Les champs contraints cités renvoient à `data-model.md` et à `Entité.champ`

## Phase 1 : Configuration (infrastructure partagée)

**Objectif** : préparer l'environnement de test PostgreSQL dédié, les messages français et le layout
Blade commun, sans ajouter de dépendance.

- [X] T001 Configurer `phpunit.xml` pour utiliser PostgreSQL et la base de test dédiée
  (`DB_CONNECTION=pgsql`, `DB_DATABASE=sahel_innov_test`, retirer `DB_URL` vide), sans jamais
  cibler `sahel_innov`.
- [X] T002 [P] Ajouter dans `tests/TestCase.php` un garde-fou qui fait échouer les tests si la
  connexion pointe sur la base principale `sahel_innov` ou si l'environnement n'est pas `testing`.
- [X] T003 [P] Mettre à jour `.env.example` pour PostgreSQL (`DB_CONNECTION=pgsql`, variables
  `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD` sans secret réel),
  ajouter `APP_LOCALE=fr` (à reporter dans `.env` local), et documenter les variables de test en
  commentaire.
- [X] T004 [P] Créer les traductions françaises `lang/fr/validation.php` et `lang/fr/auth.php`
  (messages de validation et d'authentification explicites, sans paquet externe).
- [X] T005 [P] Créer le layout Blade commun `resources/views/layouts/app.blade.php` en Tailwind CSS,
  entièrement en français, utilisable dès 360 px, avec zones de messages de session et d'erreurs.

---

## Phase 2 : Fondations (prérequis bloquants pour toutes les histoires)

**Objectif** : schéma PostgreSQL conforme à `docs/Sahel_Innov_base.sql`, modèles Eloquent,
factories, policies. Aucune histoire ne commence avant la fin de cette phase.

- [X] T006 Créer la migration incrémentale `database/migrations/2027_01_01_000001_align_users_table_with_schema.php` pour aligner `users`
  sur `data-model.md` (`User.name` long. 150, `User.email` long. 255, `User.password` long. 255,
  `User.telephone` long. 30 nullable, `User.role` long. 20 défaut `porteur` avec contrainte
  `CHECK`, `User.remember_token`, `User.created_at`, `User.updated_at`), remplacer l'index unique
  par `CREATE UNIQUE INDEX users_email_unique ON users (LOWER(email))` et retirer
  `email_verified_at` ; ne pas exécuter le retrait de colonne sur la base principale sans accord
  préalable de l'utilisateur.
- [X] T007 [P] Créer la migration `database/migrations/2027_01_01_000002_create_sahel_innov_business_tables.php` pour les tables
  `domaines`, `projets`, `jalons`, `commentaires`, `demandes_contact` avec tous les champs et
  contraintes de `data-model.md` : `Domaine.id`, `Domaine.nom`, `Domaine.created_at`,
  `Domaine.updated_at` ; `Projet.id`, `Projet.porteur_id`, `Projet.mentor_id`,
  `Projet.domaine_id`, `Projet.titre`, `Projet.resume`, `Projet.equipe`, `Projet.statut`,
  `Projet.motif_rejet`, `Projet.image`, `Projet.document`, `Projet.created_at`,
  `Projet.updated_at` ; `Jalon.id`, `Jalon.projet_id`, `Jalon.titre`, `Jalon.echeance`,
  `Jalon.termine`, `Jalon.created_at`, `Jalon.updated_at` ; `Commentaire.id`,
  `Commentaire.jalon_id`, `Commentaire.auteur_id`, `Commentaire.contenu`,
  `Commentaire.created_at`, `Commentaire.updated_at` ; `DemandeContact.id`,
  `DemandeContact.projet_id`, `DemandeContact.nom`, `DemandeContact.email`,
  `DemandeContact.message`, `DemandeContact.created_at`, `DemandeContact.updated_at`.
  Inclure index, clés étrangères, `ON DELETE RESTRICT/SET NULL/CASCADE` et contraintes `CHECK`
  (`role`, `statut`, `rejet_motive`, `mentor_si_valide`).
- [X] T008 [P] Mettre à jour `app/Models/User.php` : attributs `fillable`/`hidden`, cast `password`
  haché, constantes et helpers de rôles (`porteur`, `mentor`, `administrateur`), relation
  `projets()` ; champs conformes à `data-model.md` (`User.name`, `User.email`, `User.password`,
  `User.telephone`, `User.role`, `User.remember_token`).
- [X] T009 [P] Créer `app/Models/Domaine.php` : table `domaines`, `fillable` sur `Domaine.nom`,
  relation `projets()`, `created_at`/`updated_at` conformes à `data-model.md`.
- [X] T010 [P] Créer `app/Models/Projet.php` : table `projets`, `fillable` sur `Projet.titre`,
  `Projet.resume`, `Projet.equipe`, `Projet.statut`, `Projet.motif_rejet`, `Projet.porteur_id`,
  `Projet.mentor_id`, `Projet.domaine_id`, `Projet.image`, `Projet.document` ; constantes et
  libellés français des statuts (`brouillon`, `soumis`, `valide`, `rejete`), relations
  `porteur()`, `mentor()`, `domaine()` conformes à `data-model.md`.
- [X] T011 [P] Mettre à jour `database/factories/UserFactory.php` pour générer des comptes valides
  avec rôles autorisés et mot de passe haché, conformément à `data-model.md` (`User.role`,
  `User.name`, `User.email`, `User.password`).
- [X] T012 [P] Créer `database/factories/DomaineFactory.php` avec un nom unique conforme à
  `data-model.md` (`Domaine.nom`).
- [X] T013 [P] Créer `database/factories/ProjetFactory.php` avec des états `brouillon`, `soumis`,
  `valide`, `rejete` (motif non vide pour `rejete`), champs conformes à `data-model.md`
  (`Projet.titre`, `Projet.resume`, `Projet.equipe`, `Projet.statut`, `Projet.motif_rejet`,
  `Projet.porteur_id`, `Projet.domaine_id`).
- [X] T014 [P] Créer `app/Policies/ProjetPolicy.php` : méthodes de consultation, modification,
  soumission et examen (`view`, `update`, `soumettre`, `examiner`) traduisant RG04, RG06 et RG09
  (propriétaire, mentor attribué et administrateur pour la consultation ; porteur propriétaire et
  statuts `brouillon`/`rejete` pour la modification et la soumission ; administrateur pour
  l'examen).
- [X] T015 [P] Créer `app/Policies/UserPolicy.php` : `viewAny` et `updateRole` réservés au rôle
  `administrateur`, avec refus de modifier le rôle de l'administrateur connecté lui-même (RG02).

**Point de contrôle** : schéma conforme, modèles, factories et policies prêts ; les histoires
utilisateur peuvent être développées dans l'ordre de priorité.

### Données de démonstration (US5, juste après la phase 2)

- [X] T043 [US5] Mettre à jour `database/seeders/DatabaseSeeder.php` : données fictives
  idempotentes (`updateOrCreate`/`firstOrCreate`) avec un administrateur, un porteur, un mentor,
  les domaines Informatique, Énergie et Agriculture, et des projets dans les quatre statuts
  (motif non vide pour le projet rejeté) ; mot de passe de démonstration fictif surchargeable par
  `DEMO_PASSWORD` sans secret réel versionné ; citer `data-model.md` (`User.role`, `User.password`,
  `User.email`, `Domaine.nom`, `Projet.statut`, `Projet.motif_rejet`, `Projet.porteur_id`,
  `Projet.domaine_id`).

**Point de contrôle** : données de démonstration chargées sans erreur et rechargeables.

---

## Phase 3 : Histoire utilisateur 1 - S'inscrire, se connecter et se déconnecter (Priorité : P1) 🎯 MVP

**Objectif** : F01 livrée — inscription publique en compte porteur uniquement, connexion,
déconnexion et limitation des tentatives.

**Test indépendant** : créer un compte, vérifier le rôle `porteur`, se déconnecter, se reconnecter,
tenter un doublon d'e-mail avec une casse différente (refus), vérifier la limitation des tentatives
et la redirection des pages protégées.

### Tests de l'histoire utilisateur 1

> Écrire les tests d'abord et vérifier qu'ils échouent avant l'implémentation.

- [X] T016 [P] [US1] Créer `tests/Feature/AuthTest.php` : inscription valide avec rôle forcé
  `porteur` (RG01, RG02), e-mail déjà utilisé avec casse différente refusé (RG01), champs invalides
  refusés, connexion valide/invalide, déconnexion, accès protégé redirigé, limitation des
  tentatives de connexion et d'inscription ; citer `data-model.md` (`User.name`, `User.email`,
  `User.password`, `User.role`).

### Implémentation de l'histoire utilisateur 1

- [X] T017 [P] [US1] Créer `app/Http/Requests/RegisterRequest.php` : normalisation de l'e-mail en
  minuscules, règles conformes à `data-model.md` (`User.name` requis max 150, `User.email` requis
  e-mail max 255 unique insensible à la casse, `User.password` requis min 8 avec confirmation),
  messages en français.
- [X] T018 [P] [US1] Créer `app/Http/Requests/LoginRequest.php` : normalisation de l'e-mail et
  validation `User.email` requis e-mail, `User.password` requis chaîne, messages français.
- [X] T019 [US1] Créer `app/Http/Controllers/AuthController.php` : actions inscription, connexion,
  déconnexion ; forcer `User.role` à `porteur` (RG02) ; `Auth::attempt` et régénération de session ;
  `RateLimiter` natif (5 essais/min par e-mail+IP) avec message français ; `Auth::logout`,
  invalidation et régénération du jeton de session (dépend de T017, T018).
- [X] T020 [P] [US1] Créer `resources/views/auth/register.blade.php` : formulaire Blade avec
  `@csrf`, libellés et erreurs français, responsive 360 px, champs nom, e-mail, mot de passe,
  confirmation.
- [X] T021 [P] [US1] Créer `resources/views/auth/login.blade.php` : formulaire Blade avec `@csrf`,
  libellés et erreurs français, responsive 360 px, e-mail, mot de passe, case « Se souvenir de
  moi » facultative.
- [X] T022 [US1] Déclarer dans `routes/web.php` les routes `accueil`, `inscription.create`,
  `inscription.store` (middleware `throttle:10,1`), `connexion.create`, `connexion.store`,
  `deconnexion` conformément à `contracts/web-routes.md` (dépend de T019–T021).

### Premier déploiement sur Railway (après T022)

- [ ] T049 Réaliser le premier déploiement sur Railway : configurer le service web Laravel et la
  base PostgreSQL, définir les variables d'environnement sur Railway (`APP_KEY`, `APP_ENV`,
  `APP_DEBUG`, `APP_LOCALE=fr`, connexion PostgreSQL), exécuter les migrations au déploiement
  (`php artisan migrate --force` sans effacement), configurer HTTPS derrière le proxy Railway
  (`bootstrap/app.php` et `.gitignore`) et vérifier qu'aucun secret n'est présent dans Git.

**Point de contrôle** : `php artisan test --filter=AuthTest` passe sur la base de test ; parcours
F01 validé manuellement.

---

## Phase 4 : Histoire utilisateur 2 - Créer, modifier et soumettre un projet (Priorité : P1)

**Objectif** : F03 livrée — création d'un brouillon, modification et soumission par le porteur,
consultation du statut et du motif de rejet, contrôle d'accès par propriétaire.

**Test indépendant** : connecté en porteur, créer un brouillon, le modifier, le soumettre, vérifier
que la modification est ensuite refusée, qu'un autre porteur reçoit `403`, et que le motif de rejet
est visible après un rejet.

### Tests de l'histoire utilisateur 2

- [X] T023 [P] [US2] Créer `tests/Feature/ProjetPorteurTest.php` : création brouillon (RG03),
  validation des champs obligatoires, modification autorisée en brouillon et rejeté (RG04), refus
  en soumis et validé (RG04), soumission depuis brouillon et rejet avec effacement du motif
  (RG03, RG06), accès d'un autre porteur refusé, affichage du statut et du motif de rejet
  (RG05) ; citer `data-model.md` (`Projet.titre`, `Projet.resume`, `Projet.equipe`,
  `Projet.domaine_id`, `Projet.statut`, `Projet.motif_rejet`, `Projet.porteur_id`).

### Implémentation de l'histoire utilisateur 2

- [X] T024 [P] [US2] Créer `app/Http/Requests/StoreProjetRequest.php` : `Projet.titre` requis max
  200, `Projet.resume` requis chaîne, `Projet.equipe` requis chaîne, `Projet.domaine_id` requis
  entier existant dans `domaines.id` (`data-model.md`).
- [X] T025 [P] [US2] Créer `app/Http/Requests/UpdateProjetRequest.php` : mêmes règles que
  `StoreProjetRequest` pour `Projet.titre`, `Projet.resume`, `Projet.equipe`, `Projet.domaine_id`
  (`data-model.md`).
- [X] T026 [US2] Créer `app/Http/Controllers/ProjetController.php` : index paginé (10/page) des
  projets du porteur connecté, création, affichage, modification et soumission ; forcer
  `Projet.porteur_id` à l'utilisateur connecté, `Projet.statut` à `brouillon` à la création,
  `Projet.mentor_id` à `null` ; vérifier la policy avant chaque action ; soumission autorisée
  seulement depuis `brouillon` ou `rejete` et effaçant `Projet.motif_rejet` (RG03, RG04, RG06) ;
  dépend de T024, T025.
- [X] T027 [P] [US2] Créer `resources/views/projets/index.blade.php` : liste paginée des projets
  avec titre, domaine, statut en français et motif de rejet si présent, liens d'action, responsive
  360 px.
- [X] T028 [P] [US2] Créer `resources/views/projets/create.blade.php` : formulaire de création
  (`titre`, `resume`, `equipe`, `domaine_id` via liste des domaines), `@csrf`, erreurs et libellés
  français.
- [X] T029 [P] [US2] Créer `resources/views/projets/edit.blade.php` : formulaire de modification
  prérempli, `@csrf` et `@method('PUT')`, erreurs et libellés français.
- [X] T030 [P] [US2] Créer `resources/views/projets/show.blade.php` : détail du projet avec statut,
  motif de rejet éventuel, domaine et équipe, actions autorisées selon le statut.
- [X] T031 [US2] Déclarer dans `routes/web.php` les routes `projets.index`, `projets.create`,
  `projets.store`, `projets.show`, `projets.edit`, `projets.update`, `projets.soumettre` avec
  middleware `auth` conformément à `contracts/web-routes.md` (dépend de T026–T030).

**Point de contrôle** : `php artisan test --filter=ProjetPorteurTest` passe sur la base de test ;
parcours F03 validé manuellement.

---

## Phase 5 : Histoire utilisateur 3 - Valider ou rejeter un projet soumis (Priorité : P2)

**Objectif** : F04 livrée — liste des projets soumis, validation ou rejet motivé par
l'administrateur, correction et resoumission après rejet, refus des traitements non autorisés.

**Test indépendant** : avec un projet au statut `soumis`, le rejeter avec motif puis vérifier le
motif côté porteur, corriger et resoumettre, valider et vérifier le statut `valide` ; vérifier le
refus d'un non-administrateur et le refus d'un rejet sans motif.

### Tests de l'histoire utilisateur 3

- [X] T032 [P] [US3] Créer `tests/Feature/ProjetValidationTest.php` : liste paginée des projets
  soumis, validation (RG03), rejet avec motif (RG05), rejet sans motif ou motif d'espaces refusé
  (RG05), resoumission après rejet (RG06), double traitement refusé, accès et actions refusés pour
  un porteur/mentor, statut `valide` réservé à l'administration et au porteur propriétaire sans
  vitrine publique (RG07) ; citer `data-model.md` (`Projet.statut`, `Projet.motif_rejet`).

### Implémentation de l'histoire utilisateur 3

- [X] T033 [P] [US3] Créer `app/Http/Requests/RejectProjetRequest.php` : `Projet.motif_rejet`
  requis, chaîne non vide après suppression des espaces, messages français (`data-model.md`).
- [X] T034 [US3] Créer `app/Http/Controllers/Admin/ValidationProjetController.php` : index paginé
  (15/page) des seuls projets `soumis`, action `valider` (soumis → `valide`) et action `rejeter`
  (soumis → `rejete` avec `Projet.motif_rejet` obligatoire) ; refuser tout autre statut et tout
  utilisateur non administrateur via `ProjetPolicy` (RG03, RG05) ; dépend de T033.
- [X] T035 [P] [US3] Créer `resources/views/admin/projets/index.blade.php` : liste paginée des
  projets soumis avec porteur, domaine, résumé, équipe, bouton de validation et formulaire de rejet
  avec motif obligatoire, messages français, responsive 360 px.
- [X] T036 [US3] Déclarer dans `routes/web.php` les routes `admin.projets.index`,
  `admin.projets.valider`, `admin.projets.rejeter` avec middleware `auth` et contrôle
  administrateur conformément à `contracts/web-routes.md` (dépend de T034, T035).

**Point de contrôle** : `php artisan test --filter=ProjetValidationTest` passe sur la base de
test ; parcours F04 validé manuellement.

---

## Phase 6 : Histoire utilisateur 4 - Gérer les comptes et les rôles (Priorité : P3)

**Objectif** : F02 livrée — liste paginée des comptes et changement de rôle par l'administrateur,
avec refus des accès non autorisés.

**Test indépendant** : connecté en administrateur, lister les comptes, changer le rôle d'un compte
en `mentor` puis `administrateur`, vérifier le refus pour un non-administrateur, le refus d'un rôle
invalide et le refus de modifier son propre rôle.

### Tests de l'histoire utilisateur 4

- [X] T037 [P] [US4] Créer `tests/Feature/ComptesRolesTest.php` : liste paginée (nom, e-mail,
  rôle), changement de rôle valide (RG02), rôle invalide refusé, accès `403` pour porteur et
  mentor, refus de l'auto-modification du rôle, vérification qu'une inscription publique ne peut
  jamais attribuer un autre rôle que `porteur` (RG02) ; citer `data-model.md` (`User.role`).

### Implémentation de l'histoire utilisateur 4

- [X] T038 [P] [US4] Créer `app/Http/Requests/UpdateRoleRequest.php` : `User.role` requis et limité
  à `porteur`, `mentor`, `administrateur` (`data-model.md`), messages français.
- [X] T039 [US4] Créer `app/Http/Controllers/Admin/CompteController.php` : index paginé (15/page)
  des comptes, action de mise à jour du rôle avec vérification `UserPolicy` et refus de modifier
  le rôle de l'administrateur connecté (RG02) ; dépend de T038.
- [X] T040 [P] [US4] Créer `resources/views/admin/comptes/index.blade.php` : liste paginée des
  comptes avec nom, e-mail, rôle et formulaire de changement de rôle (`@csrf`, `@method('PATCH')`),
  messages français, responsive 360 px.
- [X] T041 [US4] Déclarer dans `routes/web.php` les routes `admin.comptes.index` et
  `admin.comptes.role.update` avec middleware `auth` et contrôle administrateur conformément à
  `contracts/web-routes.md` (dépend de T039, T040).

**Point de contrôle** : `php artisan test --filter=ComptesRolesTest` passe sur la base de test ;
parcours F02 validé manuellement.

---

## Phase 8 : Finitions et contrôles transverses

**Objectif** : cohérence de l'interface, sécurité et validation finale.

- [ ] T044 Mettre à jour la navigation dans `resources/views/layouts/app.blade.php` : liens adaptés
  au rôle connecté (Mes projets, Administration des comptes, Administration des projets) et liens
  de connexion/déconnexion, responsive 360 px.
- [ ] T045 [P] Vérification courte : auditer sécurité (policies, form requests, `@csrf`,
  échappement, limitation des tentatives), interface française dès 360 px et pagination, scénarios
  de `quickstart.md`, absence de dépendance ajoutée dans `composer.json`/`package.json` et de
  secret dans Git, conformité au schéma `docs/Sahel_Innov_base.sql` ; corriger tout écart.
- [ ] T047 Exécuter `php artisan test` sur la base PostgreSQL de test dédiée et vérifier que tous
  les tests RG01–RG07 et autorisations passent ; confirmer qu'aucune commande n'a ciblé la base
  principale `sahel_innov`.

---

## Dépendances et ordre d'exécution

### Dépendances des phases

- **Phase 1 (Configuration)** : aucune dépendance, démarre immédiatement.
- **Phase 2 (Fondations)** : dépend de la phase 1 ; bloque toutes les histoires utilisateur.
- **T043 (US5, données de démonstration)** : juste après la phase 2, utilise les modèles et
  factories de la phase 2.
- **Phases 3 à 6 (Histoires 1 à 4)** : dépendent de la phase 2.
  - US1 (P1) et US2 (P1) peuvent être menées en parallèle après la phase 2, mais US1 est le socle
    d'authentification utilisé par les parcours manuels.
  - US3 (P2) dépend fonctionnellement des modèles et policies (phase 2) et utilise les projets
    créés par US2 pour les tests manuels.
  - US4 (P3) peut être menée après la phase 2.
- **T049 (Premier déploiement Railway)** : après T022.
- **Phase 8 (Finitions)** : dépend de toutes les histoires retenues.

### Dépendances entre histoires

- **US1** : indépendante après la phase 2.
- **US2** : indépendante après la phase 2 (utilise les factories pour créer des données de test).
- **US3** : indépendante après la phase 2 (les tests peuvent créer un projet `soumis` via la
  factory).
- **US4** : indépendante après la phase 2.
- **US5** : T043 est réalisée juste après la phase 2, indépendante des histoires 1 à 4.

### Ordre impératif dans chaque histoire

1. Tests d'abord (doivent échouer).
2. Requêtes de validation et modèles associés.
3. Contrôleurs et policies.
4. Vues Blade.
5. Routes web.
6. Un commit Git par étape ou groupe logique cohérent.

### Opportunités de parallélisation

- Phase 1 : T002, T003, T004, T005 en parallèle.
- Phase 2 : T007 à T015 en parallèle (fichiers distincts), T006 en premier pour l'ordre des
  migrations, puis T043 après la phase 2.
- US1 : T016, T017, T018 en parallèle ; T020 et T021 en parallèle ; T019 et T022 après.
- US2 : T023 à T025 en parallèle ; T027 à T030 en parallèle ; T026 puis T031.
- US3 : T032 et T033 en parallèle ; T035 en parallèle de T034 ; T036 après.
- US4 : T037 et T038 en parallèle ; T040 en parallèle de T039 ; T041 après.
- T049 : après T022.
- Phase 8 : T044 puis T045 ; T047 après T045.

---

## Exemples de parallélisation

### Histoire utilisateur 1

```bash
# Lancer les tests et requêtes de l'histoire 1 en parallèle :
Task: "Créer tests/Feature/AuthTest.php"
Task: "Créer app/Http/Requests/RegisterRequest.php"
Task: "Créer app/Http/Requests/LoginRequest.php"

# Lancer les deux vues d'authentification en parallèle :
Task: "Créer resources/views/auth/register.blade.php"
Task: "Créer resources/views/auth/login.blade.php"
```

### Histoire utilisateur 2

```bash
# Lancer les requêtes et vues de l'histoire 2 en parallèle :
Task: "Créer app/Http/Requests/StoreProjetRequest.php"
Task: "Créer app/Http/Requests/UpdateProjetRequest.php"
Task: "Créer resources/views/projets/index.blade.php"
Task: "Créer resources/views/projets/create.blade.php"
Task: "Créer resources/views/projets/edit.blade.php"
Task: "Créer resources/views/projets/show.blade.php"
```

### Histoire utilisateur 3

```bash
# Lancer le test, la requête de rejet et la vue d'administration en parallèle :
Task: "Créer tests/Feature/ProjetValidationTest.php"
Task: "Créer app/Http/Requests/RejectProjetRequest.php"
Task: "Créer resources/views/admin/projets/index.blade.php"
```

---

## Stratégie d'implémentation

### MVP d'abord (histoires 1 et 2, priorité P1)

1. Terminer la phase 1 (configuration).
2. Terminer la phase 2 (fondations), point de contrôle obligatoire, puis T043 (données de
   démonstration).
3. Terminer US1, T049 (premier déploiement Railway) puis US2.
4. **S'arrêter et valider** : inscription/connexion/déconnexion et création/modification/soumission
   d'un projet fonctionnent de bout en bout.
5. Commiter chaque étape et livrer un premier incrément démontrable.

### Livraison incrémentale

1. Configuration + fondations → schéma, modèles, policies prêts.
2. T043 → données de démonstration prêtes.
3. US1 → F01 validée et testée, puis T049 → premier déploiement sur Railway.
4. US2 → F03 validée et testée (MVP complet du dépôt de projet).
5. US3 → F04 validée et testée.
6. US4 → F02 validée et testée.
7. Phase 8 → contrôles transverses, tests complets et validation `quickstart.md`.

Chaque histoire ajoute de la valeur sans casser les précédentes ; chaque commit reste petit et
explicable devant le jury.

---

## Notes

- `[P]` = tâches portant sur des fichiers différents, sans dépendance sur une tâche incomplète.
- Les tests doivent être écrits avant le code et échouer avant implémentation.
- Toutes les commandes de test utilisent exclusivement la base PostgreSQL `sahel_innov_test` ;
  ne jamais effacer `sahel_innov`.
- Aucune dépendance supplémentaire dans `composer.json` ou `package.json`.
- Respecter `docs/Sahel_Innov_base.sql` et `data-model.md` pour chaque champ et contrainte.
- Un commit Git par étape ; demander l'accord de l'utilisateur avant toute action destructive.
