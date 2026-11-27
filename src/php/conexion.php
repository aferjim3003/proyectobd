<?php
declare(strict_types=1);

function db(): PDO
{
    global $conexion;
    return $conexion->obtener();
}