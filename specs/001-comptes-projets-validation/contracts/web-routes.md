# Contrats des interfaces web — lot 1

Application Blade rendue côté serveur. Toutes les routes sont préfixées par le domaine de
l'application, utilisent le middleware `web` (sessions, cookies, CSRF) et répondent en HTML.
Les formulaires HTML utilisent `POST` avec `_method` (`PUT`/`PATCH`) lorsque nécessaire et
incluent `@csrf`.

## Règles transverses

- **Visiteur non connecté** : accès à une route protégée → redirection `302` vers `/connexion`.
- **Utilisateur connecté non autorisé** : réponse `403` avec page d'erreur en français.
- **Validation échouée** : redirection `302` vers le formulaire précédent avec messages d'erreur
  français et anciennes valeurs saisies (sauf mot de passe).
- **Succès** : redirection `302` vers la page cible avec message de confirmation en session.
- **Changement d'état** : toutes les actions de mutation sont en `POST`/`PATCH`/`PUT` (jamais en
  `GET`) et protégées par CSRF.
- **Pagination** : paramètre de requête `page`, 15 éléments par page pour les comptes et les
  projets soumis, 10 pour les projets du porteur.
- **E-mails** : normalisés en minuscules avant validation et enregistrement.
- **Libellés** : statuts affichés « Brouillon », « Soumis », « Validé », « Rejeté » ; valeurs
  stockées `brouillon`, `soumis`, `valide`, `rejete`.

## Routes publiques (F01)

| Méthode | Chemin | Nom de route | Accès | Validation / comportement | Réponse |
|---------|--------|--------------|-------|---------------------------|---------|
| GET | `/` | `accueil` | public | Redirige vers `/projets` si connecté, sinon `/connexion` | 302 |
| GET | `/inscription` | `inscription.create` | visiteur | Formulaire nom, e-mail, mot de passe, confirmation | 200 HTML |
| POST | `/inscription` | `inscription.store` | visiteur, `throttle:10,1` | `name` requis max 150 ; `email` requis e-mail max 255 unique insensible à la casse (RG01) ; `password` requis min 8 confirmé ; rôle forcé `porteur` (RG02) | 302 vers `/projets` + session authentifiée |
| GET | `/connexion` | `connexion.create` | visiteur | Formulaire e-mail, mot de passe, remember facultatif | 200 HTML |
| POST | `/connexion` | `connexion.store` | visiteur, limiteur 5 essais/min par e-mail+IP | `email` requis e-mail ; `password` requis ; identifiants invalides → erreur générique française | 302 vers `/projets` (ou URL voulue) ; sinon retour formulaire |
| POST | `/deconnexion` | `deconnexion` | connecté | Invalide et régénère la session | 302 vers `/connexion` |

**Erreurs attendues** :
- E-mail déjà utilisé (casse différente comprise) → erreur de validation, aucun compte créé (RG01).
- Tentative de connexion au-delà de 5 échecs par minute → erreur « Trop de tentatives… » avec délai.
- Tentative d'inscription au-delà de 10 par minute → réponse `429`/message français.

## Routes du porteur (F03)

| Méthode | Chemin | Nom de route | Accès | Validation / comportement | Réponse |
|---------|--------|--------------|-------|---------------------------|---------|
| GET | `/projets` | `projets.index` | connecté | Liste paginée des projets du porteur connecté ; pour un projet rejeté, affiche le motif | 200 HTML |
| GET | `/projets/creer` | `projets.create` | porteur | Formulaire titre, résumé, équipe, domaine (liste des domaines) | 200 HTML |
| POST | `/projets` | `projets.store` | porteur | `titre` requis max 200 ; `resume` requis ; `equipe` requis ; `domaine_id` requis existe dans `domaines` ; crée au statut `brouillon` avec `porteur_id` = utilisateur connecté (RG03) | 302 vers `/projets` |
| GET | `/projets/{projet}` | `projets.show` | porteur propriétaire ou administrateur | Détail, statut, motif de rejet éventuel (RG09 anticipée) | 200 HTML ; 403 sinon |
| GET | `/projets/{projet}/modifier` | `projets.edit` | porteur propriétaire, statut `brouillon` ou `rejete` | Formulaire prérempli | 200 HTML ; 403 si autre porteur ou statut non modifiable (RG04) |
| PUT | `/projets/{projet}` | `projets.update` | porteur propriétaire, statut `brouillon` ou `rejete` | Mêmes règles de validation que la création | 302 vers `/projets` ; 403 sinon (RG04) |
| POST | `/projets/{projet}/soumettre` | `projets.soumettre` | porteur propriétaire, statut `brouillon` ou `rejete` | Passe le statut à `soumis`, efface `motif_rejet` ; refuse `soumis`/`valide` (RG03, RG06) | 302 vers `/projets` ; 403 sinon |

## Routes d'administration (F02, F04)

| Méthode | Chemin | Nom de route | Accès | Validation / comportement | Réponse |
|---------|--------|--------------|-------|---------------------------|---------|
| GET | `/administration/comptes` | `admin.comptes.index` | administrateur | Liste paginée (15/page) : nom, e-mail, rôle | 200 HTML ; 403 sinon |
| PATCH | `/administration/comptes/{user}/role` | `admin.comptes.role.update` | administrateur | `role` requis dans `porteur`, `mentor`, `administrateur` (RG02) ; refus si `user` = administrateur connecté | 302 vers `/administration/comptes` |
| GET | `/administration/projets` | `admin.projets.index` | administrateur | Liste paginée (15/page) des projets au statut `soumis` uniquement, avec porteur et domaine | 200 HTML ; 403 sinon |
| POST | `/administration/projets/{projet}/valider` | `admin.projets.valider` | administrateur, projet au statut `soumis` | Passe le statut à `valide` (RG03) ; refuse tout autre statut | 302 vers `/administration/projets` ; 403 sinon |
| POST | `/administration/projets/{projet}/rejeter` | `admin.projets.rejeter` | administrateur, projet au statut `soumis` | `motif_rejet` requis, chaîne non vide après suppression des espaces (RG05) ; passe le statut à `rejete` et enregistre le motif ; refuse tout autre statut | 302 vers `/administration/projets` ; erreurs de validation si motif vide |

## Contrat de données visible

- Le porteur voit ses propres projets avec titre, domaine, statut et motif de rejet si `rejete`.
- L'administrateur voit la liste des comptes (nom, e-mail, rôle) et la liste des projets soumis
  (titre, porteur, domaine, résumé, équipe, date de soumission).
- Aucune adresse e-mail ni téléphone d'étudiant n'est exposé sur une page publique (RG11, hors
  vitrine de toute façon).
- Aucune page publique n'affiche de projet validé dans ce lot (RG07) ; seul le tableau
  d'administration et le porteur propriétaire voient le statut `valide`.

## Codes et en-têtes

- `200` : page HTML rendue.
- `302` : redirection après succès ou validation échouée.
- `403` : autorisation refusée (rôle ou propriété/statut).
- `404` : ressource inexistante (liaison de modèle).
- `419` : jeton CSRF invalide (comportement Laravel standard).
- `429` : limitation de débit dépassée (middleware `throttle`).
