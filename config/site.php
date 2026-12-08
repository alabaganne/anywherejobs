<?php

$name = config('app.name');

return [
    // The site name is APP_NAME (config('app.name')). To change the logo, replace the SVGs in public/brand and run `php artisan brand:images`.
    'brand' => [
        'description' => $name.' is a job and internship platform for students and professionals in Tunisia. It lists internships (PFE, summer), graduate programmes, first jobs and experienced roles in Tunisia and remote roles open to people living there, from employers and approved public sources, and says who can apply to each one.',
        'email' => 'alabaganne9@gmail.com',
        // Shown on pages by BrandLogo.vue: the square icon, and the name drawn in script for light and dark backgrounds.
        'logo' => '/brand/logo.svg',
        'wordmark' => '/brand/wordmark.svg',
        'wordmark_white' => '/brand/wordmark-white.svg',
        // PNG copies made by brand:images: browser and app icons, Google, and emails (which can't show SVG).
        'wordmark_png' => '/brand/wordmark.png',
        'icon' => '/brand/symbol.png',
        'icon_small' => '/brand/symbol-192.png',
        'apple_touch_icon' => '/brand/apple-touch-icon.png',
        'og_image' => '/brand/og-default.png',
        'theme_color' => '#0047FF',
        'background_color' => '#001F6D',
        // Brand profiles (LinkedIn, Facebook, Instagram...), comma separated
        'same_as' => array_values(array_filter(array_map('trim', explode(',', (string) env('SITE_SOCIAL_LINKS', ''))))),
        'founder' => [
            'name' => 'Ala Baganne',
            'url' => 'https://www.alabaganne.com/',
            'same_as' => ['https://www.linkedin.com/in/alabaganne/'],
        ],
    ],

    'en' => [
        'home' => ['title' => 'Jobs and internships in Tunisia | '.$name, 'description' => 'Find jobs and internships in Tunisia, and remote roles open to people living here. See who can apply, where each listing comes from and how to apply.'],
        'opportunities' => ['title' => 'Jobs and internships in Tunisia and remote | '.$name, 'description' => 'Search jobs and internships by role, field, country, work mode and experience: roles in Tunisia and remote roles open to people living here.'],
        'internships' => ['title' => 'Internships and PFE in Tunisia | '.$name, 'description' => 'Find internships, PFE projects and summer placements in Tunisia and remote. Check the programme, duration, requirements, and application deadline.'],
        'jobs' => ['title' => 'Jobs in Tunisia and remote | '.$name, 'description' => 'Find first jobs and experienced roles across full-time, part-time, and contract employment. Compare locations, salary, and requirements.'],
        'companies' => ['title' => 'Companies hiring in Tunisia | '.$name, 'description' => 'Find companies hiring in Tunisia and remote employers open to people living here. Search by name or city and see every open internship and job.'],
        'about' => ['title' => 'About '.$name.' | Jobs and internships in Tunisia, made clearer', 'description' => 'Why '.$name.' exists, what it covers, where every listing comes from, and who builds it. Jobs and internships in Tunisia and remote.'],
        'contact' => ['title' => 'Contact '.$name, 'description' => 'Contact '.$name.' about roles, source partnerships, employer hiring, or a problem with a listing.'],
        'privacy' => ['title' => 'Privacy policy | '.$name, 'description' => 'What data '.$name.' keeps, why, who sees it, how long it is kept, and how to delete your account. Covers Tunisian law 2004-63 and the GDPR.'],
        'terms' => ['title' => 'Terms of use | '.$name, 'description' => 'The rules for using '.$name.': accounts, applications, company listings, imported listings from other sites, and what is not allowed.'],
        'blog' => ['title' => 'Career guides for students and professionals | '.$name, 'description' => 'Practical advice for finding internships and jobs, preparing applications, assessing eligibility, and hiring candidates.'],
        'login' => ['title' => 'Sign in | '.$name, 'description' => 'Sign in to '.$name.' to apply, track your applications, and see your saved internships and jobs.'],
        'register' => ['title' => 'Create your account | '.$name, 'description' => 'Create a '.$name.' account to save internships and jobs, apply, and track every application in one place.'],
    ],
    'fr' => [
        'home' => ['title' => 'Emplois et stages en Tunisie | '.$name, 'description' => 'Trouvez des emplois et des stages en Tunisie, et des offres à distance ouvertes aux personnes qui y vivent. Voyez qui peut postuler, d’où vient l’offre et comment candidater.'],
        'opportunities' => ['title' => 'Offres d’emploi et de stage en Tunisie | '.$name, 'description' => 'Recherchez des emplois et des stages par métier, domaine, pays, mode de travail et expérience : en Tunisie et à distance pour les personnes qui y vivent.'],
        'internships' => ['title' => 'Stages et PFE en Tunisie | '.$name, 'description' => 'Découvrez les stages, les PFE et les stages d’été. Vérifiez la durée, les compétences demandées et la date limite.'],
        'jobs' => ['title' => 'Offres d’emploi en Tunisie et à distance | '.$name, 'description' => 'Trouvez un premier emploi ou un poste expérimenté. Comparez les lieux, la rémunération et les conditions de candidature.'],
        'companies' => ['title' => 'Entreprises qui recrutent en Tunisie | '.$name, 'description' => 'Trouvez les entreprises qui recrutent en Tunisie et les employeurs à distance ouverts aux personnes qui y vivent. Recherchez par nom ou ville et voyez leurs offres.'],
        'about' => ['title' => 'À propos du site '.$name.' | L’emploi en Tunisie en plus clair', 'description' => 'Pourquoi '.$name.' existe, ce qu’il couvre, d’où vient chaque offre et qui le construit. Emplois et stages en Tunisie et à distance.'],
        'contact' => ['title' => 'Contacter '.$name, 'description' => 'Contactez '.$name.' au sujet d’une offre, d’un partenariat de source, d’un recrutement ou d’un problème avec une annonce.'],
        'privacy' => ['title' => 'Politique de confidentialité | '.$name, 'description' => 'Les données que '.$name.' garde, pourquoi, qui y a accès, leur durée de conservation et comment supprimer votre compte. Loi tunisienne 2004-63 et RGPD.'],
        'terms' => ['title' => 'Conditions d’utilisation | '.$name, 'description' => 'Les règles d’utilisation du site '.$name.' : comptes, candidatures, offres des entreprises, offres importées d’autres sites et usages interdits.'],
        'blog' => ['title' => 'Guides carrière pour étudiants et professionnels | '.$name, 'description' => 'Conseils pratiques pour trouver un stage ou un emploi : PFE, CV, lettre de motivation, entretien et télétravail.'],
        'login' => ['title' => 'Connexion | '.$name, 'description' => 'Connectez-vous sur '.$name.' pour postuler, suivre vos candidatures et retrouver vos stages et emplois enregistrés.'],
        'register' => ['title' => 'Créer votre compte | '.$name, 'description' => 'Créez un compte '.$name.' pour enregistrer des stages et des emplois, postuler et suivre toutes vos candidatures au même endroit.'],
    ],

    // Home page questions, shown on the page and sent as FAQPage data.
    'faq' => [
        'en' => [
            ['q' => 'Do I need an account to look at roles?', 'a' => 'No. You can search and read every listing without an account. You need one to save roles, apply on '.$name.', track your applications and use the AI tools.'],
            ['q' => 'Is '.$name.' free?', 'a' => 'Yes. Browsing, saving, applying, alerts and tracking are free for everyone. The AI tools use credits: you get 20 when you sign up and 5 more every month, and one credit covers one AI task.'],
            ['q' => 'What is a PFE internship?', 'a' => 'A PFE (projet de fin d’études) is the final-year internship that many engineering and business programmes require, in Tunisia. Use the PFE search to see only these roles.'],
            ['q' => 'What does a company see when I apply?', 'a' => 'On '.$name.', the company sees your profile (headline, field and skills), the cover letter you send and your CV and files. Roles on other websites use their own forms, and opening their link does not send your CV.'],
            ['q' => 'Are there roles outside Tunisia?', 'a' => 'Only ones you can take while living in Tunisia: remote roles open to people here, and roles abroad that help with a visa or moving. Every listing says who can apply.'],
            ['q' => 'Why is a listing in English and French?', 'a' => 'We show every listing in both languages. AI translates it from the original, without changing what the employer wrote, and the original text is always one click away under "Original listing".'],
            ['q' => 'Where do the listings come from?', 'a' => 'Companies in Tunisia post their roles on '.$name.', members share roles they know about, and others come from approved public sources. Shared and imported roles link to the employer’s page.'],
            ['q' => 'Can I share a role?', 'a' => 'Yes. Anyone with an account can share a job or an internship in Tunisia, or a remote role open to people living here. Add the company and the link to apply, and it goes online right away.'],
        ],
        'fr' => [
            ['q' => 'Faut-il un compte pour consulter les offres ?', 'a' => 'Non. Vous pouvez rechercher et lire toutes les offres sans compte. Il vous en faut un pour sauvegarder des offres, candidater sur '.$name.', suivre vos candidatures et utiliser les outils d’IA.'],
            ['q' => $name.' est-il gratuit ?', 'a' => 'Oui. Consulter, sauvegarder, candidater, créer des alertes et suivre vos candidatures est gratuit pour tous. Les outils d’IA utilisent des crédits : vous en recevez 20 à l’inscription puis 5 de plus chaque mois, et un crédit couvre une tâche d’IA.'],
            ['q' => 'Qu’est-ce qu’un stage PFE ?', 'a' => 'Le PFE (projet de fin d’études) est le stage de dernière année exigé par de nombreuses écoles d’ingénieurs et de commerce, en Tunisie. Utilisez la recherche PFE pour n’afficher que ces offres.'],
            ['q' => 'Que voit l’entreprise quand je candidate ?', 'a' => 'Sur '.$name.', l’entreprise voit votre profil (titre, domaine et compétences), la lettre que vous envoyez, ainsi que votre CV et vos fichiers. Les offres d’autres sites utilisent leur propre formulaire, et ouvrir leur lien n’envoie pas votre CV.'],
            ['q' => 'Y a-t-il des offres hors de Tunisie ?', 'a' => 'Seulement celles que vous pouvez prendre en vivant en Tunisie : des offres à distance ouvertes aux personnes qui y vivent, et des offres à l’étranger avec une aide pour le visa ou le déménagement. Chaque offre indique qui peut postuler.'],
            ['q' => 'Pourquoi une offre est-elle en français et en anglais ?', 'a' => 'Nous affichons chaque offre dans les deux langues. L’IA la traduit depuis l’original sans changer ce que l’employeur a écrit, et le texte d’origine reste accessible sous « Offre d’origine ».'],
            ['q' => 'D’où viennent les offres ?', 'a' => 'Les entreprises en Tunisie publient leurs offres sur '.$name.', les membres partagent celles qu’ils connaissent, et les autres viennent de sources publiques autorisées. Les offres partagées ou importées renvoient vers la page de l’employeur.'],
            ['q' => 'Puis-je partager une offre ?', 'a' => 'Oui. Toute personne inscrite peut partager un emploi ou un stage en Tunisie, ou une offre à distance ouverte aux personnes qui y vivent. Indiquez l’entreprise et le lien pour postuler : l’offre est en ligne tout de suite.'],
        ],
    ],
];
