<!DOCTYPE html>
     <html>
       <head>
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
    <h2 class="card-body"> liste des salariés par Civilité :</h2>
          
          <table id="customers">
             <th width="30%">Etat_Civile</th>
             <th width="30%">Effectif</th>
             <th width="30%">%</th>
             
             
             <tr>

      <?php
        include("connection.php");
        $dbhost = "localhost";
        $dbuser = "root";
        $dbpass = "";
        $db = "project_finance";
        $conn = new mysqli($dbhost, $dbuser, $dbpass,$db) or die("Connect failed: %s\n". $conn -> error);
        $req = "SELECT  Etat_Civile,count(*) AS 'Effectif' ,(COUNT(*)/(SELECT count(*) 
         FROM `liste_des_salaries`))*100 AS '%' FROM `liste_des_salaries` GROUP BY Etat_Civile  ";
        $result = $conn->query($req);
         if (!$result){

          } 
           else{



          if($result->num_rows>0) {
            echo "<table id='customers'>";
            while($row = $result->fetch_assoc()) {
        
            echo "<td width='33.5%'>".$row["Etat_Civile"]."</td>";
            echo "<td width='33.5%'>".$row["Effectif"]."</td>";
            echo "<td width='33.5%'>".$row["%"]."</td>";
            echo "</tr>";
            
    
             }
    echo "</table>";
    echo "<a name='ADD' href ='index.html'><button class='button'>acceuil</button></a> ";
      }
     else {
    echo "0 results";
     }
     }
  
  
       $conn->close();
       ?>
     </tr>   
    
    </table>
      </body>
     </html>