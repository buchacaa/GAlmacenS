<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">  
    <title>GESTION COMERCIO</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
         
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    
    <link rel="icon" href="estilos/logoIESTuraniana.jpg">
</head>
<body>
  <div class="p-3 bg-danger text-dark text-center">          
          <h4>GESTION DE COMERCIO</h4>
  </div>

  <nav class="navbar navbar-expand-sm bg-dark navbar-dark">
    <div class="container-fluid justify-content-center">

        <ul class="navbar-nav ml-auto text-light">
          <li class="nav-item text-white"> <a class="nav-link" href="salir.php">Invitado</a> </li>
          <li class="nav-item"> <a class="nav-link" href="Aproductos.php">Añadir producto</a> </li>
          <li class="nav-item"> <a class="nav-link" href="Aproveedores.php">Añadir proveedor</a> </li>           
          <li class="nav-item"> <a class="nav-link" href="AUsuarios.php">Añadir usuario</a> </li>              
     <li class="nav-item"> <a class="nav-link" href="EXPORTASQL.php">Exportar SQL</a> </li>
        </ul>   
    </div>
  </nav>
<?php
	// Invocamos el archivo con la conexión a la base de datos
// Esto busca el archivo en la misma carpeta o un nivel arriba automáticamente
if (file_exists('conexion.php')) {
    require_once('conexion.php');
} else {
    require_once('../conexion.php');
}
