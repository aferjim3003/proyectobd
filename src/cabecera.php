<?php

error_reporting(0);

date_default_timezone_set('Europe/Berlin');

define('RUTABASE', dirname(__FILE__));
define('MODO_TRABAJO', 'desarrollo');

if (MODO_TRABAJO === 'produccion') {
    error_reporting(0);
} else {
    error_reporting(E_ALL);
}

spl_autoload_register(function ($clase) {
    $ruta = RUTABASE . '/scripts/clases/';
    $fichero = $ruta . $clase . '.php';

    if (file_exists($fichero)) {
        require_once $fichero;
    } else {
        throw new Exception("La clase $clase no se ha encontrado.");
    }
});

require_once RUTABASE . '/php/autenticacion.php';
require_once RUTABASE . '/php/conexion.php';
include RUTABASE . '/aplicacion/plantilla/plantilla.php';

$conexion = new Conexion();
$autenticacion = new Autenticacion();
$acceso = $autenticacion;