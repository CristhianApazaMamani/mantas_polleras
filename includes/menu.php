<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">

<div class="container-fluid">

<a class="navbar-brand" href="#">
Mantas y Polleras
</a>

<div>

<?php

if(isset($_SESSION['nombre'])){

echo "<span class='text-white me-3'>".$_SESSION['nombre']."</span>";

echo "<a href='../logout.php' class='btn btn-danger'>Salir</a>";

}

?>

</div>

</div>

</nav>