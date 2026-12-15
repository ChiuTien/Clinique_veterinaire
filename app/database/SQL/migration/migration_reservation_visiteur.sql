-- À exécuter une fois après migration.sql sur les bases existantes.
PRAGMA foreign_keys = OFF;
BEGIN TRANSACTION;

CREATE TABLE reservation_new (
    reservation_id INTEGER PRIMARY KEY AUTOINCREMENT,
    utilisateur_id INTEGER REFERENCES utilisateur(utilisateur_id),
    animal_id INTEGER NOT NULL REFERENCES animal(animal_id),
    veterinaire_id INTEGER NOT NULL REFERENCES veterinaire(id),
    reservation_date TEXT NOT NULL,
    motif TEXT NOT NULL,
    statut TEXT NOT NULL DEFAULT 'en_attente'
        CHECK (statut IN ('en_attente', 'confirmee', 'annulee', 'terminee')),
    created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO reservation_new (
    reservation_id,
    utilisateur_id,
    animal_id,
    veterinaire_id,
    reservation_date,
    motif,
    statut,
    created_at
)
SELECT
    reservation_id,
    utilisateur_id,
    animal_id,
    veterinaire_id,
    reservation_date,
    motif,
    statut,
    created_at
FROM reservation;

DROP TABLE reservation;
ALTER TABLE reservation_new RENAME TO reservation;

CREATE INDEX IF NOT EXISTS idx_reservation_date ON reservation(reservation_date);
CREATE INDEX IF NOT EXISTS idx_reservation_status ON reservation(statut);

COMMIT;
PRAGMA foreign_keys = ON;
