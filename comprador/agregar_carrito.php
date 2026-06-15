<?php

session_start();

require_once("../config/conexion.php");

$id_producto = $_GET['id'];
$id_usuario = $_SESSION['id'];

$sqlCarrito = "SELECT * FROM carritos WHERE usuario_id=$id_usuario";
$resCarrito = $conn->query($sqlCarrito);

if($resCarrito->num_rows==0){

    $conn->query("INSERT INTO carritos(usuario_id)
                  VALUES($id_usuario)");

    $id_carrito = $conn->insert_id;

}else{

    $carrito = $resCarrito->fetch_assoc();
    $id_carrito = $carrito['id'];

}

$sqlProducto = "SELECT * FROM productos
                WHERE id=$id_producto";

$resProducto = $conn->query($sqlProducto);
$producto = $resProducto->fetch_assoc();

$precio = $producto['precio'];

$conn->query("
INSERT INTO carrito_items(
carrito_id,
producto_id,
cantidad,
precio_unitario
)
VALUES(
$id_carrito,
$id_producto,
1,
$precio
)
");

header("Location: carrito.php");