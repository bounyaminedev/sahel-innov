# Recherche et décisions techniques — lot 2

**Fonctionnalité** : Mentorat, jalons et vitrine publique (F05–F08, RG07–RG11)
**Date** : 2027-01-01

## 1. Réutilisation du schéma PostgreSQL existant

**Décision** : ne créer aucune migration. Utiliser les tables `jalons` et `commentaires` ainsi que
`projets.mentor_id` déjà créés par le lot 1 conformément à `docs/Sahel_Innov_base.sql`, avec la
contrainte `CHECK mentor_si_valide` et les index existants (`projets_mentor_idx`,
`jalons_projet_idx`, `commentaires_jalon_idx`).

**Justification** : le schéma de référence est déjà complet et testé par `SchemaTest`. Le lot 2
n'ajoute aucune donnée ni colonne : l'avancement est calculé (RG10) et les coordonnées ne sont pas
dupliquées. Éviter une migration inutile respecte le principe de prudence et protège la base
principale.

**Alternatives écartées** :
- Ajouter une colonne `avancement` : interdit par RG10 et source d'incohérence.
- Recréer les tables ou modifier les contraintes : inutile et risqué pour la base principale.

## 2. Modèles `Jalon` et `Commentaire` et calcul de l'avancement

**Décision** : créer les modèles Eloquent `Jalon` (`projet_id`, `titre`, `echeance`, `termine`) et
`Commentaire` (`jalon_id`, `auteur_id`, `contenu`) avec leurs relations et factories de test.
Ajouter `Projet::jalons()`, `Jalon::commentaires()`, `Commentaire::auteur()` et sur `Projet` une
méthode `avancement(): int` qui retourne `0` sans jalon, sinon
`(int) round($termines / $total * 100)`. Les vues chargent les jalons et commentaires groupés pour
éviter les requêtes par projet.

**Justification** : RG10 impose un calcul non stocké et le dossier de conception prévoit la méthode
`avancement()` sur `Projet`. Le calcul centralisé est testable et lisible. Les casts `date` et
`boolean` évitent les conversions dispersées.

**Alternatives écartées** :
- Calculer le pourcentage dans chaque contrôleur ou vue : duplication et risque d'écart entre
  pages.
- Colonne calculée ou trigger PostgreSQL : complexité inutile pour un besoin académique.

## 3. Autorisations et contrôle serveur

**Décision** : étendre `ProjetPolicy` avec des méthodes explicites :
- `attribuerMentor(User, Projet)` : administrateur et projet `valide` ;
- `suivre(User, Projet)` : projet `valide` et utilisateur porteur du projet, mentor attribué ou
  administrateur ;
- `gererJalons(User, Projet)` : porteur propriétaire et projet `valide` ;
- `commenter(User, Projet)` : mentor actuellement attribué et projet `valide` ;
- `listerEncadres(User)` : rôle mentor pour la liste de ses projets attribués.

Les routes de mutation sont protégées par `Gate::authorize` et les form requests autorisent via la
même policy. Les routes imbriquées `/projets/{projet}/jalons/{jalon}` utilisent le scoping de
liaison Laravel pour refuser un jalon rattaché à un autre projet.

**Justification** : la constitution exige des policies serveur ; les policies existantes
`ProjetPolicy` et `UserPolicy` sont déjà le point central des autorisations du lot 1. Les contrôles
d'interface ne servent qu'au confort.

**Alternatives écartées** :
- Vérifications de rôles dans les contrôleurs : dispersion et oublis possibles.
- Package de permissions : dépendance interdite.

## 4. Garde-fou sur le rôle d'un mentor attribué

**Décision** : dans `UserPolicy::updateRole()`, refuser si l'utilisateur cible est référencé comme
mentor d'au moins un projet (`projetsEncadres()->exists()`), en plus du refus d'auto-modification
existant. La liste des comptes affiche un message explicite et masque le formulaire pour ces
comptes. Le remplacement du mentor par un autre met fin à cette restriction pour l'ancien mentor.

**Justification** : un changement de rôle laisserait des projets validés avec un mentor qui n'a plus
ce rôle, ce que la spécification interdit. Le contrôle en policy couvre aussi les requêtes directes
et les tests.

**Alternatives écartées** :
- Contrôle uniquement dans le formulaire : contournable par requête directe.
- Empêcher le remplacement du mentor : non demandé et bloquerait la formation.

## 5. Vitrine publique et fiche projet

**Décision** : créer `VitrineController` avec deux actions publiques :
- liste filtrée strictement sur `statut = valide`, avec recherche `recherche` insensible à la casse
  et partielle sur `titre`, `resume` et `equipe` (`ILIKE` PostgreSQL), filtre `domaine` par
  identifiant, pagination de 9 projets par page avec `withQueryString()` ;
- fiche `show` qui renvoie `404` si le projet n'est pas `valide` et n'affiche que `titre`, `resume`,
  `equipe` et le nom du domaine.

La requête ne charge pas la relation `porteur` et les vues ne rendent jamais `email` ni `telephone`.
La fiche publique n'affiche ni jalons, ni commentaires, ni avancement (éléments du suivi privé).

**Justification** : RG07 impose le filtre de statut, RG11 impose l'absence de coordonnées. Utiliser
`ILIKE` natif de PostgreSQL évite une dépendance de recherche. La pagination Laravel existante
avec query string conserve les critères.

**Alternatives écartées** :
- Filtrage en PHP après chargement : risque d'exposer des projets non validés et inefficace.
- Recherche avec package externe (Scout, Meilisearch) : dépendance non autorisée.
- Afficher le suivi sur la fiche publique : contredit RG09.

## 6. Attribution et remplacement du mentor

**Décision** : page d'administration dédiée listant les projets validés (pagination 15) avec select
des comptes ayant le rôle `mentor`, et action `PATCH` de mise à jour de `mentor_id`.
`UpdateMentorRequest` valide `mentor_id` obligatoire, existant et de rôle mentor. Le remplacement
écrase simplement l'ancien `mentor_id` ; l'accès de l'ancien mentor est évalué à chaque requête via
la policy.

**Justification** : un seul mentor par projet est modélisé par la colonne `mentor_id` ; le
remplacement est atomique et ne nécessite pas de table d'historique dans ce lot. La validation
applicative complète la contrainte PostgreSQL.

**Alternatives écartées** :
- Table d'affectations multiples : hors périmètre et contredit « au plus un mentor ».
- Suppression sans remplacement : non demandée par la spécification.

## 7. Jalons et commentaires — règles de validation

**Décision** : utiliser des form requests dédiés :
- `StoreJalonRequest` / `UpdateJalonRequest` : `titre` requis, chaîne max 200, non composé
  uniquement d'espaces ; `echeance` nullable et date ; `termine` n'est jamais accepté depuis la
  requête de création/modification (valeur par défaut `false`, bascule par action dédiée) ;
- `StoreCommentaireRequest` : `contenu` requis, chaîne non vide après suppression des espaces,
  trim avant enregistrement ;
- `UpdateMentorRequest` : `mentor_id` requis, entier, existe dans `users` avec `role = mentor`.

**Justification** : les règles reprennent les contraintes SQL et la spécification, avec des messages
français centralisés. Séparer la bascule `termine` évite qu'un formulaire d'édition permette de
modifier un champ non prévu.

**Alternatives écartées** :
- Validation dans les contrôleurs : moins lisible et plus difficile à tester.
- Autoriser `termine` dans le formulaire d'édition : mélange édition et progression.

## 8. Interface, navigation et accessibilité

**Décision** : réutiliser le layout et les composants existants (`x-button`, `x-field`, `x-card`,
`x-alert`, `x-status-badge`). Ajouter un lien `Vitrine` dans l'en-tête, la navigation mentor vers
ses projets attribués et un accès administrateur à l'attribution des mentors. Mettre à jour
`docs/design.md` en conséquence. Les formulaires de jalon et de commentaire utilisent `x-field`
(libellés et erreurs accessibles) et les actions sensibles ne sont affichées que si la policy
l'autorise. Les listes affichent un état vide explicite et se replient en une colonne à 360 px.

**Justification** : cohérence avec le design system et la constitution (français, 360 px,
accessibilité). Aucun framework frontend supplémentaire.

**Alternatives écartées** :
- Composants JavaScript interactifs : dépendance et complexité inutiles.
- Page unique mélangeant vitrine et suivi : risque de fuite de données privées.

## 9. Tests et base dédiée

**Décision** : tests PHPUnit sur `sahel_innov_test` uniquement, avec `RefreshDatabase` et factories
`JalonFactory` / `CommentaireFactory`. Couvrir F05–F08 et RG07–RG11 : attribution et remplacement,
rôle mentor obligatoire, jalon sur projet validé uniquement, calcul d'avancement (0 %, arrondi,
100 %), commentaire du mentor attribué, accès au suivi, vitrine filtrée, fiche sans coordonnées,
garde-fou de rôle. Les tests de navigation vérifient les liens par rôle.

**Justification** : la constitution exige un test automatisé par règle de gestion et une base de
test distincte. Les factories rendent les scénarios lisibles sans dépendre des données de
démonstration.

**Alternatives écartées** :
- Tests sur la base principale : interdit.
- Tests manuels uniquement : insuffisant pour prouver RG07–RG11.

## 10. Aucune clarification restante

Toutes les inconnues du contexte technique sont résolues par la spécification, la constitution,
les artefacts du lot 1 et `docs/Sahel_Innov_base.sql`. Aucun `NEEDS CLARIFICATION` ne subsiste.
