<?php

require_once("../config/conexion.php");
include("../includes/header.php");

if(isset($_GET['estado'])){

$id = $_GET['id'];
$estado = $_GET['estado'];

$conn->query("
UPDATE pedidos
SET estado='$estado'
WHERE id=$id
");

}

$res = $conn->query("
SELECT p.*,
u.nombre
FROM pedidos p
INNER JOIN usuarios u
ON u.id=p.usuario_id
ORDER BY p.id DESC
");

?>

<div class="container mt-4">

<h2>Gestión de Pedidos</h2>

<table class="table table-bordered">

<tr>

<th>Número</th>
<th>Cliente</th>
<th>Total</th>
<th>Estado</th>
<th>Acciones</th>

</tr>

<?php while($row=$res->fetch_assoc()){ ?>

<tr>

<td><?= $row['numero_pedido'] ?></td>

<td><?= $row['nombre'] ?></td>

<td>Bs <?= $row['total'] ?></td>

<td><?= $row['estado'] ?></td>

<td>

<a
class="btn btn-warning btn-sm"
href="?id=<?=$row['id']?>&estado=Produccion">
Producción
</a>

<a
class="btn btn-info btn-sm"
href="?id=<?=$row['id']?>&estado=Enviado">
Enviado
</a>

<a
class="btn btn-success btn-sm"
href="?id=<?=$row['id']?>&estado=Entregado">
Entregado
</a>

</td>

</tr>

<?php } ?>

</table>

</div>

<?php include("../includes/footer.php"); ?>