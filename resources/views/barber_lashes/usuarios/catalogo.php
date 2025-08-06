<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catalogo</title>
    <link rel="stylesheet" href="Vista/css/catalogo_Estilo/ccatalogo.css">
</head>

<body>

    <header>
        <h1>Catalogo Barber Lashes</h1>
        <nav>
            <a href="index.php?accion=iniciarSecion">Iniciar Secion</a>
            <!-- <a href="index.php?accion=verPedidos">Pedidos</a>
            <a href="index.php?accion=graficas">Graficas</a>
            <a href="index.php?accion=cerrarSesion">Cerrar Sesion</a> -->
        </nav>
    </header>

    <div class="contenedor">

        <!-- hombres -->

        <div class="hombres">
            <h3>Catalogo de hombres</h3>
            <?php while ($fila = $result->fetch_object()) { ?>
                <div id="mostrar">
                    <h2> <?php echo $fila->NOM_SERVICIO; ?> </h2>
                    <div class="contenido">
                        <p><?php echo $fila->DES_SERVICIO; ?></p>
                        <h4><?php echo $fila->COST_SERVICIO; ?></h4>
                    </div>
                </div>

            <?php } ?>

        </div>

        <!-- mujeres -->

        <div class="mujeres">
            <h3>Catalogo de mujeres</h3>
            <?php while ($fila2 = $result_mujer->fetch_object()) { ?>
                <div id="mostrar">
                    <h2> <?php echo $fila2->NOM_SERVICIO; ?> </h2>
                    <div class="contenido">
                        <p><?php echo $fila2->DES_SERVICIO; ?></p>
                        <h4><?php echo $fila2->COST_SERVICIO; ?></h4>
                    </div>
                </div>
            <?php } ?>
        </div>


    </div>


    <div class="qr">
        <h4>Escanea para ir al catálogo</h4>
        <img src="Vista/imagenes/imgQR/qr.png" alt="Código QR" />
    </div>
    </div>

    

</body>

</html>