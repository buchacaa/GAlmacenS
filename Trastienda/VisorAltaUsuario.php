<?php 
    // 1. Ajuste de rutas: Salimos de Trastienda para conectar y cargar el marco
    require_once('marcosup.php');
    require_once('../conexion.php');
?>
<div>
    <h1>Resumen de Alta de Usuario</h1>
</div>
<div>
    <?php
        // 2. Recogida de datos del formulario
        $nick      = strtoupper($_POST['login']); 
        $clave     = MD5($_POST['passw']); // Cifrado MD5 para la base de datos
        $nomape    = $_POST['nomape'];  
        $email     = $_POST['email'];   
        $poblacion = $_POST['poblacion']; 
        $telefono  = $_POST['telefono'];
        
        // 3. Gestión de la Imagen (Ruta hacia la carpeta imagenes fuera de Trastienda)
        $TODO_OK = "NO";
        $directorio_subida = "../imagenes/"; 
        $archivoimagen = $_FILES['FOTO']; // Nombre 'FOTO' que pusimos en el formulario

        if (empty($archivoimagen["name"])) { 
            // Caso: No se subió imagen. Usamos la de por defecto.
            $sinimagen = "../estilos/iconopersona.png";
            $nuevaimagen = $directorio_subida . $nick . ".png";
            
            if (copy($sinimagen, $nuevaimagen)) {
                $TODO_OK = "SI";
            } else {
                echo "<h3 style='color:red'>Error: No se pudo copiar la imagen por defecto. Compruebe permisos en /imagenes.</h3>";
            }
        } else {
            // Caso: El usuario subió una imagen. Validamos tipo y tamaño.
            $limitearchivo = 200000;
            $formatos = array("image/gif", "image/png", "image/jpeg", "image/jpg");

            if (!in_array($archivoimagen['type'], $formatos)) {
                echo "<h3 style='color:red'>Error: Formato no permitido.</h3>";
            } elseif ($archivoimagen['size'] > $limitearchivo) {
                echo "<h3 style='color:red'>Error: El archivo es demasiado grande (máx 200Kb).</h3>";
            } else {
                // Obtenemos la extensión y creamos el nombre final
                $ext = pathinfo($archivoimagen['name'], PATHINFO_EXTENSION);
                $nuevaimagen = $directorio_subida . $nick . "." . $ext;

                // Movemos el archivo temporal a la carpeta imagenes
                if (move_uploaded_file($archivoimagen['tmp_name'], $nuevaimagen)) {
                    $TODO_OK = "SI";
                } else {
                    echo "<h3 style='color:red'>Error al guardar la imagen subida.</h3>";
                }
            }
        }

        // 4. Inserción en la Base de Datos si la imagen se gestionó bien
        if ($TODO_OK == "SI") {
            // Limpiamos la ruta para guardarla en la base de datos sin el ../ para que sea fácil leerla luego
            // Guardamos algo como "imagenes/USUARIO.png"
            $ruta_db = "imagenes/" . basename($nuevaimagen);

            // Escapamos strings para evitar errores de SQL con comillas
            $d1 = mysqli_real_escape_string($c, $nick);
            $d3 = mysqli_real_escape_string($c, $email);
            $d4 = mysqli_real_escape_string($c, $nomape);
            $d5 = mysqli_real_escape_string($c, $poblacion);
            $d6 = mysqli_real_escape_string($c, $telefono);
            $d7 = mysqli_real_escape_string($c, $ruta_db);

            // Sentencia SQL con los nombres de columna reales
            $sentencia = "INSERT INTO usuarios (login, passw, email, nomape, poblacion, telefono, imagen) 
                          VALUES ('$d1', '$clave', '$d3', '$d4', '$d5', '$d6', '$d7')";

            if (mysqli_query($c, $sentencia)) {
                echo "<h2 style='color:green'>Usuario $nick registrado con éxito.</h2>";
                
                // Mostramos tabla de resumen
                echo '<table border="1" style="width:50%; margin: 20px auto;">';
                echo "<tr><td><b>Login:</b></td><td>$nick</td></tr>";
                echo "<tr><td><b>Email:</b></td><td>$email</td></tr>";
                echo "<tr><td><b>Imagen:</b></td><td><img src='$nuevaimagen' width='80'></td></tr>";
                echo "</table>";
            } else {
                echo "<h2 style='color:red'>Error en la base de datos: " . mysqli_error($c) . "</h2>";
            }
        }

        mysqli_close($c);
    ?>
    <hr>
</div>

<div style="text-align:center">                
    <form action="GUsuarios.php" method="post">
        <p>Volver...
            <input type="image" src="../estilos/BTNVOLVER.jpg" height="30" alt="volver">
        </p> 
    </form>
</div>

<?php 
    require_once('../marcoinf.php');
?>