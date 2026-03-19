<?php 	//Iniciamos código PHP
	//Cargar el marco superior
	require_once('marcosup.php');
?>

<div>
    <h1>Auditoria de la tabla de Productos</h1>
    <form method="post" action="EXPORTASQL.PHP">
     <input type="hidden" name="CONSULTA" value="select * from log_productos;">
     <input type="hidden" name="TITULO" value="log_productos">
     <input type="image" name="exportar" src="estilos/BTNEXPORTAR.png" height="25px" title="Exportar a CSV">
</form>
    
</div>
<div>		
	<?php
	
	// Seleccionamos la tabla con la que vamos a trabajar
	$tabla="log_productos";// Escribir entre comillas el nombre de la tabla a listar

	// Establecemos la sentencia SQL de la Consulta a realizar
	$sentencia="select * from $tabla  ";

	// Ejecuta la sentencia para saber cuántas filas tiene la tabla
    $resultado=mysqli_query($c,$sentencia);

	// --- --- --- Preparamos la paginación -- --- --- 
			// comprueba si viene número de página   
			if (isset($_GET['pagina']))
				{
				$pagina=$_GET['pagina'];
				}
				else{
				$pagina=1;  
				} 
			// Calculamos el número de páginas que tenemos que usar para visualizar el resultado
			//$numreg=mysql_num_rows($resultado);
			$numreg=mysqli_num_rows($resultado);
			// Como vamos a usar 8 registros por página dividimos entre 8
			$numpag= ceil($numreg/8);    
			
			// Calcula cuál será el registro de inicio para construir la consulta
			$inicio=($pagina-1)*8;
			
			// Volvemos a ejecutar la sentencia pero fijando los límites.
			$sentencia .=" limit ".$inicio.", 8";
            $resultado=mysqli_query($c,$sentencia);
			//echo "<hr>$sentencia<hr>";
			// --- --- --- --- --- --- --- --- --- --- --- ---
	
	// Dibujamos una tabla HTML para mostrar los valores almacenados
	echo '<table border style="width:90%; margin-left:20px; margin-right:40px">';
	
	// Recopilar los nombres de las columnas de la tabla seleccionada
	$cabeceras=mysqli_query($c,"SHOW FIELDS FROM $tabla");
	
	// Construye la fila de cabeceras
	echo "<tr bgcolor='yellow'>";
	while ($cab=mysqli_fetch_row($cabeceras)){
		echo "<th>$cab[0]</th>";
	}

	echo "</tr>";
	
	// Recopilar las filas almacenadas en la tabla
	$resultado=mysqli_query($c,$sentencia);
	
	// Recorremos $resultado mostrando cada fila de la tabla
	while ($registro = mysqli_fetch_row($resultado)){
		
		// Iniciamos la fila
		echo "<tr>";
		
		// Iniciar un contador de columnas
		$i=0;
		
		// Recorremos y mostramos el valor de cada columna
		foreach ($registro as $fila){
			
			// Mostramos el valor de cada celda

				echo "<td> $registro[$i]</td>";
			
			
			
			// Incrementamos el contador de columnas
			$i++;
		}
		
		// Fin de la fila
		echo "</tr>";				
	}
	
		// Fin de la tabla HTML
	echo "</table>";
	
	// --- --- --- --- --- --- --- --- --- --- --- ---
	// --- Mostramos el paginador ---       
	// Calcula páginas anterior y siguiente
	echo "<div><hr>";
	if ($pagina==1){
		$anterior=1;
	}
	else{
		$anterior=$pagina-1;
	}
	if ($pagina==$numpag){
		$siguiente=$pagina;
	}
	else{
		$siguiente=$pagina+1;
	}
	
	echo "<div class='col-md-12 text-center' style='vertical-align: text-bottom;'>"; // Fin de la capa row  
	echo '<ul class="pagination justify-content-center ">';
	echo '	<li class="page-item ">';
	echo '	  <a class="page-link" href="log_productos.php?pagina='.$anterior.'">&laquo;</a>';
	echo '	</li>';
	for ($i=1;$i<=$numpag;$i++)
	{
		if($i==$pagina){
				echo '	<li class="page-item active">';
				echo '	  <a class="page-link"href="log_productos.php?pagina='.$i.'">'.$i.'</a>';
				echo '	</li>';						
			}
			else{
				echo '	<li class="page-item"><a class="page-link" href="log_productos.php?pagina='.$i.'">'.$i.'</a></li>';
			}
	}
	echo '	<li class="page-item ">';
	echo '	  <a class="page-link" href="log_productos.php?pagina='.$siguiente.'">&raquo;</a>';
	echo '	</li>';
	echo '  </ul>';
	echo "</div>";
	// --- Fin paginación ---
	// --- --- --- --- --- --- --- --- --- --- --- ---
	
	// Cerramos la conexión con la base de datos
	mysqli_close($c);
	
	?>   
</div>
<?php
	//Iniciamos código PHP
	//Cargar el marco inferior
	require_once('marcoinf.php');
	// Fin del código PHP
?>  
  
