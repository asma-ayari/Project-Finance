<!DOCTYPE html>


    
<html>
    <head>
        <title>liste des salariés</title>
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
    </head>
    <body>
    <p class="pannel"> <b> liste des salariés ajoutés : </b></p> 
            <div class="card-body">
             <table  id="customers">
                    <tr>
                        <th width="1.5%">Code</th>
                        <th width="1%">Matricule </th>
                        <th width="3%">Service </th>
                        <th width="1.5%">nom </th>
                        <th width="1.5%">prenom </th>
                        <th width="1%">NumCin </th>
                        <th width="1%">Date_Naissance </th>
                        <th width="1.5%">Sexe </th>
                        <th width="1.5%">Etat_Civile </th>
                        <th width="0.3%">Annee_Embauche </th>
                        <th width="1.5%">Region </th>
                        <th width=1.5% >Option1 </th>
                        <th width=1.5% >Option2 </th>
                        

                    </tr>

                    <tr>
                        
                        <?php
                       include("connection.php");
                    $dbhost = "localhost";
                    $dbuser = "root";
                    $dbpass = "";
                    $db = "project_finance";
                    
                    $conn = new mysqli($dbhost, $dbuser, $dbpass,$db) or die("Connect failed: %s\n". $conn -> error);
                        $req = "select Code,Matricule,Service,nom,prenom,NumCin,Date_Naissance,Sexe,Etat_Civile,Annee_Embauche,Region from liste_des_salaries where 1=1 ";
                        $result =$conn ->query($req);
                        if($result->num_rows>0){
                            echo "<table id='customers' >";
                            while ($row = $result->fetch_assoc()){
                                echo "<tr>";
                                $id =$row["Code"];
                                echo "<td width='0.8%'>".$row["Code"]."</td>";
                                echo "<td width='0.8%'>".$row["Matricule"]."</td>";
                                echo "<td width='1.2%'>".$row["Service"]."</td>";
                                echo "<td width='0.5%'>".$row["nom"]."</td>";
                                echo "<td width='0.5%'>".$row["prenom"]."</td>";
                                echo "<td width='0.8%'>".$row["NumCin"]."</td>";
                                echo "<td width='0.8%'>".$row["Date_Naissance"]."</td>";
                                echo "<td width='0.3%'>".$row["Sexe"]."</td>";
                                echo "<td width='0.5%'>".$row["Etat_Civile"]."</td>";
                                echo "<td width='0.8%'>".$row["Annee_Embauche"]."</td>";
                                echo "<td width='1%'>".$row["Region"]."</td>";
                                echo "<td width='0.01%'><a name='delete' href ='ajoutAction.php?supprimer=$id'>supprimer</a></td>";
                                echo "<td width='0.01%'><a name='edit' href ='modifier.php?modifier=$id'>Modifier</a></td>";
                                echo "</tr>";
                            }
                            echo "</table><br>";
                            
                            

                        }
                     
                        
                       
                      
                        echo "<form action ='Search.php' method ='POST'>" ;
                        echo "<input type ='Text' class='pannel' name ='Rechercher' </> " ;
                        echo "<input type ='submit' name ='Chercher' id ='Chercher' value ='Rechercher' class='button'</> ";
                       
                        echo "</form>";
                        echo "<center><td><a name='ADD' href ='ajoutAction.php'><button class='button'>Ajouter</button></a></td></center";
                        echo "<center><a name='ADD' href ='index.html'><button class='button'>acceuil</button></a></center> ";
                        ?>
                    
                </table>
            </div>
        </div>
     </div>
    





    </body>
    </html>
                  