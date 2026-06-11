<?php
// ── Personnalisation ─────────────────────────────────────
$nom       = "Dakir Badr";
$titre     = "Développeur Web Full-Stack";
$bio       = "Passionné par le code propre et les interfaces élégantes. Je conçois des applications web performantes, du back-end robuste jusqu'à l'expérience utilisateur soignée.";
$email     = "dakirbadr49@example.com";
$github    = "https://github.com/dakirbadr49-coder";
$linkedin  = "https://linkedin.com/in/dakirbadr49";
$annee     = date("Y");

$competences = [
  ["label" => "PHP / Laravel",      "pct" => 90],
  ["label" => "JavaScript / jQuery",   "pct" => 82],
  ["label" => "MySQL / MongoDB", "pct" => 78],
  ["label" => "HTML / CSS",         "pct" => 95],
  ["label" => "Docker / Linux",     "pct" => 70],
];

$projets = [
  [
    "titre" => "Dashbord",
    "desc"  => "Plateforme e-commerce complète avec panier, paiement Stripe et back-office d'administration.",
    "tech"  => ["PHP", "MySQL", "JS"],
    "lien"  => "https://2026.webdev-cf2m.be/Stagiaires/badr/",
    "num"   => "01",
  ],
  [
    "titre" => "Porofolio",
    "desc"  => "Application de gestion de tâches en temps réel avec websockets et notifications push.",
    "tech"  => ["Laravel", "Vue.js", "Redis"],
    "lien"  => "https://2026.webdev-cf2m.be/Stagiaires/badr/portofolio-2/",
    "num"   => "02",
  ],
  [
    "titre" => "Formulaire de contact",
    "desc"  => "Formulaire de contact avec validation côté client et envoi d'email automatique.",
    "tech"  => ["PHP", "JavaScript", "Bootstrap"],
    "lien"  => "http://pdo/stagiaires/badr/3-query-exe/",
    "num"   => "03",
  ],
];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($nom) ?> - Portfolio</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,600;1,300;1,600&family=Outfit:wght@200;400;500;600&display=swap" rel="stylesheet">
 <link rel="stylesheet" href="style.css">
</head>
<body>

<div id="cursor"></div>
<div id="cursor-ring"></div>
<canvas id="bgCanvas"></canvas>

<!-- NAV -->
<nav id="nav">
  <a class="nav-logo" href="#"><?= htmlspecialchars($nom) ?></a>
  <ul class="nav-links">
    <li><a href="#competences">Competences</a></li>
    <li><a href="#projets">Projets</a></li>
    <li><a href="#contact">Contact</a></li>
  </ul>
  <button class="nav-burger" id="burger" aria-label="Menu">
    <span></span><span></span><span></span>
  </button>
</nav>
<div class="nav-drawer" id="drawer">
  <a href="#competences" class="drawer-link">Competences</a>
  <a href="#projets"     class="drawer-link">Projets</a>
  <a href="#contact"     class="drawer-link">Contact</a>
</div>

<!-- HERO -->
<header class="hero">
  <div class="hero-badge"><span class="badge-dot"></span> Disponible pour de nouveaux projets</div>

  <h1 class="hero-name">
    <span class="word">Bonjour,&nbsp;</span>
    <span class="word">je suis</span><br>
    <span class="word accent"><?= htmlspecialchars($nom) ?></span>
  </h1>

  <p class="hero-sub" id="typed-text"></p>
  <p class="hero-bio"><?= htmlspecialchars($bio) ?></p>

  <div class="hero-cta">
    <a href="#projets" class="btn btn-primary">Voir mes projets &darr;</a>
    <a href="#contact"  class="btn btn-ghost">Me contacter</a>
  </div>

  <div class="hero-stats">
    <div class="stat-item"><div class="stat-num">1+</div><div class="stat-label">Ans d'experience</div></div>
    <div class="stat-item"><div class="stat-num">10+</div><div class="stat-label">Projets livres</div></div>
    <div class="stat-item"><div class="stat-num">5</div><div class="stat-label">Technos maitrisees</div></div>
  </div>

  <div class="scroll-hint"><span>Defiler</span><div class="scroll-arrow"></div></div>
</header>

<div class="wrap">
  <div class="divider"></div>

  <!-- COMPETENCES -->
  <section id="competences">
    <div class="reveal"><span class="sec-tag">Savoir-faire</span></div>
    <h2 class="sec-title reveal">Mes <em class="accent">competences</em></h2>
    <div class="skills-wrap">
      <?php foreach ($competences as $i => $s): ?>
      <div class="skill-row reveal" style="transition-delay:<?= $i*90 ?>ms">
        <div class="skill-head">
          <span class="skill-name"><?= htmlspecialchars($s['label']) ?></span>
          <span class="skill-pct"><?= $s['pct'] ?>%</span>
        </div>
        <div class="skill-track"><div class="skill-fill" data-pct="<?= $s['pct'] ?>"></div></div>
      </div>
      <?php endforeach; ?>
    </div>
  </section>

  <div class="divider"></div>

  <!-- PROJETS -->
  <section id="projets">
    <div class="reveal"><span class="sec-tag">Realisations</span></div>
    <h2 class="sec-title reveal">Projets <em class="accent">recents</em></h2>
    <div class="projects-grid">
      <?php foreach ($projets as $i => $p): ?>
      <div class="card reveal" style="transition-delay:<?= $i*110 ?>ms">
        <div class="card-glow"></div>
        <div class="card-num"><?= $p['num'] ?></div>
        <h3 class="card-title"><?= htmlspecialchars($p['titre']) ?></h3>
        <p class="card-desc"><?= htmlspecialchars($p['desc']) ?></p>
        <div class="card-tags">
          <?php foreach ($p['tech'] as $t): ?>
          <span class="tag"><?= htmlspecialchars($t) ?></span>
          <?php endforeach; ?>
        </div>
        <a href="<?= htmlspecialchars($p['lien']) ?>" class="card-cta">Voir le projet &rarr;</a>
      </div>
      <?php endforeach; ?>
    </div>
  </section>

  <div class="divider"></div>

  <!-- CONTACT -->
  <section id="contact">
    <div class="contact-shell reveal">
      <div class="contact-glow"></div>
      <span class="sec-tag">Contact</span>
      <h2 class="sec-title" style="margin-bottom:.6rem">Travaillons <em class="accent">ensemble</em></h2>
      <p>Un projet en tete ? Une question ? N'hesitez pas a me contacter, je reponds sous 24 h.</p>
      <a href="mailto:<?= htmlspecialchars($email) ?>" class="contact-email"><?= htmlspecialchars($email) ?></a>
      <div class="socials">
        <a href="<?= htmlspecialchars($github) ?>" target="_blank" rel="noopener">GitHub</a>
        <a href="<?= htmlspecialchars($linkedin) ?>" target="_blank" rel="noopener">LinkedIn</a>
      </div>
    </div>
  </section>
</div>

<footer><p>&copy; <?= $annee ?> <?= htmlspecialchars($nom) ?> &mdash; Fait avec PHP &amp; passion</p></footer>

<script src="index.js"></script>
</body>
</html> 