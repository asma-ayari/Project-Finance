<?php
$dbhost = "localhost";
$dbuser = "root";
$dbpass = "";
$db = "project_finance";
$conn = new mysqli($dbhost, $dbuser, $dbpass,$db) or die("Connect failed: %s\n". $conn -> error);



if (isset($_POST['edit'])) {
	$Code = $_POST['Code'];
	$Matricule = $_POST['Matricule'];
    $Service = $_POST['Service'];
	$nom = $_POST['nom'];
    $prenom = $_POST['prenom'];
    $NumCin = $_POST['NumCin'];
    $Date_Naissance = $_POST['Date_Naissance'];
    $Sexe = $_POST['Sexe'];
    $Etat_Civile = $_POST['Etat_Civile'];
    $Annee_Embauche = $_POST['Annee_Embauche'];
    $Region = $_POST['Region'];
    
    
	mysqli_query($db, "UPDATE liste_des_salaries SET Code='$Code', Matricule='$Matricule',Service='$Service', nom='$nom', prenom='$prenom',
     NumCin='$NumCin', Date_Naissance='$Date_Naissance', Sexe='$Sexe', Etat_Civile='$Etat_Civile', Annee_Embauche='$Annee_Embauche',
     Region='$Region',  WHERE Code=$modifier ");
	$_SESSION['message'] = "ces champs ont modifiés!"; 
	header('location: AjoutAction.php');
}