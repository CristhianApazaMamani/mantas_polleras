<?php

session_start();

require_once("../config/conexion.php");

$id=$_GET['id'];

$conn->query("
DELETE FROM carrito_items
WHERE id=$id
");

header("Location: carrito.php");