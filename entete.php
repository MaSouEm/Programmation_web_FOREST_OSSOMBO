<?php
//page courante
  $pageCourante = basename($_SERVER['SCRIPT_NAME']);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <title><?php echo h($titrePage); ?> </title>
    <link rel="stylesheet" href="CSS/style.css">
</head>
<body>
<header class="entete">
  <div class="entete-conteneur">
    <div class ="entete-gauche">
      <h1 class= "logo-site"><a href="index.php">Oh my drink</a></h1>
      <nav class= "menu">
        <a href= "navigation.php" <?php if($pageCourante== 'navigation.php'){echo 'class="actif"'; } ?>> Navigation</a>
        <a href= "recherche.php" <?php if($pageCourante== 'recherche.php'){echo 'class="actif"'; } ?>> Recherche</a>
        <a href= "mes_favoris.php" <?php if($pageCourante== 'mes_favoris.php'){echo 'class="actif"'; } ?>> Mes recettes préférées (<?php echo count($_SESSION['favoris']); ?>) </a>
      </nav>
    </div>
    <div class="zone-connexion">
      <?php // est un tableau contenant plusieurs cases on veut login ?>
      <?php if(estConnecte()){ ?> 
        <span class="utilisateur-connecte"><?php echo h($_SESSION['utilisateur']['login']); ?> </span>

        <a class="lien-discret" href= "profil.php"> Mon Profil</a>
        <a class="lien-discret" href= "deconnexion.php"> Déconnexion</a>

      <?php }else{ ?>

      <form action= "connexion.php" method="post">

        <input type="text" name="login" placeholder="Login" required>
        <input type="password" name="mdp" placeholder="Mot de passe" required>

         <button type="submit"> Connexion</button>
          
      </form>
      <a class="lien-discret" href= "inscription.php"> Inscription</a>
      <?php } ?>
    </div>
  </div>
</header>
<main>
<?php 
  //message inscription réussie ! 
  if(isset($_SESSION['message'])){
    echo'<p class="message ' . $_SESSION['message']['type'] . '">' . h($_SESSION['message']['texte']) . '</p>';
    unset($_SESSION['message']);
  }
?>