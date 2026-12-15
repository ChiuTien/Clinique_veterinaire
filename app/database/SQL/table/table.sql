PRAGMA foreign_keys = ON;

CREATE TABLE IF NOT EXISTS roles (
    role_id INTEGER PRIMARY KEY,
    libelle TEXT NOT NULL UNIQUE
);

INSERT OR IGNORE INTO roles (role_id, libelle) VALUES
    (1, 'Administrateur'),
    (2, 'Gestionnaire'),
    (3, 'Utilisateur');

CREATE TABLE IF NOT EXISTS utilisateur (
    utilisateur_id INTEGER PRIMARY KEY AUTOINCREMENT,
    utilisateur_log TEXT NOT NULL UNIQUE,
    utilisateur_mdp TEXT NOT NULL,
    utilisateur_email TEXT NOT NULL,
    utilisateur_role INTEGER NOT NULL DEFAULT 3 REFERENCES roles(role_id)
);

CREATE TABLE IF NOT EXISTS tentative (
    tentative_id TEXT PRIMARY KEY,
    compteur_echec INTEGER NOT NULL DEFAULT 0,
    temps_blocker INTEGER NOT NULL DEFAULT 0,
    modifier_a INTEGER NOT NULL DEFAULT 0
);

CREATE TABLE IF NOT EXISTS proprietaire (
    proprietaire_id INTEGER PRIMARY KEY AUTOINCREMENT,
    proprietaire_nom TEXT NOT NULL,
    proprietaire_adresse TEXT,
    proprietaire_telephone TEXT,
    utilisateur_id INTEGER UNIQUE REFERENCES utilisateur(utilisateur_id)
);

CREATE TABLE IF NOT EXISTS animal (
    animal_id INTEGER PRIMARY KEY AUTOINCREMENT,
    animal_nom TEXT NOT NULL,
    animal_categorie TEXT NOT NULL,
    proprietaire_id INTEGER NOT NULL REFERENCES proprietaire(proprietaire_id)
);

CREATE TABLE IF NOT EXISTS veterinaire (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    veterinaire_nom TEXT NOT NULL
);

CREATE TABLE IF NOT EXISTS reservation (
    reservation_id INTEGER PRIMARY KEY AUTOINCREMENT,
    utilisateur_id INTEGER REFERENCES utilisateur(utilisateur_id),
    animal_id INTEGER NOT NULL REFERENCES animal(animal_id),
    veterinaire_id INTEGER NOT NULL REFERENCES veterinaire(id),
    reservation_date TEXT NOT NULL,
    motif TEXT NOT NULL,
    statut TEXT NOT NULL DEFAULT 'en_attente'
        CHECK (statut IN ('en_attente', 'confirmee', 'annulee')),
    created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS consultation (
    consultation_id INTEGER PRIMARY KEY AUTOINCREMENT,
    consultation_date TEXT NOT NULL,
    veterinaire_id INTEGER NOT NULL REFERENCES veterinaire(id),
    animal_id INTEGER NOT NULL REFERENCES animal(animal_id),
    motif TEXT NOT NULL
);

CREATE INDEX IF NOT EXISTS idx_reservation_date ON reservation(reservation_date);
CREATE INDEX IF NOT EXISTS idx_reservation_status ON reservation(statut);

