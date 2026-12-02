<?php
require 'init.php';
$titrePage= 'Recettes de boissons';
include 'entete.php';

function lienChemin($chemin){ //fonction qui fabrique le lien vers un chemin
    $parties= array(); 
    foreach ($chemin as $aliment){
        $parties[]='chemin[]' . urlencode($aliment); //ajoute "chemin[]=Nom" et urlencode pour les espaces, accents, etc.
    }
    return 'navigation.php?' .implode('&', $parties); //colle les morceau et renvoie l'adresse complète
} 
function descendants ($pdo, $aliment){ //fonction qui renvoie l'aliment et sa hiérarchie
    $tous= array($aliment);
    $fileattente= array($aliment); //pour les aliments pas encore cherché
    while (!empty ($fileattente)){
        $courant= array_shift ($fileattente);
        foreach( sousCategories ($pdo, $courant) as $enfant){
            if (!in_array($enfant, $tous)){
                $tous[]= $enfant; //ajoute au résultat
                $fileattente[]= $enfant;
            }
        }
    }
    return $tous;
}