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

?>