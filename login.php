<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Login</title>
   

    <link rel="stylesheet" href="style1.css">

</head>

<body>
    <span class="navbar-toggler-icon"></span>
    </button>
    <div class="full-page">
        

        <div class="navbar">


        </div>
      
        <div id='login-form' class='login-page'>
            <h1>Bienvenu à C2S</h1>
            <form id='login' class='input-group-login' action="login.php" method="POST">
                <input type='text' class='input-field' name="dbuser" placeholder='Username' required>
                <input type='password' class='input-field' name="dbpass" placeholder='Enter Password' required>
                <button type='submit' class='submit-btn'>Log in</button><br><br><br><br><br>

            </form>

        </div>



<?php 
        $dbuser = $_POST["dbuser"];
        $dbpass = $_POST["dbpass"];
        $conn = mysqli_connect("localhost","root","","project_finance");
        $sql="SELECT * FROM authen WHERE dbuser='$dbuser' AND  dbpass='$dbpass'";
        $requete = mysqli_query($conn,$sql);
        $row= mysqli_fetch_object($requete);
        if($row){
            header("Location: index.html");}
          else {
            
          echo("<script>alert('Connection Failed.')</script>");
           }
        

          


        ?>
        </body>

</html>