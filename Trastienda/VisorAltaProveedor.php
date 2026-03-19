<?php 
    // Ajuste de rutas para Trastienda
    require_once('marcosup.php');
    require_once('../conexion.php');
?>

<div class="row bg-warning">
    <div class="col-10 mx-auto">
        <h1>Confirmación de Alta</h1>
    </div>
</div>

<div class="p-3">
    <?php
       // 1. Recoger datos con nombres exactos del formulario
$cif          = $_POST['CIFprov'];
$nombre       = $_POST['nombreprov'];
$direccion    = $_POST['direccion'];
$nacionalidad = $_POST['nacionalidad'];
$representante = $_POST['representante'];
$email        = $_POST['email'];
$telefono     = $_POST['telefono'];

// 2. Sentencia SQL con 7 columnas y 7 valores
$sentencia = "INSERT INTO proveedores 
              (CIFprov, nombreprov, direccion, nacionalidad, representante, email, telefono) 
              VALUES 
              ('$cif', '$nombre', '$direccion', '$nacionalidad', '$representante', '$email', '$telefono')";

if (mysqli_query($c, $sentencia)) {
    echo "<h2>Proveedor registrado con éxito</h2>";
} else {
    echo "<h2>Error al registrar: " . mysqli_error($c) . "</h2>";
}

        mysqli_close($c);
    ?>
</div>

<div class="p-2 bg-primary text-white text-center">                
    <form action="CProveedores.php" method="post">
        <p>Volver...
            <input type="image" src="../estilos/BTNVOLVER.jpg" height="30" alt="volver">
        </p> 
    </form>
</div>

<?php 
    require_once('../marcoinf.php');
?>