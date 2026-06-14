<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Service;
use App\Models\Course;
use App\Models\Resource;
use Carbon\Carbon;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        // Utilisateurs
        User::firstOrCreate(['email' => 'soudays@gmail.com'], ['name' => 'Soudays', 'password' => Hash::make('root123')]);
        User::firstOrCreate(['email' => 'sorelle@gmail.com'], ['name' => 'Sorelle', 'password' => Hash::make('root123')]);
        User::firstOrCreate(['email' => 'ahmed@gmail.com'], ['name' => 'Ahmed', 'password' => Hash::make('root123')]);
        User::firstOrCreate(['email' => 'keumezeu@gmail.com'], ['name' => 'Keumezeu', 'password' => Hash::make('root123')]);

        // Services - Reconversion
        Service::create([
            'name' => 'Bilan de compétences',
            'description' => 'Évaluation complète de vos compétences, forces et opportunités pour définir votre projet de reconversion.',
            'category' => 'Reconversion',
            'icon' => 'fa-chart-line',
            'sort_order' => 1,
            'is_active' => true
        ]);

        Service::create([
            'name' => 'Plan d\'action personnalisé',
            'description' => 'Conception d\'un plan détaillé adapté à votre situation et vos objectifs professionnels.',
            'category' => 'Reconversion',
            'icon' => 'fa-tasks',
            'sort_order' => 2,
            'is_active' => true
        ]);

        Service::create([
            'name' => 'Formation adaptée',
            'description' => 'Sélection et suivi de formations spécifiques pour acquérir les compétences nécessaires.',
            'category' => 'Reconversion',
            'icon' => 'fa-book',
            'sort_order' => 3,
            'is_active' => true
        ]);

        // Services - Transition
        Service::create([
            'name' => 'Analyse de compétences',
            'description' => 'Identification de vos forces et opportunités pour réussir votre transition.',
            'category' => 'Transition',
            'icon' => 'fa-search',
            'sort_order' => 1,
            'is_active' => true
        ]);

        Service::create([
            'name' => 'Repositionnement stratégique',
            'description' => 'Plan d\'action cible pour vous repositionner sur le marché du travail.',
            'category' => 'Transition',
            'icon' => 'fa-map',
            'sort_order' => 2,
            'is_active' => true
        ]);

        Service::create([
            'name' => 'Intégration réussie',
            'description' => 'Accompagnement jusqu\'à votre prise de poste et intégration dans le nouvel environnement.',
            'category' => 'Transition',
            'icon' => 'fa-handshake',
            'sort_order' => 3,
            'is_active' => true
        ]);

        // Services - Développement
        Service::create([
            'name' => 'Coaching individuel',
            'description' => 'Accompagnement personnel pour renforcer votre confiance et votre leadership.',
            'category' => 'Développement',
            'icon' => 'fa-user-tie',
            'sort_order' => 1,
            'is_active' => true
        ]);

        Service::create([
            'name' => 'Soft skills',
            'description' => 'Développement des compétences transversales essentielles à votre évolution.',
            'category' => 'Développement',
            'icon' => 'fa-star',
            'sort_order' => 2,
            'is_active' => true
        ]);

        Service::create([
            'name' => 'Leadership',
            'description' => 'Formation en leadership pour développer votre capacité à diriger et influencer.',
            'category' => 'Développement',
            'icon' => 'fa-crown',
            'sort_order' => 3,
            'is_active' => true
        ]);

        // Services - Organismes
        Service::create([
            'name' => 'Qualiopie',
            'description' => 'Accompagnement complet pour l\'obtention et le maintien de la certification Qualiopie.',
            'category' => 'Organismes',
            'icon' => 'fa-certificate',
            'sort_order' => 1,
            'is_active' => true
        ]);

        Service::create([
            'name' => 'Gestion OPCO',
            'description' => 'Gestion complète de vos dossiers financements OPCO et partenaires.',
            'category' => 'Organismes',
            'icon' => 'fa-file-invoice-dollar',
            'sort_order' => 2,
            'is_active' => true
        ]);

        Service::create([
            'name' => 'Ingénierie de formation',
            'description' => 'Conception et structuration de vos programmes de formation sur mesure.',
            'category' => 'Organismes',
            'icon' => 'fa-pencil-ruler',
            'sort_order' => 3,
            'is_active' => true
        ]);

        // Courses
        Course::create([
            'title' => 'Reconversion Professionnelle: Guide Complet',
            'description' => 'Une formation exhaustive couvrant tous les aspects de la reconversion professionnelle au Cameroun.',
            'objectives' => 'Comprendre les étapes clés, identifier vos forces, créer un plan d\'action et réussir votre transition.',
            'category' => 'Reconversion',
            'duration_hours' => 40,
            'price' => 150000,
            'level' => 'débutant',
            'start_date' => Carbon::now()->addDays(10),
            'end_date' => Carbon::now()->addDays(24),
            'max_participants' => 30,
            'current_participants' => 12,
            'instructor' => 'Expert FWS',
            'location' => 'Yaoundé',
            'format' => 'hybride',
            'is_active' => true
        ]);

        Course::create([
            'title' => 'Développement des Soft Skills',
            'description' => 'Maîtrisez les compétences essentielles pour réussir dans votre nouvelle carrière.',
            'objectives' => 'Communication, leadership, gestion du stress, travail en équipe et bien d\'autres.',
            'category' => 'Développement',
            'duration_hours' => 30,
            'price' => 100000,
            'level' => 'intermédiaire',
            'start_date' => Carbon::now()->addDays(15),
            'end_date' => Carbon::now()->addDays(25),
            'max_participants' => 25,
            'current_participants' => 8,
            'instructor' => 'Expert FWS',
            'location' => 'Douala',
            'format' => 'présentiel',
            'is_active' => true
        ]);

        Course::create([
            'title' => 'Leadership et Management',
            'description' => 'Développez votre leadership et votre capacité à manager des équipes.',
            'objectives' => 'Devenir un leader efficace, gérer les équipes, prendre des décisions stratégiques.',
            'category' => 'Développement',
            'duration_hours' => 50,
            'price' => 200000,
            'level' => 'avancé',
            'start_date' => Carbon::now()->addDays(20),
            'end_date' => Carbon::now()->addDays(35),
            'max_participants' => 20,
            'current_participants' => 5,
            'instructor' => 'Expert FWS',
            'location' => 'Yaoundé',
            'format' => 'en ligne',
            'is_active' => true
        ]);

        Course::create([
            'title' => 'Bilan de Compétences',
            'description' => 'Découvrez vos compétences cachées et créez votre projet professionnel.',
            'objectives' => 'Auto-évaluation, identification des forces, création d\'un plan d\'action clair.',
            'category' => 'Bilan',
            'duration_hours' => 20,
            'price' => 75000,
            'level' => 'débutant',
            'start_date' => Carbon::now()->addDays(5),
            'end_date' => Carbon::now()->addDays(10),
            'max_participants' => 15,
            'current_participants' => 10,
            'instructor' => 'Expert FWS',
            'location' => 'Yaoundé',
            'format' => 'présentiel',
            'is_active' => true
        ]);

        // Resources
        Resource::create([
            'title' => 'Guide Complet de la Reconversion Professionnelle',
            'description' => 'Un guide détaillé couvrant tous les aspects de votre reconversion avec des exemples pratiques.',
            'type' => 'guide',
            'category' => 'Reconversion',
            'author' => 'Expert FWS',
            'is_free' => true,
            'is_active' => true
        ]);

        Resource::create([
            'title' => 'Modèle de Plan d\'Action',
            'description' => 'Template prêt à l\'emploi pour créer votre plan d\'action personnalisé.',
            'type' => 'template',
            'category' => 'Reconversion',
            'author' => 'Expert FWS',
            'is_free' => true,
            'is_active' => true
        ]);

        Resource::create([
            'title' => '10 Conseils pour Réussir sa Transition',
            'description' => 'Article qui partage les 10 conseils clés des experts pour une transition réussie.',
            'type' => 'article',
            'category' => 'Transition',
            'author' => 'Expert FWS',
            'is_free' => true,
            'is_active' => true
        ]);

        Resource::create([
            'title' => 'Développement Personnel: E-book Complet',
            'description' => 'E-book complet sur le développement personnel et professionnel avec exercices pratiques.',
            'type' => 'ebook',
            'category' => 'Développement',
            'author' => 'Expert FWS',
            'is_free' => false,
            'is_active' => true
        ]);

        Resource::create([
            'title' => 'Guide des Soft Skills',
            'description' => 'Découvrez comment développer vos compétences transversales essentielles.',
            'type' => 'guide',
            'category' => 'Développement',
            'author' => 'Expert FWS',
            'is_free' => true,
            'is_active' => true
        ]);
    }
}
