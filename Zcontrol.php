<?php 
    // 1. Conexión a la base de datos
    require_once('conexion.php');
    session_start(); 

    $tabla = "usuarios";

    // 2. RECOGIDA DE DATOS (Nombres exactos de tu formulario Zdespacho.php)
    // En tu formulario usaste name="login" y name="passw"
    $usuario = $_POST['login']; 
    $password_plana = $_POST['passw'];
    $llave = md5($password_plana); 

    // 3. CONSULTA SQL (Nombres exactos de tus columnas en la DB)
    // Tus columnas se llaman 'login' y 'passw'
    $ssql = "SELECT * FROM $tabla WHERE login='$usuario' AND passw='$llave'"; 
    
    $rs = mysqli_query($c, $ssql); 

    // 4. VERIFICACIÓN DE SEGURIDAD (Para evitar el Fatal Error de la línea 21)
    if (!$rs) {
        die("Error en la consulta SQL: " . mysqli_error($c));
    }

    // 5. COMPROBACIÓN DE RESULTADOS
    if (mysqli_num_rows($rs) != 0) { 
        // ¡Éxito! Usuario encontrado
        $registro = mysqli_fetch_row($rs);
        
        // Según tu captura [image_7c7d0a.png]:
        // 0:ID, 1:login, 2:passw, 3:email, 4:nomape...
        $_SESSION["autent"]   = "SI"; 
        $_SESSION['LOGIN']    = $registro[1]; 
        $_SESSION['username'] = $usuario;
        $_SESSION['nombre']   = $registro[4]; // nomape
        $_SESSION['id']       = $registro[0]; 

        // REDIRECCIÓN A LA CARPETA TRASTIENDA
        header("Location: Trastienda/index-B.php");
        exit();
    } else { 
        // Fallo de credenciales: Volvemos al despacho con aviso de error
        header("Location: Zdespacho.php?errorusuario=si"); 
        exit();
    } 

    mysqli_close($c); 
?>