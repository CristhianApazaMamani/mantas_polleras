<?php

session_start();

require_once("../config/conexion.php");
include("../includes/header.php");

$res =
$conn->query("
SELECT h.*,
p.nombre
FROM historial_inventario h
INNER JOIN productos p
ON h.producto_id=p.id
ORDER BY fecha DESC
");

?>

<h2>Historial de Inventario</h2>

<table class="table table-bordered">

<tr>

<th>Producto</th>
<th>Movimiento</th>
<th>Cantidad</th>
<th>Fecha</th>

</tr>

<?php

while($h=$res->fetch_assoc()){

?>

<tr>

<td><?=$h['nombre']?></td>

<td><?=$h['tipo_movimiento']?></td>

<td><?=$h['cantidad']?></td>

<td><?=$h['fecha']?></td>

</tr>

<?php } ?>

</table>

<?php include("../includes/footer.php"); ?>