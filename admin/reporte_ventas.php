<?php

require_once("../config/conexion.php");
include("../includes/header.php");

$res =
$conn->query("
SELECT
COUNT(*) cantidad,
SUM(total) total
FROM pedidos
");

$datos =
$res->fetch_assoc();

?>

<h2>Reporte General</h2>

<div class="card">

<div class="card-body">

<h3>
Pedidos:
<?=$datos['cantidad']?>
</h3>

<h3>
Ventas:
Bs <?=$datos['total']?>
</h3>

</div>

</div>

<?php include("../includes/footer.php"); ?>