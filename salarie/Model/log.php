<!DOCTYPE html>
<html lang="fr">

  <head>

    <meta charset="utf-8">
    <title>Login</title>
    <link rel="Stylesheet" type="text/css" href="./css">
        <link rel="Stylesheet" type="text/css" href="./style.css/css">
        <!-- Bootstrap -->
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
    <style type="text/css">
        #main{
            background-color:#333;
            width:600px;
            height:300px;
            bordor-radius:30px;
        }

    </style>
   
 </head>
 <body>
    <center>
     <div id="main">
        <h1>LOGIN</h1>      
        <form action="" method="POST">
            UserName<input class="text" type="text" name="username" autocomplete="off Username" placeholder="username">
            <br><hr><br>
            Password<input class="text" type="text" name="password" required placeholder="password">
            <input type="submit" name="submit" id="sub">
        </form>    
       </div>
    </center>

 

<?php 
 include("connection.php");
 $dbhost = "localhost";
 $dbuser = "root";
 $dbpass = "";
 $db = "authen";

 $conn = new mysqli($dbhost, $dbuser, $dbpass,$db) or die("Connect failed: %s\n". $conn -> error);
     $req = "select * from user where username='$un' and password='$pw'";
     $result =$conn ->query($req);
   
  

   if(isset($_POST['submit'])){
    $un=$_POST['username'];
    $pw=$_POST['password'];
   
    if($row=mysql_fetch_array($sql)){
        if($pw==$row['password']){
            header("location:index.html");
            exit();
        }
        else{
            echo "<script>alert('Invalid password')</script>";       
          }
    }
    else
         echo "<script>alert('Invalid username')</script>";

   }

?>
</body>
 </html>