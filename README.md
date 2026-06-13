# 🎯 RECONVERSION PRO

Une plateforme complète de reconversion professionnelle pour les Camerounais, développée pour le **Ministère de l'Emploi et de la Formation Professionnelle**.

![Status](https://img.shields.io/badge/status-active-success)
![License](https://img.shields.io/badge/license-MIT-blue)
![Version](https://img.shields.io/badge/version-1.0.0-blue)
![Laravel](https://img.shields.io/badge/Laravel-10.x-red)

## 📋 À Propos

**Reconversion Pro** est une solution intégrée pour faciliter la reconversion professionnelle des Camerounais. Nous accompagnons les professionnels à chaque étape de leur transition de carrière avec:

✅ **Services complets** - Bilan, formation, coaching et placement  
✅ **Formations professionnelles** - Adaptées au contexte camerounais  
✅ **Ressources gratuites** - Guides, modèles et articles pratiques  
✅ **Prise de rendez-vous en ligne** - Facile et rapide  
✅ **Gestion des inscriptions** - Simple et sécurisée  

## ✨ Fonctionnalités

### Pour les Utilisateurs
- 📍 Accès depuis tout le Cameroun (10 régions couvertes)
- 💰 Tarification en XAF adaptée au marché local
- 🎓 Formations variées (bilan, formation, coaching)
- 📚 Ressources gratuites à télécharger
- 🗓️ Prise de rendez-vous en ligne
- 👤 Gestion de profil et historique d'inscriptions

### Pour les Administrateurs
- 📊 Tableau de bord complet
- 📋 Gestion des rendez-vous
- 🎓 Gestion des formations et inscriptions
- 📖 Gestion des ressources
- 👥 Gestion des utilisateurs
- 📧 Notifications automatiques

## 🚀 Installation Rapide

Consultez [QUICK_START.md](QUICK_START.md) pour une installation complète.

```bash
# Cloner le répertoire
cd reconversion_project

# Installer les dépendances
composer install
npm install

# Configurer l'environnement
cp .env.example .env
php artisan key:generate

# Base de données
php artisan migrate
php artisan db:seed

# Démarrer
php artisan serve
npm run dev
```

## 📱 Pages Principales

| Page | URL | Description |
|------|-----|-------------|
| Accueil | `/` | Page d'introduction |
| Services | `/services` | Détail des services |
| Formations | `/formations` | Catalogue des formations |
| Ressources | `/ressources` | Documents téléchargeables |
| Rendez-vous | `/rendez-vous` | Prise de RDV |
| À Propos | `/about` | Informations sur l'organisation |
| Contact | `/contact` | Formulaire de contact |

## 🏗️ Architecture

### Stack Technologique
- **Backend**: Laravel 10.x
- **Frontend**: Blade + Tailwind CSS
- **Database**: MySQL
- **Assets**: npm + webpack
- **Authentication**: Laravel Breeze

### Structure des Données
```
Services (Reconversion, Transition, Développement, Organismes)
    ↓
Courses (Formations avec inscriptions)
    ↓
CourseEnrollments (Inscriptions des utilisateurs)
    ↓
Appointments (Rendez-vous)
    ↓
Resources (Documents et guides)
```

## 📚 Documentation

- **[QUICK_START.md](QUICK_START.md)** - Guide de démarrage rapide pour les développeurs
- **[DEPLOYMENT.md](DEPLOYMENT.md)** - Guide complet de déploiement au ministère
- **[ADMIN_GUIDE.md](ADMIN_GUIDE.md)** - Guide administrateur
- **[USER_GUIDE.md](USER_GUIDE.md)** - Guide utilisateur

## ⚙️ Configuration

### Régions Camerounaises Supportées
- Adamaoua, Centre, Est, Extrême-Nord
- Littoral, Nord, Nord-Ouest, Ouest
- Sud, Sud-Ouest

### Devise
- XAF (Franc CFA d'Afrique centrale)

### Catégories de Services
1. **Reconversion** - Bilan, plan d'action, formation
2. **Transition** - Analyse, repositionnement, intégration
3. **Développement** - Coaching, soft skills, leadership
4. **Organismes** - Qualiopie, OPCO, ingénierie

## 🔐 Sécurité

- ✅ Authentification sécurisée
- ✅ Protection CSRF
- ✅ Validation des données
- ✅ Encryption des mots de passe
- ✅ HTTPS/SSL
- ✅ Backups régulières

## 📞 Support & Contact

**Email**: info@reconversionpro.cm  
**Téléphone**: +237 XXX XXX XXX  
**Adresse**: Yaoundé, Cameroun  
**Horaires**: Lun - Ven: 8h00 - 18h00  

## 📄 Licences et Conditions

Cette application est développée pour le **Ministère de l'Emploi et de la Formation Professionnelle du Cameroun**.

- [Conditions d'utilisation](http://votre-domaine.cm/terms)
- [Politique de confidentialité](http://votre-domaine.cm/privacy)
- [Politique de cookies](http://votre-domaine.cm/cookies)

## 🤝 Contribution

Les contributions sont bienvenues! Pour contribuer:

1. Fork le projet
2. Créez une branche (`git checkout -b feature/AmazingFeature`)
3. Commit vos changements (`git commit -m 'Add some AmazingFeature'`)
4. Push vers la branche (`git push origin feature/AmazingFeature`)
5. Ouvrez une Pull Request

## 🎓 Stack & Dépendances

- Laravel 10.x
- PHP 8.1+
- MySQL 5.7+
- Tailwind CSS
- Font Awesome
- Alpine.js
- Composer
- NPM

## 📊 Statistiques du Projet

- **Services**: 12 (3 par catégorie)
- **Formations**: 4 (avec données d'exemple)
- **Ressources**: 5 (documents gratuits)
- **Pages**: 10 (publiques + admin)
- **Contrôleurs**: 5 principaux
- **Modèles**: 5 (Service, Course, Appointment, CourseEnrollment, Resource)

## 🐛 Signaler les Bugs

Trouvez un bug? Créez une issue avec:
- Description du problème
- Étapes pour reproduire
- Comportement attendu vs actuel
- Screenshots (si applicable)

## 📝 Changelog

### Version 1.0.0 (2024-06-11)
- ✅ Création initiale du projet
- ✅ Implémentation des 4 objectifs principaux
- ✅ Intégration complète du système Camerounais
- ✅ Documentation complète
- ✅ Données de test

---

**Reconversion Pro - Votre nouveau départ professionnel commence ici!** 🚀

*Développé avec ❤️ pour la reconversion professionnelle au Cameroun*

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
