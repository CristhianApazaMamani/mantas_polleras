<?php

session_start();

require_once("../config/conexion.php");
include("../includes/header.php");

$id = $_GET['id'];

$res =
$conn->query("
SELECT pi.*,
p.nombre
FROM pedido_items pi
INNER JOIN productos p
ON p.id=pi.producto_id
WHERE pi.pedido_id=$id
");

?>

<h2>Detalle Pedido</h2>

<table class="table">

<tr>

<th>Producto</th>
<th>Cantidad</th>
<th>Precio</th>
<th>Subtotal</th>

</tr>

<?php

while($row=$res->fetch_assoc()){

?>

<tr>

<td><?=$row['nombre']?></td>
<td><?=$row['cantidad']?></td>
<td><?=$row['precio_unitario']?></td>
<td><?=$row['subtotal']?></td>

</tr>

<?php } ?>

</table>

<?php include("../includes/footer.php"); ?>