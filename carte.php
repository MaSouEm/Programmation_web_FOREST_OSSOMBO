<?php
function cheminPhoto($titre){ //fonction qui trouve la photo d'une recette à partir de son titre
    $nom= strtolower($titre);
    //remplace les lettre accentuée par des simples
    $nom= strtr ($nom, array('à'=>'a', 'â'=>'a', 'ä'=>'a', 'á'=>'a', 'ã'=>'a','ç'=>'c',
'é'=>'e', 'è'=>'e', 'ê'=>'e', 'ë'=>'e', 'î'=>'i', 'ï'=>'i', 'í'=>'i','ñ'=>'n', 'ô'=>'o', 'ö'=>'o', 
'ó'=>'o', 'õ'=>'o', 'ù'=>'u', 'û'=>'u', 'ü'=>'u', 'ú'=>'u','œ'=>'oe', 'æ'=>'ae',));
    $nom= str_replace(' ','_', $nom);
    $nom= preg_replace('/[^a-z_]/', '', $nom); //supp les caractère qui ne sont pas des lettre ou _
    $nom=ucfirst($nom);
    $chemin= 'Photos/' .$nom . '.jpg';
    if (file_exists($chemin)){
        return $chemin;
    }
    return null;
}

function estFavori ($pdo, $idRecette){
    if (estConnecte() && isset ($_SESSION['utilisateur']['id'])){
        $requete= $pdo->prepare ('SELECT COUNT(*) FROM favoris WHERE id_utilisateur = ? AND id_recette= ?');
        $requete-> execute(array($_SESSION ['utilisateur']['id'], $idRecette));
        return $requete-> fetchColumn() >0;
    }
    return in_array($idRecette, $_SESSION['favoris']); //pas connecté
}

function afficherCarte($pdo, $recette){ //fonction qui affiche la recette complète sous forme de carte
    $id= (int) $recette['id'];
    echo '<div class="carte">';
    $photo= cheminPhoto ($recette['titre']);
    if ($photo === null && file_exists('Photos/default.png')){
        $photo= 'Photos/default.png';
    }
    if ($photo !== null){
        echo '<img src="' .h($photo) . '" alt="' .h ($recette['titre']) . '">';
    }
    echo '<h3>' . h($recette['titre']) . '</h3>';
    echo '<ul>';
    foreach (explode('|', $recette['ingredients']) as $ingredient){
        echo '<li>' . h($ingredient) . '</li>';
    }
    echo '</ul>';
    echo '<p>' . h($recette['preparation']) . '</p>';
    if (estFavori ($pdo, $id)){
        echo '<a href="favoris.php?action=retirer&amp;id=' . $id . '"> Supprimer de mes recettes préférées</a>';
    } else{
        echo '<a href="favoris.php?action=ajouter&amp;id=' . $id . '"> Ajouter à mes recettes préférées</a>';
    }
    echo '</div>';
}