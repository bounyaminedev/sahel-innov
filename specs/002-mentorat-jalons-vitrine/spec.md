# Spécification de fonctionnalité : Mentorat, jalons et vitrine publique (lot 2)

**Branche de fonctionnalité** : `002-mentorat-jalons-vitrine`

**Créée le** : 2027-01-01

**Statut** : Brouillon

**Entrée** : Description utilisateur : « Rédige en français la spécification du lot 2 de Sahel Innov, limité à F05, F06, F07 et F08, avec les règles RG07 à RG11. »

## Scénarios et tests utilisateurs *(obligatoire)*

### Histoire utilisateur 1 - Consulter, rechercher et filtrer la vitrine publique (Priorité : P1)

Un visiteur, sans compte ni connexion, consulte la vitrine des projets validés. Il peut rechercher
un projet par mot-clé, filtrer par domaine et parcourir les résultats paginés. Il ouvre la fiche
d'un projet sans jamais voir l'adresse e-mail ni le téléphone des étudiants.

**Pourquoi cette priorité** : la vitrine publique est la finalité de valorisation du lot et peut
être testée indépendamment dès que des projets validés existent.

**Test indépendant** : créer des projets dans les quatre statuts, dont plusieurs projets validés
dans des domaines différents, puis, sans être connecté, ouvrir la vitrine, vérifier que seuls les
projets validés apparaissent, tester recherche, filtre, pagination et fiche projet, et vérifier
l'absence de toute adresse e-mail ou de tout téléphone.

**Scénarios d'acceptation** :

1. **Étant donné** des projets aux statuts « brouillon », « soumis », « validé » et « rejeté »,
   **quand** un visiteur ouvre la vitrine sans être connecté, **alors** seuls les projets validés
   sont affichés, avec leur titre, leur résumé et leur domaine.
2. **Étant donné** un visiteur sur la vitrine, **quand** il saisit un mot-clé, **alors** seuls les
   projets validés dont le titre, le résumé ou l'équipe correspond au mot-clé sont affichés, sans
   tenir compte de la casse.
3. **Étant donné** un visiteur sur la vitrine, **quand** il sélectionne un domaine, **alors** seuls
   les projets validés de ce domaine sont affichés ; la recherche par mot-clé et le filtre par
   domaine peuvent être combinés.
4. **Étant donné** plus de projets validés que la taille d'une page, **quand** le visiteur parcourt
   les pages, **alors** la liste est paginée sans doublon ni omission et les critères de recherche
   et de filtre sont conservés.
5. **Étant donné** un visiteur sur la vitrine, **quand** il ouvre la fiche d'un projet validé,
   **alors** il voit les informations publiques du projet (titre, résumé, équipe, domaine) et
   aucune adresse e-mail ni aucun numéro de téléphone.
6. **Étant donné** un projet non validé, **quand** un visiteur tente d'ouvrir directement l'adresse
   de sa fiche publique, **alors** l'accès est refusé et le projet n'est pas affiché.
7. **Étant donné** une recherche ou un filtre sans résultat, **quand** le visiteur consulte la
   vitrine, **alors** un message explicite indique qu'aucun projet ne correspond.

---

### Histoire utilisateur 2 - Attribuer ou remplacer un mentor (Priorité : P1)

Un administrateur connecté consulte les projets validés et attribue un mentor à un projet qui n'en
a pas, ou remplace le mentor déjà attribué par un autre compte ayant le rôle « mentor ». Le mentor
précédemment attribué perd alors l'accès au suivi du projet.

**Pourquoi cette priorité** : l'affectation d'un mentor est le point de départ de l'accompagnement
et conditionne l'accès du mentor au suivi.

**Test indépendant** : disposer d'un projet validé et de deux comptes mentors ; attribuer le premier
mentor, vérifier l'affectation, remplacer par le second puis vérifier que le premier n'accède plus
au suivi et que le second y accède.

**Scénarios d'acceptation** :

1. **Étant donné** un administrateur connecté et un projet validé sans mentor, **quand** il
   sélectionne un compte ayant le rôle « mentor », **alors** ce compte est attribué au projet et
   l'affectation est visible.
2. **Étant donné** un projet validé ayant déjà un mentor, **quand** l'administrateur sélectionne un
   autre compte ayant le rôle « mentor », **alors** le nouveau mentor remplace l'ancien et devient
   seul mentor attribué au projet.
3. **Étant donné** un compte qui n'a pas le rôle « mentor » ou un compte inexistant, **quand**
   l'administrateur tente de l'attribuer à un projet, **alors** l'attribution est refusée.
4. **Étant donné** un projet au statut « brouillon », « soumis » ou « rejeté », **quand**
   l'administrateur tente de lui attribuer un mentor, **alors** l'attribution est refusée.
5. **Étant donné** un utilisateur qui n'est pas administrateur, **quand** il tente d'attribuer ou de
   remplacer un mentor, **alors** l'accès est refusé.
6. **Étant donné** un projet dont le mentor vient d'être remplacé, **quand** l'ancien mentor tente
   d'accéder au suivi du projet, **alors** l'accès lui est refusé.

---

### Histoire utilisateur 3 - Définir et mettre à jour les jalons d'un projet (Priorité : P1)

Un porteur connecté gère les jalons de son projet validé : il ajoute des jalons avec un titre
obligatoire et une échéance facultative, modifie leurs informations et les marque comme terminés ou
non terminés. L'avancement du projet est calculé à partir des jalons terminés et des jalons totaux.

**Pourquoi cette priorité** : les jalons et leur avancement constituent le cœur du suivi d'un projet
et alimentent les commentaires du mentor.

**Test indépendant** : avec un projet validé sans jalon, vérifier l'avancement à 0 %, ajouter deux
jalons, en marquer un comme terminé et vérifier 50 %, puis terminer le second et vérifier 100 %.

**Scénarios d'acceptation** :

1. **Étant donné** un porteur connecté et son projet validé sans jalon, **quand** il consulte le
   suivi, **alors** l'avancement affiché est de 0 % et aucun jalon n'est listé.
2. **Étant donné** un porteur connecté et son projet validé, **quand** il ajoute un jalon avec un
   titre non vide et une échéance facultative, **alors** le jalon est enregistré comme non terminé.
3. **Étant donné** un jalon existant d'un projet validé du porteur, **quand** il modifie son titre
   ou son échéance, **alors** les modifications sont enregistrées.
4. **Étant donné** un jalon existant, **quand** le porteur le marque comme terminé, **alors**
   l'avancement augmente selon le rapport jalons terminés / jalons totaux ; s'il le repasse à non
   terminé, l'avancement diminue en conséquence.
5. **Étant donné** un porteur connecté, **quand** il tente d'ajouter, modifier ou cocher un jalon sur
   un projet qui n'est pas validé ou qui appartient à un autre porteur, **alors** l'action est
   refusée.
6. **Étant donné** un titre de jalon vide ou composé uniquement d'espaces, **quand** le porteur
   valide le formulaire, **alors** l'enregistrement est refusé avec un message explicite.
7. **Étant donné** un projet validé dont tous les jalons sont terminés, **quand** le suivi est
   affiché, **alors** l'avancement est de 100 %.

---

### Histoire utilisateur 4 - Suivre ses projets et commenter les jalons (Priorité : P2)

Un mentor connecté voit la liste des projets qui lui sont attribués. Il ouvre le suivi d'un de ses
projets, consulte les jalons et l'avancement, puis ajoute un commentaire sur un jalon. Le porteur et
l'administrateur consultent également le suivi et les commentaires.

**Pourquoi cette priorité** : le mentorat prend sens par les retours du mentor sur les jalons, une
fois les projets validés et les jalons définis.

**Test indépendant** : attribuer un projet validé à un mentor, créer un jalon, connecter le mentor,
vérifier qu'il voit le projet et son suivi, ajouter un commentaire, puis vérifier que le commentaire
est visible par le porteur et l'administrateur.

**Scénarios d'acceptation** :

1. **Étant donné** un mentor connecté, **quand** il consulte ses projets, **alors** il voit
   uniquement les projets auxquels il est attribué.
2. **Étant donné** un mentor connecté et un projet qui lui est attribué, **quand** il ouvre le suivi
   du projet, **alors** il voit les jalons, l'avancement et les commentaires associés.
3. **Étant donné** un mentor connecté, un projet attribué et un jalon de ce projet, **quand** il
   ajoute un commentaire non vide, **alors** le commentaire est enregistré avec son auteur et sa
   date et apparaît dans le suivi.
4. **Étant donné** un commentaire vide ou composé uniquement d'espaces, **quand** le mentor tente de
   l'enregistrer, **alors** l'enregistrement est refusé avec un message explicite.
5. **Étant donné** un mentor non attribué à un projet ou un utilisateur d'un autre rôle, **quand**
   il tente de consulter le suivi ou de commenter un jalon de ce projet, **alors** l'action est
   refusée.
6. **Étant donné** un mentor sans projet attribué, **quand** il consulte ses projets, **alors** un
   message explicite indique qu'aucun projet ne lui est attribué.

---

### Histoire utilisateur 5 - Protéger le suivi et les changements de rôle (Priorité : P2)

Seuls le porteur du projet, le mentor attribué et l'administrateur accèdent au suivi d'un projet.
Un administrateur ne peut pas changer le rôle d'un mentor tant que ce compte est attribué à au
moins un projet.

**Pourquoi cette priorité** : le suivi contient des informations réservées et un changement de rôle
ne doit pas laisser un projet avec un mentor incohérent.

**Test indépendant** : tester l'accès au suivi avec chacun des rôles, autorisé et non autorisé, puis
tenter de changer le rôle d'un mentor attribué, vérifier le refus, remplacer le mentor et vérifier
que le changement de rôle devient alors possible.

**Scénarios d'acceptation** :

1. **Étant donné** un projet validé, **quand** son porteur, son mentor attribué ou un administrateur
   ouvre le suivi, **alors** l'accès est autorisé.
2. **Étant donné** un utilisateur connecté qui n'est ni le porteur, ni le mentor attribué, ni
   administrateur, **quand** il tente d'ouvrir le suivi d'un projet, **alors** l'accès est refusé.
3. **Étant donné** un visiteur non connecté, **quand** il tente d'ouvrir le suivi d'un projet,
   **alors** il est redirigé vers la connexion.
4. **Étant donné** un mentor attribué à au moins un projet, **quand** un administrateur tente de
   modifier son rôle vers un autre rôle, **alors** le changement est refusé et le rôle reste
   « mentor ».
5. **Étant donné** un mentor qui n'est plus attribué à aucun projet, **quand** un administrateur
   modifie son rôle vers un rôle autorisé, **alors** le changement est enregistré.
6. **Étant donné** un utilisateur dont le rôle n'est pas « mentor » ou un administrateur, **quand**
   il tente de modifier un rôle, **alors** l'accès est refusé.

---

### Cas limites

- Attribution d'un mentor à un projet non validé ou à un compte qui n'a pas le rôle « mentor » :
  refusée.
- Remplacement d'un mentor : l'ancien mentor perd immédiatement l'accès au suivi, le nouveau y
  accède.
- Tentative de changement de rôle d'un mentor encore attribué à un projet : refusée ; elle redevient
  possible lorsqu'il n'a plus aucun projet attribué.
- Projet validé sans jalon : avancement à 0 % ; projet avec tous ses jalons terminés : 100 %.
- Ajout, modification ou cochage d'un jalon sur un projet non validé ou appartenant à un autre
  porteur : refusé.
- Titre de jalon vide ou composé uniquement d'espaces, échéance invalide si elle est renseignée :
  refusés.
- Commentaire vide ou composé uniquement d'espaces : refusé.
- Accès direct au suivi par un visiteur : redirection vers la connexion ; par un utilisateur non
  autorisé : accès refusé.
- Accès direct à la fiche publique d'un projet non validé : accès refusé.
- Recherche avec espaces, sans résultat, ou combinée à un filtre de domaine : résultats cohérents et
  message explicite si la liste est vide.
- Filtre sur un domaine inexistant : aucun résultat, sans erreur.
- Pagination avec recherche ou filtre actif : les critères sont conservés et aucun projet n'est
  dupliqué ou omis.
- Vitrine sans aucun projet validé : message explicite.
- Absence totale d'adresse e-mail et de numéro de téléphone sur la liste et la fiche publiques.
- Fermeture ou absence de jeton de session sur une action protégée : action refusée.

## Exigences *(obligatoire)*

### Exigences fonctionnelles

- **FR-001** : Le système DOIT permettre à un administrateur d'attribuer un mentor à un projet au
  statut « validé » (RG08).
- **FR-002** : Le système DOIT refuser l'attribution d'un mentor à un projet non validé ou à un
  compte qui n'a pas le rôle « mentor » (RG08).
- **FR-003** : Le système DOIT permettre à un administrateur de remplacer le mentor d'un projet
  validé par un autre compte ayant le rôle « mentor » ; un projet validé a au plus un mentor
  attribué.
- **FR-004** : Le système DOIT retirer l'accès au suivi à l'ancien mentor dès qu'il est remplacé.
- **FR-005** : Le système DOIT refuser toute modification de rôle d'un utilisateur qui est mentor
  attribué à au moins un projet, tant qu'il reste attribué à un projet.
- **FR-006** : Le système DOIT permettre à un porteur de consulter ses projets validés et d'ajouter
  un jalon à l'un de ses propres projets validés, avec un titre obligatoire non vide et une échéance
  facultative ; un nouveau jalon est non terminé par défaut.
- **FR-007** : Le système DOIT permettre à un porteur de modifier le titre et l'échéance d'un jalon
  de son propre projet validé.
- **FR-008** : Le système DOIT permettre à un porteur de marquer un jalon de son propre projet validé
  comme terminé ou non terminé.
- **FR-009** : Le système DOIT refuser l'ajout, la modification ou le cochage d'un jalon par un
  utilisateur qui n'est pas le porteur du projet ou lorsque le projet n'est pas validé.
- **FR-010** : Le système DOIT afficher l'avancement d'un projet comme le nombre de jalons terminés
  divisé par le nombre total de jalons, arrondi à l'entier le plus proche, et à 0 % lorsque le
  projet n'a aucun jalon ; l'avancement n'est jamais saisi manuellement (RG10).
- **FR-011** : Le système DOIT permettre à un mentor connecté de consulter la liste des projets qui
  lui sont attribués, et uniquement ceux-ci.
- **FR-012** : Le système DOIT permettre au mentor attribué d'ajouter un commentaire non vide sur un
  jalon d'un projet qui lui est attribué ; le commentaire affiche son auteur et sa date.
- **FR-013** : Le système DOIT refuser tout commentaire ajouté par un utilisateur autre que le
  mentor attribué au projet ou dont le contenu est vide ou composé uniquement d'espaces.
- **FR-014** : Le système DOIT réserver l'accès au suivi d'un projet (jalons, commentaires et
  avancement) à son porteur, à son mentor attribué et à un administrateur (RG09).
- **FR-015** : Le système DOIT refuser l'accès au suivi à tout autre utilisateur connecté et
  rediriger un visiteur non connecté vers la connexion (RG09).
- **FR-016** : Le système DOIT permettre à tout visiteur, sans compte ni connexion, de consulter la
  vitrine publique des projets, qui n'affiche que les projets au statut « validé » (RG07).
- **FR-017** : Le système DOIT permettre de rechercher un projet dans la vitrine par mot-clé sur le
  titre, le résumé ou l'équipe, sans tenir compte de la casse.
- **FR-018** : Le système DOIT permettre de filtrer la vitrine par domaine existant, combinable avec
  la recherche par mot-clé.
- **FR-019** : Le système DOIT paginer la vitrine et conserver la recherche et le filtre entre les
  pages.
- **FR-020** : Le système DOIT afficher une fiche publique pour chaque projet validé, contenant ses
  informations publiques (titre, résumé, équipe, domaine), et refuser l'accès direct à la fiche d'un
  projet non validé.
- **FR-021** : Le système DOIT ne jamais afficher l'adresse e-mail ni le téléphone des étudiants sur
  la vitrine ou la fiche publique (RG11).
- **FR-022** : Le système DOIT refuser toute action non autorisée côté serveur, même en cas d'accès
  direct à une adresse protégée, et afficher des messages d'erreur explicites en français.
- **FR-023** : Le système DOIT afficher l'interface en français, utilisable dès 360 px de largeur,
  accessible et cohérente avec le design system existant ; les listes sont paginées lorsqu'elles
  dépassent une page.

### Entités clés *(inclure si la fonctionnalité implique des données)*

- **Compte utilisateur** : compte existant avec nom, adresse e-mail, téléphone facultatif et rôle
  parmi « porteur », « mentor » et « administrateur » ; un compte mentor peut être attribué à
  plusieurs projets validés et ne peut pas changer de rôle tant qu'il en encadre au moins un.
- **Projet** : projet existant avec titre, résumé, équipe, domaine, porteur, statut et mentor
  facultatif ; le mentor n'est renseigné que pour un projet validé et au plus un mentor par projet.
- **Jalon** : élément de suivi rattaché à un projet validé, avec un titre obligatoire, une échéance
  facultative et un indicateur terminé/non terminé (non terminé par défaut).
- **Commentaire** : retour rédigé par le mentor attribué sur un jalon, avec un contenu non vide, un
  auteur et une date.
- **Domaine** : domaine existant utilisé pour classer les projets et proposer le filtre de la
  vitrine.

## Critères de réussite *(obligatoire)*

### Résultats mesurables

- **SC-001** : Un visiteur sans compte trouve un projet validé par recherche ou filtre en moins de
  30 secondes, et 100 % des résultats affichés sont au statut « validé ».
- **SC-002** : 100 % des tentatives d'accès direct à la fiche publique d'un projet non validé sont
  refusées.
- **SC-003** : Aucune adresse e-mail ni aucun numéro de téléphone d'étudiant n'apparaît sur la
  vitrine ou la fiche publique, dans 100 % des cas testés.
- **SC-004** : Un administrateur attribue ou remplace un mentor en moins d'une minute ; 100 % des
  attributions à un projet non validé ou à un compte non mentor sont refusées.
- **SC-005** : 100 % des tentatives de changement de rôle d'un mentor encore attribué à un projet
  sont refusées ; le changement redevient possible dès qu'il n'a plus de projet attribué.
- **SC-006** : L'avancement est exact pour les cas sans jalon (0 %), partiellement terminé et
  entièrement terminé (100 %) ; aucune valeur d'avancement n'est saisissable manuellement.
- **SC-007** : 100 % des accès au suivi par un utilisateur autre que le porteur, le mentor attribué
  ou un administrateur sont refusés ; les trois rôles autorisés y accèdent.
- **SC-008** : Un mentor voit uniquement ses projets attribués et ajoute un commentaire sur un jalon
  en moins d'une minute.
- **SC-009** : Le parcours complet du lot (projet validé, mentor attribué, jalons créés et terminés,
  commentaire du mentor, recherche et consultation dans la vitrine) s'exécute sans erreur en moins
  de 5 minutes.
- **SC-010** : Toutes les pages du lot s'affichent en moins de 3 secondes dans l'environnement de
  démonstration, restent utilisables dès 360 px de largeur et sont rédigées en français.

## Hypothèses

- Le lot 1 est livré : authentification, rôles, création et validation des projets, domaines et
  données de démonstration existent.
- Un projet validé ne peut avoir qu'un seul mentor à la fois ; le lot permet de l'attribuer ou de le
  remplacer, mais pas de le retirer sans remplacement ni d'en attribuer plusieurs.
- Les jalons et leurs commentaires sont gérés uniquement après validation du projet ; le lot 2 ne
  remet pas en cause le statut « validé » d'un projet.
- La suppression de jalons, la modification ou la suppression de commentaires et les notifications
  ne sont pas demandées dans ce lot.
- L'avancement est calculé à partir des jalons et affiché en pourcentage arrondi à l'entier le plus
  proche.
- La recherche de la vitrine porte sur le titre, le résumé et l'équipe, sans tenir compte de la
  casse ; le filtre de domaine porte sur les domaines existants.
- La fiche publique présente uniquement les informations publiques du projet ; le suivi détaillé
  (jalons, commentaires, avancement) reste réservé aux trois rôles autorisés.
- Les demandes de contact (F09, F10), les pièces jointes et images (F11) et le tableau de bord (F12)
  sont hors de ce lot, comme la messagerie instantanée, la visioconférence, l'application mobile
  native et la recommandation automatique de mentors.
- Le périmètre est suffisamment ciblé pour être découpé en 25 tâches maximum lors de la phase de
  planification.
- Aucune ressource externe ni dépendance supplémentaire n'est requise pour ce lot.
