
<!DOCTYPE html>
<html>
    <head>
        <title>liste des salariés</title>
        <head>
        <meta charset="utf-8">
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

            <form  method="post" id="form" action="Ajout.php">
              
             

                <fieldset>
                  <h2  class="pannel">Ajouter un salarié :</h2></h2><br>
                  <center>
                      <div class="card-body">

                            <label for="inputCode" class="pannel"  >Code Salarie :</label>
                                <input type="text" class="pannel" id="code" name="code" require>
                          
                        </div><br>
                        

                        <div class="card-body">
                            <label for="mat" class="pannel" >Matricule :</label>
                            
                                <input type="text"  class="pannel"  id="mat" name="mat" require>
                            
                        </div><br>


                        <div class="card-body">
                            <label for="inputNom" class="pannel" >Nom :</label>
                                <input type="text" class="pannel"  id="nom" name="nom" require >
                           
                        </div><br>
                        <div class="card-body">
                            <label for="inputPrenom" class="pannel" >Prénom :</label>
                                <input type="text" class="pannel"  id="prenom" name="prenom" require>
                            
                        </div><br>
                        <div class="card-body">
                            <label for="inputNum_CIN" class="pannel" >Num CIN :</label>
                                <input type="text" class="pannel"  id="cin" name="cin" require>
                            
                        </div><br>
                        <div class="card-body">
                            <label for="inputDate" class="pannel" >Date de Naissance :</label>
                                <input type="date" class="pannel"  id="date" name="date" require>
                            
                        </div><br>
                        <div class="card-body">
                            <p >Sexe :
                            <input type="radio"  name="sexe" value="1" id="homme" class="pannel" />
                            <label for="homme" value="1"class="pannel" >homme</label>
                            <input type="radio"  name="sexe" value="Femme" id="femme"class="pannel" />
                            <label for="Femme" value="2"class="pannel" >Femme</label>
                            
                             </p>
                        </div><br>
                        <div class="card-body">
                            <label for="inputEat" class="pannel" >Etat Civile :</label>
                            <select name="Etat Civile" id="Etat Civile" require>
                                <option value=""></option>
                                <option value="Marie"class="pannel" >Marie</option>
                                <option value="Celibataire"class="pannel" >Celibataire</option>
                                <option value="Divorce"class="pannel" >Divorce</option>
                                <option value="Veuf"class="pannel" >Veuf</option>
        
                            </select>
                        </div>
                          <br>
                        
                          <div class="card-body">
                            <label for="inputAnnee" class="pannel" >Annee Embauche :</label>
                                <input type="text" class="pannel"  id="annee" name="annee" require>
                           
                        </div><br>

                        <div class="card-body">
                            <label for="inputRegion" class="pannel" >Région :</label>
                           
                            <select name="Region" require>
                        <option class="pannel" >Select Region</option> 
                        <?php 
                        $dbhost = "localhost";
                        $dbuser = "root";
                        $dbpass = "";
                        $db = "project_finance";
                        $conn = new mysqli($dbhost, $dbuser, $dbpass,$db) or die("Connect failed: %s\n". $conn -> error);
                        $sSql ="select intitule from regions";
                        $result =$conn ->query($sSql);
                      if ($result ->num_rows > 0){
                        while ($optionData = $result ->fetch_assoc()){
                            $option =$optionData["intitule"]; 
                            ?>
                       <option value ="<?php echo $option ; ?>"><?php echo $option ;?>  </option>
                       
                    <?php }
                            } ?>
                             </select>
                    
                    
                    </select>
                 </div><br>
                        
                 <div class="card-body">
                        <label for="inputRegion" class="pannel" >Service :</label>
                        <select name="Service">
                        <option class="pannel" >Select Service</option>
                        <?php 
                        $dbhost = "localhost";
                        $dbuser = "root";
                        $dbpass = "";
                        $db = "project_finance";
                        $conn = new mysqli($dbhost, $dbuser, $dbpass,$db) or die("Connect failed: %s\n". $conn -> error);
                        $sSql ="select intitule from service";
                        $result =$conn ->query($sSql);
                      if ($result ->num_rows > 0){
                        while ($optionData = $result ->fetch_assoc()){
                            $option =$optionData["intitule"]; 
                            ?>
                       <option value ="<?php echo $option ; ?>"><?php echo $option ;?>  </option>
                       
                    <?php }
                            } ?>
                             </select>
               
                        </div><br>
                        
                        <div class="card-body">
                            
                                <button type="submit" class="button"  id="submit" name="submit" >Enregistrer</button>
                            
                        </div>
                    </fieldset>
              
            </form>
        
    </div>
</div>
</body>
</html>
