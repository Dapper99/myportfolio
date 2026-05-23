<?php
// Footer fragment and shared scripts
?>
    <!-- Footer -->
    <footer>
        <p>&copy; 2026 Dapson Web Solution - Web Developer & Problem Solver</p>
    </footer>

    <script>
            // Mobile menu toggle drawer
        const mobileMenuToggle = document.querySelector('.mobile-menu-toggle');
        const navLinks = document.querySelector('.nav-links');
        const navCloseButton = document.querySelector('.nav-close-button');
            const navBackdrop = document.querySelector('.nav-backdrop');

            function closeMobileMenu() {
                if (navLinks) navLinks.classList.remove('active');
                if (mobileMenuToggle) {
                    mobileMenuToggle.classList.remove('active');
                    mobileMenuToggle.setAttribute('aria-expanded', 'false');
                }
                if (navBackdrop) navBackdrop.classList.remove('active');
                document.body.classList.remove('no-scroll');
            }

            function openMobileMenu() {
                if (navLinks) navLinks.classList.add('active');
                if (mobileMenuToggle) {
                    mobileMenuToggle.classList.add('active');
                    mobileMenuToggle.setAttribute('aria-expanded', 'true');
                }
                if (navBackdrop) navBackdrop.classList.add('active');
                document.body.classList.add('no-scroll');
            }

        if (mobileMenuToggle) {
            mobileMenuToggle.addEventListener('click', function() {
                    if (navLinks && navLinks.classList.contains('active')) {
                        closeMobileMenu();
                    } else {
                        openMobileMenu();
                    }
            });
        }

            if (navBackdrop) {
                navBackdrop.addEventListener('click', closeMobileMenu);
            }

            if (navCloseButton) {
                navCloseButton.addEventListener('click', closeMobileMenu);
            }

            // Close drawer and scroll to the section when a mobile nav link is tapped
        document.querySelectorAll('.nav-links a').forEach(link => {
            link.addEventListener('click', function(event) {
                const rawHref = this.getAttribute('href');
                if (!rawHref || rawHref === '#') {
                    closeMobileMenu();
                    return;
                }

                if (!rawHref.startsWith('#')) {
                    closeMobileMenu();
                    return;
                }

                event.preventDefault();
                closeMobileMenu();
                const target = document.querySelector(rawHref);
                if (!target) {
                    window.location.href = 'index.php' + rawHref;
                    return;
                }

                window.setTimeout(function() {
                    target.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }, 50);
            });
        });

            // Close drawer when pressing Escape or resizing beyond mobile
            document.addEventListener('keydown', function(event) {
                if (event.key === 'Escape') {
                    closeMobileMenu();
                }
            });

            window.addEventListener('resize', function() {
                if (window.innerWidth > 768) {
                    closeMobileMenu();
                }
        });

        // Smooth scrolling for navigation links with hashes when the target exists on the current page
        document.querySelectorAll('a[href*="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
            if (this.closest('.nav-links')) return;

                const rawHref = this.getAttribute('href');
                if (!rawHref || rawHref === '#') return;

                let url;
                try {
                    url = new URL(rawHref, window.location.href);
                } catch (error) {
                    return;
                }

                if (!url.hash) return;

                const normalizePath = function(pathname) {
                    return pathname.replace(/\/$/, '').replace(/\/index\.php$/i, '') || '/';
                };

                const samePage = url.origin === window.location.origin && normalizePath(url.pathname) === normalizePath(window.location.pathname);
                if (!samePage) return;

                const target = document.querySelector(url.hash);
                if (target) {
                    e.preventDefault();
                    target.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }
            });
        });

        // Mobile-only reveal for the About image when it enters the viewport
        (function() {
            const aboutImage = document.querySelector('.about-image img');
            if (!aboutImage) return;

            const isSmallScreen = window.matchMedia('(max-width: 768px)').matches;
            const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

            if (!isSmallScreen || prefersReducedMotion) {
                aboutImage.classList.add('about-image-reveal');
                return;
            }

            if (!('IntersectionObserver' in window)) {
                aboutImage.classList.add('about-image-reveal');
                return;
            }

            const observer = new IntersectionObserver(function(entries, observerInstance) {
                entries.forEach(function(entry) {
                    if (entry.isIntersecting && entry.intersectionRatio >= 0.75) {
                        aboutImage.classList.add('about-image-reveal');
                        observerInstance.unobserve(entry.target);
                    }
                });
            }, {
                threshold: 0.75,
                rootMargin: '0px 0px -20% 0px'
            });

            observer.observe(aboutImage);
        })();

        // Core competencies toggle
        document.querySelectorAll('.skill-item').forEach(item => {
            item.addEventListener('click', function() {
                // Close all other skill items
                document.querySelectorAll('.skill-item').forEach(otherItem => {
                    if (otherItem !== this) {
                        otherItem.classList.remove('active');
                    }
                });
                // Toggle current item
                this.classList.toggle('active');
            });
        });

        // Typing effect for About page welcome line — continuous loop (type, pause, erase, repeat)
        (function() {
            const typedEl = document.getElementById('typed-text');
            const cursorEl = document.querySelector('.typing-cursor');
            if (!typedEl) return;

            const text = 'Welcome to my portfolio';
            const typeSpeed = 60;
            const eraseSpeed = 40;
            const pauseAfterTyped = 1500;
            const pauseBeforeStart = 800;

            let charIndex = 0;
            let isErasing = false;

            function step() {
                if (!isErasing) {
                    if (charIndex < text.length) {
                        charIndex++;
                        typedEl.textContent = text.substring(0, charIndex);
                        if (cursorEl) cursorEl.classList.add('blink');
                        setTimeout(step, typeSpeed);
                    } else {
                        // finished typing
                        if (cursorEl) cursorEl.classList.remove('blink');
                        setTimeout(() => { isErasing = true; setTimeout(step, eraseSpeed); }, pauseAfterTyped);
                    }
                } else {
                    if (charIndex > 0) {
                        charIndex--;
                        typedEl.textContent = text.substring(0, charIndex);
                        if (cursorEl) cursorEl.classList.add('blink');
                        setTimeout(step, eraseSpeed);
                    } else {
                        // finished erasing, start typing again
                        isErasing = false;
                        if (cursorEl) cursorEl.classList.remove('blink');
                        setTimeout(step, pauseBeforeStart);
                    }
                }
            }

            // begin loop
            setTimeout(step, pauseBeforeStart);
        })();
    </script>
