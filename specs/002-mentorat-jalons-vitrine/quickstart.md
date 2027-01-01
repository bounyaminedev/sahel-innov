# Guide de validation rapide — lot 2

**Fonctionnalité** : Mentorat, jalons et vitrine publique (F05–F08, RG07–RG11)
**Objectif** : vérifier le parcours complet sur la base de test PostgreSQL dédiée ou une base de
démonstration, sans jamais toucher à la base principale `sahel_innov`.

## Prérequis

- Lot 1 installé et fonctionnel.
- PHP 8.3+, Composer, Node.js, PostgreSQL installés.
- Dépendances déjà présentes (`composer install`, `npm install`).
- **Ne jamais** lancer `migrate:fresh`, `db:wipe`, `migrate:reset` ou `RefreshDatabase` sur la base
  principale `sahel_innov`.

## 1. Base PostgreSQL de test dédiée

La base `sahel_innov_test` est déjà configurée dans `phpunit.xml` et protégée par
`tests/TestCase.php`. Vérifier que la base existe :

```bash
createdb sahel_innov_test
```

Le fichier `.env.testing` non versionné fournit les identifiants locaux
(`DB_CONNECTION=pgsql`, `DB_DATABASE=sahel_innov_test`, `SESSION_DRIVER=array`,
`CACHE_STORE=array`). Aucune migration nouvelle n'est nécessaire pour le lot 2 : le schéma du lot 1
contient déjà `jalons`, `commentaires` et `projets.mentor_id`.

## 2. Données de démonstration

Sur une base de démonstration uniquement, le seeder du lot 1 fournit :

| Rôle | E-mail | Mot de passe |
|------|--------|--------------|
| Administrateur | `admin@example.test` | `demo-password` (ou `DEMO_PASSWORD`) |
| Porteur | `porteur@example.test` | `demo-password` (ou `DEMO_PASSWORD`) |
| Mentor | `mentor@example.test` | `demo-password` (ou `DEMO_PASSWORD`) |

Le projet « Irrigation intelligente des périmètres maraîchers » est au statut « Validé ». Les
scénarios ci-dessous créent les jalons et commentaires via l'interface.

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

### F05 / RG08 — Attribuer ou remplacer un mentor

1. Se connecter en administrateur (`admin@example.test`) et ouvrir l'attribution des mentors
   (`/administration/projets/mentors`).
2. Vérifier que seuls les projets validés sont listés et que le compte mentor est proposé.
3. Attribuer `mentor@example.test` au projet validé : le mentor apparaît sur la ligne.
4. Créer un second compte de rôle mentor via l'administration des comptes, puis remplacer le mentor
   du projet par ce second compte.
5. Vérifier que l'ancien mentor n'accède plus au suivi (`403`) et que le nouveau y accède.
6. Tenter d'attribuer un compte porteur ou administrateur comme mentor, ou un mentor à un projet
   brouillon/soumis/rejeté : refus attendu.
7. Se connecter avec un compte non administrateur et tenter l'attribution : accès refusé.
8. Tenter de changer le rôle du mentor encore attribué depuis `/administration/comptes` : refus
   attendu, rôle inchangé ; après remplacement, le changement redevient possible.

### F06 / RG10 — Jalons et avancement

1. Se connecter en porteur (`porteur@example.test`) et ouvrir le suivi du projet validé depuis
   « Mes projets ».
2. Vérifier l'avancement à `0 %` sans jalon.
3. Ajouter deux jalons avec un titre ; l'échéance est facultative. Vérifier qu'ils sont créés non
   terminés et que l'avancement reste `0 %`.
4. Modifier le titre ou l'échéance d'un jalon : la modification est visible.
5. Marquer le premier jalon terminé : avancement `50 %`. Marquer le second : `100 %`.
6. Repasser un jalon à non terminé : l'avancement diminue en conséquence.
7. Tenter un titre vide ou composé d'espaces : message d'erreur français.
8. Tenter d'ajouter/modifier/cocher un jalon sur un projet non validé ou appartenant à un autre
   porteur : accès refusé.

### F07 / RG09 — Mentor, commentaires et suivi privé

1. Se connecter en mentor attribué (`mentor@example.test`), ouvrir « Mes projets » : seul le projet
   attribué apparaît.
2. Ouvrir le suivi : jalons, avancement et commentaires sont visibles.
3. Ajouter un commentaire non vide sur un jalon : il apparaît avec le nom du mentor et la date.
4. Tenter un commentaire vide ou composé d'espaces : refus attendu.
5. Vérifier que le porteur et l'administrateur voient le commentaire dans le suivi.
6. Vérifier que le porteur et l'administrateur ne peuvent pas commenter, et que le mentor ne peut
   pas modifier/cocher les jalons.
7. Avec un autre mentor non attribué ou un autre porteur, ouvrir directement
   `/projets/{id}/suivi` : accès refusé (`403`). En visiteur non connecté : redirection vers la
   connexion.

### F08 / RG07 / RG11 — Vitrine publique

1. Se déconnecter ou ouvrir une fenêtre de navigation privée, puis ouvrir `/vitrine` sans être
   connecté.
2. Vérifier que seuls les projets validés apparaissent (le brouillon, le soumis et le rejeté sont
   absents).
3. Rechercher un mot-clé du titre, du résumé ou de l'équipe (casse différente comprise) : seuls les
   projets validés correspondants apparaissent.
4. Filtrer par domaine, puis combiner recherche et filtre : résultats cohérents.
5. Cliquer sur un projet pour ouvrir sa fiche publique : titre, résumé, équipe et domaine sont
   visibles ; aucune adresse e-mail, aucun téléphone, aucun jalon/commentaire/avancement n'est
   affiché.
6. Tenter d'ouvrir directement `/vitrine/{id}` pour un projet non validé : `404`.
7. Avec suffisamment de projets validés, vérifier la pagination et la conservation de la recherche
   et du filtre entre les pages.
8. Vérifier les états vides : aucun projet validé, recherche sans résultat.

## 5. Tests automatisés

Lancer la suite PHPUnit sur la base `sahel_innov_test` uniquement :

```bash
php artisan test
```

Résultat attendu : tous les tests passent, dont les nouveaux tests du lot 2 :

- `MentoratTest` : attribution/remplacement, rôle mentor obligatoire, projet non validé refusé,
  non-administrateur refusé (RG08).
- `JalonTest` : ajout, modification, bascule terminé/non terminé, validation du titre, scoping et
  autorisations.
- `ProjetAvancementTest` : 0 % sans jalon, arrondi, 50 %, 100 % (RG10).
- `CommentaireTest` : commentaire du mentor attribué, contenu non vide, refus des autres rôles et de
  l'ancien mentor remplacé (F07, RG09).
- `SuiviAccesTest` : accès porteur/mentor attribué/administrateur, refus des autres, redirection des
  visiteurs, projet non validé refusé (RG09).
- `VitrineTest` : accès public, uniquement validés, recherche insensible à la casse, filtre,
  pagination avec query string, fiche sans coordonnées, `404` pour non validé, états vides (RG07,
  RG11).
- `ComptesRolesTest` : refus de changement de rôle d'un mentor attribué, autorisation après
  remplacement.

## 6. Vérifications de conformité

- Interface entièrement en français, utilisable sans défilement horizontal à 360 px.
- Toutes les listes (vitrine, mentors, administration, suivi) sont paginées ou justifiées.
- Aucune dépendance ajoutée à `composer.json` ou `package.json`.
- Aucun secret dans Git ; aucune migration ni réinitialisation de la base principale.
- Les composants `x-button`, `x-field`, `x-card`, `x-alert` et `x-status-badge` sont réutilisés.
- Aucun e-mail ni téléphone d'étudiant n'apparaît sur la vitrine ou la fiche publique.
