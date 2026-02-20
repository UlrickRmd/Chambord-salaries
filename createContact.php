<?php
require_once("fonctions.php");
  $nom = $_GET['name'];
  $prenom = $_GET['prenom'];
	$naissance = $_GET['naissance'];
  $embauche = $_GET['embauche'];
  $salaire = $_GET['salaire'];
  $service = $_GET['service'];
createContact($nom, $prenom, $naissance, $embauche, $salaire, $service);


?>
            
