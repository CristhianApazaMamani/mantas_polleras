<?php

session_start();

require_once("../config/conexion.php");
include("../includes/header.php");

if(isset($_POST['guardar'])){

$nombre=$_POST['nombre'];
$descripcion=$_POST['descripcion'];
$precio=$_POST['precio'];
$stock=$_POST['stock'];

$conn->query("
INSERT INTO productos(
nombre,
descripcion,
precio,
stock
)
VALUES(
'$nombre',
'$descripcion',
$precio,
$stock
)
");

}

$res=$conn->query("
SELECT *
FROM productos
");

?>

<h2>Productos</h2>

<form method="POST">

<input
type="text"
name="nombre"
placeholder="Nombre"
class="form-control mb-2">

<textarea
name="descripcion"
class="form-control mb-2"></textarea>

<input
type="number"
step="0.01"
name="precio"
placeholder="Precio"
class="form-control mb-2">

<input
type="number"
name="stock"
placeholder="Stock"
class="form-control mb-2">

<button
name="guardar"
class="btn btn-success">

Guardar

</button>

</form>

<hr>

<table class="table">

<tr>

<th>ID</th>
<th>Producto</th>
<th>Precio</th>
<th>Stock</th>

</tr>

<?php

while($row=$res->fetch_assoc()){

?>

<tr>

<td><?=$row['id']?></td>
<td><?=$row['nombre']?></td>
<td><?=$row['precio']?></td>
<td><?=$row['stock']?></td>

</tr>

<?php } ?>

</table>

<?php include("../includes/footer.php"); ?>