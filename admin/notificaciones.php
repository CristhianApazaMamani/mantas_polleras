<?php

require_once("../config/conexion.php");
include("../includes/header.php");

$res =
$conn->query("
SELECT n.*,
u.nombre
FROM notificaciones n
INNER JOIN usuarios u
ON u.id=n.usuario_id
ORDER BY id DESC
");

?>

<h2>Notificaciones</h2>

<table class="table">

<tr>

<th>Usuario</th>
<th>Asunto</th>
<th>Mensaje</th>

</tr>

<?php

while($n=$res->fetch_assoc()){

?>

<tr>

<td><?=$n['nombre']?></td>

<td><?=$n['asunto']?></td>

<td><?=$n['mensaje']?></td>

</tr>

<?php } ?>

</table>

<?php include("../includes/footer.php"); ?>