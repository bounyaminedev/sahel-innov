# Contrats des interfaces web — lot 2

Application Blade rendue côté serveur. Les routes utilisent le middleware `web` (sessions, cookies,
CSRF) et répondent en HTML. Les formulaires utilisent `POST` avec `_method` (`PUT`/`PATCH`) lorsque
nécessaire et incluent `@csrf`. Les routes publiques n'ont pas de middleware `auth`.

## Règles transverses

- **Visiteur non connecté** sur une route protégée : redirection `302` vers `/connexion`.
- **Utilisateur connecté non autorisé** : réponse `403` avec page d'erreur en français.
- **Validation échouée** : redirection `302` vers le formulaire précédent avec messages d'erreur
  français et anciennes valeurs saisies.
- **Succès** : redirection `302` vers la page cible avec message de confirmation en session.
- **Mutations** : toujours en `POST`/`PUT`/`PATCH` avec CSRF, jamais en `GET`.
- **Scoping imbriqué** : `/projets/{projet}/jalons/{jalon}` vérifie que le jalon appartient au
  projet ; sinon `404`.
- **Pagination** : paramètre `page` ; vitrine 9 projets/page, administration mentors 15/page,
  projets du mentor 10/page ; `withQueryString()` pour conserver recherche et filtre.
- **Coordonnées** : aucune vue publique ne rend `email` ou `telephone` ; la requête de vitrine ne
  charge pas la relation `porteur`.

## Routes publiques de la vitrine (F08, RG07, RG11)

| Méthode | Chemin | Nom de route | Accès | Validation / comportement | Réponse |
|---------|--------|--------------|-------|---------------------------|---------|
| GET | `/vitrine` | `vitrine.index` | public, sans connexion | Liste des projets `statut = valide` uniquement, avec domaine. Paramètres facultatifs : `recherche` (chaîne, recherche partielle insensible à la casse sur `titre`, `resume`, `equipe`) et `domaine` (identifiant de domaine, combinable). Pagination 9/page avec query string conservée. Domaine inexistant ou invalide : aucun résultat, sans erreur. | `200` HTML ; état vide français si aucun résultat |
| GET | `/vitrine/{projet}` | `vitrine.show` | public, sans connexion | Affiche uniquement un projet `statut = valide` : titre, résumé, équipe, nom du domaine. Aucune adresse e-mail ni téléphone, aucun jalon, commentaire ou avancement. Projet inexistant ou non validé : `404`. | `200` HTML ; `404` sinon |

**Contrat de données visible** : la liste et la fiche publiques n'exposent que titre, résumé, équipe
et domaine. Le nom du porteur, son e-mail et son téléphone ne sont pas rendus.

## Routes de suivi privé (F06, F07, RG09, RG10)

Toutes les routes de cette section exigent une session authentifiée. Le suivi n'existe que pour un
projet au statut `valide`.

| Méthode | Chemin | Nom de route | Accès | Validation / comportement | Réponse |
|---------|--------|--------------|-------|---------------------------|---------|
| GET | `/projets/{projet}/suivi` | `projets.suivi` | porteur du projet, mentor attribué ou administrateur, projet `valide` | Affiche les jalons ordonnés, leur échéance, leur état terminé/non terminé, les commentaires avec auteur et date, le mentor attribué et l'avancement calculé (0 % sans jalon). | `200` HTML ; `403` si rôle non autorisé ou projet non validé |
| POST | `/projets/{projet}/jalons` | `projets.jalons.store` | porteur propriétaire, projet `valide` | `titre` requis, chaîne max 200, non composé uniquement d'espaces ; `echeance` nullable, date valide. Crée le jalon avec `termine = false`. | `302` vers `projets.suivi` ; `403` sinon ; erreurs de validation en session |
| PUT | `/projets/{projet}/jalons/{jalon}` | `projets.jalons.update` | porteur propriétaire, projet `valide`, jalon du projet | Mêmes règles que la création pour `titre` et `echeance` ; ne modifie jamais `termine`. | `302` vers `projets.suivi` ; `403`/`404` sinon |
| PATCH | `/projets/{projet}/jalons/{jalon}/terminer` | `projets.jalons.terminer` | porteur propriétaire, projet `valide`, jalon du projet | Bascule `termine` (terminé ↔ non terminé). | `302` vers `projets.suivi` ; `403`/`404` sinon |
| POST | `/projets/{projet}/jalons/{jalon}/commentaires` | `projets.jalons.commentaires.store` | mentor actuellement attribué, projet `valide`, jalon du projet | `contenu` requis, chaîne non vide après suppression des espaces. Auteur forcé à l'utilisateur connecté. | `302` vers `projets.suivi` (ancre jalon) ; `403`/`404` sinon ; erreurs de validation en session |

**Règles d'accès** :
- Le porteur et l'administrateur consultent le suivi mais ne commentent pas.
- Le mentor attribué consulte le suivi et commente mais ne modifie pas les jalons.
- L'administrateur ne modifie pas les jalons (seul le porteur propriétaire le fait).
- L'ancien mentor remplacé perd l'accès au suivi et ne peut plus commenter.

## Routes mentor (F07)

| Méthode | Chemin | Nom de route | Accès | Validation / comportement | Réponse |
|---------|--------|--------------|-------|---------------------------|---------|
| GET | `/mentor/projets` | `mentor.projets.index` | mentor connecté | Liste paginée (10/page) des projets `valide` dont `mentor_id` est l'utilisateur connecté. Affiche titre, domaine et lien vers le suivi. Aucun projet non attribué n'apparaît. | `200` HTML ; `403` si le rôle n'est pas mentor |

## Routes d'administration du mentorat (F05, RG08)

| Méthode | Chemin | Nom de route | Accès | Validation / comportement | Réponse |
|---------|--------|--------------|-------|---------------------------|---------|
| GET | `/administration/projets/mentors` | `admin.projets.mentors.index` | administrateur | Liste paginée (15/page) des projets `valide` avec domaine, porteur et mentor actuel éventuel ; formulaire de sélection d'un compte `mentor` (attribution ou remplacement). | `200` HTML ; `403` sinon |
| PATCH | `/administration/projets/{projet}/mentor` | `admin.projets.mentor.update` | administrateur, projet `valide` | `mentor_id` requis, entier, existant dans `users.id` avec `role = mentor`. Met à jour `mentor_id` (attribution ou remplacement). | `302` vers `admin.projets.mentors.index` ; `403` si non admin ou projet non validé ; erreurs de validation en session |

**Note de routage** : la route `GET /administration/projets/mentors` est déclarée avant toute route
d'administration utilisant `{projet}` pour éviter toute ambiguïté.

## Route existante modifiée — changement de rôle (RG02 + garde-fou lot 2)

| Méthode | Chemin | Nom de route | Accès | Comportement modifié |
|---------|--------|--------------|-------|----------------------|
| PATCH | `/administration/comptes/{user}/role` | `admin.comptes.role.update` | administrateur | Refuse désormais (`403`) si le compte cible est actuellement mentor d'au moins un projet, en plus des règles existantes (non-admin refusé, auto-modification refusée, rôle invalide refusé). Le rôle reste inchangé. Le formulaire correspondant est masqué dans la liste des comptes avec un message explicite. |

## Navigation et pages associées

- `GET /projets` (porteur) et `GET /projets/{projet}` : ajout d'un bouton vers `projets.suivi`
  lorsqu'un projet est `valide` et que l'utilisateur y est autorisé.
- En-tête : lien `Vitrine` pour tous ; pour le porteur, `Mes projets` ; pour le mentor, `Mes projets`
  pointant vers `mentor.projets.index` ; pour l'administrateur, lien vers
  `admin.projets.mentors.index` en plus des liens existants.
- `docs/design.md` est mis à jour pour refléter ces liens de navigation.

## Codes et en-têtes

- `200` : page HTML rendue.
- `302` : redirection après succès ou validation échouée.
- `403` : autorisation refusée (rôle, propriété, statut ou garde-fou de rôle).
- `404` : ressource inexistante, fiche publique non validée ou jalon hors du projet.
- `419` : jeton CSRF invalide (comportement Laravel standard).
- `429` : limitation de débit existante le cas échéant.
