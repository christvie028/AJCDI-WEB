# AJCDI - Développement local et communautaire

Plateforme institutionnelle présentant les axes d’intervention de l’AJCDI, sa démarche et les possibilités de collaboration. Le site comprend un espace public, un formulaire d’inscription et un portail privé.

**Contact AJCDI — Bunia :** [ajcdi2020@gmail.com](mailto:ajcdi2020@gmail.com) · [+243 812 006 372](tel:+243812006372) · [+243 853 147 040](tel:+243853147040)

**Contact personnel du responsable :** [malolochristvie028@gmail.com](mailto:malolochristvie028@gmail.com) · [+243 979 743 220](tel:+243979743220)

## Langues du site

Le site public propose le français, l’anglais et le kiswahili dans le sélecteur de langue. Le choix est mémorisé dans le navigateur et conservé lors de la navigation entre les pages publiques. Les traductions sont intégrées au site; elles ne nécessitent pas de service de traduction externe ni d’API payante. Pour les autres langues, le navigateur peut proposer sa propre fonction de traduction, selon la langue et l’appareil; le site ne garantit pas une traduction intégrée dans toutes les langues.

## Références publiques et collaborations historiques

La page [Chronologie des projets](projects.html) reprend les références historiques datées de 2007 à 2017 trouvées dans le portefeuille public de l’AJCDI, ainsi qu’une publication de janvier 2018 portant sur les activités de 2017 en Ituri. Aucune référence publique attribuable sans ambiguïté confirmant un projet actif en 2026 n’a été trouvée. Les éléments historiques sont attribués aux publications de l’organisation; ils ne constituent pas une vérification indépendante ni une preuve que les projets ou partenariats sont encore actifs. Une année sans référence publiée ne prouve pas l’absence d’activité.

Sources AJCDI :
- [Logo publié sur le blog de l’AJCDI](https://ajcdi.blogspot.com/p/qui-sommes-nous.html)
- [Historique et portefeuille d’expériences](https://ajcdi.blogspot.com/p/qui-sommes-nous.html)
- [Publication sur les activités en Ituri (20 janvier 2018)](https://ajcdi.blogspot.com/2018/01/blog-post.html)
- [Adresses publiées par l’AJCDI](https://ajcdi.blogspot.com/p/nos-adresses.html)

La page « À propos » reprend la vision telle qu’elle est formulée par l’AJCDI et met en contexte les priorités publiques du Programme d’Actions du Gouvernement 2024–2028. Cela ne signifie ni affiliation ni soutien officiel.
[Source gouvernementale : Programme d’Actions du Gouvernement, Primature de la RDC](https://www.primature.gouv.cd/gouvernement/programme-actions-gouvernement/).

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

Les notifications de contact et d’inscription sont envoyées à `malolochristvie028@gmail.com` et `jeanbonimalolo@gmail.com`. Configurez `AJCDI_GMAIL_USERNAME=malolochristvie028@gmail.com` et `AJCDI_GMAIL_APP_PASSWORD` avec un mot de passe d’application Gmail. Le compte Gmail doit avoir la validation en deux étapes activée. Ne partagez jamais le mot de passe d’application dans le chat et ne le poussez pas sur GitHub.

MTN ou Vodacom permettent uniquement la connexion Internet. Ils ne sont pas utilisés pour envoyer le code Gmail. Pour envoyer par SMS MTN/Vodacom, il faut ensuite un abonnement API officiel de l’opérateur.

Les échecs de connexion répétés déclenchent une notification défensive à partir de cinq tentatives depuis la même adresse IP en dix minutes, au maximum une fois par adresse IP toutes les trente minutes. La notification est envoyée à `AJCDI_SECURITY_ALERT_RECIPIENT` (par défaut `malolochristvie028@gmail.com`), n’affirme pas qu’un compte a été compromis et ne bloque pas, à elle seule, une attaque. Les anciennes tentatives sont supprimées après 30 jours.

Pour l’activer sur Railway, ajoutez la migration `security-alerts-migration.sql` à la base MySQL et configurez dans les variables privées du service PHP `AJCDI_GMAIL_USERNAME`, `AJCDI_GMAIL_APP_PASSWORD`, `AJCDI_SECURITY_ALERT_RECIPIENT=malolochristvie028@gmail.com` ainsi que `AJCDI_SMTP_HOST=smtp.gmail.com` et `AJCDI_SMTP_PORT=587`. Redéployez ensuite le service. Ne mettez jamais le mot de passe d’application dans GitHub ou dans cette conversation.

Les administrateurs peuvent ouvrir `accounts-admin.php` depuis le tableau de bord pour suspendre ou réactiver les comptes de la base. La suspension invalide l’accès à la prochaine requête protégée. Les mots de passe ne sont jamais affichés ni transmis à l’administrateur; les notifications d’inscription ne contiennent pas le mot de passe. Le compte administrateur défini par les variables d’environnement reste séparé des comptes de la base.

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

La page d’accueil et la présentation statique [about.html](about.html) disposent de métadonnées de partage et d’URL canoniques. `robots.txt` et `sitemap.xml` signalent ces pages statiques à l’exploration; ils ne garantissent pas l’indexation ni une position donnée dans Google. Pour accélérer la découverte, le propriétaire du site peut ajouter l’URL GitHub Pages dans Google Search Console et y soumettre le sitemap. Les itinéraires PHP ne sont pas inclus, car GitHub Pages ne les exécute pas.

### Déploiement Netlify avec backend Railway

Netlify publie ici uniquement les pages et ressources statiques, sans exposer les fichiers PHP du dépôt. Le portail PHP/MySQL reste sur Railway; les pages PHP publiques et privées sont transmises par proxy depuis Netlify vers le service Railway.

1. Connectez ce dépôt GitHub à Netlify et utilisez la configuration de `netlify.toml`.
2. Dans les variables d’environnement de build Netlify, définissez `AJCDI_RAILWAY_URL=https://ajcdi-web-production-e9124a0d.up.railway.app` (origine HTTPS du service PHP Railway, sans chemin).
3. Dans les variables privées Railway du service PHP, configurez MySQL, l’administrateur et Gmail. Pour les notifications de contact et d’inscription, utilisez `AJCDI_GMAIL_USERNAME=malolochristvie028@gmail.com`, `AJCDI_GMAIL_APP_PASSWORD` et `AJCDI_NOTIFICATION_RECIPIENT=malolochristvie028@gmail.com,jeanbonimalolo@gmail.com`. Les secrets SMTP restent uniquement sur Railway.
4. Déployez et testez depuis le domaine Netlify les pages de contact, d’inscription et de connexion. Les envois utilisent le backend Railway et les e-mails de contact et d’inscription arrivent dans la boîte configurée.

Le formulaire de contact public Netlify utilise également Netlify Forms. Il collecte les demandes sans PHP et permet d’activer des notifications e-mail gratuites vers `malolochristvie028@gmail.com` et `jeanbonimalolo@gmail.com` depuis Netlify, dans la limite mensuelle du forfait. Les inscriptions et le portail privé restent traités par Railway et MySQL.

Le script de build publie une liste de fichiers statiques et crée des règles de proxy pour les pages PHP nécessaires; il échoue si `AJCDI_RAILWAY_URL` manque ou n’est pas une origine HTTPS valide. Le déploiement nécessite que le service Railway soit déjà en ligne et que sa base MySQL soit configurée.

### Déploiement Railway

Le dépôt contient un `Dockerfile` pour déployer l'application PHP sur Railway. Dans Railway, créez un projet depuis le dépôt GitHub, ajoutez un service MySQL, puis reliez les variables du service MySQL aux variables de l'application:

```text
AJCDI_DB_HOST=${{MySQL.MYSQLHOST}}
AJCDI_DB_PORT=${{MySQL.MYSQLPORT}}
AJCDI_DB_NAME=${{MySQL.MYSQLDATABASE}}
AJCDI_DB_USER=${{MySQL.MYSQLUSER}}
AJCDI_DB_PASSWORD=${{MySQL.MYSQLPASSWORD}}
```

Remplacez `MySQL` dans les références par le nom exact du service de base de données. Importez ensuite `database.sql` dans la base fournie par Railway; le fichier crée les tables dans la base sélectionnée, sans imposer un nom de base. Configurez également `AJCDI_ADMIN_EMAIL` et `AJCDI_ADMIN_PASSWORD` comme variables privées du service PHP. Pour l’envoi des codes de connexion, définissez aussi `AJCDI_GMAIL_USERNAME`, `AJCDI_GMAIL_APP_PASSWORD` et `AJCDI_GMAIL_RECIPIENT`; pour les messages reçus via les formulaires de contact et d’inscription, définissez `AJCDI_NOTIFICATION_RECIPIENT`. Ajoutez `AJCDI_SMTP_HOST` et `AJCDI_SMTP_PORT` uniquement si votre fournisseur SMTP n'utilise pas `smtp.gmail.com:587`. Ne mettez pas ces secrets dans GitHub.

Un déploiement Railway en production est déjà associé au dépôt; son domaine public est `https://ajcdi-web-production-e9124a0d.up.railway.app`. Vérifiez l’état du service et la configuration MySQL dans le compte Railway avant de traiter des inscriptions.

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
