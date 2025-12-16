# Structure MVC actuelle

Cette table récapitule les fichiers applicatifs après réorganisation, leur nouveau chemin et leur rôle principal.

| Rôle | Fichier | Description |
| --- | --- | --- |
| Routeur / Contrôleur | `htdocs/index.php` | Point d'entrée frontal qui répartit les routes HTTP vers les contrôleurs ou rend les vues. |
| Contrôleur | `htdocs/app/controllers/PageController.php` | Sérialise les pages côté serveur : prépare les données des modèles et inclut les vues. |
| Contrôleur | `htdocs/app/controllers/AuthController.php` | Gère l'authentification (login/logout/enregistrement). |
| Contrôleur | `htdocs/app/controllers/SessionController.php` | Met à jour l'état de session pour la messagerie (sélection du chat). |
| Contrôleur | `htdocs/app/controllers/AccountController.php` | Orchestration des mises à jour du compte et des uploads de photo de profil avant de déléguer au modèle. |
| Modèle | `htdocs/app/models/AccountModel.php` | Accès aux données et mises à jour du compte utilisateur. |
| Modèle | `htdocs/app/models/MessageModel.php` | Accès et écriture des conversations, pièces jointes et discussions (retourne désormais des données sans générer de HTML). |
| Modèle | `htdocs/app/models/AdminModel.php` | Lecture des contenus administrables (CGU, mentions légales). |
| Modèle | `htdocs/app/models/database.php` | Script d'initialisation de base de données qui charge les dumps SQL depuis `htdocs/database`. |
| Vue | `htdocs/app/views/home.php` | Page d’accueil publique. |
| Vue | `htdocs/app/views/registration.php` | Formulaire d’inscription. |
| Vue | `htdocs/app/views/account.php` | Tableau de bord du compte utilisateur. |
| Vue | `htdocs/app/views/messaging.php` | Interface de messagerie et conversations. |
| Vue | `htdocs/app/views/favorite.php` | Page des favoris. |
| Vue | `htdocs/app/views/admin.php` | Panneau d’administration. |
| Vue | `htdocs/app/views/legal-notice.php` | Mentions légales. |
| Vue | `htdocs/app/views/tos.php` | Conditions générales d’utilisation. |

## Composants partagés

- `htdocs/app/helpers/global.php` : initialise la session, charge les feuilles de style/scripts globaux et expose les utilitaires partagés.
- `htdocs/app/helpers/helper.php` : fonctions utilitaires (chemins, affichage console, helpers d’UI). Ces fichiers sont inclus par les vues/contrôleurs ci-dessus.

## Autres répertoires présents (inchangés)

Pour situer les ressources non applicatives qui étaient déjà présentes dans le projet :

| Répertoire | Rôle / Contenu |
| --- | --- |
| `htdocs/asset` | Images, feuilles de style et scripts statiques déjà utilisés par les vues. |
| `htdocs/source` | Sources statiques (HTML et JS) qui servent de base ou d’inspiration aux vues PHP. |
| `htdocs/error` | Pages d’erreur HTTP (ex. 404) non modifiées par la réorganisation MVC. |
| `htdocs/extern` | Dépendances externes (bibliothèques tierces) chargées côté client. |
| `htdocs/extra` | Ressources additionnelles (ex. documents ou contenus téléchargeables) laissées à leur emplacement d’origine. |
| `htdocs/user` | Données et fichiers propres à l’utilisateur (ex. pièces jointes) conservés tels quels. |
| `htdocs/debug.*` / `htdocs/config.ini` / `htdocs/favicon.ico` | Fichiers de configuration ou d’outillage inchangés. |
| `htdocs/database` | Jeux de données SQL (structure, CGU/mentions légales, démo) chargés par `database.php`; déplacés hors du dossier modèle pour clarifier la séparation MVC. |
