<style>
#customers {
  font-family: Arial, Helvetica, sans-serif;
  border-collapse: collapse;
  width: 100%;
}

#customers td, #customers th {
  border: 1px solid #ddd;
  padding: 16px;
}

#customers tr:nth-child(even){background-color: #3e8e41;}

#customers tr:hover {background-color: #ddd;}

#customers th {
  padding-top: 12px;
  padding-bottom: 12px;
  text-align: left;
  background-color: #04AA6D;
  color: white;
}

#customers td {
  padding-top: 12px;
  padding-bottom: 12px;
  text-align: left;
  background-color: #fff;
  color: black;
}


.pannel{
    text-align: center;
    text-transform: uppercase;
    text-size-adjust: 50px;
    size: 50px;
    font-family: 'Times New Roman', Times, serif;
    background-color: #fff;
}



.button {
  display: inline-block;
  padding: 15px 25px;
  font-size: 15px;
  cursor: pointer;
  text-align: center;
  text-decoration: none;
  outline: none;
  color: #000;
  background-color: #f2f2f2;
  border: none;
  border-radius: 15px;
  box-shadow: 0 9px #999;
}

.button:hover {background-color: #3e8e41}

.button:active {
  background-color: #3e8e41;
  box-shadow: 0 5px #666;
  transform: translateY(4px);
}


</style>

<?php
$dbhost = "localhost";
$dbuser = "root";
$dbpass = "";
$db = "project_finance";
$conn = new mysqli($dbhost, $dbuser, $dbpass,$db) or die("Connect failed: %s\n". $conn -> error);


if (isset($_GET['supprimer'])){
         
  $suppr = $_GET['supprimer'];
 
  $sql = "DELETE FROM liste_des_salaries WHERE Code = $suppr ";
  if (mysqli_query($conn, $sql)) {
    echo '<script language="javascript" type="text/javascript"> ';
    echo 'alert("ce salarié a été supprimer avec succes")';
    echo '</script>';
    //header("Location: Service.php");
    echo "<a name='ADD' href ='list.php'><button class='button'>Acceuil</button> </a>";
 } else {
     echo "Erreur lors de la suppression de l'enregistrement: " . mysqli_error($conn);
 }
   
  
 
 
 
 
 }
 
 elseif (isset($_GET['Search'])){
  echo "aaaaa";
   }
 
 else { 
  header('Location: /project_finance/add.php');
}








    /*echo "aaaaa";
    $Code =($_POST['code']);
    $Matricule =($_POST['mat']);
    $Service =($_POST['service']);
    $nom =($_POST['nom']);
    $prenom =($_POST['prenom']);
    $Num =($_POST['cin']);
    $Date =($_POST['date']);
    $Sexe = $_POST['Sexe'];
    $Etat =($_POST['etat']);
    $Annee =($_POST['annee']);
     $Region =($_POST['region']);
   $query = "INSERT INTO service (Code,Matricule,Service,nom,prenom,NumCin,Date_Naissance,Sexe,Etat_Civile,Annee_Embauche,Region) 
   VALUES('$Code','$Matricule','$Service','$nom','$prenom','$Num ','$Date','$Sexe','$Etat','$Annee','$Region')";
   echo $query;
  
   } */
 /*  if ($conn->query($query) === TRUE) {
    echo "New record created successfully";
  } else {
    echo "Error: " . $req . "<br>" . $conn->error;
  }*/
  
 

