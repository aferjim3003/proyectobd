<?php
declare(strict_types=1);

function db(): PDO
{
    static $conexion = null;

    if ($conexion === null) {
        $host = getenv('DB_HOST') ?: 'db';
        $nombre = getenv('DB_NAME') ?: 'musica';
        $usuario = getenv('DB_USER') ?: 'app';
        $contrasena = getenv('DB_PASSWORD') ?: '';
        $cadena = "mysql:host=$host;dbname=$nombre;charset=utf8mb4";

        $conexion = new PDO($cadena, $usuario, $contrasena);
        $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $conexion->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    }

    return $conexion;
}