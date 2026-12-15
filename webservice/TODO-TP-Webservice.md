# TODO — TP Webservices REST avec versions

## Point de départ du projet

Le TP prend les commandes comme exemple. Pour ce projet de clinique vétérinaire, la ressource principale retenue est **la consultation** : les URL proposées ci-dessous utilisent donc `/consultations`.

État constaté le 15/12/2026, sur la branche `chiu`, au commit `120763a` :

### Déjà présent — à conserver

- [x] Application FlightPHP 3 avec base SQLite et configuration PDO.
- [x] Routes HTML de consultation : liste, création, détail, modification et suppression.
- [x] Modèle partagé [`app/models/consultation/ConsultationModel.php`](../app/models/consultation/ConsultationModel.php) avec `getAll`, `getById`, `create`, `update` et `delete`.
- [x] Requêtes préparées pour les opérations par identifiant et les écritures.
- [x] Contrôleur [`app/controllers/ConsultationController.php`](../app/controllers/ConsultationController.php) avec validation serveur et vérification des identifiants liés.
- [x] Le SQL des consultations est dans le modèle, pas dans les routes ou les vues.
- [x] Un détail de consultation est déjà renvoyé en JSON par `GET /consultations/@id`. C'est une route web existante, **pas encore une API versionnée**.

### Pas encore fait

- [ ] Aucune route `/api/v1` ou `/api/v2`, aucun contrôleur/presentateur API. [Vanella]
- [ ] Aucune réponse d'erreur JSON commune ni gestionnaire JSON des 404 API. [Mandresy]
- [ ] Aucune opération REST JSON `POST`, `PUT` ou `DELETE`. [Vanella]
- [ ] Aucun script de non-régression `tests/v1.sh` ou de validation `tests/v2.sh`. [Mandresy]
- [ ] Aucune documentation API, dépréciation de v1 ou preuve `curl` enregistrée. [Mandresy]
- [ ] La validation est actuellement dans le contrôleur web. Elle doit être réutilisable par l'API sans dupliquer les règles. [Vanella]

## Ordre de travail

Les tâches sont ordonnées pour préserver les pages HTML existantes et établir une référence v1 avant de créer la v2.

### 0 — Préparer et vérifier la référence [Mandresy]

- [ ] Vérifier `git status`, la branche courante et les tags existants. Créer la branche `etape-1-webservice` depuis l'état actuel seulement si elle n'existe pas.
- [ ] Vérifier si le tag `v0` existe ; le poser sur le commit de départ seulement s'il n'existe pas déjà.
- [ ] Démarrer l'application avec `composer start`, puis vérifier `GET /consultations` et `GET /consultations/1` avec `curl -i`.
- [ ] Noter dans [`Suivi-TP-Webservice.md`](./Suivi-TP-Webservice.md) les codes HTTP obtenus et toute erreur de démarrage.

**Validation de l'étape :** les pages existantes fonctionnent avant les changements API et le point de retour Git est identifié.

### 1 — Préparer la couche API et partager la validation

- [ ] Conserver le modèle métier des consultations existant ; ne pas créer un modèle « commande » parallèle.
- [ ] Rendre la validation des consultations accessible aux contrôleurs web et API sans dupliquer les règles. Garder les erreurs et codes 400/404 attendus par le formulaire web. [Vanella]
- [ ] Créer `app/api/Reponse.php` pour produire les réponses JSON de succès et d'erreur. [Vanella]
- [ ] Créer `app/api/routes.php` et le charger depuis `app/config/routes.php` (ou le point de chargement des routes approprié).[Mandresy]
- [ ] Organiser les contrôleurs et présentateurs dans `app/api/v1/` et `app/api/v2/`. [Mandresy]
- [ ] Appliquer les droits existants aux routes API : une API ne doit pas rendre publiques les consultations protégées par les middlewares web. [Mandresy]
- [ ] Rejouer les pages HTML de consultation pour vérifier que l'extraction de validation n'a rien cassé. [Vanella]

**Validation de l'étape :** même modèle et mêmes règles métier pour le web et l'API, sans changement visible des pages web.

### 2 — Implémenter les lectures et erreurs de l'API v1 [Vanella]

- [ ] Ajouter `GET /api/v1/consultations` et `GET /api/v1/consultations/{id}` dans `app/api/v1/`. 
- [ ] Retourner du JSON valide et `200` pour les consultations existantes ; vérifier le comportement avec une liste vide.
- [ ] Retourner `404` avec un corps JSON cohérent pour un identifiant absent. 
- [ ] Faire répondre les URL inconnues sous `/api` en JSON `404`, sans changer les pages d'erreur HTML hors API.
- [ ] Vérifier qu'un verbe non autorisé ne produit pas une réponse HTML trompeuse ; retourner `405` si la configuration FlightPHP le permet. 
- [ ] Vérifier les en-têtes `Content-Type`, les droits d'accès, et les cas `curl` dans le suivi.

**Validation de l'étape :** les deux lectures v1 fonctionnent, les ressources absentes et routes inconnues sont traitées en JSON.

### 3 — Ajouter les écritures REST et la validation v1 

- [ ] Ajouter `POST /api/v1/consultations` avec lecture du corps JSON et réponse `201` avec en-tête `Location`.[Mandresy] 
- [ ] Ajouter `PUT /api/v1/consultations/{id}` ; vérifier l'existence avant la modification et répondre `404` si absente. []
- [ ] Ajouter `DELETE /api/v1/consultations/{id}` ; répondre `204` sans corps ou `404` si absente.
- [ ] Rejeter les corps JSON illisibles ou de forme incorrecte par une réponse JSON `400`.
- [ ] Réutiliser la validation serveur commune (date, vétérinaire, animal, motif) et renvoyer les erreurs métier en JSON `400`/`404`.
- [ ] Tester que les modifications API sont visibles sur les pages HTML, et inversement.

**Validation de l'étape :** création, modification et suppression JSON changent les mêmes données SQLite que l'interface web.

### 4 — Figer le comportement v1 avant la v2

- [ ] Créer `tests/v1.sh` avec au moins six appels `curl` couvrant liste, détail, 404, création, validation invalide et suppression.
- [ ] Sauvegarder les corps de réponses v1 de référence hors dépôt ou dans un répertoire de résultats ignoré par Git.
- [ ] Exécuter le script et corriger les écarts avant de commencer la v2.

**Dépendance :** terminer et stabiliser les parties 2 à 5 avant de poursuivre.

**Validation de l'étape :** la suite v1 est rejouable et sa sortie de référence est disponible pour comparaison.

### 5 — Ajouter v2 sans casser v1

- [ ] Ajouter le filtrage et la pagination au modèle des consultations avec paramètres préparés, limites sûres et méthode de comptage.
- [ ] Créer un présentateur v1 qui conserve exactement le format de réponse v1.
- [ ] Créer un présentateur v2 avec une enveloppe `{ "data": [...], "meta": {...} }`, les paramètres `page` et `limite`, et le total.
- [ ] Pour la v2, renommer `consultation_date` en `date_consultation` dans la sortie et choisir un filtre utile au domaine, par exemple `animal_id` ou `veterinaire_id`.
- [ ] Présenter les données liées de façon cohérente en v2 (animal, propriétaire et vétérinaire), à partir des informations déjà renvoyées par le modèle.
- [ ] Ne pas inventer un montant ou une devise MGA : il n'existe pas de montant dans le modèle de consultation. Documenter cette adaptation au cahier v2 dans le suivi.
- [ ] Ajouter les routes et réponses v2 ; utiliser un format d'erreur détaillé par champ (`code`, `message`, `champs`).
- [ ] Rejouer `tests/v1.sh` après chaque changement du modèle et comparer les corps aux références ; corriger toute régression.
- [ ] Créer `tests/v2.sh` pour liste paginée, filtre, détail, validation et erreurs.

**Validation de l'étape :** v2 respecte son format et ses filtres ; le comportement v1 reste identique.

### 6 — Déprécier v1 et livrer la documentation

- [ ] Créer `app/api/DeprecationMiddleware.php` et l'appliquer uniquement au groupe v1.
- [ ] Vérifier les en-têtes `Deprecation`, `Sunset` et `Link` sur v1, et leur absence sur v2.
- [ ] Vérifier qu'une URL comme `/api/v9/consultations` répond en JSON `404`.
- [ ] Écrire `docs/API.md` : routes et verbes, descriptions, codes HTTP, exemples `curl`, formats v1/v2, différences, calendrier de retrait et consigne de migration.
- [ ] Compléter [`Suivi-TP-Webservice.md`](./Suivi-TP-Webservice.md) : preuves curl, exercice de compatibilité, questions, difficultés, usage IA, répartition du binôme et bilan.
- [ ] Exécuter les scripts v1 et v2, puis refaire les vérifications des pages HTML et des droits d'accès.
- [ ] Relire `git diff`, committer les étapes avec des messages explicites, puis poser le tag final `v1.0-api`.

**Validation finale :** API documentée et démontrable ; tests v1/v2 réussis ; pages existantes toujours opérationnelles ; suivi et tag final présents.

## À garder hors priorité

- [ ] Facultatif : `GET /api` décrivant les versions et leur état.
- [ ] Facultatif : en-tête `X-API-Version`.
- [ ] Facultatif : négociation de version via `Accept`.
- [ ] Facultatif : OpenAPI/Swagger.

Ne démarrer ces améliorations qu'après les tests, la documentation et les livrables obligatoires.
