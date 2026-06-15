<?php

session_start();

require_once("../config/conexion.php");
include("../includes/header.php");

if(isset($_POST['actualizar'])){

$id=$_POST['id'];
$stock=$_POST['stock'];

$conn->query("
UPDATE productos
SET stock=$stock
WHERE id=$id
");

$conn->query("
INSERT INTO historial_inventario(
producto_id,
tipo_movimiento,
cantidad
)
VALUES(
$id,
'Actualización Manual',
$stock
)
");

}

$res=$conn->query("
SELECT *
FROM productos
");

?>

<h2>Control de Stock</h2>

<table class="table">

<tr>

<th>Producto</th>
<th>Stock</th>
<th>Nuevo Stock</th>

</tr>

<?php

while($row=$res->fetch_assoc()){

?>

<tr>

<form method="POST">

<td><?=$row['nombre']?></td>

<td><?=$row['stock']?></td>

<td>

<input
type="hidden"
name="id"
value="<?=$row['id']?>">

<input
type="number"
name="stock"
value="<?=$row['stock']?>">

</td>

<td>

<button
name="actualizar"
class="btn btn-warning">

Actualizar

</button>

</td>

</form>

</tr>

<?php } ?>

</table>

<?php include("../includes/footer.php"); ?>