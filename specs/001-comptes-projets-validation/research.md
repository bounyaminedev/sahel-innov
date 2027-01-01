# Recherche et décisions techniques — lot 1

**Fonctionnalité** : Comptes et validation des projets (F01–F04, RG01–RG07)
**Date** : 2027-01-01

## 1. Authentification sans paquet supplémentaire

**Décision** : utiliser le guard `web` natif de Laravel avec des contrôleurs et vues Blade
simples : `Auth::attempt()` pour la connexion, `Auth::login()` après inscription, `Auth::logout()`
pour la déconnexion. Les mots de passe sont hachés par le cast `hashed` du modèle User (bcrypt par
défaut). La session est régénérée après connexion et invalidée après déconnexion.

**Justification** : respecte la constitution (aucune dépendance supplémentaire), reste explicable
devant un jury et couvre exactement le périmètre F01. Aucune fonctionnalité de réinitialisation de
mot de passe ou de vérification d'e-mail n'est demandée dans ce lot.

**Alternatives écartées** :
- Laravel Breeze / Jetstream / Fortify : paquets et fichiers supplémentaires non nécessaires.
- Authentification maison avec jetons ou API : hors périmètre web Blade.

## 2. Limitation des tentatives

**Décision** : `RateLimiter` natif dans le flux de connexion (clé e-mail normalisé + IP, 5 essais
par minute, erreur française explicite) et middleware natif `throttle` sur la route d'inscription
(10 requêtes par minute par IP). Nettoyage du compteur après connexion réussie.

**Justification** : exigence de sécurité de la constitution et de la spécification, sans package ni
service externe. Le cache par défaut est déjà configurable (base ou fichier) et fonctionne sur
Railway.

**Alternatives écartées** :
- Package de sécurité tiers : interdit par le principe II.
- Blocage manuel en base : plus complexe et moins standard que le limiteur Laravel.

## 3. Conformité exacte avec `docs/Sahel_Innov_base.sql`

**Décision** :
- Utiliser les noms de tables et colonnes du SQL : `users`, `domaines`, `projets`, `jalons`,
  `commentaires`, `demandes_contact`.
- Créer les contraintes `CHECK` et l'index unique d'expression `LOWER(email)` avec
  `DB::statement()` dans les migrations, car le constructeur de schéma Laravel ne les exprime pas
  tous directement.
- Normaliser les e-mails en minuscules dans les form requests, en complément de l'index unique de
  la base (RG01).
- Conserver les valeurs de statut stockées `brouillon`, `soumis`, `valide`, `rejete` (sans accent)
  et faire la traduction des libellés uniquement dans les vues.
- Ajouter une migration incrémentale pour aligner la table `users` déjà migrée en local, sans
  effacer la base principale. La suppression de `email_verified_at` est proposée dans la migration
  mais nécessite l'accord de l'utilisateur avant exécution sur la base principale ; la base de test
  est créée de zéro avec le schéma conforme.

**Justification** : le SQL de `docs/` est la référence contractuelle du projet ; les contraintes
`CHECK` garantissent RG03, RG05 et RG08 même en cas de contournement de l'application.

**Alternatives écartées** :
- Modifier la migration `users` existante et relancer `migrate:fresh` : destructif pour la base
  principale, refusé par la constitution.
- Utiliser des enums PostgreSQL : le SQL impose `VARCHAR` + `CHECK`.

## 4. Rôles et autorisations

**Décision** : champ `role` en base avec contrainte `CHECK` ; helpers simples sur le modèle User
(`isAdministrateur()`, `isPorteur()`, etc.) et policies Laravel `ProjetPolicy` et `UserPolicy`
enregistrées automatiquement par convention. Route middleware `auth` et `can:` pour les actions.

**Justification** : contrôle côté serveur exigé par la constitution, lisible et natif.

**Alternatives écartées** :
- Vérifications `if ($user->role === ...)` dispersées dans les contrôleurs : risque d'oubli.
- Package de permissions (Spatie, etc.) : dépendance interdite et disproportionnée.

## 5. Validation des saisies

**Décision** : une form request par cas d'usage :
`RegisterRequest`, `LoginRequest`, `StoreProjetRequest`, `UpdateProjetRequest`,
`RejectProjetRequest`, `UpdateRoleRequest`. Les règles incluent les longueurs du schéma SQL
(titre 200, domaine 100, nom 150, téléphone 30), l'existence du domaine, l'unicité d'e-mail
insensible à la casse et le motif de rejet non vide après suppression des espaces.

**Justification** : exigence constitutionnelle de validation par form requests ; messages
d'erreur centralisés et testables.

**Alternatives écartées** :
- Validation directement dans les contrôleurs : moins lisible et plus difficile à tester.

## 6. Statuts et transitions de projet

**Décision** : constantes de statut sur le modèle `Projet` (`STATUT_BROUILLON`, `STATUT_SOUMIS`,
`STATUT_VALIDE`, `STATUT_REJETE`) avec libellés français associés. Transitions contrôlées par la
`ProjetPolicy` et par le contrôleur avant toute écriture. La soumission efface `motif_rejet`.

**Justification** : RG03 à RG06 lisibles, testables et alignées sur les contraintes SQL.

**Alternatives écartées** :
- Machine à états externe : complexité inutile pour quatre statuts.
- Statuts en table dédiée : différente du schéma SQL imposé.

## 7. Tests sur PostgreSQL dédié

**Décision** : remplacer la configuration SQLite de `phpunit.xml` par :
`DB_CONNECTION=pgsql`, `DB_DATABASE=sahel_innov_test`, et documenter les variables `DB_HOST`,
`DB_PORT`, `DB_USERNAME`, `DB_PASSWORD` dans `.env.testing` (non versionné). La base de test est
créée manuellement une fois. Aucune commande de test ne cible `sahel_innov`.

**Justification** : la constitution impose PostgreSQL et une base de test distincte. Les
contraintes `CHECK`, index d'expression et comportements de clés étrangères ne sont pas testables
fidèlement sur SQLite.

**Alternatives écartées** :
- `:memory:` SQLite : ne reflète pas le schéma PostgreSQL cible.
- Utiliser la base principale : interdit par la constitution.

## 8. Interface Blade et Tailwind

**Décision** : layout unique `layouts/app.blade.php`, composants Blade simples pour les messages
d'erreur et de session, classes Tailwind avec conteneurs fluides et grilles empilées sous 640 px.
Les tableaux deviennent des listes de cartes sur mobile pour tenir à 360 px. Pagination Laravel
par défaut avec libellés français.

**Justification** : interface française, accessible et responsive sans framework frontend
supplémentaire. Tailwind est déjà installé et compilé par Vite.

**Alternatives écartées** :
- Ajouter Alpine.js ou Livewire : dépendance non autorisée.

## 9. Données de démonstration

**Décision** : enrichir `DatabaseSeeder` avec des appels idempotents (`updateOrCreate` /
`firstOrCreate`) : un compte administrateur, un compte porteur, un compte mentor, trois domaines
(Informatique, Énergie, Agriculture) et quatre projets fictifs (brouillon, soumis, validé, rejeté
avec motif). Les mots de passe de démonstration sont fictifs, documentés dans `quickstart.md`, et
peuvent être remplacés par la variable d'environnement `DEMO_PASSWORD`.

**Justification** : permet la démonstration et les tests manuels sans créer de secret réel.

**Alternatives écartées** :
- Jeu de données SQL statique : moins lisible et dépendant des identifiants auto-incrémentés.

## 10. Aucune clarification restante

Toutes les inconnues du contexte technique sont résolues par la spécification, la constitution et
les documents `docs/`. Aucun marqueur `NEEDS CLARIFICATION` ne subsiste.
