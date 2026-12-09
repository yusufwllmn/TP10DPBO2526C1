<?php
class WatchlistModel extends BaseModel
{
    protected $table = 'watchlist';

    // JOIN ke anime
    public function getAll()
    {
        $sql = "SELECT w.*, a.judul
                FROM watchlist w
                JOIN anime a ON w.anime_id = a.id
                ORDER BY w.id";
        return $this->pdo->query($sql)->fetchAll();
    }

    public function create($d)
    {
        $stmt = $this->pdo->prepare(
            "INSERT INTO watchlist (anime_id, status, episode_terakhir, rating, catatan)
             VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$d['anime_id'], $d['status'], $d['episode_terakhir'], $d['rating'], $d['catatan']]);
    }

    public function update($id, $d)
    {
        $stmt = $this->pdo->prepare(
            "UPDATE watchlist SET anime_id = ?, status = ?, episode_terakhir = ?, rating = ?, catatan = ?
             WHERE id = ?");
        $stmt->execute([$d['anime_id'], $d['status'], $d['episode_terakhir'], $d['rating'], $d['catatan'], $id]);
    }
}
