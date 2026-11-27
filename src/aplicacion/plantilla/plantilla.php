<?php
declare(strict_types=1);

function render_view(string $filename, array $values = []): string
{
    $path = RUTABASE . '/html/' . $filename;
    $template = file_get_contents($path);

    if ($template === false) {
        throw new RuntimeException('No se pudo leer la plantilla: ' . $filename);
    }

    return strtr($template, $values);
}

function paginaError(string $mensaje): void
{
    http_response_code(404);
    inicioCabecera('PRACTICA');
    finCabecera();
    inicioCuerpo('ERROR');
    echo '<br>' . PHP_EOL;
    echo htmlspecialchars($mensaje, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    echo '<br><br><br>' . PHP_EOL;
    echo '<a href="/index.php">Ir a la pagina principal</a>' . PHP_EOL;
    finCuerpo();
}

function inicioCabecera($titulo): void
{
    ?>
    <!DOCTYPE html>
    <html lang="es">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1">
        <title><?= htmlspecialchars((string) $titulo, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></title>
        <meta name="description" content="Gestor de playlists musicales">
        <meta name="author" content="Proyecto de musica">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" type="text/css" href="/css/estilos.css">
    <?php
}

function finCabecera(): void
{
    ?>
    </head>
    <?php
}

function inicioCuerpo($cabecera, array $barraUbi = []): void
{
    global $acceso;
    ?>
    <body>
        <div id="documento">
            <header>
                <span id="logo"><a href="/index.php">Mi Musica</a></span>
                <span id="titulo"><?= htmlspecialchars((string) $cabecera, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></span>
            </header>
            <div id="barraLogin">
                <?php if (isset($_SESSION['username'])): ?>
                    Hola, <?= htmlspecialchars((string) $_SESSION['username'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>
                    <form method="post" action="/logout.php">
                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($acceso->obtenerTokenCsrf(), ENT_QUOTES, 'UTF-8') ?>">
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

                    $texto = htmlspecialchars((string) $elemento['TEXTO'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
                    $enlace = $elemento['ENLACE'] ?? '';
                    if (is_string($enlace) && $enlace !== '') {
                        echo '<a href="' . htmlspecialchars($enlace, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '">' . $texto . '</a>';
                    } else {
                        echo $texto;
                    }

                    $primero = false;
                }
                ?>
            </div>
            <main>
    <?php
}

function finCuerpo(): void
{
    ?>
            </main>
            <footer>
                <hr width="90%">
                <div>&copy; Proyecto de musica</div>
            </footer>
        </div>
    </body>
    </html>
    <?php
}