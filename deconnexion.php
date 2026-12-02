<?php 
    //vider la session (conserve les favoris)
    session_start();
    $_SESSION = array();
    session_destroy();

    //session vide
    session_start();
    //message pour la page suivante
    $_SESSION['message'] =array('texte'=> 'Vous êtes déconnecté(e).', 'type'=>'succes');
    header('Location: index.php');//redirection
    exit;

