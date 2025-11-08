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

$Code = $_GET['modifier'];

$dbhost = 'localhost';
$dbuser = "root";
$dbpass = "";
$db = "project_finance";

$conn = new mysqli($dbhost, $dbuser, $dbpass,$db) or die("Connect failed: %s\n". $conn -> error);
$sSql = "Select * from liste_des_salaries where 1=1 and Code=" .$Code;
$result =$conn ->query($sSql);
if($result->num_rows>0){
    $data = $result->fetch_assoc();
}
?>
 <form class='form-horizontal' method='post' id='form' action='Update.php'>
              
    

    <fieldset><center>
    <h2  class="card-body" data-text=' Modifier salarié :'>Fiche salarié :</h2>
        <hr>
        
        <div class='form-group'>
                <label for='inputCode' class='col-lg-2 control-label'>Code Salarie :</label>
                <div class='col-lg-10'>
                    <input type='text' class='form-control' id='code' name='code' value="<?= $data['Code']?>">
                </div>
            </div>
            

            <div class='form-group'>
                <label for='inputMatricule' class='col-lg-2 control-label'>Matricule :</label>
                <div class='col-lg-10'>
                    <input type='text' class='form-control' id='mat' name='mat' value="<?= $data['Matricule']?>" >
                </div>
            </div>


            <div class='form-group'>
                <label for='inputNom' class='col-lg-2 control-label'>Nom :</label>
                <div class='col-lg-10'>
                    <input type='text' class='form-control' id='nom' name='nom'  value="<?= $data['nom']?>">
                </div>
            </div>
            <div class='form-group'>
                <label for='inputPrenom' class='col-lg-2 control-label'>Prénom :</label>
                <div class='col-lg-10'>
                    <input type='text' class='form-control' id='prenom' name='prenom'  value="<?= $data['prenom']?>">
                </div>
            </div>
            <div class='form-group'>
                <label for='inputNum_CIN' class='col-lg-2 control-label'>Num CIN :</label>
                <div class='col-lg-10'>
                    <input type='text' class='form-control' id='cin' name='cin'  value="<?= $data['NumCin']?>">
                </div>
            </div>
            <div class='form-group'>
                <label for='inputDate' class='col-lg-2 control-label'>Date de Naissance :</label>
                <div class='col-lg-10'>
                    <input type='date' class='form-control' id='date' name='date'  value="<?= $data['Date_Naissance']?>">
                </div>
            </div>
            
                <p>Sexe :
                <input type='radio'  name='sexe' value='1' id='homme' checked="<?= $data['sexe']?> = homme" />
                <label for='homme' value='1'>homme</label>
                <input type='radio'  name='sexe' value='Femme' id='femme' checked="<?= $data['sexe']?> = Femme"/>
                <label for='Femme' value='2'>Femme</label>
                
                 </p>
                 <div class='form-group'>
                <label for='inputEat' class='col-lg-2 control-label'>Etat Civile :</label>
                <select name='Etat Civile' id='Etat Civile' >
                    <option value=''></option>
                    <option value='Marie' <?php if ($data["sexe"] ='Marie') { echo " selected"; }?>>Marie</option>
                    <option value='Celibataire' <?php if ($data["sexe"] ='Celibataire') { echo " selected"; }?>>Celibataire</option>
                    <option value='Divorce' <?php if ($data["sexe"] ='Divorce') { echo " selected"; }?>>Divorce</option>
                    <option value='Veuf'  <?php if ($data["sexe"] ='Veuf') { echo " selected"; }?>>Veuf</option>

                </select>
            </div>
              <br>
            
            <div class='form-group'>
                <label for='inputAnnee' class='col-lg-2 control-label'>Annee Embauche :</label>
                <div class='col-lg-10'>
                    <input type='text' class='form-control' id='annee' name='annee' value="<?= $data['Annee_Embauche']?>">
                </div>
            </div>

            <div class='form-group'>
                <label for='inputRegion' class='col-lg-2 control-label'>Région :</label>
                <div class='col-lg-10'>
                    <input type='text' class='form-control' id='region' name='region'  value="<?= $data['Region']?>">
                </div>
            </div>
            <div class='form-group'>
                <label for='inputService' class='col-lg-2 control-label'>Service :</label>
                <div class='col-lg-10'>
                    <input type='text' class='form-control' id='service' name='service' value="<?= $data['Service']?>" >
                </div>
            </div><br>
            
            <div class="card-body">
                
                    <button type='submit'  class="button"  id='submit' name='submit'>Modifier</button>
               
            </div>
        </fieldset>
      
</form>
