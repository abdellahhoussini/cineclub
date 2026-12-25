SET NAMES utf8mb4;
USE cineclub_php;

CREATE TABLE IF NOT EXISTS reservations (
    id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    id_seance     INT UNSIGNED NOT NULL,
    numero_place  TINYINT UNSIGNED NOT NULL,
    nom           VARCHAR(80) NOT NULL,
    reserve_le    DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY place_unique (id_seance, numero_place),
    CONSTRAINT fk_reservations_seance FOREIGN KEY (id_seance)
        REFERENCES seances (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO reservations (id_seance, numero_place, nom, reserve_le) VALUES
    (1, 2, 'yahya', '2026-12-11 10:19'),
    (1, 32, 'yahya', '2026-12-11 10:19'),
    (1, 12, 'abdellah', '2026-12-11 10:48'),
    (1, 14, 'yahya', '2026-12-22 17:39'),
    (3, 27, 'the goat', '2026-12-11 10:52'),
    (5, 34, 'hi', '2026-12-11 10:58'),
    (2, 1, 'yahya', '2026-12-18 14:43'),
    (2, 12, 'yahya', '2026-12-18 14:43');
