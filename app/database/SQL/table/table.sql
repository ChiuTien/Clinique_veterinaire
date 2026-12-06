create table if not exists utilisateur (
    utilisateur_id      INTEGER PRIMARY KEY,
    utilisateur_log     TEXT UNIQUE,
    utilisateur_mdp     TEXT,
    utilisateur_email   TEXT
);