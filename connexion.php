<?php 

//connexion se connecter avec login et mot de passe 

require 'init.php';



//connecté ? 
if(estConnecte()){
    header('Location: index.php'); // redirection ->acceuil
    exit;
}

$erreur = '';
$login = '';

//formulaire a t-il été envoyé

if(isset($_POST['login'])){
    // lire les champs
    $login=trim($_POST['login']);
    $mdp=$_POST['mdp'];

    //chercher l'utilsiateur
    $requete= $pdo->prepare('SELECT id, login, mdp FROM utilisateurs WHERE login = ?'); // '?' remplacé par $login
    $requete->execute(array($login));

    //fetch() -> ligne trouvé ou false si pas dans la bdd
    $utilisateur = $requete->fetch();
    $requete->closeCursor();

    //vérifier si le mdp et login existe et sons correctes
    if($utilisateur && $utilisateur['mdp'] == $mdp){
        //connexion
        $_SESSION['utilisateur']=array('id'=> $utilisateur['id'], 'login' => $utilisateur['login']);

        ajouteFavoris($pdo);//copie favoris
        //message page suivante
        messageF('Bienvenue ' . $utilisateur['login'] . '!');
        header('Location: index.php');
        exit;
    }else{
        $erreur='Login ou mot de passe incorrect.';
    }

}

$titrePage = 'Connexion';
include 'entete.php';


?>
<?php //afficher en haut du formulaire si ereur ?>
<h2>Se connecter</h2>
<?php if ($erreur !=""){ ?>
    <p class="message erreur"><?php echo h($erreur); ?></p>
<?php } ?>
<?php //garder le login si mot de pass faux ?>
<form action="connexion.php" method="post">
    <p>
        <label>Login :</label>
        <input type="text" name="login" value="<?php echo h($login); ?>">
    </p>
    <p>
        <label>Mot de passe :</label>
        <input type="password" name="mdp">
    </p>
    <p><button type="submit">Se connecter</button></p>
</form>
<p>Pas encore de compte ? <a href="inscription.php">S'inscrire</a></p>
<?php include 'pied.php'; ?>