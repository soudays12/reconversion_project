# 🚀 GUIDE DE DÉMARRAGE RAPIDE

## Installation Rapide (Développement)

### Prérequis
- PHP 8.1+
- Composer
- MySQL 5.7+
- Node.js 14+
- Git

### Étapes d'installation

#### 1. Cloner et installer

```bash
# Naviguer vers le répertoire
cd reconversion_project

# Installer les dépendances PHP
composer install

# Installer les dépendances JavaScript
npm install
```

#### 2. Configuration

```bash
# Créer le fichier .env
cp .env.example .env

# Générer la clé d'application
php artisan key:generate

# Modifier les paramètres de base de données dans .env:
DB_DATABASE=reconversion_db
DB_USERNAME=root
DB_PASSWORD=
```

#### 3. Base de données

```bash
# Créer la base de données
mysql -u root -p
CREATE DATABASE reconversion_db;
EXIT;

# Executer les migrations
php artisan migrate

# Remplir les données de test
php artisan db:seed
```

#### 4. Assets

```bash
# Compiler les assets
npm run dev
```

#### 5. Serveur de développement

```bash
# Démarrer le serveur Laravel
php artisan serve

# Dans un autre terminal, compiler les assets en temps réel
npm run dev
```

Accédez à l'application sur: **http://localhost:8000**

---

## Structure du Projet

```
reconversion_project/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── HomeController.php
│   │   │   ├── ServiceController.php
│   │   │   ├── CourseController.php
│   │   │   ├── AppointmentController.php
│   │   │   └── ResourceController.php
│   │   └── Middleware/
│   ├── Models/
│   │   ├── Service.php
│   │   ├── Course.php
│   │   ├── CourseEnrollment.php
│   │   ├── Appointment.php
│   │   └── Resource.php
│   └── Providers/
├── database/
│   ├── migrations/
│   │   ├── 2024_06_11_create_services_table.php
│   │   ├── 2024_06_11_create_courses_table.php
│   │   ├── 2024_06_11_create_appointments_table.php
│   │   ├── 2024_06_11_create_course_enrollments_table.php
│   │   └── 2024_06_11_create_resources_table.php
│   └── seeders/
│       └── DatabaseSeeder.php
├── resources/
│   ├── views/
│   │   ├── layout.blade.php
│   │   ├── home.blade.php
│   │   ├── about.blade.php
│   │   ├── contact.blade.php
│   │   ├── services/
│   │   │   ├── index.blade.php
│   │   │   └── show.blade.php
│   │   ├── courses/
│   │   │   ├── index.blade.php
│   │   │   ├── show.blade.php
│   │   │   └── enrollment-confirmation.blade.php
│   │   ├── appointments/
│   │   │   ├── create.blade.php
│   │   │   └── confirmation.blade.php
│   │   └── resources/
│   │       ├── index.blade.php
│   │       └── show.blade.php
│   └── css/
│       └── app.css
├── routes/
│   ├── web.php
│   ├── api.php
│   └── auth.php
├── config/
│   └── cameroon.php
├── storage/
│   ├── app/
│   ├── logs/
│   └── framework/
├── .env.example
├── composer.json
├── package.json
├── DEPLOYMENT.md
├── ADMIN_GUIDE.md
├── USER_GUIDE.md
└── README.md
```

---

## Routes Principales

### Routes Publiques

| Route | Description |
|-------|-------------|
| `/` | Page d'accueil |
| `/services` | Liste des services |
| `/services/{id}` | Détails d'un service |
| `/formations` | Liste des formations |
| `/formations/{id}` | Détails d'une formation |
| `/formations/{id}/enroll` | Inscription à une formation |
| `/ressources` | Liste des ressources |
| `/ressources/{id}` | Détails d'une ressource |
| `/rendez-vous` | Demande de rendez-vous |
| `/about` | À propos |
| `/contact` | Contact |

### Routes Authentifiées

| Route | Description |
|-------|-------------|
| `/login` | Connexion |
| `/register` | Inscription |
| `/mes-formations` | Mes inscriptions aux formations |

---

## Modèles de Données

### Service
```php
Service::create([
    'name' => 'Bilan de compétences',
    'description' => '...',
    'category' => 'Reconversion', // Reconversion, Transition, Développement, Organismes
    'icon' => 'fa-chart-line',
    'sort_order' => 1,
    'is_active' => true
]);
```

### Course (Formation)
```php
Course::create([
    'title' => 'Formation Title',
    'description' => '...',
    'category' => 'Bilan',
    'duration_hours' => 40,
    'price' => 150000, // en XAF
    'level' => 'débutant',
    'start_date' => '2024-06-21',
    'max_participants' => 30,
    'current_participants' => 0,
    'format' => 'hybride', // présentiel, en ligne, hybride
    'is_active' => true
]);
```

### Appointment (Rendez-vous)
```php
Appointment::create([
    'first_name' => 'Jean',
    'last_name' => 'Dupont',
    'email' => 'jean@example.com',
    'phone' => '+237 XXX XXX XXX',
    'region' => 'Centre',
    'service_type' => 'Reconversion',
    'appointment_date' => '2024-06-25 14:00',
    'status' => 'pending'
]);
```

### Resource (Ressource)
```php
Resource::create([
    'title' => 'Guide Complet',
    'description' => '...',
    'type' => 'guide', // guide, article, template, ebook, video
    'category' => 'Reconversion',
    'author' => 'Expert FWS',
    'is_free' => true,
    'is_active' => true
]);
```

---

## Développement

### Ajouter une nouvelle fonctionnalité

1. **Créer la migration**
```bash
php artisan make:migration create_table_name
```

2. **Créer le modèle**
```bash
php artisan make:model TableName
```

3. **Créer le controller**
```bash
php artisan make:controller TableNameController
```

4. **Ajouter les routes** dans `routes/web.php`

5. **Créer les vues** dans `resources/views/`

### Commandes Utiles

```bash
# Créer un modèle avec migration
php artisan make:model NomModel -m

# Créer un controller avec ressources
php artisan make:controller NomController --resource

# Exécuter les migrations
php artisan migrate

# Reverter les migrations
php artisan migrate:rollback

# Remplir les données de test
php artisan db:seed

# Optimiser l'application
php artisan optimize

# Vider les caches
php artisan cache:clear
php artisan config:clear
```

---

## Tests

```bash
# Exécuter tous les tests
php artisan test

# Exécuter les tests avec couverture
php artisan test --coverage

# Exécuter un test spécifique
php artisan test tests/Feature/CourseTest.php
```

---

## Déploiement

Pour déployer en production, consultez [DEPLOYMENT.md](DEPLOYMENT.md)

### Checklist de production

- [ ] Configurer `.env` pour la production
- [ ] Définir `APP_DEBUG=false`
- [ ] Définir `APP_ENV=production`
- [ ] Exécuter les migrations en production
- [ ] Compiler les assets avec `npm run build`
- [ ] Configurer le certificat SSL
- [ ] Configurer les sauvegardes automatiques
- [ ] Configurer les logs
- [ ] Vérifier les permissions des dossiers

---

## Aide et Support

### Documentation
- [Laravel Documentation](https://laravel.com/docs)
- [Blade Documentation](https://laravel.com/docs/blade)
- [Eloquent Documentation](https://laravel.com/docs/eloquent)

### Guides du Projet
- [DEPLOYMENT.md](DEPLOYMENT.md) - Guide de déploiement
- [ADMIN_GUIDE.md](ADMIN_GUIDE.md) - Guide administrateur
- [USER_GUIDE.md](USER_GUIDE.md) - Guide utilisateur

### Support
- Email: info@reconversionpro.cm
- Téléphone: +237 XXX XXX XXX

---

**Happy Coding! 🚀**
