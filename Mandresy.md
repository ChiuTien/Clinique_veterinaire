# Initalisation du projet

Coucou Vanella, juste pour nous guider entre nous, j'ai decider de mettre ce systeme de chat  
afin de pouvoir bien retracer mes modifications et de faire des proposition d'avancement sur  
le projet. C'est aussi un nouveau moyen qu'on va tester pour faire des projets si ca te va bien sur.

## Mes modification

C'est un porjet Flight php, et juste pour rappelle, tu devras lire le README.md du projet pour  
connaitre les points importants et comment lancer le projet, c'est de l'anglais assez facile.  
Ensuite tu comprendras que c'est dans app/config/config.php qu'on donne les premieres   configuration lier a la base de donne du projet (pour notre cas ca sera SQLite).  
Apres ca, ces configurations seront utiliser dans app/config/service.php, ca parait compliquer  
mais la il faut juste comprendre trois ligne (87,90,91).

## Etape 1: Authentification

Ici on nous demande de faire une bonne `Authentification`, il nous donne deja l'essentiel a  
repecter, on ne va pas encore reflechir ca sera un projet sur quoi, on va juste faire ce qu'  
il nous dit de faire

### Les pages

1. Page de login (utilisateur_log,utilisateur_mdp) [Vanella]
2. Page d'inscription (utilisateur_log,utilisateur_mdp,utilisateur_email) [Mandresy]

### La base de donnee

J'ai deja initialiser la base (n'hesite pas a lire la documentation SQLITE dans kiwix), c'est  
dans app/database/base.db (tu devrais pouvoir l'utiliser aisement).  
Les tables sont dans app/database/SQL/table/table.sql.

### NB:

Finissons d'abord ces pages, ensuite on verra la suite, n'oubli pas de creer une branche avant de faire des changements, de commit, et si possible au mieux, fait des pull request mais ne   
les merges pas encore BISOUS !!!

### Mise au point

Bon, j'ai ameliorer quelque truc pour que le site soit plus coherent(j'ai arranger ce qu'on  
a fait pour que ca colle quoi). Ne m'en veux pas j'ai un peu ameliorer ta page et rajouter  
des liens, c'est deja tres bien, maintenant on pouvoir s'attaquer au metier.  
Et aussi j'ai alleger Route.php, lis le et tu comprendras

### Metier 1

On a deja la table qu'il nous faut. Mais pour respecter le truc que Mr nous demande il faut  
qu'on hash les mots de passes.

1. Utilisateur.php [Vanella] (inspire toi de la table)
2. AuthController.php [Mandresy] (dans app/controllers)
   1. loginController() [Vanella] (C'est une methode ein, a toi d'ajouter les attributs) 
   2. inscriptionController() [Mandresy]

C'est la premiere partie du metier, des methodes qui vont controller les valeurs envoyer par  
les clients, n'hesite pas a mettre beaucoup de condition, il faut que les valeurs soient bien  
controller depuis le serveur

### Metier 2

Bon, on a deja beaucoup avancer et notre systeme d'authentification peut deja controller les  
parametre envoyer par le client, mais il s'arrete la. L'etape suivante sera donc de traiter  
ces parametre avec un AuthService. Ici le plus dure sera de gerer le hashage des mots de passe  
avant de les mettres en base, et la gestion du temps de session.  

Pour faire simple, le mot de passe ne doit pas etre ecris en claire dans la base, il faut le  
hasher avant de l'inserer, et lors de la connexion je ne sais pas encore s'il faut le dehasher  
on demandera a Chat sur ca je pense. Mais aussi la Session, creer une session n'est pas si  
difficile mais il faut mettre un delai, c'est a dire que si l'utilisateur ne fait rien pendant  
5 min on va dire, la Session s'expire et il doit se reconnecter. Tous ca sera dans AuthService.php.  

1. AuthService.php (Comme tout a l'heure je le creer en avance dans services/authentification/AuthService.php)
   1. hasherMotDePasse() [Vanella] (Cette methode dois simplement hasher le mdp et retourner  ce hash)
   2. verifierMotDePasse() [Mandresy] (Ici on ne peux pas dehasher un mdp, on compare la version hasher avec une autre non hasher, elle doit juste retourner true ou false)
   3. inscrire() [Vanella] (Tu dois d'abord hasher le mdp avant de l'inserer en base n'oublie pas et verifie le login, lis jusqu'en bas et tu comprendra)
   4. connecter() [Mandresy]
2. Utilisateur.php
   1. getByLogin() [Vanella] (Je vais modifier la table pour que le login soit unique a chaque utilisateur et tu vas devoir verifier si le login existe deja avant de l'inscrire)

### NB:

J'ai deplacer AuthController.php dans controllers/authentification/
J'aime bien comment tu as fait le crud mais si possible est ce que tu pourrais les mettres dans des try catch et faire monter une exception au cas ou stp. Merci BISOUS !!

### Metier 3

Tres bien, ca va se compliquer mais je prefere depenser du temps pour apprendre et avancer  
suremment que de tous skiper au plus vite, maintenant il ne nous restes plus que la gestion  
de session et la liaison de tous ce qu'on a deja fait jusqu'a maintenant/

1. AuthController.php
   1. inscriptionController() [Vanella] (La methode est deja la, mais tu vas devoir appeler inscrire et tu vas aussi devoir appeler utilisateur->create pour inserer dans la base)
2. table.sql (dans app/database/table) [Vanella]
   1. Il faudra que tu ajoutes une table tentative [Vanella]
      1. id text (clee primaire)
      2. compteur_echec integer non null default 0
      3. temps_blocker integer non null default 0
      4. modifier_a integer non null default 0
3. tentativeModel.php (dans models/authetification)[Mandresy]
   1. getById() [Mandresy]
   2. save() [Vanella]
   3. reset() [Mandresy]

Bon, je vais t'expliquer, avant de lier la connexion avec la page il faut gerer deux choses:  
la session de l'utilisateur qui vient de se connecter, et les tentatives de connexion d'une  
personne. Ici on se concentre le le comptage de la tentative des personnes.  

La table tentative prend comme id le login de l'utilisateur, le compteur echec nous permet de  
savoir combien de fois il a echouer, temps_blocker nous dis combien de temps il a ete blocker  
parcequ'on va figer un temps de blocage apres et modifier_a nous dis juste quand est ce que  
cette ligne a ete modifier.

On a besoin que de trois methodes pour l'instant , noublie pas les try catch. Apres on se concentrera sur la session et le temps de session et on pourra enfin lier le tout

## Etape 2: Gestion des roles

Afin de distinguer un patron d'un simple utilisateur, on va creer une table appart pour les  
differents roles. Chaque utilisateur aura droit a un seul role et un role ne peut etre  
attribuer qu'a un seul utilisateur. De cette regle, on pourra proteger les pages par roles  
`Rajouter des drois d'action` et aussi des propriete de donner.

### Base de donnee

1. table.sql
   1. Rajouter une table roles(id, libelle) [Mandresy]
   2. Rajouter une colonne dans la table utilisateur (utilisateur_role) [Vanella]
2. UtilisateurModel.php [Mandresy]
   1. Il faut rajouter la nouvelle colonne dans les requetes
3. RoleModel.php
   1. Il faut juste une methode getById() et getAll() [Vanella]