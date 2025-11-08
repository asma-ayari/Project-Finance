

<?php 


$dbhost = "localhost";
 $dbuser = "root";
 $dbpass = "";
 $db = "project_finance";
 $conn = new mysqli($dbhost, $dbuser, $dbpass,$db) or die("Connect failed: %s\n". $conn -> error);


            
   if(isset($_POST['submit'])){
    
    $Code = ($_POST['code']);
    $Matricule = ($_POST['mat']);
    $Service = ($_POST['service']);
    $nom = ($_POST['nom']);
    $prenom = ($_POST['prenom']);
    $Num = ($_POST['cin']);
    $Date = ($_POST['date']);
    $Sexe = $_POST['sexe'];

    if($Sexe == 1){
        $Sexe ="homme";
    }
   if ($Sexe == 2){
    
       $Sexe = "Femme";
    }

    $Etat = ($_POST['Etat_Civile']);
    $Annee = ($_POST['annee']);
    $Region = ($_POST['region']);
    $query = "INSERT INTO liste_des_salaries (Code,Matricule,Service,nom,prenom,NumCin,Date_Naissance,Sexe,Etat_Civile,Annee_Embauche,Region) 
    VALUES('$Code','$Matricule','$Service','$nom','$prenom','$Num ','$Date','$Sexe','$Etat','$Annee','$Region')";
     
     
     if(mysqli_query($conn,$query)){
         header("location:list.php?added=Employé ajoute avec succes");
     }else{
         echo '<div class="alert alert-danger">Une erreur est survenue'.mysqli_error($conn).'</div>';
     }
     
}
               


            ?>