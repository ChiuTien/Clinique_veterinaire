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
alter table utilisateur add utilisateur_role INT REFERENCES roles(role_id);