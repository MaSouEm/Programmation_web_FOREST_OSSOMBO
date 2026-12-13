<?php 
//fonctions

//afficher le texte avec code html pas de <> &...
function h($texte){
    return htmlspecialchars($texte);
}

//prépare message a affciher sur la page suivante 'Inscription réussi,..."
function messageF($texte, $type = 'succes'){
    $_SESSION['message'] = array('texte' => $texte, 'type' =>$type);//succes vert
}

//utilisatuer connecté ?
function estConnecte(){
    return isset($_SESSION['utilisateur']);//infos de connexion dan session
}


//charge la table hierarchie en entirer 
function hierarchie($pdo){

    global $hierarchieEnMem;  //tableau 2 cases (garde sa valeur entre 2 appels)
    ///1er : le tableau n'existe pas encore -> remplit
    if(!isset($hierarchieEnMem)){
        

        $hierarchieEnMem = array('sous' => array(), 'super'=>array());

        //requête SELECT
        $resultat = $pdo->query('SELECT sous, super FROM hierarchie ORDER BY sous');
        while($lien = $resultat->fetch()){
            //une ligne 1 lien ex : sous = 'Orange', super = 'Agrume'
            $hierarchieEnMem['sous'][$lien['super']][] = $lien['sous'];//['sous'][parent] => ex: ['sous'][Agrume]liste enfats = array('Orange', 'Citron',...)
            $hierarchieEnMem['super'][$lien['sous']][] = $lien['super'];// ['super'][enfant] => ex: ['super'][Orange] = array('Agrum)

        }
        $resultat->closeCursor();
    }

    return $hierarchieEnMem;//tableau rempli

}

//liste enfats directs d'un aliments

function sousCategories($pdo,$aliment){
    $h = hierarchie($pdo);
    if(isset($h['sous'][$aliment])){//l'aliment a des enfats ? sousCategories($pdo, 'Aliment)=> array('Fruits','Légumes',...)
        return $h['sous'][$aliment];//liste enfants
    }
    return array(); //liste vide
}

//trouve l'aliment et liste tous ses sous-aliment à tous niveau 

function descendants($pdo,$aliment){
    $res = array($aliment=>true);
    $tas = array($aliment);//aliment a traité

    while(count($tas)>0){
        $courant = array_shift($tas);//1er aliment du tas
        foreach(sousCategories($pdo, $courant) as $enfant){
            if(!isset($res[$enfant])){
                $res[$enfant]=true; // noter
                $tas[]=$enfant;
            }
        }
    }
    return array_keys($res); //renvoie les noms
    
} 

function recettesAliments($pdo,$aliments){
    //si aucun aliment = 0 recette
    if(count($aliments)==0){
        return array();
    }
    //requete DISTINCT => chaque recette une fois
    $requete = $pdo->prepare('SELECT DISTINCT r.id, r.titre ,r.ingredients, r.preparation
                              FROM recettes r, recette_aliment ra
                              WHERE ra.id_recette =r.id
                              AND ra.aliment IN (' . marqueurs($aliments) . ')
                              ORDER BY r.titre');

    // "?" devient un aliment dans l'ordre
    $requete->execute($aliments);  //case 
    return toutesLesLignes($requete);
}

//fabriquer autant de marqueurs que des "?"
function marqueurs($tableau){
    return implode(',',array_fill(0,count($tableau),'?'));
}

//renvoyer toutes les lignes de la requetes
function toutesLesLignes($requete){
    $lignes = array();
    //tant qu'on a des lignes a récupérer 
    while($ligne = $requete->fetch(PDO::FETCH_ASSOC)){
        $lignes[]=$ligne;//on ajoute a table 
    }
    $requete->closeCursor();
    return $lignes; //on retorune toutes les lignes 
}
//fonction qui ajoute au compte les fav chosis avant la connexion et vide la liste de la session
function ajouteFavoris($pdo){
    $requete= $pdo-> prepare ('INSERT IGNORE INTO favoris (id_utilisateur, id_recette) VALUES(?,?)');
    foreach ($_SESSION['favoris'] as $idRecette){
        $requete-> execute(array($_SESSION['utilisateur']['id'], $idRecette));
    }
    $_SESSION['favoris']= array();
}
//fonction qui ajoute au compte les favoris choisis avant la connexion
function nbFavoris($pdo){
    if (estConnecte() && isset($_SESSION['utilisateur']['id'])){
        $requete= $pdo-> prepare ('SELECT COUNT(*) FROM favoris WHERE id_utilisateur=?');
        $requete-> execute(array($_SESSION['utilisateur']['id']));
        return $requete->fetchColumn();
    }
    return count ($_SESSION['favoris']);
}