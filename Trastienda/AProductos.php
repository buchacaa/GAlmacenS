<?php 
	//Iniciamos código PHP
	//Cargar el marco superior
	require_once('marcosup.php');
	
?>
    <div class="col-10">
        <h1>Alta de Producto</h1>
    </div>

    <div class="p-2">
	    <form name="ficha" action="VisorAltaProducto.php" method="POST" enctype="multipart/form-data">		
            <!-- Login del usuario -->
            <div>	
                Nombre del producto:
                <br>
                <input type="text" name="nombreproducto" size="40">
            </div>  
            <!-- Contraseña del usuario -->
            <div>	
                Descripción del producto:
                <br>
                <input type="text" name="descripcion" size="40">
            </div> 
            <!-- Nombre completo del usuario -->
            <div>	
                Precio del producto:
                <br>
                <input type="number" name="precio" size="40">
            </div>  
            <!-- Correo electrónico del usuario -->
            <div>	
                Stock del producto: 
                <br>
                <input type="number" name="stock" size="40">
            </div> 
             <div>	
                Imagen: (Sólo admite formatos PNG o JPG. Y tamaño menor de 200Kb)        
                <br><input type="file" name="foto" size="40"> 
            </div> 
            <!-- Población -->
            <div>	
                Pais de origen del producto: 
                <br>
                <input type="text" name="pais" size="40">
            </div> 
            <!-- CIF -->
            <div>	
                CIF del proveedor: 
                <br>
                <input type="text" name="CIF" size="40">
            </div> 
            <br>


            <div class="form-group text-center bg-primary p-2">
                <INPUT TYPE="submit" VALUE="Enviar datos ">
                    - 
                <INPUT TYPE="reset"  VALUE="Borrar los datos">   
            </div>                              
		</form>        
        
        <div class="bg-primary text-light">    
            <div class="col-4">   
                
            </div>
            <div class="p-2 bg-primary text-white text-center">                
                <form action="GUsuarios.php" method="post">
                    <p>Volver...
                    <input type="image" SRC="estilos/BTNVOLVER.jpg" name="volver" height="30" ALT="volver">
                    </p> 
                </form>
            </div>
            <div class="col-4">   
                
            </div>
        </div>
    </div>                

<?php // Carga el marco inferior
	require_once('../marcoinf.php');
?>	
