create table if not exists utilisateur (
    utilisateur_id      INTEGER PRIMARY KEY,
    utilisateur_log     TEXT UNIQUE,
    utilisateur_mdp     TEXT,
    utilisateur_email   TEXT
);

create table if not exists tentative (
    tentative_id         TEXT PRIMARY KEY,
    compteur_echec       INTEGER NOT NULL DEFAULT 0,
    temps_blocker        INTEGER NOT NULL DEFAULT 0,
    modifier_a           INTEGER NOT NULL DEFAULT 0
);

create table if not exists roles(
    role_id     INT PRIMARY KEY,
    liblelle    TEXT UNIQUE
);

alter table roles RENAME COLUMN liblelle TO libelle;

INSERT INTO roles (role_id, libelle) VALUES
(1, 'Administrateur'),
(2, 'Gestionnaire'),
(3, 'Utilisateur')
ON CONFLICT (role_id) DO NOTHING;

update utilisateur set utilisateur_role = 1 where utilisateur_id = 5;

PRAGMA foreign_keys = ON;

-- Table des propriétaires
CREATE TABLE proprietaire (
    proprietaire_id INTEGER PRIMARY KEY AUTOINCREMENT,
    proprietaire_nom TEXT NOT NULL,
    proprietaire_adresse TEXT,
    proprietaire_telephone TEXT
);

-- Table des animaux
CREATE TABLE animal (
    animal_id INTEGER PRIMARY KEY AUTOINCREMENT,
    animal_nom TEXT NOT NULL,
    animal_categorie TEXT NOT NULL,
    proprietaire_id INTEGER NOT NULL,
    FOREIGN KEY (proprietaire_id)
        REFERENCES proprietaire(proprietaire_id)
);

-- Table des vétérinaires
CREATE TABLE veterinaire (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    veterinaire_nom TEXT NOT NULL
);

-- Table des consultations
CREATE TABLE consultation (
    consultation_id INTEGER PRIMARY KEY AUTOINCREMENT,
    consultation_date TEXT NOT NULL,
    veterinaire_id INTEGER NOT NULL,
    animal_id INTEGER NOT NULL,
    motif TEXT,
    FOREIGN KEY (veterinaire_id)
        REFERENCES veterinaire(id),
    FOREIGN KEY (animal_id)
        REFERENCES animal(animal_id)
);

-- =========================
-- 1. PROPRIETAIRES
-- =========================

INSERT INTO proprietaire (proprietaire_nom, proprietaire_adresse, proprietaire_telephone)
VALUES
('Jean Rakoto', 'Antananarivo, Analamahitsy', '034 12 345 67'),
('Marie Andria', 'Antananarivo, Ankorondrano', '032 45 678 90'),
('Paul Rabe', 'Antananarivo, Ivandry', '033 56 789 01'),
('Sarah Randria', 'Antananarivo, Ambohibao', '034 98 765 43'),
('Lucien Ranaivo', 'Antananarivo, Anosy', '038 11 223 34');


-- =========================
-- 2. ANIMAUX
-- =========================

INSERT INTO animal (animal_nom, animal_categorie, proprietaire_id)
VALUES
('Milo', 'Chien', 1),
('Luna', 'Chat', 1),
('Rex', 'Chien', 2),
('Mimi', 'Chat', 3),
('Coco', 'Perroquet', 4),
('Bella', 'Chien', 5),
('Nala', 'Chat', 2);


-- =========================
-- 3. VETERINAIRES
-- =========================

INSERT INTO veterinaire (veterinaire_nom)
VALUES
('Dr. Rakoto'),
('Dr. Randria'),
('Dr. Andria'),
('Dr. Rabe');


-- =========================
-- 4. CONSULTATIONS
-- =========================

INSERT INTO consultation
(consultation_date, veterinaire_id, animal_id, motif)
VALUES
('2026-12-01 09:00:00', 1, 1, 'Vaccination annuelle'),
('2026-12-02 10:30:00', 2, 2, 'Contrôle général'),
('2026-12-03 14:00:00', 1, 3, 'Problème digestif'),
('2026-12-04 11:15:00', 3, 4, 'Perte d’appétit'),
('2026-12-05 15:30:00', 4, 5, 'Contrôle des plumes'),
('2026-12-06 08:45:00', 2, 6, 'Boiterie'),
('2026-12-07 13:00:00', 3, 7, 'Démangeaisons'),
('2026-12-08 09:30:00', 1, 1, 'Suivi après vaccination');