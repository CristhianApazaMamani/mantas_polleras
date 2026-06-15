<?php

require_once("../config/conexion.php");

if(isset($_POST['guardar'])){

$nombre=$_POST['nombre'];
$precio=$_POST['precio'];
$stock=$_POST['stock'];

$imagen=$_FILES['imagen']['name'];

move_uploaded_file(
$_FILES['imagen']['tmp_name'],
"../assets/img/".$imagen
);

$conn->query("
INSERT INTO productos(
nombre,
precio,
stock,
imagen
)
VALUES(
'$nombre',
$precio,
$stock,
'$imagen'
)
");

header("Location: productos.php");

}
?>