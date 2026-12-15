PRAGMA foreign_keys = ON;

INSERT OR IGNORE INTO proprietaire
    (proprietaire_id, proprietaire_nom, proprietaire_adresse, proprietaire_telephone)
VALUES
    (1, 'Jean Rakoto', 'Antananarivo, Analamahitsy', '034 12 345 67'),
    (2, 'Marie Andria', 'Antananarivo, Ankorondrano', '032 45 678 90'),
    (3, 'Paul Rabe', 'Antananarivo, Ivandry', '033 56 789 01'),
    (4, 'Sarah Randria', 'Antananarivo, Ambohibao', '034 98 765 43'),
    (5, 'Lucien Ranaivo', 'Antananarivo, Anosy', '038 11 223 34');

INSERT OR IGNORE INTO animal (animal_id, animal_nom, animal_categorie, proprietaire_id)
VALUES
    (1, 'Milo', 'Chien', 1),
    (2, 'Luna', 'Chat', 1),
    (3, 'Rex', 'Chien', 2),
    (4, 'Mimi', 'Chat', 3),
    (5, 'Coco', 'Perroquet', 4),
    (6, 'Bella', 'Chien', 5),
    (7, 'Nala', 'Chat', 2);

INSERT OR IGNORE INTO veterinaire (id, veterinaire_nom)
VALUES
    (1, 'Dr. Rakoto'),
    (2, 'Dr. Randria'),
    (3, 'Dr. Andria'),
    (4, 'Dr. Rabe');

INSERT OR IGNORE INTO consultation
    (consultation_id, consultation_date, veterinaire_id, animal_id, motif)
VALUES
    (1, '2026-12-01 09:00:00', 1, 1, 'Vaccination annuelle'),
    (2, '2026-12-02 10:30:00', 2, 2, 'Contrôle général'),
    (3, '2026-12-03 14:00:00', 1, 3, 'Problème digestif'),
    (4, '2026-12-04 11:15:00', 3, 4, 'Perte d’appétit'),
    (5, '2026-12-05 15:30:00', 4, 5, 'Contrôle des plumes'),
    (6, '2026-12-06 08:45:00', 2, 6, 'Boiterie'),
    (7, '2026-12-07 13:00:00', 3, 7, 'Démangeaisons'),
    (8, '2026-12-08 09:30:00', 1, 1, 'Suivi après vaccination');
