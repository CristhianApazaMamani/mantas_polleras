<?php

include("../includes/header.php");

$id=$_GET['id'];

?>

<h2>Personalizar Producto</h2>

<div class="row">

<div class="col-md-6">

<label>Color</label>

<select id="color" class="form-control">

<option>Rojo Intenso</option>
<option>Azul Rey</option>
<option>Verde Esmeralda</option>

</select>

<br>

<label>Tela</label>

<select id="tela" class="form-control">

<option>Bayeta fina</option>
<option>Alpaca</option>
<option>Lana de oveja</option>

</select>

<br>

<label>Bordado</label>

<select id="bordado" class="form-control">

<option>Floral Andino</option>
<option>Geométrico Andino</option>
<option>Solar</option>

</select>

<br>

<label>Cintura</label>

<input
type="number"
id="cintura"
class="form-control">

<br>

<label>Largo</label>

<input
type="number"
id="largo"
class="form-control">

</div>

<div class="col-md-6">

<div
id="preview"
class="border p-4">

Vista previa

</div>

</div>

</div>

<script>

document.querySelectorAll(
'select,input'
).forEach(function(e){

e.addEventListener(
'change',
actualizar
);

});

function actualizar(){

let color =
document.getElementById('color').value;

let tela =
document.getElementById('tela').value;

let bordado =
document.getElementById('bordado').value;

let cintura =
document.getElementById('cintura').value;

let largo =
document.getElementById('largo').value;

document.getElementById(
'preview'
).innerHTML=

"<h4>"+color+"</h4>"+
"<p>"+tela+"</p>"+
"<p>"+bordado+"</p>"+
"<p>Cintura:"+cintura+"</p>"+
"<p>Largo:"+largo+"</p>";

}

</script>

<?php include("../includes/footer.php"); ?>