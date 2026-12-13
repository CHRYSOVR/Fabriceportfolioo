<?php
/**
 * PORTFOLIO CV — CHRYS SANNE-TIA
 */

$profile = [
    'name'      => 'Chrys Sanne-Tia',
    'full_name' => 'Aimé Chrys F. Sanne-Tia',
    'title'     => 'Développeur Web Full-Stack',
    'spec'      => 'PHP, Laravel, React & MySQL',
    'photo'     => 'images/Tof.jpeg',
    'cv_file'   => 'Docs/Cv New ST 2026 .pdf',
    'email'     => 'sannetia2003@example.com',
    'github'    => 'https://github.com/CHRYSOVR',
    'linkedin'  => 'https://www.linkedin.com/in/aim%C3%A9-chrys-fabrice-s-b7249a1a9/',
    'whatsapp'  => 'https://Wa.me/+22597965200/',
    'facebook'  => 'https://www.facebook.com/chrysover30/',
    'bio'       => "Titulaire d'une Licence Professionnelle en Génie Logiciel, je conçois des architectures web fiables, rapides et soignées — de la modélisation SQL aux interfaces interactives.",
];

$skills_backend = [
    ['name' => 'PHP 8+',           'url' => 'https://www.php.net/downloads.php'],
    ['name' => 'Laravel',          'url' => 'https://laravel.com/'],
    ['name' => 'MySQL',            'url' => 'https://www.mysql.com/fr/'],
    ['name' => 'Architecture MVC', 'url' => null],
    ['name' => 'API REST',         'url' => null],
];

$skills_frontend = [
    ['name' => 'HTML5',      'url' => 'https://developer.mozilla.org/fr/docs/Web/HTML'],
    ['name' => 'CSS3',       'url' => 'https://devdocs.io/css/'],
    ['name' => 'JavaScript', 'url' => 'https://developer.mozilla.org/en-US/docs/Web/JavaScript'],
    ['name' => 'Bootstrap',  'url' => 'https://getbootstrap.com/'],
    ['name' => 'React JS',   'url' => 'https://react.dev/'],
];

$skills_tools = [
    ['name' => 'Git / GitHub', 'url' => 'https://github.com/CHRYSOVR'],
    ['name' => 'WordPress',    'url' => 'https://fr.wordpress.org/'],
    ['name' => 'Drupal',       'url' => 'https://new.drupal.org/home'],
    ['name' => 'Linux / Bash', 'url' => null],
];

$experiences = [
    [
        'num'     => '01',
        'company' => 'TENET CORP',
        'role'    => 'Stage de Validation BTS — Développeur Web',
        'period'  => 'Janvier 2025 – Mars 2025',
        'tasks'   => [
            "Conception et développement complet d'un site web de gestion d'une salle de gym (inscriptions, abonnements, planning).",
            "Extension du logiciel interne de l'entreprise avec de nouveaux modules fonctionnels.",
            "Collaboration avec l'équipe technique sur des livrables de production et optimisation des requêtes SQL.",
        ],
    ],
    [
        'num'     => '02',
        'company' => 'Hackathon Google',
        'role'    => 'Développeur Web & Mobile',
        'period'  => '20 Juillet 2025',
        'tasks'   => [
            "Développement d'une plateforme dédiée à la traduction et à la valorisation des langues locales.",
            "Optimisation des temps de réponse et intégration d'interfaces adaptatives pour smartphones.",
            "Déploiement rapide sous contrainte de temps et travail collaboratif en méthode agile.",
        ],
    ],
];

$education = [
    [
        'school'    => 'GECOS FORMATION',
        'diploma'   => 'Licence Professionnelle en Génie Logiciel',
        'period'    => '2022 – 2025',
        'desc'      => 'Algorithmique avancée, bases de données relationnelles, conception MVC et architectures client-serveur.',
        'highlight' => true,
    ],
    [
        'school'    => 'GECOS FORMATION',
        'diploma'   => 'Brevet de Technicien Supérieur (BTS IDA)',
        'period'    => '2022 – 2024',
        'desc'      => "Informatique et Développement d'Applications : programmation web, administration réseau et systèmes de gestion.",
        'highlight' => false,
    ],
    [
        'school'    => 'UDEMY / PROJETS',
        'diploma'   => 'Perfectionnement Full-Stack (PHP, Laravel, React, MySQL)',
        'period'    => '2023 – Présent',
        'desc'      => "Réalisation continue d'applications pratiques, sécurisation des formulaires, gestion des sessions et intégration API.",
        'highlight' => true,
    ],
    [
        'school'    => 'COLLÈGE SAINT CHALMEL YOPOUGON',
        'diploma'   => 'Baccalauréat Série D (Scientifique)',
        'period'    => '2022',
        'desc'      => 'Solide base en logique mathématique et raisonnement analytique.',
        'highlight' => false,
    ],
];

$projects = [
    [
        'num'        => '01 · BACK-END',
        'short_title'=> "Hébergeur d'Images",
        'title'      => "Hébergeur d'Images",
        'category'   => 'php',
        'tech'       => 'PHP / MySQL / CSS3',
        'desc'       => "Application web sécurisée permettant de téléverser, indexer, prévisualiser et partager des images en ligne avec génération d'URLs uniques.",
        'highlights' => "Validation stricte des types MIME et taille de fichier|Stockage indexé en base MySQL avec identifiants uniques|Prévisualisation instantanée et lien de partage direct",
        'url'        => 'https://github.com/CHRYSOVR/Hebergeur-Images',
        'svg'        => '<rect x="8" y="10" width="54" height="36" rx="8" stroke="currentColor" stroke-width="1.5"/><path d="M24 34l9-9 7 7 5-5 7 7" stroke="#D49635" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/><path d="M68 28h36" stroke="currentColor" stroke-width="1.5" stroke-dasharray="4 4"/><rect x="110" y="14" width="46" height="28" rx="6" stroke="currentColor" stroke-width="1.5"/><path d="M162 28h28" stroke="currentColor" stroke-width="1.5" stroke-dasharray="4 4"/><circle cx="210" cy="28" r="14" stroke="#D49635" stroke-width="1.5"/>',
    ],
    [
        'num'        => '02 · FRONT-END',
        'short_title'=> 'CV en Ligne Interactif',
        'title'      => 'CV en Ligne Interactif',
        'category'   => 'frontend',
        'tech'       => 'HTML5 / CSS3 / JS',
        'desc'       => 'Portfolio web responsive valorisant le parcours, les compétences et les projets avec une navigation fluide et des interactions dynamiques.',
        'highlights' => 'Mise en page adaptative mobile et desktop|Navigation fluide entre les sections du CV|Mise en valeur structurée des expériences et diplômes',
        'url'        => 'https://github.com/CHRYSOVR/CV_en_ligne_Interactif',
        'svg'        => '<rect x="10" y="8" width="130" height="40" rx="8" stroke="currentColor" stroke-width="1.5"/><line x1="22" y1="20" x2="80" y2="20" stroke="#D49635" stroke-width="2" stroke-linecap="round"/><line x1="22" y1="30" x2="120" y2="30" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/><line x1="22" y1="38" x2="96" y2="38" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/><rect x="160" y="10" width="68" height="36" rx="8" stroke="#D49635" stroke-width="1.5"/>',
    ],
    [
        'num'        => '03 · BACK-END',
        'short_title'=> "Raccourcisseur d'URL",
        'title'      => "Raccourcisseur d'URL Express",
        'category'   => 'php',
        'tech'       => 'PHP / MySQL / MVC',
        'desc'       => "Système d'encodage et de redirection d'adresses web avec suivi des clics, requêtes préparées et protection anti-injection.",
        'highlights' => 'Génération de raccourcis uniques et redirection HTTP rapide|Comptage et suivi des clics par lien|Protection SQL via PDO et validation des URLs soumises',
        'url'        => 'https://github.com/CHRYSOVR/Racourcisseur_D_URL_Express',
        'svg'        => '<rect x="8" y="16" width="84" height="24" rx="12" stroke="currentColor" stroke-width="1.5"/><path d="M98 28h40" stroke="#D49635" stroke-width="1.8" stroke-linecap="round"/><path d="M132 22l6 6-6 6" stroke="#D49635" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/><rect x="148" y="16" width="82" height="24" rx="12" stroke="#D49635" stroke-width="1.5"/>',
    ],
    [
        'num'        => '04 · FULL-STACK',
        'short_title'=> 'Gestion de Salle de GYM',
        'title'      => 'Site de Gestion de Salle de GYM',
        'category'   => 'fullstack',
        'tech'       => 'PHP / MySQL / Bootstrap 5',
        'desc'       => 'Plateforme complète facilitant la gestion des adhérents, la souscription aux abonnements sportifs, les paiements et la planification.',
        'highlights' => "Gestion complète des inscriptions et fiches membres|Souscription aux formules d'abonnement et suivi financier|Planification des séances et tableau de bord administrateur",
        'url'        => 'https://github.com/CHRYSOVR/gestionSalleDeGym',
        'svg'        => '<rect x="8" y="10" width="64" height="36" rx="8" stroke="currentColor" stroke-width="1.5"/><rect x="84" y="10" width="64" height="36" rx="8" stroke="#D49635" stroke-width="1.5"/><rect x="160" y="10" width="70" height="36" rx="8" stroke="currentColor" stroke-width="1.5"/><path d="M98 34l8-10 7 6 9-12 8 16" stroke="#D49635" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>',
    ],
    [
        'num'        => '05 · SÉCURITÉ',
        'short_title'=> 'Espace Membre Classique',
        'title'      => 'Espace Membre Classique',
        'category'   => 'php',
        'tech'       => 'PHP / MySQL / Sessions',
        'desc'       => "Module d'authentification avec hachage sécurisé des mots de passe (bcrypt), gestion des sessions et formulaire de contact.",
        'highlights' => 'Inscription, connexion et déconnexion sécurisées|Hachage des mots de passe avec bcrypt|Gestion des cookies de session et protection des routes',
        'url'        => 'https://github.com/CHRYSOVR/Espace_Membre_Classique',
        'svg'        => '<circle cx="48" cy="28" r="16" stroke="currentColor" stroke-width="1.5"/><path d="M72 28h46" stroke="#D49635" stroke-width="1.5" stroke-dasharray="4 4"/><rect x="124" y="16" width="38" height="24" rx="6" stroke="#D49635" stroke-width="1.5"/><path d="M168 28h30" stroke="currentColor" stroke-width="1.5" stroke-dasharray="4 4"/><rect x="204" y="12" width="26" height="32" rx="6" stroke="currentColor" stroke-width="1.5"/>',
    ],
    [
        'num'        => '06 · FULL-STACK',
        'short_title'=> 'Espace Membre Netflix',
        'title'      => 'Espace Membre Façon Netflix',
        'category'   => 'fullstack',
        'tech'       => 'PHP / MySQL / UI Streaming',
        'desc'       => 'Interface inspirée de Netflix intégrant la gestion des profils multi-utilisateurs, un catalogue multimédia et un tableau de bord admin.',
        'highlights' => "Gestion de profils multi-utilisateurs par compte|Catalogue multimédia structuré par catégories|Panneau d'administration pour publier et gérer les contenus",
        'url'        => 'https://github.com/CHRYSOVR/espace_Membre_Comme_Netflix',
        'svg'        => '<rect x="8" y="8" width="48" height="40" rx="6" stroke="currentColor" stroke-width="1.5"/><rect x="64" y="8" width="48" height="40" rx="6" stroke="#D49635" stroke-width="1.5"/><rect x="120" y="8" width="48" height="40" rx="6" stroke="currentColor" stroke-width="1.5"/><rect x="176" y="8" width="54" height="40" rx="6" stroke="currentColor" stroke-width="1.5"/><path d="M84 22l12 6-12 6V22z" stroke="#D49635" stroke-width="1.5" stroke-linejoin="round"/>',
    ],
];

$recommendations = [
    [
        'quote'  => "Chrys fait preuve d'une rigueur exemplaire et d'une formidable capacité d'apprentissage en développement web. Un atout majeur pour n'importe quelle équipe technique !",
        'author' => 'Directeur Technique · Projet Web',
    ],
    [
        'quote'  => "Son autonomie sur les technologies PHP et MySQL et sa maîtrise de l'intégration front-end en font un développeur complet, pragmatique et efficace.",
        'author' => 'Lead Developer',
    ],
];

function e(string $str): string {
    return htmlspecialchars($str, ENT_QUOTES | ENT_HTML5, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="description" content="Portfolio de <?= e($profile['name']) ?> — <?= e($profile['title']) ?> (<?= e($profile['spec']) ?>) basé en Côte d'Ivoire." />
  <meta name="author" content="<?= e($profile['name']) ?>" />

  <title><?= e($profile['name']) ?> | <?= e($profile['title']) ?></title>

  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500&family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Syne:wght@600;700;800&display=swap" rel="stylesheet" />

  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          fontFamily: {
            display: ['Syne', 'system-ui', 'sans-serif'],
            sans: ['Plus Jakarta Sans', 'system-ui', 'sans-serif'],
            mono: ['JetBrains Mono', 'monospace'],
          },
          colors: {
            gold: {
              300: '#F2C97D',
              400: '#E5AC4E',
              500: '#D49635',
              600: '#B57A1F',
            },
          },
        },
      },
    };
  </script>

  <link rel="stylesheet" href="css/portfolio.css" />
</head>
<body class="bg-zinc-950 text-zinc-100 font-sans antialiased selection:bg-gold-500/30 selection:text-gold-300">

  <div id="scroll-progress" class="fixed top-0 left-0 right-0 h-[2px] bg-gold-500 z-50"></div>

  <header class="sticky top-0 z-40 bg-zinc-950/80 backdrop-blur-xl border-b border-white/10">
    <div class="max-w-6xl mx-auto px-4 sm:px-6">
      <div class="flex items-center justify-between h-16">

        <a href="#hero" class="flex items-center gap-3 group focus:outline-none">
          <span class="inline-flex items-center justify-center w-9 h-9 rounded-xl bg-gold-500 text-zinc-950 font-display text-sm font-extrabold tracking-tight transition-transform duration-200 group-hover:scale-105 group-hover:bg-gold-400">
            CS
          </span>
          <div class="leading-tight">
            <span class="block text-sm font-semibold text-white tracking-tight"><?= e($profile['name']) ?></span>
            <span class="block text-[11px] font-mono text-zinc-400">FULL-STACK DEV</span>
          </div>
        </a>

        <nav class="hidden md:flex items-center gap-1" aria-label="Navigation principale">
          <a href="#hero" data-nav-link="hero" class="px-3.5 py-2 rounded-lg text-sm font-medium text-gold-400 bg-white/10 transition-colors hover:text-gold-400">
            Accueil
          </a>
          <a href="#skills" data-nav-link="skills" class="px-3.5 py-2 rounded-lg text-sm font-medium text-zinc-300 transition-colors hover:text-gold-400 hover:bg-white/5">
            Compétences
          </a>

          <div class="relative" data-dropdown>
            <button
              type="button"
              data-dropdown-trigger
              data-nav-link="experience,education"
              aria-expanded="false"
              aria-haspopup="true"
              class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg text-sm font-medium text-zinc-300 transition-colors hover:text-gold-400 hover:bg-white/5 focus:outline-none focus-visible:ring-2 focus-visible:ring-gold-500"
            >
              <span>Parcours</span>
              <svg data-dropdown-chevron class="w-4 h-4 transition-transform duration-200" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
              </svg>
            </button>

            <div data-dropdown-panel class="menu-panel absolute left-0 mt-2.5 w-72 rounded-2xl bg-zinc-900 border border-white/15 shadow-2xl p-2" role="menu">
              <a href="#experience" class="flex items-start gap-3 px-3 py-2.5 rounded-xl hover:bg-white/5 transition-colors group" role="menuitem">
                <span class="mt-0.5 w-8 h-8 rounded-lg bg-gold-500/15 text-gold-400 inline-flex items-center justify-center shrink-0 group-hover:bg-gold-500 group-hover:text-zinc-950 transition-colors">
                  <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M20 7h-4V5a2 2 0 00-2-2h-4a2 2 0 00-2 2v2H4a2 2 0 00-2 2v9a2 2 0 002 2h16a2 2 0 002-2V9a2 2 0 00-2-2zM10 5h4v2h-4V5z" />
                  </svg>
                </span>
                <span>
                  <span class="block text-sm font-semibold text-white group-hover:text-gold-400">Expérience</span>
                  <span class="block text-xs text-zinc-400">TENET CORP &amp; Hackathon Google</span>
                </span>
              </a>
              <a href="#education" class="flex items-start gap-3 px-3 py-2.5 rounded-xl hover:bg-white/5 transition-colors group" role="menuitem">
                <span class="mt-0.5 w-8 h-8 rounded-lg bg-gold-500/15 text-gold-400 inline-flex items-center justify-center shrink-0 group-hover:bg-gold-500 group-hover:text-zinc-950 transition-colors">
                  <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 14l9-5-9-5-9 5 9 5zm0 0v6m-4-3l4 2 4-2" />
                  </svg>
                </span>
                <span>
                  <span class="block text-sm font-semibold text-white group-hover:text-gold-400">Formation</span>
                  <span class="block text-xs text-zinc-400">Licence Génie Logiciel &amp; BTS IDA</span>
                </span>
              </a>
              <div class="my-1.5 border-t border-white/10"></div>
              <a href="<?= e($profile['cv_file']) ?>" target="_blank" class="flex items-center justify-between px-3 py-2.5 rounded-xl text-sm font-semibold text-gold-400 hover:bg-white/5 transition-colors" role="menuitem">
                <span>Télécharger le CV (PDF)</span>
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M7 10l5 5 5-5M12 15V3" />
                </svg>
              </a>
            </div>
          </div>

          <a href="#projects" data-nav-link="projects" class="px-3.5 py-2 rounded-lg text-sm font-medium text-zinc-300 transition-colors hover:text-gold-400 hover:bg-white/5">
            Projets
          </a>
          <a href="#recommendations" data-nav-link="recommendations" class="px-3.5 py-2 rounded-lg text-sm font-medium text-zinc-300 transition-colors hover:text-gold-400 hover:bg-white/5">
            Avis
          </a>
        </nav>

        <div class="hidden md:flex items-center gap-2.5">
          <button
            type="button"
            data-open-command
            title="Navigation rapide (Ctrl+K)"
            class="inline-flex items-center gap-2 px-3 py-2 rounded-xl bg-white/5 border border-white/10 text-xs font-mono text-zinc-300 hover:border-gold-500/60 hover:text-gold-400 transition-colors"
          >
            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M11 19a8 8 0 100-16 8 8 0 000 16z" />
            </svg>
            <span>Ctrl+K</span>
          </button>

          <div class="relative" data-dropdown>
            <button
              type="button"
              data-dropdown-trigger
              aria-expanded="false"
              aria-haspopup="true"
              class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-gold-500 text-zinc-950 text-sm font-bold transition-all duration-200 hover:bg-gold-400 focus:outline-none focus-visible:ring-2 focus-visible:ring-gold-500"
            >
              <span>Me contacter</span>
              <svg data-dropdown-chevron class="w-4 h-4 transition-transform duration-200" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
              </svg>
            </button>

            <div data-dropdown-panel class="menu-panel absolute right-0 mt-2.5 w-64 rounded-2xl bg-zinc-900 border border-white/15 shadow-2xl p-2" role="menu">
              <a href="mailto:<?= e($profile['email']) ?>" class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl text-sm font-medium text-zinc-200 hover:bg-white/5 hover:text-gold-400 transition-colors" role="menuitem">
                <svg class="w-4 h-4 text-gold-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l9 6 9-6M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                </svg>
                <span>Envoyer un email</span>
              </a>
              <button type="button" data-copy-email="<?= e($profile['email']) ?>" class="w-full flex items-center gap-2.5 px-3 py-2.5 rounded-xl text-sm font-medium text-zinc-200 hover:bg-white/5 hover:text-gold-400 transition-colors text-left" role="menuitem">
                <svg class="w-4 h-4 text-gold-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z" />
                </svg>
                <span data-copy-label>Copier l&apos;email</span>
              </button>
              <div class="my-1.5 border-t border-white/10"></div>
              <a href="<?= e($profile['whatsapp']) ?>" target="_blank" rel="noopener noreferrer" class="flex items-center justify-between px-3 py-2 rounded-xl text-sm text-zinc-300 hover:bg-white/5 hover:text-gold-400 transition-colors" role="menuitem">
                <span>WhatsApp</span>
                <span class="text-xs text-zinc-500">↗</span>
              </a>
              <a href="<?= e($profile['linkedin']) ?>" target="_blank" rel="noopener noreferrer" class="flex items-center justify-between px-3 py-2 rounded-xl text-sm text-zinc-300 hover:bg-white/5 hover:text-gold-400 transition-colors" role="menuitem">
                <span>LinkedIn</span>
                <span class="text-xs text-zinc-500">↗</span>
              </a>
              <a href="<?= e($profile['github']) ?>" target="_blank" rel="noopener noreferrer" class="flex items-center justify-between px-3 py-2 rounded-xl text-sm text-zinc-300 hover:bg-white/5 hover:text-gold-400 transition-colors" role="menuitem">
                <span>GitHub</span>
                <span class="text-xs text-zinc-500">↗</span>
              </a>
            </div>
          </div>
        </div>

        <div class="flex md:hidden items-center gap-2">
          <button type="button" data-open-command aria-label="Recherche rapide" class="p-2 rounded-lg text-zinc-300 hover:bg-white/10">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
              <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M11 19a8 8 0 100-16 8 8 0 000 16z" />
            </svg>
          </button>
          <button
            id="mobile-menu-btn"
            type="button"
            aria-expanded="false"
            aria-controls="mobile-menu"
            aria-label="Ouvrir le menu"
            class="inline-flex items-center justify-center p-2 rounded-lg text-zinc-300 hover:bg-white/10"
          >
            <svg id="mobile-icon-open" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
              <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
            </svg>
            <svg id="mobile-icon-close" class="w-5 h-5 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
              <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
            </svg>
          </button>
        </div>
      </div>
    </div>

    <div id="mobile-menu" class="hidden md:hidden border-t border-white/10 bg-zinc-950">
      <div class="max-w-6xl mx-auto px-4 py-3 space-y-1">
        <a href="#hero" class="block px-3 py-2 rounded-lg text-sm font-medium text-zinc-200 hover:bg-white/5 hover:text-gold-400">Accueil</a>
        <a href="#skills" class="block px-3 py-2 rounded-lg text-sm font-medium text-zinc-200 hover:bg-white/5 hover:text-gold-400">Compétences</a>

        <div>
          <button id="mobile-parcours-btn" type="button" aria-expanded="false" class="w-full flex items-center justify-between px-3 py-2 rounded-lg text-sm font-medium text-zinc-200 hover:bg-white/5 hover:text-gold-400">
            <span>Parcours</span>
            <svg id="mobile-parcours-chevron" class="w-4 h-4 transition-transform duration-150" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
              <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
            </svg>
          </button>
          <div id="mobile-parcours-content" class="accordion-content">
            <div class="accordion-inner pl-4 space-y-1">
              <a href="#experience" class="block px-3 py-1.5 rounded-lg text-sm text-zinc-400 hover:text-gold-400">Expérience professionnelle</a>
              <a href="#education" class="block px-3 py-1.5 rounded-lg text-sm text-zinc-400 hover:text-gold-400">Éducation &amp; Diplômes</a>
              <a href="<?= e($profile['cv_file']) ?>" target="_blank" class="block px-3 py-1.5 rounded-lg text-sm font-semibold text-gold-400">Télécharger le CV (PDF)</a>
            </div>
          </div>
        </div>

        <a href="#projects" class="block px-3 py-2 rounded-lg text-sm font-medium text-zinc-200 hover:bg-white/5 hover:text-gold-400">Projets</a>
        <a href="#recommendations" class="block px-3 py-2 rounded-lg text-sm font-medium text-zinc-200 hover:bg-white/5 hover:text-gold-400">Recommandations</a>

        <div class="pt-2 mt-2 border-t border-white/10 flex items-center gap-2">
          <a href="mailto:<?= e($profile['email']) ?>" class="flex-1 text-center px-4 py-2.5 rounded-xl bg-gold-500 text-zinc-950 text-sm font-bold">
            Envoyer un email
          </a>
          <a href="<?= e($profile['whatsapp']) ?>" target="_blank" rel="noopener noreferrer" class="px-4 py-2.5 rounded-xl border border-white/15 text-sm font-medium text-zinc-200">
            WhatsApp
          </a>
        </div>
      </div>
    </div>
  </header>

  <main>

    <!-- HERO MONUMENTAL OBSIDIENNE -->
    <section id="hero" class="relative overflow-hidden bg-zinc-950 text-white">
      <div class="obsidian-grid absolute inset-0 pointer-events-none"></div>
      <div class="absolute top-12 right-1/4 w-[28rem] h-[28rem] rounded-full bg-gold-500/10 blur-[120px] pointer-events-none"></div>

      <div class="relative max-w-6xl mx-auto px-4 sm:px-6 pt-14 pb-16 sm:pt-24 sm:pb-20">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">

          <div class="lg:col-span-7 space-y-7">
            <div class="hero-line-mask">
              <div class="hero-line-anim hero-delay-1 inline-flex items-center gap-2.5 px-3.5 py-1.5 rounded-full bg-white/5 border border-gold-500/30 text-gold-300 text-xs font-mono">
                <span class="relative flex h-2 w-2">
                  <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-gold-400 opacity-75"></span>
                  <span class="relative inline-flex rounded-full h-2 w-2 bg-gold-500"></span>
                </span>
                DISPONIBLE · CÔTE D&apos;IVOIRE &amp; REMOTE
              </div>
            </div>

            <div class="space-y-3">
              <h1 class="font-display text-4xl sm:text-6xl lg:text-[4.25rem] font-extrabold tracking-tight leading-[1.03]">
                <span class="hero-line-mask block"><span class="hero-line-anim hero-delay-1 text-white">Chrys</span></span>
                <span class="hero-line-mask block"><span class="hero-line-anim hero-delay-2 text-gold-400">Sanne-Tia.</span></span>
              </h1>
              <div class="hero-line-mask">
                <p class="hero-line-anim hero-delay-3 text-lg sm:text-2xl font-medium text-zinc-300 tracking-tight pt-1">
                  <?= e($profile['title']) ?> <span class="text-gold-500 mx-1">/</span> <?= e($profile['spec']) ?>
                </p>
              </div>
            </div>

            <div class="hero-line-mask">
              <p class="hero-line-anim hero-delay-4 text-base sm:text-lg text-zinc-400 leading-relaxed max-w-xl">
                <?= e($profile['bio']) ?>
              </p>
            </div>

            <div class="hero-line-mask">
              <div class="hero-line-anim hero-delay-4 flex flex-wrap items-center gap-3.5 pt-2">
                <a href="<?= e($profile['cv_file']) ?>" target="_blank" class="inline-flex items-center gap-2.5 px-6 py-3.5 rounded-xl bg-gold-500 text-zinc-950 text-sm font-bold transition-all duration-200 hover:bg-gold-400 hover:-translate-y-0.5 shadow-lg shadow-gold-500/15">
                  <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M7 10l5 5 5-5M12 15V3" />
                  </svg>
                  Télécharger mon CV
                </a>
                <a href="#projects" class="group inline-flex items-center gap-2.5 px-6 py-3.5 rounded-xl bg-white/5 border border-white/15 text-white text-sm font-semibold transition-all duration-200 hover:border-gold-500/60 hover:text-gold-300">
                  Explorer les projets
                  <svg class="w-4 h-4 transition-transform duration-200 group-hover:translate-x-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                  </svg>
                </a>
              </div>
            </div>
          </div>

          <div class="lg:col-span-5 flex justify-center lg:justify-end">
            <div id="hero-tilt-card" class="tilt-card relative w-72 sm:w-80 rounded-3xl bg-zinc-900 border border-white/15 p-3 shadow-2xl">
              <div class="tilt-sheen absolute inset-0 rounded-3xl pointer-events-none z-20"></div>

              <span class="absolute -top-2 -left-2 text-gold-500 font-mono text-xs select-none">+</span>
              <span class="absolute -top-2 -right-2 text-gold-500 font-mono text-xs select-none">+</span>
              <span class="absolute -bottom-2 -left-2 text-gold-500 font-mono text-xs select-none">+</span>
              <span class="absolute -bottom-2 -right-2 text-gold-500 font-mono text-xs select-none">+</span>

              <div class="relative aspect-[4/5] rounded-2xl overflow-hidden bg-zinc-100">
                <img
                  src="<?= e($profile['photo']) ?>"
                  alt="Portrait de <?= e($profile['name']) ?>"
                  loading="eager"
                  class="w-full h-full object-cover object-top"
                />
                <div class="absolute inset-x-0 bottom-0 h-20 bg-gradient-to-t from-zinc-950/60 to-transparent pointer-events-none"></div>
              </div>

              <div class="pt-3.5 pb-1 px-1.5 flex items-center justify-between">
                <div>
                  <p class="text-sm font-semibold text-white"><?= e($profile['full_name']) ?></p>
                  <p class="text-xs font-mono text-zinc-400">Licence Génie Logiciel</p>
                </div>
                <span class="text-[11px] font-mono font-semibold px-2.5 py-1 rounded-lg bg-gold-500/15 text-gold-300 border border-gold-500/30">
                  PHP · REACT
                </span>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="border-t border-white/10 bg-zinc-900/50 py-4 overflow-hidden marquee-wrap">
        <div class="marquee-track font-mono text-xs tracking-widest uppercase text-zinc-400">
          <div class="flex items-center gap-8 px-4">
            <span>PHP 8+</span><span class="text-gold-500">◆</span>
            <span>Laravel</span><span class="text-gold-500">◆</span>
            <span>React JS</span><span class="text-gold-500">◆</span>
            <span>MySQL</span><span class="text-gold-500">◆</span>
            <span>Architecture MVC</span><span class="text-gold-500">◆</span>
            <span>API REST</span><span class="text-gold-500">◆</span>
            <span>Tailwind CSS</span><span class="text-gold-500">◆</span>
            <span>JavaScript ES6+</span><span class="text-gold-500">◆</span>
            <span>Git &amp; GitHub</span><span class="text-gold-500">◆</span>
          </div>
          <div class="flex items-center gap-8 px-4" aria-hidden="true">
            <span>PHP 8+</span><span class="text-gold-500">◆</span>
            <span>Laravel</span><span class="text-gold-500">◆</span>
            <span>React JS</span><span class="text-gold-500">◆</span>
            <span>MySQL</span><span class="text-gold-500">◆</span>
            <span>Architecture MVC</span><span class="text-gold-500">◆</span>
            <span>API REST</span><span class="text-gold-500">◆</span>
            <span>Tailwind CSS</span><span class="text-gold-500">◆</span>
            <span>JavaScript ES6+</span><span class="text-gold-500">◆</span>
            <span>Git &amp; GitHub</span><span class="text-gold-500">◆</span>
          </div>
        </div>
      </div>
    </section>

    <!-- COMPÉTENCES ALBÂTRE -->
    <section id="skills" class="relative bg-[#F5F3EE] text-zinc-900 py-20 sm:py-24 overflow-hidden">
      <div class="alabaster-dots absolute inset-0 opacity-60 pointer-events-none"></div>

      <div class="relative max-w-6xl mx-auto px-4 sm:px-6">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-12" data-reveal>
          <div>
            <p class="text-xs font-mono uppercase tracking-widest text-gold-600 mb-2">01 / Compétences</p>
            <h2 class="font-display text-3xl sm:text-5xl font-bold tracking-tight text-zinc-950">
              Maîtrise &amp; Stack
            </h2>
          </div>

          <div id="skills-tablist" class="sliding-tabs inline-flex flex-wrap items-center p-1 rounded-2xl bg-white border border-zinc-200 shadow-sm" role="tablist" aria-label="Filtrer les compétences">
            <div class="tab-glider"></div>
            <button type="button" data-skill-tab="all" aria-selected="true" class="px-4 py-2 rounded-xl text-xs font-semibold text-zinc-950 transition-colors">Toutes</button>
            <button type="button" data-skill-tab="backend" aria-selected="false" class="px-4 py-2 rounded-xl text-xs font-semibold text-zinc-600 transition-colors">Back-End</button>
            <button type="button" data-skill-tab="frontend" aria-selected="false" class="px-4 py-2 rounded-xl text-xs font-semibold text-zinc-600 transition-colors">Front-End</button>
            <button type="button" data-skill-tab="tools" aria-selected="false" class="px-4 py-2 rounded-xl text-xs font-semibold text-zinc-600 transition-colors">Outils &amp; CMS</button>
          </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
          <div data-skill-group="backend" data-reveal class="spotlight-card lg:col-span-6 rounded-3xl bg-zinc-950 text-white p-8 shadow-xl border border-zinc-800 flex flex-col justify-between">
            <div>
              <div class="flex items-center justify-between mb-6">
                <span class="w-11 h-11 rounded-2xl bg-gold-500 text-zinc-950 inline-flex items-center justify-center">
                  <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14M5 12a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v4a2 2 0 01-2 2M5 12a2 2 0 00-2 2v4a2 2 0 002 2h14a2 2 0 002-2v-4a2 2 0 00-2-2" />
                  </svg>
                </span>
                <span class="text-xs font-mono text-gold-400">CORE ENGINE</span>
              </div>
              <h3 class="font-display text-2xl font-bold mb-2">Back-End &amp; Bases de Données</h3>
              <p class="text-sm text-zinc-400 leading-relaxed mb-7 max-w-md">
                Architecture MVC claire, requêtes SQL optimisées, authentification sécurisée (sessions, bcrypt) et conception d&apos;API REST fiables.
              </p>
            </div>
            <div class="flex flex-wrap gap-2.5">
              <?php foreach ($skills_backend as $item): ?>
                <?php if (!empty($item['url'])): ?>
                  <a href="<?= e($item['url']) ?>" target="_blank" rel="noopener noreferrer" class="px-3.5 py-2 rounded-xl bg-white/5 border border-white/10 text-sm font-medium text-white hover:border-gold-500 hover:text-gold-300 transition-colors"><?= e($item['name']) ?></a>
                <?php else: ?>
                  <span class="px-3.5 py-2 rounded-xl bg-white/5 border border-white/10 text-sm text-zinc-300"><?= e($item['name']) ?></span>
                <?php endif; ?>
              <?php endforeach; ?>
            </div>
          </div>

          <div data-skill-group="frontend" data-reveal data-reveal-delay="80" class="lg:col-span-6 rounded-3xl bg-white border border-zinc-200/90 p-8 shadow-sm hover:border-gold-500/50 hover:shadow-lg transition-all flex flex-col justify-between">
            <div>
              <div class="flex items-center justify-between mb-6">
                <span class="w-11 h-11 rounded-2xl bg-zinc-950 text-gold-400 inline-flex items-center justify-center">
                  <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4" />
                  </svg>
                </span>
                <span class="text-xs font-mono text-zinc-400">INTERFACE &amp; UI</span>
              </div>
              <h3 class="font-display text-2xl font-bold text-zinc-950 mb-2">Front-End Moderne</h3>
              <p class="text-sm text-zinc-600 leading-relaxed mb-7 max-w-md">
                Interfaces fluides, responsives et accessibles avec une attention particulière portée à la hiérarchie visuelle et aux micro-interactions.
              </p>
            </div>
            <div class="flex flex-wrap gap-2.5">
              <?php foreach ($skills_frontend as $item): ?>
                <a href="<?= e($item['url']) ?>" target="_blank" rel="noopener noreferrer" class="px-3.5 py-2 rounded-xl bg-[#F5F3EE] border border-zinc-200 text-sm font-medium text-zinc-800 hover:border-gold-600 hover:text-gold-600 transition-colors"><?= e($item['name']) ?></a>
              <?php endforeach; ?>
            </div>
          </div>

          <div data-skill-group="tools" data-reveal data-reveal-delay="120" class="lg:col-span-12 rounded-3xl bg-white border border-zinc-200/90 p-7 sm:p-8 shadow-sm hover:border-gold-500/50 transition-all flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div class="space-y-1.5 max-w-xl">
              <span class="text-xs font-mono text-gold-600 uppercase tracking-wider">Écosystème &amp; Production</span>
              <h3 class="font-display text-xl font-bold text-zinc-950">Outils, Versionning &amp; CMS</h3>
              <p class="text-sm text-zinc-600">Flux de travail collaboratif, intégration CMS sur mesure et administration système Linux.</p>
            </div>
            <div class="flex flex-wrap gap-2.5">
              <?php foreach ($skills_tools as $item): ?>
                <?php if (!empty($item['url'])): ?>
                  <a href="<?= e($item['url']) ?>" target="_blank" rel="noopener noreferrer" class="px-4 py-2 rounded-xl bg-[#F5F3EE] border border-zinc-200 text-sm font-medium text-zinc-800 hover:border-gold-600 hover:text-gold-600 transition-colors"><?= e($item['name']) ?></a>
                <?php else: ?>
                  <span class="px-4 py-2 rounded-xl bg-[#F5F3EE] border border-zinc-200 text-sm text-zinc-800"><?= e($item['name']) ?></span>
                <?php endif; ?>
              <?php endforeach; ?>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- PARCOURS STICKY SPLIT -->
    <section id="experience" class="bg-zinc-950 text-white py-20 sm:py-28 border-y border-white/10">
      <div class="max-w-6xl mx-auto px-4 sm:px-6">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-start">

          <div class="lg:col-span-5 lg:sticky lg:top-28 space-y-6" data-reveal>
            <div>
              <p class="text-xs font-mono uppercase tracking-widest text-gold-400 mb-2">02 / Parcours</p>
              <h2 class="font-display text-3xl sm:text-5xl font-bold tracking-tight text-white">
                Expérience &amp; Formation
              </h2>
            </div>

            <p class="text-sm sm:text-base text-zinc-400 leading-relaxed">
              Une progression ancrée dans la pratique : projets d&apos;entreprise, compétitions techniques et formation académique en génie logiciel.
            </p>

            <div id="parcours-tablist" class="sliding-tabs inline-flex p-1 rounded-2xl bg-zinc-900 border border-white/10" role="tablist" aria-label="Filtrer le parcours">
              <div class="tab-glider"></div>
              <button type="button" data-parcours-tab="all" aria-selected="true" class="px-4 py-2 rounded-xl text-xs font-semibold text-zinc-950 transition-colors">Tout voir</button>
              <button type="button" data-parcours-tab="exp" aria-selected="false" class="px-4 py-2 rounded-xl text-xs font-semibold text-zinc-400 transition-colors">Expérience</button>
              <button type="button" data-parcours-tab="edu" aria-selected="false" class="px-4 py-2 rounded-xl text-xs font-semibold text-zinc-400 transition-colors">Formation</button>
            </div>

            <div class="pt-2">
              <a href="<?= e($profile['cv_file']) ?>" target="_blank" class="inline-flex items-center gap-2 text-sm font-semibold text-gold-400 hover:text-gold-300 transition-colors">
                <span>Consulter le CV complet (PDF)</span>
                <span aria-hidden="true">↗</span>
              </a>
            </div>
          </div>

          <div class="lg:col-span-7 relative pl-8 sm:pl-10 space-y-6">
            <div class="absolute left-2.5 top-2 bottom-2 w-[2px] bg-zinc-800 rounded-full overflow-hidden">
              <div id="parcours-line-fill" class="w-full h-full bg-gold-500"></div>
            </div>

            <?php foreach ($experiences as $exp): ?>
              <article data-parcours-type="exp" data-reveal class="spotlight-card relative rounded-3xl bg-zinc-900 border border-white/10 p-6 sm:p-7 hover:border-gold-500/40 transition-colors">
                <span class="absolute -left-[2.15rem] sm:-left-[2.65rem] top-7 w-3.5 h-3.5 rounded-full bg-gold-500 ring-4 ring-zinc-950"></span>
                <div class="flex flex-wrap items-center justify-between gap-2 mb-3">
                  <span class="text-xs font-mono px-2.5 py-1 rounded-lg bg-gold-500/15 text-gold-300 border border-gold-500/30"><?= e($exp['period']) ?></span>
                  <span class="text-xs font-mono text-zinc-500">EXPÉRIENCE · <?= e($exp['num']) ?></span>
                </div>
                <h3 class="font-display text-xl font-bold text-white"><?= e($exp['company']) ?></h3>
                <p class="text-sm font-medium text-gold-400 mt-0.5 mb-4"><?= e($exp['role']) ?></p>
                <ul class="space-y-2 text-sm text-zinc-300">
                  <?php foreach ($exp['tasks'] as $task): ?>
                    <li class="flex items-start gap-2.5">
                      <span class="mt-2 w-1.5 h-1.5 rounded-full bg-gold-400 shrink-0"></span>
                      <span><?= e($task) ?></span>
                    </li>
                  <?php endforeach; ?>
                </ul>
              </article>
            <?php endforeach; ?>

            <div id="education" class="scroll-mt-28"></div>

            <?php foreach ($education as $edu): ?>
              <article data-parcours-type="edu" data-reveal class="spotlight-card relative rounded-3xl bg-zinc-900/70 border border-white/10 p-6 hover:border-gold-500/40 transition-colors">
                <span class="absolute -left-[2.15rem] sm:-left-[2.65rem] top-7 w-3 h-3 rounded-full bg-zinc-600 ring-4 ring-zinc-950"></span>
                <div class="flex flex-wrap items-center justify-between gap-2 mb-2">
                  <span class="text-xs font-mono <?= $edu['highlight'] ? 'text-gold-400' : 'text-zinc-400' ?>"><?= e($edu['period']) ?></span>
                  <span class="text-xs font-mono text-zinc-500"><?= e($edu['school']) ?></span>
                </div>
                <h3 class="text-lg font-bold text-white mb-1.5"><?= e($edu['diploma']) ?></h3>
                <p class="text-sm text-zinc-400"><?= e($edu['desc']) ?></p>
              </article>
            <?php endforeach; ?>
          </div>
        </div>
      </div>
    </section>

    <!-- PROJETS -->
    <section id="projects" class="bg-[#F5F3EE] text-zinc-900 py-20 sm:py-24">
      <div class="max-w-6xl mx-auto px-4 sm:px-6">
        <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6 mb-12" data-reveal>
          <div>
            <p class="text-xs font-mono uppercase tracking-widest text-gold-600 mb-2">03 / Réalisations</p>
            <div class="flex items-baseline gap-3">
              <h2 class="font-display text-3xl sm:text-5xl font-bold tracking-tight text-zinc-950">Projets Sélectionnés</h2>
              <span id="projects-visible-count" class="text-xs font-mono px-2.5 py-1 rounded-lg bg-white border border-zinc-200 text-zinc-600"><?= count($projects) ?> projets</span>
            </div>
          </div>

          <div id="projects-tablist" class="sliding-tabs inline-flex flex-wrap items-center p-1 rounded-2xl bg-white border border-zinc-200 shadow-sm" role="group" aria-label="Filtrer les projets">
            <div class="tab-glider"></div>
            <button type="button" data-project-filter="all" aria-pressed="true" class="px-4 py-2 rounded-xl text-xs font-semibold text-zinc-950 transition-colors">Tous</button>
            <button type="button" data-project-filter="php" aria-pressed="false" class="px-4 py-2 rounded-xl text-xs font-semibold text-zinc-600 transition-colors">PHP / Back-End</button>
            <button type="button" data-project-filter="fullstack" aria-pressed="false" class="px-4 py-2 rounded-xl text-xs font-semibold text-zinc-600 transition-colors">Full-Stack</button>
            <button type="button" data-project-filter="frontend" aria-pressed="false" class="px-4 py-2 rounded-xl text-xs font-semibold text-zinc-600 transition-colors">Front-End</button>
          </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
          <?php foreach ($projects as $i => $proj): ?>
            <article data-reveal data-reveal-delay="<?= ($i % 3) * 70 ?>" class="project-card group rounded-3xl bg-white border border-zinc-200/90 overflow-hidden shadow-sm hover:border-gold-500/60 hover:shadow-xl flex flex-col justify-between" data-category="<?= e($proj['category']) ?>">
              <div>
                <div class="h-36 bg-zinc-950 p-5 flex flex-col justify-between relative overflow-hidden">
                  <div class="flex items-center justify-between">
                    <span class="text-[11px] font-mono text-gold-400"><?= e($proj['num']) ?></span>
                    <span class="w-2 h-2 rounded-full bg-gold-500"></span>
                  </div>
                  <svg class="w-full h-14 text-zinc-700 group-hover:text-gold-400/80 transition-colors" viewBox="0 0 240 56" fill="none">
                    <?= $proj['svg'] ?>
                  </svg>
                </div>
                <div class="p-6 pb-4">
                  <span class="inline-block text-[11px] font-mono font-medium text-gold-600 bg-gold-500/10 px-2.5 py-1 rounded-lg mb-3"><?= e($proj['tech']) ?></span>
                  <h3 class="font-display text-xl font-bold text-zinc-950 mb-2"><?= e($proj['short_title']) ?></h3>
                  <p class="text-sm text-zinc-600 leading-relaxed"><?= e($proj['desc']) ?></p>
                </div>
              </div>
              <div class="px-6 pb-6 pt-3 flex items-center justify-between border-t border-zinc-100">
                <button
                  type="button"
                  data-project-preview
                  data-num="<?= e($proj['num']) ?>"
                  data-title="<?= e($proj['title']) ?>"
                  data-tech="<?= e($proj['tech']) ?>"
                  data-desc="<?= e($proj['desc']) ?>"
                  data-highlights="<?= e($proj['highlights']) ?>"
                  data-url="<?= e($proj['url']) ?>"
                  class="text-xs font-semibold text-zinc-700 hover:text-gold-600 transition-colors"
                >
                  Aperçu rapide
                </button>
                <a href="<?= e($proj['url']) ?>" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1 text-sm font-bold text-zinc-950 hover:text-gold-600 transition-colors">
                  <span>GitHub</span>
                  <span aria-hidden="true">↗</span>
                </a>
              </div>
            </article>
          <?php endforeach; ?>
        </div>
      </div>
    </section>

    <!-- RECOMMANDATIONS & CTA -->
    <section id="recommendations" class="bg-zinc-950 text-white pt-20 sm:pt-24 pb-16">
      <div class="max-w-6xl mx-auto px-4 sm:px-6">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-10" data-reveal>
          <div>
            <p class="text-xs font-mono uppercase tracking-widest text-gold-400 mb-2">04 / Témoignages</p>
            <h2 class="font-display text-3xl sm:text-5xl font-bold tracking-tight text-white">Recommandations</h2>
          </div>

          <div class="flex items-center gap-2">
            <button id="rec-prev" type="button" aria-label="Avis précédent" class="w-10 h-10 rounded-xl border border-white/15 bg-zinc-900 text-zinc-300 inline-flex items-center justify-center hover:border-gold-500 hover:text-gold-400 transition-colors">
              <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
              </svg>
            </button>
            <button id="rec-next" type="button" aria-label="Avis suivant" class="w-10 h-10 rounded-xl border border-white/15 bg-zinc-900 text-zinc-300 inline-flex items-center justify-center hover:border-gold-500 hover:text-gold-400 transition-colors">
              <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
              </svg>
            </button>
          </div>
        </div>

        <div id="rec-carousel-box" data-reveal class="spotlight-card rounded-3xl bg-zinc-900 border border-white/10 p-8 sm:p-12">
          <?php foreach ($recommendations as $i => $rec): ?>
            <div class="rec-slide <?= $i === 0 ? '' : 'hidden' ?>">
              <blockquote class="space-y-6 max-w-3xl">
                <p class="text-xl sm:text-2xl font-medium text-zinc-100 leading-relaxed">
                  &laquo; <?= e($rec['quote']) ?> &raquo;
                </p>
                <footer class="text-sm font-mono text-gold-400">— <?= e($rec['author']) ?></footer>
              </blockquote>
            </div>
          <?php endforeach; ?>

          <div class="flex items-center gap-2 mt-8">
            <?php foreach ($recommendations as $i => $rec): ?>
              <button type="button" class="rec-dot h-2 <?= $i === 0 ? 'w-8 bg-gold-500' : 'w-2 bg-zinc-700' ?> rounded-full transition-all duration-200" aria-label="Avis <?= $i + 1 ?>"></button>
            <?php endforeach; ?>
          </div>
        </div>

        <div data-reveal class="spotlight-card mt-14 rounded-3xl bg-gradient-to-br from-zinc-900 to-zinc-950 border border-gold-500/25 p-8 sm:p-14">
          <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-8">
            <div class="space-y-3 max-w-xl">
              <p class="text-xs font-mono uppercase tracking-widest text-gold-400">Prêt à collaborer</p>
              <h2 class="font-display text-3xl sm:text-4xl font-extrabold tracking-tight text-white">
                Construisons votre prochain produit web.
              </h2>
              <p class="text-sm sm:text-base text-zinc-400">
                Disponible en Côte d&apos;Ivoire et à distance pour des projets Full-Stack, missions PHP/Laravel ou interfaces React.
              </p>
            </div>
            <div class="flex flex-wrap items-center gap-3 shrink-0">
              <a href="mailto:<?= e($profile['email']) ?>" class="px-6 py-3.5 rounded-xl bg-gold-500 text-zinc-950 text-sm font-bold hover:bg-gold-400 transition-colors">
                Envoyer un email
              </a>
              <button type="button" data-copy-email="<?= e($profile['email']) ?>" class="px-5 py-3.5 rounded-xl bg-white/5 border border-white/15 text-white text-sm font-semibold hover:border-gold-500/60 transition-colors">
                <span data-copy-label>Copier l&apos;email</span>
              </button>
              <a href="<?= e($profile['whatsapp']) ?>" target="_blank" rel="noopener noreferrer" class="px-5 py-3.5 rounded-xl bg-white/5 border border-white/15 text-white text-sm font-semibold hover:border-gold-500/60 transition-colors">
                WhatsApp ↗
              </a>
            </div>
          </div>
        </div>
      </div>
    </section>

  </main>

  <footer class="bg-zinc-950 border-t border-white/10">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 py-8 flex flex-col sm:flex-row items-center justify-between gap-4">
      <p class="text-sm text-zinc-500">
        &copy; <?= date('Y') ?> <span class="font-semibold text-zinc-200"><?= e($profile['name']) ?></span>. Tous droits réservés.
      </p>

      <div class="flex flex-wrap items-center gap-5 text-sm font-medium text-zinc-400">
        <a href="<?= e($profile['github']) ?>" target="_blank" rel="noopener noreferrer" class="hover:text-gold-400 transition-colors">GitHub</a>
        <a href="<?= e($profile['linkedin']) ?>" target="_blank" rel="noopener noreferrer" class="hover:text-gold-400 transition-colors">LinkedIn</a>
        <a href="<?= e($profile['whatsapp']) ?>" target="_blank" rel="noopener noreferrer" class="hover:text-gold-400 transition-colors">WhatsApp</a>
        <a href="<?= e($profile['facebook']) ?>" target="_blank" rel="noopener noreferrer" class="hover:text-gold-400 transition-colors">Facebook</a>
        <a href="mailto:<?= e($profile['email']) ?>" class="hover:text-gold-400 transition-colors">Email</a>
      </div>
    </div>
  </footer>

  <!-- MODAL D'APERÇU RAPIDE PROJET -->
  <div id="project-modal" class="modal-backdrop fixed inset-0 z-50 bg-zinc-950/75 backdrop-blur-md flex items-center justify-center p-4" role="dialog" aria-modal="true" aria-labelledby="modal-project-title">
    <div class="modal-dialog w-full max-w-lg rounded-3xl bg-zinc-900 border border-white/15 shadow-2xl p-6 sm:p-8 text-white">
      <div class="flex items-start justify-between gap-4 mb-4">
        <div>
          <span id="modal-project-num" class="block text-[11px] font-mono text-gold-400 mb-1"></span>
          <h3 id="modal-project-title" class="font-display text-2xl font-bold text-white"></h3>
          <span id="modal-project-tech" class="inline-block text-xs font-mono text-gold-300 bg-gold-500/15 border border-gold-500/30 px-2.5 py-1 rounded-lg mt-2"></span>
        </div>
        <button id="modal-close-btn" type="button" aria-label="Fermer l'aperçu" class="w-9 h-9 rounded-xl border border-white/15 text-zinc-400 inline-flex items-center justify-center hover:text-white hover:border-white/30 transition-colors">
          <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
          </svg>
        </button>
      </div>

      <p id="modal-project-desc" class="text-sm text-zinc-300 leading-relaxed mb-5"></p>

      <div class="rounded-2xl bg-zinc-950/80 border border-white/10 p-4 mb-6">
        <p class="text-xs font-mono uppercase tracking-wider text-gold-400 mb-3">Architecture &amp; Points clés</p>
        <ul id="modal-project-points" class="space-y-2"></ul>
      </div>

      <div class="flex items-center justify-end">
        <a id="modal-project-link" href="#" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-gold-500 text-zinc-950 text-sm font-bold hover:bg-gold-400 transition-colors">
          <span>Ouvrir le dépôt GitHub</span>
          <span aria-hidden="true">↗</span>
        </a>
      </div>
    </div>
  </div>

  <!-- PALETTE DE NAVIGATION RAPIDE (Ctrl+K) -->
  <div id="command-modal" class="modal-backdrop fixed inset-0 z-50 bg-zinc-950/75 backdrop-blur-md flex items-start justify-center pt-20 sm:pt-28 p-4" role="dialog" aria-modal="true" aria-label="Navigation rapide">
    <div class="modal-dialog w-full max-w-lg rounded-3xl bg-zinc-900 border border-white/15 shadow-2xl overflow-hidden text-white">
      <div class="flex items-center gap-3 px-4 py-3.5 border-b border-white/10">
        <svg class="w-4 h-4 text-gold-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
          <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M11 19a8 8 0 100-16 8 8 0 000 16z" />
        </svg>
        <input id="command-search" type="text" placeholder="Rechercher une section, un lien ou une action..." class="w-full bg-transparent text-sm text-white placeholder-zinc-500 focus:outline-none" autocomplete="off" />
        <button id="command-close-btn" type="button" class="text-[11px] font-mono px-2 py-1 rounded bg-white/10 text-zinc-400 hover:text-white">ESC</button>
      </div>

      <div class="p-2 max-h-80 overflow-y-auto space-y-1">
        <a href="#hero" data-cmd-item data-cmd-label="accueil hero profil" class="flex items-center justify-between px-3.5 py-2.5 rounded-xl text-sm text-zinc-200 hover:bg-white/5 hover:text-gold-400 transition-colors">
          <span>Aller à l&apos;accueil</span><span class="text-xs font-mono text-zinc-500">#hero</span>
        </a>
        <a href="#skills" data-cmd-item data-cmd-label="compétences stack php laravel react mysql" class="flex items-center justify-between px-3.5 py-2.5 rounded-xl text-sm text-zinc-200 hover:bg-white/5 hover:text-gold-400 transition-colors">
          <span>Voir les compétences</span><span class="text-xs font-mono text-zinc-500">#skills</span>
        </a>
        <a href="#experience" data-cmd-item data-cmd-label="expérience parcours tenet corp google hackathon" class="flex items-center justify-between px-3.5 py-2.5 rounded-xl text-sm text-zinc-200 hover:bg-white/5 hover:text-gold-400 transition-colors">
          <span>Parcours professionnel</span><span class="text-xs font-mono text-zinc-500">#experience</span>
        </a>
        <a href="#education" data-cmd-item data-cmd-label="éducation formation diplôme licence bts" class="flex items-center justify-between px-3.5 py-2.5 rounded-xl text-sm text-zinc-200 hover:bg-white/5 hover:text-gold-400 transition-colors">
          <span>Formation &amp; Diplômes</span><span class="text-xs font-mono text-zinc-500">#education</span>
        </a>
        <a href="#projects" data-cmd-item data-cmd-label="projets réalisations github" class="flex items-center justify-between px-3.5 py-2.5 rounded-xl text-sm text-zinc-200 hover:bg-white/5 hover:text-gold-400 transition-colors">
          <span>Explorer les projets</span><span class="text-xs font-mono text-zinc-500">#projects</span>
        </a>
        <a href="<?= e($profile['cv_file']) ?>" target="_blank" data-cmd-item data-cmd-label="télécharger cv pdf" class="flex items-center justify-between px-3.5 py-2.5 rounded-xl text-sm text-gold-400 hover:bg-white/5 transition-colors">
          <span>Télécharger le CV (PDF)</span><span class="text-xs font-mono text-zinc-500">PDF ↗</span>
        </a>
        <button type="button" data-copy-email="<?= e($profile['email']) ?>" data-cmd-item data-cmd-label="copier email contact mail" class="w-full flex items-center justify-between px-3.5 py-2.5 rounded-xl text-sm text-zinc-200 hover:bg-white/5 hover:text-gold-400 transition-colors text-left">
          <span>Copier l&apos;adresse email</span><span class="text-xs font-mono text-zinc-500">CLIPBOARD</span>
        </button>
        <p id="command-empty" class="hidden px-3.5 py-4 text-center text-xs text-zinc-500">Aucun résultat.</p>
      </div>
    </div>
  </div>

  <!-- TOAST COPIE EMAIL -->
  <div id="copy-toast" class="fixed bottom-6 left-1/2 z-50 px-4 py-2.5 rounded-xl bg-zinc-900 border border-gold-500/40 text-white text-xs font-medium shadow-xl flex items-center gap-2">
    <span class="w-2 h-2 rounded-full bg-gold-500"></span>
    <span>Adresse email copiée dans le presse-papiers</span>
  </div>

  <!-- BOUTON RETOUR EN HAUT -->
  <button
    id="backToTopBtn"
    type="button"
    aria-label="Retour en haut"
    class="fixed bottom-6 right-6 z-30 w-11 h-11 rounded-full bg-gold-500 text-zinc-950 shadow-lg inline-flex items-center justify-center hover:bg-gold-400 focus:outline-none focus-visible:ring-2 focus-visible:ring-gold-500"
  >
    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.4">
      <path stroke-linecap="round" stroke-linejoin="round" d="M5 15l7-7 7 7" />
    </svg>
  </button>

  <script src="js/portfolio.js"></script>
</body>
</html>
