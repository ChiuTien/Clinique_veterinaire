# Suivi d'avancement du binôme : niveau 3, partie 2 (confort et robustesse)

> Fichier à remplir au fil du projet et à rendre au format Markdown.
> Garder la structure telle quelle : remplacer uniquement les champs `…` et cocher les cases `[x]`.
> L'usage de l'IA est autorisé. Chaque usage se déclare dans la section « Usage de l'IA » et chaque code généré doit être compris, testé et expliqué par les deux membres.

## Identité du binôme

| Champ | Valeur |
|---|---|
| Membre 1 (nom, prénom) | ChiuTien |
| ETU 1 (numéro étudiant du membre 1) | ETU003914 |
| Membre 2 (nom, prénom) | vanella123 |
| ETU 2 (numéro étudiant du membre 2) | ETU004135 |
| Contexte choisi (gargote, papeterie, autre) | Clinique vétérinaire |
| Nom du projet | Clinique vétérinaire |
| Adresse du dépôt Git | https://github.com/ChiuTien/Projet_Web.git |

**Légende des statuts :** `À faire` · `En cours` · `Terminé` · `Bloqué`

---

## Prérequis : niveau 3, partie 1 validée

- [ ] Mot de passe oublié fonctionnel (jeton expirant et à usage unique)
- [ ] Vérification de l'adresse e-mail fonctionnelle
- [ ] Journal des actions sensibles consultable par l'administrateur
- [ ] Historique des changements de statut visible dans le détail d'une commande
- [ ] Les tests de sécurité de la partie 1 sont réussis

**Points de la partie 1 encore fragiles à corriger avant de continuer :** la réinitialisation actuelle demande l'ancien mot de passe et n'utilise ni jeton, ni expiration, ni lien envoyé par e-mail. L'adresse e-mail n'a aucun état de vérification. Aucun journal d'audit ni historique de statut n'est implémenté.

---

## Vue d'ensemble

| # | Étape | Statut | Date de fin |
|---|---|---|---|
| 1 | Corbeille et restauration | À faire | — |
| 2 | Alertes du tableau de bord | À faire | — |
| 3 | Préférences de l'utilisateur | À faire | — |
| 4 | Gestion de la perte de connexion | À faire | — |
| 5 | Contrôle qualité final | En cours | — |
| 6 | Jalon final du niveau 3 et démonstration | À faire | — |

---

## Étape 1 : Corbeille et restauration

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Écran de la corbeille (éléments dont `deleted_at` est rempli) | [ ] | — | — |
| Restauration d'un élément | [ ] | — | — |
| Suppression définitive depuis la corbeille, réservée à l'administrateur | [ ] | — | — |
| Restauration et suppression définitive écrites dans le journal | [ ] | — | — |
| Règle appliquée aux données liées lors d'une restauration | [ ] | — | — |

**Règle retenue pour les données liées (exemple : restaurer un client restaure-t-il ses commandes ?) et justification :**

À définir. Pour la clinique, une restauration devra décider si le propriétaire suffit à rendre visibles ses animaux ou si chaque entité liée est restaurée séparément. La solution simple serait une restauration indépendante de chaque élément, évitant toute réactivation involontaire de données anciennes.

**Question à trancher et réponse du binôme : faut-il vider la corbeille automatiquement après un certain délai ? Pourquoi ?**

Non retenu pour l'instant. Il est préférable de ne pas supprimer automatiquement les éléments tant que la durée de conservation n'est pas décidée par le responsable du projet ; une corbeille vide après un délai court pourrait supprimer définitivement des données utiles.

---

## Étape 2 : Alertes du tableau de bord

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Alerte de stock bas, avec un seuil défini | [ ] | — | — |
| Alerte de commandes en retard | [ ] | — | — |
| Alertes affichées avec un texte et une icône, pas la couleur seule | [ ] | — | — |
| Lien de chaque alerte vers la liste filtrée correspondante | [ ] | — | — |
| Calcul des alertes réalisé côté base de données | [ ] | — | — |

**Définitions retenues :**

- Seuil de stock bas (valeur fixe ou propre à chaque produit) : non implémenté ; aucune gestion de stock n'existe actuellement.
- Critère d'une commande en retard : non implémenté ; le contexte projet utilise des consultations, pas des commandes.

**Requête SQL de l'alerte de stock bas (à coller) :**

```sql
SELECT NULL AS alerte_stock_bas;
```

---

## Étape 3 : Préférences de l'utilisateur

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Table des préférences (par exemple `UserPreference`) ajoutée au schéma | [ ] | — | — |
| Choix de la langue (au moins deux langues pour les libellés principaux) | [ ] | — | — |
| Activation et désactivation des notifications | [ ] | — | — |
| Préférences enregistrées côté serveur | [ ] | — | — |
| Préférences retrouvées après déconnexion puis connexion depuis un autre navigateur | [ ] | — | — |

**Organisation retenue pour les textes traduits (fichiers de langue, tableau, autre) et justification :**

À développer avec une table liée à l'utilisateur, deux langues dans des fichiers dédiés et des notifications enregistrées côté serveur.

---

## Étape 4 : Gestion de la perte de connexion

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Message clair lorsqu'une requête échoue faute de réseau | [ ] | — | — |
| Saisie du formulaire conservée après l'échec | [ ] | — | — |
| Bouton pour réessayer | [ ] | — | — |
| Détection de l'état en ligne ou hors ligne | [ ] | — | — |
| Aucun doublon créé lorsque l'utilisateur réessaie | [ ] | — | — |

**Méthode du test (par exemple coupure du réseau dans les outils du navigateur) et résultat :**

À tester dans les outils du navigateur en coupant puis rétablissant le réseau pendant l'enregistrement d'une consultation.

**Explication en 3 lignes : pourquoi un nouvel essai peut créer un doublon et comment l'éviter :**

Un nouvel essai peut créer un doublon si le premier enregistrement a été accepté mais que la réponse réseau a été perdue.
Il faut désactiver temporairement le bouton, conserver une référence unique côté serveur et utiliser une clé d'idempotence pour rejeter les répétitions.

---

## Étape 5 : Contrôle qualité final

- [x] Aucun secret (mot de passe, clé, identifiant de messagerie) dans le dépôt Git
- [ ] Droits vérifiés sur chaque route, y compris les nouvelles (corbeille, journal, préférences)
- [ ] Base SQLite recréée de zéro à partir des scripts, sans erreur
- [ ] Parcours principaux relus par le binôme sur téléphone et sur ordinateur
- [ ] Liste des fonctions non terminées, avec leur état, rédigée dans le `README`
- [ ] (Optionnel) Tests automatisés sur les parcours critiques

**Faiblesses connues du projet, expliquées honnêtement :** plusieurs fonctionnalités niveau 3 restent à implémenter ; la réinitialisation n'est pas encore un flux par e-mail ; les scripts SQLite ne sont pas complètement portables ; le `README` reste largement celui du squelette ; aucun test automatisé n'est présent dans ce dépôt.

---

## Étape 6 : Jalon final du niveau 3 et démonstration

- [ ] Dépôt Git propre, avec un historique de commits lisible
- [ ] `README` à jour (installation, lancement, comptes de démonstration)
- [ ] `schema.sql` et `seed.sql` à jour
- [ ] Note de recherche complète, sources incluses

**Scénario de démonstration du niveau 3 réalisé sans erreur :**

- [ ] Demander la réinitialisation d'un mot de passe et suivre le lien reçu
- [ ] Vérifier une adresse e-mail à l'inscription
- [ ] Changer le statut d'une commande et consulter son historique
- [ ] Supprimer un élément, le retrouver dans la corbeille, puis le restaurer
- [ ] Montrer une alerte de stock bas et suivre son lien vers la liste filtrée
- [ ] Changer la langue et vérifier qu'elle est conservée après reconnexion
- [ ] Consulter le journal en tant qu'administrateur et y retrouver les actions précédentes
- [ ] Simuler une perte de connexion pendant un envoi de formulaire

**Adresse du dernier commit : ec25bd047c4f1de85a5640c219398aa7869823e5**

---

## Usage de l'IA

Une ligne par usage significatif (génération de code, correction d'erreur, explication, idée de conception).

| Étape | Outil utilisé | Demande faite (résumée) | Vérification effectuée | Modifications apportées au résultat |
|---|---|---|---|---|
| Documentation | Copilot SDK dans VS Code | Inventorier les fonctions réellement réalisées pour remplir les avancements | Lecture du code, des routes, des modèles, des scripts SQL et des commits | Les fonctions absentes restent non cochées |

**Un exemple où la réponse de l'IA était fausse ou inadaptée, et la façon de le repérer :**

Une réponse de l'IA aurait pu présenter une réinitialisation par ancien mot de passe comme équivalente à une réinitialisation par e-mail. Ce n'est pas le cas : elle a été distinguée après vérification du contrôleur, du service et de l'absence d'envoi de lien.

**Une notion comprise grâce à l'IA et expliquée ici avec les mots du binôme :**

L'IA a surtout permis de distinguer les notions de hachage et de jeton : un hachage protège les mots de passe enregistrés, tandis qu'un jeton temporaire doit être généré aléatoirement, limité dans le temps et consommé une seule fois.

---

## Journal de séance

Une ligne par séance de travail.

| Date | Durée | Réalisé | Reste à faire | Blocages |
|---|---|---|---|---|
| 15/12/2026 | 1 heure | Inventaire du niveau 3 partie 2 et état réel du dépôt | Implementer corbeille, alertes, préférences, perte réseau et qualité finale | Prérequis niveau 3 partie 1 incomplets |

---

## Répartition du travail pour la partie 2

| Membre | Principales contributions |
|---|---|
| Membre 1 (ETU 1) | Authentification, modèles, blocage des tentatives et mise en place du dépôt |
| Membre 2 (ETU 2) | Interfaces, consultation, mise en page, routes et écrans de démonstration |

---

## Bilan final du projet

**Points réussis :** structure FlightPHP, rôles, authentification, sessions, consultation CRUD et interface responsive sont déjà en place.

**Difficultés principales du projet :** grande partie des exigences niveau 3 reste à développer et la documentation actuelle ne décrit pas l'application clinique finale.

**Notions apprises sur les fondamentaux du web (routes, données envoyées, accès à la base) :** une route appelle un contrôleur, le contrôleur valide puis délègue au service, le modèle prépare les requêtes paramétrées et le résultat est rendu dans une vue ou renvoyé à l'utilisateur.

**Évolution de la façon de travailler avec l'IA entre le niveau 1 et le niveau 3 :** l'IA est utilisée pour inventer moins vite et vérifier davantage : les propositions doivent être relues dans les fichiers, testées par le binôme et adaptées aux conventions réelles du projet.

**Points à reprendre avec l'enseignant :** priorisation des fonctionnalités restantes, adaptation du modèle clinique aux notions requises de commandes et stock, et méthode recommandée pour les scripts SQLite de création à partir de zéro.
