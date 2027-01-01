# Spécification de fonctionnalité : Comptes et validation des projets (lot 1)

**Branche de fonctionnalité** : `001-comptes-projets-validation`

**Créée le** : 2027-01-01

**Statut** : Brouillon

**Entrée** : Description utilisateur : « Lis docs/. Rédige en français la spécification du premier lot de Sahel Innov, limité à F01, F02, F03 et F04, avec les règles RG01 à RG07. »

## Scénarios et tests utilisateurs *(obligatoire)*

### Histoire utilisateur 1 - S'inscrire, se connecter et se déconnecter (Priorité : P1)

Un visiteur crée un compte porteur avec son nom, son adresse e-mail et son mot de passe. Il peut
ensuite se connecter avec ses identifiants et se déconnecter. Toute inscription publique crée
exclusivement un compte dont le rôle est « porteur ». Une adresse e-mail déjà utilisée, même avec
une casse différente, est refusée.

**Pourquoi cette priorité** : aucun autre parcours du lot n'est possible sans compte et sans
session authentifiée.

**Test indépendant** : créer un compte depuis l'inscription publique, vérifier que le rôle
attribué est « porteur », se déconnecter, se reconnecter puis vérifier l'accès à l'espace
personnel ; tenter une seconde inscription avec la même adresse en changeant la casse et vérifier
le refus.

**Scénarios d'acceptation** :

1. **Étant donné** un visiteur sans compte, **quand** il soumet une inscription valide (nom, e-mail,
   mot de passe), **alors** un compte porteur est créé et il peut accéder à son espace personnel.
2. **Étant donné** une adresse e-mail déjà enregistrée, **quand** un visiteur tente de créer un
   compte avec la même adresse (casse différente comprise), **alors** l'inscription est refusée
   avec un message explicite et aucun second compte n'est créé.
3. **Étant donné** un compte existant, **quand** l'utilisateur saisit des identifiants valides,
   **alors** il est connecté et redirigé vers son espace.
4. **Étant donné** un utilisateur connecté, **quand** il se déconnecte, **alors** sa session est
   terminée et il ne peut plus accéder aux pages protégées jusqu'à une nouvelle connexion.
5. **Étant donné** un formulaire d'inscription ou de connexion contenant des champs manquants ou
   invalides, **quand** il est soumis, **alors** l'action est refusée et des messages d'erreur en
   français sont affichés.

---

### Histoire utilisateur 2 - Créer, modifier et soumettre un projet (Priorité : P1)

Un porteur connecté crée un projet au statut « brouillon » en renseignant un titre, un résumé, une
équipe et un domaine choisi parmi les domaines existants. Il peut modifier son brouillon puis le
soumettre pour validation. Il consulte la liste de ses projets avec leur statut et, en cas de
rejet, le motif associé.

**Pourquoi cette priorité** : le dépôt et la soumission des projets constituent le cœur du
périmètre du lot et la matière première de la validation administrative.

**Test indépendant** : connecté en porteur, créer un brouillon complet, le modifier, le soumettre,
puis vérifier qu'il apparaît au statut « soumis » et qu'il n'est plus modifiable par le porteur.

**Scénarios d'acceptation** :

1. **Étant donné** un porteur connecté, **quand** il crée un projet avec titre, résumé, équipe et
   domaine valides, **alors** le projet est enregistré au statut « brouillon » et lui est rattaché.
2. **Étant donné** un porteur connecté possédant un projet au statut « brouillon », **quand** il
   modifie ses informations puis enregistre, **alors** les modifications sont conservées.
3. **Étant donné** un porteur connecté possédant un projet au statut « brouillon » ou « rejeté »,
   **quand** il soumet le projet, **alors** le statut passe à « soumis » et le motif de rejet
   éventuel est effacé.
4. **Étant donné** un porteur connecté possédant un projet au statut « soumis » ou « validé »,
   **quand** il tente de modifier ce projet ou de le soumettre à nouveau, **alors** l'action est
   refusée.
5. **Étant donné** un porteur connecté, **quand** il consulte ses projets, **alors** il voit pour
   chacun le statut et, si le projet est rejeté, le motif de rejet.
6. **Étant donné** un porteur connecté, **quand** il tente d'accéder ou de modifier le projet d'un
   autre porteur, **alors** l'accès est refusé.
7. **Étant donné** un porteur connecté, **quand** il saisit un titre, un résumé, une équipe ou un
   domaine manquant ou invalide, **alors** l'enregistrement est refusé avec des messages explicites.

---

### Histoire utilisateur 3 - Valider ou rejeter un projet soumis (Priorité : P2)

Un administrateur connecté consulte la liste des projets soumis. Pour chaque projet, il peut
l'accepter, ce qui le fait passer au statut « validé », ou le rejeter en saisissant un motif
obligatoire, ce qui le fait passer au statut « rejeté ». Un projet rejeté peut ensuite être corrigé
et soumis à nouveau par son porteur, puis de nouveau examiné par l'administrateur.

**Pourquoi cette priorité** : sans validation administrative, aucun projet ne peut atteindre le
statut validé prévu pour la vitrine du lot suivant.

**Test indépendant** : avec un projet au statut « soumis », le rejeter avec un motif, vérifier le
statut et le motif côté porteur, corriger et resoumettre le projet, puis le valider et vérifier
le statut « validé ».

**Scénarios d'acceptation** :

1. **Étant donné** un administrateur connecté, **quand** il consulte la liste des projets à
   examiner, **alors** il voit les projets au statut « soumis » avec leurs informations
   principales et leur porteur.
2. **Étant donné** un projet au statut « soumis », **quand** l'administrateur le valide, **alors**
   son statut devient « validé ».
3. **Étant donné** un projet au statut « soumis », **quand** l'administrateur le rejette avec un
   motif non vide, **alors** son statut devient « rejeté » et le motif est enregistré.
4. **Étant donné** un projet au statut « soumis », **quand** l'administrateur tente de le rejeter
   sans motif ou avec un motif composé uniquement d'espaces, **alors** le rejet est refusé et le
   projet reste « soumis ».
5. **Étant donné** un projet au statut « rejeté » avec un motif, **quand** son porteur le corrige
   et le soumet à nouveau, **alors** il repasse au statut « soumis » et peut être validé ou rejeté
   à nouveau par l'administrateur.
6. **Étant donné** un utilisateur dont le rôle n'est pas « administrateur », **quand** il tente
   d'accéder à la validation ou de valider/rejeter un projet, **alors** l'accès est refusé.
7. **Étant donné** un projet déjà « validé » ou « rejeté », **quand** l'administrateur tente de le
   valider ou de le rejeter une nouvelle fois, **alors** l'action est refusée.

---

### Histoire utilisateur 4 - Gérer les comptes et les rôles (Priorité : P3)

Un administrateur connecté consulte la liste paginée des comptes et peut attribuer à un compte le
rôle « porteur », « mentor » ou « administrateur ». L'inscription publique ne permet jamais de
choisir ou de modifier son propre rôle.

**Pourquoi cette priorité** : la gestion des rôles est nécessaire pour disposer d'un mentor et
d'un administrateur dans les scénarios de démonstration et pour préparer les lots suivants.

**Test indépendant** : connecté en administrateur, lister les comptes, changer le rôle d'un
porteur en mentor puis en administrateur, et vérifier que le changement est pris en compte.

**Scénarios d'acceptation** :

1. **Étant donné** un administrateur connecté, **quand** il consulte la liste des comptes, **alors**
   il voit les comptes avec leur nom, leur adresse e-mail et leur rôle, sous forme de liste
   paginée.
2. **Étant donné** un administrateur connecté et un compte existant, **quand** il attribue à ce
   compte un rôle valide (« porteur », « mentor » ou « administrateur »), **alors** le rôle est
   enregistré et visible dans la liste.
3. **Étant donné** un utilisateur non administrateur, **quand** il tente d'accéder à la gestion
   des comptes ou de modifier un rôle, **alors** l'accès est refusé.
4. **Étant donné** un administrateur connecté, **quand** il tente d'attribuer un rôle ne faisant
   pas partie des trois rôles autorisés, **alors** l'action est refusée.

---

### Histoire utilisateur 5 - Disposer de données de démonstration (Priorité : P3)

La plateforme est livrée avec un jeu de données fictif permettant de démontrer le parcours
complet du lot : un administrateur, un porteur, un mentor, quelques domaines et quelques projets
représentant différents statuts.

**Pourquoi cette priorité** : la démonstration et la vérification des rôles et statuts doivent être
possibles immédiatement après l'installation sur un environnement de démonstration.

**Test indépendant** : charger les données de démonstration sur un environnement vierge, se
connecter avec chacun des trois comptes et vérifier la présence des domaines et des projets dans
les statuts attendus.

**Scénarios d'acceptation** :

1. **Étant donné** un environnement vierge, **quand** les données de démonstration sont chargées,
   **alors** il existe un compte administrateur, un compte porteur et un compte mentor avec des
   identifiants de démonstration connus.
2. **Étant donné** les données de démonstration chargées, **alors** plusieurs domaines sont
   disponibles et des projets fictifs existent dans des statuts variés (brouillon, soumis,
   validé, rejeté avec motif).
3. **Étant donné** les données de démonstration, **quand** elles sont rechargées, **alors** le
   chargement reste sans erreur et ne crée pas de doublons incohérents.

### Cas limites

- Inscription avec une adresse e-mail vide, mal formée ou déjà existante en changeant la casse.
- Connexion avec un mot de passe incorrect ou une adresse inconnue : message d'erreur générique
  sans révéler si le compte existe.
- Tentatives de connexion répétées : au-delà d'un seuil raisonnable, les tentatives sont
  temporairement limitées avec un message explicite.
- Modification ou soumission d'un projet par un autre porteur ou par un rôle non autorisé.
- Rejet d'un projet avec un motif vide ou composé uniquement d'espaces.
- Soumission d'un projet sans domaine sélectionné ou avec un domaine inexistant.
- Passage d'un projet rejeté à nouveau soumis, puis validé : le motif de rejet précédent ne doit
  plus apparaître comme motif actif.
- Administrateur tentant de modifier son propre rôle : l'action est refusée pour éviter de perdre
  le dernier administrateur.
- Suppression ou modification d'un domaine utilisé par un projet : l'opération est refusée.
- Accès à une page réservée sans être connecté : redirection vers la connexion.

## Exigences *(obligatoire)*

### Exigences fonctionnelles

- **FR-001** : Le système DOIT permettre à un visiteur de créer un compte avec un nom, une adresse
  e-mail et un mot de passe, et attribuer uniquement le rôle « porteur » à tout compte créé par
  inscription publique.
- **FR-002** : Le système DOIT garantir qu'une adresse e-mail n'est associée qu'à un seul compte,
  sans tenir compte de la casse (RG01).
- **FR-003** : Le système DOIT permettre à un utilisateur disposant d'un compte de se connecter
  avec son adresse e-mail et son mot de passe, et de se déconnecter.
- **FR-004** : Le système DOIT limiter les tentatives de connexion répétées et les demandes
  d'inscription abusives, avec un message explicite en français.
- **FR-005** : Le système DOIT permettre à un administrateur de consulter la liste paginée des
  comptes (nom, adresse e-mail, rôle) et de modifier le rôle d'un compte parmi « porteur »,
  « mentor » et « administrateur » (RG02).
- **FR-006** : Le système DOIT refuser toute demande de modification de rôle effectuée par un
  utilisateur non administrateur et refuser qu'un administrateur modifie son propre rôle.
- **FR-007** : Le système DOIT permettre à un porteur connecté de créer un projet au statut
  « brouillon » avec un titre, un résumé, une équipe et un domaine existant.
- **FR-008** : Le système DOIT permettre à un porteur de modifier son projet uniquement lorsqu'il
  est au statut « brouillon » ou « rejeté » (RG04).
- **FR-009** : Le système DOIT permettre à un porteur de soumettre son projet lorsqu'il est au
  statut « brouillon » ou « rejeté », ce qui le fait passer au statut « soumis » et efface le
  motif de rejet éventuel (RG03, RG06).
- **FR-010** : Le système DOIT faire suivre à chaque projet l'un des statuts « brouillon »,
  « soumis », « validé » ou « rejeté » (RG03).
- **FR-011** : Le système DOIT permettre à un porteur de consulter la liste de ses projets avec
  leur statut et, pour un projet rejeté, le motif de rejet.
- **FR-012** : Le système DOIT permettre à un administrateur de consulter les projets au statut
  « soumis », de les valider (statut « validé ») ou de les rejeter (statut « rejeté ») avec un
  motif obligatoire non vide (RG05).
- **FR-013** : Le système DOIT refuser le rejet d'un projet si le motif est absent ou ne contient
  que des espaces (RG05).
- **FR-014** : Le système DOIT permettre à un porteur de corriger un projet rejeté puis de le
  soumettre à nouveau, et permettre à l'administrateur de l'examiner de nouveau (RG06).
- **FR-015** : Le système DOIT réserver la création, la modification et la soumission d'un projet
  à son porteur, et la validation ou le rejet à un administrateur, avec un contrôle des
  autorisations côté serveur (RG04, RG06).
- **FR-016** : Le système DOIT n'afficher aucun projet au public dans ce lot ; le statut « validé »
  est enregistré et disponible pour la vitrine du lot 2 (RG07).
- **FR-017** : Le système DOIT fournir des données de démonstration fictives comprenant un
  administrateur, un porteur, un mentor, plusieurs domaines et des projets représentant les
  différents statuts.
- **FR-018** : Le système DOIT afficher l'interface en français, utilisable dès 360 px de largeur,
  avec des listes paginées et des messages de validation explicites.

### Entités clés *(inclure si la fonctionnalité implique des données)*

- **Compte utilisateur** : nom, adresse e-mail unique sans tenir compte de la casse, mot de passe
  protégé, téléphone facultatif, rôle parmi « porteur », « mentor » et « administrateur ».
- **Domaine** : nom unique permettant de classer les projets ; plusieurs projets peuvent
  référencer un même domaine.
- **Projet** : titre, résumé, équipe, statut parmi « brouillon », « soumis », « validé »,
  « rejeté », motif de rejet facultatif mais obligatoire en cas de rejet, porteur, domaine ;
  le mentor reste non attribué dans ce lot.
- **Données de démonstration** : comptes fictifs des trois rôles, domaines et projets fictifs
  couvrant les quatre statuts.

## Critères de réussite *(obligatoire)*

### Résultats mesurables

- **SC-001** : Un visiteur peut créer un compte porteur puis accéder à son espace en moins de
  2 minutes, sans aide extérieure.
- **SC-002** : 100 % des inscriptions avec une adresse e-mail déjà utilisée, quelle que soit la
  casse, sont refusées et aucun doublon de compte n'est créé.
- **SC-003** : Un porteur peut créer un brouillon puis le soumettre en moins de 3 minutes.
- **SC-004** : 100 % des rejets enregistrés possèdent un motif non vide ; aucun rejet sans motif
  n'est possible.
- **SC-005** : 100 % des tentatives de modification ou de soumission par un utilisateur non
  autorisé sont refusées côté serveur.
- **SC-006** : Un administrateur peut valider ou rejeter un projet soumis en moins de 1 minute par
  projet.
- **SC-007** : Le parcours complet de démonstration (inscription, dépôt, soumission, rejet motivé,
  correction, resoumission, validation) s'exécute sans erreur en moins de 5 minutes.
- **SC-008** : Toutes les pages principales s'affichent en moins de 3 secondes dans
  l'environnement de démonstration et restent utilisables dès 360 px de largeur.

## Hypothèses

- Les utilisateurs disposent d'un navigateur récent et d'une connexion Internet.
- L'authentification repose sur une adresse e-mail et un mot de passe ; aucune connexion externe
  ou fournisseur d'identité n'est inclus dans ce lot.
- Le téléphone est facultatif et n'est pas utilisé dans les parcours de ce lot.
- La gestion des domaines (création, modification) n'est pas demandée dans ce lot ; les domaines
  proviennent des données de démonstration ou d'une administration ultérieure. Un domaine
  référencé par un projet ne peut pas être supprimé.
- La vitrine publique, les mentors attribués, les jalons, les commentaires, les demandes de
  contact, les fichiers joints et le tableau de bord sont hors de ce lot.
- Le statut « validé » est enregistré dès ce lot mais n'a aucun effet public avant le lot 2.
- Les identifiants des comptes de démonstration sont fictifs et ne constituent pas des secrets de
  production.
- Aucune réinitialisation de mot de passe ni vérification d'adresse e-mail par lien n'est
  demandée dans ce lot.
