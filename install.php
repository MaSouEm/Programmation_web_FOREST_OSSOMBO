<?php
//fichier configuration 
require 'config.php';

//données $Recettes et $Hierarchie
require 'Donnees.inc.php';


try {

    //connexion au serveur pou creer la base de données et prendre en compte caractère spéciaux 
    $pdo = new PDO('mysql:host=' . DB_HOST .  ';port=' . DB_PORT . ';charset=utf8mb4' , DB_USER, DB_PASS);

    //essaie pour créer la base ou connexion avce les info du fichier config 
    try{
        $pdo -> exec('CREATE DATABASE IF NOT EXISTS ' . DB_NAME . ' CHARACTER SET utf8mb4');
    }catch (Exception $e){
        // exit($e->getMessage());  a base exist déjà  
    }
    //utiliser la bdd
    $pdo ->exec('USE ' . DB_NAME);

    //supprimer table existante
    $tables = array('favoris', 'recette_aliment', 'hierarchie', 'recettes', 'aliments', 'utilisateurs');
    foreach($tables as $table){
        $pdo->exec("DROP TABLE IF EXISTS $table ");
    }

    //Création des tables

    $pdo->exec(" CREATE TABLE aliments (
                    nom VARCHAR(100) PRIMARY KEY
    )");

    $pdo->exec(" CREATE TABLE hierarchie(
                        sous VARCHAR(100),
                        super VARCHAR(100),
                        PRIMARY KEY(sous,super)
    )");

    $pdo->exec(" CREATE TABLE recettes(
                        -- indice tableau Recettes
                        id INT PRIMARY KEY, 
                        titre VARCHAR(255),
                        ingredients TEXT,
                        preparation TEXT
    )");

    $pdo->exec(" CREATE TABLE recette_aliment(
                        id_recette INT,
                        aliment VARCHAR(100),
                        PRIMARY KEY (id_recette,aliment)
    )");

    $pdo->exec(" CREATE TABLE utilisateurs(
                        id INT AUTO_INCREMENT PRIMARY KEY,
                        login VARCHAR(30) UNIQUE,
                        mdp VARCHAR(255),
                        nom VARCHAR(100),
                        prenom VARCHAR(100),
                        sexe CHAR(1),
                        email VARCHAR(255),
                        naissance DATE,
                        adresse VARCHAR(255),
                        cp VARCHAR(5),
                        ville VARCHAR(100),
                        tel VARCHAR(10)

    )");

    $pdo->exec(" CREATE TABLE favoris(
                        id_utilisateur INT,
                        id_recette INT,
                        PRIMARY KEY(id_utilisateur, id_recette)
    )");

    //préâration données en PHP (suppression doublons liens)
    $aliments = array(); //nom=>true
    $liens = array(); // sous|super

    //Orange enfnat d'agrume = Agrume parents d'orange écrit 2fois donc 
    //évite des doublons avant de remplir la table hiérachie
    
    // on mets chaque aliment dans la tab aliments
    foreach ($Hierarchie as $nom => $infos) {
        
        $aliments[$nom]= true;
        
        //si l'aliment a des parents 
        if(isset($infos['super-categorie'])){
            //pour chaque parent de l'aliment  lien = aliment enfant ce parents 
            foreach ($infos['super-categorie'] as $super) {
                $aliments[$super] = true;
                $liens[$nom . "|" . $super] = array($nom, $super); //clé = "Orange|Agrume" valeur =  array('Orange','Agrume')
            }
        }
        //si l'aliment a des enfants
        if(isset($infos['sous-categorie'])){
            // pour chaque enfant  lien = enfant de cet aliment 
            foreach ($infos['sous-categorie'] as $sous) {
                $aliments[$sous] = true;
                $liens[$sous . "|" . $nom] = array($sous, $nom); // même clé = "Orange|Agrume"  ==> pas de doublons
            }
        }

    }
    
    //ajout aliments dans lesrecettes
    foreach($Recettes as $recette){
        foreach($recette['index'] as $aliment){
            $aliments[$aliment]=true; 
        }
    }

    // Insertions avec requêtes
    $query = "INSERT INTO aliments(nom) VALUES(?)";// requêtes préparées
    $requets = $pdo->prepare($query);
    //clé + valeur
    foreach($aliments as $nom => $valeur){
        $requets->execute(array($nom));
    }

    $query0 = "INSERT INTO hierarchie(sous, super) VALUES(?,?)";
    $requets = $pdo->prepare($query0);
    foreach($liens as $lien){
        $requets->execute($lien);
    }

    $query1 = "INSERT INTO recettes(id, titre, ingredients, preparation) VALUES(?,?,?,?)";
    $formRecette = $pdo->prepare($query1);

    $query2 = "INSERT INTO recette_aliment(id_recette, aliment) VALUES(?,?)";
    $formIndex = $pdo->prepare($query2);

    foreach($Recettes as $id => $recette){
        $formRecette->execute(array($id, $recette['titre'], $recette['ingredients'], $recette['preparation']));

        //aliment double
        $double = array();
        foreach($recette['index'] as $aliment){
            if(!isset($double[$aliment])){
                $double[$aliment]=true;
                $formIndex->execute(array($id,$aliment));
            }
        }
    }

    //requetes select = query + fetch

    $compte = array();
    foreach (array('recettes', 'aliments','hierarchie') as $table) {
        $res = $pdo->query("SELECT COUNT(*) AS nb FROM $table");
        $ligne=$res->fetch();
        $compte[$table]=$ligne['nb'];
        $res->closeCursor();
    }
    $message = 'Installation réussie : ' . $compte['recettes'] . ' recettes, ' . $compte['aliments'] . ' aliments, ' . $compte['hierarchie'] . ' liens de hiérarchie.' ;

    $ok = true;
}catch(Exception $e){
    $message = 'Erreur lors de l installation : ' . $e->getMessage();
    $ok =false;
}


?>
<!DOCTYPE html>
<html lang ="fr">
<head>
    <meta charset ="UTF-8"> 
    <title>Instalation</title>
</head>
<body>
    <h1>Installation base </h1>
    <p><?php echo htmlspecialchars($message); ?></p>
    <?php if($ok) {?> <p><a href = "index.php"> Aller sur le site</a></p><?php } ?>
</body>
</html>