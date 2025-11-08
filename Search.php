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
$code = $_POST['Rechercher'];
   

include("connection.php");
$dbhost = "localhost";
$dbuser = "root";
$dbpass = "";
$db = "project_finance";

$conn = new mysqli($dbhost, $dbuser, $dbpass,$db) or die("Connect failed: %s\n". $conn -> error);
    $req = "select Code,Matricule,Service,nom,prenom,NumCin,Date_Naissance,Sexe,Etat_Civile,Annee_Embauche,
    Region from liste_des_salaries where 1=1 " ;
    if (empty($code)) {
    }
        else{
            $req = $req . "and Code=" . $code ;
        
        }
    
    $result =$conn ->query($req);
    if($result->num_rows>0){
        echo "<table id='customers'>";
        while ($row = $result->fetch_assoc()){
            echo "<tr>";
            $id =$row["Code"];
            echo "<td width='10.5%'>".$row["Code"]."</td>";
            echo "<td width='10.5%'>".$row["Matricule"]."</td>";
            echo "<td width='10.5%'>".$row["Service"]."</td>";
            echo "<td width='10.5%'>".$row["nom"]."</td>";
            echo "<td width='10.5%'>".$row["prenom"]."</td>";
            echo "<td width='10.5%'>".$row["NumCin"]."</td>";
            echo "<td width='10.5%'>".$row["Date_Naissance"]."</td>";
            echo "<td width='10.5%'>".$row["Sexe"]."</td>";
            echo "<td width='10.5%'>".$row["Etat_Civile"]."</td>";
            echo "<td width='10.5%'>".$row["Annee_Embauche"]."</td>";
            echo "<td width='10.5%'>".$row["Region"]."</td>";
          
            echo "</tr>";
        }
        echo "</table>";
        
        

    }
 
   
   
  
    echo "<form action ='Search.php' method ='POST'>" ;
   
    
   
    echo "</form>";
    echo "<a name='ADD' href ='list.php'><button class='button'>Acceuil</button> </a> ";
            ?>