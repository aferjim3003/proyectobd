<?php
declare(strict_types=1);

require_once __DIR__ . '/cabecera.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Metodo no permitido.');
}

verify_csrf();
$_SESSION = [];
session_destroy();
header('Location: iniciar_sesion.php');
exit;