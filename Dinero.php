<html>
<head>
    <meta charset="UTF-8">
    <title>Aporte Recibido</title>
    <link rel="stylesheet" href="Dinero.css">
</head>
<body>

    <div class="contenedor-procesar">
        <?php
        $nombre = $_POST['nombre'];
        $categoria = $_POST['categoria'];
        $monto = $_POST['detalle'];

        if (empty($nombre) || empty($monto)) {
            
            echo "<h2>⚠️ Error en el registro</h2>";
            echo "<p>Por favor, regresa y completa todos los campos del formulario.</p>";
            
        } else {
            
            echo "<h1>¡Muchas Gracias, " . $nombre . "! ❤️</h1>";
            echo "<p>Tu aporte económico ha sido registrado con éxito.</p>";
            echo "<hr>";
            
            echo "<p><strong>Destinado a:</strong> " . $categoria . "</p>";
            echo "<p><strong>Monto Donado:</strong> " . $monto . "$</p>";
            
            echo "<hr>";
            echo "<p>¡Tu generosidad nos permite seguir adelante con esta gran labor!</p>";
        }
        ?>
        
        <br>
        <a href="index.html" id="boton" style="text-decoration: none; display: inline-block;">Volver al Inicio</a>
    </div>

</body>
</html>