<?php 
    //inscriptions : créations de compte

    require 'init.php';

    if(estConnecte()){ //déjà connecté
        header('Location: profil.php');
        exit;
    }

    $erreur = '';
    $login = $mdp = $nom = $prenom =$sexe = $email = '';
    $naissance = $adresse = $cp = $ville = $tel = '';

    //le fromulaire a t-il été envoyé
    if(isset($_POST['login'])){

        //lire chaque champ et enlever espace début/fin
        $login = trim($_POST['login']);
        $mdp = $_POST['mdp'];
        $nom = trim($_POST['nom']);
        $prenom = trim($_POST['prenom']);
        $sexe = isset($_POST['sexe']) ? $_POST['sexe'] :'';//ration non coché = pas rempli
        $email = trim($_POST['email']);
        $naissance = $_POST['naissance'];
        $adresse = trim($_POST['adresse']);
        $cp = trim($_POST['cp']);
        $ville = trim($_POST['ville']);
        $tel = trim($_POST['tel']);

        // verifications : login et mdp obloigatoire
        if($login == '' || $mdp ==''){
            $erreur = 'Le login et le mot de passe sont obligatoire.';
        }else{
            //le login est dispo ? requete ver la base 
            $requete = $pdo->prepare('SELECT id FROM utilisateurs WHERE login = ?');
            $requete->execute(array($login));
            $existe = $requete->fetch();
            $requete->closeCursor();

            if($existe){
                $erreur = 'Ce login utilisateur est déjà utilisé, choisissez-en un autre.';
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

        // pas d'erreur -> enregistré
        if($erreur ==''){

              if($naissance == ''){
                $naissance = null; //null = pas de date renseigné 
            }

            $requete = $pdo->prepare('INSERT INTO utilisateurs 
                                    (login, mdp, nom, prenom,sexe, email, naissance, adresse, cp, ville, tel ) 
                                    VALUES(?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)');
            $requete->execute(array($login, $mdp, $nom, $prenom, $sexe, $email, $naissance, $adresse, $cp, $ville, $tel));

            //connexion automatqiue : login et mdp conservé dans la session
            $_SESSION['utilisateur'] = array('id'=> $pdo->lastInsertId(), 'login' =>$login);

            ajouteFavoris($pdo);//copie favoris
            messageF('Compte créé, vous êtes connecté(e).');
            header('Location: index.php');
            exit;
        }
    }

    $titrePage='Inscriptions';
    include 'entete.php';

    ?> 


    <h2>Créer un compte</h2>
    <?php if(($erreur != "")){ ?>
        <p class="message erreur"><?php echo h($erreur); ?></p>
    <?php } ?>

    <form action="inscription.php" method="post">
        <p>
            <label>Login * :</label>
            <input type="text" name="login" value="<?php echo h($login); ?>">
        </p>
        <p>
            <label>Mot de passe * :</label>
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
            <button type="submit">Créer un compte</button>
        </p>
    </form>

    <p>Déjà inscrit(e) ? <a href="connexion.php">Se connecter</a></p>

    <?php include 'pied.php'; ?>