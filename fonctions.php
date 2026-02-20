<?php
require_once("connexion.php");
function getLesSalaries(){
try {
/*Sélectionne toutes les valeurs dans la table contact*/
global $conn ;
$sql = "SELECT * FROM salaries";
$stmt = $conn->prepare($sql);
$stmt->execute();
/*Retourne un tableau associatif pour chaque entrée de notre table
*avec le nom des colonnes sélectionnées en clefs*/
$resultat = $stmt->fetchAll(PDO::FETCH_ASSOC);
return $resultat ;
}
catch(PDOException $e){
echo "Erreur : " . $e->getMessage();
}
}

function nbrsalaries(){
try {
/*Sélectionne toutes les valeurs dans la table contact*/
global $conn ;
$sql = "SELECT COUNT(*) FROM `salaries`";
$stmt = $conn->prepare($sql);
$stmt->execute();
/*Retourne un tableau associatif pour chaque entrée de notre table
*avec le nom des colonnes sélectionnées en clefs*/
$resultat = $stmt->fetchAll(PDO::FETCH_ASSOC);
return $resultat ;
}
catch(PDOException $e){
echo "Erreur : " . $e->getMessage();
}
}

function salairemoyenne(){
try {
/*Sélectionne toutes les valeurs dans la table contact*/
global $conn ;
$sql = "SELECT AVG(salaire) FROM `salaries`";
$stmt = $conn->prepare($sql);
$stmt->execute();

$resultat = $stmt->fetchAll(PDO::FETCH_ASSOC);
return $resultat ;
}
catch(PDOException $e){
echo "Erreur : " . $e->getMessage();
}
}

function max_min(){
try {
/*Sélectionne toutes les valeurs dans la table contact*/
global $conn ;
$sql = "SELECT MIN(salaire) AS salaire_min, MAX(salaire) AS salaire_max FROM `salaries`";
$stmt = $conn->prepare($sql);
$stmt->execute();
/*Retourne un tableau associatif pour chaque entrée de notre table
*avec le nom des colonnes sélectionnées en clefs*/
$resultat = $stmt->fetchAll(PDO::FETCH_ASSOC);
return $resultat ;
}
catch(PDOException $e){
echo "Erreur : " . $e->getMessage();
}
}

function salaire_service(){
try {
/*Sélectionne toutes les valeurs dans la table contact*/
global $conn ;
$sql = "SELECT MIN(salaire) AS salaire_min, MAX(salaire) AS salaire_max FROM `salaries` GROUP BY service";
$stmt = $conn->prepare($sql);
$stmt->execute();
/*Retourne un tableau associatif pour chaque entrée de notre table
*avec le nom des colonnes sélectionnées en clefs*/
$resultat = $stmt->fetchAll(PDO::FETCH_ASSOC);
return $resultat ;
}
catch(PDOException $e){
echo "Erreur : " . $e->getMessage();
}
}

function deleteContact($id){
try {
global $conn ;
$sql = "DELETE FROM salaries WHERE id=$id";
$stmt = $conn->prepare($sql);
$stmt->execute();
header('Location: listeSalaries.php');
}
catch(PDOException $e){
echo "Erreur : " . $e->getMessage();
}
}

function createContact($nom, $prenom, $naissance, $embauche, $salaire, $service){
try {
global $conn ;
$sql = "INSERT INTO salaries (nom, prenom, date_naissance, date_embauche, salaire, service) 
VALUES ('$nom', '$prenom', '$naissance', '$embauche', '$salaire', '$service');";
$stmt = $conn->prepare($sql);
$stmt->execute();
header('Location: listeSalaries.php');
}
catch(PDOException $e){
echo "Erreur : " . $e->getMessage();
}
}

function modifContact($nom, $prenom, $naissance, $embauche, $salaire, $service){
try {
global $conn ;
$sql = "UPDATE salaries 
SET nom='$nom', prenom='$prenom', date_naissance='$naissance', date_embauche='$embauche', salaire='$salaire', service='$service'
WHERE id=$id;";
$stmt = $conn->prepare($sql);
$stmt->execute();
header('Location: listeSalaries.php');
}
catch(PDOException $e){
echo "Erreur : " . $e->getMessage();
}
}


?>