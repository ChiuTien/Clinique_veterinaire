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
    utilisateur_id INTEGER NOT NULL REFERENCES utilisateur(utilisateur_id),
    animal_id INTEGER NOT NULL REFERENCES animal(animal_id),
    veterinaire_id INTEGER NOT NULL REFERENCES veterinaire(id),
    reservation_date TEXT NOT NULL,
    motif TEXT NOT NULL,
    statut TEXT NOT NULL DEFAULT 'en_attente'
        CHECK (statut IN ('en_attente', 'confirmee', 'annulee', 'terminee')),
    created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS consultation (
    consultation_id INTEGER PRIMARY KEY AUTOINCREMENT,
    consultation_date TEXT NOT NULL,
    veterinaire_id INTEGER NOT NULL REFERENCES veterinaire(id),
    animal_id INTEGER NOT NULL REFERENCES animal(animal_id),
    motif TEXT,
    reservation_id INTEGER UNIQUE REFERENCES reservation(reservation_id),
    diagnostic TEXT,
    notes TEXT
);

CREATE TABLE IF NOT EXISTS traitement (
    traitement_id INTEGER PRIMARY KEY AUTOINCREMENT,
    consultation_id INTEGER NOT NULL REFERENCES consultation(consultation_id) ON DELETE CASCADE,
    description TEXT NOT NULL,
    prix_centimes INTEGER NOT NULL CHECK (prix_centimes >= 0),
    created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS facture (
    facture_id INTEGER PRIMARY KEY AUTOINCREMENT,
    consultation_id INTEGER NOT NULL UNIQUE REFERENCES consultation(consultation_id),
    total_centimes INTEGER NOT NULL CHECK (total_centimes >= 0),
    statut TEXT NOT NULL DEFAULT 'en_attente'
        CHECK (statut IN ('en_attente', 'payee')),
    created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS facture_ligne (
    facture_ligne_id INTEGER PRIMARY KEY AUTOINCREMENT,
    facture_id INTEGER NOT NULL REFERENCES facture(facture_id) ON DELETE CASCADE,
    description TEXT NOT NULL,
    prix_centimes INTEGER NOT NULL CHECK (prix_centimes >= 0)
);

CREATE TABLE IF NOT EXISTS paiement (
    paiement_id INTEGER PRIMARY KEY AUTOINCREMENT,
    facture_id INTEGER NOT NULL UNIQUE REFERENCES facture(facture_id),
    mode TEXT NOT NULL,
    reference TEXT,
    confirme_par INTEGER NOT NULL REFERENCES utilisateur(utilisateur_id),
    confirme_le TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE INDEX IF NOT EXISTS idx_reservation_date ON reservation(reservation_date);
CREATE INDEX IF NOT EXISTS idx_reservation_status ON reservation(statut);
CREATE INDEX IF NOT EXISTS idx_facture_status ON facture(statut);

