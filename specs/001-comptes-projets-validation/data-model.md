# Modèle de données — lot 1

**Fonctionnalité** : Comptes et validation des projets (F01–F04, RG01–RG07)
**Référence de schéma** : `docs/Sahel_Innov_base.sql` (version 1.0)

## Vue d'ensemble

Le schéma métier PostgreSQL comporte six tables. Le lot 1 utilise principalement `users`,
`domaines` et `projets`. Les tables `jalons`, `commentaires` et `demandes_contact` sont créées
conformément au SQL de référence mais ne sont exposées par aucune fonctionnalité de ce lot.

## Entités utilisées par le lot 1

### User (`users`)

Représente un compte utilisateur, quel que soit son rôle.

| Colonne | Type SQL | Contraintes | Règles |
|---------|----------|-------------|--------|
| `id` | `BIGSERIAL` | clé primaire | — |
| `name` | `VARCHAR(150)` | `NOT NULL` | requis, 150 caractères max |
| `email` | `VARCHAR(255)` | `NOT NULL` | requis, format e-mail, unique sans tenir compte de la casse (RG01) |
| `password` | `VARCHAR(255)` | `NOT NULL` | haché (bcrypt), jamais affiché |
| `telephone` | `VARCHAR(30)` | nullable | facultatif, 30 caractères max |
| `role` | `VARCHAR(20)` | `NOT NULL DEFAULT 'porteur'`, `CHECK (role IN ('porteur','mentor','administrateur'))` | RG02 : inscription publique = `porteur` uniquement |
| `remember_token` | `VARCHAR(100)` | nullable | géré par Laravel |
| `created_at` | `TIMESTAMP` | nullable | géré par Eloquent |
| `updated_at` | `TIMESTAMP` | nullable | géré par Eloquent |

**Index / contraintes** :
- `CREATE UNIQUE INDEX users_email_unique ON users (LOWER(email))` (RG01).
- Contrainte `CHECK` sur `role` (RG02).

**Règles métier** :
- Un seul compte par adresse e-mail, casse ignorée. Les e-mails sont normalisés en minuscules à
  l'inscription et à la connexion.
- Seul l'administrateur peut changer un rôle, parmi les trois valeurs autorisées.
- Un administrateur ne peut pas modifier son propre rôle.
- La colonne `email_verified_at` du squelette Laravel n'existe pas dans le schéma de référence.

### Domaine (`domaines`)

| Colonne | Type SQL | Contraintes | Règles |
|---------|----------|-------------|--------|
| `id` | `BIGSERIAL` | clé primaire | — |
| `nom` | `VARCHAR(100)` | `NOT NULL`, `UNIQUE` | unique, 100 caractères max |
| `created_at` | `TIMESTAMP` | nullable | géré par Eloquent |
| `updated_at` | `TIMESTAMP` | nullable | géré par Eloquent |

**Règles métier** :
- Un projet référence obligatoirement un domaine existant.
- Aucune gestion CRUD des domaines dans le lot 1 : les domaines sont fournis par les données de
  démonstration.
- Un domaine référencé par un projet ne peut pas être supprimé (`ON DELETE RESTRICT`).

### Projet (`projets`)

| Colonne | Type SQL | Contraintes | Règles |
|---------|----------|-------------|--------|
| `id` | `BIGSERIAL` | clé primaire | — |
| `porteur_id` | `BIGINT` | `NOT NULL`, FK `users(id)` `ON DELETE RESTRICT` | propriétaire du projet |
| `mentor_id` | `BIGINT` | nullable, FK `users(id)` `ON DELETE SET NULL`, `CHECK (mentor_id IS NULL OR statut = 'valide')` | reste nul dans le lot 1 (RG08 pour le lot 2) |
| `domaine_id` | `BIGINT` | `NOT NULL`, FK `domaines(id)` `ON DELETE RESTRICT` | domaine obligatoire |
| `titre` | `VARCHAR(200)` | `NOT NULL` | requis, 200 caractères max |
| `resume` | `TEXT` | `NOT NULL` | requis |
| `equipe` | `TEXT` | `NOT NULL` | requis |
| `statut` | `VARCHAR(20)` | `NOT NULL DEFAULT 'brouillon'`, `CHECK (statut IN ('brouillon','soumis','valide','rejete'))` | RG03 |
| `motif_rejet` | `TEXT` | nullable, `CHECK (statut <> 'rejete' OR NULLIF(TRIM(motif_rejet), '') IS NOT NULL)` | obligatoire si `rejete` (RG05) |
| `image` | `VARCHAR(255)` | nullable | non utilisé dans le lot 1 |
| `document` | `VARCHAR(255)` | nullable | non utilisé dans le lot 1 |
| `created_at` | `TIMESTAMP` | nullable | géré par Eloquent |
| `updated_at` | `TIMESTAMP` | nullable | géré par Eloquent |

**Index** :
- `projets_porteur_idx (porteur_id)`
- `projets_mentor_idx (mentor_id)`
- `projets_filtre_idx (statut, domaine_id)`

**Règles métier et transitions** :

| Statut stocké | Libellé affiché | Modifiable par le porteur | Soumission possible | Traitement admin |
|---------------|-----------------|---------------------------|---------------------|------------------|
| `brouillon` | Brouillon | oui | oui → `soumis` | non |
| `soumis` | Soumis | non | non | valider → `valide` ou rejeter → `rejete` |
| `valide` | Validé | non | non | non (déjà traité) |
| `rejete` | Rejeté | oui | oui → `soumis` (efface `motif_rejet`) | non (doit être resoumis) |

- RG04 : modification autorisée uniquement à `brouillon` ou `rejete`, et uniquement par le porteur.
- RG05 : le passage à `rejete` exige un motif non vide.
- RG06 : `rejete → soumis` autorisé pour le porteur, après correction ou directement.
- RG07 : le statut `valide` est enregistré ; aucune vue publique n'expose les projets dans le lot 1.
- L'avancement, les jalons, les commentaires et le mentor attribué ne sont pas gérés dans ce lot.

## Tables du schéma créées mais hors périmètre du lot 1

### Jalon (`jalons`)

`id`, `projet_id` (FK `projets(id)` `ON DELETE CASCADE`), `titre VARCHAR(200)`, `echeance DATE`
nullable, `termine BOOLEAN DEFAULT FALSE`, `created_at`, `updated_at` ; index `jalons_projet_idx`.
Aucune fonctionnalité de ce lot.

### Commentaire (`commentaires`)

`id`, `jalon_id` (FK `jalons(id)` `ON DELETE CASCADE`), `auteur_id` (FK `users(id)`
`ON DELETE RESTRICT`), `contenu TEXT`, `created_at`, `updated_at` ; index
`commentaires_jalon_idx`. Aucune fonctionnalité de ce lot.

### DemandeContact (`demandes_contact`)

`id`, `projet_id` (FK `projets(id)` `ON DELETE CASCADE`), `nom VARCHAR(150)`,
`email VARCHAR(255)`, `message TEXT`, `created_at`, `updated_at` ; index `demandes_projet_idx`.
Aucune fonctionnalité de ce lot.

## Relations

- `User` (porteur) 1 — N `Projet` via `porteur_id`.
- `User` (mentor) 0..1 — N `Projet` via `mentor_id` (nul dans le lot 1).
- `Domaine` 1 — N `Projet` via `domaine_id`.
- `Projet` 1 — N `Jalon` via `projet_id` (hors lot 1).
- `Jalon` 1 — N `Commentaire` via `jalon_id` (hors lot 1).
- `User` (auteur) 1 — N `Commentaire` via `auteur_id` (hors lot 1).
- `Projet` 1 — N `DemandeContact` via `projet_id` (hors lot 1).

## Validation applicative

| Champ | Règles |
|-------|--------|
| Inscription `name` | requis, chaîne, max 150 |
| Inscription `email` | requis, e-mail, max 255, unique insensible à la casse |
| Inscription `password` | requis, chaîne, minimum 8, confirmation requise |
| Connexion `email` / `password` | requis, e-mail / chaîne |
| Projet `titre` | requis, chaîne, max 200 |
| Projet `resume` | requis, chaîne |
| Projet `equipe` | requis, chaîne |
| Projet `domaine_id` | requis, entier, existe dans `domaines.id` |
| Rejet `motif_rejet` | requis pour un rejet, chaîne, non vide après `trim` |
| Rôle `role` | requis, dans `porteur`, `mentor`, `administrateur` |

## Données de démonstration

- Comptes : un administrateur, un porteur, un mentor (adresses fictives `@example.test`).
- Domaines : Informatique, Énergie, Agriculture.
- Projets : un brouillon, un soumis, un validé et un rejeté avec motif, répartis entre le porteur
  de démonstration et les domaines.
