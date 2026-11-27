<?php
function cargar_plantilla($nombreArchivo, $datos = [])
{
    $ruta = RUTABASE . '/html/' . $nombreArchivo;
    $plantilla = file_get_contents($ruta);

    if ($plantilla === false) {
        return '';
    }

    foreach ($datos as $buscar => $reemplazar) {
        $plantilla = str_replace($buscar, $reemplazar, $plantilla);
    }

    return $plantilla;
}

function paginaError($mensaje)
{
    header("HTTP/1.0 404 $mensaje");
    inicioCabecera('PRACTICA');
    finCabecera();
    inicioCuerpo('ERROR');
    echo "<br />\n";
    echo htmlspecialchars($mensaje, ENT_QUOTES, 'UTF-8');
    echo "<br />\n";
    echo "<br />\n";
    echo "<br />\n";
    echo "<a href='/index.php'>Ir a la pagina principal</a>\n";
    finCuerpo();
}

function inicioCabecera($titulo)
{
    ?>
    <!DOCTYPE html>
    <html lang="es">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1">
        <title><?php echo htmlspecialchars($titulo, ENT_QUOTES, 'UTF-8'); ?></title>
        <meta name="description" content="">
        <meta name="author" content="Administrador">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" type="text/css" href="/css/estilos.css">
    <?php
}

function finCabecera()
{
    ?>
    </head>
    <?php
}

function inicioCuerpo($cabecera, $barraUbi = [])
{
    ?>
    <body>
        <div id="documento">
            <header>
                <span id="logo"><a href="/"><strong>Mi Musica</strong></a></span>
                <span id="titulo"><?php echo htmlspecialchars($cabecera, ENT_QUOTES, 'UTF-8'); ?></span>
            </header>
            <div id="barraLogin">
                <?php if (isset($_SESSION['username'])): ?>
                    <?php echo 'Hola, ' . htmlspecialchars($_SESSION['username'], ENT_QUOTES, 'UTF-8'); ?>
                    <form method="post" action="/logout.php">
                        <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(crear_token(), ENT_QUOTES, 'UTF-8'); ?>">
                        <button type="submit">Cerrar sesion</button>
                    </form>
                <?php endif; ?>
            </div>
            <div id="barraMenu">
                <ul>
                    <li><a href="/index.php">Inicio</a></li>
                    <li><a href="/iniciar_sesion.php">Iniciar sesion</a></li>
                    <li><a href="/playlists.php">Mis playlists</a></li>
                </ul>
            </div>
            <div id="barraUbicacion">
                <?php
                $primero = true;
                foreach ($barraUbi as $elemento) {
                    if (!isset($elemento['TEXTO'])) {
                        continue;
                    }

                    if (!$primero) {
                        echo ' &gt;&gt; ';
                    }

                    $texto = htmlspecialchars($elemento['TEXTO'], ENT_QUOTES, 'UTF-8');
                    $enlace = $elemento['ENLACE'] ?? '';
                    if ($enlace !== '') {
                        echo '<a href="' . htmlspecialchars($enlace, ENT_QUOTES, 'UTF-8') . '">' . $texto . '</a>';
                    } else {
                        echo $texto;
                    }

                    $primero = false;
                }
                ?>
            </div>
            <div>
    <?php
}

function finCuerpo()
{
    ?>
            </div>
            <footer>
                <hr width="90%">
                <div>&copy; Proyecto de musica</div>
            </footer>
        </div>
    </body>
    </html>
    <?php
}