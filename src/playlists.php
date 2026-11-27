<?php
declare(strict_types=1);

require_once __DIR__ . '/cabecera.php';
require_login();

$connection = db();
$userId = (int) $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $action = (string) ($_POST['action'] ?? '');
    $playlistId = filter_var($_POST['playlist_id'] ?? null, FILTER_VALIDATE_INT);

    try {
        if ($action === 'create') {
            $name = trim((string) ($_POST['name'] ?? ''));
            if ($name === '' || strlen($name) > 480) {
                set_flash('Escribe un nombre de playlist de hasta 120 caracteres.');
            } else {
                $statement = $connection->prepare('INSERT INTO playlists (user_id, name) VALUES (:user_id, :name)');
                $statement->execute(['user_id' => $userId, 'name' => $name]);
                set_flash('Playlist creada.');
            }
        } elseif ($action === 'rename' && $playlistId) {
            $name = trim((string) ($_POST['name'] ?? ''));
            if ($name === '' || strlen($name) > 480) {
                set_flash('Escribe un nombre de playlist de hasta 120 caracteres.');
            } else {
                $statement = $connection->prepare('UPDATE playlists SET name = :name WHERE id = :id AND user_id = :user_id');
                $statement->execute(['name' => $name, 'id' => $playlistId, 'user_id' => $userId]);
                set_flash($statement->rowCount() > 0 ? 'Nombre actualizado.' : 'No se encontro esa playlist.');
            }
        } elseif ($action === 'delete' && $playlistId) {
            $statement = $connection->prepare('DELETE FROM playlists WHERE id = :id AND user_id = :user_id');
            $statement->execute(['id' => $playlistId, 'user_id' => $userId]);
            set_flash($statement->rowCount() > 0 ? 'Playlist eliminada.' : 'No se encontro esa playlist.');
        } elseif ($action === 'add_song' && $playlistId) {
            $songId = filter_var($_POST['song_id'] ?? null, FILTER_VALIDATE_INT);
            if ($songId) {
                $statement = $connection->prepare(
                    'INSERT IGNORE INTO playlist_songs (playlist_id, song_id)
                     SELECT p.id, s.id FROM playlists p CROSS JOIN songs s
                     WHERE p.id = :playlist_id AND p.user_id = :user_id AND s.id = :song_id'
                );
                $statement->execute(['playlist_id' => $playlistId, 'user_id' => $userId, 'song_id' => $songId]);
                set_flash($statement->rowCount() > 0 ? 'Cancion anadida.' : 'No se pudo anadir la cancion o ya estaba en la playlist.');
            }
        } elseif ($action === 'remove_song' && $playlistId) {
            $songId = filter_var($_POST['song_id'] ?? null, FILTER_VALIDATE_INT);
            if ($songId) {
                $statement = $connection->prepare(
                    'DELETE ps FROM playlist_songs ps
                     INNER JOIN playlists p ON p.id = ps.playlist_id
                     WHERE p.id = :playlist_id AND p.user_id = :user_id AND ps.song_id = :song_id'
                );
                $statement->execute(['playlist_id' => $playlistId, 'user_id' => $userId, 'song_id' => $songId]);
                set_flash($statement->rowCount() > 0 ? 'Cancion quitada de la playlist.' : 'No se encontro esa cancion en la playlist.');
            }
        } else {
            set_flash('La accion solicitada no es valida.');
        }
    } catch (PDOException $exception) {
        set_flash('No se pudo completar la operacion. Intentalo de nuevo.');
    }

    header('Location: playlists.php');
    exit;
}

$statement = $connection->prepare(
    'SELECT p.id, p.name, p.created_at, COUNT(ps.song_id) AS song_count
     FROM playlists p
     LEFT JOIN playlist_songs ps ON ps.playlist_id = p.id
     WHERE p.user_id = :user_id
     GROUP BY p.id, p.name, p.created_at
     ORDER BY p.created_at DESC, p.id DESC'
);
$statement->execute(['user_id' => $userId]);
$playlists = $statement->fetchAll();

$statement = $connection->query('SELECT id, title, artist FROM songs ORDER BY artist, title');
$songs = $statement->fetchAll();

$statement = $connection->prepare(
    'SELECT ps.playlist_id, s.id, s.title, s.artist
     FROM playlist_songs ps
     INNER JOIN playlists p ON p.id = ps.playlist_id
     INNER JOIN songs s ON s.id = ps.song_id
     WHERE p.user_id = :user_id
     ORDER BY s.artist, s.title'
);
$statement->execute(['user_id' => $userId]);
$playlistSongs = [];
foreach ($statement->fetchAll() as $song) {
    $playlistSongs[(int) $song['playlist_id']][] = $song;
}

$csrfToken = e(csrf_token());
$playlistMarkup = '';

foreach ($playlists as $playlist) {
    $playlistId = (int) $playlist['id'];
    $songMarkup = '';

    foreach ($playlistSongs[$playlistId] ?? [] as $song) {
        $songMarkup .= render_view('cancion.html', [
            '{{CSRF_TOKEN}}' => $csrfToken,
            '{{PLAYLIST_ID}}' => (string) $playlistId,
            '{{SONG_ID}}' => (string) (int) $song['id'],
            '{{SONG_TITLE}}' => e($song['title']),
            '{{SONG_ARTIST}}' => e($song['artist']),
        ]);
    }

    if ($songMarkup === '') {
        $songMarkup = '<p class="muted">Esta playlist aun no tiene canciones.</p>';
    }

    $songOptions = '';
    foreach ($songs as $song) {
        $songOptions .= '<option value="' . (int) $song['id'] . '">' . e($song['title'] . ' — ' . $song['artist']) . '</option>';
    }

    $playlistMarkup .= render_view('playlist.html', [
        '{{CSRF_TOKEN}}' => $csrfToken,
        '{{PLAYLIST_ID}}' => (string) $playlistId,
        '{{PLAYLIST_NAME}}' => e($playlist['name']),
        '{{SONG_COUNT}}' => (string) (int) $playlist['song_count'],
        '{{SONGS_HTML}}' => $songMarkup,
        '{{SONG_OPTIONS}}' => $songOptions,
    ]);
}

if ($playlistMarkup === '') {
    $playlistMarkup = '<p class="empty-state">Todavia no tienes playlists. Crea una para empezar.</p>';
} else {
    $playlistMarkup = '<section class="playlist-list" aria-label="Playlists">' . $playlistMarkup . '</section>';
}

$flashMessage = take_flash();
$flashMarkup = $flashMessage === null
    ? ''
    : '<p class="notice" role="status">' . e($flashMessage) . '</p>';

echo render_view('playlists.html', [
    '{{CSRF_TOKEN}}' => $csrfToken,
    '{{USERNAME}}' => e((string) $_SESSION['username']),
    '{{PLAYLIST_COUNT}}' => (string) count($playlists),
    '{{FLASH_BLOCK}}' => $flashMarkup,
    '{{PLAYLIST_CONTENT}}' => $playlistMarkup,
]);