<html>
<head>
    <meta charset="UTF-8">
    <title>Donación Procesada - Niños</title>
    <link rel="stylesheet" href="Proceso.css">
</head>
<body>

    <div class="contenedor-procesar">
        <?php
        $nombre = $_POST['nombre'];
        $categoria = $_POST['categoria'];
        $detalle = $_POST['detalle'];
        $cantidad = $_POST['cantidad'];

        if (empty($nombre) || empty($detalle) || empty($cantidad)) {
            
            echo "<h2>⚠️ Error en el registro</h2>";
            echo "<p>Por favor, regresa y completa todos los campos del formulario.</p>";
            
        } else {
            
            echo "<h1>¡Muchas Gracias, " . $nombre . "! ❤️</h1>";
            echo "<p>Tu donación para los niños ha sido registrada con éxito.</p>";
            echo "<hr>";
             
            
            echo "<p><strong>Categoría:</strong> " . $categoria . "</p>";
            echo "<p><strong>Detalle:</strong> " . $detalle . "</p>";
            echo "<p><strong>Cantidad:</strong> " . $cantidad . " unidades</p>";
            
            echo "<hr>";
            echo "<p>¡Tu generosidad dibujará una gran sonrisa a quienes ayudas!</p>";
        }
        ?>
        
        <br>
        <a href="index.html" id="boton" style="text-decoration: none; display: inline-block;">Volver al Inicio</a>
    </div>

</body>
</html>