<?php

session_start();

require_once("../config/conexion.php");

$id_usuario = $_SESSION['id'];

$conn->begin_transaction();

try{

$numero =
"PED-".date("Y")."-".
str_pad(rand(1,9999),4,"0",STR_PAD_LEFT);

$sqlCarrito =
"SELECT *
FROM carritos
WHERE usuario_id=$id_usuario";

$resCarrito =
$conn->query($sqlCarrito);

$carrito =
$resCarrito->fetch_assoc();

$id_carrito =
$carrito['id'];

$total = 0;

$resItems =
$conn->query("
SELECT ci.*,
p.nombre
FROM carrito_items ci
INNER JOIN productos p
ON p.id=ci.producto_id
WHERE ci.carrito_id=$id_carrito
");

while($item = $resItems->fetch_assoc()){

$total +=
$item['cantidad'] *
$item['precio_unitario'];

}

$conn->query("
INSERT INTO pedidos(
numero_pedido,
usuario_id,
estado,
subtotal,
total
)
VALUES(
'$numero',
$id_usuario,
'pendiente',
$total,
$total
)
");

$id_pedido =
$conn->insert_id;

$resItems =
$conn->query("
SELECT *
FROM carrito_items
WHERE carrito_id=$id_carrito
");

while($item = $resItems->fetch_assoc()){

$subtotal =
$item['cantidad'] *
$item['precio_unitario'];

$conn->query("
INSERT INTO pedido_items(
pedido_id,
producto_id,
cantidad,
precio_unitario,
subtotal
)
VALUES(
$id_pedido,
".$item['producto_id'].",
".$item['cantidad'].",
".$item['precio_unitario'].",
$subtotal
)
");

$conn->query("
UPDATE productos
SET stock = stock - ".$item['cantidad']."
WHERE id=".$item['producto_id']."
");

$conn->query("
INSERT INTO historial_inventario(
producto_id,
tipo_movimiento,
cantidad
)
VALUES(
".$item['producto_id'].",
'Venta',
".$item['cantidad']."
)
");

}

$conn->query("
DELETE FROM carrito_items
WHERE carrito_id=$id_carrito
");

$res =
$conn->query("
SELECT *
FROM productos
");

while($p = $res->fetch_assoc()){

if($p['stock'] <= 3){

$msg =
"Stock bajo del producto: ".
$p['nombre'];

$conn->query("
INSERT INTO alertas_stock(
producto_id,
mensaje
)
VALUES(
".$p['id'].",
'$msg'
)
");

}

}

$conn->commit();

header(
"Location: mis_pedidos.php"
);

}catch(Exception $e){

$conn->rollback();

echo $e->getMessage();

}