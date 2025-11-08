<?php 


$dbhost = "localhost";
 $dbuser = "root";
 $dbpass = "";
 $db = "project_finance";
 $conn = new mysqli($dbhost, $dbuser, $dbpass,$db) or die("Connect failed: %s\n". $conn -> error);


            
   if(isset($_POST['submit'])){
    
    $Code = $_POST['Code'];
    $Matricule = htmlentities($_POST['intitule']);
    $query = "insert into service(intitule) values('".$Matricule."')" ;
    echo $query;
    if(mysqli_query($conn,$query)){
        header("location:Service.php?added=Service ajouté avec succés");
    }else{
        echo '<div class="alert alert-danger">Une erreur est survenue'.mysqli_error($conn).'</div>';
    }
    
}
               


            ?>