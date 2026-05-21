CREATE DATABASE IF NOT EXISTS omnes_event
CHARACTER SET utf8mb4
COLLATE utf8mb4_general_ci;

USE omnes_event;

DROP TABLE IF EXISTS waiting_list;
DROP TABLE IF EXISTS reservations;
DROP TABLE IF EXISTS evenements;
DROP TABLE IF EXISTS utilisateurs;

CREATE TABLE utilisateurs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100),
    prenom VARCHAR(100),
    email VARCHAR(150) UNIQUE,
    mot_de_passe VARCHAR(255),
    role VARCHAR(30) DEFAULT 'participant',
    statut VARCHAR(30) DEFAULT 'valide'
);

CREATE TABLE evenements (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titre VARCHAR(100),
    description TEXT,
    date_evenement DATE,
    lieu VARCHAR(100),
    categorie VARCHAR(50),
    association VARCHAR(100),
    capacite_max INT,
    id_organisateur INT NULL,
    affiche VARCHAR(255) NULL
);

CREATE TABLE reservations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_utilisateur INT,
    id_evenement INT,
    date_reservation DATETIME DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_reservation_utilisateur_evenement (id_utilisateur, id_evenement)
);

CREATE TABLE waiting_list (
    id INT AUTO_INCREMENT PRIMARY KEY,
    event_id INT NOT NULL,
    user_id INT NOT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    status ENUM('waiting', 'promoted', 'cancelled') NOT NULL DEFAULT 'waiting',
    promoted_at DATETIME NULL,
    UNIQUE KEY unique_waiting_event_user (event_id, user_id),
    KEY index_waiting_next (event_id, status, created_at, id),
    CONSTRAINT fk_waiting_event
        FOREIGN KEY (event_id) REFERENCES evenements(id)
        ON DELETE CASCADE,
    CONSTRAINT fk_waiting_user
        FOREIGN KEY (user_id) REFERENCES utilisateurs(id)
        ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO utilisateurs (nom, prenom, email, mot_de_passe, role, statut) VALUES
('Admin', 'Alice', 'admin@omnes.fr', '$2y$10$LF623xhWqNGZdNWkdBaSVebEEZedRHDvCAzruJjQOBiiYvIcyga4e', 'administrateur', 'valide'),
('Organisateur', 'Olivier', 'orga@omnes.fr', '$2y$10$uIk1i1VJLUjX0Tgkv/k8P.TJkZ8GCqGMVXdpdRFpZjS2CaHXi/6N6', 'organisateur', 'valide'),
('Participant', 'Paul', 'user@omnes.fr', '$2y$10$LBCS1rWBZej.agw3oz4OfOALgwl03gBWshW3a6HHn9nY4y0oHVILe', 'participant', 'valide');

INSERT INTO evenements (titre, description, date_evenement, lieu, categorie, association, capacite_max, id_organisateur, affiche) VALUES
('Soirée de rentrée', 'Une soirée pour rencontrer les étudiants et découvrir les associations du campus.', '2026-09-15', 'Salle polyvalente Omnes', 'Soirée', 'BDE Omnes', 120, 2, NULL),
('Tournoi de football', 'Tournoi amical ouvert à tous les étudiants, par équipes de cinq joueurs.', '2026-10-03', 'Terrain de sport', 'Sport', 'BDS Omnes', 60, 2, NULL),
('Projection cinéma', 'Projection suivie d’un échange entre étudiants autour du film.', '2026-10-18', 'Amphithéâtre A', 'Culture', 'Omnes Ciné', 90, 2, NULL);

INSERT INTO reservations (id_utilisateur, id_evenement) VALUES
(3, 1),
(3, 2);
