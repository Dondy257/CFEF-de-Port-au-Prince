<?php
 session_start();
 include_once('_db/connexionDB.php');
 include_once('_class/inscription.php');
 include_once('_class/connexion.php');
 //Declaration des classes sous formes de variables
 $_Inscription = new Inscription($DB);
 $_Connexion = new Connexion($DB);
 
?>