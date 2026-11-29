//page d'acceuil
<?php 

require 'init.php';
$titrePage = 'Accueil - Recettes de boissons';
include 'entete.php';

//sou-categories de la racine Aliment
$categories = sousCategories($pdo, 'Aliment');
?>
<h2> Bienvenue<?php if(estConnecte()) {echo '' . h($_SESSION['utilisateur']['login']); } ?> !</h2>
<p> Trouvez des recette de boissons en parcourant les aliments ou en fiasant une recherche.
    <br> Ajoutez celles qui vous plaisent à vos recettes favoris ;

    <?php 
    if(estConnecte()){
        echo ' Recettes enregistrées dans votre compte.';
    } else{
        echo ' <a href="connexion.php"> Connextez-vous</a> pour enregistrer vos recttes.';

    } ?>
</p>
<h3>Parcourr par catégories</h3>
<ul class = "categories">
    <?php 
    foreach($categories as $categorie){
        $url = 'navigation.php?chemin[]=Aliment&chemin[]' . urlencode($categorie);
        echo '<li><a href=" ' . h($url) . ' ">' . h($categorie) . '</a></li>';
    }
    ?>
    
</ul>
<p> <a href="recherche.php">Rechercher des recettes avec des aliments que vous souhaitez (ou non) </a></p>
<?php include 'pied.php'; ?>