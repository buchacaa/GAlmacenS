<?php 
    // Salimos de Trastienda para buscar el marco
    require_once('marcosup.php');
?>
<div class="row bg-warning">
    <div class="col-1"></div>
    <div class="col-10">
        <h1>Alta de Proveedor</h1>
        <h4>Si quieres ser uno de nuestros proveedores completa el siguiente formulario.</h4>
    </div>
</div>
<div class="row bg-warning">
    <div class="py-auto mx-auto my-1 col-6 border bg-light">
        <form name="ficha" action="VisorAltaProveedor.php" method="POST">     
            <div>   
                CIF del Proveedor: <br>
                <input type="text" name="CIFprov" size="40" required>
            </div>  
            <div>   
                Proveedor nombre: <br>
                <input type="text" name="nombreprov" size="40" required>
            </div> 
            <div>   
                Dirección proveedor: <br>
                <input type="text" name="direccion" size="40">
            </div>  
            <div>   
                Nacionalidad del proveedor: <br>
                <input type="text" name="nacionalidad" size="40">
            </div> 
            <div>   
                Nombre del representante: <br>
                <input type="text" name="representante" size="40">
            </div>             
            <div>   
                Correo electrónico: <br>
                <input type="email" name="email" size="40">
            </div> 
            <div>   
                Teléfono del proveedor: <br>
                <input type="text" name="telefono" size="40">
            </div> 
            <br>
            <div class="form-group text-center bg-primary p-2">
                <input type="submit" value="Enviar datos"> - 
                <input type="reset" value="Borrar los datos">   
            </div>                                              
        </form>        
    </div>                
</div>
<?php
    require_once('../marcoinf.php');
?>