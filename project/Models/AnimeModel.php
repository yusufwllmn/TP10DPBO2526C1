<?php
class AnimeModel extends BaseModel
{
    protected $table = 'anime';

    // JOIN ke studio dan genre
    public function getAll()
    {
        $sql = "SELECT a.*, s.nama AS studio, g.nama AS genre
                FROM anime a
                JOIN studio s ON a.studio_id = s.id
                JOIN genre g  ON a.genre_id = g.id
                ORDER BY a.id";
        return $this->pdo->query($sql)->fetchAll();
    }

    public function create($d)
    {
        $stmt = $this->pdo->prepare(
            "INSERT INTO anime (judul, tahun_rilis, jumlah_episode, studio_id, genre_id)
             VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$d['judul'], $d['tahun_rilis'], $d['jumlah_episode'], $d['studio_id'], $d['genre_id']]);
    }

    public function update($id, $d)
    {
        $stmt = $this->pdo->prepare(
            "UPDATE anime SET judul = ?, tahun_rilis = ?, jumlah_episode = ?, studio_id = ?, genre_id = ?
             WHERE id = ?");
        $stmt->execute([$d['judul'], $d['tahun_rilis'], $d['jumlah_episode'], $d['studio_id'], $d['genre_id'], $id]);
    }
}
