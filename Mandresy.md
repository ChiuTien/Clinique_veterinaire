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