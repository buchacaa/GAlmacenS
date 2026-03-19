<?php
	require_once('marcosup.php');
	
   // Recoge la variables 
	$cifprov=$_POST['cif']; 
    $nombreprov= $_POST['nombre']; 
    //echo "<hr>$cifprov<br>$nombreprov";
?>
<!--
<nav class="navbar py-2 navbar-light text-left bg-warning" id="2" style="	background-image: linear-gradient(to bottom, rgba(0, 0, 0, 0.2), rgba(0, 0, 0, 0.8));	background-position: top left;	background-size: 100%;	background-repeat: repeat;">
  <span class="navbar-text text-left text-dark"><hr><b>Consulta modo tabla</b></span>
</nav>
-->
<div class="py-3 bg-warning" >
    <div class="container">
        <div class="row text-center">
		      <div class="text-center mx-auto col-9">
               <h2> GENERA PEDIDO DEL PROVEEDOR <?php echo strtoupper($nombreprov);?></h2>	
               <h4> Productos con stock de 10 unidades o inferior. Se piden el triple de las actuales.</h4>	
            </div>
            
            <div class="col-2">                
                <form action="CProveedores.php" method="post">
                    <p class="close">Volver...
                    <input type="image" SRC="estilos/BTNVOLVER.jpg" name="volver" height="30" ALT="volver">
                    </p> 
                </form>
            </div>
        </div>		
    </div>	
    <div class="row text-center">	
        <div class="text-center mx-auto col-10">		
            <?php
            
            // Establecemos la sentencia SQL de la Consulta a realizar
            //$sentencia="CALL GeneraPedidoProv('$nombreprov');";
            $sentencia="select * from generapedido where Proveedor='$nombreprov'";
            $resultado=mysqli_query($c,$sentencia);
            // Recoge el número de registros que ha obtenido tras ejecutar la sentencia
            $numreg=mysqli_num_rows($resultado);
            // --- --- --- --- --- --- --- --- --- --- --- ---
            // // Primera parte. Preparación paginación. 
                // Este código hay que añadirlo tras ejecutar la sentencia para saber 
                // el total de registros de la consulta y poder calcular el número de páginas
                // --- --- --- --- --- --- --- --- --- --- --- ---
                // --- --- --- Preparamos la paginación -- --- --- 
                // comprueba si viene número de página   
                /*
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
                    // Como vamos a usar 6 registros por página dividimos entre seis
                    $numpag= ceil($numreg/6);    
                
                    // Calcula cuál será el registro de inicio para construir la consulta
                    $inicio=($pagina-1)*6;
                
                    // Volvemos a ejecutar la sentencia pero fijando los límites.
                    $sentencia .=" limit ".$inicio.", 6";
                    $resultado=mysqli_query($c,$sentencia);
                    //echo "<hr>$sentencia<hr>";
            // --- --- --- --- --- --- --- --- --- --- --- ---
            */
            if ($numreg==0){
                echo "<h4 class='bg-light'><hr>En este momento NO genera pedido para el proveedor $nombreprov.<hr></h4>";
            }
            else{
            // Dibujamos una tabla HTML para mostrar los valores almacenados
            echo '<table class="table table-condensed table-striped w-50 mx-auto">';
            
            // Construye la fila de cabeceras de las columnas a mostrar
            echo "<tr class='table-info'>";
                    echo "<th>PRODUCTO</th>";
                    echo "<th>STOCK</th>";
                    echo "<th>UNIDADES A PEDIR</th>";  
                    echo "</tr>"; 
            
            // Recopilar las filas almacenadas en la tabla
            $resultado=mysqli_query($c,$sentencia);
            

            // Recorremos $resultado mostrando cada fila de la tabla
            while ($registro = mysqli_fetch_row($resultado)){                  
                // Iniciamos la fila
                echo "<tr>";                               
                    // Mostramos el valor de cada celda
                    echo "<td>$registro[0]</td>";
                    echo "<td>$registro[1]</td>";
                    echo "<td>$registro[2]</td>";
                    // Incrementamos el contador de columnas
                    //         $i++;
                // Fin de la fila
                echo "</tr>";	          
                    
            }
            
            // Fin de la tabla HTML
            echo "</table>";
            /*
            // --- --- --- --- --- --- --- --- --- --- --- ---
            // Segunda parte. Paginador.
                // Este código se añade al final de la consulta en la última sección row
                // --- --- --- --- --- --- --- --- --- --- --- ---
                // --- Mostramos el paginador ---       
                // Calcula páginas anterior y siguiente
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
                
                echo "<div class='col-md-12 text-center'>"; // Fin de la capa row  
                echo '<ul class="pagination justify-content-center ">';
                echo '	<li class="page-item ">';
                echo '	  <a class="page-link" href="CProcedimientoGeneraPedidoProveedor.php?pagina='.$anterior.'">&laquo;</a>';
                echo '	</li>';
                for ($i=1;$i<=$numpag;$i++)
                {
                    if($i==$pagina){
                            echo '	<li class="page-item active">';
                            echo '	  <a class="page-link"href="CProcedimientoGeneraPedidoProveedor.php?pagina='.$i.'">'.$i.'</a>';
                            echo '	</li>';						
                        }
                        else{
                            echo '	<li class="page-item"><a class="page-link" href="CProcedimientoGeneraPedidoProveedor.php?pagina='.$i.'">'.$i.'</a></li>';
                        }
                }
                echo '	<li class="page-item ">';
                echo '	  <a class="page-link" href="CProcedimientoGeneraPedidoProveedor.php?pagina='.$siguiente.'">&raquo;</a>';
                echo '	</li>';
                echo '  </ul>';
            // --- --- --- --- --- --- --- --- --- --- --- ---    
            // --- Fin paginación ---
            */
            } // else if numreg
            // Cerramos la conexión con la base de datos
            mysqli_close($c);
            
            ?>   	
        </div>
	</div>	
</div>

<?php
	require_once('marcoinf.php');
?>	
