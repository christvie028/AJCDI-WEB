# AJCDI - Plateforme institutionnelle

## Démarrage avec XAMPP

1. Copiez le dossier dans `C:\xampp\htdocs\AJCDI WEB`.
2. Démarrez Apache et MySQL dans le panneau XAMPP.
3. Importez `database.sql` dans phpMyAdmin, ou utilisez la commande :

```sh
C:\xampp\mysql\bin\mysql.exe -u root -e "SOURCE C:/xampp/htdocs/AJCDI WEB/database.sql"
```

4. Ouvrez :

- Site public: http://localhost/AJCDI%20WEB/index.php
- Inscription: http://localhost/AJCDI%20WEB/inscription.php
- Connexion privée: http://localhost/AJCDI%20WEB/login.php

## Comptes de démonstration

- Administrateur: `malolochristvie028@gmail.com` / `malolo2805`
- Agent: `agent@ajcdi.org` / `12345678`
- Membre: `membre@ajcdi.org` / `12345678`

Ces comptes sont temporaires. Avant une mise en ligne réelle, remplacez-les par des mots de passe hashés et configurez des comptes dans MySQL.

## Vérification Gmail à deux étapes

1. Activez la validation en deux étapes sur votre compte Gmail.
2. Créez un **mot de passe d’application Gmail** depuis la sécurité Google.
3. Dans Windows, définissez les variables suivantes ou copie les valeurs dans `mail-config.php` local:

```powershell
setx AJCDI_GMAIL_USERNAME "votre-adresse@gmail.com"
setx AJCDI_GMAIL_APP_PASSWORD "mot-de-passe-dapplication"
setx AJCDI_GMAIL_RECIPIENT "adresse-qui-reçoit-le-code@gmail.com"
```

Redémarrez Apache après avoir changé les variables. `mail-config.php` est ignoré par Git et ne doit pas être publié.

MTN ou Vodacom permettent uniquement la connexion Internet. Ils ne sont pas utilisés pour envoyer le code Gmail. Pour envoyer par SMS MTN/Vodacom, il faut ensuite un abonnement API officiel de l’opérateur.

## Publication sur GitHub

GitHub héberge les fichiers HTML/CSS/JavaScript, mais pas PHP ni MySQL. GitHub Pages peut donc publier une démonstration publique statique, tandis que le portail privé AJCDI doit être installé sur un hébergement PHP/MariaDB ou un serveur VPS.

Exemple d’envoi du dépôt :

```sh
git init
git add .
git commit -m "Initial AJCDI platform"
git branch -M main
git remote add origin https://github.com/VOTRE-NOM/AJCDI-WEB.git
git push -u origin main
```

Ensuite, activez GitHub Pages depuis **Settings > Pages > Deploy from branch > main**. GitHub fournit généralement une adresse comme `https://VOTRE-NOM.github.io/AJCDI-WEB/` pour les fichiers publics statiques.
