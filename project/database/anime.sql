CREATE DATABASE IF NOT EXISTS anime_watchlist CHARACTER SET utf8mb4;
USE anime_watchlist;

DROP TABLE IF EXISTS watchlist;
DROP TABLE IF EXISTS anime;
DROP TABLE IF EXISTS genre;
DROP TABLE IF EXISTS studio;

CREATE TABLE studio (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    negara VARCHAR(50) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE genre (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(50) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE anime (
    id INT AUTO_INCREMENT PRIMARY KEY,
    judul VARCHAR(150) NOT NULL,
    tahun_rilis YEAR NOT NULL,
    jumlah_episode INT NOT NULL,
    studio_id INT NOT NULL,
    genre_id INT NOT NULL,
    FOREIGN KEY (studio_id) REFERENCES studio(id),
    FOREIGN KEY (genre_id)  REFERENCES genre(id)
) ENGINE=InnoDB;

CREATE TABLE watchlist (
    id INT AUTO_INCREMENT PRIMARY KEY,
    anime_id INT NOT NULL,
    status ENUM('Plan to Watch','Watching','Completed','Dropped') NOT NULL DEFAULT 'Plan to Watch',
    episode_terakhir INT NOT NULL DEFAULT 0,
    rating TINYINT NULL,
    catatan VARCHAR(255) NULL,
    FOREIGN KEY (anime_id) REFERENCES anime(id) ON DELETE CASCADE
) ENGINE=InnoDB;

INSERT INTO studio (nama, negara) VALUES
('MAPPA', 'Jepang'),
('Kyoto Animation', 'Jepang'),
('Madhouse', 'Jepang'),
('Bones', 'Jepang'),
('Ufotable', 'Jepang');

INSERT INTO genre (nama) VALUES
('Action'), ('Slice of Life'), ('Fantasy'), ('Drama'), ('Thriller');

INSERT INTO anime (judul, tahun_rilis, jumlah_episode, studio_id, genre_id) VALUES
('Jujutsu Kaisen', 2020, 24, 1, 1),
('Violet Evergarden', 2018, 13, 2, 4),
('Hyouka', 2012, 22, 2, 2),
('Death Note', 2006, 37, 3, 5),
('Fullmetal Alchemist: Brotherhood', 2009, 64, 4, 3),
('Demon Slayer', 2019, 26, 5, 1),
('Chainsaw Man', 2022, 12, 1, 1);

INSERT INTO watchlist (anime_id, status, episode_terakhir, rating, catatan) VALUES
(1, 'Completed', 24, 9, 'Animasi pertarungannya luar biasa'),
(2, 'Completed', 13, 10, 'Siapkan tisu'),
(3, 'Watching', 10, NULL, 'Santai dan enak ditonton'),
(4, 'Completed', 37, 9, 'Adu strategi Light vs L'),
(5, 'Plan to Watch', 0, NULL, 'Katanya wajib tonton'),
(7, 'Dropped', 3, 5, 'Belum cocok, mungkin nanti');
