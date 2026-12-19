# AJCDI - Développement local et communautaire

Plateforme institutionnelle présentant les axes d’intervention de l’AJCDI, sa démarche et les possibilités de collaboration. Le site comprend un espace public, un formulaire d’inscription et un portail privé.

**Contact :** [malolochristvie028@gmail.com](mailto:malolochristvie028@gmail.com) · [+243 979 743 220](tel:+243979743220)

## Langues du site

Le site public propose le français, l’anglais et le kiswahili dans le sélecteur de langue. Le choix est mémorisé dans le navigateur et conservé lors de la navigation entre les pages publiques. Les traductions sont intégrées au site; elles ne nécessitent pas de service de traduction externe.

## Références publiques et collaborations historiques

Les pages « Projets », « Partenaires », « À propos » et « Contact » reprennent des éléments du portefeuille et du blog publics de l’AJCDI, notamment des missions datées de 2009 à 2017, une publication de janvier 2018 sur l’Ituri et l’adresse du bureau de Kisangani. Les éléments sont attribués aux publications de l’organisation; ils ne constituent pas une vérification indépendante ni une preuve que les projets ou partenariats sont encore actifs. L’adresse de Kisangani est signalée comme à confirmer.

Sources AJCDI :
- [Historique et portefeuille d’expériences](https://ajcdi.blogspot.com/p/qui-sommes-nous.html)
- [Publication sur les activités en Ituri (20 janvier 2018)](https://ajcdi.blogspot.com/2018/01/blog-post.html)
- [Adresses publiées par l’AJCDI](https://ajcdi.blogspot.com/p/nos-adresses.html)

## Démarrage avec XAMPP

1. Copiez le dossier dans `C:\xampp\htdocs\AJCDI WEB`.
2. Démarrez Apache et MySQL dans le panneau XAMPP.
3. Créez la base `ajcdi`, sélectionnez-la dans phpMyAdmin, puis importez `database.sql`. En ligne de commande :

```sh
C:\xampp\mysql\bin\mysql.exe -u root -e "CREATE DATABASE IF NOT EXISTS ajcdi CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci"
C:\xampp\mysql\bin\mysql.exe -u root ajcdi -e "SOURCE C:/xampp/htdocs/AJCDI WEB/database.sql"
```

4. Ouvrez :

- Site public: http://localhost/AJCDI%20WEB/index.php
- Inscription: http://localhost/AJCDI%20WEB/inscription.php
- Connexion privée: http://localhost/AJCDI%20WEB/login.php

N'ouvrez pas `index.html` en double-cliquant dessus et n'utilisez pas Live Server pour lancer le site: ces méthodes ne traitent pas PHP et peuvent afficher le code source. Démarrez Apache dans XAMPP, puis utilisez l'adresse `http://localhost/AJCDI%20WEB/index.php`.

## Configuration du compte administrateur

Les mots de passe de démonstration ne sont plus intégrés au dépôt. Pour activer un compte administrateur local, définissez ces variables dans PowerShell avec votre adresse et un mot de passe unique:

```powershell
setx AJCDI_ADMIN_EMAIL "votre-adresse@gmail.com"
setx AJCDI_ADMIN_PASSWORD "choisissez-un-mot-de-passe-unique"
```

Redémarrez Apache après avoir défini les variables. Sur l’hébergeur, configurez-les dans les variables privées du service PHP; ne les ajoutez jamais au dépôt GitHub. Les comptes des autres rôles doivent être créés dans MySQL.

## Vérification Gmail à deux étapes

1. Activez la validation en deux étapes sur votre compte Gmail.
2. Créez un **mot de passe d’application Gmail** depuis la sécurité Google.
3. Dans Windows, définissez les variables suivantes ou copie les valeurs dans `mail-config.php` local:

```powershell
setx AJCDI_GMAIL_APP_PASSWORD "mot-de-passe-dapplication"
```

Redémarrez Apache après avoir changé les variables. `mail-config.php` est ignoré par Git et ne doit pas être publié.

Le compte `malolochristvie028@gmail.com` est préconfiguré comme expéditeur et destinataire des notifications de candidatures et des codes de connexion. Il ne reste qu’à définir `AJCDI_GMAIL_APP_PASSWORD` avec un mot de passe d’application Gmail. Sur Railway, ajoutez cette variable dans les variables privées du service PHP; ne la partagez pas dans le chat et ne la poussez pas sur GitHub. Le compte Gmail doit avoir la validation en deux étapes activée.

MTN ou Vodacom permettent uniquement la connexion Internet. Ils ne sont pas utilisés pour envoyer le code Gmail. Pour envoyer par SMS MTN/Vodacom, il faut ensuite un abonnement API officiel de l’opérateur.

## Publication sur GitHub

GitHub sert à stocker le code, mais GitHub Pages n'exécute ni PHP ni MySQL. L’adresse [GitHub Pages actuelle](https://christvie028.github.io/AJCDI-WEB/) ne sert que les fichiers statiques: les formulaires PHP, les inscriptions et l’espace privé nécessitent le service Railway.

Sur l'hébergement, créez la base de données et importez `database.sql`, puis configurez ces variables d'environnement avec les identifiants fournis par l'hébergeur:

```text
AJCDI_DB_HOST=adresse-du-serveur-mysql
AJCDI_DB_PORT=3306
AJCDI_DB_NAME=nom-de-la-base
AJCDI_DB_USER=utilisateur-mysql
AJCDI_DB_PASSWORD=mot-de-passe-mysql
```

En local, XAMPP continue d'utiliser par défaut `127.0.0.1`, l'utilisateur `root` et la base `ajcdi`. Ne publiez jamais les mots de passe dans le dépôt GitHub. Si les fonctions d'envoi d'e-mail sont utilisées en production, configurez aussi les paramètres SMTP de l'hébergement.

GitHub Pages peut uniquement publier la partie statique (HTML/CSS/JavaScript); elle ne remplacera pas l'application PHP complète.

### Déploiement Railway

Le dépôt contient un `Dockerfile` pour déployer l'application PHP sur Railway. Dans Railway, créez un projet depuis le dépôt GitHub, ajoutez un service MySQL, puis reliez les variables du service MySQL aux variables de l'application:

```text
AJCDI_DB_HOST=${{MySQL.MYSQLHOST}}
AJCDI_DB_PORT=${{MySQL.MYSQLPORT}}
AJCDI_DB_NAME=${{MySQL.MYSQLDATABASE}}
AJCDI_DB_USER=${{MySQL.MYSQLUSER}}
AJCDI_DB_PASSWORD=${{MySQL.MYSQLPASSWORD}}
```

Remplacez `MySQL` dans les références par le nom exact du service de base de données. Importez ensuite `database.sql` dans la base fournie par Railway; le fichier crée les tables dans la base sélectionnée, sans imposer un nom de base. Configurez également `AJCDI_ADMIN_EMAIL` et `AJCDI_ADMIN_PASSWORD` comme variables privées du service PHP. Pour l'envoi des codes de connexion, définissez aussi `AJCDI_GMAIL_USERNAME`, `AJCDI_GMAIL_APP_PASSWORD` et `AJCDI_GMAIL_RECIPIENT`; ajoutez `AJCDI_SMTP_HOST` et `AJCDI_SMTP_PORT` uniquement si votre fournisseur SMTP n'utilise pas `smtp.gmail.com:587`. Ne mettez pas ces secrets dans GitHub.

Un déploiement Railway en production est déjà associé au dépôt; son dernier statut public consultable était « success » le 18 décembre 2026. Le domaine public Railway et la configuration de sa base ne sont pas visibles dans les informations du dépôt: vérifiez-les dans le compte Railway avant de partager l’adresse ou de traiter des inscriptions.

D'après la [grille tarifaire Railway](https://railway.com/pricing) consultée le 20 décembre 2026, le forfait Free comprend 5 USD de crédits d’usage par mois; les services dynamiques peuvent se mettre en veille après une période d’inactivité. Les bases de données gérées commencent sur Hobby (5 USD/mois). Vérifiez les conditions et le coût de la base avant toute publication ou mise à niveau.

### Base de données externe

Pour limiter les frais, une base de données externe compatible MySQL peut être utilisée si son fournisseur propose un quota adapté et autorise les connexions depuis Railway. Vérifiez les tarifs, limites, sauvegardes, règles réseau et exigences TLS directement auprès du fournisseur avant d’y importer des données. Par exemple, TiDB Cloud Starter utilise le protocole MySQL; si vous le choisissez, activez son point de terminaison public et configurez l’accès réseau, puis ajoutez les variables suivantes au service PHP Railway:

```text
AJCDI_DB_HOST=adresse-du-cluster-tidb
AJCDI_DB_PORT=4000
AJCDI_DB_NAME=nom-de-la-base
AJCDI_DB_USER=utilisateur-tidb
AJCDI_DB_PASSWORD=mot-de-passe-tidb
AJCDI_DB_SSL=1
AJCDI_DB_SSL_CA=/etc/ssl/certs
```

Importez `database.sql` dans la base TiDB. Le service PHP utilise TLS lorsque `AJCDI_DB_SSL=1`; en local, TLS reste désactivé par défaut. Vérifiez les quotas et frais actuels dans votre compte fournisseur.

Un iPhone personnel n’est pas un hébergement adapté pour servir le site en continu: il dépend de l’alimentation, du réseau mobile, des restrictions iOS et ne fournit pas un environnement d’hébergement PHP/MySQL fiable. Utilisez un hébergeur web ou une plateforme cloud.

Les modifications envoyées à la branche `master` peuvent déclencher les déploiements configurés. GitHub Pages reste une vitrine statique et ne remplace pas l’application PHP sur Railway.
