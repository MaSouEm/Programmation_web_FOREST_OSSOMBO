<?php
    require 'init.php';
    
    if(!estConnecte()){
        header('Location: connexion.php');
        exit;
    }

    //id re la personne connectee (dans la session connection)
    $id = $_SESSION['utilisateur']['id'];

    //lire les données actuelles de la bdd
    $requete =$pdo->prepare('SELECT * FROM utilisateurs WHERE id = ?');
    $requete->execute(array($id));
    $u = $requete->fetch(); // $u['login'], $u['nom'],...
    $requete->closeCursor();

    // mettre info dans les variables
    $erreur = '';
    $login = $u['login'];
    $nom = $u['nom'];
    $prenom = $u['prenom'];
    $sexe = $u['sexe'];
    $email = $u['email'];
    $naissance = $u['naissance'];
    $adresse = $u['adresse'];
    $cp = $u['cp'];
    $ville = $u['ville'];
    $tel = $u['tel'];

    //date de naissance non renseigné = null
    if($naissance==null){
        $naissance = '';
    }

    //formulaire envoyé ?
    if(isset($_POST['login'])){
        //lire chaque champ et enlever espace début/fin
        $login = trim($_POST['login']);
        $mdp = $_POST['mdp'];//nouveau mdp peut-être vide
        $nom = trim($_POST['nom']);
        $prenom = trim($_POST['prenom']);
        $sexe = isset($_POST['sexe']) ? $_POST['sexe'] :'';//ration non coché = pas rempli
        $email = trim($_POST['email']);
        $naissance = $_POST['naissance'];
        $adresse = trim($_POST['adresse']);
        $cp = trim($_POST['cp']);
        $ville = trim($_POST['ville']);
        $tel = trim($_POST['tel']);

        //login obligatoire
        if($login ==''){
            $erreur='Login est obligatoire.';
        }else{
            //login disponible
            $requete = $pdo->prepare('SELECT id FROM utilisateurs WHERE login = ? AND id != ?');
            $requete-> execute(array($login, $id));
            $existe = $requete->fetch();
            $requete->closeCursor();

            if($existe){
                $erreur = 'Ce login est déjà utilisé, choisissez-en un autre.';
            }
        }

        //longueurs maximales des champs
        if($erreur ==''){
            if(strlen($login) > 30){
                $erreur = 'le login ne doit pas dépasser 30 caractères.';
            }elseif(strlen($cp) > 5){
                 $erreur = 'le code postal ne doit pas dépasser 5 caractères.';
            }elseif(strlen($tel) > 10){
                 $erreur = 'le numéro de téléphone ne doit pas dépasser 10 caractères.';
            }
        }

        //pas d'erreurs -> enregistrer
        if($erreur == ""){

            //mot de passe vide ->garder l'ancien
            if($mdp == ''){
                $mdp=$u['mdp'];
            }

            //date naissance vide -> null 
            if($naissance == ''){
                $naissance = null;
            }

            //miseà jour de la tbale
            $requete=$pdo->prepare('UPDATE utilisateurs
                                    SET login = ?, mdp = ?, nom = ?, prenom =?, sexe = ?, email = ?, naissance = ?, adresse = ?, cp = ?, ville = ?, tel = ?
                                    WHERE id = ?');
            $requete->execute(array($login, $mdp, $nom, $prenom, $sexe, $email, $naissance, $adresse, $cp, $ville, $tel, $id));

            //login a changé ? -> mise a jour session
            $_SESSION['utilisateur']['login']=$login;

            messageF('Profil mise à jour.');
            header('Location: index.php');
            exit;

        }
    }

    $titrePage ='mon Profil';
    include 'entete.php';
?>

<h2>Mon profil</h2>
<?php if($erreur != ''){ ?>
    <p class = 'message erreur'><?php echo h($erreur); ?></p>

<?php } ?>

<form method="post">
    <p>
        <label>Login * :</label>
        <input type="text" name="login" value="<?php echo h($login); ?>">
    </p>
    <p>
        <label>Nouveau mot de passe (vide pour ne pas changer ):</label>
        <input type="password" name= "mdp" >

    </p>
    <p>
        <label>Nom :</label>
        <input type="text" name="nom" value="<?php echo h($nom); ?>">
    </p>
    <p>
        <label>Prénom :</label>
        <input type="text" name="prenom" value="<?php echo h($prenom); ?>">
    </p>
    <p>
        <label>Sexe :</label>
        <span>
            <input type="radio" name="sexe" value="f" <?php if($sexe == 'f'){echo 'checked'; } ?>> Femme
            <input type="radio" name="sexe" value="h" <?php if($sexe == 'h'){echo 'checked'; } ?>> Homme
        </span>
    </p>
    <p>
        <label>Email :</label>
        <input type="text" name="email" value="<?php echo h($email); ?>">
    </p>
    <p>
        <label>Date de naissance :</label>
        <input type="date" name="naissance" value="<?php echo h($naissance); ?>">
    </p>
    <p>
        <label>Adresse :</label>
        <input type="text" name="adresse" value="<?php echo h($adresse); ?>">
    </p>
    <p>
        <label>Code postal :</label>
        <input type="text" name="cp" value="<?php echo h($cp); ?>">
    </p>
    <p>
        <label>Ville :</label>
        <input type="text" name="ville" value="<?php echo h($ville); ?>">
    </p>
    <p>
        <label>Téléphone :</label>
        <input type="text" name="tel" value="<?php echo h($tel); ?>">
    </p>
    <p>
        <button type="submit">Enregistrer les modifications</button>
    </p>
</form>
<?php include 'pied.php'; ?>