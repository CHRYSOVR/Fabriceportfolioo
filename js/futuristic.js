/**
 * JAVASCRIPT FUTURISTE — PORTFOLIO CHRYS SANNE-TIA
 * Effets : Particules Canvas, Terminal Interactif, Filtres, Audio Synth, HUD Live, Spotlight & Scroll Reveal
 */

// ── 1. GESTION DU SON SCI-FI SYNTHÉTISÉ (Web Audio API, zéro fichier externe) ──
class CyberAudio {
  constructor() {
    this.ctx = null;
    this.enabled = localStorage.getItem('cyber_audio') === 'true';
    this.updateToggleUI();
  }

  init() {
    if (!this.ctx && (window.AudioContext || window.webkitAudioContext)) {
      this.ctx = new (window.AudioContext || window.webkitAudioContext)();
    }
  }

  toggle() {
    this.enabled = !this.enabled;
    localStorage.setItem('cyber_audio', this.enabled);
    this.updateToggleUI();
    if (this.enabled) {
      this.playBeep(880, 'sine', 0.08, 0.1);
    }
  }

  updateToggleUI() {
    const btn = document.getElementById('sound-toggle-btn');
    if (btn) {
      btn.textContent = this.enabled ? 'SFX ON' : 'SFX OFF';
      btn.style.borderColor = this.enabled ? 'var(--cyan)' : 'var(--border-subtle)';
      btn.style.color = this.enabled ? 'var(--green)' : 'var(--cyan)';
    }
  }

  playBeep(freq = 600, type = 'sine', duration = 0.06, vol = 0.05) {
    if (!this.enabled) return;
    try {
      this.init();
      if (!this.ctx) return;
      if (this.ctx.state === 'suspended') {
        this.ctx.resume();
      }
      const osc = this.ctx.createOscillator();
      const gain = this.ctx.createGain();
      osc.type = type;
      osc.frequency.setValueAtTime(freq, this.ctx.currentTime);
      gain.gain.setValueAtTime(vol, this.ctx.currentTime);
      gain.gain.exponentialRampToValueAtTime(0.0001, this.ctx.currentTime + duration);
      osc.connect(gain);
      gain.connect(this.ctx.destination);
      osc.start();
      osc.stop(this.ctx.currentTime + duration);
    } catch (e) {
      // Audio context might fail on restricted environments
    }
  }

  playClick() {
    this.playBeep(1200, 'triangle', 0.04, 0.04);
  }

  playGlitch() {
    if (!this.enabled) return;
    this.playBeep(320, 'sawtooth', 0.1, 0.05);
    setTimeout(() => this.playBeep(640, 'square', 0.08, 0.03), 50);
  }
}

const cyberAudio = new CyberAudio();

// ── 2. FOND DE PARTICULES CONSTELLATION / NEURAL (Canvas) ──────────────────────
(function initCanvas() {
  const canvas = document.getElementById('cyber-canvas');
  if (!canvas) return;
  if (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

  const ctx = canvas.getContext('2d');
  let width;
  let height;
  const particles = [];
  const particleCount = 60;
  const maxDistance = 140;
  const mouse = { x: null, y: null, radius: 140 };

  function resize() {
    width = canvas.width = window.innerWidth;
    height = canvas.height = window.innerHeight;
  }
  window.addEventListener('resize', resize);
  resize();

  window.addEventListener('mousemove', (e) => {
    mouse.x = e.clientX;
    mouse.y = e.clientY;
  });

  window.addEventListener('mouseout', () => {
    mouse.x = null;
    mouse.y = null;
  });

  class Particle {
    constructor() {
      this.x = Math.random() * width;
      this.y = Math.random() * height;
      this.vx = (Math.random() - 0.5) * 0.7;
      this.vy = (Math.random() - 0.5) * 0.7;
      this.radius = Math.random() * 1.8 + 0.9;
      this.color = Math.random() > 0.4 ? 'rgba(0, 243, 255, ' : 'rgba(188, 19, 254, ';
      this.alpha = Math.random() * 0.55 + 0.2;
    }

    update() {
      this.x += this.vx;
      this.y += this.vy;

      if (this.x < 0 || this.x > width) this.vx *= -1;
      if (this.y < 0 || this.y > height) this.vy *= -1;

      if (mouse.x !== null) {
        const dx = mouse.x - this.x;
        const dy = mouse.y - this.y;
        const dist = Math.sqrt(dx * dx + dy * dy);
        if (dist > 0 && dist < mouse.radius) {
          const force = (mouse.radius - dist) / mouse.radius;
          this.x -= (dx / dist) * force * 2.5;
          this.y -= (dy / dist) * force * 2.5;
        }
      }
    }

    draw() {
      ctx.beginPath();
      ctx.arc(this.x, this.y, this.radius, 0, Math.PI * 2);
      ctx.fillStyle = this.color + this.alpha + ')';
      ctx.shadowBlur = 8;
      ctx.shadowColor = this.color.includes('243') ? '#00f3ff' : '#bc13fe';
      ctx.fill();
      ctx.shadowBlur = 0;
    }
  }

  for (let i = 0; i < particleCount; i++) {
    particles.push(new Particle());
  }

  function animate() {
    ctx.clearRect(0, 0, width, height);

    for (let i = 0; i < particles.length; i++) {
      particles[i].update();
      particles[i].draw();

      for (let j = i + 1; j < particles.length; j++) {
        const dx = particles[i].x - particles[j].x;
        const dy = particles[i].y - particles[j].y;
        const dist = Math.sqrt(dx * dx + dy * dy);

        if (dist < maxDistance) {
          ctx.beginPath();
          ctx.moveTo(particles[i].x, particles[i].y);
          ctx.lineTo(particles[j].x, particles[j].y);
          const opacity = (1 - dist / maxDistance) * 0.22;
          ctx.strokeStyle = `rgba(0, 243, 255, ${opacity})`;
          ctx.lineWidth = 1;
          ctx.stroke();
        }
      }
    }

    requestAnimationFrame(animate);
  }
  animate();
})();

// ── 3. HORLOGE TEMPS RÉEL DU HUD ──────────────────────────────────────────────
function updateHudClock() {
  const clockEl = document.getElementById('hud-clock');
  if (!clockEl) return;
  const now = new Date();
  const utcHours = String(now.getUTCHours()).padStart(2, '0');
  const utcMins = String(now.getUTCMinutes()).padStart(2, '0');
  const utcSecs = String(now.getUTCSeconds()).padStart(2, '0');
  clockEl.textContent = `UTC ${utcHours}:${utcMins}:${utcSecs}`;
}
setInterval(updateHudClock, 1000);
updateHudClock();

// ── 4. RECOMMANDATIONS CAROUSEL ────────────────────────────────────────────────
let currentSlide = 0;
const slides = document.querySelectorAll('.rec-slide');
const dots = document.querySelectorAll('.rec-dot');

function showSlide(index) {
  if (!slides.length) return;
  if (index >= slides.length) currentSlide = 0;
  else if (index < 0) currentSlide = slides.length - 1;
  else currentSlide = index;

  slides.forEach((s, i) => s.classList.toggle('active', i === currentSlide));
  dots.forEach((d, i) => d.classList.toggle('active', i === currentSlide));
}

function changeSlide(direction) {
  cyberAudio.playClick();
  showSlide(currentSlide + direction);
}

function goToSlide(index) {
  cyberAudio.playClick();
  showSlide(index);
}

let carouselTimer = setInterval(() => {
  if (slides.length > 1) {
    showSlide(currentSlide + 1);
  }
}, 8000);

const carouselTrack = document.querySelector('.rec-carousel');
if (carouselTrack) {
  carouselTrack.addEventListener('mouseenter', () => clearInterval(carouselTimer));
  carouselTrack.addEventListener('mouseleave', () => {
    carouselTimer = setInterval(() => showSlide(currentSlide + 1), 8000);
  });
}

// ── 5. FILTRE DE PROJETS ───────────────────────────────────────────────────────
function filterProjects(category) {
  cyberAudio.playClick();
  const buttons = document.querySelectorAll('.filter-btn');
  buttons.forEach((btn) => btn.classList.toggle('active', btn.dataset.filter === category));

  const cards = document.querySelectorAll('.project-card');
  cards.forEach((card) => {
    const tech = (card.dataset.tech || '').toLowerCase();
    const matches = category === 'all' || tech.includes(category.toLowerCase());
    card.classList.toggle('is-hidden', !matches);
  });
}

// ── 6. NAVIGATION, MENU MOBILE, SCROLL PROGRESS & RETOUR EN HAUT ─────────────
const backToTopBtn = document.getElementById('backToTopBtn');
const mainNav = document.getElementById('main-nav');
const sections = document.querySelectorAll('section[id]');
const navLinks = document.querySelectorAll('.nav-link');
const navMenu = document.getElementById('nav-menu');
const navToggle = document.querySelector('.nav-toggle');
const scrollProgress = document.getElementById('scroll-progress');

function toggleMobileMenu() {
  if (!navMenu || !navToggle) return;
  const willOpen = !navMenu.classList.contains('open');
  navMenu.classList.toggle('open', willOpen);
  navToggle.classList.toggle('open', willOpen);
  navToggle.setAttribute('aria-expanded', String(willOpen));
}

if (navToggle) {
  navToggle.addEventListener('click', toggleMobileMenu);
}

navLinks.forEach((link) => {
  link.addEventListener('click', () => {
    if (navMenu && navMenu.classList.contains('open')) {
      toggleMobileMenu();
    }
  });
});

window.addEventListener('scroll', () => {
  const scrollY = window.scrollY;
  const docHeight = document.documentElement.scrollHeight - window.innerHeight;

  if (scrollProgress && docHeight > 0) {
    scrollProgress.style.transform = `scaleX(${Math.min(1, Math.max(0, scrollY / docHeight))})`;
  }

  if (mainNav) {
    mainNav.classList.toggle('scrolled', scrollY > 60);
  }

  if (backToTopBtn) {
    backToTopBtn.classList.toggle('show', scrollY > 400);
  }

  let currentSection = '';
  sections.forEach((sec) => {
    const top = sec.offsetTop - 150;
    const height = sec.offsetHeight;
    if (scrollY >= top && scrollY < top + height) {
      currentSection = '#' + sec.getAttribute('id');
    }
  });

  navLinks.forEach((link) => {
    link.classList.toggle('active', link.getAttribute('href') === currentSection);
  });
}, { passive: true });

if (backToTopBtn) {
  backToTopBtn.addEventListener('click', (e) => {
    e.preventDefault();
    cyberAudio.playClick();
    window.scrollTo({ top: 0, behavior: 'smooth' });
  });
}

// ── 7. TERMINAL INTERACTIF (CYBER CLI) ────────────────────────────────────────
const terminalModal = document.getElementById('terminal-modal');
const terminalOutput = document.getElementById('terminal-output');
const terminalInput = document.getElementById('terminal-input');

function openTerminal() {
  if (!terminalModal) return;
  cyberAudio.playGlitch();
  terminalModal.classList.add('open');
  if (terminalInput) {
    terminalInput.focus();
  }
}

function closeTerminal() {
  if (!terminalModal) return;
  cyberAudio.playClick();
  terminalModal.classList.remove('open');
}

window.addEventListener('keydown', (e) => {
  if ((e.ctrlKey && e.key.toLowerCase() === 'k') || e.key === '`') {
    e.preventDefault();
    if (terminalModal && terminalModal.classList.contains('open')) {
      closeTerminal();
    } else {
      openTerminal();
    }
  }
  if (e.key === 'Escape' && terminalModal && terminalModal.classList.contains('open')) {
    closeTerminal();
  }
});

const terminalCommands = {
  help: () => `
<div style="color:var(--cyan);font-weight:bold;margin-bottom:6px;">COMMANDES DISPONIBLES :</div>
  <span style="color:var(--green)">about</span>        : Présentation de Chrys Sanne-Tia
  <span style="color:var(--green)">skills</span>       : Arsenal technique (PHP, Laravel, React, etc.)
  <span style="color:var(--green)">projects</span>     : Liste des réalisations web
  <span style="color:var(--green)">cv</span>           : Télécharger le CV officiel PDF
  <span style="color:var(--green)">contact</span>      : Coordonnées &amp; réseaux
  <span style="color:var(--green)">matrix</span>       : Mode hacker matrix phosphore
  <span style="color:var(--green)">clear</span>        : Effacer le terminal
  <span style="color:var(--green)">exit</span>         : Fermer le terminal
`,
  about: () => `
<div style="color:#fff;">
  <strong>Chrys Sanne-Tia</strong> — Développeur Web Full-Stack<br>
  Basé en Côte d'Ivoire.<br>
  Titulaire d'une Licence Professionnelle en Génie Logiciel et d'un BTS IDA.<br>
  Passionné par l'architecture logicielle, le PHP moderne, React et les applications web performantes.
</div>`,
  skills: () => `
<div style="color:#fff;">
  <strong style="color:var(--cyan)">FRONT-END :</strong> HTML5, CSS3, JavaScript, Bootstrap, React JS<br>
  <strong style="color:var(--purple)">BACK-END :</strong> PHP 8+, Laravel, MySQL, Architecture MVC, API REST<br>
  <strong style="color:var(--green)">OUTILS :</strong> Git, GitHub, WordPress, Drupal, Linux CLI
</div>`,
  projects: () => `
<div style="color:#fff;">
  1. <strong style="color:var(--cyan)">Hébergeur d'Images</strong> (PHP / MySQL / CSS3)<br>
  2. <strong style="color:var(--cyan)">CV en Ligne Interactif</strong> (HTML5 / CSS3 / JS)<br>
  3. <strong style="color:var(--cyan)">Raccourcisseur d'URL Express</strong> (PHP / MySQL / MVC)<br>
  4. <strong style="color:var(--cyan)">Gestion Salle de GYM</strong> (PHP / MySQL / Bootstrap 5)<br>
  5. <strong style="color:var(--cyan)">Espace Membre Classique</strong> (PHP / MySQL / Sessions)<br>
  6. <strong style="color:var(--cyan)">Espace Membre Façon Netflix</strong> (PHP / MySQL)<br>
  <em>Utilisez le menu Projets pour explorer et filtrer les dépôts GitHub.</em>
</div>`,
  cv: () => {
    window.open('Docs/Cv New ST 2026 .pdf', '_blank');
    return `<span style="color:var(--green)">[OK] Téléchargement du CV lancé dans un nouvel onglet.</span>`;
  },
  contact: () => `
<div style="color:#fff;">
  Email    : <a href="mailto:sannetia2003@example.com" style="color:var(--cyan)">sannetia2003@example.com</a><br>
  GitHub   : <a href="https://github.com/CHRYSOVR" target="_blank" style="color:var(--cyan)">github.com/CHRYSOVR</a><br>
  LinkedIn : <a href="https://www.linkedin.com/in/aim%C3%A9-chrys-fabrice-s-b7249a1a9/" target="_blank" style="color:var(--cyan)">Aimé Chrys Fabrice Sanne-Tia</a><br>
  WhatsApp : <a href="https://Wa.me/+22597965200/" target="_blank" style="color:var(--cyan)">+225 97965200</a>
</div>`,
  matrix: () => {
    document.body.classList.toggle('matrix-mode');
    return `<span style="color:var(--green)">[MATRIX ACTIVATED] Visual matrix flux toggle.</span>`;
  },
  clear: () => {
    if (terminalOutput) terminalOutput.innerHTML = '';
    return '';
  },
  exit: () => {
    closeTerminal();
    return 'Closing terminal...';
  }
};

if (terminalInput) {
  terminalInput.addEventListener('keydown', (e) => {
    if (e.key === 'Enter') {
      const rawCmd = terminalInput.value.trim();
      const cmd = rawCmd.toLowerCase();
      terminalInput.value = '';

      if (!rawCmd) return;
      cyberAudio.playClick();

      const userLine = document.createElement('div');
      userLine.innerHTML = `<span style="color:var(--green); font-weight:bold;">guest@chrys-terminal:~$</span> ${escapeHtml(rawCmd)}`;
      terminalOutput.appendChild(userLine);

      const responseEl = document.createElement('div');
      responseEl.style.marginBottom = '12px';

      if (terminalCommands[cmd]) {
        const result = terminalCommands[cmd]();
        if (result) responseEl.innerHTML = result;
      } else {
        responseEl.innerHTML = `<span style="color:var(--red);">Commande inconnue: '${escapeHtml(rawCmd)}'. Tapez '<span style="color:var(--cyan)">help</span>' pour la liste.</span>`;
      }

      terminalOutput.appendChild(responseEl);
      terminalOutput.scrollTop = terminalOutput.scrollHeight;
    }
  });
}

function escapeHtml(str) {
  return str.replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;');
}

// ── 8. SCROLL REVEAL, SPOTLIGHT & EFFETS SONORES ───────────────────────────────
document.addEventListener('DOMContentLoaded', () => {
  // Scroll reveal
  const revealEls = document.querySelectorAll('[data-reveal]');
  if (revealEls.length && 'IntersectionObserver' in window) {
    const observer = new IntersectionObserver(
      (entries) => {
        entries.forEach((entry) => {
          if (!entry.isIntersecting) return;
          entry.target.classList.add('is-revealed');
          observer.unobserve(entry.target);
        });
      },
      { threshold: 0.1, rootMargin: '0px 0px -30px 0px' }
    );
    revealEls.forEach((el) => observer.observe(el));
  } else {
    revealEls.forEach((el) => el.classList.add('is-revealed'));
  }

  // Spotlight curseur sur cartes
  document.querySelectorAll('.spotlight-surface').forEach((card) => {
    card.addEventListener('mousemove', (e) => {
      const rect = card.getBoundingClientRect();
      card.style.setProperty('--mx', `${e.clientX - rect.left}px`);
      card.style.setProperty('--my', `${e.clientY - rect.top}px`);
    });
  });

  // Effets sonores discrets au survol
  document.querySelectorAll('a, button, .skill-chip, .project-card').forEach((el) => {
    el.addEventListener('mouseenter', () => cyberAudio.playBeep(980, 'sine', 0.02, 0.02));
  });
});
