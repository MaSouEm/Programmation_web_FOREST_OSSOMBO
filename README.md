# Projet de programmation Web
## Gestions recettes de boissons

### Site de recette de boissons en PHP et SQL
Lien du site : https://ohmydrink.infinityfree.io/

### Installation
1. Copie le dossier sur un serveur PHP + MySQL/MariaDB
2. Ouvir config.php etadapter DB_HOST, DB_PORT, DB_NAME, DB_USER, DB_PASS.
3. Lancer install.php dans le navigateur; cela crée la base, les tables et charge les 108 recettes.
4. cliquer sur 'Aller sur le site '.

** en local php -S localhost:8000 dans le dossier du projet


### Description du projet
Le sites permet de parcourir 108 recettes de boissons à partr d'une hiérarchie d'aliment, de mettre des recettes en favoris et de chercher des recettes

### Fonctionnalités
- Navigation dans la liste des aliments avec fil d'ariane et photos des boissons ainsi que leurs recettes. Et, il y a possibilité d'éffectuer une recherche des recttes par aliment souhaités ou non.
- Paniers de recettes favoris.
- Compte utilisateur : inscriptions connexions, modification du profil
- Recherche par aliments souhaités/ non souhiatés, avec score de correspondance en %

### Organisation du code
- config.php; paramètre de connexion à la base
- init.php: démarre la session et se connecte à la base de donnée
- fonction.php: fonctions réutilisable (favoris, hiérarchie...)
- entete.php et pied.php pages comunes a toutes les autres pages
- carte.php : recette sous forme de carte (photo, ingrédient, favoris)
- index : page d'accueil
- navigation.php : navigation dans la hiérachie des aliments
- recherche.php : recherche par score en %
- connexion.php, inscription.php, deconnexion.php, profil.ph : gestion des comptes
- mes_favoris.php : liste des recettes préférées
- favoris.php : ajoute ou retire une recette favoris
- Donnes.inc.php : données fournis
- CSS/style.css : mise en page
- Photos/ : phtos de boissons et defaut.png


### Base de données 
6 tables:
- aliments : nom
- hierachie : sous, super
- recttes : id titre, ingredients, preparation
- recette_aliments id_recette, aliment
- utilisateurs : id, login, mdp, nom, prenom, sexe, email, naissance, cp, ville, tel
- favoris id_utilisateurs, id_recette


## Environnement
PHP, MySQL/MariaDB, serveur intégré en local, hébergement InfintyFree
