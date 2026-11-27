<?php
include_once dirname(__FILE__) . '/cabecera.php';

$barra = [
    [
        'TEXTO' => 'Inicio',
        'ENLACE' => '/index.php',
        'ADICIONAL' => '>>',
    ],
    [
        'TEXTO' => 'Iniciar sesion',
        'ENLACE' => '/iniciar_sesion.php',
    ],
    [
        'TEXTO' => 'Mis playlists',
        'ENLACE' => '/playlists.php',
    ],
];

inicioCabecera('Mi Musica');
cabecera();
finCabecera();
inicioCuerpo('Gestor de playlists', $barra);
cuerpo();
finCuerpo();

function cabecera(): void
{
    ?>
    <meta name="application-name" content="Mi Musica">
    <?php
}

function cuerpo(): void
{
    ?>
    <p>Organiza tus canciones creando playlists personales.</p>
    <ul>
        <li><a href="/iniciar_sesion.php">Iniciar sesion</a></li>
        <li><a href="/playlists.php">Ir a mis playlists</a></li>
    </ul>
    <?php
}
