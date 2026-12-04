<?php
require 'init.php';
require 'carte.php';
$titrePage= 'Mes recettes préférées';
include 'entete.php';
echo '<h2>Mes recettes préférées</h2>';
$recettes= array();
if (estConnecte() && isset ($_SESSION['utilisateur']['id'])){
    $requete= $pdo-> prepare( 'SELECT r.id, r.titre, r.ingredients, r.preparation
    FROM recettes r
    JOIN favoris f ON f.id_recette= r.id
    WHERE f.id_utilisateur=?
    ORDER BY r.titre'); //recette qui sont dans les favoris de cet utilisateur
    $requete-> execute(array($_SESSION['utilisateur']['id']));
    $recettes= $requete->fetchAll();
}elseif (!empty($_SESSION['favoris'])){
    $marques= implode(',', array_fill(0, count ($_SESSION['favoris']), '?'));
    $requete= $pdo-> prepare ("SELECT id, titre, ingredients, preparation FROM recettes WHERE id IN ($marques) ORDER BY titre");
    $requete->execute($_SESSION['favoris']);
    $recettes= $requete->fetchAll();
}
if(empty ($recettes)){
    echo '<p> Vous n\'avez pas de recette favorites </p>';
} else{
    echo '<div class="cartes">';
    foreach ($recettes as $recette){
        afficherCarte($pdo, $recette); //même carte de la navigation
    }
    echo '</div>';
}

include 'pied.php';