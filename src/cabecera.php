<?php
error_reporting(E_ALL);
date_default_timezone_set('Europe/Berlin');

define('RUTABASE', dirname(__FILE__));

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

require_once RUTABASE . '/php/autenticacion.php';
require_once RUTABASE . '/php/conexion.php';
require_once RUTABASE . '/aplicacion/plantilla/plantilla.php';