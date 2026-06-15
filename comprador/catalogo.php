<?php

session_start();

if(!isset($_SESSION['id'])){
    header("Location: ../login.php");
    exit;
}

require_once("../config/conexion.php");
include("../includes/header.php");

$buscar = "";

if(isset($_GET['buscar'])){
    $buscar = $_GET['buscar'];
}

$sql = "SELECT * FROM productos
        WHERE nombre LIKE '%$buscar%'
        ORDER BY nombre";

$resultado = $conn->query($sql);
?>

<div class="container">

<h2 class="mb-4">Catálogo de Productos</h2>

<form method="GET" class="mb-4">

<div class="input-group">

<input
type="text"
name="buscar"
class="form-control"
placeholder="Buscar producto..."
value="<?php echo $buscar; ?>">

<button class="btn btn-primary">
Buscar
</button>

</div>

</form>

<div class="row">

<?php

while($producto = $resultado->fetch_assoc()){

?>

<div class="col-md-4">

<div class="card mb-4 shadow">

<?php

if(!empty($producto['imagen'])){

?>

<img
src="../assets/img/<?php echo $producto['imagen']; ?>"
class="card-img-top"
height="250">

<?php

}else{

?>

<img
src="../assets/img/no-image.png"
class="card-img-top"
height="250">

<?php } ?>

<div class="card-body">

<h5 class="card-title">
<?php echo $producto['nombre']; ?>
</h5>

<p class="card-text">
<?php echo $producto['descripcion']; ?>
</p>

<h4 class="text-success">
Bs. <?php echo $producto['precio']; ?>
</h4>

<p>
Stock:
<b><?php echo $producto['stock']; ?></b>
</p>

<?php

if($producto['stock'] > 0){

?>

<a
href="agregar_carrito.php?id=<?php echo $producto['id']; ?>"
class="btn btn-success">

Agregar al carrito

</a>

<a
href="personalizar.php?id=<?php echo $producto['id']; ?>"
class="btn btn-primary">

Personalizar

</a>

<?php

}else{

?>

<button
class="btn btn-danger"
disabled>

Agotado

</button>

<?php } ?>

</div>

</div>

</div>

<?php } ?>

</div>

</div>

<?php include("../includes/footer.php"); ?>