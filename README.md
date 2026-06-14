# 🎯 RECONVERSION PRO

> Plateforme officielle de reconversion professionnelle — développée pour le **Ministère de l'Emploi et de la Formation Professionnelle du Cameroun**.

![Laravel](https://img.shields.io/badge/Laravel-10.x-red) ![PHP](https://img.shields.io/badge/PHP-8.1+-blue) ![License](https://img.shields.io/badge/license-MIT-green) ![Version](https://img.shields.io/badge/version-1.0.0-blue)

---

## 📋 Présentation

**Reconversion Pro** est une application web complète qui accompagne les professionnels camerounais à chaque étape de leur transition de carrière : bilan de compétences, inscription aux formations, prise de rendez-vous en ligne, et accès à des ressources gratuites.

---

## 🗂️ Table des matières

1. [Prérequis](#-prérequis)
2. [Installation rapide](#-installation-rapide)
3. [Structure du projet](#-structure-du-projet)
4. [Fonctionnement détaillé](#-fonctionnement-détaillé)
5. [Rôles et permissions](#-rôles-et-permissions)
6. [Pages et routes](#-pages-et-routes)
7. [Base de données](#-base-de-données)
8. [Administration](#-administration)
9. [Configuration](#-configuration)
10. [Déploiement](#-déploiement)

---

## 🔧 Prérequis

| Outil | Version minimale |
|-------|-----------------|
| PHP | 8.1+ |
| Composer | 2.x |
| Node.js | 16+ |
| NPM | 8+ |
| SQLite ou MySQL | 5.7+ / SQLite 3 |

---

## 🚀 Installation rapide

```bash
# 1. Se placer dans le dossier du projet
cd reconversion_project

# 2. Installer les dépendances PHP
composer install

# 3. Installer les dépendances JS
npm install

# 4. Copier et configurer l'environnement
cp .env.example .env
php artisan key:generate

# 5. Créer la base de données SQLite (si SQLite)
touch database/database.sqlite

# 6. Lancer les migrations et les données de base
php artisan migrate
php artisan db:seed

# 7. Compiler les assets
npm run dev

# 8. Démarrer le serveur
php artisan serve
```

L'application est accessible sur **http://localhost:8000**

---

## 🏗️ Structure du projet

```
reconversion_project/
├── app/
│   ├── Http/
│   │   ├── Controllers/        # Logique métier
│   │   │   ├── HomeController.php
│   │   │   ├── ServiceController.php
│   │   │   ├── CourseController.php
│   │   │   ├── AppointmentController.php
│   │   │   ├── ResourceController.php
│   │   │   └── AdminController.php
│   │   └── Middleware/
│   │       └── IsAdmin.php     # Protection des routes admin
│   └── Models/
│       ├── User.php
│       ├── Service.php
│       ├── Course.php
│       ├── CourseEnrollment.php
│       ├── Appointment.php
│       └── Resource.php
├── database/
│   ├── migrations/             # Structure de la base de données
│   └── seeders/
│       └── DatabaseSeeder.php  # Données initiales
├── resources/views/
│   ├── layout.blade.php        # Template principal
│   ├── home.blade.php
│   ├── about.blade.php
│   ├── contact.blade.php
│   ├── faq.blade.php
│   ├── how-it-works.blade.php
│   ├── services/
│   ├── courses/
│   ├── appointments/
│   ├── resources/
│   └── admin/                  # Interface d'administration
└── routes/
    └── web.php                 # Toutes les routes de l'application
```

---

## ⚙️ Fonctionnement détaillé

### 1. Parcours utilisateur standard

```
Visiteur → Accueil → Découvre les services
                   → Consulte les formations → S'inscrit → Reçoit confirmation
                   → Prend un rendez-vous  → Reçoit confirmation
                   → Télécharge des ressources
```

**Étape par étape :**

1. L'utilisateur arrive sur la page d'accueil (`/`)
2. Il parcourt les services proposés (4 catégories : Reconversion, Transition, Développement, Organismes)
3. Il peut s'inscrire à une formation depuis `/formations`
4. Il peut prendre un rendez-vous depuis `/rendez-vous` (formulaire simple, sans compte obligatoire)
5. Il peut accéder aux ressources (guides, templates, articles, ebooks) depuis `/ressources`
6. S'il crée un compte, il accède à l'historique de ses inscriptions depuis `/mes-formations`

### 2. Inscription à une formation

1. L'utilisateur va sur `/formations`
2. Il choisit une formation et clique sur "S'inscrire"
3. S'il n'est pas connecté → redirigé vers la page de connexion/inscription
4. Il remplit le formulaire d'inscription (nom, email, téléphone, région, message)
5. L'inscription est enregistrée avec le statut `pending`
6. L'admin reçoit la demande dans son tableau de bord et la valide

### 3. Prise de rendez-vous

1. L'utilisateur va sur `/rendez-vous`
2. Il remplit : nom, email, téléphone, région, type de service, date souhaitée, message
3. La demande est enregistrée avec le statut `pending`
4. L'admin confirme ou annule depuis le panneau d'administration

### 4. Accès aux ressources

- Toutes les ressources gratuites sont accessibles sans compte
- Les ressources payantes nécessitent un compte connecté
- Le compteur de téléchargements est incrémenté à chaque accès

---

## 👤 Rôles et permissions

| Action | Visiteur | Utilisateur connecté | Admin |
|--------|----------|---------------------|-------|
| Voir les services | ✅ | ✅ | ✅ |
| Voir les formations | ✅ | ✅ | ✅ |
| S'inscrire à une formation | ❌ | ✅ | ✅ |
| Prendre un RDV | ✅ | ✅ | ✅ |
| Accéder aux ressources gratuites | ✅ | ✅ | ✅ |
| Voir ses inscriptions | ❌ | ✅ | ✅ |
| Panneau d'administration | ❌ | ❌ | ✅ |

**Comment créer un admin :**

Via Tinker (ligne de commande) :
```bash
php artisan tinker
App\Models\User::where('email', 'votre@email.com')->update(['is_admin' => true]);
```

---

## 🗺️ Pages et routes

| Page | URL | Description |
|------|-----|-------------|
| Accueil | `/` | Présentation générale + services + formations |
| Services | `/services` | Catalogue complet des services |
| Service (détail) | `/services/{id}` | Détail d'un service |
| Services par catégorie | `/services/category/{cat}` | Filtrage par catégorie |
| Formations | `/formations` | Catalogue des formations disponibles |
| Formation (détail) | `/formations/{id}` | Détail + formulaire d'inscription |
| Rendez-vous | `/rendez-vous` | Formulaire de prise de RDV |
| Ressources | `/ressources` | Guides, templates, articles, ebooks |
| Ressource (détail) | `/ressources/{id}` | Détail + téléchargement |
| À propos | `/about` | Présentation de l'organisation |
| Contact | `/contact` | Formulaire de contact |
| FAQ | `/faq` | Questions fréquentes |
| Comment ça marche | `/comment-ca-marche` | Guide visuel du processus |
| Mes formations | `/mes-formations` | Historique des inscriptions (auth) |
| **Admin** | `/admin` | Tableau de bord administrateur |
| Admin — RDV | `/admin/appointments` | Gestion des rendez-vous |
| Admin — Inscriptions | `/admin/enrollments` | Gestion des inscriptions |
| Admin — Formations | `/admin/courses` | CRUD formations |
| Admin — Services | `/admin/services` | CRUD services |
| Admin — Ressources | `/admin/resources` | CRUD ressources |
| Admin — Utilisateurs | `/admin/users` | Liste des utilisateurs |

---

## 🗄️ Base de données

### Schéma

```
users
  id, name, email, password, is_admin, created_at

services
  id, name, description, category, icon, sort_order, is_active

courses
  id, title, description, objectives, category, duration_hours,
  price, level, start_date, end_date, max_participants,
  current_participants, instructor, location, format, is_active

course_enrollments
  id, user_id (FK), course_id (FK), status, payment_status,
  paid_amount, first_name, last_name, email, phone, region, message

appointments
  id, first_name, last_name, email, phone, region,
  service_type, preferred_date, message, status, notes, user_id (FK)

resources
  id, title, description, type, category, author,
  file_path, external_link, download_count, is_free, is_active
```

### Statuts possibles

**Rendez-vous (`appointments.status`) :**
- `pending` → En attente de confirmation
- `confirmed` → Confirmé par l'admin
- `cancelled` → Annulé
- `completed` → Effectué

**Inscriptions (`course_enrollments.status`) :**
- `pending` → En attente de traitement
- `enrolled` → Inscrit confirmé
- `attended` → A participé
- `completed` → Formation terminée
- `cancelled` → Annulé

**Paiement (`course_enrollments.payment_status`) :**
- `pending` → Paiement non reçu
- `partial` → Acompte reçu
- `completed` → Paiement complet

---

## 🛠️ Administration

L'interface admin est accessible sur `/admin` pour tout utilisateur avec `is_admin = true`.

### Fonctionnalités admin

**Tableau de bord (`/admin`)**
- Statistiques en temps réel : nombre d'utilisateurs, RDV, inscriptions, revenus
- Liste des 5 derniers rendez-vous
- Liste des 5 dernières inscriptions

**Gestion des rendez-vous (`/admin/appointments`)**
- Voir tous les rendez-vous avec filtrage par statut
- Changer le statut (pending → confirmed / cancelled / completed)
- Ajouter des notes internes

**Gestion des inscriptions (`/admin/enrollments`)**
- Voir toutes les inscriptions avec filtrage
- Mettre à jour statut et paiement
- Enregistrer le montant payé

**Gestion des formations (`/admin/courses`)**
- Créer, modifier, supprimer une formation
- Voir le nombre d'inscrits par formation

**Gestion des services (`/admin/services`)**
- Créer, modifier, supprimer un service
- Activer/désactiver un service

**Gestion des ressources (`/admin/resources`)**
- Créer, modifier, supprimer une ressource
- Marquer gratuite ou payante
- Ajouter un lien externe

**Gestion des utilisateurs (`/admin/users`)**
- Voir la liste de tous les utilisateurs
- Consulter le profil détaillé (inscriptions + RDV)

---

## ⚙️ Configuration

### Fichier `.env` — paramètres clés

```env
APP_NAME=Reconversion Pro
APP_ENV=local              # Mettre "production" en prod
APP_DEBUG=true             # Mettre false en prod
APP_URL=http://localhost

DB_CONNECTION=sqlite
DB_DATABASE=/chemin/vers/database/database.sqlite

# Pour MySQL :
# DB_CONNECTION=mysql
# DB_HOST=127.0.0.1
# DB_PORT=3306
# DB_DATABASE=reconversion_db
# DB_USERNAME=root
# DB_PASSWORD=votre_mot_de_passe
```

### Régions camerounaises supportées

Configurées dans `config/cameroon.php` :
Adamaoua, Centre, Est, Extrême-Nord, Littoral, Nord, Nord-Ouest, Ouest, Sud, Sud-Ouest

### Devise

Toutes les transactions sont en **XAF (Franc CFA d'Afrique centrale)**.

---

## 🚢 Déploiement

```bash
# Passer en mode production
APP_ENV=production
APP_DEBUG=false

# Optimiser
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Assets
npm run build
```

Consultez [DEPLOYMENT.md](DEPLOYMENT.md) pour le guide complet de déploiement sur serveur.

---

## 🔐 Sécurité

- Authentification via **Laravel Breeze**
- Protection **CSRF** sur tous les formulaires
- Middleware **IsAdmin** sur toutes les routes `/admin`
- Mots de passe hashés avec **bcrypt**
- Validation des données côté serveur sur tous les formulaires
- Protection XSS via l'échappement automatique Blade (`{{ }}`)

---

## 📞 Support

| Canal | Info |
|-------|------|
| Email | info@reconversionpro.cm |
| Téléphone | +237 658 631 693 |
| Adresse | Yaoundé, Cameroun |
| Horaires | Lun – Ven : 8h00 – 18h00 |

---

## 📄 Licence

MIT License — Développé pour le **Ministère de l'Emploi et de la Formation Professionnelle du Cameroun**.
