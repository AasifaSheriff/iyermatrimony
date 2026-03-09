/* ============================================================
   assets/js/gsap-animations.js
   Premium GSAP + ScrollTrigger animations for Iyer Matrimony.
   Loaded globally via includes/footer.php.
   ============================================================ */

(function () {
    'use strict';

    // Guard — only run if GSAP is loaded
    if (typeof gsap === 'undefined') return;

    /* ----------------------------------------------------------
       REGISTER PLUGINS
    ---------------------------------------------------------- */
    gsap.registerPlugin(ScrollTrigger);

    /* ----------------------------------------------------------
       GLOBAL DEFAULTS — smoother ease, reduce motion support
    ---------------------------------------------------------- */
    gsap.defaults({ ease: 'power3.out', duration: 0.8 });

    // Respect reduced-motion OS setting
    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (prefersReducedMotion) return;

    /* ----------------------------------------------------------
       1. PAGE ENTRANCE — Subtle fade-up for main content
    ---------------------------------------------------------- */
    const mainContent = document.querySelector('main, .main-content, #content');
    if (mainContent) {
        gsap.from(mainContent, {
            opacity: 0,
            y: 15,
            duration: 1,
            ease: 'power2.out',
            clearProps: 'all'
        });
    }

    /* ----------------------------------------------------------
       2. NAVBAR — Slide down + fade in on load
    ---------------------------------------------------------- */
    const navbar = document.querySelector('.navbar, nav');
    if (navbar) {
        gsap.from(navbar, {
            y: -80,
            opacity: 0,
            duration: 0.8,
            delay: 0.5,
            ease: 'power3.out'
        });
    }

    /* ----------------------------------------------------------
       3. HERO SECTION — Staggered dramatic entrance
    ---------------------------------------------------------- */
    const heroH1 = document.querySelector('.hero h1');
    const heroP  = document.querySelector('.hero p');
    const heroBtns = document.querySelectorAll('.hero .btn');

    if (heroH1) {
        // Split each word into a span for word-by-word animation
        const words = heroH1.textContent.trim().split(' ');
        heroH1.innerHTML = words.map(w => `<span class="gsap-word" style="display:inline-block; overflow:hidden; vertical-align:bottom;"><span style="display:inline-block;">${w}</span></span>`).join(' ');

        gsap.from('.gsap-word > span', {
            y: '110%',
            opacity: 0,
            duration: 0.7,
            stagger: 0.08,
            delay: 0.7,
            ease: 'power3.out'
        });
    }

    if (heroP) {
        gsap.from(heroP, { y: 30, opacity: 0, duration: 0.8, delay: 1.1 });
    }

    if (heroBtns.length) {
        gsap.from(heroBtns, {
            y: 20,
            opacity: 0,
            duration: 0.6,
            stagger: 0.15,
            delay: 1.4,
            ease: 'back.out(1.4)'
        });
    }

    /* ----------------------------------------------------------
       4. CARDS — Staggered scroll-triggered fade-up
    ---------------------------------------------------------- */
    const cardGroups = document.querySelectorAll('.grid-cards, .row');
    cardGroups.forEach(function (group) {
        const cards = group.querySelectorAll('.card');
        if (!cards.length) return;

        gsap.from(cards, {
            scrollTrigger: {
                trigger: group,
                start: 'top 85%',
                toggleActions: 'play none none none'
            },
            y: 60,
            opacity: 0,
            duration: 0.6,
            stagger: 0.1,
            ease: 'power3.out'
        });
    });

    /* ----------------------------------------------------------
       5. SECTION HEADINGS — Reveal with animated underline
    ---------------------------------------------------------- */
    document.querySelectorAll('section h2, .container h2').forEach(function (heading) {
        // Animate the h2::after pseudo-element width via a wrapper trick
        const parent = heading.parentElement;
        if (!parent) return;

        gsap.from(heading, {
            scrollTrigger: {
                trigger: heading,
                start: 'top 88%',
                toggleActions: 'play none none none'
            },
            x: -30,
            opacity: 0,
            duration: 0.7,
            ease: 'power2.out'
        });
    });

    /* ----------------------------------------------------------
       6. STAT COUNTERS (numbers on homepage)
    ---------------------------------------------------------- */
    document.querySelectorAll('h3.fw-bold, .stat-number').forEach(function (el) {
        const text   = el.textContent.trim();
        const match  = text.match(/[\d,]+/);
        if (!match) return;

        const numStr = match[0].replace(/,/g, '');
        const finalNum = parseInt(numStr);
        if (isNaN(finalNum)) return;

        const prefix = text.slice(0, text.indexOf(match[0]));
        const suffix = text.slice(text.indexOf(match[0]) + match[0].length);

        ScrollTrigger.create({
            trigger: el,
            start: 'top 90%',
            once: true,
            onEnter: function () {
                gsap.to({ val: 0 }, {
                    val: finalNum,
                    duration: 2,
                    ease: 'power2.out',
                    onUpdate: function () {
                        el.textContent = prefix + Math.round(this.targets()[0].val).toLocaleString() + suffix;
                    }
                });
            }
        });
    });

    /* ----------------------------------------------------------
       7. HOW IT WORKS STEPS — Cascade from top
    ---------------------------------------------------------- */
    const steps = document.querySelectorAll('.col-md-3.text-center');
    if (steps.length) {
        gsap.from(steps, {
            scrollTrigger: {
                trigger: steps[0].closest('section') || steps[0].parentElement,
                start: 'top 80%'
            },
            y: 50,
            opacity: 0,
            stagger: 0.18,
            duration: 0.7,
            ease: 'back.out(1.2)'
        });
    }

    /* ----------------------------------------------------------
       8. DASHBOARD SIDEBAR — Slide from left
    ---------------------------------------------------------- */
    const sidebar = document.querySelector('.dashboard-sidebar-wrapper');
    if (sidebar) {
        gsap.from(sidebar, {
            x: -50,
            opacity: 0,
            duration: 0.8,
            delay: 0.3,
            ease: 'power3.out'
        });
    }

    /* ----------------------------------------------------------
       9. DASHBOARD CONTENT AREA — Slide from right
    ---------------------------------------------------------- */
    const dashContent = document.querySelector('.dashboard-content');
    if (dashContent) {
        gsap.from(dashContent, {
            x: 40,
            opacity: 0,
            duration: 0.8,
            delay: 0.5,
            ease: 'power3.out'
        });
    }

    /* ----------------------------------------------------------
       10. FORM CARDS — Scale up + fade in
    ---------------------------------------------------------- */
    const formCards = document.querySelectorAll('.form-card');
    if (formCards.length) {
        gsap.from(formCards, {
            scale: 0.93,
            opacity: 0,
            duration: 0.7,
            stagger: 0.1,
            delay: 0.4,
            ease: 'back.out(1.4)'
        });
    }

    /* ----------------------------------------------------------
       11. ALERTS / SUCCESS MESSAGES — Bounce in from top
    ---------------------------------------------------------- */
    const alerts = document.querySelectorAll('.alert');
    if (alerts.length) {
        gsap.from(alerts, {
            y: -20,
            opacity: 0,
            duration: 0.5,
            stagger: 0.1,
            ease: 'back.out(2)'
        });
    }

    /* ----------------------------------------------------------
       12. FOOTER COLUMNS — Staggered fade-up on scroll
    ---------------------------------------------------------- */
    const footerCols = document.querySelectorAll('.footer-col, .footer .footer-container > div');
    if (footerCols.length) {
        gsap.from(footerCols, {
            scrollTrigger: {
                trigger: document.querySelector('.footer'),
                start: 'top 90%'
            },
            y: 40,
            opacity: 0,
            stagger: 0.12,
            duration: 0.6,
            ease: 'power2.out'
        });
    }

    /* ----------------------------------------------------------
       13. TRUST / FEATURE BOXES — Slide alternate left & right
    ---------------------------------------------------------- */
    document.querySelectorAll('.col-md-6.mb-4').forEach(function (box, i) {
        const dir = i % 2 === 0 ? -40 : 40;
        gsap.from(box, {
            scrollTrigger: {
                trigger: box,
                start: 'top 88%',
                toggleActions: 'play none none none'
            },
            x: dir,
            opacity: 0,
            duration: 0.65,
            ease: 'power2.out'
        });
    });

    /* ----------------------------------------------------------
       14. SUCCESS STORY CARDS — 3D flip reveal
    ---------------------------------------------------------- */
    document.querySelectorAll('.grid-cards .card').forEach(function (card, i) {
        gsap.from(card, {
            scrollTrigger: {
                trigger: card,
                start: 'top 90%',
                toggleActions: 'play none none none'
            },
            rotationY: 8,
            z: -80,
            opacity: 0,
            duration: 0.7,
            delay: i * 0.05,
            ease: 'power3.out',
            transformPerspective: 800
        });
    });

    /* ----------------------------------------------------------
       15. CARD MAGNETIC HOVER EFFECT
    ---------------------------------------------------------- */
    document.querySelectorAll('.card').forEach(function (card) {
        card.addEventListener('mousemove', function (e) {
            const rect   = card.getBoundingClientRect();
            const xRel   = ((e.clientX - rect.left) / rect.width  - 0.5) * 10;
            const yRel   = ((e.clientY - rect.top)  / rect.height - 0.5) * 10;
            gsap.to(card, {
                rotationY: xRel,
                rotationX: -yRel,
                transformPerspective: 600,
                ease: 'power1.out',
                duration: 0.3
            });
        });

        card.addEventListener('mouseleave', function () {
            gsap.to(card, {
                rotationY: 0,
                rotationX: 0,
                duration: 0.5,
                ease: 'elastic.out(1, 0.5)'
            });
        });
    });

    /* ----------------------------------------------------------
       16. BUTTON MAGNETIC PULSE ON HOVER
    ---------------------------------------------------------- */
    document.querySelectorAll('.btn').forEach(function (btn) {
        btn.addEventListener('mouseenter', function () {
            gsap.to(btn, { scale: 1.06, duration: 0.25, ease: 'power2.out' });
        });
        btn.addEventListener('mouseleave', function () {
            gsap.to(btn, { scale: 1, duration: 0.4, ease: 'elastic.out(1, 0.5)' });
        });
    });

    /* ----------------------------------------------------------
       17. LINK HOVER — Subtle underline scale
    ---------------------------------------------------------- */
    // Removed blocking curtain exit as requested by user.

})();
