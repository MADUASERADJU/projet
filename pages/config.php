<?php

//Connexion à la base de données
   $nom_serveur = "localhost";
   $utilisateur = "root";
   $mot_de_passe = "";
   $nom_base_données = "audicongo_db";

   //$con = mysqli_connect("localhost", "root", "", "audicongo_db");
   $con = mysqli_connect($nom_serveur, $utilisateur, $mot_de_passe, $nom_base_données);

?>

<!-- OTHER -->
 <?php 
 //connexion à la base de données
 $con = mysqli_connect ("localhost", "root", "", "text_db");
 if(!$con){
    echo "Vous n'etes pas connecté !";
 }
?>