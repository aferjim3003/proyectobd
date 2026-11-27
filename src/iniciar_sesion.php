<?php
declare(strict_types=1);

require_once __DIR__ . '/cabecera.php';

if (isset($_SESSION['user_id'])) {
    header('Location: playlists.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $username = trim((string) ($_POST['username'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');

    try {
        $statement = db()->prepare('SELECT id, username, password_hash FROM users WHERE username = :username');
        $statement->execute(['username' => $username]);
        $user = $statement->fetch();

        if ($user && password_verify($password, $user['password_hash'])) {
            session_regenerate_id(true);
            $_SESSION['user_id'] = (int) $user['id'];
            $_SESSION['username'] = $user['username'];
            header('Location: playlists.php');
            exit;
        }

        $error = 'Usuario o contrasena incorrectos.';
    } catch (PDOException $exception) {
        $error = 'No se pudo conectar con la base de datos. Comprueba que los servicios estan iniciados.';
    }
}

echo render_view('inicio_sesion.html', [
    '{{CSRF_TOKEN}}' => e(csrf_token()),
    '{{ERROR_BLOCK}}' => $error === '' ? '' : '<p class="alert" role="alert">' . e($error) . '</p>',
]);