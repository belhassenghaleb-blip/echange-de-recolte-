# Racines de Demain – Module 5 : Échanges de récoltes

![PHP](https://img.shields.io/badge/PHP-8.1%2B-777bb4) ![Database](https://img.shields.io/badge/database-MySQL%20%2F%20PDO-00758f) ![Architecture](https://img.shields.io/badge/architecture-MVC-556b2f)

## Table des Matières
- [Overview](#overview)
- [Features](#features)
- [Tech Stack](#tech-stack)
- [Architecture](#architecture)
- [Database](#database)
- [Contributors](#contributors)
- [Academic Context](#academic-context)
- [Getting Started](#getting-started)
- [Acknowledgments](#acknowledgments)

## Overview
This project was developed as part of the **Web Technologies Project (PW) – 2nd Year Engineering Program** at **Esprit School of Engineering** (Academic Year 2026–2027).

**Racines de Demain** (Ta3m Bledi) is a web platform to discover, preserve, grow and exchange traditional Tunisian crop varieties. This repository contains **Module 5 – Échanges de récoltes**: a peer-to-peer marketplace where members publish their surplus harvest (seeds, fruit, vegetables, herbs) and negotiate exchanges with other members, plus the administrator tools to moderate it.

> *« Hier, aujourd’hui, demain : la terre tunisienne entre nos mains. »*

## Features
**Front Office**
- Browse, search and filter announcements (`annonces`) with pagination – open to visitors
- Rule-based **suggestions** for logged-in members (`AnnonceController::suggestionsFor()`, ready to be replaced by the AI service)
- Publish, edit and delete your own announcements, with photo upload (JPG/PNG/WebP, 5 MB)
- Make an exchange proposal on someone else's announcement (one pending proposal per member per announcement)
- Answer proposals: **accepting** one marks the announcement as *échangée* and automatically refuses the other pending proposals (one SQL transaction)
- Report an announcement (one report per member); it is hidden from the public after 3 reports (`report_threshold`)
- "Mes annonces" and "Mes propositions" dashboards
- Client-side + server-side input validation (*contrôle de saisie*)

**Back Office (admin)**
- Dashboard: counters, announcements waiting for moderation, most-published products
- List / filter / search all announcements, change status, delete (use cases *Gérer les annonces* and *Supprimer annonce signalée*)
- Announcement detail with every proposal

**Security:** PDO prepared statements, output escaping, CSRF tokens on every POST, MIME-checked uploads, ownership/role checks.

## Tech Stack
### Frontend
- HTML5, CSS3 (custom stylesheet using the project's *charte graphique*: blue, olive green, terracotta, red, gold, cream)
- Vanilla JavaScript (form validation, confirmations)
- Template integration pattern from the *Template Integration* workshop (`partials/`, `layout.php`)

### Backend
- PHP 8.1+ (no framework), object-oriented, MVC
- **MySQL / MariaDB** accessed through **PDO** (prepared statements, transactions)

## Architecture
PHP MVC. `config.php` lives at the root, outside the MVC folders.

```
config.php                     settings + PDO connection (class Config::getConnexion())
index.php                      single entry point  (index.php?page=<key>)
racines_de_demain.sql          database schema + demo data
Models/                        entity classes (from the class diagram)
├── Entity.php                 abstract base class (inheritance, read-only array access for the views)
├── Annonce.php                private properties + constructor + getters / setters
├── Proposition.php
└── Utilisateur.php            read-only (belongs to Module 1)
Controllers/
├── AnnonceCRUD.php            CRUD of Annonce      (PDO: create / read / update / delete + search, report, stats)
├── PropositionCRUD.php        CRUD of Proposition  (+ accept in a transaction)
├── UtilisateurCRUD.php        read-only access to users
├── Controller.php  Auth.php  Upload.php  Validator.php  helpers.php  routes.php
├── FrontOffice/               AnnonceController · PropositionController · AuthController · ErrorController
└── BackOffice/                DashboardController · AnnonceController
Views/
├── FrontOffice/               layout.php · partials/ · pages/ · assets/ (css, js)
└── BackOffice/                layout.php · partials/ · pages/ · assets/ (css, js)
uploads/annonces/              user photos (git-ignored)
```

**Class diagram → code.** `Annonce` and `Proposition` follow the project class diagram (same attributes and status values: `active / échangée / signalée`, `en attente / acceptée / refusée`; `Utilisateur 1—0..* Annonce 1—0..* Proposition`). `Utilisateur` belongs to Module 1; it is only read here.

**OOP concepts used:** classes and objects, constructors, encapsulation (private properties), getters / setters, inheritance (`Entity` → `Annonce`, `Proposition`, `Utilisateur`), `final` classes, namespaces and autoloading.

**Use cases covered:** Consulter les annonces (+ Suggestion IA), Faire une proposition, Publier une annonce, Répondre à une proposition, Signaler une annonce, Gérer les annonces, Supprimer annonce signalée.

## Database
Four tables: `utilisateur`, `annonce`, `proposition`, `signalement`.

```
utilisateur 1 ──< annonce 1 ──< proposition >── 1 utilisateur
                     │
                     └──< signalement >── 1 utilisateur
```

- Foreign keys with `ON DELETE CASCADE`: deleting an announcement removes its proposals and reports.
- `INNER JOIN` between `annonce` / `proposition` and `utilisateur` to display the author's name and city.
- A composite primary key on `signalement (idAnnonce, idUtilisateur)` guarantees one report per member.

## Contributors
| Name | Role |
|------|------|
| Yasmine Neffeti | CEO – Agricultural Economist |
| Yomna Ghannem | CTO – Technology Lead |
| Lemis Zmander | Agronomist |
| Meriam | Rural Innovation Consultant |
| Youssef Trabelsi | Team member |
| Belhassen Ghaleb | Team member |

Module 5 (Échanges de récoltes): _add your name here_.

## Academic Context
Developed at **Esprit School of Engineering – Tunisia**
Web Technologies Project (PW) – 2A | 2026–2027

Contributes to UN SDGs 2 (Zero Hunger), 11 (Sustainable Cities), 12 (Responsible Consumption), 13 (Climate Action) and 15 (Life on Land).

## Getting Started
### Requirements
PHP 8.1+ with extensions `pdo_mysql`, `mbstring` and `fileinfo` (enabled by default in XAMPP/WAMP) and MySQL / MariaDB.

### Installation
1. Clone the repository:
   ```bash
   git clone https://github.com/<organisation>/<repository>.git
   cd <repository>
   ```
2. **Create the database:** start MySQL (XAMPP/WAMP), then import `racines_de_demain.sql`
   (phpMyAdmin → *Importer*, or `mysql -u root < racines_de_demain.sql`). It creates the database `racines_de_demain` with demo data.
3. **Check the connection settings** in `config.php` (`DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS`). Defaults match XAMPP/WAMP (`root`, empty password).
4. **With XAMPP/WAMP:** put the folder in `htdocs` (XAMPP) or `www` (WAMP), start Apache, then open
   `http://localhost/<folder>/index.php?page=annonces`.
5. **Or with PHP's built-in server:**
   ```bash
   php -S localhost:8000
   ```
   then open <http://localhost:8000/index.php?page=annonces>.

To reset the demo data, import `racines_de_demain.sql` again.

### Demo accounts
`index.php?page=dev-login` lets you log in as *Admin Racines* (admin), *Amel Ben Salah*, *Karim Jebali* or *Sonia Mansouri*.
Back Office: `index.php?page=admin` (admin account).

### Integrating with the other modules
- **Module 1 (Utilisateurs):** the real login only has to store `idUtilisateur`, `nom`, `prenom`, `role` in `$_SESSION['user']` (see `Controllers/Auth.php`). Then set `'dev_login' => false` in `config.php`.
- **Template:** `Views/FrontOffice/layout.php` and `Views/BackOffice/layout.php` assemble the `partials/` like in the workshop; replace the markup inside `partials/*` and the CSS in each office's `assets/css`, keeping the PHP variables (`$title`, `$currentPage`, `$content`).
- **AI:** replace the body of `AnnonceController::suggestionsFor()` (FrontOffice) with a call to an AI service.

## Acknowledgments
- Esprit School of Engineering – Tunisia, for the academic framework and workshops
- Slow Food, ATP (Maisons des semences) and the Tunisian farmers whose heritage inspired the project
