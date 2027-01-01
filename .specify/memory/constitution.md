<!--
# Sync Impact Report

- Version change: 0.0.0 (gabarit non ratifié) → 1.0.0
- Modified principles: remplacement des cinq principes génériques du gabarit par neuf principes
  spécifiques à Sahel Innov (Périmètre maîtrisé, Stack imposée, Simplicité et lisibilité,
  Conformité des données, Sécurité par défaut, Tests sur base dédiée, Interface en français,
  Déploiement maîtrisé, Méthode incrémentale et prudence)
- Added sections: Contraintes techniques et de données ; Workflow de développement et qualité
- Removed sections: aucune
- Deferred items: aucun
-->
# Constitution de Sahel Innov

## Principes fondamentaux

### I. Périmètre maîtrisé

La plateforme couvre uniquement le périmètre du cahier des charges de Sahel Innov, version 1.0 :
dépôt, validation et suivi des projets étudiants de l'ENSPM, vitrine publique et demande de contact.
Les fonctionnalités F01 à F10 sont livrées en priorité ; F11 (pièces jointes) et F12 (tableau de bord)
ne sont développées qu'une fois le reste stable. Aucune fonctionnalité hors cahier des charges ne
doit être ajoutée, y compris les éléments explicitement exclus (paiement, financement
participatif, messagerie instantanée, visioconférence, application mobile native, recommandation
automatique de mentors, connexion au système d'information de l'université). Toute extension de
périmètre exige un amendement préalable de la présente constitution.

Rationale : un développeur unique et une échéance courte imposent de protéger le scénario
d'acceptation global avant toute amélioration optionnelle.

### II. Stack imposée et minimaliste

L'application repose exclusivement sur Laravel (PHP), Blade, Tailwind CSS, PostgreSQL et PHPUnit.
Aucune autre dépendance directe (bibliothèque, package Composer, package npm, service tiers) ne
peut être ajoutée sans l'accord explicite préalable du responsable du projet. Les fonctionnalités
doivent être réalisées avec les capacités natives du framework avant d'envisager une dépendance.
Les fichiers joints sont stockés hors de la base de données, sur un volume persistant.

Rationale : une stack resserrée limite les risques techniques et reste explicable devant un jury.

### III. Simplicité et lisibilité

Le code suit les conventions de Laravel et du framework utilisé (nommage, structure MVC,
contrôleurs fins, requêtes de validation dédiées). Chaque portion significative du code doit rester
lisible et explicable par un étudiant seul devant un jury. La complexité inutile est proscrite ;
toute abstraction ou optimisation doit répondre à un besoin constaté du cahier des charges.

Rationale : la maintenabilité et la soutenance orale font partie des critères d'acceptation du
projet.

### IV. Conformité des données et des règles de gestion

Les migrations PostgreSQL reproduisent fidèlement le schéma défini dans `docs/Sahel_Innov_base.sql`
(tables `users`, `domaines`, `projets`, `jalons`, `commentaires`, `demandes_contact`, clés,
index, contraintes `CHECK` et comportements `ON DELETE`). Les règles de gestion RG01 à RG11 du
cahier des charges sont toutes respectées, dans la base et dans l'application :

- RG01 : une adresse e-mail correspond à un seul compte, sans tenir compte de la casse.
- RG02 : l'inscription publique crée uniquement un compte porteur ; l'administrateur attribue les
  autres rôles.
- RG03 : statuts autorisés `brouillon`, `soumis`, `valide`, `rejete`.
- RG04 : un porteur ne modifie son projet qu'aux statuts `brouillon` ou `rejete`.
- RG05 : tout rejet comporte un motif non vide.
- RG06 : un projet rejeté peut être corrigé puis soumis à nouveau.
- RG07 : seuls les projets validés apparaissent dans la vitrine.
- RG08 : un mentor ne peut être attribué qu'à un projet validé.
- RG09 : seuls le porteur, le mentor attribué et l'administrateur accèdent au suivi d'un projet.
- RG10 : l'avancement est le nombre de jalons terminés divisé par le nombre total de jalons,
  calculé et non stocké ; il vaut 0 % sans jalon.
- RG11 : la vitrine n'affiche ni l'adresse e-mail ni le téléphone des étudiants.

Rationale : la base de données garantit l'intégrité et les policies garantissent les droits.

### V. Sécurité par défaut

Toute autorisation est contrôlée côté serveur au moyen de policies Laravel ; les contrôles
d'interface ne suffisent jamais. Toute saisie passe par une form request ou une validation
équivalente côté serveur. Les formulaires sont protégés contre la falsification de requête
intersite (CSRF) et les affichages sont échappés. Les mots de passe sont hachés, les sessions
sécurisées et les tentatives de connexion sont limitées. Les demandes de contact sont limitées
pour freiner le spam. Les fichiers joints acceptent uniquement les formats PDF, JPG et PNG, pour
une taille maximale de 5 Mo par fichier.

Rationale : les données des étudiants et la crédibilité de la vitrine dépendent d'une sécurité
appliquée systématiquement.

### VI. Tests sur base PostgreSQL dédiée

Chaque règle de gestion RG01 à RG11 mise en œuvre dispose d'au moins un test automatisé PHPUnit
qui échoue si la règle est violée. Les tests s'exécutent sur une base de données PostgreSQL de test
distincte de la base principale ; la base principale ne doit jamais être effacée, réinitialisée ou
utilisée pour les tests. Les tests fonctionnels couvrent également les autorisations, la
validation, la limitation des tentatives et les limites d'upload.

Rationale : les tests prouvent le respect des règles et protègent la démonstration.

### VII. Interface en français et accessible

L'interface est intégralement rédigée en français. Elle est utilisable dès 360 px de largeur sur
mobile. Les listes sont paginées. Les formulaires comportent des libellés explicites et des
messages d'erreur clairs, avec des contrastes lisibles. Les pages principales s'affichent en moins
de 3 secondes dans l'environnement de démonstration et les images sont compressées pour les
connexions lentes.

Rationale : les utilisateurs cibles disposent de terminaux variés et parfois de connexions
limitées.

### VIII. Déploiement maîtrisé

L'application est déployée sur Railway à partir du dépôt GitHub : service web Laravel, base
PostgreSQL et volume persistant pour les fichiers joints. Aucun secret (mot de passe, clé
d'application, jeton, identifiant de base) n'est commité dans Git ; les secrets sont fournis par
les variables d'environnement. Les données fictives de démonstration sont chargées sur
l'environnement de démonstration.

Rationale : le déploiement fait partie de la livraison et un secret exposé compromettrait la
plateforme.

### IX. Méthode incrémentale et prudence

Le développement avance par petites étapes vérifiables, avec un commit Git par étape et un message
explicite. Toute action destructive (suppression de données, réinitialisation de base, suppression
de fichiers ou réécriture d'historique) nécessite l'accord préalable du responsable du projet.

Rationale : un historique lisible et des étapes courtes permettent de revenir en arrière et de
expliquer le travail au jury.

## Contraintes techniques et de données

- Modèle MVC de Laravel avec les modèles `User`, `Domaine`, `Projet`, `Jalon`, `Commentaire` et
  `DemandeContact`.
- Vues Blade et Tailwind CSS, sans framework frontend supplémentaire.
- PostgreSQL comme seule base de données, avec migrations transactionnelles conformes au schéma
  SQL de référence.
- Stockage des images et documents sur volume persistant, hors base de données.
- Tests unitaires et fonctionnels exécutés avec PHPUnit sur une base PostgreSQL de test dédiée.
- Hébergement Railway (service web, base PostgreSQL, volume) alimenté depuis GitHub.

## Workflow de développement et qualité

1. Avant de coder une fonctionnalité, vérifier qu'elle appartient au périmètre du cahier des
   charges et identifier les règles de gestion concernées.
2. Écrire ou adapter les migrations, modèles, policies, form requests, contrôleurs et vues en
   respectant les conventions Laravel.
3. Ajouter les tests PHPUnit couvrant chaque règle de gestion, autorisation et validation
   implémentées, puis exécuter la suite sur la base de test dédiée.
4. Vérifier l'interface en français et son affichage dès 360 px, ainsi que la pagination des
   listes.
5. Commiter l'étape terminée avec un message clair, sans secret ni fichier d'environnement local.
6. Toute revue ou mise en recette vérifie la conformité à la présente constitution ; tout écart
   doit être corrigé ou justifié avant livraison.

## Gouvernance

La présente constitution prime sur les habitudes de développement et les documents de travail
lorsqu'ils divergent. Elle est amendée par le responsable du projet, après analyse d'impact et
mise à jour du rapport de synchronisation. Toute modification doit préciser les principes
concernés, les raisons du changement et son impact sur le périmètre, la base de données, la
sécurité et les tests.

Le versionnement suit les règles sémantiques : une version majeure (MAJOR) pour une suppression
ou une redéfinition incompatible de principes ou de gouvernance ; une version mineure (MINOR)
pour un principe ou une section nouveaux, ou un élargissement substantiel ; une version
corrective (PATCH) pour une clarification ou une reformulation sans changement de sens.

La conformité à la constitution est vérifiée avant chaque commit d'étape et lors de la recette
finale. Toute complexité ou dépendance ajoutée hors des règles ci-dessus doit être justifiée par
écrit et approuvée par le responsable du projet.

**Version**: 1.0.0 | **Ratified**: 2027-01-01 | **Last Amended**: 2027-01-01
