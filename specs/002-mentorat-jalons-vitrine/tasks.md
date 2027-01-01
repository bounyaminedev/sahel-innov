---

description: "Liste des tâches d'implémentation du lot 2"
---

# Tâches : Mentorat, jalons et vitrine publique (lot 2)

**Entrée** : Documents de conception dans `specs/002-mentorat-jalons-vitrine/`
(`plan.md`, `spec.md`, `research.md`, `data-model.md`, `contracts/web-routes.md`,
`quickstart.md`)

**Prérequis** : `plan.md`, `spec.md`, `research.md`, `data-model.md`,
`contracts/web-routes.md`, `quickstart.md`, `.specify/memory/constitution.md`

**Tests** : les tests sont OBLIGATOIRES (constitution, principe VI : chaque règle RG07–RG11 a un
test PHPUnit sur la base PostgreSQL de test dédiée `sahel_innov_test`). Les tests de chaque histoire
sont écrits d'abord et doivent échouer avant l'implémentation correspondante.

**Organisation** : les tâches sont regroupées par histoire utilisateur dans l'ordre de priorité de
`spec.md`. Chaque étape est petite et destinée à un commit Git dédié (principe IX) ; aucune action
destructive sur la base principale (`sahel_innov`) n'est autorisée sans accord préalable. Le lot
tient en **25 tâches maximum**.

## Format : `[ID] [P?] [Story] Description`

- **[P]** : tâche parallélisable (fichiers distincts, sans dépendance sur une tâche incomplète)
- **[Story]** : histoire utilisateur associée (`US1` à `US5`)
- Chaque tâche indique un chemin de fichier exact
- Les champs contraints cités renvoient à `data-model.md` et à `Entité.champ`

## Phase 1 : Configuration (infrastructure partagée)

**Objectif** : vérifier les prérequis du lot 2 sans ajouter de dépendance ni de migration.

- [X] T001 Vérifier les prérequis du lot 2 sans aucune modification : confirmer que `phpunit.xml`
  cible `sahel_innov_test`, que `tests/TestCase.php` protège la base principale, que
  `database/migrations/2027_01_01_000002_create_sahel_innov_business_tables.php` contient déjà
  `jalons`, `commentaires` et `projets.mentor_id`, et que `composer.json` et `package.json`
  n'ont aucune dépendance à ajouter.

---

## Phase 2 : Fondations (prérequis bloquants pour toutes les histoires)

**Objectif** : modèles, relations, factories et policies partagés par les histoires. Aucune
histoire ne commence avant la fin de cette phase.

- [X] T002 [P] Créer `app/Models/Jalon.php`, `app/Models/Commentaire.php`,
  `database/factories/JalonFactory.php` et `database/factories/CommentaireFactory.php` avec les
  relations et casts conformes à `data-model.md` (`Jalon.projet_id`, `Jalon.titre`, `Jalon.echeance`,
  `Jalon.termine`, `Commentaire.jalon_id`, `Commentaire.auteur_id`, `Commentaire.contenu`).
- [X] T003 [P] Étendre `app/Models/Projet.php` avec la relation `jalons()` et la méthode
  `avancement()` (0 % sans jalon, arrondi à l'entier le plus proche, jamais stocké), et
  `app/Models/User.php` avec `projetsEncadres()` et `commentaires()`, conformément à
  `data-model.md` (`Projet.mentor_id`, `Projet.statut`, `Jalon.termine`).
- [X] T004 [P] Étendre `app/Policies/ProjetPolicy.php` avec `attribuerMentor`, `suivre`,
  `gererJalons`, `commenter` et `listerEncadres` conformément à `data-model.md`
  (`Projet.statut`, `Projet.porteur_id`, `Projet.mentor_id`, `User.role`) et à la matrice d'accès ;
  le garde-fou de rôle mentor est traité dans l'histoire 5.

**Point de contrôle** : modèle de données, relations et policies de base prêts ; les histoires
peuvent être développées dans l'ordre de priorité.

---

## Phase 3 : Histoire utilisateur 1 - Consulter, rechercher et filtrer la vitrine publique (Priorité : P1) 🎯 MVP

**Objectif** : F08 livrée — vitrine publique sans connexion, limitée aux projets validés, avec
recherche, filtre de domaine, pagination et fiche projet sans e-mail ni téléphone.

**Test indépendant** : ouvrir `/vitrine` sans être connecté, vérifier l'absence des projets non
validés, rechercher un mot-clé et filtrer par domaine, parcourir les pages et ouvrir une fiche
publique sans aucune coordonnée étudiante.

### Tests de l'histoire utilisateur 1

> Écrire les tests d'abord et vérifier qu'ils échouent avant l'implémentation.

- [X] T005 [P] [US1] Créer `tests/Feature/VitrineTest.php` : accès public sans authentification,
  seuls les projets validés apparaissent, recherche insensible à la casse sur titre/résumé/équipe,
  filtre de domaine et combinaison recherche + filtre, pagination avec conservation des critères,
  fiche publique sans e-mail ni téléphone, `404` pour un projet non validé, états vides ; citer
  `data-model.md` (`Projet.statut`, `Projet.titre`, `Projet.resume`, `Projet.equipe`,
  `Projet.domaine_id`, `Domaine.nom`, `User.email`, `User.telephone`).

### Implémentation de l'histoire utilisateur 1

- [X] T006 [P] [US1] Créer `app/Http/Controllers/VitrineController.php` : action `index` filtrée
  strictement sur `statut = valide`, recherche `ILIKE` sur titre/résumé/équipe, filtre `domaine`
  combinable, pagination 9/page avec `withQueryString()` ; action `show` renvoyant `404` si le
  projet n'est pas validé et ne chargeant que `domaine` ; citer `data-model.md`
  (`Projet.statut`, `Projet.titre`, `Projet.resume`, `Projet.equipe`, `Projet.domaine_id`,
  `Domaine.nom`).
- [X] T007 [P] [US1] Créer `resources/views/vitrine/index.blade.php` et
  `resources/views/vitrine/show.blade.php` avec les composants existants, formulaire de recherche
  et filtre de domaine, pagination, états vides et affichage limité aux champs publics ; citer
  `data-model.md` (`Projet.titre`, `Projet.resume`, `Projet.equipe`, `Projet.domaine_id`,
  `Domaine.nom`, `User.email`, `User.telephone`).
- [X] T008 [US1] Déclarer dans `routes/web.php` les routes publiques `vitrine.index` et
  `vitrine.show` sans middleware `auth`, et ajouter le lien `Vitrine` dans
  `resources/views/layouts/app.blade.php` (dépend de T006, T007).

**Point de contrôle** : `php artisan test --filter=VitrineTest` passe sur `sahel_innov_test` ;
vitrine utilisable sans connexion et sans coordonnées exposées.

---

## Phase 4 : Histoire utilisateur 2 - Attribuer ou remplacer un mentor (Priorité : P1)

**Objectif** : F05 livrée — un administrateur attribue ou remplace un mentor sur un projet validé,
avec contrôle du rôle mentor et refus des autres rôles ou statuts.

**Test indépendant** : avec un projet validé et deux comptes mentors, attribuer puis remplacer le
mentor, vérifier que l'ancien mentor perd l'accès au suivi, et vérifier les refus pour un non-admin,
un compte non mentor et un projet non validé.

### Tests de l'histoire utilisateur 2

- [X] T009 [P] [US2] Créer `tests/Feature/MentoratTest.php` : liste paginée des projets validés pour
  l'administrateur, attribution, remplacement et perte d'accès de l'ancien mentor, refus d'un compte
  sans rôle mentor, refus sur projet non validé, refus d'un non-administrateur et redirection d'un
  visiteur ; citer `data-model.md` (`Projet.mentor_id`, `Projet.statut`, `User.role`).

### Implémentation de l'histoire utilisateur 2

- [X] T010 [P] [US2] Créer `app/Http/Requests/UpdateMentorRequest.php` et
  `app/Http/Controllers/Admin/MentorProjetController.php` : autorisation `attribuerMentor`, liste
  paginée 15/page des projets validés et des comptes mentors, mise à jour de `Projet.mentor_id`
  après validation ; citer `data-model.md` (`Projet.mentor_id`, `Projet.statut`, `User.role`).
- [X] T011 [P] [US2] Créer `resources/views/admin/mentors/index.blade.php` : liste paginée des
  projets validés avec domaine, porteur, mentor actuel ou « Aucun mentor », formulaire de sélection
  d'un compte mentor et états vides ; citer `data-model.md` (`Projet.mentor_id`, `Projet.statut`,
  `Projet.titre`, `Projet.domaine_id`, `User.role`).
- [X] T012 [US2] Déclarer dans `routes/web.php` les routes `admin.projets.mentors.index`
  (`GET /administration/projets/mentors`, avant les routes avec `{projet}`) et
  `admin.projets.mentor.update` (`PATCH`), puis ajouter le lien d'accès dans
  `resources/views/layouts/app.blade.php` pour l'administrateur (dépend de T010, T011).

**Point de contrôle** : `php artisan test --filter=MentoratTest` passe ; l'ancien mentor perd
immédiatement l'accès après remplacement.

---

## Phase 5 : Histoire utilisateur 3 - Définir et mettre à jour les jalons d'un projet (Priorité : P1)

**Objectif** : F06 livrée — le porteur gère les jalons de son projet validé (ajout, modification,
cochage) et l'avancement est calculé automatiquement.

**Test indépendant** : avec un projet validé sans jalon, vérifier 0 %, ajouter deux jalons, en
marquer un puis les deux et vérifier 50 % puis 100 %, modifier un jalon et refuser les actions sur
un autre projet ou un projet non validé.

### Tests de l'histoire utilisateur 3

- [X] T013 [P] [US3] Créer `tests/Feature/JalonTest.php` et
  `tests/Unit/ProjetAvancementTest.php` : ajout, modification, bascule terminé/non terminé, refus
  du titre vide et de l'échéance invalide, refus pour un autre porteur, un projet non validé ou un
  autre rôle, scoping du jalon, calcul 0 %/arrondi/50 %/100 % sans stockage ; citer `data-model.md`
  (`Jalon.projet_id`, `Jalon.titre`, `Jalon.echeance`, `Jalon.termine`, `Projet.statut`,
  `Projet.porteur_id`).

### Implémentation de l'histoire utilisateur 3

- [X] T014 [P] [US3] Créer `app/Http/Requests/StoreJalonRequest.php` et
  `app/Http/Requests/UpdateJalonRequest.php` : autorisation `gererJalons`, règles de validation et
  messages français conformes à `data-model.md` (`Jalon.titre`, `Jalon.echeance`, `Jalon.termine`),
  sans accepter `termine` depuis le formulaire de création/modification.
- [X] T015 [US3] Créer `app/Http/Controllers/SuiviProjetController.php` et
  `app/Http/Controllers/JalonController.php` : affichage du suivi privé avec jalons/commentaires/
  avancement, création avec `termine = false`, modification limitée au titre et à l'échéance,
  bascule de `termine` ; utiliser les policies et le scoping de route ; citer `data-model.md`
  (`Projet.statut`, `Projet.porteur_id`, `Jalon.projet_id`, `Jalon.titre`, `Jalon.echeance`,
  `Jalon.termine`, `Commentaire.jalon_id`).
- [X] T016 [P] [US3] Créer `resources/views/suivi/show.blade.php` avec l'avancement accessible
  (pourcentage et barre), les jalons, l'échéance, l'état terminé/non terminé et les formulaires
  d'ajout/modification/bascule affichés selon `@can('gererJalons', $projet)` ; ajouter le bouton
  `Suivi` aux projets validés dans `resources/views/projets/index.blade.php` et
  `resources/views/projets/show.blade.php` ; citer `data-model.md` (`Projet.statut`, `Jalon.titre`,
  `Jalon.echeance`, `Jalon.termine`).
- [X] T017 [US3] Déclarer dans `routes/web.php` les routes `projets.suivi`,
  `projets.jalons.store`, `projets.jalons.update` et `projets.jalons.terminer` avec middleware
  `auth` et scoping du jalon (dépend de T015, T016).

**Point de contrôle** : `php artisan test --filter=JalonTest` et
`--filter=ProjetAvancementTest` passent ; l'avancement est calculé sans colonne stockée.

---

## Phase 6 : Histoire utilisateur 4 - Suivre ses projets et commenter les jalons (Priorité : P2)

**Objectif** : F07 livrée — le mentor consulte uniquement ses projets attribués et commente les
jalons ; les commentaires sont visibles dans le suivi selon RG09.

**Test indépendant** : attribuer un projet validé à un mentor, créer un jalon, vérifier la liste
du mentor, ajouter un commentaire, puis vérifier sa présence pour le porteur et l'administrateur et
le refus des autres rôles ou de l'ancien mentor.

### Tests de l'histoire utilisateur 4

- [ ] T018 [P] [US4] Créer `tests/Feature/CommentaireTest.php` : liste des seuls projets attribués
  au mentor, commentaire sur un jalon avec auteur et date, refus du contenu vide, refus du porteur,
  de l'administrateur, d'un mentor non attribué et de l'ancien mentor remplacé ; citer `data-model.md`
  (`Projet.mentor_id`, `Projet.statut`, `Jalon.projet_id`, `Commentaire.jalon_id`,
  `Commentaire.auteur_id`, `Commentaire.contenu`).

### Implémentation de l'histoire utilisateur 4

- [ ] T019 [P] [US4] Créer `app/Http/Requests/StoreCommentaireRequest.php` et
  `app/Http/Controllers/CommentaireController.php` : autorisation `commenter`, validation du
  contenu non vide et enregistrement dans `commentaires` avec `auteur_id` égal à l'utilisateur
  connecté ; citer `data-model.md` (`Commentaire.jalon_id`, `Commentaire.auteur_id`,
  `Commentaire.contenu`, `Projet.mentor_id`, `Projet.statut`).
- [ ] T020 [P] [US4] Créer `app/Http/Controllers/Mentor/ProjetController.php` et
  `resources/views/mentor/projets/index.blade.php` : liste paginée 10/page des projets validés
  attribués au mentor connecté, état vide, liens vers le suivi ; citer `data-model.md`
  (`Projet.mentor_id`, `Projet.statut`, `Projet.titre`, `Projet.domaine_id`).
- [ ] T021 [US4] Compléter `resources/views/suivi/show.blade.php` avec les commentaires (auteur et
  date) et le formulaire de commentaire affiché selon `@can('commenter', $projet)`, déclarer dans
  `routes/web.php` les routes `mentor.projets.index` et `projets.jalons.commentaires.store`, et
  ajouter le lien de navigation mentor dans `resources/views/layouts/app.blade.php` (dépend de
  T019, T020).

**Point de contrôle** : `php artisan test --filter=CommentaireTest` passe ; le mentor ne voit que
ses projets et l'ancien mentor ne peut plus commenter.

---

## Phase 7 : Histoire utilisateur 5 - Protéger le suivi et les changements de rôle (Priorité : P2)

**Objectif** : RG09 et garde-fou de rôle — seuls le porteur, le mentor attribué et l'administrateur
accèdent au suivi ; un mentor encore attribué ne peut pas changer de rôle.

**Test indépendant** : tester l'accès au suivi avec chaque rôle, tenter de changer le rôle d'un
mentor attribué (refus), remplacer le mentor, puis vérifier que le changement de rôle devient
possible.

### Tests de l'histoire utilisateur 5

- [ ] T022 [P] [US5] Créer `tests/Feature/SuiviAccesTest.php` et compléter
  `tests/Feature/ComptesRolesTest.php` : accès au suivi pour porteur/mentor attribué/administrateur,
  refus des autres utilisateurs (`403`), redirection des visiteurs, refus sur projet non validé et
  après remplacement du mentor ; refus de changer le rôle d'un mentor encore attribué puis
  autorisation après remplacement ; citer `data-model.md` (`Projet.statut`, `Projet.porteur_id`,
  `Projet.mentor_id`, `User.role`).

### Implémentation de l'histoire utilisateur 5

- [ ] T023 [US5] Renforcer `app/Policies/UserPolicy.php` pour refuser `updateRole` lorsqu'un compte
  est référencé comme mentor d'au moins un projet (`projetsEncadres()->exists()`), et charger le
  compteur `projetsEncadres` dans `app/Http/Controllers/Admin/CompteController.php` ; citer
  `data-model.md` (`User.role`, `Projet.mentor_id`).
- [ ] T024 [US5] Mettre à jour `resources/views/admin/comptes/index.blade.php` pour masquer le
  formulaire de changement de rôle d'un mentor attribué et afficher une explication française
  explicite ; citer `data-model.md` (`User.role`, `Projet.mentor_id`).

**Point de contrôle** : `php artisan test --filter=SuiviAccesTest` et
`--filter=ComptesRolesTest` passent ; aucun contournement direct n'est possible.

---

## Phase 8 : Finition et vérifications transverses

**Objectif** : mettre à jour la documentation de navigation et vérifier l'ensemble du lot.

- [ ] T025 Compléter `database/seeders/DatabaseSeeder.php` sans factories ni Faker : attribuer le
  compte mentor de démonstration au projet validé « Irrigation intelligente des périmètres
  maraîchers » uniquement si `mentor_id` est vide, créer 3 jalons (dont 1 avec `termine = true`)
  et 1 commentaire du mentor sur le jalon terminé uniquement s'ils sont absents ; garantir
  l'idempotence par des clés stables et des vérifications d'existence, et ne jamais écraser les
  comptes, domaines, projets, `Projet.mentor_id`, `Projet.statut`, `Jalon.titre`, `Jalon.echeance`,
  `Jalon.termine` ni `Commentaire.contenu` modifiés pendant la démonstration ; conserver les
  comptes/domaines/projets existants (3/3/4) et citer `data-model.md` (`Projet.mentor_id`,
  `Projet.statut`, `Jalon.titre`, `Jalon.echeance`, `Jalon.termine`, `Commentaire.auteur_id`,
  `Commentaire.contenu`). Compléter `tests/Feature/DatabaseSeederTest.php` pour vérifier
  l'attribution du mentor, les 3 jalons dont 1 terminé, le commentaire, l'idempotence et la
  non-surcharge après modification. Mettre à jour `docs/design.md` (navigation `Vitrine`, mentor
  vers `mentor.projets.index`, administration vers l'attribution des mentors) et `quickstart.md`
  (données de démonstration préchargées), puis exécuter `php artisan test`,
  `vendor/bin/pint --test` et `php artisan view:cache` ; vérifier l'absence de dépendance ajoutée
  et de modification de schéma.

**Point de contrôle** : suite complète verte, formatage conforme, vues compilables et navigation
documentée.

---

## Dépendances et ordre d'exécution

### Dépendances entre phases

- **Phase 1 (Configuration)** : aucune dépendance ; vérifie l'état initial.
- **Phase 2 (Fondations)** : dépend de T001 ; bloque toutes les histoires.
- **Histoires utilisateur (Phases 3 à 7)** : dépendent toutes de la Phase 2.
  - **US1 (vitrine, P1)** : T005 → T006/T007 → T008.
  - **US2 (mentorat, P1)** : T009 → T010/T011 → T012.
  - **US3 (jalons, P1)** : T013 → T014 → T015/T016 → T017.
  - **US4 (commentaires, P2)** : T018 → T019/T020 → T021 ; T021 dépend aussi de T016 (même vue
    de suivi).
  - **US5 (accès et rôles, P2)** : T022 → T023 → T024 ; T022 vérifie aussi T004, T015 et T019.
- **Phase 8 (Finition)** : dépend de toutes les histoires ; T025 dépend de T001 à T024.

### Ordre conseillé

1. T001 → T002, T003, T004.
2. US1 (T005–T008) pour un premier MVP public.
3. US2 (T009–T012), puis US3 (T013–T017), puis US4 (T018–T021), puis US5 (T022–T024).
4. T025 en dernier.

### Opportunités de parallélisation

- **Fondations** : T002, T003 et T004 portent sur des fichiers distincts et peuvent avancer en
  parallèle après T001.
- **US1** : T006 (contrôleur) et T007 (vues) sont parallèles après T005 ; T008 les intègre.
- **US2** : T010 (request/contrôleur) et T011 (vue) sont parallèles après T009 ; T012 les intègre.
- **US3** : T014 (requests) peut avancer en parallèle de la préparation des vues ; T015 et T016
  touchent des fichiers distincts et peuvent être menés ensemble après T014, puis T017 intègre.
- **US4** : T019 (commentaire) et T020 (liste mentor) sont parallèles après T018 ; T021 les intègre.
- **US5** : T024 peut être préparé en parallèle de T023 après T022 si les noms de routes et le
  compteur sont respectés.
- Après la Phase 2, US1, US2, US3, US4 et US5 peuvent être développées dans des worktrees distincts ;
  seule la vue `suivi/show.blade.php` (T016 puis T021) et `routes/web.php` sont partagées et doivent
  être intégrées avec attention.

### Exemples parallèles par histoire

```text
US1 : T006 (VitrineController) || T007 (vues vitrine)
US2 : T010 (UpdateMentorRequest + MentorProjetController) || T011 (vue admin/mentors)
US3 : T015 (SuiviProjetController + JalonController) || T016 (vue suivi + liens)
US4 : T019 (StoreCommentaireRequest + CommentaireController) || T020 (Mentor/ProjetController + vue)
```

## Stratégie d'implémentation

### MVP d'abord (US1 uniquement)

1. Terminer la Phase 1 puis la Phase 2.
2. Implémenter US1 (T005–T008).
3. **S'arrêter et valider** : `php artisan test --filter=VitrineTest`, parcours manuel de
   `quickstart.md` section F08.
4. Déployer/démontrer la vitrine publique seule (elle ne dépend d'aucune autre histoire).

### Livraison incrémentale

1. Phase 1 + Phase 2 → socle prêt.
2. US1 → vitrine publique (valeur immédiate pour visiteurs et partenaires).
3. US2 → attribution des mentors.
4. US3 → jalons et avancement.
5. US4 → commentaires et espace mentor.
6. US5 → verrouillage des accès et garde-fou des rôles.
7. T025 → documentation et vérification finale.

Chaque histoire ajoute une valeur autonome et peut être testée avant de passer à la suivante.

## Notes

- [P] signifie fichiers distincts et aucune dépendance sur une tâche incomplète.
- Chaque histoire est testable indépendamment via son fichier de test et son parcours manuel.
- Les tests doivent être écrits et échouer avant l'implémentation de l'histoire concernée.
- Commiter après chaque tâche ou groupe logique, sans jamais inclure de secret ni toucher à la
  base principale.
- Ne pas ajouter de dépendance, de migration ou de table : le schéma du lot 1 est suffisant.
- Les tâches restent au nombre de **25**, conformément à la contrainte du lot.
