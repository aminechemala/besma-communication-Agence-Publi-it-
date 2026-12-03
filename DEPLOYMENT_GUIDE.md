# Besma Communication - Fiche technique d’hébergement

## 1. Présentation du projet

Projet : Besma Communication  
Type : site vitrine d’agence de communication avec portfolio et espace d’administration

Fonctionnement principal :
- pages publiques d’accueil, services, portfolio et contact
- formulaire de contact avec stockage en base de données
- espace d’administration protégé pour la gestion du contenu
- gestion des coordonnées du footer depuis la base de données

---

## 2. Environnement technique recommandé

| Élément | Recommandation |
|---|---|
| Langage | PHP 8.2 (compatible 8.1 minimum) |
| Serveur web | Apache 2.4 ou Nginx avec PHP-FPM |
| Base de données | MySQL 8.0 ou MariaDB 10.4+ |
| Système | Linux (Ubuntu/Debian/CentOS conseillé) |
| Connexion base de données | PDO MySQL obligatoire |

### Extensions PHP requises ou fortement recommandées

- pdo_mysql : obligatoire
- mysqli : recommandé
- gd : recommandé pour traitement d’images
- fileinfo : recommandé pour validation des uploads
- openssl : recommandé pour HTTPS et connexions sécurisées
- session : obligatoire pour la gestion des sessions admin
- json : recommandé
- mbstring : recommandé

---

## 3. Besoins en ressources

Pour un site vitrine de petite à moyenne taille, avec portfolio et administration, une offre standard est suffisante :

### Ressources recommandées
- CPU : 1 vCore
- RAM : 1 à 2 Go
- Stockage : 10 à 20 Go SSD
- Bande passante : usage standard, selon trafic réel
- Base de données : 100 Mo à 1 Go au départ, selon volume de messages et images

### Estimation
Le projet ne nécessite pas de ressources importantes :
- trafic modéré
- peu de logique métier
- stockage d’images du portfolio
- base de données limitée

Une offre mutualisée classique ou un hébergement web standard avec PHP et MySQL est donc appropriée.

---

## 4. Configuration du serveur PHP

Le fichier php.ini doit être configuré de manière adaptée aux uploads d’images et aux formulaires.

### Paramètres recommandés

```ini
upload_max_filesize = 8M
post_max_size = 16M
memory_limit = 256M
max_execution_time = 60
max_input_time = 60
max_file_uploads = 20
display_errors = Off
log_errors = On
error_log = /var/log/php_errors.log
date.timezone = Europe/Paris
session.cookie_httponly = 1
session.use_strict_mode = 1
expose_php = Off
opcache.enable = 1
```

### Notes
- `upload_max_filesize` et `post_max_size` doivent permettre l’envoi d’images du portfolio.
- `memory_limit` doit être suffisant pour les traitements PHP légers.
- `display_errors` doit rester désactivé en production.

---

## 5. Sécurité

### Recommandations minimales
- Activer SSL/TLS avec certificat HTTPS
- Forcer la redirection HTTP vers HTTPS
- Protéger l’espace d’administration avec des sessions PHP sécurisées
- Désactiver l’affichage des erreurs en production
- Utiliser un utilisateur MySQL dédié au projet, avec droits limités

### Recommandations complémentaires
- Configurer les en-têtes de sécurité HTTP :
  - Strict-Transport-Security
  - X-Content-Type-Options
  - X-Frame-Options
  - Referrer-Policy
- Mettre à jour régulièrement PHP, le serveur web et la base de données

---

## 6. Structure de fichiers du projet

Structure générale :
- racine du site : pages publiques
- admin/ : espace d’administration
- assets/ : CSS, JS et images statiques
- includes/ : fichiers communs (connexion DB, header, footer, sécurité)
- uploads/ : stockage des images du portfolio
- database.sql : structure de la base de données

### Dossiers principaux
- [index.php](index.php)
- [services.php](services.php)
- [portfolio.php](portfolio.php)
- [contact.php](contact.php)
- [admin/](admin/)
- [assets/](assets/)
- [includes/](includes/)
- [uploads/](uploads/)

---

## 7. Déploiement initial

Étapes recommandées :
1. Déposer les fichiers à la racine du site web
2. Créer une base de données MySQL/MariaDB
3. Importer le fichier [database.sql](database.sql)
4. Vérifier la connexion dans [includes/db.php](includes/db.php)
5. Configurer PHP avec les paramètres recommandés
6. Activer SSL/TLS
7. Tester :
   - accès public
   - formulaire de contact
   - uploads d’images
   - connexion à l’administration

---

## 8. Résumé

Environnement recommandé :
- PHP 8.2
- MySQL 8 / MariaDB 10.4+
- extensions PHP : pdo_mysql, mysqli, gd, fileinfo, openssl
- SSL/TLS obligatoire
- stockage SSD et mémoire modérée suffisants

Ce document est prêt à être transmis à un hébergeur ou à un administrateur système pour l’installation et la configuration du projet.
