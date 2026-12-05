<?php 
    require 'init.php';
    require 'carte.php';

    //renvoie le vrai nom citron -> Citron
    function lireListe($pdo, $texte){
        $trouves = array();//aliment dans la bdd
        $inconnus =array();//aliment qui n'existe pas

        //retirer les virgules , espaces et ignore nom vide ou virgule en trop
        foreach(explode(',',$texte)as $nom){
            $nom=trim($nom);
            if($nom !=''){
                //requete
                $requete = $pdo->prepare('SELECT nom FROM aliments WHERE nom = ?');
                $requete->execute(array($nom));
                $ligne = $requete->fetch();
                $requete->closeCursor();

                //ligne trouvée = aliment existe
                if($ligne){
                    $trouves[]=$ligne['nom'];//citre ->Citron
                }else{
                    $inconnus[]= $nom;
                }
            }
        }
        //renvoie tableau avec 2 listes
        return array('trouves'=> $trouves, 'inconnus'=>$inconnus);

    }

    //vrai si la recette a $id avec au moins 1 aliments de la ligne
    function contientUn($contenu, $id, $aliments){
        //aliments de la liste 
        foreach($aliments as $aliment){
            //la case existe t elle ? = recette contient
            if(isset($contenu[$id][$aliment])){
                return true;//1 aliments sufit
            }
        }
        //pas présent dans la recette
        return false;
    }

    //lecture de ce que la personne recherche

    $souhaites = '';
    if(isset($_GET['souhaites'])){
        $souhaites = $_GET['souhaites'];
    }
    $nonSouhaites ='';
    if(isset($_GET['nonSouhaites'])){
        $nonSouhaites = $_GET['nonSouhaites'];
    }

    $inconnus = array(); 
    $scores = array(); // en %
    $parId = array();// id recette
    $total = 0; //critères

    //souhaites ou nonSouhaites verif si l'un 2 est remplis
    if(trim($souhaites) != '' || trim($nonSouhaites)!=''){

        //list aliment souhaités et non 
        $resSouhaites = lireListe($pdo,$souhaites);
        $resNsouhaites = lireListe($pdo,$nonSouhaites);
        $listeS = $resSouhaites['trouves'];//aliments souhaités valide
        $listeNS = $resNsouhaites['trouves'];//aliments non souhaités valide
        $inconnus= $resSouhaites['inconnus'];

        foreach($resNsouhaites['inconnus']as $nom){
            $inconnus[] = $nom;//ajout les non souhaités
        }

        //critères
        $total = count($listeS)+ count($listeNS);

        //aucun aliment valide ->rien afaire
        if($total>0){
            //liste de aliment, des recettes
            $contenu = array();
            //reqsute ligne = recette + aliment
            $requete = $pdo->query('SELECT id_recette, aliment FROM recette_aliment');
            while($ligne = $requete->fetch()){
                //la recette contient l'laiment
                $contenu[$ligne['id_recette']][$ligne['aliment']]=true;   
            }
            $requete->closeCursor();


            //demander descendants de chaque aliments demandé
            $listeDenscendtsS=array();
            foreach($listeS as $nom){
                $listeDenscendtsS[] = descendants($pdo,$nom);//aliment souhaité
            }
            $listeDenscendtsNS=array();
            foreach($listeNS as $nom){
                $listeDenscendtsNS[] = descendants($pdo,$nom);//aliment non souhaité
            }

            //calcul score pour chaques recettes
            $requete = $pdo->query('SELECT id, titre, ingredients, preparation FROM recettes');
            //renvoie toutes sous fromes d'un tableau
            $recettes= toutesLesLignes($requete);

            foreach ($recettes as $recette) {
                $id=$recette['id'];
                $parId[$id]=$recette;//affichage
                $points=0;//point pour la recette
                $trouves =0;//nb aliment souhaités trouvés

                //aliment souhaité + 1 si la recette en contient
                foreach ($listeDenscendtsS as $listeDS) {
                    if(contientUn($contenu,$id,$listeDS)){
                        $points++;
                        $trouves++;
                    }
                }

                //aliment souhaité non + 1 si la recette en contient
                foreach ($listeDenscendtsNS as $listeDNS) {
                    if(!contientUn($contenu,$id,$listeDNS)){
                        $points++;
                    }
                }

                // 0 aliment sougiaté s trouvé 
                if(count($listeDenscendtsS) > 0 && $trouves == 0){
                    $points=0;
                }

                $scores[$id]=round(100* $points/$total);
            }
            
            // $nb =0;//cpt recette affichées
            // for($pourcent = 100; $pourcent>0; $pourcent--){
            //     //touites les recettes
            //     foreach ($scores as $id => $score) {
            //         //affiche recette a ce score 
            //         if($score == $pourcent){
            //             $nb++;
            //             echo '<div>';
            //             echo '<p class="score">Correspondace : ' . $score . ' %</p>';
            //             afficherCarte($pdo, $parId[$id]);
            //             echo'</div>';
            //         }
            //     }
            // }
        }
    }
    $titrePage = 'Recherche';
    include 'entete.php';

?>

<h2>Recherche</h2>
<form method="get">
    <p>
        <label>Aliments souhaités : </label>
        <input type="text" name="souhaites" value="<?php echo h($souhaites); ?>" placeholder="ex: Menthe,..">
    </p>

    <p>
        <label>Aliments non souhaités : </label>
        <input type="text" name="nonSouhaites" value="<?php echo h($nonSouhaites); ?>" placeholder="ex: Carottes,..">
    </p>
    <p>
        <button type="submit">Recherche</button>
    </p>
</form>
<?php //Aliment inconnu ?> 
<?php if(count($inconnus)>0){ ?>
    <p class="message erreur">Aliment inconnu : <?php echo h(implode(',', $inconnus)); ?></p>
<?php } ?>

<?php if($total>0){ ?>
    <h3>Résultats :</h3>
    <div class="cartes">
        <?php 
            $nb =0;//cpt recette affichées
            for($pourcent = 100; $pourcent>0; $pourcent--){
                //touites les recettes
                foreach ($scores as $id => $score) {
                    //affiche recette a ce score 
                    if($score == $pourcent){
                        $nb++;
                        echo '<div>';
                        echo '<p class="score">Correspondance : ' . $score . ' %</p>';
                        afficherCarte($pdo, $parId[$id]);
                        echo'</div>';
                    }
                }
            }
    
        ?>
    </div>
    <?php if($nb == 0){ ?>
        <p>Aucune recette ne corresponds.</p>
    <?php } ?>

<?php }?>

<?php include 'pied.php';

?>
