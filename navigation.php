<?php
require 'init.php';
require 'carte.php';
$titrePage= 'Recettes de boissons';
include 'entete.php';

function lienChemin($chemin){ //fonction qui fabrique le lien vers un chemin
    $parties= array(); 
    foreach ($chemin as $aliment){
        $parties[]='chemin[]=' . urlencode($aliment); //ajoute "chemin[]=Nom" et urlencode pour les espaces, accents, etc.
    }
    return 'navigation.php?' .implode('&', $parties); //colle les morceau et renvoie l'adresse complète
} 
function sousAliments ($pdo, $aliment){ //fonction qui renvoie l'aliment et sa hiérarchie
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

//lire et vérifier le chemin URL
$demande= array(); //chemin demandé
if (isset($_GET['chemin']) && is_array($_GET['chemin'])){
    $demande= $_GET['chemin'];
}
$chemin= array('Aliment');
for ($i=1; $i< count($demande); $i++){
    $parent= $chemin[count($chemin)-1];
    if (is_string($demande[$i]) && in_array($demande[$i], sousCategories($pdo, $parent))){
        $chemin[]=$demande[$i]; //oui on l'ajoute à la liste
    } else{
        break;
    }
}
$courant= $chemin[count($chemin)- 1];

echo '<p class="ariane">'; //ouvre paragraphe du fil d'ariane
for ($i=0; $i< count($chemin); $i++){
    if($i>0){
        echo ' &gt; '; //affiche le 
    }
    $lien= lienChemin(array_slice($chemin, 0, $i +1)); //lien vers cet aliment: garde le chemin du début jusqu'à lui
    echo '<a href="' .h($lien) . '">' . h($chemin[$i]) . '</a>';
}
echo '</p>';
echo '<h2>' . h($courant) . '</h2>';

$sousCat= sousCategories($pdo, $courant);
if (!empty($sousCat)){
    echo '<h3>Sous-catégories</h3>';
    echo '<ul class="categories">';
    foreach ($sousCat as $enfant){
        $lien= lienChemin(array_merge($chemin, array($enfant)));
        echo '<li><a href="' . h($lien) . '">' .h($enfant) .'</a></li>';
    }
    echo '</ul>';
}

$aliments= sousAliments($pdo, $courant);
$marques= implode(',', array_fill(0, count($aliments), '?'));
$requete= $pdo-> prepare(
    "SELECT DISTINCT r.id, r.titre, r.ingredients, r.preparation
    FROM recettes r
    JOIN recette_aliment ra ON ra.id_recette= r.id
    WHERE ra.aliment IN ($marques) 
    ORDER BY r.titre"
);
$requete->execute($aliments);
$recettes= $requete-> fetchAll();
echo '<h3>Recettes avec "' . h($courant) . '"(' .count($recettes) . ')</h3>';
if (empty($recettes)){
    echo '<p>Aucune recette n\'utilise cet aliment </p>';
} else{
    echo '<div class="cartes">';
    foreach ($recettes as $recette){
        afficherCarte ($pdo, $recette);
    }
    echo '</div>';
}
include 'pied.php';