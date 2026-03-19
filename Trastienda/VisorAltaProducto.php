<?php 
    // 1. Ajuste de rutas para salir de la carpeta Trastienda
    require_once('marcosup.php');
    require_once('../conexion.php');
?>

<div class="col-10">
    <h1>Confirmación de Alta de Producto</h1>
</div>

<div class="p-3">
    <?php
        // 2. Recogida de datos del formulario de producto
        $nombre      = mysqli_real_escape_string($c, $_POST['nombreproducto']);
        $descripcion = mysqli_real_escape_string($c, $_POST['descripcion']);
        $precio      = $_POST['precio'];
        $stock       = $_POST['stock'];
        $pais        = mysqli_real_escape_string($c, $_POST['pais']);
        $cif         = mysqli_real_escape_string($c, $_POST['CIF']);

        // 3. Gestión de la Imagen del Producto
        $TODO_OK = "NO";
        $directorio_imagenes = "../imagenes/"; // Carpeta fuera de Trastienda
        $archivo = $_FILES['foto']; // Coincide con name="foto" del formulario

        if (empty($archivo["name"])) {
            // Si no hay foto, puedes asignar una por defecto o dejarlo vacío
            $ruta_final_db = "imagenes/producto_sin_foto.png";
            $TODO_OK = "SI";
        } else {
            $limite = 200000;
            $formatos = array("image/gif", "image/png", "image/jpeg", "image/jpg");

            if (!in_array($archivo['type'], $formatos)) {
                echo "<h3 style='color:red'>Error: Formato de imagen no permitido.</h3>";
            } elseif ($archivo['size'] > $limite) {
                echo "<h3 style='color:red'>Error: La imagen es muy grande (máx 200Kb).</h3>";
            } else {
                // Creamos un nombre único basado en el nombre del producto
                $ext = pathinfo($archivo['name'], PATHINFO_EXTENSION);
                $nombre_limpio = str_replace(' ', '_', $nombre);
                $nombre_archivo = "PROD_" . strtoupper($nombre_limpio) . "." . $ext;
                
                $ruta_destino = $directorio_imagenes . $nombre_archivo;

                if (move_uploaded_file($archivo['tmp_name'], $ruta_destino)) {
                    $ruta_final_db = "imagenes/" . $nombre_archivo;
                    $TODO_OK = "SI";
                } else {
                    echo "<h3 style='color:red'>Error: No se pudo guardar la imagen en el servidor.</h3>";
                }
            }
        }

        // 4. Inserción en la Tabla 'productos'
        if ($TODO_OK == "SI") {
            // Ajusta los nombres de las columnas según tu base de datos
            // Basándome en el formulario: nombre, descripcion, precio, stock, imagen, pais, cif
            $sentencia = "INSERT INTO productos (nombreproducto, descripcion, precio, stock, foto, pais, cif) 
                          VALUES ('$nombre', '$descripcion', '$precio', '$stock', '$ruta_final_db', '$pais', '$cif')";

            if (mysqli_query($c, $sentencia)) {
                echo "<h2 style='color:green'>Producto '$nombre' registrado correctamente.</h2>";
                
                // Resumen visual
                echo "<ul>";
                echo "<li><b>Precio:</b> $precio €</li>";
                echo "<li><b>Stock:</b> $stock unidades</li>";
                echo "<li><b>foto:</b> <br><img src='../$ruta_final_db' width='100'></li>";
                echo "</ul>";
            } else {
                echo "<h2 style='color:red'>Error en SQL: " . mysqli_error($c) . "</h2>";
            }
        }

        mysqli_close($c);
    ?>
</div>

<div class="p-2 bg-primary text-white text-center">                
    <form action="GProductos.php" method="post">
        <p>Volver...
            <input type="image" src="../estilos/BTNVOLVER.jpg" height="30" alt="volver">
        </p> 
    </form>
</div>

<?php 
    require_once('../marcoinf.php');
?>