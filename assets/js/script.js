/* ============================================================
   assets/js/script.js — Global JavaScript for Iyer Matrimony
   Features:
   1. Mobile menu toggle
   2. FAQ accordion (animated show/hide)
   3. Bootstrap-style collapse accordion (for index.php FAQ)
   4. Smooth scroll-reveal animations (fade/slide-in on scroll)
   5. Back-to-top button
   6. Active nav link highlighting
   7. Scroll-aware navbar shadow
   ============================================================ */

document.addEventListener('DOMContentLoaded', function () {

    /* ----------------------------------------------------------
       1. MOBILE MENU TOGGLE
    ---------------------------------------------------------- */
    const mobileBtn = document.querySelector('.mobile-menu-btn');
    const navLinks  = document.querySelector('.nav-links');
    if (mobileBtn && navLinks) {
        mobileBtn.addEventListener('click', function () {
            navLinks.classList.toggle('active');
        });
        // Close menu on outside click
        document.addEventListener('click', function (e) {
            if (!mobileBtn.contains(e.target) && !navLinks.contains(e.target)) {
                navLinks.classList.remove('active');
            }
        });
    }

    /* ----------------------------------------------------------
       2. INLINE FAQ (faq.php style — .faq-question / .faq-answer)
    ---------------------------------------------------------- */
    document.querySelectorAll('.faq-question').forEach(function (question) {
        question.addEventListener('click', function () {
            const answer = this.nextElementSibling;
            const icon   = this.querySelector('.icon');
            const parent = this.closest('.faq-item');
            const isOpen = answer.style.maxHeight && answer.style.maxHeight !== '0px';

            // Close all other open answers first
            document.querySelectorAll('.faq-answer').forEach(function (a) {
                a.style.maxHeight = '0px';
                a.style.opacity   = '0';
                a.style.paddingTop = '0';
            });
            document.querySelectorAll('.faq-question .icon').forEach(function (ic) {
                ic.textContent = '+';
            });
            document.querySelectorAll('.faq-item').forEach(function (fi) {
                fi.classList.remove('faq-open');
            });

            if (!isOpen) {
                answer.style.maxHeight = answer.scrollHeight + 'px';
                answer.style.opacity   = '1';
                answer.style.paddingTop = '12px';
                if (icon) icon.textContent = '−';
                if (parent) parent.classList.add('faq-open');
            }
        });
    });

    /* ----------------------------------------------------------
       3. BOOTSTRAP-STYLE COLLAPSE (index.php FAQ accordion)
         e.g. data-toggle="collapse" data-target="#collapseOne"
    ---------------------------------------------------------- */
    document.querySelectorAll('[data-toggle="collapse"]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const targetSel  = this.getAttribute('data-target') || this.getAttribute('data-bs-target');
            const parentSel  = this.getAttribute('data-parent') || this.getAttribute('data-bs-parent');
            const target     = document.querySelector(targetSel);
            if (!target) return;

            const isOpen = target.classList.contains('show');

            // Close siblings if accordion parent specified
            if (parentSel) {
                const parentEl = document.querySelector(parentSel);
                if (parentEl) {
                    parentEl.querySelectorAll('.collapse.show').forEach(function (el) {
                        el.style.maxHeight = '0px';
                        el.style.opacity   = '0';
                        el.classList.remove('show');
                    });
                    parentEl.querySelectorAll('[data-toggle="collapse"], [data-bs-toggle="collapse"]').forEach(function (b) {
                        b.classList.add('collapsed');
                    });
                }
            }

            if (!isOpen) {
                target.style.maxHeight = target.scrollHeight + 'px';
                target.style.opacity   = '1';
                target.classList.add('show');
                this.classList.remove('collapsed');
            }
        });
    });

    /* ----------------------------------------------------------
       4. SCROLL-REVEAL ANIMATIONS
         Add  data-animate="fade-up | fade-in | slide-left | slide-right"
         to any element, OR we auto-tag common elements below.
    ---------------------------------------------------------- */
    // Auto-tag elements that should animate
    const autoAnimateSelectors = [
        '.card',
        '.form-card',
        '.hero h1',
        '.hero p',
        '.hero .btn',
        'section h2',
        'section h3',
        '.stat-box',
        '.feature-box',
        '.footer-col'
    ];

    autoAnimateSelectors.forEach(function (sel) {
        document.querySelectorAll(sel).forEach(function (el, i) {
            if (!el.hasAttribute('data-animate')) {
                // Alternate directions for visual variety
                const anims = ['fade-up', 'fade-in', 'fade-up', 'slide-left'];
                el.setAttribute('data-animate', anims[i % anims.length]);
                el.setAttribute('data-delay', Math.min(i * 80, 600) + 'ms');
            }
        });
    });

    // Apply initial hidden state for animated elements
    document.querySelectorAll('[data-animate]').forEach(function (el) {
        el.classList.add('anim-hidden');
        const delay = el.getAttribute('data-delay') || '0ms';
        el.style.transitionDelay = delay;
    });

    // IntersectionObserver to trigger animations when visible
    if ('IntersectionObserver' in window) {
        const observer = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    const el   = entry.target;
                    const anim = el.getAttribute('data-animate');
                    el.classList.remove('anim-hidden');
                    el.classList.add('anim-visible', 'anim-' + anim);
                    observer.unobserve(el);
                }
            });
        }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });

        document.querySelectorAll('[data-animate]').forEach(function (el) {
            observer.observe(el);
        });
    } else {
        // Fallback: just show everything
        document.querySelectorAll('[data-animate]').forEach(function (el) {
            el.classList.remove('anim-hidden');
        });
    }

    /* ----------------------------------------------------------
       5. BACK TO TOP BUTTON (injects automatically)
    ---------------------------------------------------------- */
    const backToTop = document.createElement('button');
    backToTop.innerHTML = '<i class="fas fa-chevron-up"></i>';
    backToTop.id = 'back-to-top';
    backToTop.title = 'Back to top';
    backToTop.style.cssText = `
        position: fixed;
        bottom: 30px;
        right: 30px;
        width: 45px;
        height: 45px;
        background: var(--primary, #8B0000);
        color: white;
        border: none;
        border-radius: 50%;
        font-size: 1.1rem;
        cursor: pointer;
        box-shadow: 0 4px 12px rgba(0,0,0,0.25);
        display: none;
        align-items: center;
        justify-content: center;
        z-index: 9999;
        transition: all 0.3s ease;
        opacity: 0;
    `;
    document.body.appendChild(backToTop);

    window.addEventListener('scroll', function () {
        if (window.scrollY > 300) {
            backToTop.style.display = 'flex';
            setTimeout(() => backToTop.style.opacity = '1', 10);
        } else {
            backToTop.style.opacity = '0';
            setTimeout(() => backToTop.style.display = 'none', 300);
        }

        // Navbar shadow on scroll
        const navbar = document.querySelector('.navbar');
        if (navbar) {
            navbar.style.boxShadow = window.scrollY > 20
                ? '0 4px 20px rgba(0,0,0,0.15)'
                : '0 2px 4px rgba(0,0,0,0.05)';
        }
    });

    backToTop.addEventListener('click', function () {
        window.scrollTo({ top: 0, behavior: 'smooth' });
    });
    backToTop.addEventListener('mouseenter', function () {
        this.style.transform = 'translateY(-4px) scale(1.1)';
    });
    backToTop.addEventListener('mouseleave', function () {
        this.style.transform = 'translateY(0) scale(1)';
    });

    /* ----------------------------------------------------------
       6. ACTIVE NAV LINK HIGHLIGHTING
    ---------------------------------------------------------- */
    const currentPage = window.location.pathname.split('/').pop() || 'index.php';
    document.querySelectorAll('.nav-links a').forEach(function (link) {
        const href = link.getAttribute('href');
        if (href && href === currentPage) {
            link.style.color = 'var(--primary, #8B0000)';
            link.style.fontWeight = '700';
        }
    });

    /* ----------------------------------------------------------
       7. CARD HOVER RIPPLE EFFECT
    ---------------------------------------------------------- */
    document.querySelectorAll('.card').forEach(function (card) {
        card.addEventListener('mouseenter', function () {
            this.style.transition = 'transform 0.3s cubic-bezier(0.4,0,0.2,1), box-shadow 0.3s ease';
        });
    });

    /* ----------------------------------------------------------
       8. SMOOTH FORM FIELD FOCUS ANIMATIONS
    ---------------------------------------------------------- */
    document.querySelectorAll('.form-control, .form-select, input, textarea, select').forEach(function (field) {
        field.addEventListener('focus', function () {
            this.style.transition = 'border-color 0.2s, box-shadow 0.2s, transform 0.2s';
            this.style.transform = 'scale(1.01)';
        });
        field.addEventListener('blur', function () {
            this.style.transform = 'scale(1)';
        });
    });

});