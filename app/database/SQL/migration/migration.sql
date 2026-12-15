-- Migration unique pour une base déjà créée avec le schéma historique.
PRAGMA foreign_keys = ON;

INSERT OR IGNORE INTO roles (role_id, libelle) VALUES
    (1, 'Administrateur'),
    (2, 'Gestionnaire'),
    (3, 'Utilisateur');

UPDATE utilisateur
SET utilisateur_role = 3
WHERE utilisateur_role IS NULL;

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

ALTER TABLE proprietaire
    ADD COLUMN utilisateur_id INTEGER REFERENCES utilisateur(utilisateur_id);
CREATE UNIQUE INDEX IF NOT EXISTS idx_proprietaire_utilisateur
    ON proprietaire(utilisateur_id);

ALTER TABLE consultation
    ADD COLUMN reservation_id INTEGER REFERENCES reservation(reservation_id);
ALTER TABLE consultation ADD COLUMN diagnostic TEXT;
ALTER TABLE consultation ADD COLUMN notes TEXT;
CREATE UNIQUE INDEX IF NOT EXISTS idx_consultation_reservation
    ON consultation(reservation_id);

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
