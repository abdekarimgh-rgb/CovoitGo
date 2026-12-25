# 🚗 CovoitGo – Application de covoiturage

## 📌 Présentation du projet

**CovoitGo** est une application web de covoiturage qui permet aux utilisateurs de publier des trajets, rechercher des destinations et réserver des places disponibles.

L'objectif est de faciliter le partage des déplacements et de proposer une solution pratique pour organiser les trajets entre conducteurs et passagers.

## ✨ Fonctionnalités principales

- Inscription et connexion des utilisateurs.
- Gestion des sessions utilisateurs.
- Publication de nouveaux trajets.
- Modification et suppression des trajets.
- Recherche et consultation des trajets disponibles.
- Réservation de places.
- Consultation des trajets publiés et des réservations.

## 🛠️ Technologies utilisées

| Technologie | Utilisation |
|---|---|
| HTML5 | Structure des pages |
| CSS3 | Mise en forme et design |
| JavaScript | Interactivité |
| PHP | Traitement côté serveur |
| MySQL | Gestion de la base de données |
| MySQLi | Connexion et interaction avec MySQL |
| Docker | Environnement de développement |
| Git & GitHub | Gestion du code source |

## 📊 Diagrammes

### Diagramme de cas d'utilisation

Ce diagramme présente les différents acteurs de l'application et les fonctionnalités auxquelles ils peuvent accéder.

![Use Case Diagram](diagrams/use-case.png)

### Diagramme Entité-Association (ERD)

Ce diagramme représente la structure de la base de données, les tables, leurs attributs et les relations entre elles.

![ERD](diagrams/erd.png)

## 🗄️ Structure de la base de données

La base de données s'appelle `covoitgo`.

Elle contient les tables suivantes :

- **users** : informations des utilisateurs.
- **trips** : informations des trajets publiés.
- **reservations** : gestion des réservations.
- **avis** : évaluations et commentaires des utilisateurs (si cette table est intégrée au schéma final).

## ⚙️ Installation et lancement avec Docker Compose

### Prérequis

- Docker Desktop ou Docker Engine.
- Docker Compose.
- Git.

### 1. Cloner le projet

```bash
git clone URL_DU_REPOSITORY
cd CovoitGo
```

### 2. Lancer les conteneurs

```bash
docker compose up -d
```

### 3. Vérifier les conteneurs

```bash
docker compose ps
```

### 4. Initialiser la base de données

Importer les scripts SQL dans MySQL dans cet ordre :

1. `database/schema.sql`
2. `database/seed.sql`

Le fichier `queries.sql` contient des requêtes SQL pour tester et exploiter les données.

**Remarque :** si les scripts SQL sont déjà exécutés automatiquement par Docker Compose, cette étape n'est pas nécessaire.

### 5. Accéder à l'application

Ouvrir dans le navigateur :

```text
http://localhost:PORT
```

Remplacer `PORT` par le port configuré dans `docker-compose.yml`.

## 🔐 Comptes de test

Les comptes suivants permettent de tester les fonctionnalités de l'application.

| Rôle | Email | Mot de passe |
|---|---|---|
| Conducteur | [Email de test] | [Mot de passe] |
| Passager | [Email de test] | [Mot de passe] |

*Remplacer ces informations par les comptes réellement créés dans `seed.sql`.*

## 📁 Structure du projet

```text
CovoitGo/
│
├── config/
├── interface/
├── database/
│   ├── schema.sql
│   ├── seed.sql
│   └── queries.sql
│
├── diagrams/
│   ├── use-case.png
│   └── erd.png
│
├── screenshots/
├── docs/
│   └── sprint-iv-documentation.md
│
├── docker-compose.yml
├── README.md
└── .gitignore
```

## 📸 Captures d'écran

Les captures d'écran de l'application sont disponibles dans le dossier `screenshots/`.

## 👨‍💻 Réalisation

Projet réalisé dans le cadre de la formation **YouCode**.

**Technologies principales :** PHP, MySQL, HTML, CSS et JavaScript.

---

© 2026 CovoitGo – Tous droits réservés.