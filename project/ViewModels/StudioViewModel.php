<?php
class StudioViewModel extends BaseViewModel
{
    private $model;

    public function __construct(PDO $pdo)
    {
        $this->model = new StudioModel($pdo);
    }

    public function index()
    {
        $rows = '';
        foreach ($this->model->getAll() as $d) {
            $rows .= $this->view('studio_row', [
                'id'     => (int)$d['id'],
                'nama'   => $this->e($d['nama']),
                'negara' => $this->e($d['negara']),
            ]);
        }
        return $this->listPage('Studio', 'studio',
            '<th>ID</th><th>Nama</th><th>Negara</th><th>Aksi</th>', $rows);
    }

    public function form($id = null)
    {
        $d = $id ? $this->model->find($id) : [];
        return $this->view('studio_form', [
            'judul_form' => $id ? 'Edit Studio' : 'Tambah Studio',
            'id'         => (int)$id,
            'nama'       => $this->e($d['nama'] ?? ''),
            'negara'     => $this->e($d['negara'] ?? ''),
        ]);
    }

    public function save()
    {
        $data = ['nama' => trim($_POST['nama']), 'negara' => trim($_POST['negara'])];
        $id = (int)$_POST['id'];
        $id ? $this->model->update($id, $data) : $this->model->create($data);
    }

    public function delete($id)
    {
        $this->model->delete($id);
    }
}
