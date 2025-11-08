<?php
function getConnexion(){
    $host='localhost';
    $user='root';
    $pwd='';
    $dbname='project_finance';
    $connect=musqli_connect($host,$user,$pwd,$dbname);
    return $connect;
}

function executeSQL($sql){
    $execute=mysqli_query(getConnection(),$sql);
    return $execute;
}
?>