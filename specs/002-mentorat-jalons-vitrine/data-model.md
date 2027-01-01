# Modèle de données — lot 2

**Fonctionnalité** : Mentorat, jalons et vitrine publique (F05–F08, RG07–RG11)
**Référence de schéma** : `docs/Sahel_Innov_base.sql` (version 1.0)

## Vue d'ensemble

Le schéma PostgreSQL du lot 1 contient déjà toutes les tables nécessaires. Le lot 2 exploite
`users`, `domaines`, `projets`, `jalons` et `commentaires`. **Aucune nouvelle migration ni colonne
n'est nécessaire.** La table `demandes_contact` reste hors périmètre.

L'avancement n'est pas une donnée stockée : il est calculé à partir des jalons (RG10). Les
coordonnées des étudiants (`users.email`, `users.telephone`) ne sont jamais exposées par la
vitrine (RG11).

## Entités utilisées

### User (`users`)

Compte existant avec `name`, `email`, `password`, `telephone` (facultatif), `role` parmi
`porteur`, `mentor`, `administrateur`.

**Relations ajoutées ou exploitées** :
- `projets()` : projets dont l'utilisateur est le porteur (`porteur_id`) — existant.
- `projetsEncadres()` : projets dont l'utilisateur est le mentor (`mentor_id`) — nouveau.
- `commentaires()` : commentaires rédigés par l'utilisateur (`auteur_id`) — nouveau.

**Règles métier** :
- Seul un compte de rôle `mentor` peut être attribué comme mentor (RG08, contrôle applicatif).
- Un compte référencé comme mentor d'au moins un projet ne peut pas changer de rôle ; le contrôle
  est fait par `UserPolicy::updateRole()` avant toute écriture. Après remplacement sur tous ses
  projets, le changement redevient possible.
- `email` et `telephone` sont privés : jamais sélectionnés ni affichés dans les vues publiques.

### Domaine (`domaines`)

Existant : `id`, `nom` unique. Sert au classement des projets et au filtre de la vitrine publique.
Aucun CRUD de domaine dans ce lot.

### Projet (`projets`)

| Colonne | Type SQL | Contraintes | Règles du lot 2 |
|---------|----------|-------------|-----------------|
| `id` | `BIGSERIAL` | clé primaire | — |
| `porteur_id` | `BIGINT` | `NOT NULL`, FK `users(id)` `ON DELETE RESTRICT` | propriétaire unique |
| `mentor_id` | `BIGINT` | nullable, FK `users(id)` `ON DELETE SET NULL`, `CHECK (mentor_id IS NULL OR statut = 'valide')` | attribué ou remplacé uniquement sur projet `valide` (RG08) |
| `domaine_id` | `BIGINT` | `NOT NULL`, FK `domaines(id)` `ON DELETE RESTRICT` | filtre public |
| `titre` | `VARCHAR(200)` | `NOT NULL` | champ public, recherche |
| `resume` | `TEXT` | `NOT NULL` | champ public, recherche |
| `equipe` | `TEXT` | `NOT NULL` | champ public, recherche |
| `statut` | `VARCHAR(20)` | `NOT NULL DEFAULT 'brouillon'`, `CHECK` parmi `brouillon`, `soumis`, `valide`, `rejete` | seul `valide` est visible en vitrine (RG07) et ouvre le suivi |
| `motif_rejet` | `TEXT` | nullable, `CHECK` si `rejete` | inchangé |
| `image`, `document` | `VARCHAR(255)` | nullable | hors périmètre, jamais exposés dans ce lot |

**Index existants** : `projets_porteur_idx`, `projets_mentor_idx`, `projets_filtre_idx
(statut, domaine_id)`. L'index `projets_filtre_idx` sert la vitrine ; `projets_mentor_idx` sert la
liste du mentor.

**Relations ajoutées** :
- `Projet` `hasMany` `Jalon` (`jalons()`).
- `Projet` `belongsTo` `User` mentor (`mentor()`) — existant.

**Méthode d'avancement (RG10)** :
- `Projet::avancement(): int` retourne `0` si le projet n'a aucun jalon ;
- sinon `(int) round(nombre de jalons terminés / nombre total de jalons * 100)` ;
- aucune valeur n'est stockée en base et aucun champ de formulaire ne permet de la saisir ;
- le calcul s'appuie sur les jalons chargés ou comptés, sans requête par projet dans les listes.

### Jalon (`jalons`)

| Colonne | Type SQL | Contraintes | Règles |
|---------|----------|-------------|--------|
| `id` | `BIGSERIAL` | clé primaire | — |
| `projet_id` | `BIGINT` | `NOT NULL`, FK `projets(id)` `ON DELETE CASCADE` | projet validé du porteur connecté |
| `titre` | `VARCHAR(200)` | `NOT NULL` | requis, chaîne max 200, non composé uniquement d'espaces |
| `echeance` | `DATE` | nullable | facultative, date valide si renseignée |
| `termine` | `BOOLEAN` | `NOT NULL DEFAULT FALSE` | non terminé à la création ; basculé par action dédiée |
| `created_at`, `updated_at` | `TIMESTAMP` | nullable | géré par Eloquent |

**Index** : `jalons_projet_idx (projet_id)`.

**Règles métier** :
- Ajout, modification et bascule `termine` réservés au porteur du projet et uniquement si le projet
  est `valide` (FR-006 à FR-009).
- Un jalon ne peut être manipulé que via le projet auquel il appartient (scoping de route).
- Aucune suppression de jalon dans ce lot.

### Commentaire (`commentaires`)

| Colonne | Type SQL | Contraintes | Règles |
|---------|----------|-------------|--------|
| `id` | `BIGSERIAL` | clé primaire | — |
| `jalon_id` | `BIGINT` | `NOT NULL`, FK `jalons(id)` `ON DELETE CASCADE` | jalon d'un projet validé attribué au mentor |
| `auteur_id` | `BIGINT` | `NOT NULL`, FK `users(id)` `ON DELETE RESTRICT` | mentor actuellement attribué au projet |
| `contenu` | `TEXT` | `NOT NULL` | requis, non vide après suppression des espaces |
| `created_at`, `updated_at` | `TIMESTAMP` | nullable | `created_at` affiché dans le suivi |

**Index** : `commentaires_jalon_idx (jalon_id)`.

**Règles métier** :
- Seul le mentor attribué au projet peut créer un commentaire (F07, RG09).
- Le commentaire est rattaché à un jalon du projet ; l'auteur est l'utilisateur connecté, jamais un
  identifiant fourni par la requête.
- Les commentaires sont affichés dans le suivi avec le nom de l'auteur et la date ; aucune
  modification ni suppression dans ce lot.

## Relations

- `User` (porteur) 1 — N `Projet` via `porteur_id`.
- `User` (mentor) 0..1 — N `Projet` via `mentor_id` : un projet a au plus un mentor, un mentor peut
  encadrer plusieurs projets validés.
- `Domaine` 1 — N `Projet` via `domaine_id`.
- `Projet` 1 — N `Jalon` via `projet_id` (suppression en cascade si le projet est supprimé).
- `Jalon` 1 — N `Commentaire` via `jalon_id` (suppression en cascade si le jalon est supprimé).
- `User` (auteur) 1 — N `Commentaire` via `auteur_id` (suppression restreinte).

## Accès aux données par rôle

| Donnée / action | Visiteur | Porteur du projet | Mentor attribué | Autre mentor | Administrateur |
|-----------------|----------|-------------------|-----------------|--------------|----------------|
| Vitrine publique (`valide` uniquement) | oui | oui | oui | oui | oui |
| Fiche publique d'un projet `valide` | oui | oui | oui | oui | oui |
| Fiche publique d'un projet non validé | non (`404`) | non (`404`) | non (`404`) | non (`404`) | non (`404`) |
| Suivi (jalons, commentaires, avancement) | non (connexion) | oui si `valide` | oui si attribué | non (`403`) | oui si `valide` |
| Ajouter / modifier / cocher un jalon | non | oui si `valide` | non (`403`) | non (`403`) | non (`403`) |
| Commenter un jalon | non | non (`403`) | oui si attribué | non (`403`) | non (`403`) |
| Attribuer / remplacer un mentor | non | non (`403`) | non (`403`) | non (`403`) | oui si `valide` |
| Changer le rôle d'un mentor attribué | non | non | non | non | non (`403`) |

- RG07 : toute requête de la vitrine est filtrée sur `statut = valide`.
- RG08 : `mentor_id` n'est écrit que sur un projet `valide` et vers un compte `mentor`.
- RG09 : le suivi exige le porteur, le mentor attribué ou l'administrateur.
- RG10 : l'avancement est calculé, jamais stocké.
- RG11 : `users.email` et `users.telephone` ne sont jamais chargés ni rendus par la vitrine.

## Validation applicative

| Champ / action | Règles |
|----------------|--------|
| Attribution `mentor_id` | requis, entier, existe dans `users.id` avec `role = mentor` ; projet `valide` ; administrateur |
| Jalon `titre` | requis, chaîne, max 200, au moins un caractère non blanc |
| Jalon `echeance` | nullable, date valide |
| Jalon `termine` | non accepté en création/modification ; bascule par action dédiée |
| Commentaire `contenu` | requis, chaîne, non vide après `trim` |
| Recherche vitrine `recherche` | nullable, chaîne ; nettoyage des espaces ; recherche partielle insensible à la casse sur `titre`, `resume`, `equipe` |
| Filtre vitrine `domaine` | nullable, identifiant de domaine ; domaine inexistant ou invalide → aucun résultat sans erreur |
| Pagination vitrine | 9 projets par page ; conservation de `recherche` et `domaine` |
| Changement de rôle | rôle valide parmi les trois ; refusé pour soi-même et pour un mentor attribué à au moins un projet |

## Données de démonstration

Le seeder du lot 1 reste valable : trois comptes (administrateur, porteur, mentor), trois domaines
et quatre projets dont un projet validé. Aucune donnée supplémentaire n'est imposée par ce lot ; les
scénarios manuels de `quickstart.md` créent jalons et commentaires via l'interface ou les tests
créent leurs propres données avec les factories.
