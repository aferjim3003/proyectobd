<?php
require_once __DIR__ . '/cabecera.php';

if (isset($_SESSION['user_id'])) {
    header('Location: playlists.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    comprobar_token();
    $usuario = trim($_POST['usuario'] ?? '');
    $contrasena = $_POST['contrasena'] ?? '';

    try {
        $consulta = db()->prepare('SELECT id, username, password_hash FROM users WHERE username = :username');
        $consulta->execute(['username' => $usuario]);
        $usuarioEncontrado = $consulta->fetch();

        if ($usuarioEncontrado && password_verify($contrasena, $usuarioEncontrado['password_hash'])) {
            session_regenerate_id(true);
            $_SESSION['user_id'] = (int) $usuarioEncontrado['id'];
            $_SESSION['username'] = $usuarioEncontrado['username'];
            header('Location: playlists.php');
            exit;
        }

        $error = 'Usuario o contrasena incorrectos.';
    } catch (PDOException $exception) {
        $error = 'No se pudo conectar con la base de datos. Comprueba que los servicios estan iniciados.';
    }
}

$barra = [
    ['TEXTO' => 'Inicio', 'ENLACE' => '/index.php'],
    ['TEXTO' => 'Iniciar sesion'],
];

inicioCabecera('Mi Musica');
finCabecera();
inicioCuerpo('Iniciar sesion', $barra);
echo cargar_plantilla('inicio_sesion.html', [
    '{{TOKEN}}' => escapar(crear_token()),
    '{{ERROR}}' => $error === '' ? '' : '<p class="alert" role="alert">' . escapar($error) . '</p>',
]);
finCuerpo();