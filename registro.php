<?php

require_once("config/conexion.php");

if(isset($_POST['guardar'])){

$nombre = $_POST['nombre'];
$correo = $_POST['correo'];
$password = $_POST['password'];

$conn->query("
INSERT INTO usuarios(
nombre,
correo,
contrasena,
rol
)
VALUES(
'$nombre',
'$correo',
'$password',
'comprador'
)
");

echo "
<div class='alert alert-success'>
Usuario registrado correctamente
</div>";
}

include("includes/header.php");
?>

<h2>Registro de Usuario</h2>

<form method="POST">

<div class="mb-3">

<label>Nombre</label>

<input
type="text"
name="nombre"
class="form-control"
required>

</div>

<div class="mb-3">

<label>Correo</label>

<input
type="email"
name="correo"
class="form-control"
required>

</div>

<div class="mb-3">

<label>Contraseña</label>

<input
type="password"
name="password"
class="form-control"
required>

</div>

<button
name="guardar"
class="btn btn-success">

Registrarme

</button>

</form>

<?php include("includes/footer.php"); ?>