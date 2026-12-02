<?php 
session_start();

require_once 'config.php';
require_once 'fonctions.php';

//connexion a la base
try{
    //$pdo = outil pour se connecter à la base 
    $pdo = new PDO('mysql:host=' . DB_HOST .  ';port= ' . DB_PORT .';dbname='. DB_NAME .';charset=utf8mb4', DB_USER, DB_PASS);
}catch(Exception $e){
    exit('Impossibm de se connecter à la base ( vérifier config.php et lancer install.php ) : ' . $e->getMessage());
}

// panier recettes -> vit en session, vide si l'utilisateur n'a rien ajouté (et n'est pas connecté)
if(!isset($_SESSION['favoris'])){
    $_SESSION['favoris'] = array();
}