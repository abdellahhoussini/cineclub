SET NAMES utf8mb4;

CREATE DATABASE IF NOT EXISTS cineclub_php
    CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE cineclub_php;

DROP TABLE IF EXISTS seances;
DROP TABLE IF EXISTS films;
DROP TABLE IF EXISTS utilisateurs;

CREATE TABLE films (
    id                INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    titre             VARCHAR(150) NOT NULL,
    image             VARCHAR(200) NOT NULL DEFAULT '',
    realisateur       VARCHAR(100) NOT NULL,
    genre             VARCHAR(100) NOT NULL,
    duree_en_minutes  SMALLINT UNSIGNED NOT NULL,
    est_nouveau       TINYINT(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE seances (
    id           INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    id_film      INT UNSIGNED NOT NULL,
    date_seance  DATE NOT NULL,
    heure        TIME NOT NULL,
    CONSTRAINT fk_seances_film FOREIGN KEY (id_film)
        REFERENCES films (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE utilisateurs (
    id                INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nom               VARCHAR(50) NOT NULL,
    email             VARCHAR(150) NOT NULL UNIQUE,
    mot_de_passe      VARCHAR(255) NOT NULL,
    role              ENUM('membre', 'admin') NOT NULL DEFAULT 'membre',
    date_inscription  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO films (id, titre, image, realisateur, genre, duree_en_minutes, est_nouveau) VALUES
    (1,  'Inception',                  'images/inception.jpg',                 'C. Nolan',                    'Science-fiction',        148, 0),
    (2,  'Intouchables',               'images/intouchables.jpg',              'O. Nakache et É. Toledano',   'Comédie',                112, 0),
    (3,  'Adam',                       'images/adam.jpg',                      'M. Touzani',                  'Drame',                   98, 1),
    (4,  'Parasite',                   'images/parasite.jpg',                  'Bong Joon-ho',                'Thriller',               132, 0),
    (5,  'Interstellar',               'images/interstellar.jpg',              'C. Nolan',                    'Science-fiction',        169, 1),
    (6,  'Violent Night 2',            'images/violent night 2.jpg',           'T. Wirkola',                  'Action, Comédie',        110, 1),
    (7,  'Behemoth!',                  'images/behemoth!.jpg',                 'T. Gilroy',                   'Drame, Musique',         127, 1),
    (8,  'Spider-Man: Brand New Day',  'images/SpiderMan Brand New Day.jpg',   'D. D. Cretton',               'Action, Aventure',       150, 1),
    (9,  'Focker-in-Law',              'images/Focker-in-Law .jpg',            'J. Hamburg',                  'Comédie',                105, 1),
    (10, 'Disney''s Hexed',            'images/Disney''s Hexed.jpg',           'F. Veerasunthorn et J. Hand', 'Animation, Fantastique', 103, 1),
    (11, 'Avengers: Doomsday',         'images/Avengers Doomsday.jpg',         'A. et J. Russo',              'Action, Science-fiction',151, 1),
    (12, 'Dune: Part Three',           'images/dune part three.jpg',           'D. Villeneuve',               'Science-fiction',        151, 1);

INSERT INTO seances (id, id_film, date_seance, heure) VALUES
    (1,  1,  '2026-12-12', '18:00'),
    (2,  1,  '2026-12-13', '20:30'),
    (3,  2,  '2026-12-12', '20:30'),
    (4,  2,  '2026-12-14', '18:00'),
    (5,  3,  '2026-12-15', '19:00'),
    (6,  4,  '2026-12-16', '20:00'),
    (7,  5,  '2026-12-17', '18:30'),
    (8,  5,  '2026-12-19', '20:30'),
    (9,  6,  '2026-12-13', '18:00'),
    (10, 6,  '2026-12-14', '20:30'),
    (11, 7,  '2026-12-15', '16:30'),
    (12, 7,  '2026-12-16', '17:00'),
    (13, 8,  '2026-12-14', '15:00'),
    (14, 8,  '2026-12-17', '15:00'),
    (15, 9,  '2026-12-12', '15:30'),
    (16, 9,  '2026-12-19', '14:00'),
    (17, 10, '2026-12-13', '14:00'),
    (18, 10, '2026-12-20', '14:00'),
    (19, 11, '2026-12-18', '17:30'),
    (20, 11, '2026-12-20', '17:00'),
    (21, 12, '2026-12-18', '20:30'),
    (22, 12, '2026-12-19', '16:00');

INSERT INTO utilisateurs (nom, email, mot_de_passe, role) VALUES
    ('Administrateur', 'admin@cineclub.ma',
     '$2y$10$c4Lge391DhLBBRMjPIG1qO3LsPitpgUFMqL2Cw6uJMhWjuA5Ii2fe', 'admin'),
    ('Membre test', 'membre@cineclub.ma',
     '$2y$10$srteOT4h3LxwylxkVLPyC.9.m8nm1KIKfojrJ5KPtN5.ff.ujysyO', 'membre');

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
