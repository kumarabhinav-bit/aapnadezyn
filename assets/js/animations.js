/* ============================================================
   AAPNA DEZYN — ADVANCED ANIMATIONS JS  (v2 - fixed cursor)
   ============================================================ */

(function () {
    'use strict';

    // Custom cursor disabled — using normal system cursor
    function initCursor() { return; }


    // ── 2. Page Loader ─────────────────────────────────────────
    function initLoader() {
        var loader = document.createElement('div');
        loader.id = 'page-loader';
        loader.innerHTML =
            '<div class="loader-logo">AapnaDezyn</div>' +
            '<div class="loader-bar"><div class="loader-bar-fill"></div></div>';
        document.body.prepend(loader);

        window.addEventListener('load', function() {
            setTimeout(function() {
                loader.classList.add('hidden');
                setTimeout(function() {
                    if (loader.parentNode) loader.parentNode.removeChild(loader);
                }, 700);
            }, 900);
        });
    }

    // ── 3. Scroll Progress Bar ─────────────────────────────────
    function initScrollProgress() {
        var bar = document.createElement('div');
        bar.id = 'scroll-progress';
        document.body.prepend(bar);

        window.addEventListener('scroll', function() {
            var scrolled = window.scrollY;
            var total = document.documentElement.scrollHeight - window.innerHeight;
            bar.style.width = (total > 0 ? (scrolled / total) * 100 : 0) + '%';
        }, { passive: true });
    }

    // ── 4. Animated Particle Canvas ───────────────────────────
    function initParticles() {
        var canvas = document.createElement('canvas');
        canvas.id = 'particles-canvas';
        document.body.prepend(canvas);

        var ctx = canvas.getContext('2d');
        var W, H, particles = [];

        function resize() {
            W = canvas.width  = window.innerWidth;
            H = canvas.height = window.innerHeight;
        }
        resize();
        window.addEventListener('resize', resize, { passive: true });

        var COLORS = ['rgba(113,42,226,', 'rgba(79,70,229,', 'rgba(236,72,153,', 'rgba(99,102,241,'];

        function mkParticle() {
            var color = COLORS[Math.floor(Math.random() * COLORS.length)];
            return {
                x: Math.random() * W,
                y: Math.random() * H,
                r: Math.random() * 2 + 0.5,
                opacity: Math.random() * 0.4 + 0.1,
                dx: (Math.random() - 0.5) * 0.3,
                dy: -(Math.random() * 0.4 + 0.1),
                color: color
            };
        }

        for (var i = 0; i < 60; i++) particles.push(mkParticle());

        function draw() {
            ctx.clearRect(0, 0, W, H);
            for (var j = 0; j < particles.length; j++) {
                var p = particles[j];
                ctx.beginPath();
                ctx.arc(p.x, p.y, p.r, 0, Math.PI * 2);
                ctx.fillStyle = p.color + p.opacity + ')';
                ctx.fill();
                p.x += p.dx;
                p.y += p.dy;
                p.opacity -= 0.0008;
                if (p.y < -10 || p.opacity <= 0) {
                    particles[j] = mkParticle();
                    particles[j].y = H + 10;
                }
            }
            requestAnimationFrame(draw);
        }
        draw();
    }

    // ── 5. Scroll Reveal ──────────────────────────────────────
    function initScrollReveal() {
        if (!('IntersectionObserver' in window)) {
            console.warn('IntersectionObserver not supported. Disabling reveal animations.');
            document.body.classList.remove('animations-enabled');
            return;
        }
        try {
            var io = new IntersectionObserver(function(entries) {
                entries.forEach(function(e) {
                    if (e.isIntersecting) {
                        e.target.classList.add('active');
                        io.unobserve(e.target);
                    }
                });
            }, { threshold: 0.01, rootMargin: '0px 0px -10px 0px' });

            document.querySelectorAll('.reveal, .reveal-left, .reveal-right, .reveal-scale').forEach(function(el) {
                io.observe(el);
            });

            // Staggered card reveal
            var cardIo = new IntersectionObserver(function(entries) {
                entries.forEach(function(e) {
                    if (e.isIntersecting) {
                        e.target.classList.add('active');
                        cardIo.unobserve(e.target);
                    }
                });
            }, { threshold: 0.01, rootMargin: '0px 0px -10px 0px' });

            var cards = document.querySelectorAll('.service-card, .glass-card');
            cards.forEach(function(el, i) {
                el.style.transitionDelay = (i % 4) * 0.08 + 's';
                cardIo.observe(el);
            });
        } catch(err) {
            console.error('Error in ScrollReveal initialization. Disabling animations.', err);
            document.body.classList.remove('animations-enabled');
        }
    }

    // ── 6. 3D Tilt Effect ────────────────────────────────────
    function initTilt() {
        document.querySelectorAll('.service-card').forEach(function(card) {
            card.addEventListener('mousemove', function(e) {
                var r    = card.getBoundingClientRect();
                var x    = e.clientX - r.left - r.width  / 2;
                var y    = e.clientY - r.top  - r.height / 2;
                var rotX = -(y / r.height) * 10;
                var rotY =  (x / r.width)  * 10;
                card.style.transform = 'perspective(800px) rotateX(' + rotX + 'deg) rotateY(' + rotY + 'deg) translateY(-8px)';
            });
            card.addEventListener('mouseleave', function() {
                card.style.transition = 'transform 0.5s cubic-bezier(0.2,0.8,0.2,1)';
                card.style.transform  = 'perspective(800px) rotateX(0) rotateY(0) translateY(0)';
                setTimeout(function() { card.style.transition = ''; }, 500);
            });
        });
    }

    // ── 7. Spotlight Effect ──────────────────────────────────
    function initSpotlight() {
        document.querySelectorAll('.service-card').forEach(function(card) {
            card.classList.add('spotlight-card');
            card.addEventListener('mousemove', function(e) {
                var r = card.getBoundingClientRect();
                card.style.setProperty('--x', (e.clientX - r.left) + 'px');
                card.style.setProperty('--y', (e.clientY - r.top)  + 'px');
            });
        });
    }

    // ── 8. Magnetic Buttons ──────────────────────────────────
    function initMagneticBtns() {
        document.querySelectorAll('.btn').forEach(function(btn) {
            btn.addEventListener('mousemove', function(e) {
                var r = btn.getBoundingClientRect();
                var x = e.clientX - r.left - r.width  / 2;
                var y = e.clientY - r.top  - r.height / 2;
                btn.style.transform = 'translate(' + (x * 0.18) + 'px, ' + (y * 0.18) + 'px) scale(1.04)';
            });
            btn.addEventListener('mouseleave', function() {
                btn.style.transform = 'translate(0, 0) scale(1)';
            });
        });
    }

    // ── 9. Typewriter on Hero H1 ─────────────────────────────
    function initTypewriter() {
        var h1 = document.querySelector('.hero h1');
        if (!h1) return;
        var text = h1.textContent.trim();
        h1.textContent = '';
        var cursor = document.createElement('span');
        cursor.className = 'typewriter-cursor';
        h1.appendChild(cursor);
        var i = 0;
        function type() {
            if (i < text.length) {
                h1.insertBefore(document.createTextNode(text[i]), cursor);
                i++;
                setTimeout(type, 40 + Math.random() * 20);
            }
        }
        setTimeout(type, 1000);
    }

    // ── 10. Scroll-to-Top Button ─────────────────────────────
    function initScrollTop() {
        var btn = document.createElement('button');
        btn.id = 'scroll-top-btn';
        btn.innerHTML = '<i class="fas fa-arrow-up"></i>';
        btn.setAttribute('aria-label', 'Scroll to top');
        document.body.appendChild(btn);

        window.addEventListener('scroll', function() {
            btn.classList.toggle('visible', window.scrollY > 400);
        }, { passive: true });

        btn.addEventListener('click', function() {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    }

    // ── 11. Eased Number Counter ─────────────────────────────
    function initCounters() {
        var counters = document.querySelectorAll('.counter');
        if (!counters.length) return;

        var io = new IntersectionObserver(function(entries) {
            entries.forEach(function(entry) {
                if (!entry.isIntersecting) return;
                var el     = entry.target;
                var target = +el.getAttribute('data-target');
                var dur    = 1800;
                var start  = performance.now();

                function ease(t) { return t < 0.5 ? 4*t*t*t : 1 - Math.pow(-2*t+2, 3)/2; }

                function update(now) {
                    var t = Math.min((now - start) / dur, 1);
                    el.textContent = Math.round(ease(t) * target);
                    if (t < 1) requestAnimationFrame(update);
                    else el.textContent = target;
                }
                requestAnimationFrame(update);
                io.unobserve(el);
            });
        }, { threshold: 0.5 });

        counters.forEach(function(c) { io.observe(c); });
    }

    // ── 12. Active Nav Highlight ─────────────────────────────
    function initNavHighlight() {
        var path = window.location.pathname.split('/').pop() || 'index.php';
        document.querySelectorAll('.nav-links a').forEach(function(a) {
            var href = a.getAttribute('href');
            if (href === path || (path === '' && href === 'index.php')) {
                a.style.color = 'var(--accent)';
                a.style.fontWeight = '700';
            }
            a.classList.add('hover-underline');
        });
    }

    // ── 13. Smooth Anchor Scroll ─────────────────────────────
    function initAnchorScroll() {
        document.querySelectorAll('a[href^="#"]').forEach(function(a) {
            a.addEventListener('click', function(e) {
                var target = document.querySelector(a.getAttribute('href'));
                if (target) {
                    e.preventDefault();
                    target.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }
            });
        });
    }

    // ── 14. Header Shrink on Scroll ──────────────────────────
    function initHeaderShrink() {
        var header = document.querySelector('header');
        if (!header) return;
        window.addEventListener('scroll', function() {
            if (window.scrollY > 60) {
                header.style.boxShadow = '0 4px 30px rgba(var(--accent-rgb), 0.12)';
            } else {
                header.style.boxShadow = '0 1px 30px rgba(var(--accent-rgb), 0.05)';
            }
        }, { passive: true });
    }

    // ── Init ─────────────────────────────────────────────────
    // Cursor runs immediately (before DOM ready) for fastest response
    if (document.body) {
        initCursor();
    } else {
        document.addEventListener('DOMContentLoaded', initCursor);
    }

    document.addEventListener('DOMContentLoaded', function() {
        try { initLoader(); } catch(e) { console.error("Loader failed", e); }
        try { initScrollProgress(); } catch(e) { console.error("Scroll progress failed", e); }
        try { initParticles(); } catch(e) { console.error("Particles failed", e); }
        try { initScrollReveal(); } catch(e) { console.error("Scroll reveal failed", e); }
        try { initTilt(); } catch(e) { console.error("Tilt failed", e); }
        try { initSpotlight(); } catch(e) { console.error("Spotlight failed", e); }
        try { initMagneticBtns(); } catch(e) { console.error("Magnetic Btns failed", e); }
        try { initTypewriter(); } catch(e) { console.error("Typewriter failed", e); }
        try { initScrollTop(); } catch(e) { console.error("ScrollTop failed", e); }
        try { initCounters(); } catch(e) { console.error("Counters failed", e); }
        try { initNavHighlight(); } catch(e) { console.error("NavHighlight failed", e); }
        try { initAnchorScroll(); } catch(e) { console.error("AnchorScroll failed", e); }
        try { initHeaderShrink(); } catch(e) { console.error("HeaderShrink failed", e); }
        window.animationsInitialized = true;
    });

})();
