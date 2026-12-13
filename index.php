<?php
/**
 * PORTFOLIO CV — CHRYS SANNE-TIA
 * Architecture : PHP 8+ avec rendu serveur rapide et design Cyber-HUD optimisé
 */

$start_time = microtime(true);

// ── DONNÉES DU PORTFOLIO ───────────────────────────────────────────────────
$profile = [
    'name'      => 'Chrys Sanne-Tia',
    'full_name' => 'Aimé Chrys Fabrice Sanne-Tia',
    'title'     => 'Développeur Web Full-Stack',
    'spec'      => 'PHP / Laravel / React / MySQL',
    'photo'     => 'images/Tof.jpeg',
    'cv_file'   => 'Docs/Cv New ST 2026 .pdf',
    'email'     => 'sannetia2003@example.com',
    'github'    => 'https://github.com/CHRYSOVR',
    'linkedin'  => 'https://www.linkedin.com/in/aim%C3%A9-chrys-fabrice-s-b7249a1a9/',
    'whatsapp'  => 'https://Wa.me/+22597965200/',
    'facebook'  => 'https://www.facebook.com/chrysover30/',
    'bio'       => "Développeur passionné par la conception d'architectures web pérennes, réactives et performantes. Je privilégie le pragmatisme, la qualité du code et la résolution concrète des défis techniques.",
];

$skills = [
    'Front-End' => [
        'icon'  => '<svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4" /></svg>',
        'items' => [
            ['name' => 'HTML5',      'url' => 'https://developer.mozilla.org/fr/docs/Web/HTML'],
            ['name' => 'CSS3',       'url' => 'https://devdocs.io/css/'],
            ['name' => 'JavaScript', 'url' => 'https://developer.mozilla.org/en-US/docs/Web/JavaScript'],
            ['name' => 'Bootstrap',  'url' => 'https://getbootstrap.com/'],
            ['name' => 'React JS',   'url' => 'https://react.dev/'],
        ],
    ],
    'Back-End & BDD' => [
        'icon'  => '<svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14M5 12a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v4a2 2 0 01-2 2M5 12a2 2 0 00-2 2v4a2 2 0 002 2h14a2 2 0 002-2v-4a2 2 0 00-2-2" /></svg>',
        'items' => [
            ['name' => 'PHP 8+',           'url' => 'https://www.php.net/downloads.php'],
            ['name' => 'Laravel',          'url' => 'https://laravel.com/'],
            ['name' => 'MySQL',            'url' => 'https://www.mysql.com/fr/'],
            ['name' => 'Architecture MVC', 'url' => null],
            ['name' => 'API REST',         'url' => null],
        ],
    ],
    'Outils & CMS' => [
        'icon'  => '<svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" /><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /></svg>',
        'items' => [
            ['name' => 'Git / GitHub', 'url' => 'https://github.com/CHRYSOVR'],
            ['name' => 'WordPress',    'url' => 'https://fr.wordpress.org/'],
            ['name' => 'Drupal',       'url' => 'https://new.drupal.org/home'],
            ['name' => 'Linux / Bash', 'url' => null],
        ],
    ],
];

$experiences = [
    [
        'company' => 'TENET CORP',
        'role'    => 'Stage de Validation BTS — Développeur Web',
        'period'  => 'Janvier 2025 - Mars 2025',
        'tasks'   => [
            "Conception et développement complet d'un site web de gestion d'une salle de gym (inscriptions, abonnements, planning).",
            "Extension du logiciel interne de l'entreprise avec de nouveaux modules fonctionnels.",
            "Collaboration étroite avec l'équipe technique sur des livrables de production et optimisation des requêtes BDD.",
        ],
    ],
    [
        'company' => 'Hackathon Google',
        'role'    => 'Développeur Web & Mobile',
        'period'  => '20 Juillet 2025',
        'tasks'   => [
            "Développement d'une plateforme moderne dédiée à la traduction et à la valorisation des langues locales.",
            "Optimisation des temps de réponse et intégration d'interfaces adaptatives pour smartphones et navigateurs lents.",
            "Déploiement rapide sous contrainte de temps et travail collaboratif en méthode agile.",
        ],
    ],
];

$education = [
    [
        'school'  => 'GECOS FORMATION',
        'diploma' => 'Licence Professionnelle en Génie Logiciel',
        'period'  => '2022 - 2025',
        'desc'    => 'Formation supérieure en ingénierie logicielle : algorithmique avancée, bases de données relationnelles, conception MVC et architectures client-serveur.',
    ],
    [
        'school'  => 'GECOS FORMATION',
        'diploma' => 'Brevet de Technicien Supérieur (BTS IDA)',
        'period'  => '2022 - 2024',
        'desc'    => "Informatique et Développement d'Applications. Maîtrise des fondamentaux de la programmation web, de l'administration réseau et des systèmes de gestion.",
    ],
    [
        'school'  => 'Formation Autodidacte & Spécialisée (Udemy / Projets)',
        'diploma' => 'Perfectionnement Full-Stack (PHP, Laravel, React, MySQL)',
        'period'  => '2023 - Présent',
        'desc'    => "Réalisation continue d'applications pratiques concrètes, sécurisation des formulaires, gestion des sessions, authentification et intégration API.",
    ],
    [
        'school'  => 'Collège Saint Chalmel Yopougon',
        'diploma' => 'Baccalauréat Série D (Scientifique)',
        'period'  => '2022',
        'desc'    => 'Obtention du baccalauréat scientifique avec une solide base en logique mathématique et raisonnement analytique.',
    ],
];

$projects = [
    [
        'title'    => "Hébergeur d'Images",
        'filename' => 'hebergeur_d_images.php',
        'category' => 'php',
        'tech'     => 'PHP / MySQL / CSS3',
        'desc'     => "Application web sécurisée permettant de téléverser, indexer, prévisualiser et partager des fichiers images en ligne avec génération d'URLs uniques.",
        'url'      => 'https://github.com/CHRYSOVR/Hebergeur-Images',
    ],
    [
        'title'    => 'CV en Ligne Interactif',
        'filename' => 'cv_en_ligne_interactif.html',
        'category' => 'frontend',
        'tech'     => 'HTML5 / CSS3 / JavaScript',
        'desc'     => 'Portfolio web responsive valorisant le parcours, les compétences et les projets avec navigation fluide et interactions dynamiques.',
        'url'      => 'https://github.com/CHRYSOVR/CV_en_ligne_Interactif',
    ],
    [
        'title'    => "Raccourcisseur d'URL Express",
        'filename' => 'raccourcisseur_d_url_express.php',
        'category' => 'php',
        'tech'     => 'PHP / MySQL / Architecture MVC',
        'desc'     => "Système d'encodage et de redirection d'adresses web avec suivi des clics, requêtes préparées et protection anti-injection.",
        'url'      => 'https://github.com/CHRYSOVR/Racourcisseur_D_URL_Express',
    ],
    [
        'title'    => 'Site de Gestion de Salle de GYM',
        'filename' => 'gestion_salle_de_gym.php',
        'category' => 'fullstack',
        'tech'     => 'PHP / MySQL / Bootstrap 5 / JS',
        'desc'     => 'Plateforme complète facilitant la gestion des adhérents, la souscription aux packs sportifs, les transactions financières et la planification des séances.',
        'url'      => 'https://github.com/CHRYSOVR/gestionSalleDeGym',
    ],
    [
        'title'    => 'Espace Membre Classique',
        'filename' => 'espace_membre_classique.php',
        'category' => 'php',
        'tech'     => 'PHP / MySQL / Sessions',
        'desc'     => "Module d'authentification robuste avec hachage sécurisé des mots de passe (bcrypt), gestion des cookies de session et formulaire de contact direct.",
        'url'      => 'https://github.com/CHRYSOVR/Espace_Membre_Classique',
    ],
    [
        'title'    => 'Espace Membre Façon Netflix',
        'filename' => 'espace_membre_netflix.php',
        'category' => 'fullstack',
        'tech'     => 'PHP / MySQL / Interface Streaming',
        'desc'     => 'Interface interactive inspirée de Netflix intégrant la gestion des profils multi-utilisateurs, catalogue multimédia et tableau de bord administrateur.',
        'url'      => 'https://github.com/CHRYSOVR/espace_Membre_Comme_Netflix',
    ],
];

$recommendations = [
    [
        'quote'  => "Chrys fait preuve d'une rigueur exemplaire et d'une formidable capacité d'apprentissage en développement web. Un atout majeur pour n'importe quelle équipe technique !",
        'author' => 'Directeur Technique — Projet Web',
    ],
    [
        'quote'  => "Son autonomie sur les technologies PHP et MySQL et sa maîtrise de l'intégration front-end en font un développeur complet, pragmatique et ultra-efficace.",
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
  <meta name="description" content="Portfolio de <?= e($profile['name']) ?> — <?= e($profile['title']) ?> <?= e($profile['spec']) ?>." />
  <meta name="author" content="<?= e($profile['name']) ?>" />
  <title><?= e($profile['name']) ?> | Portfolio Futuriste</title>

  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;700&family=Orbitron:wght@500;700;900&family=Rajdhani:wght@400;500;600;700&display=swap" rel="stylesheet" />

  <link rel="stylesheet" href="css/futuristic.css" />
</head>
<body>

  <div id="scroll-progress"></div>

  <canvas id="cyber-canvas"></canvas>
  <div class="scanlines"></div>

  <!-- HUD Ticker Supérieur -->
  <header id="hud-ticker">
    <div class="hud-left">
      <span class="hud-indicator">
        <span class="hud-pulse"></span> SYSTEM: ONLINE
      </span>
      <span class="hud-metric hud-hide-mobile">
        CORE: <strong>PHP <?= PHP_MAJOR_VERSION . '.' . PHP_MINOR_VERSION ?></strong>
      </span>
      <span class="hud-metric hud-hide-mobile">
        STACK: <strong>LARAVEL · REACT · MYSQL</strong>
      </span>
    </div>
    <div class="hud-right">
      <span id="hud-clock" class="hud-metric">UTC --:--:--</span>
      <button id="sound-toggle-btn" class="hud-btn" onclick="cyberAudio.toggle()" title="Activer / Désactiver les sons futuristes">
        SFX OFF
      </button>
      <button class="hud-btn" onclick="openTerminal()" title="Ouvrir le terminal interactif (Ctrl+K)">
        &gt;_ CLI [Ctrl+K]
      </button>
    </div>
  </header>

  <!-- Navigation Principale -->
  <nav id="main-nav">
    <div class="nav-container">
      <a href="#hero" class="nav-brand">
        <span class="brand-code">&lt;</span><?= e($profile['name']) ?><span class="brand-code">/&gt;</span>
        <span class="brand-tag">FULL-STACK</span>
      </a>
      <div class="nav-links-wrap">
        <ul id="nav-menu">
          <li><a href="#hero" class="nav-link active">Accueil</a></li>
          <li><a href="#skills" class="nav-link">Compétences</a></li>
          <li><a href="#experience" class="nav-link">Expérience</a></li>
          <li><a href="#education" class="nav-link">Éducation</a></li>
          <li><a href="#projects" class="nav-link">Projets</a></li>
          <li><a href="#recommendations" class="nav-link">Avis</a></li>
        </ul>
        <button class="nav-toggle" aria-expanded="false" aria-controls="nav-menu" aria-label="Menu Mobile">
          <span></span><span></span><span></span>
        </button>
      </div>
    </div>
  </nav>

  <main class="page-container">

    <!-- SECTION HERO -->
    <section id="hero">
      <div class="hero-grid">
        <div class="hero-photo-wrapper">
          <div class="orbit-ring"></div>
          <div class="hex-frame">
            <div class="hex-frame-inner">
              <img src="<?= e($profile['photo']) ?>" alt="Photo de <?= e($profile['name']) ?>" loading="eager" />
              <div class="hex-scanner"></div>
            </div>
          </div>
          <div class="avatar-badge">
            <span class="hud-pulse"></span>
            <span>DISPONIBLE / OPEN TO WORK</span>
          </div>
        </div>

        <div class="hero-content">
          <p class="hero-tag">&gt; sys_init_profile: <span class="blink">chrys_sanne_tia.php</span></p>
          <h1 class="glitch" data-text="<?= e($profile['name']) ?>"><?= e($profile['name']) ?></h1>
          <div class="hero-subtitle">
            <span><?= e($profile['title']) ?></span>
            <span style="color:var(--purple);">&#9670;</span>
            <strong><?= e($profile['spec']) ?></strong>
          </div>
          <p class="hero-bio">
            <?= e($profile['bio']) ?>
          </p>
          <div class="hero-badges">
            <span class="hero-chip highlight">Côte d&apos;Ivoire</span>
            <span class="hero-chip">Licence Génie Logiciel</span>
            <span class="hero-chip">Architecture MVC &amp; API REST</span>
            <span class="hero-chip">Haute Performance</span>
          </div>
          <div class="hero-cta">
            <a href="<?= e($profile['cv_file']) ?>" target="_blank" class="btn-neon btn-primary-neon">
              <span>&#8681;</span> Télécharger mon CV (PDF)
            </a>
            <a href="#projects" class="btn-neon btn-secondary-neon">
              <span>&#9672;</span> Explorer mes projets
            </a>
          </div>
        </div>
      </div>
    </section>

    <!-- SECTION COMPÉTENCES -->
    <section id="skills">
      <div class="section-header" data-reveal>
        <span class="section-tag">&lt;skills_matrix&gt;</span>
        <h2>Arsenal Technique</h2>
        <div class="neon-divider"></div>
      </div>

      <div class="skills-grid">
        <?php foreach ($skills as $cat_title => $data): ?>
          <div class="skill-card spotlight-surface" data-reveal>
            <div class="skill-card-header">
              <span class="skill-card-icon"><?= $data['icon'] ?></span>
              <h3><?= e($cat_title) ?></h3>
            </div>
            <div class="skill-card-body">
              <?php foreach ($data['items'] as $item): ?>
                <?php if (!empty($item['url'])): ?>
                  <a href="<?= e($item['url']) ?>" target="_blank" rel="noopener noreferrer" class="skill-chip">
                    <span class="chip-dot"></span><span><?= e($item['name']) ?></span>
                  </a>
                <?php else: ?>
                  <span class="skill-chip">
                    <span class="chip-dot"></span><span><?= e($item['name']) ?></span>
                  </span>
                <?php endif; ?>
              <?php endforeach; ?>
            </div>
          </div>
        <?php endforeach; ?>
      </div>

      <div class="section-footer">
        <span class="section-tag">&lt;/skills_matrix&gt;</span>
      </div>
    </section>

    <!-- SECTION EXPÉRIENCE -->
    <section id="experience">
      <div class="section-header" data-reveal>
        <span class="section-tag">&lt;experience_log&gt;</span>
        <h2>Expérience Professionnelle</h2>
        <div class="neon-divider"></div>
      </div>

      <div class="timeline">
        <?php foreach ($experiences as $i => $exp): ?>
          <?php $side = ($i % 2 === 0) ? 'tl-left' : 'tl-right'; ?>
          <div class="tl-entry <?= $side ?>" data-reveal>
            <div class="tl-badge">&#9733;</div>
            <div class="tl-panel spotlight-surface">
              <h3><?= e($exp['company']) ?></h3>
              <h4><?= e($exp['role']) ?></h4>
              <span class="tl-date"><?= e($exp['period']) ?></span>
              <ul class="tl-tasks">
                <?php foreach ($exp['tasks'] as $task): ?>
                  <li><?= e($task) ?></li>
                <?php endforeach; ?>
              </ul>
            </div>
          </div>
        <?php endforeach; ?>
      </div>

      <div class="section-footer">
        <span class="section-tag">&lt;/experience_log&gt;</span>
      </div>
    </section>

    <!-- SECTION ÉDUCATION -->
    <section id="education">
      <div class="section-header" data-reveal>
        <span class="section-tag">&lt;academic_trace&gt;</span>
        <h2>Éducation &amp; Certifications</h2>
        <div class="neon-divider"></div>
      </div>

      <div class="timeline">
        <?php foreach ($education as $i => $edu): ?>
          <?php $side = ($i % 2 === 0) ? 'tl-left' : 'tl-right'; ?>
          <div class="tl-entry <?= $side ?>" data-reveal>
            <div class="tl-badge">
              <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 14l9-5-9-5-9 5 9 5zm0 0v6m-4-3l4 2 4-2" />
              </svg>
            </div>
            <div class="tl-panel spotlight-surface">
              <h3><?= e($edu['school']) ?></h3>
              <h4><?= e($edu['diploma']) ?></h4>
              <span class="tl-date"><?= e($edu['period']) ?></span>
              <p><?= e($edu['desc']) ?></p>
            </div>
          </div>
        <?php endforeach; ?>
      </div>

      <div class="section-footer">
        <span class="section-tag">&lt;/academic_trace&gt;</span>
      </div>
    </section>

    <!-- SECTION PROJETS -->
    <section id="projects">
      <div class="section-header" data-reveal>
        <span class="section-tag">&lt;holocron_projects&gt;</span>
        <h2>Projets Réalisés</h2>
        <div class="neon-divider"></div>
      </div>

      <div class="projects-filter" data-reveal>
        <button class="filter-btn active" data-filter="all" onclick="filterProjects('all')">Tous les projets</button>
        <button class="filter-btn" data-filter="php" onclick="filterProjects('php')">PHP / Backend</button>
        <button class="filter-btn" data-filter="fullstack" onclick="filterProjects('fullstack')">Full-Stack</button>
        <button class="filter-btn" data-filter="frontend" onclick="filterProjects('frontend')">Front-End</button>
      </div>

      <div class="projects-grid">
        <?php foreach ($projects as $proj): ?>
          <div class="project-card spotlight-surface" data-reveal data-tech="<?= e($proj['category'] . ' ' . $proj['tech']) ?>">
            <div class="project-top-bar">
              <span class="dot red"></span><span class="dot yellow"></span><span class="dot green"></span>
              <span class="project-filename"><?= e($proj['filename']) ?></span>
            </div>
            <div class="project-body">
              <h3><?= e($proj['title']) ?></h3>
              <span class="project-tech"><?= e($proj['tech']) ?></span>
              <p><?= e($proj['desc']) ?></p>
            </div>
            <div class="project-footer">
              <a href="<?= e($proj['url']) ?>" target="_blank" rel="noopener noreferrer" class="btn-neon btn-small-neon btn-primary-neon">
                &#9656; Voir sur GitHub
              </a>
            </div>
          </div>
        <?php endforeach; ?>
      </div>

      <div class="section-footer">
        <span class="section-tag">&lt;/holocron_projects&gt;</span>
      </div>
    </section>

    <!-- SECTION RECOMMANDATIONS -->
    <section id="recommendations">
      <div class="section-header" data-reveal>
        <span class="section-tag">&lt;peer_reviews&gt;</span>
        <h2>Recommandations</h2>
        <div class="neon-divider"></div>
      </div>

      <div class="rec-carousel" data-reveal>
        <button class="rec-arrow rec-prev" onclick="changeSlide(-1)" aria-label="Avis précédent">&#10094;</button>
        <div class="rec-track">
          <?php foreach ($recommendations as $i => $rec): ?>
            <div class="rec-slide <?= ($i === 0) ? 'active' : '' ?>">
              <blockquote>
                <p>&laquo; <?= e($rec['quote']) ?> &raquo;</p>
                <cite>— <?= e($rec['author']) ?></cite>
              </blockquote>
            </div>
          <?php endforeach; ?>
        </div>
        <button class="rec-arrow rec-next" onclick="changeSlide(1)" aria-label="Avis suivant">&#10095;</button>
      </div>

      <div class="rec-dots">
        <?php foreach ($recommendations as $i => $rec): ?>
          <button class="rec-dot <?= ($i === 0) ? 'active' : '' ?>" onclick="goToSlide(<?= $i ?>)" aria-label="Slide <?= $i + 1 ?>"></button>
        <?php endforeach; ?>
      </div>

      <div class="section-footer">
        <span class="section-tag">&lt;/peer_reviews&gt;</span>
      </div>
    </section>

  </main>

  <!-- FOOTER -->
  <footer id="footer">
    <div class="footer-inner page-container">
      <p class="footer-tagline">&lt;/&gt; CONÇU &amp; DÉVELOPPÉ PAR <?= e(mb_strtoupper($profile['name'], 'UTF-8')) ?></p>

      <div class="social-links">
        <a href="<?= e($profile['github']) ?>" target="_blank" rel="noopener noreferrer" class="social-link" title="GitHub" aria-label="GitHub">
          <svg fill="currentColor" viewBox="0 0 24 24"><path d="M12 .5C5.65.5.5 5.65.5 12c0 5.08 3.29 9.39 7.86 10.91.58.11.79-.25.79-.56v-2.02c-3.2.69-3.87-1.54-3.87-1.54-.52-1.33-1.28-1.68-1.28-1.68-1.05-.72.08-.71.08-.71 1.16.08 1.77 1.19 1.77 1.19 1.03 1.77 2.7 1.26 3.36.96.1-.75.4-1.26.73-1.55-2.55-.29-5.24-1.28-5.24-5.69 0-1.26.45-2.29 1.19-3.1-.12-.29-.52-1.46.11-3.05 0 0 .97-.31 3.18 1.18a11.1 11.1 0 015.78 0c2.21-1.49 3.18-1.18 3.18-1.18.63 1.59.23 2.76.11 3.05.74.81 1.19 1.84 1.19 3.1 0 4.42-2.69 5.4-5.25 5.68.41.36.78 1.06.78 2.14v3.17c0 .31.21.67.8.56A11.51 11.51 0 0023.5 12C23.5 5.65 18.35.5 12 .5z"/></svg>
        </a>
        <a href="mailto:<?= e($profile['email']) ?>" class="social-link" title="Email direct" aria-label="Email">
          <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M3 8l9 6 9-6M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
        </a>
        <a href="<?= e($profile['linkedin']) ?>" target="_blank" rel="noopener noreferrer" class="social-link" title="LinkedIn" aria-label="LinkedIn">
          <svg fill="currentColor" viewBox="0 0 24 24"><path d="M4.98 3.5a2.5 2.5 0 11-.02 5 2.5 2.5 0 01.02-5zM3 9h4v12H3V9zm7 0h3.8v1.64h.05c.53-1 1.82-2.06 3.75-2.06 4.01 0 4.75 2.64 4.75 6.07V21h-4v-5.6c0-1.34-.03-3.06-1.87-3.06-1.87 0-2.16 1.46-2.16 2.96V21h-4V9z"/></svg>
        </a>
        <a href="<?= e($profile['whatsapp']) ?>" target="_blank" rel="noopener noreferrer" class="social-link" title="WhatsApp" aria-label="WhatsApp">
          <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M8 10h.01M12 10h.01M16 10h.01M21 12a9 9 0 01-13.28 7.91L3 21l1.29-4.37A9 9 0 1121 12z"/></svg>
        </a>
        <a href="<?= e($profile['facebook']) ?>" target="_blank" rel="noopener noreferrer" class="social-link" title="Facebook" aria-label="Facebook">
          <svg fill="currentColor" viewBox="0 0 24 24"><path d="M13.5 9H16V6h-2.5C11.57 6 10 7.57 10 9.5V11H8v3h2v7h3v-7h2.5l.5-3H13V9.5c0-.28.22-.5.5-.5z"/></svg>
        </a>
      </div>

      <p class="footer-meta">
        Performance : Généré côté serveur en
        <strong><?= round((microtime(true) - $start_time) * 1000, 2) ?> ms</strong>
        | Mémoire RAM : <strong><?= round(memory_get_peak_usage() / 1024, 1) ?> KB</strong>
        | Moteur : <strong>PHP Native</strong>
      </p>

      <p class="footer-copy">
        &copy; <?= date('Y') ?> — <?= e($profile['name']) ?>. Tous droits réservés.
      </p>
    </div>
  </footer>

  <!-- BOUTON FLOTTANT & RETOUR EN HAUT -->
  <div class="floating-actions">
    <button class="floating-btn" onclick="openTerminal()" title="Ouvrir le terminal (Ctrl+K)" aria-label="Ouvrir le terminal">
      &gt;_
    </button>
    <button id="backToTopBtn" class="floating-btn back-to-top" title="Retour vers le haut" aria-label="Retour vers le haut">
      &#8679;
    </button>
  </div>

  <!-- MODAL DU TERMINAL CYBER CLI -->
  <div id="terminal-modal" onclick="if(event.target === this) closeTerminal()">
    <div class="terminal-window">
      <div class="terminal-header">
        <span class="terminal-title">TERMINAL // CHRYS_SANNE_TIA_SHELL [v2.0]</span>
        <button class="terminal-close" onclick="closeTerminal()" aria-label="Fermer le terminal">&times;</button>
      </div>
      <div class="terminal-body" id="terminal-output">
        <div>Bienvenue dans le shell interactif de <strong><?= e($profile['name']) ?></strong>.</div>
        <div style="color:var(--text-muted); margin-bottom: 10px;">Tapez <span style="color:var(--cyan);">'help'</span> pour voir les commandes disponibles.</div>
      </div>
      <div class="terminal-prompt-line">
        <span class="terminal-prompt-symbol">guest@chrys-terminal:~$</span>
        <input type="text" id="terminal-input" class="terminal-input" autocomplete="off" spellcheck="false" placeholder="Tapez une commande (help, about, skills, projects, cv, contact)..." />
      </div>
    </div>
  </div>

  <script src="js/futuristic.js"></script>
</body>
</html>
