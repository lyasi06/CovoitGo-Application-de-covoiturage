<?php
$host = "localhost";
$name = "root";
$pass = "noobfreefir";
$dataname = "Covoitgo";
try{
$connexion = new mysqli($host, $name, $pass, $dataname);
if($connexion){
    echo "conexion is ok!";
}
else
    echo "connexion is not ok!";

}catch(mysqli_sql_exception $error){
    echo "ERROR". $error->getMessage();
}
?>;