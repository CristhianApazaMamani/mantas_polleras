<?php

session_start();

require_once("../config/conexion.php");
include("../includes/header.php");

$id_usuario=$_SESSION['id'];

$res=$conn->query("
SELECT *
FROM pedidos
WHERE usuario_id=$id_usuario
ORDER BY id DESC
");

?>

<div class="container mt-4">

<h2>Mis Pedidos</h2>

<table class="table table-striped">

<tr>

<th>Número</th>
<th>Total</th>
<th>Estado</th>
<th>Fecha</th>

</tr>

<?php while($row=$res->fetch_assoc()){ ?>

<tr>

<td><?=$row['numero_pedido']?></td>

<td>Bs <?=$row['total']?></td>

<td>

<?php

if($row['estado']=="Pendiente"){
echo "<span class='badge bg-danger'>Pendiente</span>";
}

elseif($row['estado']=="Produccion"){
echo "<span class='badge bg-warning'>Producción</span>";
}

elseif($row['estado']=="Enviado"){
echo "<span class='badge bg-info'>Enviado</span>";
}

else{
echo "<span class='badge bg-success'>Entregado</span>";
}

?>

</td>

<td><?=$row['fecha']?></td>

</tr>

<?php } ?>

</table>

</div>

<?php include("../includes/footer.php"); ?>