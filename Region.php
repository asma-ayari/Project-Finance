<!DOCTYPE html>
<html>
    <head>
        <title>les Régions </title>
       
    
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
     
    
            <p class="pannel"> <b> Régions </b></p> 
            <div class="card-body">
            <table  id="customers">
                
       
                
                
                        <th>Code</th>
                        <th >Intitulé</th>
                        <th >Option</th>
                        

                    
      
                    <tr>
                        
                        <?php
                       include("connection.php");
                    $dbhost = "localhost";
                    $dbuser = "root";
                    $dbpass = "";
                    $db = "project_finance";
                    
                    $conn = new mysqli($dbhost, $dbuser, $dbpass,$db) or die("Connect failed: %s\n". $conn -> error);
                        $req = "SELECT * FROM regions where 1=1";
                        $result =$conn ->query($req);
                        if (!$result){

                        }else
                        {
                            if($result->num_rows>0){
                                echo "<table id='customers'>";
                                while ($row = $result->fetch_assoc()){
                                    echo "<tr>";
                                    $id =$row["id"];
                                    echo "<td width='30%'>".$row["id"]."</td>";
                                    echo "<td width='35.2%'>".$row["intitule"]."</td>";
                                    echo "<td> <a name='delete' href ='AjoutActionRegion.php?supprimer=$id'> <button class='button'>supprimer</button></a></td>";
                                   
                                    echo "</tr>";
                                }
                        }
                            echo "</table>";
                           
                           
                            
                           

                        }
                       
                        ?>
                    </tr>
                </table>
           
        <br> <br> 
              <center>
                        <td><a name='ADD' href ='addRegion.php'><button class='button'> Ajouter </button></a></td> &nbsp;&nbsp;&nbsp;&nbsp;
                        <a name='ADD' href ='index.html'><button class='button'> acceuil </button></a> </center>
            </div>
        </div>
     </div>





    </body>
    </html>
