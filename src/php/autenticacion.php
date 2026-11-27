<?php
declare(strict_types=1);

function e(string $value): string
{
    global $autenticacion;
    return $autenticacion->escapar($value);
}

function require_login(): void
{
    if (!isset($_SESSION['user_id'])) {
        global $autenticacion;
        $autenticacion->requerirInicioSesion();
    }
}

function csrf_token(): string
{
    global $autenticacion;
    return $autenticacion->obtenerTokenCsrf();
}

function verify_csrf(): void
{
    global $autenticacion;
    $autenticacion->verificarTokenCsrf();
}

function set_flash(string $message): void
{
    global $autenticacion;
    $autenticacion->guardarMensaje($message);
}

function take_flash(): ?string
{
    global $autenticacion;
    return $autenticacion->obtenerMensaje();
}