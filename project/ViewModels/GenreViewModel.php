<?php
class GenreViewModel extends BaseViewModel
{
    private $model;

    public function __construct(PDO $pdo)
    {
        $this->model = new GenreModel($pdo);
    }

    public function index()
    {
        $rows = '';
        foreach ($this->model->getAll() as $d) {
            $rows .= $this->view('genre_row', [
                'id'   => (int)$d['id'],
                'nama' => $this->e($d['nama']),
            ]);
        }
        return $this->listPage('Genre', 'genre',
            '<th>ID</th><th>Nama</th><th>Aksi</th>', $rows);
    }

    public function form($id = null)
    {
        $d = $id ? $this->model->find($id) : [];
        return $this->view('genre_form', [
            'judul_form' => $id ? 'Edit Genre' : 'Tambah Genre',
            'id'         => (int)$id,
            'nama'       => $this->e($d['nama'] ?? ''),
        ]);
    }

    public function save()
    {
        $data = ['nama' => trim($_POST['nama'])];
        $id = (int)$_POST['id'];
        $id ? $this->model->update($id, $data) : $this->model->create($data);
    }

    public function delete($id)
    {
        $this->model->delete($id);
    }
}
