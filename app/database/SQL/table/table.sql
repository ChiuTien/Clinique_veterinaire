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
