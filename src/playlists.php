<?php
require_once __DIR__ . '/cabecera.php';
necesita_sesion();

$conexion = db();
$idUsuario = (int) $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    comprobar_token();
    $accion = $_POST['accion'] ?? '';
    $idPlaylist = filter_var($_POST['id_lista'] ?? null, FILTER_VALIDATE_INT);

    try {
        if ($accion === 'crear') {
            $nombre = trim($_POST['nombre'] ?? '');
            if ($nombre === '' || strlen($nombre) > 480) {
                guardar_mensaje('Escribe un nombre de playlist de hasta 120 caracteres.');
            } else {
                $consulta = $conexion->prepare('INSERT INTO playlists (user_id, name) VALUES (:user_id, :name)');
                $consulta->execute(['user_id' => $idUsuario, 'name' => $nombre]);
                guardar_mensaje('Playlist creada.');
            }
        } elseif ($accion === 'renombrar' && $idPlaylist) {
            $nombre = trim($_POST['nombre'] ?? '');
            if ($nombre === '' || strlen($nombre) > 480) {
                guardar_mensaje('Escribe un nombre de playlist de hasta 120 caracteres.');
            } else {
                $consulta = $conexion->prepare('UPDATE playlists SET name = :name WHERE id = :id AND user_id = :user_id');
                $consulta->execute(['name' => $nombre, 'id' => $idPlaylist, 'user_id' => $idUsuario]);
                guardar_mensaje($consulta->rowCount() > 0 ? 'Nombre actualizado.' : 'No se encontro esa playlist.');
            }
        } elseif ($accion === 'eliminar' && $idPlaylist) {
            $consulta = $conexion->prepare('DELETE FROM playlists WHERE id = :id AND user_id = :user_id');
            $consulta->execute(['id' => $idPlaylist, 'user_id' => $idUsuario]);
            guardar_mensaje($consulta->rowCount() > 0 ? 'Playlist eliminada.' : 'No se encontro esa playlist.');
        } elseif ($accion === 'agregar_cancion' && $idPlaylist) {
            $idCancion = filter_var($_POST['id_cancion'] ?? null, FILTER_VALIDATE_INT);
            if ($idCancion) {
                $consulta = $conexion->prepare(
                    'INSERT IGNORE INTO playlist_songs (playlist_id, song_id)
                     SELECT p.id, s.id FROM playlists p CROSS JOIN songs s
                     WHERE p.id = :playlist_id AND p.user_id = :user_id AND s.id = :song_id'
                );
                $consulta->execute(['playlist_id' => $idPlaylist, 'user_id' => $idUsuario, 'song_id' => $idCancion]);
                guardar_mensaje($consulta->rowCount() > 0 ? 'Cancion anadida.' : 'No se pudo anadir la cancion o ya estaba en la playlist.');
            }
        } elseif ($accion === 'quitar_cancion' && $idPlaylist) {
            $idCancion = filter_var($_POST['id_cancion'] ?? null, FILTER_VALIDATE_INT);
            if ($idCancion) {
                $consulta = $conexion->prepare(
                    'DELETE ps FROM playlist_songs ps
                     INNER JOIN playlists p ON p.id = ps.playlist_id
                     WHERE p.id = :playlist_id AND p.user_id = :user_id AND ps.song_id = :song_id'
                );
                $consulta->execute(['playlist_id' => $idPlaylist, 'user_id' => $idUsuario, 'song_id' => $idCancion]);
                guardar_mensaje($consulta->rowCount() > 0 ? 'Cancion quitada de la playlist.' : 'No se encontro esa cancion en la playlist.');
            }
        } else {
            guardar_mensaje('La accion solicitada no es valida.');
        }
    } catch (PDOException $exception) {
        guardar_mensaje('No se pudo completar la operacion. Intentalo de nuevo.');
    }

    header('Location: playlists.php');
    exit;
}

$consulta = $conexion->prepare(
    'SELECT p.id, p.name, p.created_at, COUNT(ps.song_id) AS song_count
     FROM playlists p
     LEFT JOIN playlist_songs ps ON ps.playlist_id = p.id
     WHERE p.user_id = :user_id
     GROUP BY p.id, p.name, p.created_at
     ORDER BY p.created_at DESC, p.id DESC'
);
$consulta->execute(['user_id' => $idUsuario]);
$listas = $consulta->fetchAll();

$consulta = $conexion->query('SELECT id, title, artist FROM songs ORDER BY artist, title');
$canciones = $consulta->fetchAll();

$consulta = $conexion->prepare(
    'SELECT ps.playlist_id, s.id, s.title, s.artist
     FROM playlist_songs ps
     INNER JOIN playlists p ON p.id = ps.playlist_id
     INNER JOIN songs s ON s.id = ps.song_id
     WHERE p.user_id = :user_id
     ORDER BY s.artist, s.title'
);
$consulta->execute(['user_id' => $idUsuario]);
$cancionesPlaylist = [];
foreach ($consulta->fetchAll() as $cancion) {
    $cancionesPlaylist[(int) $cancion['playlist_id']][] = $cancion;
}

$token = escapar(crear_token());
$htmlListas = '';

foreach ($listas as $lista) {
    $idPlaylist = (int) $lista['id'];
    $htmlCanciones = '';

    foreach ($cancionesPlaylist[$idPlaylist] ?? [] as $cancion) {
        $htmlCanciones .= cargar_plantilla('cancion.html', [
            '{{TOKEN}}' => $token,
            '{{ID_LISTA}}' => (string) $idPlaylist,
            '{{ID_CANCION}}' => (string) (int) $cancion['id'],
            '{{TITULO_CANCION}}' => escapar($cancion['title']),
            '{{ARTISTA_CANCION}}' => escapar($cancion['artist']),
        ]);
    }

    if ($htmlCanciones === '') {
        $htmlCanciones = '<p class="muted">Esta playlist aun no tiene canciones.</p>';
    }

    $opcionesCanciones = '';
    foreach ($canciones as $cancion) {
        $opcionesCanciones .= '<option value="' . (int) $cancion['id'] . '">' . escapar($cancion['title'] . ' — ' . $cancion['artist']) . '</option>';
    }

    $htmlListas .= cargar_plantilla('playlist.html', [
        '{{TOKEN}}' => $token,
        '{{ID_LISTA}}' => (string) $idPlaylist,
        '{{NOMBRE_LISTA}}' => escapar($lista['name']),
        '{{NUM_CANCIONES}}' => (string) (int) $lista['song_count'],
        '{{HTML_CANCIONES}}' => $htmlCanciones,
        '{{OPCIONES_CANCIONES}}' => $opcionesCanciones,
    ]);
}

if ($htmlListas === '') {
    $htmlListas = '<p class="empty-state">Todavia no tienes playlists. Crea una para empezar.</p>';
} else {
    $htmlListas = '<section class="playlist-list" aria-label="Playlists">' . $htmlListas . '</section>';
}

$mensaje = leer_mensaje();
$htmlMensaje = $mensaje === null
    ? ''
    : '<p class="notice" role="status">' . escapar($mensaje) . '</p>';

$barra = [
    ['TEXTO' => 'Inicio', 'ENLACE' => '/index.php'],
    ['TEXTO' => 'Mis playlists'],
];

inicioCabecera('Mi Musica');
finCabecera();
inicioCuerpo('Mis playlists', $barra);
echo cargar_plantilla('playlists.html', [
    '{{TOKEN}}' => $token,
    '{{NUM_LISTAS}}' => (string) count($listas),
    '{{MENSAJE}}' => $htmlMensaje,
    '{{LISTAS}}' => $htmlListas,
]);
finCuerpo();