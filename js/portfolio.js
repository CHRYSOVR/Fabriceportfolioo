/**
 * PORTFOLIO — CHRYS SANNE-TIA
 * Architecture interactive : Spotlight dynamique, Tilt 3D, Gliders, Palette (Ctrl+K),
 * Menus dynamiques, Filtres et Révélations au défilement.
 */

document.addEventListener('DOMContentLoaded', () => {
  initScrollReveal();
  initSpotlightCards();
  initTiltPortrait();
  initDropdownMenus();
  initMobileMenu();
  initSkillTabs();
  initParcoursSwitcher();
  initProjectFilters();
  initProjectModal();
  initCommandPalette();
  initCarousel();
  initCopyEmail();
  initScrollEffects();
});

const prefersReducedMotion = () =>
  window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

/* ── 1. APPARITION PROGRESSIVE AU SCROLL ─────────────────────────────────── */
function initScrollReveal() {
  const items = document.querySelectorAll('[data-reveal]');
  if (!items.length) return;

  if (!('IntersectionObserver' in window) || prefersReducedMotion()) {
    items.forEach((el) => el.classList.add('is-revealed'));
    return;
  }

  const observer = new IntersectionObserver(
    (entries) => {
      entries.forEach((entry) => {
        if (!entry.isIntersecting) return;
        const delay = Number(entry.target.dataset.revealDelay || 0);
        if (delay > 0) entry.target.style.transitionDelay = `${delay}ms`;
        entry.target.classList.add('is-revealed');
        observer.unobserve(entry.target);
      });
    },
    { threshold: 0.1, rootMargin: '0px 0px -36px 0px' }
  );

  items.forEach((el) => observer.observe(el));
}

/* ── 2. SPOTLIGHT CURSEUR SUR CARTES OBSIDIENNE ──────────────────────────── */
function initSpotlightCards() {
  if (prefersReducedMotion()) return;
  document.querySelectorAll('.spotlight-card').forEach((card) => {
    card.addEventListener('mousemove', (e) => {
      const rect = card.getBoundingClientRect();
      card.style.setProperty('--mx', `${e.clientX - rect.left}px`);
      card.style.setProperty('--my', `${e.clientY - rect.top}px`);
    });
  });
}

/* ── 3. TILT 3D INTERACTIF SUR LE PORTRAIT ───────────────────────────────── */
function initTiltPortrait() {
  const card = document.getElementById('hero-tilt-card');
  if (!card || prefersReducedMotion()) return;

  card.addEventListener('mousemove', (e) => {
    const rect = card.getBoundingClientRect();
    const x = (e.clientX - rect.left) / rect.width;
    const y = (e.clientY - rect.top) / rect.height;
    const rotY = (x - 0.5) * 10;
    const rotX = (0.5 - y) * 10;
    card.style.transform = `perspective(900px) rotateX(${rotX.toFixed(2)}deg) rotateY(${rotY.toFixed(2)}deg) scale3d(1.015, 1.015, 1.015)`;
    card.style.setProperty('--mx', `${e.clientX - rect.left}px`);
    card.style.setProperty('--my', `${e.clientY - rect.top}px`);
  });

  card.addEventListener('mouseleave', () => {
    card.style.transform = 'perspective(900px) rotateX(0deg) rotateY(0deg) scale3d(1, 1, 1)';
  });
}

/* ── 4. HELPER PILULE GLISSANTE POUR MENUS D'ONGLETS ─────────────────────── */
function updateGlider(container, activeBtn) {
  if (!container || !activeBtn) return;
  const glider = container.querySelector('.tab-glider');
  if (!glider) return;
  const cRect = container.getBoundingClientRect();
  const bRect = activeBtn.getBoundingClientRect();
  glider.style.width = `${bRect.width}px`;
  glider.style.transform = `translateX(${bRect.left - cRect.left}px)`;
}

/* ── 5. MENUS DÉROULANTS DYNAMIQUES (Navbar : Parcours & Contact) ────────── */
function initDropdownMenus() {
  const dropdowns = document.querySelectorAll('[data-dropdown]');

  function closeAll(except = null) {
    dropdowns.forEach((dd) => {
      if (dd === except) return;
      const trigger = dd.querySelector('[data-dropdown-trigger]');
      const panel = dd.querySelector('[data-dropdown-panel]');
      const chevron = dd.querySelector('[data-dropdown-chevron]');
      if (panel) panel.classList.remove('is-open');
      if (trigger) trigger.setAttribute('aria-expanded', 'false');
      if (chevron) chevron.classList.remove('rotate-180');
    });
  }

  dropdowns.forEach((dd) => {
    const trigger = dd.querySelector('[data-dropdown-trigger]');
    const panel = dd.querySelector('[data-dropdown-panel]');
    const chevron = dd.querySelector('[data-dropdown-chevron]');
    if (!trigger || !panel) return;

    trigger.addEventListener('click', (e) => {
      e.stopPropagation();
      const willOpen = !panel.classList.contains('is-open');
      closeAll(willOpen ? dd : null);
      panel.classList.toggle('is-open', willOpen);
      trigger.setAttribute('aria-expanded', String(willOpen));
      if (chevron) chevron.classList.toggle('rotate-180', willOpen);
    });

    panel.querySelectorAll('a, button').forEach((item) => {
      item.addEventListener('click', () => closeAll());
    });
  });

  document.addEventListener('click', (e) => {
    if (!e.target.closest('[data-dropdown]')) closeAll();
  });

  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') closeAll();
  });
}

/* ── 6. MENU MOBILE DYNAMIQUE + ACCORDÉON PARCOURS ───────────────────────── */
function initMobileMenu() {
  const toggleBtn = document.getElementById('mobile-menu-btn');
  const mobileMenu = document.getElementById('mobile-menu');
  const iconOpen = document.getElementById('mobile-icon-open');
  const iconClose = document.getElementById('mobile-icon-close');
  const accordionBtn = document.getElementById('mobile-parcours-btn');
  const accordionContent = document.getElementById('mobile-parcours-content');
  const accordionChevron = document.getElementById('mobile-parcours-chevron');
  if (!toggleBtn || !mobileMenu) return;

  function setMenuState(open) {
    mobileMenu.classList.toggle('hidden', !open);
    toggleBtn.setAttribute('aria-expanded', String(open));
    if (iconOpen && iconClose) {
      iconOpen.classList.toggle('hidden', open);
      iconClose.classList.toggle('hidden', !open);
    }
  }

  toggleBtn.addEventListener('click', () => {
    setMenuState(mobileMenu.classList.contains('hidden'));
  });

  mobileMenu.querySelectorAll('a').forEach((link) => {
    link.addEventListener('click', () => setMenuState(false));
  });

  if (accordionBtn && accordionContent) {
    accordionBtn.addEventListener('click', () => {
      const willOpen = !accordionContent.classList.contains('is-open');
      accordionContent.classList.toggle('is-open', willOpen);
      accordionBtn.setAttribute('aria-expanded', String(willOpen));
      if (accordionChevron) accordionChevron.classList.toggle('rotate-180', willOpen);
    });
  }
}

/* ── 7. ONGLETS DYNAMIQUES COMPÉTENCES ───────────────────────────────────── */
function initSkillTabs() {
  const container = document.getElementById('skills-tablist');
  const tabs = document.querySelectorAll('[data-skill-tab]');
  const cards = document.querySelectorAll('[data-skill-group]');
  if (!container || !tabs.length || !cards.length) return;

  const setActive = (tab) => {
    const target = tab.dataset.skillTab;
    tabs.forEach((btn) => {
      const active = btn === tab;
      btn.setAttribute('aria-selected', String(active));
      btn.classList.toggle('text-zinc-950', active);
      btn.classList.toggle('text-zinc-600', !active);
    });
    updateGlider(container, tab);
    cards.forEach((card) => {
      const show = target === 'all' || card.dataset.skillGroup === target;
      card.classList.toggle('hidden', !show);
    });
  };

  tabs.forEach((tab) => tab.addEventListener('click', () => setActive(tab)));
  window.addEventListener('resize', () => {
    const active = container.querySelector('[aria-selected="true"]');
    if (active) updateGlider(container, active);
  });
  requestAnimationFrame(() => setActive(tabs[0]));
}

/* ── 8. SWITCHER DYNAMIQUE PARCOURS (Expérience / Éducation) ─────────────── */
function initParcoursSwitcher() {
  const container = document.getElementById('parcours-tablist');
  const tabs = document.querySelectorAll('[data-parcours-tab]');
  const items = document.querySelectorAll('[data-parcours-type]');
  if (!container || !tabs.length || !items.length) return;

  const setActive = (tab) => {
    const target = tab.dataset.parcoursTab;
    tabs.forEach((btn) => {
      const active = btn === tab;
      btn.setAttribute('aria-selected', String(active));
      btn.classList.toggle('text-zinc-950', active);
      btn.classList.toggle('text-zinc-400', !active);
    });
    updateGlider(container, tab);
    items.forEach((item) => {
      const show = target === 'all' || item.dataset.parcoursType === target;
      item.classList.toggle('hidden', !show);
    });
  };

  tabs.forEach((tab) => tab.addEventListener('click', () => setActive(tab)));
  window.addEventListener('resize', () => {
    const active = container.querySelector('[aria-selected="true"]');
    if (active) updateGlider(container, active);
  });
  requestAnimationFrame(() => setActive(tabs[0]));
}

/* ── 9. FILTRE DYNAMIQUE PROJETS ─────────────────────────────────────────── */
function initProjectFilters() {
  const container = document.getElementById('projects-tablist');
  const buttons = document.querySelectorAll('[data-project-filter]');
  const cards = document.querySelectorAll('.project-card');
  const countEl = document.getElementById('projects-visible-count');
  if (!container || !buttons.length || !cards.length) return;

  const applyFilter = (btn) => {
    const filter = btn.dataset.projectFilter;
    buttons.forEach((b) => {
      const active = b === btn;
      b.setAttribute('aria-pressed', String(active));
      b.classList.toggle('text-zinc-950', active);
      b.classList.toggle('text-zinc-600', !active);
    });
    updateGlider(container, btn);

    let visible = 0;
    cards.forEach((card) => {
      const category = (card.dataset.category || '').toLowerCase();
      const matches = filter === 'all' || category === filter;
      card.classList.toggle('is-hidden', !matches);
      if (matches) visible += 1;
    });

    if (countEl) {
      countEl.textContent = `${visible} projet${visible > 1 ? 's' : ''}`;
    }
  };

  buttons.forEach((btn) => btn.addEventListener('click', () => applyFilter(btn)));
  window.addEventListener('resize', () => {
    const active = container.querySelector('[aria-pressed="true"]');
    if (active) updateGlider(container, active);
  });
  requestAnimationFrame(() => applyFilter(buttons[0]));
}

/* ── 10. MODAL D'APERÇU PROJET ───────────────────────────────────────────── */
function initProjectModal() {
  const modal = document.getElementById('project-modal');
  const titleEl = document.getElementById('modal-project-title');
  const techEl = document.getElementById('modal-project-tech');
  const numEl = document.getElementById('modal-project-num');
  const descEl = document.getElementById('modal-project-desc');
  const pointsEl = document.getElementById('modal-project-points');
  const linkEl = document.getElementById('modal-project-link');
  const closeBtn = document.getElementById('modal-close-btn');
  if (!modal) return;

  function openModal(btn) {
    if (titleEl) titleEl.textContent = btn.dataset.title || '';
    if (techEl) techEl.textContent = btn.dataset.tech || '';
    if (numEl) numEl.textContent = btn.dataset.num || '';
    if (descEl) descEl.textContent = btn.dataset.desc || '';
    if (linkEl) linkEl.href = btn.dataset.url || '#';

    if (pointsEl) {
      pointsEl.innerHTML = '';
      (btn.dataset.highlights || '')
        .split('|')
        .filter(Boolean)
        .forEach((pt) => {
          const li = document.createElement('li');
          li.className = 'flex items-start gap-2.5 text-sm text-zinc-300';
          li.innerHTML = `<span class="mt-1.5 w-1.5 h-1.5 rounded-full bg-gold-400 shrink-0"></span><span>${escapeHtml(pt)}</span>`;
          pointsEl.appendChild(li);
        });
    }

    modal.classList.add('is-open');
    document.body.classList.add('overflow-hidden');
  }

  function closeModal() {
    modal.classList.remove('is-open');
    document.body.classList.remove('overflow-hidden');
  }

  document.querySelectorAll('[data-project-preview]').forEach((btn) => {
    btn.addEventListener('click', () => openModal(btn));
  });

  if (closeBtn) closeBtn.addEventListener('click', closeModal);
  modal.addEventListener('click', (e) => {
    if (e.target === modal) closeModal();
  });
  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape' && modal.classList.contains('is-open')) closeModal();
  });
}

function escapeHtml(str) {
  return str.replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;');
}

/* ── 11. PALETTE DE NAVIGATION RAPIDE (Ctrl+K) ───────────────────────────── */
function initCommandPalette() {
  const modal = document.getElementById('command-modal');
  const input = document.getElementById('command-search');
  const items = document.querySelectorAll('[data-cmd-item]');
  const emptyEl = document.getElementById('command-empty');
  const openBtns = document.querySelectorAll('[data-open-command]');
  const closeBtn = document.getElementById('command-close-btn');
  if (!modal || !input) return;

  function openPalette() {
    modal.classList.add('is-open');
    document.body.classList.add('overflow-hidden');
    input.value = '';
    filterItems('');
    setTimeout(() => input.focus(), 60);
  }

  function closePalette() {
    modal.classList.remove('is-open');
    document.body.classList.remove('overflow-hidden');
  }

  function filterItems(query) {
    const q = query.trim().toLowerCase();
    let visible = 0;
    items.forEach((item) => {
      const text = (item.dataset.cmdLabel || item.textContent || '').toLowerCase();
      const match = !q || text.includes(q);
      item.classList.toggle('hidden', !match);
      if (match) visible += 1;
    });
    if (emptyEl) emptyEl.classList.toggle('hidden', visible > 0);
  }

  openBtns.forEach((btn) => btn.addEventListener('click', openPalette));
  if (closeBtn) closeBtn.addEventListener('click', closePalette);
  modal.addEventListener('click', (e) => {
    if (e.target === modal) closePalette();
  });

  input.addEventListener('input', () => filterItems(input.value));

  items.forEach((item) => {
    item.addEventListener('click', () => {
      closePalette();
    });
  });

  document.addEventListener('keydown', (e) => {
    if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'k') {
      e.preventDefault();
      if (modal.classList.contains('is-open')) closePalette();
      else openPalette();
    } else if (e.key === 'Escape' && modal.classList.contains('is-open')) {
      closePalette();
    }
  });
}

/* ── 12. CARROUSEL RECOMMANDATIONS ───────────────────────────────────────── */
function initCarousel() {
  const slides = document.querySelectorAll('.rec-slide');
  const dots = document.querySelectorAll('.rec-dot');
  const prevBtn = document.getElementById('rec-prev');
  const nextBtn = document.getElementById('rec-next');
  const wrapper = document.getElementById('rec-carousel-box');
  if (!slides.length) return;

  let current = 0;
  let timer = null;

  function render(index) {
    current = (index + slides.length) % slides.length;
    slides.forEach((slide, i) => slide.classList.toggle('hidden', i !== current));
    dots.forEach((dot, i) => {
      const active = i === current;
      dot.classList.toggle('bg-gold-500', active);
      dot.classList.toggle('w-8', active);
      dot.classList.toggle('bg-zinc-700', !active);
      dot.classList.toggle('w-2', !active);
      dot.setAttribute('aria-current', active ? 'true' : 'false');
    });
  }

  function startAuto() {
    if (slides.length <= 1) return;
    stopAuto();
    timer = setInterval(() => render(current + 1), 7000);
  }

  function stopAuto() {
    if (timer) clearInterval(timer);
  }

  if (prevBtn) prevBtn.addEventListener('click', () => { render(current - 1); startAuto(); });
  if (nextBtn) nextBtn.addEventListener('click', () => { render(current + 1); startAuto(); });
  dots.forEach((dot, i) => dot.addEventListener('click', () => { render(i); startAuto(); }));

  if (wrapper) {
    wrapper.addEventListener('mouseenter', stopAuto);
    wrapper.addEventListener('mouseleave', startAuto);
  }

  render(0);
  startAuto();
}

/* ── 13. COPIER L'EMAIL + TOAST NOTIFICATION ─────────────────────────────── */
function initCopyEmail() {
  const toast = document.getElementById('copy-toast');
  let toastTimer = null;

  document.querySelectorAll('[data-copy-email]').forEach((btn) => {
    btn.addEventListener('click', async () => {
      const email = btn.dataset.copyEmail;
      if (!email) return;

      try {
        await navigator.clipboard.writeText(email);
      } catch {
        // Fallback silencieux
      }

      const label = btn.querySelector('[data-copy-label]');
      if (label) {
        const original = label.textContent;
        label.textContent = 'Adresse copiée !';
        setTimeout(() => {
          label.textContent = original;
        }, 2200);
      }

      if (toast) {
        toast.classList.add('is-visible');
        if (toastTimer) clearTimeout(toastTimer);
        toastTimer = setTimeout(() => toast.classList.remove('is-visible'), 2500);
      }
    });
  });
}

/* ── 14. SCROLL-SPY, PROGRESSIONS & RETOUR EN HAUT ───────────────────────── */
function initScrollEffects() {
  const sections = document.querySelectorAll('main section[id]');
  const navLinks = document.querySelectorAll('[data-nav-link]');
  const backToTopBtn = document.getElementById('backToTopBtn');
  const progressBar = document.getElementById('scroll-progress');
  const parcoursSection = document.getElementById('experience');
  const parcoursLine = document.getElementById('parcours-line-fill');

  function onScroll() {
    const y = window.scrollY;
    const docHeight = document.documentElement.scrollHeight - window.innerHeight;

    if (progressBar && docHeight > 0) {
      progressBar.style.transform = `scaleX(${Math.min(1, Math.max(0, y / docHeight))})`;
    }

    if (parcoursSection && parcoursLine) {
      const rect = parcoursSection.getBoundingClientRect();
      const total = Math.max(1, rect.height - window.innerHeight * 0.45);
      const passed = Math.min(1, Math.max(0, (window.innerHeight * 0.55 - rect.top) / total));
      parcoursLine.style.transform = `scaleY(${passed})`;
    }

    if (backToTopBtn) {
      backToTopBtn.classList.toggle('is-visible', y > 480);
    }

    let activeId = '';
    sections.forEach((sec) => {
      const top = sec.offsetTop - 150;
      if (y >= top && y < top + sec.offsetHeight) {
        activeId = sec.getAttribute('id');
      }
    });

    navLinks.forEach((link) => {
      const targets = (link.dataset.navLink || '').split(',');
      const isActive = targets.includes(activeId);
      link.classList.toggle('text-gold-400', isActive);
      link.classList.toggle('bg-white/10', isActive);
      link.classList.toggle('text-zinc-300', !isActive);
    });
  }

  window.addEventListener('scroll', onScroll, { passive: true });
  onScroll();

  if (backToTopBtn) {
    backToTopBtn.addEventListener('click', () => {
      window.scrollTo({ top: 0, behavior: 'smooth' });
    });
  }
}
