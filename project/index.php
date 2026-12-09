<?php
// Entry point + router
require 'config/database.php';
require 'Models/BaseModel.php';
require 'Models/StudioModel.php';
require 'Models/GenreModel.php';
require 'Models/AnimeModel.php';
require 'Models/WatchlistModel.php';
require 'ViewModels/BaseViewModel.php';
require 'ViewModels/StudioViewModel.php';
require 'ViewModels/GenreViewModel.php';
require 'ViewModels/AnimeViewModel.php';
require 'ViewModels/WatchlistViewModel.php';

$entity = $_GET['entity'] ?? 'watchlist';
$action = $_GET['action'] ?? 'index';
$id     = (int)($_GET['id'] ?? 0);

$routes = [
    'studio'    => 'StudioViewModel',
    'genre'     => 'GenreViewModel',
    'anime'     => 'AnimeViewModel',
    'watchlist' => 'WatchlistViewModel',
];
if (!isset($routes[$entity])) {
    $entity = 'watchlist';
}
$vm = new $routes[$entity]($pdo);

$message = '';
try {
    switch ($action) {
        case 'create':
            $content = $vm->form();
            break;
        case 'edit':
            $content = $vm->form($id);
            break;
        case 'save':
            $vm->save();
            header("Location: index.php?entity=$entity");
            exit;
        case 'delete':
            $vm->delete($id);
            header("Location: index.php?entity=$entity");
            exit;
        default:
            $content = $vm->index();
    }
} catch (PDOException $e) {
    // Contoh: hapus studio/genre yang masih dipakai anime (FK)
    $message = '<div class="pesan">Gagal memproses data. Data ini mungkin masih dipakai oleh data lain.</div>';
    $content = $vm->index();
}

$layout = file_get_contents('Views/layout.html');
echo strtr($layout, ['{{message}}' => $message, '{{content}}' => $content]);
