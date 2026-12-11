# Authentification

## Reinitialisation de mot de passe

Pour y acceder, on va faire tres simple, il y aura un lien dans la page de connexion pour  
reinitialiser le mots de passe, le formulaire de reinitialisation devra demander l'ancien  
mot de passe avant de definir la nouvelle, c'est a peu pres un melange de la connexion et  
de l'inscription.

### Cote affichage
1. login.php
   1. ajouter un lien pour rediriger vers reinitialisationMdp.php (choisi un nom plus court) [Mandresy]
2. reinitialisationMdp.php
   1. Forumlaire de saisie du login, de l'email, de l'ancien mdp et du nouveau mdp [Vanella]

### Cote controller
1. Dans AuthController.php
   1. Rajouter une methode qui controlle les valeurs envoyer via la page de reinitialisation [Mandresy]
   
### Cote service
1. Dans AuthService.php
   1. Ajouter une method (appeler par le controleur) qui va preparer l'update de la ligne concerner(Il doit donc appler UtilisateurModel.php) [Vanella]

### NB: Ne pas encore lier, on le fera apres

### Lisaison de tous ca...
1. La routes qui rediriges vers la pages de reinitialisation [Vanella]
2. La routes qui envoye les parametes de cette page doit appeler reinitialisationController() [Vanella]
3. La methode reinitialisationController() doit appeler la methodes dans AuthService() [Vanella]
4. Et AuthService doit appeler la methode update dans UtilisateurModel. [Vanella]

# Phase de test

Nous allons d'abord bien verifier et corriger les incoherences pendants cette phase de test.  
Nous allons inserer en base les quatres roles: visiteur, utilisateur, gestionnaire et  
alter table roles RENAME COLUMN liblelle TO libelle;administrateur.  

Ensuite, nous allons tester, les inscriptions, les connexions,et les reinitialisation des   
mots de passe

1. Inserer :
```sql
   INSERT INTO roles(libelle) VALUES ('Administrateur');
```
2. Test inscriptions et Connexion [Tous les deux]

## Gestion des autorisations

Avant d'entrer en profondeur, on va d'abord commencer a partager les differents pages qui  
seront accessible par different role, le plus simple serait de d'abord commencer par les  
page qu'un simple `visiteur` puisse acceder: accueil, services, contact, a propos.

### page
1. header.php (Dans views/include/) [Mandresy] (Barre de navigation, logos, etc)
2. accueil.php (Dans views/visiteur/accueil.php) [Vanella] (C'est juste une page vitrine mais bon c'est la page d'accueil du clinique donc faut rajouter des images et des descriptions)
3. service.php (Dans views/visiteur/) [Vanella] (C'est la page qui propose les services et les reservations de la clinique) 
4. footer.php (Dans views/include/) [Mandresy] (Contact, a propos , etc)
5. Dashboard.php [Vanella] (Juste une page static d'abord)
6. Gestionnaire.php [Vanella] (Juste une page static d'abord)
7. Utilisiateur.php [Vanella] (Juste une page static d'abord)

### Protection des pages:

Pour chaque pages on va mettre un systeme de protection qui consiste en deux etapes: verifier la session et verifier le role, si l'un des deux est refuser, on renvoit l'utilisateur dans  
la page antecedant

Pour ce faire, on va utiliser les middleware, ce n'est pas si compliquer en vrai,  
il faut d'abord le creer, puis l'appeler dans routes.php, on va donc beaucoup  
toucher aux route.

On va faire un middleware pour la verification de session deja

Et pour chaque role on fait un middleware dedier.

1. AdministrateurMiddleware.php [Mandresy]
2. GestionnaireMiddleware.php [Vanella]
3. UtilisateurMiddleware.php [Mandresy]

Notre prochaine etape est de refactoriser les routes pour corrsepondre a ca, 

1. Routes.php [Vanella] (Tu vas devoir reccreer les routes, et rajouter des middleware entre elle)

## Fonctionnalite 1 : consultation 

- creation de table 
                - animal : - animal_id
                           - animal_nom
                           - animal_categorie
                           - proprietaire_id
                - veterinaire : 
                            - id
                            - veterinaire_nom
                - consultation :
                                - consultation_id
                                - consultation_date
                                - veterinaire_id
                                - motif
  
                - proprietaire : 
                                - proprietaire_id
                                - proprietaire_nom
                                - proprietaire_adresse
                                - proprietaire_telephone
  
- creation de page de consultation , liste 
- crud de consultation 
- crud animal ... veterinaire ...

## Fonctionnalite 2 : gestion des rendez-vous 
- creation de table : 
          - 