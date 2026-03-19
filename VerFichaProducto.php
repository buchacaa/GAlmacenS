<?php
    // Inserta el marco superior 
	require_once('marcosup.php');
	// Recoge la variables 
	$idproducto=$_POST['id'];  
	$producto=$_POST['nombre']; 
?> 
<!--
<nav class="navbar py-2 navbar-light text-left bg-warning" id="2" style="	background-image: linear-gradient(to bottom, rgba(0, 0, 0, 0.2), rgba(0, 0, 0, 0.8));	background-position: top left;	background-size: 100%;	background-repeat: repeat;">
  <span class="navbar-text text-left text-dark"><hr><b>Consulta modo contenedores</b></span>
</nav>
-->     
 	<div class="py-3 bg-warning">
        <div class="container">
			<div class="row">
				<div class="col-md-12">
					<h2 class="text-center">FICHA de <?php echo $producto; ?></h2>
				</div>	
			</div>		
			<div class="row">
				<?php

					// Seleccionamos la tabla con la que vamos a trabajar
					$tabla="productos";// Escribir entre comillas el nombre de la tabla a listar
					
					// Establecemos la sentencia SQL de la Consulta a realizar
					$sentencia="select * from $tabla where id_producto=$idproducto";
					
					// Recopilar las filas almacenadas en la tabla
					$resultado=mysqli_query($c,$sentencia);
					
					// Recorremos $resultado mostrando cada fila de la tabla
					while ($registro = mysqli_fetch_row($resultado)){
						// Construimos la entrada para cada fila de la tabla
						echo '<div class="rounded py-auto mx-auto my-1 col-8 border bg-light border-primary">';
							echo "<p>Producto: <strong>$registro[1]</strong></p>";
                            echo "<h6>$registro[2]</h6>";
							echo "<h6>Precio: $registro[3]</h6>";
							echo "<h6>Stock: $registro[4]</h6>";
                            echo "<p style='text-align:center'>";
                            echo "<img src='imagenes/$registro[5]' class='col-8'>";					
                            echo'</p>';							
						echo '</div>';
					}
					
				// Cerramos la conexión con la base de datos
				mysqli_close($c);			
				?>
			</div>
        </div>
    </div>
<?php
    // Inserta el marco inferior 
	require_once('marcoinf.php');
?>
