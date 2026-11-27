<?php
declare(strict_types=1);

class Autenticacion
{
    public function __construct()
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }
    }

    public function escapar(string $valor): string
    {
        return htmlspecialchars($valor, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }

    public function requerirInicioSesion(): void
    {
        if (!isset($_SESSION['user_id'])) {
            header('Location: iniciar_sesion.php');
            exit;
        }
    }

    public function obtenerTokenCsrf(): string
    {
        if (!isset($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }

        return $_SESSION['csrf_token'];
    }

    public function verificarTokenCsrf(): void
    {
        $tokenEnviado = $_POST['csrf_token'] ?? '';
        $tokenSesion = $_SESSION['csrf_token'] ?? '';

        if (!is_string($tokenEnviado) || !is_string($tokenSesion) || !hash_equals($tokenSesion, $tokenEnviado)) {
            http_response_code(403);
            exit('Solicitud no valida. Vuelve a cargar la pagina e intentarlo de nuevo.');
        }
    }

    public function guardarMensaje(string $mensaje): void
    {
        $_SESSION['flash'] = $mensaje;
    }

    public function obtenerMensaje(): ?string
    {
        $mensaje = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);

        return is_string($mensaje) ? $mensaje : null;
    }
}