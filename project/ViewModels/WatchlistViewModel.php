<?php
class WatchlistViewModel extends BaseViewModel
{
    private $model;
    private $anime;
    private $statusList = ['Plan to Watch', 'Watching', 'Completed', 'Dropped'];

    public function __construct(PDO $pdo)
    {
        $this->model = new WatchlistModel($pdo);
        $this->anime = new AnimeModel($pdo);
    }

    public function index()
    {
        $rows = '';
        foreach ($this->model->getAll() as $d) {
            $rows .= $this->view('watchlist_row', [
                'id'               => (int)$d['id'],
                'judul'            => $this->e($d['judul']),
                'status'           => $this->e($d['status']),
                'episode_terakhir' => (int)$d['episode_terakhir'],
                'rating'           => $d['rating'] === null ? '-' : (int)$d['rating'],
                'catatan'          => $this->e($d['catatan']),
            ]);
        }
        return $this->listPage('Watchlist', 'watchlist',
            '<th>ID</th><th>Anime</th><th>Status</th><th>Eps</th><th>Rating</th><th>Catatan</th><th>Aksi</th>', $rows);
    }

    public function form($id = null)
    {
        $d = $id ? $this->model->find($id) : [];

        $animeItems  = array_column($this->anime->getAll(), 'judul', 'id');
        $statusItems = array_combine($this->statusList, $this->statusList);

        return $this->view('watchlist_form', [
            'judul_form'       => $id ? 'Edit Watchlist' : 'Tambah Watchlist',
            'id'               => (int)$id,
            'anime_options'    => $this->options($animeItems, $d['anime_id'] ?? null),
            'status_options'   => $this->options($statusItems, $d['status'] ?? 'Plan to Watch'),
            'episode_terakhir' => $this->e($d['episode_terakhir'] ?? 0),
            'rating'           => $this->e($d['rating'] ?? ''),
            'catatan'          => $this->e($d['catatan'] ?? ''),
        ]);
    }

    public function save()
    {
        $data = [
            'anime_id'         => (int)$_POST['anime_id'],
            'status'           => $_POST['status'],
            'episode_terakhir' => (int)$_POST['episode_terakhir'],
            'rating'           => $_POST['rating'] === '' ? null : (int)$_POST['rating'],
            'catatan'          => trim($_POST['catatan']),
        ];
        $id = (int)$_POST['id'];
        $id ? $this->model->update($id, $data) : $this->model->create($data);
    }

    public function delete($id)
    {
        $this->model->delete($id);
    }
}
