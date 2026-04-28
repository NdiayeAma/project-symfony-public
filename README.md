# 🌿 Project Symfony — Plateforme de Gestion Environnementale

Application web full-stack développée avec **Symfony 7**, dédiée à la gestion d'événements, de sites, d'inventaires et au suivi environnemental (centres de tri, dons, filières de recyclage).

---

## 📋 Présentation

> ⚠️ **Note :** Ce dépôt est la **première version publique** d'un projet professionnel en cours de développement. Il s'agit d'une base fonctionnelle rendue publique à des fins de démonstration. La version finale, complète et optimisée, est maintenue dans un dépôt privé.

Ce projet est une plateforme web de gestion complète permettant de piloter :
- Des **événements** et leur logistique (halls, stands, réservations)
- Des **sites** et **centres de tri** avec suivi journalier
- Des **donations** et **formulaires** spécialisés (déchets huile, formulaires Millenium)
- Un **inventaire** de matériels et catalogues
- Des **clients** avec authentification sécurisée

---

## 🛠️ Stack Technique

| Composant       | Technologie                        |
|-----------------|------------------------------------|
| Framework       | Symfony 7.0                        |
| Langage         | PHP ≥ 8.2                          |
| ORM             | Doctrine ORM 3.x + Migrations      |
| Base de données | MySQL (via Doctrine DBAL 3.x)       |
| Frontend        | Twig, Webpack Encore, Stimulus, Turbo |
| Admin           | EasyAdmin Bundle                   |
| PDF             | DomPDF, KnpSnappy, WeasyPrint      |
| Auth            | Symfony Security + Firebase JWT    |
| Tests           | PHPUnit 9.5                        |
| Conteneurisation | Docker Compose                    |

---

## 📁 Structure du projet

```
project-symfony/
├── src/
│   ├── Controller/        # Contrôleurs HTTP
│   ├── Entity/            # Entités Doctrine (modèles de données)
│   ├── Form/              # Formulaires Symfony
│   ├── Repository/        # Requêtes personnalisées Doctrine
│   ├── Security/          # Gestion de l'authentification
│   ├── Service/           # Services métier
│   ├── Twig/              # Extensions Twig personnalisées
│   └── DataFixtures/      # Données de test (Faker)
├── templates/             # Vues Twig
├── assets/                # JS / CSS (Webpack Encore)
├── migrations/            # Migrations Doctrine
├── config/                # Configuration Symfony
├── tests/                 # Tests PHPUnit
├── public/                # Point d'entrée web
├── compose.yaml           # Docker Compose (prod)
└── compose.override.yaml  # Docker Compose (dev)
```

---

## 🗂️ Entités principales

| Entité                  | Description                                          |
|-------------------------|------------------------------------------------------|
| `User`                  | Utilisateurs avec rôles et authentification JWT      |
| `Evenement`             | Événements avec planning, halls et stands            |
| `Hall` / `InfosStand`   | Gestion des espaces et stands d'un événement         |
| `Site` / `Centredetri`  | Sites physiques et centres de tri des déchets        |
| `Inventaire`            | Inventaire de matériels et catalogues                |
| `Donation`              | Gestion des donations                                |
| `Suivi` / `Suivicentredetri` | Suivi journalier des opérations               |
| `Formulaire` / `Formulairemillenium` | Formulaires spécialisés               |
| `Client`                | Clients liés aux événements                          |
| `Filiere`               | Filières de recyclage                                |
| `Commentaire`           | Commentaires associés aux entités                    |
| `Reservation`           | Réservations de stands ou halls                      |

---

## 🚀 Installation

### Prérequis

- PHP ≥ 8.2
- Composer
- Node.js + npm
- Docker & Docker Compose (recommandé)

### Étapes

1. **Cloner le dépôt**
   ```bash
   git clone https://github.com/NdiayeAma/project-symfony.git
   cd project-symfony
   ```

2. **Installer les dépendances PHP**
   ```bash
   composer install
   ```

3. **Installer les dépendances JS**
   ```bash
   npm install
   npm run build
   ```

4. **Configurer l'environnement**
   ```bash
   cp .env .env.local
   # Modifier DATABASE_URL et les autres variables dans .env.local
   ```

5. **Démarrer la base de données via Docker**
   ```bash
   docker compose up -d
   ```

6. **Créer la base de données et appliquer les migrations**
   ```bash
   php bin/console doctrine:database:create
   php bin/console doctrine:migrations:migrate
   ```

7. **Charger les fixtures (données de test)**
   ```bash
   php bin/console doctrine:fixtures:load
   ```

8. **Lancer le serveur de développement**
   ```bash
   symfony server:start
   # ou
   php -S localhost:8000 -t public/
   ```

---

## ⚙️ Variables d'environnement

Copier `.env` en `.env.local` et adapter les valeurs suivantes :

```env
DATABASE_URL="mysql://user:password@127.0.0.1:3306/project_symfony"
APP_ENV=dev
APP_SECRET=your_secret_key
MAILER_DSN=smtp://localhost
```

---

## 🧪 Tests

```bash
# Lancer tous les tests
php bin/phpunit

# Avec couverture de code
php bin/phpunit --coverage-html coverage/
```

Les tests sont configurés via `phpunit.xml.dist` et utilisent une base de données dédiée définie dans `.env.test`.

---

## 🐳 Docker

Le projet inclut une configuration Docker Compose complète :

```bash
# Démarrer tous les services (base de données, etc.)
docker compose up -d

# Arrêter les services
docker compose down
```

Le fichier `compose.override.yaml` surcharge la configuration pour le développement local.

---

## 📦 Principales dépendances

### Production
- `symfony/*` 7.0 — Framework complet (Security, Form, Mailer, Messenger…)
- `doctrine/orm` — ORM et gestion de la base de données
- `easycorp/easyadmin-bundle` — Interface d'administration
- `knplabs/knp-paginator-bundle` — Pagination
- `dompdf/dompdf` + `knplabs/knp-snappy` — Génération de PDF
- `firebase/php-jwt` — Authentification JWT
- `intervention/image` — Traitement d'images
- `fakerphp/faker` — Génération de données fictives

### Développement
- `symfony/maker-bundle` — Génération de code
- `symfony/web-profiler-bundle` — Profiler Symfony
- `doctrine/doctrine-fixtures-bundle` — Fixtures de test
- `phpunit/phpunit` — Tests unitaires et fonctionnels

---

## 👤 Auteur

**NdiayeAma** — [GitHub](https://github.com/NdiayeAma)

---

## 📄 Licence

Projet propriétaire — tous droits réservés.
