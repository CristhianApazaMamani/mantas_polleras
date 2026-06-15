<?php

session_start();

require_once("../config/conexion.php");
include("../includes/header.php");

$res =
$conn->query("
SELECT *
FROM alertas_stock
ORDER BY fecha DESC
");

?>

<h2>Alertas de Stock</h2>

<table class="table table-bordered">

<tr>
<th>ID</th>
<th>Mensaje</th>
<th>Fecha</th>
</tr>

<?php

while($a=$res->fetch_assoc()){

?>

<tr>

<td><?=$a['id']?></td>

<td><?=$a['mensaje']?></td>

<td><?=$a['fecha']?></td>

</tr>

<?php } ?>

</table>

<?php include("../includes/footer.php"); ?>