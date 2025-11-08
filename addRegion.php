<!DOCTYPE html>
<html>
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

            <form  method="post" id="form" action="AjoutRegion.php">
                   <fieldset>
                      <h2 class="pannel" >Ajouter une région :</h2><br><br><br><br><br>
                    

                    
                        
                      <center>
                      <div class="card-body">
                            <label for="inputMatricule">intitule :</label>
                            
                            <input type="text" class="pannel" name="intitule" ><br><br><br>
                           
                        </div>
                        <button type="submit" class="button" id="submit" name="submit" >Enregistrer</button>
                            
                     </center>
                    </fieldset>
            </form>
</body>
</html>