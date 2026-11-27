<?php
function escapar($texto)
{
    return htmlspecialchars($texto, ENT_QUOTES, 'UTF-8');
}

function necesita_sesion()
{
    if (!isset($_SESSION['user_id'])) {
        header('Location: iniciar_sesion.php');
        exit;
    }
}

function crear_token()
{
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

function comprobar_token()
{
    $tokenEnviado = $_POST['csrf_token'] ?? '';
    $tokenGuardado = $_SESSION['csrf_token'] ?? '';

    if (!is_string($tokenEnviado) || !is_string($tokenGuardado) || !hash_equals($tokenGuardado, $tokenEnviado)) {
        http_response_code(403);
        exit('Solicitud no valida. Recarga la pagina e intentalo de nuevo.');
    }
}

function guardar_mensaje($mensaje)
{
    $_SESSION['flash'] = $mensaje;
}

function leer_mensaje()
{
    $mensaje = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);

    return $mensaje;
}