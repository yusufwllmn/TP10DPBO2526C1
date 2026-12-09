<?php
class StudioModel extends BaseModel
{
    protected $table = 'studio';

    public function create($d)
    {
        $stmt = $this->pdo->prepare("INSERT INTO studio (nama, negara) VALUES (?, ?)");
        $stmt->execute([$d['nama'], $d['negara']]);
    }

    public function update($id, $d)
    {
        $stmt = $this->pdo->prepare("UPDATE studio SET nama = ?, negara = ? WHERE id = ?");
        $stmt->execute([$d['nama'], $d['negara'], $id]);
    }
}
