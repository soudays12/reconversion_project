@extends('layout')
@section('title', 'FAQ – Questions fréquentes')

@section('extra-styles')
<style>
    .faq-item details summary { list-style: none; }
    .faq-item details summary::-webkit-details-marker { display: none; }
    .faq-item details[open] summary .icon-plus  { display: none; }
    .faq-item details:not([open]) summary .icon-minus { display: none; }
    .faq-item details[open] .faq-body { animation: fadeDown .25s ease; }
    @keyframes fadeDown { from { opacity:0; transform:translateY(-6px); } to { opacity:1; transform:translateY(0); } }
</style>
@endsection

@section('content')

{{-- Hero --}}
<section class="bg-gradient-to-br from-slate-900 via-blue-950 to-slate-900 py-20 text-center">
    <div class="max-w-3xl mx-auto px-4">
        <p class="eyebrow mb-3">Centre d'aide</p>
        <h1 class="text-4xl md:text-5xl font-black text-white mb-4">Questions <span class="gradient-text">fréquentes</span></h1>
        <p class="text-slate-400 text-lg">Tout ce que vous devez savoir sur la plateforme Reconversion Pro.</p>
    </div>
</section>

<section class="max-w-4xl mx-auto px-4 py-16">

    @php
    $faqs = [
        'Inscription & Compte' => [
            [
                'q' => 'Comment créer un compte sur Reconversion Pro ?',
                'a' => 'Cliquez sur le bouton <strong>S\'inscrire</strong> en haut à droite. Remplissez le formulaire avec votre nom, email et mot de passe. Une fois connecté, vous accédez à toutes les fonctionnalités de la plateforme.'
            ],
            [
                'q' => 'Est-ce que je peux utiliser la plateforme sans créer de compte ?',
                'a' => 'Oui. La consultation des services, formations et ressources gratuites est accessible à tous. Cependant, pour <strong>s\'inscrire à une formation</strong> ou accéder aux ressources payantes, un compte est requis. La prise de rendez-vous est possible sans compte.'
            ],
            [
                'q' => 'J\'ai oublié mon mot de passe, que faire ?',
                'a' => 'Sur la page de connexion, cliquez sur <strong>Mot de passe oublié</strong>. Entrez votre email et vous recevrez un lien de réinitialisation valable 60 minutes.'
            ],
            [
                'q' => 'Puis-je modifier mes informations personnelles ?',
                'a' => 'Oui, depuis votre espace personnel vous pouvez modifier votre nom, email et mot de passe à tout moment.'
            ],
        ],
        'Formations' => [
            [
                'q' => 'Comment s\'inscrire à une formation ?',
                'a' => 'Rendez-vous sur la page <strong>Formations</strong>, choisissez une formation et cliquez sur <strong>S\'inscrire</strong>. Si vous n\'êtes pas encore connecté, vous serez redirigé vers la page de connexion avant de finaliser l\'inscription.'
            ],
            [
                'q' => 'Quels sont les formats de formations disponibles ?',
                'a' => 'Trois formats sont proposés : <strong>Présentiel</strong> (dans nos bureaux à Yaoundé ou Douala), <strong>En ligne</strong> (via visioconférence), et <strong>Hybride</strong> (combinaison des deux). Le format est précisé sur la fiche de chaque formation.'
            ],
            [
                'q' => 'Comment se déroule le paiement d\'une formation ?',
                'a' => 'Après votre inscription, un conseiller vous contacte pour confirmer les modalités de paiement. Nous acceptons les paiements par virement bancaire, Mobile Money (Orange Money, MTN MoMo) et espèces en agence. Le paiement peut être complet ou en deux fois (acompte + solde).'
            ],
            [
                'q' => 'Puis-je annuler mon inscription à une formation ?',
                'a' => 'Oui, contactez-nous par email ou téléphone au moins <strong>48h avant le début</strong> de la formation. Des frais d\'annulation peuvent s\'appliquer selon les conditions générales.'
            ],
            [
                'q' => 'Comment suivre le statut de mon inscription ?',
                'a' => 'Connectez-vous et allez dans <strong>Mes formations</strong>. Vous y verrez le statut de chaque inscription : En attente, Inscrit confirmé, Formation terminée, etc.'
            ],
            [
                'q' => 'Où se déroulent les formations en présentiel ?',
                'a' => 'Nos formations présentiel se tiennent à <strong>Yaoundé</strong> et <strong>Douala</strong>. L\'adresse exacte vous est communiquée après confirmation de votre inscription.'
            ],
        ],
        'Rendez-vous' => [
            [
                'q' => 'Comment prendre un rendez-vous avec un conseiller ?',
                'a' => 'Rendez-vous sur la page <strong>Rendez-vous</strong> et remplissez le formulaire. Indiquez votre nom, email, téléphone, le type de service souhaité et la date qui vous convient. Un conseiller confirmera rapidement votre rendez-vous.'
            ],
            [
                'q' => 'Combien de temps à l\'avance dois-je prendre mon rendez-vous ?',
                'a' => 'Nous recommandons de prendre rendez-vous <strong>au moins 48h à l\'avance</strong> pour garantir la disponibilité d\'un conseiller. Pour les urgences, contactez-nous directement par téléphone.'
            ],
            [
                'q' => 'Le rendez-vous est-il payant ?',
                'a' => 'Le <strong>premier rendez-vous de découverte</strong> est gratuit. Les consultations de suivi sont incluses dans les forfaits de service que vous choisissez.'
            ],
            [
                'q' => 'Que se passe-t-il si je dois annuler mon rendez-vous ?',
                'a' => 'Prévenez-nous par email (info@reconversionpro.cm) ou par téléphone. Nous déprogrammerons votre rendez-vous sans frais si vous nous contactez au moins <strong>24h avant</strong>.'
            ],
        ],
        'Ressources' => [
            [
                'q' => 'Quels types de ressources sont disponibles ?',
                'a' => 'La plateforme propose 4 types de ressources : <strong>Guides</strong> (documents pratiques), <strong>Templates</strong> (modèles prêts à l\'emploi), <strong>Articles</strong> (conseils d\'experts), et <strong>E-books</strong> (ouvrages complets).'
            ],
            [
                'q' => 'Toutes les ressources sont-elles gratuites ?',
                'a' => 'Une grande partie des ressources est <strong>entièrement gratuite</strong>. Certains e-books et ressources premium nécessitent un compte connecté et peuvent être payants. Chaque ressource indique clairement si elle est gratuite ou non.'
            ],
            [
                'q' => 'Comment télécharger une ressource ?',
                'a' => 'Cliquez sur la ressource souhaitée, puis sur le bouton <strong>Télécharger</strong> ou <strong>Accéder</strong>. Si la ressource est gratuite, le téléchargement démarre immédiatement. Sinon, vous serez invité à vous connecter.'
            ],
        ],
        'Services & Accompagnement' => [
            [
                'q' => 'Quelles sont les 4 catégories de services proposées ?',
                'a' => '<ul class="list-disc pl-5 space-y-1 mt-1"><li><strong>Reconversion</strong> : Bilan de compétences, plan d\'action, formation adaptée</li><li><strong>Transition</strong> : Analyse, repositionnement stratégique, intégration</li><li><strong>Développement</strong> : Coaching individuel, soft skills, leadership</li><li><strong>Organismes</strong> : Qualiopie, gestion OPCO, ingénierie de formation</li></ul>'
            ],
            [
                'q' => 'La plateforme couvre-t-elle tout le Cameroun ?',
                'a' => 'Oui. Nos services sont accessibles depuis les <strong>10 régions du Cameroun</strong> : Adamaoua, Centre, Est, Extrême-Nord, Littoral, Nord, Nord-Ouest, Ouest, Sud et Sud-Ouest. Les consultations en ligne permettent d\'être accompagné depuis n\'importe quelle région.'
            ],
            [
                'q' => 'Les tarifs sont-ils en XAF ?',
                'a' => 'Oui, tous nos tarifs sont affichés en <strong>Franc CFA (XAF)</strong>, la devise officielle de la zone CEMAC, adaptée au marché camerounais.'
            ],
        ],
        'Technique' => [
            [
                'q' => 'La plateforme est-elle sécurisée ?',
                'a' => 'Oui. La plateforme utilise HTTPS, les mots de passe sont chiffrés (bcrypt), tous les formulaires sont protégés contre les attaques CSRF, et les données sont validées côté serveur. Aucune donnée bancaire n\'est stockée sur la plateforme.'
            ],
            [
                'q' => 'Quels navigateurs sont supportés ?',
                'a' => 'La plateforme est compatible avec tous les navigateurs modernes : Chrome, Firefox, Safari, Edge. Elle est entièrement responsive et fonctionne parfaitement sur mobile et tablette.'
            ],
            [
                'q' => 'J\'ai un problème technique, qui contacter ?',
                'a' => 'Envoyez un email à <strong>info@reconversionpro.cm</strong> en décrivant le problème (page concernée, message d\'erreur, navigateur utilisé). Notre équipe technique vous répond sous 24h ouvrées.'
            ],
        ],
    ];
    @endphp

    {{-- Search hint --}}
    <div class="mb-10 text-center">
        <p class="text-slate-500 text-sm">{{ array_sum(array_map('count', $faqs)) }} questions — utilisez <kbd class="bg-slate-100 border border-slate-300 text-slate-600 rounded px-1.5 py-0.5 text-xs font-mono">Ctrl+F</kbd> pour rechercher</p>
    </div>

    {{-- Categories --}}
    @foreach($faqs as $category => $items)
    <div class="mb-10">
        <div class="flex items-center gap-3 mb-5">
            <div class="w-1 h-7 bg-amber-400 rounded-full"></div>
            <h2 class="text-xl font-bold text-slate-800">{{ $category }}</h2>
        </div>

        <div class="space-y-3 faq-item">
            @foreach($items as $i => $faq)
            <details class="card p-0 overflow-hidden group" {{ $i === 0 && $loop->parent->first ? 'open' : '' }}>
                <summary class="flex items-center justify-between p-5 cursor-pointer select-none">
                    <span class="font-semibold text-slate-800 pr-4 text-sm md:text-base">{{ $faq['q'] }}</span>
                    <span class="flex-shrink-0 w-7 h-7 rounded-full bg-amber-50 border border-amber-200 flex items-center justify-center transition">
                        <i class="fas fa-plus icon-plus text-amber-500 text-xs"></i>
                        <i class="fas fa-minus icon-minus text-amber-500 text-xs"></i>
                    </span>
                </summary>
                <div class="faq-body px-5 pb-5 text-slate-600 text-sm leading-relaxed border-t border-slate-100 pt-4">
                    {!! $faq['a'] !!}
                </div>
            </details>
            @endforeach
        </div>
    </div>
    @endforeach

    {{-- CTA --}}
    <div class="mt-16 bg-gradient-to-r from-blue-900 to-slate-900 rounded-2xl p-10 text-center text-white">
        <i class="fas fa-headset text-amber-400 text-4xl mb-4"></i>
        <h3 class="text-2xl font-bold mb-2">Vous n'avez pas trouvé votre réponse ?</h3>
        <p class="text-slate-400 mb-6">Notre équipe est disponible du lundi au vendredi de 8h à 18h.</p>
        <div class="flex flex-col sm:flex-row gap-3 justify-center">
            <a href="{{ route('contact') }}" class="btn-primary"><i class="fas fa-envelope mr-2"></i>Nous écrire</a>
            <a href="{{ route('appointments.create') }}" class="btn-outline"><i class="fas fa-calendar mr-2"></i>Prendre un RDV</a>
        </div>
    </div>

</section>
@endsection
