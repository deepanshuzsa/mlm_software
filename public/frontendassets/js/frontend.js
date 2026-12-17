document.addEventListener('DOMContentLoaded', () => {
    const body = document.body;
    const header = document.querySelector('[data-site-header]') || document.querySelector('.topbar');
    const menuButton = document.querySelector('[data-menu-button]');
    const mobileMenu = document.querySelector('[data-mobile-menu]');
    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    // 1. Mobile Navigation Drawer
    const navShell = document.querySelector('.nav-shell');
    const closeMobileMenu = () => {
        if (!menuButton || !mobileMenu) return;
        mobileMenu.classList.remove('is-open');
        mobileMenu.setAttribute('aria-hidden', 'true');
        navShell?.classList.remove('is-menu-open');
        menuButton.classList.remove('is-open');
        menuButton.setAttribute('aria-expanded', 'false');
        body.classList.remove('menu-open');
    };

    if (menuButton && mobileMenu) {
        menuButton.addEventListener('click', () => {
            const isOpen = mobileMenu.classList.toggle('is-open');
            mobileMenu.setAttribute('aria-hidden', String(!isOpen));
            navShell?.classList.toggle('is-menu-open', isOpen);
            menuButton.classList.toggle('is-open', isOpen);
            menuButton.setAttribute('aria-expanded', String(isOpen));
            body.classList.toggle('menu-open', isOpen);
        });

        mobileMenu.querySelectorAll('a').forEach((link) => {
            link.addEventListener('click', closeMobileMenu);
        });

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape') {
                closeMobileMenu();
            }
        });
    }

    // 2. Sticky Header State
    const syncHeaderState = () => {
        if (!header) return;
        header.classList.toggle('is-scrolled', window.scrollY > 16);
    };
    syncHeaderState();
    window.addEventListener('scroll', syncHeaderState, { passive: true });

    // Active nav state
    const currentPath = window.location.pathname.replace(/\/$/, '') || '/';
    document.querySelectorAll('[data-nav-link]').forEach((link) => {
        try {
            const href = new URL(link.getAttribute('href'), window.location.origin);
            const linkPath = href.pathname.replace(/\/$/, '') || '/';
            if (linkPath === currentPath && !href.hash) {
                link.classList.add('active');
            }
        } catch (err) {
            // ignore non-standard href
        }
    });

    // 3. Lenis Smooth Scroll + GSAP Motion
    let lenisInstance = null;
    if (!reduceMotion && typeof window.Lenis === 'function') {
        try {
            lenisInstance = new window.Lenis({
                duration: 1.05,
                smoothWheel: true,
                wheelMultiplier: 0.95
            });
            const raf = (time) => {
                lenisInstance.raf(time);
                requestAnimationFrame(raf);
            };
            requestAnimationFrame(raf);
        } catch (err) {
            lenisInstance = null;
        }
    }

    // Smooth in-page anchor scrolling
    document.querySelectorAll('a[href^="#"]').forEach((anchor) => {
        anchor.addEventListener('click', (event) => {
            const targetId = anchor.getAttribute('href');
            if (!targetId || targetId === '#' || anchor.hasAttribute('data-demo-open')) return;
            const targetEl = document.querySelector(targetId);
            if (!targetEl) return;
            event.preventDefault();
            if (lenisInstance) {
                lenisInstance.scrollTo(targetEl, { offset: -92 });
            } else {
                targetEl.scrollIntoView({ behavior: reduceMotion ? 'auto' : 'smooth' });
            }
        });
    });

    // 4. Reveal Animations (GSAP ScrollTrigger + IntersectionObserver + scroll sweep safety)
    const revealItems = Array.from(document.querySelectorAll('.reveal'));
    const revealVisible = () => {
        const thresholdY = window.innerHeight * 0.98;
        revealItems.forEach((el) => {
            if (el.classList.contains('in-view')) return;
            const rect = el.getBoundingClientRect();
            if (rect.top <= thresholdY) {
                el.classList.add('in-view');
            }
        });
    };

    if (reduceMotion) {
        revealItems.forEach((el) => el.classList.add('in-view'));
    } else {
        if ('IntersectionObserver' in window) {
            const revealObserver = new IntersectionObserver((entries) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting || entry.boundingClientRect.top <= window.innerHeight * 0.98) {
                        entry.target.classList.add('in-view');
                        revealObserver.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.04, rootMargin: '0px 0px -2% 0px' });
            revealItems.forEach((el) => revealObserver.observe(el));
        }

        if (typeof window.gsap !== 'undefined' && typeof window.ScrollTrigger !== 'undefined') {
            try {
                window.gsap.registerPlugin(window.ScrollTrigger);
                revealItems.forEach((el) => {
                    window.ScrollTrigger.create({
                        trigger: el,
                        start: 'top 95%',
                        once: true,
                        onEnter: () => el.classList.add('in-view'),
                        onEnterBack: () => el.classList.add('in-view')
                    });
                });
                if (lenisInstance) {
                    lenisInstance.on('scroll', () => {
                        window.ScrollTrigger.update();
                        revealVisible();
                    });
                }
            } catch (err) {
                revealItems.forEach((el) => el.classList.add('in-view'));
            }
        }

        window.addEventListener('scroll', revealVisible, { passive: true });
        window.setTimeout(revealVisible, 60);
    }

    // 5. Shared Spring-Physics Controller for Hero & Footer Interactive Mouse Spheres
    const initMouseOrbZone = (zone) => {
        if (!zone) return;
        const layers = zone.querySelectorAll('[data-tilt-layer]');
        const mouseBalls = Array.from(zone.querySelectorAll('[data-mouse-ball]'));
        if (!layers.length && !mouseBalls.length) return;

        let targetX = 0;
        let targetY = 0;
        let currentX = 0;
        let currentY = 0;
        let zoneVisible = true;

        zone.addEventListener('mousemove', (event) => {
            const rect = zone.getBoundingClientRect();
            targetX = ((event.clientX - rect.left) / rect.width - 0.5) * 2;
            targetY = ((event.clientY - rect.top) / rect.height - 0.5) * 2;
        }, { passive: true });

        zone.addEventListener('mouseleave', () => {
            targetX = 0;
            targetY = 0;
        });

        if ('IntersectionObserver' in window) {
            const zoneObserver = new IntersectionObserver((entries) => {
                zoneVisible = entries.some((entry) => entry.isIntersecting);
            }, { threshold: 0.05 });
            zoneObserver.observe(zone);
        }

        const tickZoneMotion = (now) => {
            if (zoneVisible) {
                currentX += (targetX - currentX) * 0.075;
                currentY += (targetY - currentY) * 0.075;

                layers.forEach((layer) => {
                    const depth = Number(layer.dataset.tiltLayer || 12) * 0.65;
                    const tx = currentX * depth;
                    const ty = currentY * depth;
                    if (layer.classList.contains('hero-pedestal-wrap') || layer.classList.contains('inner-stage-pedestal-wrap')) {
                        layer.style.transform = `translate3d(calc(-50% + ${tx.toFixed(2)}px), ${ty.toFixed(2)}px, 0)`;
                    } else {
                        layer.style.transform = `translate3d(${tx.toFixed(2)}px, ${ty.toFixed(2)}px, 0)`;
                    }
                });

                mouseBalls.forEach((ball) => {
                    const factor = Number(ball.dataset.mouseBall || 24);
                    const phase = Number(ball.dataset.ballFloat || 0);
                    const floatX = Math.sin(now * 0.0012 + phase) * 4;
                    const floatY = Math.cos(now * 0.0015 + phase) * 7;
                    const bx = currentX * factor + floatX;
                    const by = currentY * factor + floatY;
                    ball.style.transform = `translate3d(${bx.toFixed(2)}px, ${by.toFixed(2)}px, 0)`;
                });
            }
            requestAnimationFrame(tickZoneMotion);
        };
        requestAnimationFrame(tickZoneMotion);
    };

    if (!reduceMotion && window.matchMedia('(pointer: fine)').matches) {
        const zones = new Set([
            ...document.querySelectorAll('[data-hero-mouse-zone]'),
            ...document.querySelectorAll('[data-mouse-zone]'),
            ...document.querySelectorAll('[data-footer-mouse-zone]'),
        ]);
        zones.forEach((zone) => initMouseOrbZone(zone));

        // Interactive 3D perspective cursor tilt for Bento artwork & 3D stage renders
        const tiltCards = document.querySelectorAll('.sol-glass-card, .sol-ref-section, .eco-ref-stage, .hero-stage-3d, .about-building-stage, .inner-hero-stage');
        tiltCards.forEach((card) => {
            card.addEventListener('mousemove', (event) => {
                const rect = card.getBoundingClientRect();
                if (!rect.width || !rect.height) return;
                const nx = ((event.clientX - rect.left) / rect.width - 0.5) * 2;
                const ny = ((event.clientY - rect.top) / rect.height - 0.5) * 2;
                card.style.setProperty('--rx', `${(-ny * 6).toFixed(2)}deg`);
                card.style.setProperty('--ry', `${(nx * 7).toFixed(2)}deg`);
            }, { passive: true });

            card.addEventListener('mouseleave', () => {
                card.style.setProperty('--rx', '0deg');
                card.style.setProperty('--ry', '0deg');
            });
        });
    }

    // 5b. Subtle Hero Floating Particles (All Hero Canvases)
    const particleCanvases = document.querySelectorAll('[data-hero-particles]');
    if (particleCanvases.length && !reduceMotion) {
        const palette = [
            'rgba(8, 123, 255, 0.34)',
            'rgba(22, 73, 232, 0.28)',
            'rgba(114, 0, 232, 0.26)',
            'rgba(255, 255, 255, 0.72)'
        ];

        particleCanvases.forEach((particleCanvas) => {
            const ctx = particleCanvas.getContext('2d');
            if (!ctx) return;
            let width = 0;
            let height = 0;
            let isVisible = true;

            const resizeCanvas = () => {
                const rect = particleCanvas.getBoundingClientRect();
                const dpr = Math.min(window.devicePixelRatio || 1, 2);
                width = Math.max(1, rect.width);
                height = Math.max(1, rect.height);
                particleCanvas.width = Math.round(width * dpr);
                particleCanvas.height = Math.round(height * dpr);
                ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
            };
            resizeCanvas();
            window.addEventListener('resize', resizeCanvas, { passive: true });

            const particles = Array.from({ length: 18 }, (_, i) => ({
                x: Math.random() * width,
                y: Math.random() * height,
                r: 1.5 + (i % 3) * 1.1,
                vx: (Math.random() - 0.5) * 0.18,
                vy: -0.08 - Math.random() * 0.16,
                color: palette[i % palette.length],
                phase: Math.random() * Math.PI * 2
            }));

            const tickParticles = (t) => {
                if (isVisible) {
                    ctx.clearRect(0, 0, width, height);
                    for (const p of particles) {
                        p.x += p.vx + Math.sin(t * 0.0005 + p.phase) * 0.08;
                        p.y += p.vy;
                        if (p.y < -10) p.y = height + 10;
                        if (p.x < -10) p.x = width + 10;
                        if (p.x > width + 10) p.x = -10;
                        ctx.beginPath();
                        ctx.arc(p.x, p.y, p.r, 0, Math.PI * 2);
                        ctx.fillStyle = p.color;
                        ctx.fill();
                    }
                }
                requestAnimationFrame(tickParticles);
            };

            if ('IntersectionObserver' in window) {
                const pObserver = new IntersectionObserver((entries) => {
                    isVisible = entries.some((e) => e.isIntersecting);
                }, { threshold: 0.05 });
                pObserver.observe(particleCanvas);
            }
            requestAnimationFrame(tickParticles);
        });
    }

    // 6. Signature AI Ecosystem Interactivity
    const ecoStage = document.querySelector('[data-ai-ecosystem]');
    if (ecoStage) {
        const ecoNodes = ecoStage.querySelectorAll('[data-eco-node]');
        const ecoBeams = ecoStage.querySelectorAll('[data-beam]');
        const ecoReadout = ecoStage.querySelector('[data-eco-readout]');

        const highlightNode = (key, label) => {
            ecoNodes.forEach((n) => n.classList.toggle('is-active', n.dataset.ecoNode === key));
            ecoBeams.forEach((b) => b.classList.toggle('is-highlighted', b.dataset.beam === key));
            if (ecoReadout && label) {
                ecoReadout.textContent = label;
            }
        };

        ecoNodes.forEach((node) => {
            node.addEventListener('mouseenter', () => highlightNode(node.dataset.ecoNode, node.dataset.ecoLabel));
            node.addEventListener('click', () => highlightNode(node.dataset.ecoNode, node.dataset.ecoLabel));
        });

        ecoStage.addEventListener('mouseleave', () => {
            ecoNodes.forEach((n) => n.classList.remove('is-active'));
            ecoBeams.forEach((b) => b.classList.remove('is-highlighted'));
            if (ecoReadout) {
                ecoReadout.textContent = '7 Modules Active';
            }
        });
    }

    // 7. AI Modules Category Tabs & Interactive Simulator Switcher
    const aiTabs = document.querySelector('[data-tabs="aiModules"]');
    if (aiTabs) {
        const tabButtons = aiTabs.querySelectorAll('.ai-tab-btn');
        const moduleCards = document.querySelectorAll('[data-module-card]');

        tabButtons.forEach((btn) => {
            btn.addEventListener('click', () => {
                const filterKey = btn.dataset.tab;
                tabButtons.forEach((item) => {
                    const active = item === btn;
                    item.classList.toggle('is-active', active);
                    item.setAttribute('aria-selected', String(active));
                });

                moduleCards.forEach((card) => {
                    const cat = card.dataset.moduleCategory || '';
                    const show = filterKey === 'all' || cat === filterKey;
                    card.hidden = !show;
                    card.style.display = show ? 'flex' : 'none';
                });
            });
        });
    }

    const simTriggers = document.querySelectorAll('[data-sim-trigger]');
    const simPanels = document.querySelectorAll('[data-sim-panel]');
    const simSwitchBtns = document.querySelectorAll('.sim-switch-btn');

    const activateSimulator = (key, scrollIntoView = false) => {
        simPanels.forEach((panel) => {
            const match = panel.dataset.simPanel === key;
            panel.classList.toggle('is-active', match);
            panel.hidden = !match;
        });

        simSwitchBtns.forEach((btn) => {
            const match = btn.dataset.simTrigger === key;
            btn.classList.toggle('is-active', match);
            if (btn.hasAttribute('aria-selected')) {
                btn.setAttribute('aria-selected', String(match));
            }
        });

        if (scrollIntoView) {
            const simBox = document.querySelector('.ai-simulation-panel');
            if (simBox) {
                if (lenisInstance) {
                    lenisInstance.scrollTo(simBox, { offset: -110 });
                } else {
                    simBox.scrollIntoView({ behavior: reduceMotion ? 'auto' : 'smooth', block: 'center' });
                }
            }
        }
    };

    simTriggers.forEach((trigger) => {
        trigger.addEventListener('click', () => {
            const isCardButton = trigger.classList.contains('btn-inline-sim');
            activateSimulator(trigger.dataset.simTrigger, isCardButton);
        });
    });

    // 8. Live Software Preview Console Tabs
    const consoleTabs = document.querySelectorAll('[data-console-tab]');
    const consolePanels = document.querySelectorAll('[data-console-panel]');
    if (consoleTabs.length) {
        consoleTabs.forEach((btn) => {
            btn.addEventListener('click', () => {
                const key = btn.dataset.consoleTab;
                consoleTabs.forEach((t) => {
                    const active = t === btn;
                    t.classList.toggle('is-active', active);
                    t.setAttribute('aria-selected', String(active));
                });
                consolePanels.forEach((panel) => {
                    const match = panel.dataset.consolePanel === key;
                    panel.classList.toggle('is-active', match);
                    panel.hidden = !match;
                });
            });
        });
    }

    // 9. Animated Counters
    const numberFormatter = new Intl.NumberFormat('en-US');
    const animateCount = (element) => {
        if (element.dataset.countAnimated === 'true') return;
        element.dataset.countAnimated = 'true';
        const target = Number(element.dataset.countTo || 0);
        const suffix = element.dataset.countSuffix || '';
        const prefix = element.dataset.countPrefix || '';
        const duration = 1100;
        const startTime = performance.now();

        const tick = (now) => {
            const progress = Math.min((now - startTime) / duration, 1);
            const eased = 1 - Math.pow(1 - progress, 3);
            const value = Math.round(target * eased);
            element.textContent = `${prefix}${numberFormatter.format(value)}${suffix}`;
            if (progress < 1) requestAnimationFrame(tick);
        };
        requestAnimationFrame(tick);
    };

    const counters = document.querySelectorAll('[data-count-to]');
    if ('IntersectionObserver' in window && !reduceMotion) {
        const countObserver = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    animateCount(entry.target);
                    countObserver.unobserve(entry.target);
                }
            });
        }, { threshold: 0.35 });
        counters.forEach((el) => countObserver.observe(el));
    } else {
        counters.forEach((el) => animateCount(el));
    }

    // 10. Inner Page Filter Bar, FAQ Accordion, Billing Toggle & Success Scroll
    document.querySelectorAll('[data-filter-group]').forEach((group) => {
        const targetName = group.dataset.filterGroup;
        const cards = document.querySelectorAll(`[data-filter-target="${targetName}"]`);

        group.querySelectorAll('[data-filter]').forEach((button) => {
            button.addEventListener('click', () => {
                const filter = button.dataset.filter;
                group.querySelectorAll('[data-filter]').forEach((item) => {
                    item.classList.toggle('is-active', item === button);
                    item.setAttribute('aria-pressed', String(item === button));
                });

                cards.forEach((card) => {
                    const categories = (card.dataset.category || '').split(/\s+/);
                    card.hidden = !(filter === 'all' || categories.includes(filter));
                });
            });
        });
    });

    document.querySelectorAll('[data-faq]').forEach((button) => {
        button.addEventListener('click', () => {
            const item = button.closest('.faq-item');
            if (!item) return;
            const wasOpen = item.classList.contains('is-open');
            const scope = item.closest('[data-faq-list]');
            if (scope) {
                scope.querySelectorAll('.faq-item').forEach((faq) => faq.classList.remove('is-open'));
            }
            item.classList.toggle('is-open', !wasOpen);
            button.setAttribute('aria-expanded', String(!wasOpen));
        });
    });

    const successMessage = document.getElementById('successMessage');
    if (successMessage) {
        successMessage.scrollIntoView({ behavior: reduceMotion ? 'auto' : 'smooth', block: 'start' });
    }

    // 11. Demo Modal Controller
    const demoModal = document.getElementById('demoModal');
    if (demoModal) {
        const closeButton = demoModal.querySelector('.modal-close');
        const demoForm = demoModal.querySelector('form');

        const openModal = (moduleTarget = '') => {
            if (moduleTarget && demoForm) {
                const planSelect = demoForm.querySelector('select[name="plan"]');
                if (planSelect) {
                    const hasExact = Array.from(planSelect.options).some((opt) => opt.value === moduleTarget);
                    planSelect.value = hasExact ? moduleTarget : 'AI Integration Module';
                }
            }
            demoModal.classList.add('show');
            demoModal.setAttribute('aria-hidden', 'false');
            body.classList.add('menu-open');
            closeButton?.focus({ preventScroll: true });
        };

        const closeModal = () => {
            if (demoModal.contains(document.activeElement)) {
                document.activeElement.blur();
            }
            demoModal.classList.remove('show');
            demoModal.setAttribute('aria-hidden', 'true');
            body.classList.remove('menu-open');
        };

        document.querySelectorAll('[data-demo-open]').forEach((trigger) => {
            trigger.addEventListener('click', (event) => {
                event.preventDefault();
                openModal(trigger.dataset.moduleTarget || '');
            });
        });

        closeButton?.addEventListener('click', closeModal);
        demoModal.addEventListener('click', (event) => {
            if (event.target === demoModal) closeModal();
        });

        // Auto open unless welcome questionnaire is active
        const delay = Number(demoModal.dataset.autoOpen || 1400);
        window.setTimeout(() => {
            const welcomeModal = document.getElementById('welcomeQuestionnaireModal');
            if (welcomeModal && welcomeModal.classList.contains('show')) return;
            openModal();
        }, delay);

        demoForm?.addEventListener('submit', () => {
            const submitButton = demoForm.querySelector('button[type="submit"]');
            if (submitButton) {
                submitButton.disabled = true;
                submitButton.textContent = 'Sending...';
            }
        });
    }

    // 12. Watch Demo Modal Controller
    const watchModal = document.getElementById('watchDemoModal');
    if (watchModal) {
        const closeWatch = () => {
            if (watchModal.contains(document.activeElement)) {
                document.activeElement.blur();
            }
            watchModal.classList.remove('show');
            watchModal.setAttribute('aria-hidden', 'true');
            body.classList.remove('menu-open');
        };

        document.querySelectorAll('[data-watch-demo-open]').forEach((btn) => {
            btn.addEventListener('click', (event) => {
                event.preventDefault();
                watchModal.classList.add('show');
                watchModal.setAttribute('aria-hidden', 'false');
                body.classList.add('menu-open');
            });
        });

        watchModal.querySelectorAll('[data-watch-demo-close]').forEach((btn) => {
            btn.addEventListener('click', closeWatch);
        });

        watchModal.addEventListener('click', (event) => {
            if (event.target === watchModal) closeWatch();
        });

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && watchModal.classList.contains('show')) {
                closeWatch();
            }
        });

        const watchBookBtn = watchModal.querySelector('[data-watch-demo-book]');
        watchBookBtn?.addEventListener('click', (event) => {
            event.preventDefault();
            closeWatch();
            const trigger = document.querySelector('[data-demo-open]');
            trigger?.click();
        });

        const watchTabs = watchModal.querySelectorAll('[data-watch-tab]');
        const watchPanels = watchModal.querySelectorAll('[data-watch-panel]');
        watchTabs.forEach((tab) => {
            tab.addEventListener('click', () => {
                const key = tab.dataset.watchTab;
                watchTabs.forEach((t) => {
                    const active = t === tab;
                    t.classList.toggle('is-active', active);
                    t.setAttribute('aria-selected', String(active));
                });
                watchPanels.forEach((panel) => {
                    const match = panel.dataset.watchPanel === key;
                    panel.classList.toggle('is-active', match);
                    panel.hidden = !match;
                });
            });
        });
    }

    // 13. Deployment Scenarios Carousel
    const carousel = document.querySelector('[data-carousel]');
    if (carousel) {
        const track = carousel.querySelector('[data-carousel-track]');
        const slides = Array.from(carousel.querySelectorAll('[data-carousel-slide]'));
        const dotsWrap = carousel.querySelector('[data-carousel-dots]');
        const prevBtn = document.querySelector('[data-carousel-prev]');
        const nextBtn = document.querySelector('[data-carousel-next]');
        let currentIndex = 0;

        const getVisibleCount = () => (carousel.classList.contains('compact') || window.innerWidth <= 720 ? 1 : 2);
        const getMaxIndex = () => Math.max(0, slides.length - getVisibleCount());

        const renderDots = () => {
            if (!dotsWrap) return;
            const maxIdx = getMaxIndex();
            dotsWrap.innerHTML = '';
            for (let i = 0; i <= maxIdx; i++) {
                const dot = document.createElement('button');
                dot.type = 'button';
                dot.className = 'carousel-dot' + (i === currentIndex ? ' is-active' : '');
                dot.setAttribute('aria-label', `Go to slide ${i + 1}`);
                dot.addEventListener('click', () => goTo(i));
                dotsWrap.appendChild(dot);
            }
        };

        const goTo = (index) => {
            const maxIdx = getMaxIndex();
            currentIndex = Math.max(0, Math.min(index, maxIdx));
            if (track && slides.length) {
                const slideWidth = slides[0].getBoundingClientRect().width;
                const gap = parseFloat(window.getComputedStyle(track).gap || '18') || 18;
                const offset = currentIndex * (slideWidth + gap);
                track.style.transform = `translate3d(-${offset}px, 0, 0)`;
            }
            slides.forEach((slide, i) => {
                slide.classList.toggle('is-active', i >= currentIndex && i < currentIndex + getVisibleCount());
            });
            dotsWrap?.querySelectorAll('.carousel-dot').forEach((dot, i) => {
                dot.classList.toggle('is-active', i === currentIndex);
            });
        };

        prevBtn?.addEventListener('click', () => {
            goTo(currentIndex <= 0 ? getMaxIndex() : currentIndex - 1);
        });
        nextBtn?.addEventListener('click', () => {
            goTo(currentIndex >= getMaxIndex() ? 0 : currentIndex + 1);
        });

        window.addEventListener('resize', () => {
            renderDots();
            goTo(Math.min(currentIndex, getMaxIndex()));
        }, { passive: true });

        renderDots();
        goTo(0);
    }
});
