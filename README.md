# Le Projet HypAIR

Voici le projet de l'application HypAIR, Wouhou !! 🥳

- Lien du site en production : https://hypair.imt-ne.fr/

- Lien du site en développement : https://dev-hypair.imt-ne.fr

## Contacts

Voici une liste de contacts si vous voulez des renseignements venant d'anciens de l'AIR :

- **Arthur Mata** : Le projet HypAIR en général
- **Lucas Naury** : PWA, Docker, Notifications
- **Mathilde Pascal** : Framework Laravel

## Hébergement du site
HypAIR est hébergé sur un serveur externe chez **OVH**, et tourne dans un container Docker.

## Technologies utilisées

- Concernant le *backend*, HypAIR est développé avec le framework PHP **Laravel** (version 9). La documentation est disponible sur le [site officiel de Laravel](https://laravel.com/docs/9.x).
- Le *frontend* est fait à l'aide de **Blade**, fourni avec Laravel. Voir la documentation de Blade [ici](https://laravel.com/docs/9.x/frontend#php-and-blade).
- HypAIR fait également appel à **CerbAIR**, plateforme d'authentification liée au LDAP de l'école.

# Prérequis
Pour faire fonctionner le site sur votre propre ordinateur, il vous faut au préalable :
- Un IDE (par exemple VS Code ou PHP Storm)
- PHP (version 8.1 au minimum)
- Composer
- NodeJS
- Une base de données MariaDB (ou MySQL)
- Git
- Un serveur web (Apache ou Nginx)

## Installation des prérequis sous Windows
Cette section explique de manière détaillée comment se munir de tous les éléments cités précédemment. Plusieurs solutions sont par ailleurs possibles. En voici une, utilisant une **Pile WAMP** (Windows - Apache - MySQL - PHP), en partant de zéro.

Voir le lien vers la [doc spécifique à Windows](/Docs/Installation_windows.md).

### • VS Code
**VS Code** est un éditeur de texte, qui peut être transformé en IDE via des extensions permettant de compiler des fichiers sources.
Le logiciel peut être télécharger sur le [site officiel](https://code.visualstudio.com/).

Une fois installé, depuis l'interface de VS Code, vous pouvez télécharger les extensions suivantes, qui ne sont pas nécessaires, mais peuvent faciliter la vie :
- PHP (All-in-One PHP support) : fournit des aides pour coder en PHP
- Laravel Snippets : fournit des raccourcis de code liés à la syntaxe de Laravel
- JavaScript (ES6) code snippets : permet de développer en javascript plus facilement
- Prettier - Code formatter : pour l'esthétique du code
- Color Highlight : pour visualiser les couleurs *RGB* directement dans votre code

### • WampServer
**WampServer** est un logiciel gratuit fournissant une bonne partie des outils nécessaires pour faire fonctionner un projet Laravel sous Windows.

En vous rendant sur le [site officiel](https://www.wampserver.com/), vous pouvez télécharger la dernière version pour *Windows 64 bits*, puis l'installer. Si vous ne voulez pas remplir le formulaire qui apparaît sur le site, il y a un petit bouton *passer au téléchargement direct*.

Lors de l'installation, vous pouvez laisser le chemin par défaut (à la racine de votre disque). Vérifiez qu'il y a bien PHP 8.1 dans les paramètres d'installations. Vous pouvez laisser tout le reste par défaut.

Une fois l'installation terminée, si ce n'est pas déjà fait, lancez WampServer 64. Ensuite, il faut désactiver MySQL, pour seulement laisser MariaDB (qui est un équivalent). Pour cela, sur l'icône verte de Wamp dans votre barre des tâches, faites clic droit > `paramètres wamp` > décocher `autoriser MySQL`.

Pour accéder à votre base de données (comme en cours de SGBD), faites un clic gauche sur l'icône, puis lancez **PhpMyAdmin**. Puis connectez-vous avec le login `root` et sans mot de passe.

### • PHP
PHP est déjà fourni avec WampServer, et contient toutes les extensions PHP nécessaires. Cependant, il faut modifier vos variables d'environnement pour que la commande `php` soit reconnue dans votre terminal.

Pour cela, via l'explorateur de fichiers, allez dans votre dossier `wamp64` (celui indiqué lors de l'installation). Dans le dossier `wamp64/bin/php`, vous trouverez plusieurs versions de PHP. Ouvrez un dossier dont la version de php commence par 8.1, par exemple `php8.1.0`. Copiez le chemin de ce dossier en cliquant dans la barre du haut.

Ensuite, tapez "variables" dans votre barre de recherche, et cliquez sur `Modifier les variables d'environnement système`. Puis cliquez sur `variables d'environnement` en bas de la fenêtre. Cliquez sur `Path` puis `Modifier`. Faites `Nouveau`, et collez le chemin que vous avez copié précédemment. Si jamais un chemin similaire est présent dans cette liste, et qu'il mène vers une version antérieure de PHP, supprimez-le. Vous pouvez ensuite valider et fermer toutes ces fenêtres.

Pour vérifier que PHP est reconnu, ouvrez un terminal de commande, et tapez `php -v`. S'il n'y a pas d'erreur, cela a fonctionné :)

Sinon, le fait de redémarrer l'ordinateur suffit parfois à régler le problème...

**Remarque :** Pour tester les notifs sur PC, il faut suivre le [tuto suivant](https://gist.github.com/nhatnx/7ac83423f7d4e51b713f4dfde03f38c5) pour ajouter un certificat SSL à votre php

### • Composer
Rendez-vous sur le [site de Composer](https://getcomposer.org/download/), et cliquez sur `Composer-Setup.exe` pour télécharger **Composer**.
Lancez l'installation, et veillez à ce que la version que vous avez dans votre Path soit bien renseignée, pour que Composer puisse l'utiliser.

Pour vérifier le bon fonctionnement de Composer, ouvrez un terminal et tapez `composer`.

### • NodeJS

Pour installer NodeJS, rendez-vous sur la [page GitHub de nvm](https://github.com/coreybutler/nvm-windows/releases) (qui est un gestionnaire de versions de Node). Télécharger le fichier `nvm-setup.exe`, un peu plus bas sur la page. Terminez l'installation.

Dans un terminal, tapez `nvm install 22`. Une fois l'installation de Node terminée, tapez `nvm use 22` pour utiliser cette version de manière permanente.

### • Git
Rendez-vous sur le [site de Git](https://git-scm.com/) et téléchargez-le. Laissez tous les paramètres par défaut lors de l'installation.

## Clonage du repository

Cliquez sur le bouton `clone`sur GitLab (en haut à droite), et copiez le lien en-dessous de `clone with https`. Puis, ouvrez **Git Bash** à l'endroit où voulez importer le projet sur votre ordinateur, et tapez `git clone <lien>`, en remplissant **<lien>** par ce que vous venez de copier.
Vous n'avez plus qu'à ouvrir le projet sur votre IDE, taper `git pull` dans le terminal et vérifier que votre *branche main*  est à jour :)

## Mise en place
Dupliquez le fichier `.env.example`, et appelez-le `.env`.

Modifiez les lignes suivantes (si nécessaire)
- `APP_ENV=local`
- `APP_DEBUG=true`
- `DB_HOST=localhost`
- `DB_PORT=3307` : le port de MySQL est visible en ouvrant PhpMyAdmin (il est possible qu'il soit different de 3307)
- `DB_DATABASE=HypAIR` : le nom de votre base de données 
- `DB_USERNAME=root` : l'identifiant pour vous connecter à PhpMyAdmin

Ensuite, tapez les commandes suivantes :
- `npm install`
- `composer install`
- `php artisan key:generate`
- `php artisan storage:link`
- `php artisan migrate:fresh`
- `php artisan db:seed`

Pour finir, et **ce qui suit est valable chaque fois que vous voudrez faire fonctionner HypAIR sur votre machine**, tapez :
- `npm run prod` pour compiler les fichiers liés aux dépendances de Node (notamment les feuilles de style *sass*)

**OU**
- `npm run watch` pour que la compilation des fichiers s'effectue automatiquement dès que vous sauvegardez un fichier (Ctrl+S)

**PUIS**
- `php artisan serve` pour lancer le serveur local

Vous pouvez alors faire `Ctrl + clic gauche` sur l'URL qui s'affiche dans la console pour vous rendre sur HypAIR !!!

*Remarque* : Si la PWA ne fonctionne pas, essayez `php artisan view:clear`.

## Notifications

Pour pouvoir envoyer des notifications aux utilisateurs, nous sommes obligés de passer par un tiers, qui est [Firebase Cloud Messaging](https://firebase.google.com/docs/cloud-messaging?hl=fr).

### Fonctionnement général

1. L'utilisateur (client web) envoie une requête à FCM pour obtenir un `registrationToken` *(identifiant unique qui correspond à sa machine)*.
2. Lorsqu'il le reçoit, il envoie une requête à notre serveur, avec son `registrationToken`, pour qu'on puisse le sauvegarder.
3. Le serveur s'occupe alors de **souscrire** l'utilisateur à certains **topics** *(ex: `posts`, `events`...)* auprès de FCM. 
> Les topics permettent d'envoyer une notification à tous les utilisateurs souscris à un topic. Pour l'instant, on souscrit par défaut aux topics `posts` et `events`. A terme, on pourra faire un topic par asso et notifier que ceux qui sont abonnés à l'asso qui poste.

### Console Firebase

Puisqu'on utilise un serveur tiers, il est nécessaire de s'y connecter avec des **identifiants**.

Sur la [console Firebase](https://console.firebase.google.com/), avec le compte Google de l'AIR [air.imtne@gmail.com](mailto:air.imtne@gmail.com) *(voir avec le bureau pour le mdp si nécessaire)*, **2 applications** ont été crées :
- `hypair-imt` : qui correspond à l'application **EN PRODUCTION** *(uniquement sur [hypair.imt-ne.fr](https://hypair.imt-ne.fr))*
- `hypair-dev` : qui correspond à l'application **EN DEV** *(sur [dev-hypair.imt-ne.fr](https://dev-hypair.imt-ne.fr) mais aussi en **local** sur vos machines)*


C'est là dessus que vous pourrez récupérer les identifiants de connexions, clés d'API...

### Mise en place sur une machine

Pour setup les notifications sur une machine, il faudra donc :
- Activer les notifications avec la variable d'environnement suivante : `NOTIFICATIONS_ENABLED=true`
- Changer le driver de cache : `CACHE_DRIVER=database`
- Définir les variables suivantes `FCM_VAPID_PUBLIC_KEY` et `FCM_VAPID_PRIVATE_KEY` **correspondant à la bonne application**
- Récupérer les fichiers `firebase_credentials.json` et `firebase_config.js` **correspondant à la bonne application** et les placer dans le dossier `resources/notifications`

> ⚠️ **ATTENTION A NE PAS UTILISER LES IDENTIFIANTS DE L'APPLICATION DE PROD EN LOCAL** ⚠️  
> Sinon, toutes les notifications qui seront générées sur vos machines locales (posts de tests...) seront envoyées à **TOUS** les utilisateurs

Pour obtenir ces fichiers, demandez au bureau.

Finalement, pour lancer le **scheduler** qui s'occupe d'envoyer les notifications tous les quarts d'heure, lancez la commande

```bash
php artisan schedule:work
```

> Sur le serveur avec Docker, le service `scheduler` s'en charge (voir la section Production).

# Production avec Docker et MariaDB

> ⚠️ Cette configuration est **nouvelle et à tester** (sur le site de dev d'abord). Avant de remplacer le container actuel `hypair_laravel`, sauvegardez la base et les fichiers de `storage`, puis importez-les dans les nouveaux volumes, qui sont vides au départ.

Fichiers utilisés : `Dockerfile.prod`, `compose.prod.yaml` et `.dockerignore`, à la racine du projet.

## Services

| Service | Rôle |
|---|---|
| `db` | Base MariaDB |
| `migrate` | `php artisan migrate --force`, à chaque déploiement |
| `app` | Serveur web (FrankenPHP) |
| `scheduler` | `php artisan schedule:work` (remplace le `cron`) |

Les fichiers front sont compilés par `npm run prod` pendant la construction de l'image.

## Première installation

1. Créez le `.env` sur le serveur, avec au minimum :

```ini
APP_ENV=production
APP_DEBUG=false
APP_KEY=
APP_URL=https://hypair.imt-ne.fr
SERVER_NAME=hypair.imt-ne.fr
DB_CONNECTION=mysql
DB_HOST=db
DB_PORT=3306
DB_DATABASE=HypAIR
DB_USERNAME=hypair
DB_PASSWORD=mot_de_passe_long
NOTIFICATIONS_ENABLED=true
CACHE_DRIVER=database
FCM_VAPID_PUBLIC_KEY=
FCM_VAPID_PRIVATE_KEY=
```

`DB_CONNECTION=mysql` est normal : Laravel 9 utilise ce pilote pour MariaDB.

2. Reprenez l'`APP_KEY` de la production actuelle. Pour une installation neuve seulement, générez-en une :

```bash
docker compose -f compose.prod.yaml run --rm --build --no-deps app php artisan key:generate --show
```

3. Placez `firebase_credentials.json` et `firebase_config.js` (application `hypair-imt`) dans `resources/notifications`.

Si un reverse proxy occupe déjà les ports 80 et 443 du serveur, mettez `SERVER_NAME=:80`, remplacez les ports de `app` par `"8080:80"` et faites pointer le proxy vers ce port.

## Mettre à jour la production

- Changer le numéro de version des liens CSS dans les layouts, si nécessaire
- Sauvegarder la base de données
- Se connecter en SSH au serveur, puis `cd ../home/services/hypair/src`
- `git pull` (ou `git checkout <sha>`)
- `docker compose -f compose.prod.yaml up -d --build`
- Vérifier le site et les journaux : `docker compose -f compose.prod.yaml logs -f app`

> **Ne jamais lancer `migrate:fresh` en production** : la commande efface toute la base.

## Reset des campus & promotions

Chaque année il faudra supprimer la promotion et les campus des utilisateurs, pour les forcer à choisir à nouveau (en cas de changement par rapport à l'année précédente). Pour ce faire, éxécutez les requêtes SQL suivantes (sauvegarder la DB avant au cas où) :
```sql
UPDATE `users` SET `promo` = NULL; 
DELETE FROM sites_users;
```

# Comment utiliser Git dans le projet ?
Git est un outil qui va faciliter le travail à plusieurs sur un même projet et permettre de charger une version antérieure si besoin.

Dans une console (comme **GitBash** qui est installée en même temps que git), il est possible de taper des commandes pour utiliser les fonctionnalités de git (attention, pour ce faire il faut être situé dans le dossier du projet). Cependant, dans l'interface graphique de VS Code, il existe déjà plusieurs boutons permettant d'utiliser git sans ouvrir de terminal. Il est également possible d'utiliser GitHub Desktop pour avoir une vue globale sur ses projets.

Il est courant de travailler sur une branche séparée et dédiée à la fonctionnalité que l'on souhaite implémenter. Cela permet d'éviter la plupart des conflits de code, et de ne pas impacter directement les autres développeurs en cas de problèmes.

## Créer une nouvelle branche
- Cliquer sur la branche actuelle en bas de VS Code (probabalement `main`)
- Cliquer sur `create new branch from...`
- Sélectionner la branche de départ (`origin/main` la plupart du temps)
- Donner un nom à sa branche
- Cliquer sur le nuage en bas pour publier la branche, et la rendre accessible à tous

> Dans le cadre d'HypAIR, on nommera les branches
> - `fonctionnalite/nom_de_la_fonctionnalite` pour une nouvelle fonctionnalité
> - `fix/nom_du_fix` pour une correction de bug (si le bug est simple, on pourra directement modifier `main`)


## Faire des commits
Un commit regroupe une ou plusieurs modifications de lignes de code dans des fichiers. Faire un commit signifie sauvegarder ses modifications sur sa branche. Une sorte de checkpoint est créé.

- Cliquer sur le menu git à gauche de VS Code (intitulé `Source Control`)
- Cliquer sur le `+` pour ajouter toutes les modifications à la file d'attente
- Donner une description très courte à son commit
- Cliquer sur `commit`

 Attention, pour l'instant celui-ci n'existe qu'en local, sur votre machine. Pour le mettre à jour sur GitLab et le rendre accessible à tous les autres :

- Cliquer sur `Synchronize changes` pour publier ce commit

## Faire une merge request
Les merge requests sont des demandes de fusion de deux branches, la plupart du temps `main` et une autre branche. Cela permet notamment de récupérer les modifications faites sur une branche `fonctionnalite` dans la branche `main`.

- Aller sur [GitLab](https://gitlab.etu.imt-nord-europe.fr/)
- Cliquer sur `Merge requests`, puis `New merge request`
- Dans *source branch*, sélectionner la branche avec la nouvelle fonctionnalité
- Dans *target branch*, sélectionner la branche principale, la plupart du temps `main`
- Mettre une petite description des changements liés à la nouvelle branche et valider :)

## Changer de branche
- Cliquer sur sa branche actuelle en bas de VS Code
- Cliquer sur la branche qu'on souhaite charger

*ATTENTION* : S'il y a des modifications non sauvegardées et que vous changez de branche, elles risquent d'être perdues.

## Charger un ancien commit
- Aller sur [GitLab](https://gitlab.etu.imt-nord-europe.fr/)
- Ouvrir l'historique des commits en cliquants sur `History` en haut du repository
- Chercher le commit qui nous intéresse
- Copier le *SHA* en cliquant sur le bouton tout à droite d'un commit
- Ouvrir un terminal, par exemple celui intégré à VS Code
- Taper `git checkout <SHA>` en collant le **SHA** copié juste avant

# Notes sur les migrations
On a configuré le charset de mysql à `utf8mb4` et le collation à `utf8mb4_bin` pour pouvoir passer des *emojis* dans les requêtes.
Comme l'encodage UTF-8 classique est préférable pour les textes simples, il faut rajouter ces deux lignes à chaque création de chaque table, dans la fonction `Schema::create(...)` :
- `$table->charset = 'utf8';`
- `$table->collation = 'utf8_unicode_ci';`
