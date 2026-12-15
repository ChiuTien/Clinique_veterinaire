# Suivi d'avancement du binôme : niveau 3, partie 1 (sécurité du compte et traçabilité)

> Fichier à remplir au fil du projet et à rendre au format Markdown.
> Garder la structure telle quelle : remplacer uniquement les champs `…` et cocher les cases `[x]`.
> L'usage de l'IA est autorisé. Chaque usage se déclare dans la section « Usage de l'IA » et chaque code généré doit être compris, testé et expliqué par les deux membres.

## Identité du binôme

| Champ | Valeur |
|---|---|
| Membre 1 (user git) | ChiuTien |
| ETU 1 (numéro étudiant du membre 1) | ETU003914 |
| Membre 2 (user git) | vanella123 |
| ETU 2 (numéro étudiant du membre 2) | ETU004135 |
| Contexte choisi (gargote, papeterie, autre) | Clinique vétérinaire |
| Nom du projet | Clinique vétérinaire |
| Adresse du dépôt Git | https://github.com/ChiuTien/Projet_Web.git |

**Légende des statuts :** `À faire` · `En cours` · `Terminé` · `Bloqué`

---

## Prérequis : niveau 2 validé

- [ ] Produits, commandes et lignes de commande fonctionnent, avec le total recalculé
- [ ] Tri, recherche et filtres fonctionnent côté serveur
- [ ] La suppression logique (`deleted_at`) fonctionne
- [x] Le tableau de bord, le profil et les retours à l'utilisateur sont en place
- [ ] Le `README` et les scripts `schema.sql` et `seed.sql` sont à jour

**Points du niveau 2 encore fragiles à corriger avant de continuer :** le projet ne suit pas encore le modèle commercial « produits-commandes-lignes de commande » ; il porte sur les propriétaires, animaux, vétérinaires et consultations. Les fonctions de tri serveur, suppression logique, historique de statut et scripts SQL nommés `schema.sql`/`seed.sql` ne sont pas présents. Le `README` reste celui du squelette FlightPHP.

---

## Vue d'ensemble

| # | Étape | Statut | Date de fin |
|---|---|---|---|
| 1 | Mot de passe oublié | En cours | 15/12/2026 |
| 2 | Vérification de l'adresse e-mail | À faire | — |
| 3 | Journal des actions sensibles | À faire | — |
| 4 | Historique des changements de statut des commandes | À faire | — |
| 5 | Tests de sécurité de la partie 1 | En cours | — |
| 6 | Jalon de la partie 1 | À faire | — |

---

## Étape 1 : Mot de passe oublié

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Page de demande de réinitialisation | [x] | 15/12/2026 | les deux |
| Jeton aléatoire stocké avec une date d'expiration | [ ] | — | — |
| Lien de réinitialisation envoyé (envoi réel ou simulé) | [ ] | — | — |
| Page de saisie du nouveau mot de passe | [x] | 15/12/2026 | les deux |
| Jeton à usage unique, invalidé après emploi | [ ] | — | — |
| Message identique que le compte existe ou non | [ ] | — | — |
| Limite du nombre de demandes par adresse ou par période | [ ] | — | — |

**Choix à justifier :**

- Durée de validité du jeton et raison de ce choix : aucun jeton n'est encore utilisé ; la réinitialisation actuelle vérifie l'ancien mot de passe sans délai.
- Jeton stocké en clair ou haché, avec la raison : aucun jeton pour l'instant.
- Envoi réel d'e-mail ou envoi simulé (fichier de log, outil de test) : aucun envoi d'e-mail ; la page exige directement l'ancien mot de passe.

**Explication en 3 lignes : pourquoi le jeton doit expirer et ne servir qu'une fois :**

La réinitialisation réelle doit expirer pour limiter la durée pendant laquelle un lien peut être détourné.
Elle doit ne servir qu'une fois afin qu'un attaquant ne puisse pas utiliser indéfiniment un lien déjà connu.
Le jeton devra être à haute entropie, haché en base, révoqué après usage et accompagné d'une limite de demandes.

---

## Étape 2 : Vérification de l'adresse e-mail

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Champ de suivi de la vérification (par exemple `email_verified_at`) | [ ] | — | — |
| Lien de vérification envoyé à l'inscription | [ ] | — | — |
| Renvoi possible du lien | [ ] | — | — |
| Accès limité tant que l'adresse n'est pas vérifiée | [ ] | — | — |
| Changement d'adresse : nouvelle adresse vérifiée avant remplacement | [ ] | — | — |
| Ancienne adresse conservée jusqu'à la confirmation | [ ] | — | — |

**Règle retenue pour l'accès avant vérification (fonctions bloquées ou non) et justification :**

Non implémentée : aucun champ de vérification ni lien envoyé à l'inscription n'existe actuellement. À définir avant la mise en production.

---

## Étape 3 : Journal des actions sensibles

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Table `AuditLog` ajoutée au schéma | [ ] | — | — |
| Connexions échouées enregistrées | [ ] | — | — |
| Suppressions (logiques et définitives) enregistrées | [ ] | — | — |
| Changements de rôle enregistrés | [ ] | — | — |
| Écran `/admin/journal` réservé à l'administrateur | [ ] | — | — |
| Liste paginée avec filtre par action, utilisateur et date | [ ] | — | — |
| Aucune donnée sensible écrite dans le journal (mots de passe, jetons) | [ ] | — | — |

**Liste des actions journalisées et justification de chacune :**

| Action | Raison de la journaliser |
|---|---|
| Connexion réussie ou échouée | Détecter les tentatives anormales et établir une trace d'accès |
| Suppression logique ou définitive | Retracer les données retirées et l'utilisateur ayant agi |
| Changement de rôle | Éviter les modifications de privilèges non autorisées |
| Réinitialisation ou vérification du compte | Retrouver les événements sensibles liés à l'identité |

---

## Étape 4 : Historique des changements de statut des commandes

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Table d'historique (commande, ancien statut, nouveau statut, utilisateur, date) | [ ] | — | — |
| Enregistrement automatique à chaque changement de statut | [ ] | — | — |
| Affichage chronologique dans le détail d'une commande | [ ] | — | — |
| Transitions de statut autorisées définies et contrôlées côté serveur | [ ] | — | — |

**Transitions autorisées (à compléter) :**

| Statut de départ | Statuts possibles ensuite | Rôle autorisé |
|---|---|---|
| Non définie | Non définie | Non définie |

La fonctionnalité n'existe pas encore dans ce dépôt : aucune entité commande ni champ de statut n'est implémenté.

---

## Étape 5 : Tests de sécurité de la partie 1

| Test | Résultat attendu | Résultat constaté |
|---|---|---|
| Jeton de réinitialisation expiré | Refusé avec un message clair | À tester après ajout du jeton |
| Jeton de réinitialisation déjà utilisé | Refusé | À tester après ajout du jeton |
| Demande de réinitialisation pour une adresse inconnue | Même message que pour une adresse connue | À tester après ajout du flux par e-mail |
| Plusieurs demandes rapprochées | Limite appliquée | À tester après ajout du rate limiting |
| Accès au journal avec un compte non administrateur | Refus (403) | À tester après ajout du journal |
| Changement de statut non autorisé par un utilisateur | Refus | À tester après ajout des statuts |

**Autres tests réalisés :** blocage après cinq tentatives de connexion, renouvellement de session après une connexion réussie et déconnexion de session déjà implémentés dans `AuthService`.

---

## Étape 6 : Jalon de la partie 1

- [ ] Dépôt Git propre, avec un historique de commits lisible
- [ ] `README` à jour (installation, lancement, comptes de démonstration, méthode d'envoi des e-mails)
- [ ] `schema.sql` et `seed.sql` à jour
- [ ] Les trois fonctions (mot de passe oublié, vérification de l'e-mail, journal) présentables en démonstration

**Adresse du dernier commit : ec25bd047c4f1de85a5640c219398aa7869823e5**

---

## Usage de l'IA

Une ligne par usage significatif (génération de code, correction d'erreur, explication, idée de conception).

| Étape | Outil utilisé | Demande faite (résumée) | Vérification effectuée | Modifications apportées au résultat |
|---|---|---|---|---|
| Documentation | Copilot SDK dans VS Code | Compléter les deux avancements à partir du code réellement présent | Lecture des routes, contrôleurs, modèles, SQL et historique Git | Aucun résultat non vérifié n'a été coché comme terminé |

**Un exemple où la réponse de l'IA était fausse ou inadaptée, et la façon de le repérer :**

Une proposition initiale pouvait facilement confondre la page existante de changement d'ancien mot de passe avec un véritable mot de passe oublié par jeton. La vérification du code a permis d'éviter cette erreur.

---

## Journal de séance

Une ligne par séance de travail.

| Date | Durée | Réalisé | Reste à faire | Blocages |
|---|---|---|---|---|
| 15/12/2026 | 1 heure | Inventaire du code, des scripts SQL, des routes et de l'historique Git | Implémenter les fonctions niveau 3 partie 1 | Présence du squelette README et absence des flux jeton, e-mail, audit et historique |

---

## Répartition du travail pour la partie 1

| Membre | Principales contributions |
|---|---|
| Membre 1 (ETU 1) | Inscription, authentification, sessions, contrôleurs et mise en place du dépôt |
| Membre 2 (ETU 2) | Consultation, interfaces, mises en page, routes et finalisation des écrans |

---

## Bilan de la partie 1

**Points réussis :** inscription, connexion par mot de passe haché, déconnexion, blocage temporaire des tentatives, rôles et écrans CRUD de consultation sont en place.

**Difficultés principales :** les fonctions demandées par la partie 1 ne sont pas toutes présentes ; certains noms de scripts SQL et la documentation ne correspondent pas encore au projet final.

**Notion de sécurité mieux comprise après cette partie, expliquée avec les mots du binôme :** ne pas confondre authentification locale par ancien mot de passe et réinitialisation sécurisée par lien : un véritable jeton doit expirer, être à usage unique, limité en fréquence et stocké de façon sûre.

**Points à reprendre avec l'enseignant :** choix du contexte clinique au lieu du modèle produits-commandes, stratégie d'envoi des e-mails en environnement de démonstration et normalisation des scripts SQLite.
