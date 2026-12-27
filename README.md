# 🚗 CovoitGo – Application de covoiturage

## Présentation du projet

**CovoitGo** est une application web de covoiturage qui permet aux utilisateurs de publier des trajets, rechercher des destinations et réserver des places disponibles.

L'objectif est de faciliter le partage des déplacements et de proposer une solution pratique pour organiser les trajets entre conducteurs et passagers.

## Fonctionnalités principales

- Inscription et connexion des utilisateurs.
- Gestion des sessions utilisateurs.
- Publication de nouveaux trajets.
- Modification et suppression des trajets.
- Recherche et consultation des trajets disponibles.
- Réservation de places.
- Consultation des trajets publiés et des réservations.
- Gestion du profil utilisateur.

## Technologies utilisées

| Technologie    | Utilisation                         |
| -------------- | ----------------------------------- |
| HTML5          | Structure des pages                 |
| CSS3           | Mise en forme et design             |
| PHP 8.5        | Traitement côté serveur             |
| MySQL 8.4      | Gestion de la base de données       |
| MySQLi         | Connexion et interaction avec MySQL |
| Docker         | Conteneurisation de l'environnement |
| Docker Compose | Orchestration des services          |
| Apache         | Serveur web                         |
| Git & GitHub   | Gestion du code source              |

## Diagrammes

### Diagramme de cas d'utilisation

Ce diagramme présente les différents acteurs de l'application et les fonctionnalités auxquelles ils peuvent accéder.

![Use Case Diagram](diagrams/UML.png)

### Diagramme Entité-Association (ERD)

Ce diagramme représente la structure de la base de données, les tables, leurs attributs et les relations entre elles.

![ERD](diagrams/ERD.png)

## Structure de la base de données

La base de données s'appelle `covoitgo`.

Elle contient les tables suivantes :

- **users** : informations des utilisateurs.
- **trips** : informations des trajets publiés.
- **reservations** : gestion des réservations.

## Installation et lancement avec Docker Compose

### Prérequis

- Docker Engine ou Docker Desktop.
- Docker Compose.
- Git.

### 1. Cloner le projet

```bash
git clone URL_DU_REPOSITORY
cd CovoitGo
```

### 2. Configurer les variables d'environnement

Créer un fichier `.env` à la racine du projet :

```env
DB_HOST=db
DB_PORT=3306
DB_NAME=covoitgo
DB_USER=dev
DB_PASSWORD=your_password
MYSQL_ROOT_PASSWORD=your_root_password
```

Remplacer les mots de passe par vos propres valeurs.

### 3. Construire et démarrer les conteneurs

```bash
docker compose up -d --build
```

### 4. Vérifier les conteneurs

```bash
docker compose ps
```

### 5. Accéder à l'application

Ouvrir dans le navigateur :

```text
http://localhost:8080
```

### 6. Arrêter les conteneurs

```bash
docker compose down
```

Cette commande arrête et supprime les conteneurs tout en conservant les données MySQL stockées dans le volume Docker.

## Comptes de test

Les comptes suivants permettent de tester les fonctionnalités de l'application.

| Rôle        | Email           | Mot de passe   |
| ----------- | --------------- | -------------- |
| Utilisateur | [Email de test] | [Mot de passe] |

*Remplacer ces informations par les comptes réellement créés dans la base de données.*

## Structure du projet

```text
CovoitGo/
├── config/
│   └── connexion.php
├── database/
│   └── base.sql
├── diagrams/
│   ├── ERD.png
│   └── UML.png
├── interface/
│   ├── css/
│   │   └── style.css
│   ├── index.php
│   ├── login.php
│   ├── my-trips.php
│   ├── profile.php
│   ├── publish.php
│   ├── register.php
│   ├── reservations.php
│   ├── trip-details.php
│   └── trips.php
├── .env.example
├── .gitignore
├── Dockerfile
├── docker-compose.yml
└── README.md
```

## Réalisation

Projet réalisé dans le cadre de la formation **YouCode**.

**Technologies principales :** PHP, MySQL, HTML, CSS et Docker.
