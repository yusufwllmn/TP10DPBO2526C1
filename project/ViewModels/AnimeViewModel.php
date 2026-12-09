<?php
class AnimeViewModel extends BaseViewModel
{
    private $model;
    private $studio;
    private $genre;

    public function __construct(PDO $pdo)
    {
        $this->model  = new AnimeModel($pdo);
        $this->studio = new StudioModel($pdo);
        $this->genre  = new GenreModel($pdo);
    }

    public function index()
    {
        $rows = '';
        foreach ($this->model->getAll() as $d) {
            $rows .= $this->view('anime_row', [
                'id'             => (int)$d['id'],
                'judul'          => $this->e($d['judul']),
                'tahun_rilis'    => $this->e($d['tahun_rilis']),
                'jumlah_episode' => (int)$d['jumlah_episode'],
                'studio'         => $this->e($d['studio']),
                'genre'          => $this->e($d['genre']),
            ]);
        }
        return $this->listPage('Anime', 'anime',
            '<th>ID</th><th>Judul</th><th>Tahun</th><th>Eps</th><th>Studio</th><th>Genre</th><th>Aksi</th>', $rows);
    }

    public function form($id = null)
    {
        $d = $id ? $this->model->find($id) : [];

        // Dropdown FK: studio & genre
        $studioItems = array_column($this->studio->getAll(), 'nama', 'id');
        $genreItems  = array_column($this->genre->getAll(), 'nama', 'id');

        return $this->view('anime_form', [
            'judul_form'      => $id ? 'Edit Anime' : 'Tambah Anime',
            'id'              => (int)$id,
            'judul'           => $this->e($d['judul'] ?? ''),
            'tahun_rilis'     => $this->e($d['tahun_rilis'] ?? date('Y')),
            'jumlah_episode'  => $this->e($d['jumlah_episode'] ?? ''),
            'studio_options'  => $this->options($studioItems, $d['studio_id'] ?? null),
            'genre_options'   => $this->options($genreItems, $d['genre_id'] ?? null),
        ]);
    }

    public function save()
    {
        $data = [
            'judul'          => trim($_POST['judul']),
            'tahun_rilis'    => (int)$_POST['tahun_rilis'],
            'jumlah_episode' => (int)$_POST['jumlah_episode'],
            'studio_id'      => (int)$_POST['studio_id'],
            'genre_id'       => (int)$_POST['genre_id'],
        ];
        $id = (int)$_POST['id'];
        $id ? $this->model->update($id, $data) : $this->model->create($data);
    }

    public function delete($id)
    {
        $this->model->delete($id);
    }
}
