# Reconversion Pro - Guide d'Administration

## Accès à l'Administration

Les administrateurs peuvent accéder à la section administration via:
- URL: http://votre-domaine.cm/admin
- Authentification requise

## Gestion des Rendez-vous

### Afficher les rendez-vous
1. Allez à **Admin → Rendez-vous**
2. Consultez la liste complète des demandes

### Traiter un rendez-vous
1. Cliquez sur un rendez-vous pour voir les détails
2. Changez le statut:
   - **Pending (En attente)**: Nouvelle demande
   - **Confirmed (Confirmé)**: Rendez-vous confirmé
   - **Cancelled (Annulé)**: Rendez-vous annulé
   - **Completed (Complété)**: Rendez-vous finalisé
3. Ajoutez des notes si nécessaire
4. Enregistrez les modifications

### Contacter les demandeurs
- Les coordonnées complètes sont affichées (email, téléphone)
- Contactez directement selon le statut de la demande

## Gestion des Formations

### Créer une formation
1. Accédez à **Formation → Créer**
2. Remplissez les informations:
   - **Titre**: Nom de la formation
   - **Description**: Description détaillée
   - **Objectifs**: Objectifs pédagogiques
   - **Catégorie**: Bilan, Formation, Coaching
   - **Durée**: En heures
   - **Prix**: En XAF
   - **Niveau**: Débutant, Intermédiaire, Avancé
   - **Dates**: Début et fin
   - **Places**: Nombre maximum de participants
   - **Instructeur**: Nom du formateur
   - **Lieu**: Ville ou "En ligne"
   - **Format**: Présentiel, En ligne, Hybride

### Modifier une formation
1. Allez à **Formation → Liste**
2. Cliquez sur la formation à modifier
3. Changez les détails
4. Enregistrez

### Gérer les inscriptions
1. Cliquez sur une formation
2. Voir la section **Inscriptions**
3. Consultez les détails de chaque participant
4. Marquez comme assisté/annulé/complété

## Gestion des Services

### Ajouter un service
1. Allez à **Services → Ajouter**
2. Remplissez:
   - **Nom**: Intitulé du service
   - **Description**: Détails du service
   - **Catégorie**: Reconversion, Transition, Développement, Organismes
   - **Icône**: Classe Font Awesome (ex: fa-briefcase)
   - **Ordre**: Priorité d'affichage
   - **Actif**: Cochez pour afficher

### Modifier/Supprimer
- Cliquez sur le service dans la liste
- Modifiez ou supprimez

## Gestion des Ressources

### Ajouter une ressource
1. Allez à **Ressources → Ajouter**
2. Remplissez:
   - **Titre**: Nom de la ressource
   - **Description**: Description courte
   - **Type**: Guide, Article, Template, Vidéo, E-book, Checklist
   - **Catégorie**: Reconversion, Transition, Développement
   - **Fichier**: Téléchargez un fichier OU
   - **Lien externe**: Fournissez un URL externe
   - **Auteur**: Nom de l'auteur
   - **Gratuit**: Cochez si gratuit

### Suivre les téléchargements
- Chaque ressource affiche le nombre de téléchargements
- Consultez les ressources les plus populaires

## Utilisateurs et Authentification

### Gérer les utilisateurs
1. Allez à **Utilisateurs**
2. Créez, modifiez ou supprimez des comptes

### Rôles et permissions
- **Admin**: Accès complet
- **Instructeur**: Gestion des formations et inscriptions
- **Utilisateur**: Inscription aux formations, rendez-vous

## Statistiques et Rapports

### Tableaux de bord
- Vue d'ensemble des activités
- Nombre de rendez-vous
- Formations actives
- Utilisateurs inscrits
- Téléchargements de ressources

### Exporter les données
- Rendez-vous: CSV/PDF
- Inscriptions: CSV/PDF
- Statistiques: Rapports mensuels

## Gestion du Contenu

### Pages statiques
1. Allez à **Pages**
2. Modifiez:
   - **À propos**: Présentation de l'organisation
   - **Conditions d'utilisation**: Termes de service
   - **Politique de confidentialité**: RGPD
   - **Contact**: Informations de contact

### Paramètres du site
1. Allez à **Paramètres**
2. Configurez:
   - **Nom du site**: "Reconversion Pro"
   - **Description**: Description du site
   - **Email administrateur**: Pour les notifications
   - **Téléphone**: Contact principal
   - **Adresse**: Siège social

## Mails et Notifications

### Notifications automatiques

L'application envoie automatiquement:
- **Confirmation de rendez-vous** au demandeur
- **Confirmation d'inscription** aux formations
- **Rappels** avant les formations

### Configurer les emails
1. Allez à **Paramètres → Emails**
2. Configurez:
   - **Serveur SMTP**: Configuration d'envoi
   - **Email de provenance**: Adresse d'expédition
   - **Modèles**: Personnalisez les emails

## Sécurité

### Bonnes pratiques
- Changez le mot de passe admin régulièrement
- Sauvegardez la base de données quotidiennement
- Vérifiez les logs pour les activités suspectes
- Limitez l'accès admin aux personnes autorisées

### Logs d'activité
- Consultez les logs dans **Admin → Logs**
- Suivez les modifications de tous les utilisateurs

## Maintenance

### Sauvegardes
- Les sauvegardes sont automatiques
- Consultez l'état dans **Admin → Sauvegardes**

### Mises à jour
- Les mises à jour sont notifiées
- Vérifiez **Admin → Mises à jour** régulièrement

## Troubleshooting

### Problèmes courants

**Les emails ne s'envoient pas**
- Vérifiez la configuration SMTP dans `.env`
- Consultez les logs d'erreurs

**Une formation n'apparaît pas**
- Vérifiez que le statut est "Actif"
- Vérifiez que la date de début est à venir (pour les formations à venir)

**Les fichiers ne se téléchargent pas**
- Vérifiez les permissions du dossier `/storage`
- Vérifiez que le fichier existe

## Support

Pour toute question:
- Documentation: http://votre-domaine.cm/admin/help
- Email: support@reconversionpro.cm
- Téléphone: +237 XXX XXX XXX

---

**Dernière mise à jour**: Juin 2024
