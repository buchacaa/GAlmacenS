<?php
	require_once('marcosup.php');
	
?>

<div class="py-3 bg-warning" >
    <div class="container">
        <div class="row text-center">
		      <div class="text-center mx-auto col-10">
               <h2> GENERA PEDIDO DE CADA PROVEEDOR</h2>	
               <h4> Productos con stock de 10 unidades o inferior. Se piden el triple de las actuales.</h4>	
            
                    <form method="post" action="Trastienda/EXPORTASQL.PHP">
                        <input type="hidden" name="CONSULTA" value="select * from pedidocompleto;">
                        <input type="hidden" name="TITULO" value="pedidocompleto">
                        
                        <button type="submit" name="exportar" class="btn btn-success btn-lg shadow border-2">
                            <span class="me-2"></span> EXPORTAR A CSV
                        </button>
                    </form>
                </div>
            </div>
		   </div>		
		</div>	
		<div class="row text-center">	
			<div class="text-center mx-auto col-10">		
               <?php
               
               // Seleccionamos la tabla con la que vamos a trabajar
               $tabla="proveedores";// Escribir entre comillas el nombre de la tabla a listar
               
               // Establecemos la sentencia SQL de la Consulta a realizar
               $sentencia="select * from $tabla order by 2";
               
               
               // Dibujamos una tabla HTML para mostrar los valores almacenados
               echo '<table class="table table-condensed w-75 mx-auto">';
               
               // Recopilar los nombres de las columnas de la tabla seleccionada
               $cabeceras=mysqli_query($c,"SHOW FIELDS FROM $tabla");
               
               // Construye la fila de cabeceras de las columnas a mostrar
               echo "<tr class='table-info'>";
                     echo "<th>CIF</th>";
                     echo "<th>NOMBRE</th>";
                     echo "<th>EMAIL</th>";                     
                     echo "<th>TELÉFONO</th>";
                     echo "<th>PEDIDO</th>";
                     echo "</tr>"; 
               
               // Recopilar las filas almacenadas en la tabla
               $resultado=mysqli_query($c,$sentencia);
               // --- --- --- --- --- --- --- --- --- --- --- ---
               // // Primera parte. Preparación paginación. 
                    // Este código hay que añadirlo tras ejecutar la sentencia para saber 
                    // el total de registros de la consulta y poder calcular el número de páginas
                    // --- --- --- --- --- --- --- --- --- --- --- ---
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
                        // Como vamos a usar 6 registros por página dividimos entre seis
                        $numpag= ceil($numreg/6);    
                    
                        // Calcula cuál será el registro de inicio para construir la consulta
                        $inicio=($pagina-1)*6;
                    
                        // Volvemos a ejecutar la sentencia pero fijando los límites.
                        $sentencia .=" limit ".$inicio.", 6";
                        $resultado=mysqli_query($c,$sentencia);
                        //echo "<hr>$sentencia<hr>";
			    // --- --- --- --- --- --- --- --- --- --- --- ---

               // Recorremos $resultado mostrando cada fila de la tabla
               while ($registro = mysqli_fetch_row($resultado)){                  
                  // Iniciamos la fila
                  echo "<tr>";                               
                     // Mostramos el valor de cada celda
                     echo "<td>$registro[0]</td>";
                     $Prov=$registro[1];
                     echo "<td>$registro[1]</td>";
                     echo "<td>$registro[5]</td>";
                     echo "<td>$registro[6]</td>";
                     // Incrementamos el contador de columnas
                     //         $i++;
                     echo '<td>';
                     echo '<button class="btn btn-warning btn-sm" type="button" data-bs-toggle="collapse" data-bs-target="#pedidos'.$registro[0].'">';
                     echo "Generar pedido para $Prov";
                     echo '</button>';
                     echo '</td>';
                  // Fin de la fila
                  echo "</tr>";	
                  
                  // Para cada registro una fila colapsable que inicialmente estará oculta                  
                  // Fila colapsable (inicialmente oculta) 
                  echo '<tr class="collapse table-warning" id="pedidos'.$registro[0].'">';
                  echo '<td colspan="5">';
                            echo " <h4>Productos de $Prov con stock de 10 o inferior</h4>";
                            // Consulta todos los productos de ese pais
                            //$genpedprov="CALL GeneraPedidoProv('$Prov');";
                            $genpedprov="SELECT nombreproducto as PRODUCTO, stock as STOCK, stock * 3 as 'UNIDADES A PEDIR' from productos, proveedores where (nombreprov='$Prov') and (stock <=10) and (CIFprov=CIF) order by STOCK; ";
                            //echo $genpedprov;
                            $R=mysqli_query($c,$genpedprov);
                            // Comprueba si hay pedidos para ese proveedor
                            
                            $numR=mysqli_num_rows($R);
                            //echo "NumR = $numR";
                            if ($numR==0)
                            {
                            echo "<br>El proveedor $registro[1] no genera pedido en este momento.";
                            }
                            else{
                                    // Dibujamos una tabla HTML para mostrar los valores almacenados
                                    echo '<table class="table table-condensed table-success table-striped w-90 mx-auto">';
                                                
                                    // Construye la fila de cabeceras
                                    echo "<tr class='table-dark'>";
                                        echo "<th scope='col'>PRODUCTO</th>";                  
                                        echo "<th scope='col'>STOCK</th>";
                                        echo "<th scope='col'>UNIDADES A PEDIR</th>";
                                    echo "</tr>";
                                    echo "<tr>";
                                    // Recorremos $resultado mostrando cada fila de la tabla
                                    while ($regis = mysqli_fetch_row($R)){
                                        $K=0;
                                        foreach ($regis as $fila){
                                            echo "<td>";
                                            echo "$regis[$K]";
                                            
                                            // Si incluimos la imagen en el procedimiento...
                                            //if ($K == 0) 
                                            //    echo "<img src='imagenes/$reg[4]' height='50px'><br>$reg[$K]";
                                            //else
                                            //    echo "$reg[$K]";
                                            //   
                                            echo "</td>"; 
                                            $K++;
                                        }
                                    // Cerramos la segunda tabla                  
                                    echo '</tr>';
                                    }
                                    echo '</table>';
                                }
                  echo '</td>';
                  echo '</tr>';	
                  // Fin fila colapsable del registro		
               }
               
               // Fin de la tabla HTML
               echo "</table>";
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
                    echo '	  <a class="page-link" href="GeneraPedidos.php?pagina='.$anterior.'">&laquo;</a>';
                    echo '	</li>';
                    for ($i=1;$i<=$numpag;$i++)
                    {
                        if($i==$pagina){
                                echo '	<li class="page-item active">';
                                echo '	  <a class="page-link"href="GeneraPedidos.php?pagina='.$i.'">'.$i.'</a>';
                                echo '	</li>';						
                            }
                            else{
                                echo '	<li class="page-item"><a class="page-link" href="GeneraPedidos.php?pagina='.$i.'">'.$i.'</a></li>';
                            }
                    }
                    echo '	<li class="page-item ">';
                    echo '	  <a class="page-link" href="GeneraPedidos.php?pagina='.$siguiente.'">&raquo;</a>';
                    echo '	</li>';
                    echo '  </ul>';
                // --- --- --- --- --- --- --- --- --- --- --- ---    
                // --- Fin paginación ---
                // Cerramos la conexión con la base de datos
                mysqli_close($c);
               
                ?>   	
            </div>
		</div>		
	</div>
</div>

<?php
	require_once('marcoinf.php');
?>	
