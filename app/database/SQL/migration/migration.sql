DROP TABLE utilisateur;

alter table utilisateur add utilisateur_role INT REFERENCES roles(role_id);

ALTER TABLE roles RENAME COLUMN liblelle TO libelle