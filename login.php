<?php include("includes/header.php"); ?>

<div class="row justify-content-center">

<div class="col-md-4">

<div class="card">

<div class="card-header bg-primary text-white">
Iniciar Sesión
</div>

<div class="card-body">

<form action="validar_login.php" method="POST">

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
name="contrasena"
class="form-control"
required>

</div>

<button class="btn btn-success w-100">
Ingresar
</button>

</form>

</div>

</div>

</div>

</div>

<?php include("includes/footer.php"); ?>