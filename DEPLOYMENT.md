# Reconversion Pro - Plateforme de Reconversion Professionnelle

Une application Laravel complète pour accompagner les personnes dans leur reconversion professionnelle au Cameroun.

## Caractéristiques

✅ **Présentation des services** - 4 catégories principales (Reconversion, Transition, Développement, Organismes)
✅ **Gestion des formations** - Inscription aux formations avec gestion des places
✅ **Système de rendez-vous** - Demande de rendez-vous en ligne
✅ **Ressources et contenus** - Guides, articles, modèles, e-books
✅ **Authentification utilisateur** - Système de connexion/inscription
✅ **Adaptée au contexte camerounais** - Régions, devise XAF, localisation

## Configuration Requise

- PHP 8.1+
- Composer
- MySQL 5.7+
- Node.js 14+ (pour les assets)
- Git

## Installation

### 1. Cloner le répertoire et installer les dépendances

```bash
cd reconversion_project
composer install
npm install
npm run dev
```

### 2. Configuration de l'application

```bash
cp .env.example .env
php artisan key:generate
```

Modifiez le fichier `.env` avec vos paramètres:
```
APP_NAME="Reconversion Pro"
APP_ENV=production
DB_DATABASE=reconversion_db
DB_USERNAME=your_db_user
DB_PASSWORD=your_db_password
MAIL_FROM_ADDRESS=votre@email.com
```

### 3. Créer la base de données et les tables

```bash
php artisan migrate
php artisan db:seed
```

### 4. Générer les assets

```bash
npm run build
```

## Déploiement au Ministère de l'Emploi

### Prérequis serveur

- Serveur Linux (Ubuntu 20.04+)
- Accès SSH
- SSL/TLS certificat
- Domaine ou sous-domaine configuré

### Étapes de déploiement

1. **Préparation du serveur**

```bash
# SSH vers le serveur
ssh user@votre-domaine.com

# Installer PHP et dépendances
sudo apt-get update
sudo apt-get install php8.1-fpm php8.1-mysql php8.1-curl php8.1-mbstring php8.1-xml php8.1-zip

# Installer Composer
curl -sS https://getcomposer.org/installer | sudo php -- --install-dir=/usr/local/bin --filename=composer

# Installer Node.js
curl -fsSL https://deb.nodesource.com/setup_18.x | sudo -E bash -
sudo apt-get install nodejs
```

2. **Cloner et configurer l'application**

```bash
cd /var/www
git clone <votre-repo> reconversion_project
cd reconversion_project

# Installer les dépendances
composer install --optimize-autoloader --no-dev
npm install
npm run build

# Configuration
cp .env.example .env
php artisan key:generate
```

3. **Configuration base de données**

```bash
# Créer la base de données
mysql -u root -p
CREATE DATABASE reconversion_db;
EXIT;

# Lancer les migrations
php artisan migrate --force
php artisan db:seed
```

4. **Configurer Nginx**

```bash
sudo nano /etc/nginx/sites-available/reconversion
```

Ajouter la configuration:

```nginx
server {
    listen 80;
    server_name votre-domaine.cm;
    
    root /var/www/reconversion_project/public;
    index index.php;
    
    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }
    
    location ~ \.php$ {
        fastcgi_pass unix:/run/php/php8.1-fpm.sock;
        fastcgi_index index.php;
        include fastcgi_params;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
    }
    
    location ~ /\.ht {
        deny all;
    }
}
```

```bash
# Activer le site
sudo ln -s /etc/nginx/sites-available/reconversion /etc/nginx/sites-enabled/
sudo systemctl restart nginx
```

5. **SSL/TLS avec Let's Encrypt**

```bash
sudo apt-get install certbot python3-certbot-nginx
sudo certbot --nginx -d votre-domaine.cm
```

6. **Permissions et propriété des fichiers**

```bash
sudo chown -R www-data:www-data /var/www/reconversion_project
sudo chmod -R 755 /var/www/reconversion_project
sudo chmod -R 775 /var/www/reconversion_project/storage
sudo chmod -R 775 /var/www/reconversion_project/bootstrap/cache
```

7. **Configuration des logs**

```bash
sudo touch /var/log/laravel.log
sudo chown www-data:www-data /var/log/laravel.log
```

8. **Cron jobs (si nécessaire)**

```bash
sudo crontab -e -u www-data
# Ajouter:
* * * * * cd /var/www/reconversion_project && php artisan schedule:run >> /dev/null 2>&1
```

## Utilisation

### Accès public

- **Accueil** - http://votre-domaine.cm/
- **Services** - http://votre-domaine.cm/services
- **Formations** - http://votre-domaine.cm/formations
- **Ressources** - http://votre-domaine.cm/ressources
- **Rendez-vous** - http://votre-domaine.cm/rendez-vous
- **Contact** - http://votre-domaine.cm/contact

### Gestion administrative

Les administrateurs peuvent gérer les rendez-vous via l'interface d'admin.

## Structure de l'application

```
├── app/
│   ├── Http/
│   │   ├── Controllers/  # Contrôleurs pour chaque entité
│   │   └── Middleware/   # Middleware personnalisés
│   ├── Models/          # Modèles Eloquent (Service, Course, Resource, etc.)
│   └── Providers/       # Service providers
├── database/
│   ├── migrations/      # Migrations de schéma
│   └── seeders/         # Données de test
├── resources/
│   ├── views/           # Templates Blade
│   └── css/            # Styles CSS
├── routes/
│   ├── web.php         # Routes web publiques
│   └── api.php         # Routes API
└── storage/            # Fichiers téléchargés
```

## Modèles de données

### Service
- Nom, description, catégorie
- Catégories: Reconversion, Transition, Développement, Organismes

### Course (Formation)
- Titre, description, objectifs
- Durée, prix, niveau
- Dates début/fin
- Format: présentiel, en ligne, hybride
- Gestion des participants

### Appointment (Rendez-vous)
- Informations personnelles
- Type de service désiré
- Date/heure souhaitée
- Statut: pending, confirmed, cancelled, completed

### CourseEnrollment (Inscription aux formations)
- Lien avec Course et User
- Statut d'inscription
- Gestion des paiements

### Resource (Ressource)
- Type: guide, article, template, ebook, video
- Fichier téléchargeable ou lien externe
- Compteur de téléchargements

## Configuration adaptée au Cameroun

### Régions supportées
- Adamaoua
- Centre
- Est
- Extrême-Nord
- Littoral
- Nord
- Nord-Ouest
- Ouest
- Sud
- Sud-Ouest

### Devise
- XAF (Franc CFA d'Afrique centrale)

### Localisation
- Français
- Dates et formats locaux

## Maintenance

### Sauvegardes

```bash
# Sauvegarder la base de données
mysqldump -u user -p reconversion_db > backup_$(date +%Y%m%d_%H%M%S).sql

# Sauvegarder les fichiers
tar -czf backup_files_$(date +%Y%m%d_%H%M%S).tar.gz /var/www/reconversion_project
```

### Mises à jour

```bash
# Arrêter le site en maintenance
php artisan down

# Faire les mises à jour
git pull origin main
composer install --optimize-autoloader --no-dev
npm install && npm run build
php artisan migrate --force

# Redémarrer
php artisan up
```

## Support et Contact

Pour toute question ou assistance:
- Email: info@reconversionpro.cm
- Téléphone: +237 XXX XXX XXX

## License

Cette application est développée pour le Ministère de l'Emploi et de la Formation professionnelle du Cameroun.

---

**Développé avec ❤️ pour la reconversion professionnelle au Cameroun**
