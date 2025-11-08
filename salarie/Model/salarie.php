<?php
function addSalarie($code,$matricule,$service,$nom,$prénom,$N°CIN,$Date_Naissance,$Sexe,$Etat_Civile,$Annee_Embauche,$Région){
    $sql="INSERT INTO salarie values(null,'$code,$matricule,$service,$nom,$prénom,$N°CIN,$Date_Naissance,$Sexe,$Etat_Civile,$Annee_Embauche,$Région')";
    return executeSQL($sql);
}
function listSalarie(){
    $sql="SELECT * FROM salarie";
    return executeSQL($sql);
}
function getSalarieByCode($code){
    $sql="SELECT * FROM salarie WHERE code=$code";
    return executeSQL($sql);
}

function deleteSalarie($code){
    $sql="DELETE FROM salarie where code=$code";
    return executeSQL($sql);
}
?>