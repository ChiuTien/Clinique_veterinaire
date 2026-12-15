-- Migration initiale pour une base déjà créée avec le schéma historique.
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
    utilisateur_id INTEGER REFERENCES utilisateur(utilisateur_id),
    animal_id INTEGER NOT NULL REFERENCES animal(animal_id),
    veterinaire_id INTEGER NOT NULL REFERENCES veterinaire(id),
    reservation_date TEXT NOT NULL,
    motif TEXT NOT NULL,
    statut TEXT NOT NULL DEFAULT 'en_attente'
        CHECK (statut IN ('en_attente', 'confirmee', 'annulee')),
    created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
);

ALTER TABLE proprietaire
    ADD COLUMN utilisateur_id INTEGER REFERENCES utilisateur(utilisateur_id);
CREATE UNIQUE INDEX IF NOT EXISTS idx_proprietaire_utilisateur
    ON proprietaire(utilisateur_id);

CREATE INDEX IF NOT EXISTS idx_reservation_date ON reservation(reservation_date);
CREATE INDEX IF NOT EXISTS idx_reservation_status ON reservation(statut);
