# Projet de programmation Web
## Gestions recettes de boissons
Site de recette de boissons en PHP et SQL

### Installation
1. Copie le dossier sur un serveur PHP + MySQL/MariaDB
2. Ouvir config.php etadapter DB_HOST, DB_PORT, DB_NAME, DB_USER, DB_PASS.
3. Lancer install.php dans le navigateur; cela crée la base, les tables et charge les 108 recettes.
4. cliquer sur 'Aller sur le site '.

** en local php -S localhost:8000 dans le dossier du projet


### Description du projet
Le sites permet de parcourir 108 recettes de boissons à partr d'une hiérarchie d'aliment, de mettre des recettes en favoris et de chercher des recettes
### Fonctionnalité
- Navigation dans la liste des aliments
- Paniers de recettes favoris
- Compte utilisateur
- Recherche par aliments

### Organisation du code
- config.php; paramètre de connexion à la base
- init.php: démarre la session et se connecte à la base de donnée
- fonction.php: fonctions réutilisable (favoris, hiérarchie...)
- entete.php et pied.php
-
-
-
-
-


### Base de données 

Lien du projet: https://ohmydrink.infinityfree.io/