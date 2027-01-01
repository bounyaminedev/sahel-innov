# Guide de validation rapide — lot 1

**Fonctionnalité** : Comptes et validation des projets (F01–F04, RG01–RG07)
**Objectif** : vérifier le parcours complet sur une base PostgreSQL de test ou une base de
démonstration, sans jamais toucher à la base principale.

## Prérequis

- PHP 8.3+, Composer, Node.js, PostgreSQL installés.
- Dépendances déjà présentes (`composer install`, `npm install`).
- Ne jamais lancer `migrate:fresh`, `db:wipe` ou `RefreshDatabase` sur la base principale
  `sahel_innov`.

## 1. Base PostgreSQL de test dédiée

Créer une base distincte (une seule fois) :

```bash
createdb sahel_innov_test
```

Créer un fichier `.env.testing` non versionné (copier les valeurs de connexion locales) avec :

```dotenv
APP_ENV=testing
APP_KEY=base64:... # clé dédiée aux tests, jamais commitée
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=sahel_innov_test
DB_USERNAME=...
DB_PASSWORD=...
SESSION_DRIVER=array
CACHE_STORE=array
QUEUE_CONNECTION=sync
```

`phpunit.xml` doit pointer sur `pgsql` et `sahel_innov_test` (voir contrat de test ci-dessous).
Vérifier avant exécution que `DB_DATABASE` n'est pas `sahel_innov`.

## 2. Préparer la base de démonstration

Sur la base principale locale uniquement, appliquer les migrations (sans effacement) :

```bash
php artisan migrate
php artisan db:seed
```

La migration d'alignement de `users` peut demander confirmation avant le retrait d'une colonne
obsolète ; ne jamais forcer de suppression sans accord.

Données de démonstration attendues (mots de passe fictifs, surchargeables par `DEMO_PASSWORD`) :

| Rôle | E-mail | Mot de passe |
|------|--------|--------------|
| Administrateur | `admin@example.test` | `demo-password` |
| Porteur | `porteur@example.test` | `demo-password` |
| Mentor | `mentor@example.test` | `demo-password` |

Domaines : Informatique, Énergie, Agriculture. Projets : un brouillon, un soumis, un validé, un
rejeté avec motif.

## 3. Lancer l'application

```bash
composer run dev
```

ou :

```bash
php artisan serve
npm run dev
```

Ouvrir `http://127.0.0.1:8000`.

## 4. Scénarios de validation manuels

### F01 — Inscription, connexion, déconnexion (RG01, RG02)

1. Ouvrir `/inscription`, créer un compte avec un nom, un e-mail et un mot de passe confirmé.
2. Vérifier la connexion automatique et l'arrivée sur `/projets`.
3. Se déconnecter puis se reconnecter avec les mêmes identifiants.
4. Se déconnecter à nouveau.
5. Tenter de créer un second compte avec le même e-mail en changeant la casse (`Porteur@Example.Test`) :
   refus attendu, aucun doublon.
6. En base ou via l'administration, vérifier que le rôle du compte créé est `porteur`.

### F02 — Gestion des comptes et rôles

1. Se connecter en administrateur (`admin@example.test`).
2. Ouvrir `/administration/comptes` : liste paginée avec nom, e-mail, rôle.
3. Changer le rôle du compte mentor en `mentor` puis vérifier la mise à jour.
4. Vérifier qu'un compte non administrateur reçoit `403` sur cette page.
5. Vérifier que l'administrateur ne peut pas modifier son propre rôle.

### F03 — Brouillon, modification, soumission (RG03, RG04, RG06)

1. Se connecter en porteur (`porteur@example.test`).
2. Créer un projet avec titre, résumé, équipe et domaine : statut « Brouillon ».
3. Modifier ce brouillon : les modifications sont enregistrées.
4. Soumettre le projet : statut « Soumis », modification ensuite refusée (`403`).
5. Créer un second projet, le soumettre, puis vérifier qu'un autre porteur ne peut ni le voir ni le
   modifier (`403`).

### F04 — Validation et rejet motivé (RG05, RG06, RG07)

1. Se connecter en administrateur, ouvrir `/administration/projets`.
2. Valider un projet soumis : statut « Validé » ; il disparaît de la liste des soumis.
3. Rejeter un autre projet soumis avec un motif : statut « Rejeté » et motif enregistré.
4. Tenter de rejeter un projet avec un motif vide ou composé d'espaces : refus attendu.
5. Se reconnecter en porteur : le motif de rejet est visible sur le projet.
6. Corriger le projet rejeté puis le soumettre à nouveau : statut « Soumis », motif effacé.
7. Vérifier qu'aucune page publique n'affiche les projets validés dans ce lot.

## 5. Tests automatisés

Lancer la suite PHPUnit (base `sahel_innov_test` uniquement) :

```bash
php artisan test
```

Résultat attendu : tous les tests passent et couvrent :

- RG01 : unicité d'e-mail insensible à la casse.
- RG02 : inscription = porteur uniquement ; changement de rôle réservé à l'administrateur.
- RG03 : statuts `brouillon`, `soumis`, `valide`, `rejete`.
- RG04 : modification limitée à `brouillon`/`rejete` et au porteur propriétaire.
- RG05 : rejet avec motif non vide obligatoire.
- RG06 : correction et resoumission d'un projet rejeté.
- RG07 : statut `valide` enregistré, aucune vitrine publique exposée.
- Sécurité : policies, validation, CSRF (formulaires), limitation des tentatives de connexion et
  d'inscription.

## 6. Vérifications de conformité

- Interface en français, lisible sans défilement horizontal à 360 px de largeur.
- Toutes les listes sont paginées.
- Aucune dépendance ajoutée à `composer.json` ou `package.json`.
- Aucun secret dans le dépôt Git (`.env` et `.env.testing` ignorés).
- Les migrations reproduisent `docs/Sahel_Innov_base.sql` : contraintes `CHECK`, index
  `LOWER(email)`, clés étrangères et comportements `ON DELETE`.
