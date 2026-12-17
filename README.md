# Clinique vétérinaire

Application de gestion d'une clinique vétérinaire construite avec FlightPHP et SQLite.

## Installation et lancement

Prérequis : PHP 8+, Composer, SQLite et les extensions PHP `pdo_sqlite` et `sqlite3`.

```bash
composer install
composer start
```

Ouvrir ensuite <http://localhost:8000>. Le serveur web doit exposer le dossier `public/`.
Le chemin de la base se configure dans `app/config/config.php` (`database.file_path`).

Pour créer une base vide :

```bash
sqlite3 app/database/base.db < app/database/SQL/table/table.sql
sqlite3 app/database/base.db < app/database/SQL/donnee/donnee.sql
```

Pour mettre à niveau une base plus ancienne, sauvegarder d'abord le fichier SQLite, puis exécuter
une seule fois `sqlite3 app/database/base.db < app/database/SQL/migration/migration.sql`.
Pour autoriser les demandes de rendez-vous sans compte sur une base déjà migrée, exécuter ensuite
une seule fois `sqlite3 app/database/base.db < app/database/SQL/migration/migration_reservation_visiteur.sql`.
Ces scripts ne suppriment pas les anciennes tables de suivi médical ou de facturation d'une base
déjà migrée : leurs données restent intactes, mais l'application ne les utilise plus.

### Premier compte administrateur

L'inscription publique crée uniquement des comptes `Utilisateur`. Après avoir créé un compte,
l'administrateur du serveur peut lui attribuer le rôle initialement via SQLite :

```sql
UPDATE utilisateur SET utilisateur_role = 1 WHERE utilisateur_log = 'identifiant';
```

Les autres changements de rôle se font ensuite dans « Utilisateurs ». Le dernier administrateur
ne peut ni être supprimé ni être rétrogradé. Les mots de passe restent hachés et la connexion,
la récupération par ancien mot de passe/courriel, la limitation des tentatives et la durée des
sessions existantes sont conservées.

## Parcours métier

1. Un utilisateur peut choisir un animal de son dossier pour demander un rendez-vous. Un visiteur
   sans compte peut aussi réserver en indiquant ses coordonnées et celles de son animal.
2. Un administrateur ou gestionnaire confirme ou annule la réservation.
3. Les utilisateurs consultent leurs réservations ; le personnel consulte et gère les demandes.
4. Les consultations sont gérées séparément des réservations par leurs formulaires CRUD.

Les formulaires authentifiés utilisent un jeton CSRF et les changements de données sont protégés
par rôle.

## API v1

Les endpoints JSON utilisent le préfixe `/api/v1`; les routes des pages web restent inchangées.
Les réponses suivent le format `success`, `message` et `data` en cas de succès, ou `success`,
`message` et `errors` en cas d'erreur.

Les principaux endpoints sont :

- Authentification : `GET /csrf`, `POST /auth/inscription`, `POST /auth/login`,
  `GET /auth/me`, `POST /auth/logout` et `POST /auth/reinitialiser-mot-de-passe`.
- Réservations : `GET /reservations/options`, `GET` et `POST /reservations`, puis
  `POST /reservations/{id}/confirmer`, `/refuser` ou `/annuler`.
- Animaux du compte : `GET` et `POST /animaux`, `PUT` et `DELETE /animaux/{id}`.
- Consultations : `GET /consultations/options`, `GET` et `POST /consultations`,
  `GET`, `PUT` et `DELETE /consultations/{id}`.
- Tableau de bord : `GET /dashboard` avec les paramètres optionnels `from` et `to`.
- Catalogue : opérations CRUD sur `/catalogue/animaux`, `/catalogue/proprietaires` et
  `/catalogue/veterinaires`.
- Comptes : `GET /utilisateurs`, `PUT /utilisateurs/{id}/role` et
  `DELETE /utilisateurs/{id}`.

Les mutations attendent un corps JSON et un jeton CSRF envoyé dans l'en-tête
`X-CSRF-Token` (récupérable via `GET /api/v1/csrf`). L'authentification conserve le mécanisme de
session existant; les rôles requis restent appliqués aux endpoints protégés.

## Rôles

- **Administrateur** : accès à toutes les routes, tableau de bord, gestion des comptes et des rôles.
- **Gestionnaire** : réservations, consultations, catalogues et gestion/suppression des comptes utilisateur. La modification des rôles reste réservée à l'administrateur.
- **Utilisateur** : ses animaux et réservations.
- **Visiteur** : peut envoyer une demande de rendez-vous sans compte ; il ne peut pas consulter les réservations.
