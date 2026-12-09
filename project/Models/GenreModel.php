<?php
class GenreModel extends BaseModel
{
    protected $table = 'genre';

    public function create($d)
    {
        $stmt = $this->pdo->prepare("INSERT INTO genre (nama) VALUES (?)");
        $stmt->execute([$d['nama']]);
    }

    public function update($id, $d)
    {
        $stmt = $this->pdo->prepare("UPDATE genre SET nama = ? WHERE id = ?");
        $stmt->execute([$d['nama'], $id]);
    }
}
