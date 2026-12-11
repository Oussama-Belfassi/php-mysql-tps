# PHP & MySQL : Travaux Pratiques

Six travaux pratiques de développement web dynamique avec **PHP** et **MySQL** : CRUD, CAPTCHA, chat, validation de formulaire, authentification par session et upload de fichiers.

## Organisation du dépôt

Chaque TP a sa propre branche. La branche `main` contient le projet complet.

| Branche | TP | Fichiers principaux | Notions |
|---|---|---|---|
| `tp01-crud` | CRUD | `crud.php` | PDO, requêtes préparées, INSERT / SELECT / UPDATE / DELETE |
| `tp02-captcha` | CAPTCHA | `captcha.php`, `captcha_img.php`, `captcha_img_generator.php`, `captcha_image.php` | Génération aléatoire, `$_SESSION`, GD |
| `tp03-chat` | Chat | `chat.php` | POST, persistance MySQL, horodatage |
| `tp04-formulaire` | Formulaire | `formulaire.php` | `preg_match`, `filter_var`, `htmlspecialchars` |
| `tp05-session` | Session | `auth.php`, `login.php`, `profil.php`, `logout.php`, `session.php` | `session_start`, `password_verify`, `session_destroy` |
| `tp06-upload` | Upload | `upload.php`, `uploads/` | `$_FILES`, contrôle du type et de la taille |

Chaque branche contient aussi les fichiers communs : `config.php`, `config_helpers_fallback.php`, `header.php`, `footer.php`, `index.php`, `assets/` et `schema.sql`.

### Changer de branche

```bash
git clone https://github.com/Oussama-Belfassi/php-mysql-tps.git
cd php-mysql-tps
git branch -a              # liste des branches
git checkout tp03-chat     # se placer sur le TP voulu
git checkout main          # revenir au projet complet
```

## Prérequis

- PHP 8 ou plus
- MySQL / MariaDB
- Extension **GD** de PHP (CAPTCHA image)
- XAMPP, WAMP ou MAMP
- Connexion Internet : Bootstrap 5 et Bootstrap Icons sont chargés par CDN

## Installation

1. Copier le dossier du projet dans `htdocs` (XAMPP / MAMP) ou `www` (WAMP), par exemple `htdocs/php_tps`.
2. Démarrer Apache et MySQL.
3. Importer `schema.sql` dans phpMyAdmin pour créer la base et les tables.
4. Adapter les identifiants de connexion dans `config.php` :
   - XAMPP / WAMP : utilisateur `root`, mot de passe vide
   - MAMP : utilisateur `root`, mot de passe `root`
5. Ouvrir <http://localhost/php_tps/> : la page d'accueil donne accès aux 6 TP.

## Comment fonctionne chaque TP

### TP01 : CRUD
Gère des enregistrements dans MySQL avec PDO et des requêtes préparées. On y trouve un formulaire d'ajout, un tableau avec recherche ou tri, une page d'édition pré-remplie et une suppression avec confirmation.

### TP02 : CAPTCHA
Un défi aléatoire (calcul ou code image) est généré puis stocké dans `$_SESSION`. À l'envoi du formulaire, la réponse est comparée au défi enregistré. En cas d'échec, un message d'erreur s'affiche et un nouveau défi est généré. Un bouton permet de le rafraîchir. L'image est produite par `captcha_img_generator.php` (extension GD).

### TP03 : Chat
L'utilisateur choisit un pseudonyme, puis publie des messages enregistrés en base avec la date et l'heure. Seuls les N derniers messages sont affichés, dans l'ordre chronologique, avec actualisation automatique ou manuelle.

### TP04 : Formulaire
Validation côté serveur : champs obligatoires, format de l'e-mail (`filter_var`), robustesse du mot de passe (`preg_match`). Les erreurs sont affichées sous chaque champ, les valeurs valides sont conservées, et les sorties sont protégées contre le XSS avec `htmlspecialchars()`. Un récapitulatif s'affiche après validation.

### TP05 : Session
Le formulaire de connexion vérifie l'identifiant et le mot de passe haché. `auth.php` protège les pages privées et redirige les visiteurs non connectés vers `login.php`. `profil.php` affiche le profil de l'utilisateur, et `logout.php` détruit la session.

**Comptes de démonstration :**

| Identifiant | Mot de passe |
|---|---|
| `admin` | `ensa2024` |
| `etudiant` | `ensa2024` |

### TP06 : Upload
Envoi de fichiers via `$_FILES` avec vérification du type et de la taille. Les fichiers sont enregistrés dans `uploads/`, dont le `.htaccess` empêche l'exécution de scripts.

## Structure du projet

```
php_tps/
├── assets/                  # CSS et JavaScript
├── uploads/                 # fichiers envoyés (TP06)
├── config.php               # connexion à la base de données
├── config_helpers_fallback.php  # fonctions utilitaires partagées
├── header.php / footer.php  # gabarit commun
├── index.php                # page d'accueil
├── schema.sql               # structure et données initiales
└── crud.php, captcha*.php, chat.php, formulaire.php,
    auth.php, login.php, profil.php, logout.php, session.php, upload.php
```

## Auteur

Oussama Belfassi
