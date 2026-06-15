<?php

session_start();

if(!isset($_SESSION['id'])){
    header("Location: ../login.php");
    exit;
}

require_once("../config/conexion.php");
include("../includes/header.php");

$totalProductos =
$conn->query(
"SELECT COUNT(*) total FROM productos"
)->fetch_assoc()['total'];

$totalPedidos =
$conn->query(
"SELECT COUNT(*) total FROM pedidos"
)->fetch_assoc()['total'];

$totalUsuarios =
$conn->query(
"SELECT COUNT(*) total FROM usuarios"
)->fetch_assoc()['total'];

?>

<h1 class="mb-4">
Panel de Administración
</h1>

<div class="row">

<div class="col-md-4">

<div class="card bg-primary text-white mb-3">

<div class="card-body">

<h3><?=$totalProductos?></h3>

Productos

</div>

</div>

</div>

<div class="col-md-4">

<div class="card bg-success text-white mb-3">

<div class="card-body">

<h3><?=$totalPedidos?></h3>

Pedidos

</div>

</div>

</div>

<div class="col-md-4">

<div class="card bg-warning mb-3">

<div class="card-body">

<h3><?=$totalUsuarios?></h3>

Usuarios

</div>

</div>

</div>

</div>

<hr>

<a href="productos.php" class="btn btn-primary">
Productos
</a>

<a href="stock.php" class="btn btn-warning">
Stock
</a>

<a href="pedidos.php" class="btn btn-success">
Pedidos
</a>

<a href="alertas.php" class="btn btn-danger">
Alertas
</a>

<a href="historial_stock.php" class="btn btn-secondary">
Historial
</a>

<a href="notificaciones.php"
class="btn btn-dark">

Notificaciones

</a>
<a href="historial_stock.php"
class="btn btn-secondary">

Inventario

</a>

<?php include("../includes/footer.php"); ?>