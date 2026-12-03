<?php
function cheminPhoto($titre){ //fonction qui trouve la photo d'une recette à partir de son titre
    $nom= mb_strtolower($titre, 'UTF-8');
    //remplace les lettre accentuée par des simples
    $nom= strtr ($nom, array('à'=>'a', 'â'=>'a', 'ä'=>'a', 'á'=>'a', 'ã'=>'a','ç'=>'c',
'é'=>'e', 'è'=>'e', 'ê'=>'e', 'ë'=>'e', 'î'=>'i', 'ï'=>'i', 'í'=>'i','ñ'=>'n', 'ô'=>'o', 'ö'=>'o', 
'ó'=>'o', 'õ'=>'o', 'ù'=>'u', 'û'=>'u', 'ü'=>'u', 'ú'=>'u','œ'=>'oe', 'æ'=>'ae',));
    $nom= preg_replace('/[^a-z_]/', '', $nom); //supp les caractère qui ne sont pas des lettre ou _
    $nom=ucfirst($nom);
    $nom= str_replace('','_', $nom);
    $chemin= 'Photos/' .$nom . '.jpg';
    if (file_exists($chemin)){
        return $chemin;
    }
    return null;
}