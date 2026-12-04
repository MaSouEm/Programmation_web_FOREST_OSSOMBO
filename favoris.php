<?php //ajoute ou enlève une recette des fav
require 'init.php';
$id=0; //num de la recette
if (isset($_GET['id'])){
    $id= (int) $_GET['id']; //transforme en nombre
}
$action= ''; //ajouter ou retirer
if (isset($_GET['action'])){
    $action=$_GET['action'];
}
//vérifie que la rectte existe dans la base
$requete=$pdo-> prepare('SELECT COUNT(*) FROM recettes WHERE id=?');
$requete-> execute(array($id));
$existe= $requete-> fetchColumn()>0; //vrai si la recette existe
if ($existe){
    if (estConnecte() && isset($_SESSION['utilisateur']['id'])){ //connecté on enregistre dans la base 
        $idUtilisateur= $_SESSION['utilisateur']['id'];
        if ($action === 'ajouter'){
            $requete= $pdo-> prepare ('INSERT IGNORE INTO favoris(id_utilisateur, id_recette) VALUES (?, ?)');
            $requete-> execute (array($idUtilisateur, $id));
        } elseif ($action === 'retirer'){
            $requete= $pdo-> prepare('DELETE FROM favoris WHERE id_utilisateur= ? AND id_recette=? ');
            $requete-> execute(array($idUtilisateur, $id));
        }
    } else{ //pas connecté
        if ($action === 'ajouter' && !in_array($id, $_SESSION['favoris'])){
                $_SESSION['favoris'][]= $id; //ajoute la recette à la liste
        } elseif ($action === 'retirer'){
            $_SESSION['favoris']= array_values(array_diff($_SESSION['favoris'], array($id)));
        }
    }
}
//retour à la page précédente
if (isset($_SERVER['HTTP_REFERER']) && strpos($_SERVER['HTTP_REFERER'], '/favoris.php') === false){
    header('Location:' . $_SERVER['HTTP_REFERER']);
} else{
    header('Location: navigation.php');
}
exit;