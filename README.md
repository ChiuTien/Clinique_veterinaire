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

La base `app/database/base.db` fournie avec le dépôt a déjà reçu le schéma du parcours métier.
Pour créer une base vide :

```bash
sqlite3 app/database/base.db < app/database/SQL/table/table.sql
sqlite3 app/database/base.db < app/database/SQL/donnee/donnee.sql
```

Pour mettre à niveau une base plus ancienne, sauvegarder d'abord le fichier SQLite, puis exécuter
une seule fois `sqlite3 app/database/base.db < app/database/SQL/migration/migration.sql`.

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

1. Un utilisateur ajoute son animal dans « Mes animaux » et demande un rendez-vous.
2. Un administrateur ou gestionnaire confirme ou refuse la réservation.
3. Après confirmation, le personnel enregistre le diagnostic et les recommandations.
4. Le personnel ajoute les actes et tarifs, puis génère la facture.
5. Après réception et vérification du règlement, le personnel confirme manuellement le paiement.
   Cela enregistre le mode et une référence facultative ; aucun débit en ligne n'est effectué.
6. Le client voit ses réservations et ses factures, mais pas les dossiers des autres clients.

Les montants sont enregistrés en centimes. Une facture reprend les traitements présents au moment
de sa création ; ceux-ci ne peuvent plus être modifiés ensuite. Les formulaires authentifiés
utilisent un jeton CSRF et les changements de données sont protégés par rôle.

## Rôles

- **Administrateur** : tableau de bord, utilisateurs et toutes les fonctions du personnel.
- **Gestionnaire** : réservations, consultations, facturation et catalogues de la clinique.
- **Utilisateur** : ses animaux, réservations et factures personnelles.
