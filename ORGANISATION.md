# Organisation du Projet Ça Roule

Ce document explique l'organisation des dossiers et fichiers du projet Ça Roule.

## Structure Racine

```
CaRoule/
├── ISEP/           # Dossier contenant les documents et prototypes ISEP
├── htdocs/         # Racine du site web
├── README.md       # Documentation principale (en anglais)
└── .gitignore      # Configuration Git
```

### Dossier ISEP

Le dossier `ISEP/` contient les documents et prototypes liés au projet académique :

- **Database UML.png** : Diagramme UML de la base de données
- **database.uml** : Fichier source du diagramme UML
- **calendar.png** : Image du calendrier du projet
- **Kazistem/** : Prototype ou ancien code de démonstration avec:
  - `ad.php` : Page de démonstration
  - `adController.php`, `adModel.php`, `adView.php` : Architecture MVC de démonstration
  - `db.php` : Configuration de base de données

### Dossier htdocs

Le dossier `htdocs/` est la **racine du site web**. C'est ici que se trouve tout le code de l'application.

```
htdocs/
├── index.php       # Point d'entrée, gère le routage des requêtes HTTP
├── config.ini      # Configuration de l'application
├── debug.php       # Outils de débogage
├── debug.html      # Interface de débogage
├── favicon.ico     # Icône du site
├── .htaccess       # Configuration Apache
├── app/            # Code de l'application (MVC)
├── asset/          # Ressources statiques (images, polices)
├── error/          # Pages d'erreur personnalisées
├── extern/         # Bibliothèques externes
├── extra/          # Ressources supplémentaires
├── source/         # Code source HTML/CSS/JS
└── user/           # Fichiers uploadés par les utilisateurs
```

## Structure Détaillée

### htdocs/app/ - Application MVC

L'application suit le **pattern MVC (Model-View-Controller)** :

```
app/
├── model/          # Modèles - Définissent la structure de la base de données
├── view/           # Vues - Décrivent comment les pages sont rendues
├── controller/     # Contrôleurs - Peuplent les vues selon les données du modèle
├── util/           # Utilitaires - Codes PHP réutilisables
└── config/         # Configuration de l'application
```

#### app/model/
Contient les fichiers qui définissent la structure de la base de données et les opérations de gestion des données.
- Inclut probablement `database.php` pour la gestion de la base de données
- `init_database.php` : Script d'initialisation/réinitialisation de la base de données

#### app/view/
Contient les fichiers PHP qui génèrent les pages HTML envoyées au navigateur.

#### app/controller/
Contient les contrôleurs qui :
- Récupèrent les données depuis les modèles
- Les traitent
- Les passent aux vues pour affichage

#### app/util/
Contient les fonctions et classes utilitaires réutilisables dans tout le projet.
- `global.php` : Inclut automatiquement `master.css`, `main.js` et `helper.php`
- `helper.php` : Fonctions d'aide courantes

### htdocs/asset/ - Ressources Statiques

```
asset/
├── font/           # Polices de caractères
└── image/          # Images du site
```

Contient les ressources statiques utilisées dans le site web :
- **font/** : Fichiers de polices personnalisées
- **image/** : Images, icônes, illustrations

### htdocs/source/ - Code Source Frontend

```
source/
├── hypertext/      # Fichiers HTML réutilisables (header, footer)
├── style/          # Fichiers CSS
├── script/         # Fichiers JavaScript
└── data/           # Données statiques
```

Contient le code HTML, CSS et JavaScript qui est inclus dans les vues :
- **hypertext/** : Composants HTML réutilisables (ex: `header.html`, `footer.html`)
- **style/** : Feuilles de style CSS (inclut `master.css`)
- **script/** : Scripts JavaScript (inclut `main.js`)
- **data/** : Fichiers de données statiques

### htdocs/error/ - Pages d'Erreur

```
error/
├── 403.php         # Erreur d'accès interdit
├── 404.php         # Page non trouvée
└── 500.html        # Erreur serveur
```

Pages d'erreur personnalisées pour améliorer l'expérience utilisateur.

### htdocs/extern/ - Bibliothèques Externes

```
extern/
└── zxcvbn.js       # Bibliothèque de validation de mot de passe
```

Scripts et bibliothèques provenant de sources externes.

### htdocs/extra/ - Ressources Supplémentaires

```
extra/
├── asset/          # Ressources supplémentaires
├── nkone/          # Ressources spécifiques (projet ou module)
└── three/          # Bibliothèque Three.js pour la 3D
```

Ressources et bibliothèques supplémentaires non essentielles au fonctionnement de base.

### htdocs/user/ - Fichiers Utilisateurs

```
user/
├── koenimail/      # Dossier utilisateur exemple
└── limail/         # Dossier utilisateur exemple
```

Répertoire de stockage des fichiers uploadés par les utilisateurs. Chaque utilisateur peut avoir son propre sous-dossier.

## Flux de Traitement d'une Requête

1. **index.php** reçoit la requête HTTP
2. Il analyse l'URL et route vers le bon **contrôleur** dans `app/controller/`
3. Le contrôleur interroge les **modèles** dans `app/model/` pour récupérer les données
4. Le contrôleur charge la **vue** appropriée dans `app/view/`
5. La vue inclut les ressources nécessaires depuis `source/` et `asset/`
6. La page HTML finale est envoyée au navigateur

## Création d'une Nouvelle Page

Référez-vous au template dans le README.md principal. Les étapes clés sont :

1. Créer un fichier PHP dans `app/view/`
2. Inclure `global.php` avec `require_once`
3. Lier les CSS et JS nécessaires depuis `source/`
4. Inclure les composants communs (header, footer) depuis `source/hypertext/`
5. Créer les contrôleurs et modèles associés dans `app/controller/` et `app/model/`

## Déploiement Local

Consultez la section "Local Deployment" dans le README.md pour les instructions d'installation avec XAMPP.

## Notes Importantes

- **Tout le site réside dans `htdocs/`**
- Le projet utilise l'architecture **MVC** pour séparer les préoccupations
- **`global.php`** doit être inclus dans chaque page pour accéder aux utilitaires communs
- Les fichiers uploadés par les utilisateurs vont dans **`user/`**
- La configuration se trouve dans **`config.ini`** à la racine de `htdocs/`
