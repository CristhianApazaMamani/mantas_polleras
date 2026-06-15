<?php

session_start();

require_once("../config/conexion.php");
include("../includes/header.php");

$id_usuario = $_SESSION['id'];

$sql="
SELECT ci.id,
p.nombre,
ci.cantidad,
ci.precio_unitario
FROM carrito_items ci
INNER JOIN carritos c
ON ci.carrito_id=c.id
INNER JOIN productos p
ON p.id=ci.producto_id
WHERE c.usuario_id=$id_usuario
";

$res = $conn->query($sql);

$total=0;
?>

<h2>Mi Carrito</h2>

<table class="table table-bordered">

<tr>
<th>Producto</th>
<th>Cantidad</th>
<th>Precio</th>
<th>Subtotal</th>
<th></th>
</tr>

<?php

while($row=$res->fetch_assoc()){

$subtotal =
$row['cantidad'] *
$row['precio_unitario'];

$total += $subtotal;
?>

<tr>

<td><?=$row['nombre']?></td>

<td><?=$row['cantidad']?></td>

<td>Bs <?=$row['precio_unitario']?></td>

<td>Bs <?=$subtotal?></td>

<td>

<a
class="btn btn-danger"
href="eliminar_carrito.php?id=<?=$row['id']?>">

Eliminar

</a>

</td>

</tr>

<?php } ?>

</table>

<h3>Total: Bs <?=$total?></h3>

<a
href="confirmar_pedido.php"
class="btn btn-success">

Confirmar Pedido

</a>

<?php include("../includes/footer.php"); ?>