<?php

session_start();

require_once "config/conexion.php";

$correo = $_POST['correo'];
$contrasena = $_POST['contrasena'];

$sql = "SELECT * FROM usuarios
WHERE correo='$correo'
AND contrasena='$contrasena'";

$resultado = $conn->query($sql);

if($resultado->num_rows > 0){

$usuario = $resultado->fetch_assoc();

$_SESSION['id'] = $usuario['id'];
$_SESSION['nombre'] = $usuario['nombre'];
$_SESSION['rol'] = $usuario['rol'];

if($usuario['rol'] == 'administrador'){

header("Location: admin/dashboard.php");

}else{

header("Location: comprador/catalogo.php");

}

}else{

echo "
<div style='color:red;text-align:center;margin-top:50px'>
Correo o contraseña incorrecta
<br><br>
<a href='login.php'>Volver</a>
</div>
";

}