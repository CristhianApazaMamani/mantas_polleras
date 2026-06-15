<?php

$host="localhost";
$user="root";
$pass="";
$db="mantas_polleras_db";

$conn=new mysqli($host,$user,$pass,$db);

if($conn->connect_error){
    die("Error de conexión");
}
?>