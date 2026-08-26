document.addEventListener('DOMContentLoaded', () => {
    // 1. Sticky Navbar scroll effect
    const navbar = document.querySelector('.navbar-custom');
    if (navbar) {
        window.addEventListener('scroll', () => {
            if (window.scrollY > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });
    }

    // 2. Interactive Canvas Particle Background for Hero
    const heroSection = document.querySelector('.hero-section');
    if (heroSection) {
        const canvas = document.createElement('canvas');
        canvas.id = 'hero-canvas';
        heroSection.insertBefore(canvas, heroSection.firstChild);

        const ctx = canvas.getContext('2d');
        let width = canvas.width = heroSection.offsetWidth;
        let height = canvas.height = heroSection.offsetHeight;

        window.addEventListener('resize', () => {
            width = canvas.width = heroSection.offsetWidth;
            height = canvas.height = heroSection.offsetHeight;
        });

        const particles = [];
        const particleCount = 45;

        for (let i = 0; i < particleCount; i++) {
            particles.push({
                x: Math.random() * width,
                y: Math.random() * height,
                radius: Math.random() * 2 + 1,
                color: Math.random() > 0.5 ? 'rgba(255, 107, 44, ' : 'rgba(54, 197, 216, ',
                alpha: Math.random() * 0.4 + 0.1,
                vx: (Math.random() - 0.5) * 0.4,
                vy: (Math.random() - 0.5) * 0.4
            });
        }

        const renderCanvas = () => {
            ctx.clearRect(0, 0, width, height);

            particles.forEach((p, index) => {
                p.x += p.vx;
                p.y += p.vy;

                if (p.x < 0) p.x = width;
                if (p.x > width) p.x = 0;
                if (p.y < 0) p.y = height;
                if (p.y > height) p.y = 0;

                ctx.beginPath();
                ctx.arc(p.x, p.y, p.radius, 0, Math.PI * 2);
                ctx.fillStyle = p.color + p.alpha + ')';
                ctx.shadowBlur = 10;
                ctx.shadowColor = p.color + '0.8)';
                ctx.fill();

                // Draw connecting constellation lines
                for (let j = index + 1; j < particles.length; j++) {
                    const p2 = particles[j];
                    const dist = Math.hypot(p.x - p2.x, p.y - p2.y);
                    if (dist < 110) {
                        ctx.beginPath();
                        ctx.moveTo(p.x, p.y);
                        ctx.lineTo(p2.x, p2.y);
                        ctx.strokeStyle = `rgba(255, 255, 255, ${0.15 - dist / 110 * 0.15})`;
                        ctx.lineWidth = 0.6;
                        ctx.stroke();
                    }
                }
            });

            requestAnimationFrame(renderCanvas);
        };
        renderCanvas();
    }

    // 3. Count-up statistics animation on scroll viewport entry
    const statNumbers = document.querySelectorAll('.stat-number');
    let animated = false;

    const animateStats = () => {
        statNumbers.forEach(stat => {
            const target = +stat.getAttribute('data-target');
            const suffix = stat.getAttribute('data-suffix') || '';
            const duration = 2000;
            const increment = target / (duration / 16);
            let current = 0;

            const updateCount = () => {
                current += increment;
                if (current < target) {
                    stat.innerHTML = Math.ceil(current) + `<span class="accent">${suffix}</span>`;
                    requestAnimationFrame(updateCount);
                } else {
                    stat.innerHTML = target + `<span class="accent">${suffix}</span>`;
                }
            };
            updateCount();
        });
    };

    const statsSection = document.querySelector('.stats-section');
    if (statsSection && 'IntersectionObserver' in window) {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting && !animated) {
                    animateStats();
                    animated = true;
                }
            });
        }, { threshold: 0.3 });

        observer.observe(statsSection);
    } else if (statsSection) {
        animateStats();
    }

    // 4. Subtle 3D Mouse Parallax & Magnetic Tilt for Hero Visual Cards
    const heroVisual = document.querySelector('.hero-visual-wrapper');
    if (heroVisual) {
        heroVisual.addEventListener('mousemove', (e) => {
            const rect = heroVisual.getBoundingClientRect();
            const x = e.clientX - rect.left - rect.width / 2;
            const y = e.clientY - rect.top - rect.height / 2;

            const cards = heroVisual.querySelectorAll('.floating-card');
            cards.forEach((card, index) => {
                const speed = (index + 1) * 0.05;
                const tiltX = (y / rect.height) * 15 * (index % 2 === 0 ? 1 : -1);
                const tiltY = -(x / rect.width) * 15 * (index % 2 === 0 ? 1 : -1);

                card.style.transform = `translate3d(${x * speed}px, ${y * speed}px, 0px) rotateX(${tiltX}deg) rotateY(${tiltY}deg)`;
            });
        });

        heroVisual.addEventListener('mouseleave', () => {
            const cards = heroVisual.querySelectorAll('.floating-card');
            cards.forEach(card => {
                card.style.transform = `translate3d(0px, 0px, 0px) rotateX(0deg) rotateY(0deg)`;
            });
        });
    }

    // 5. Scroll Reveal Intersection Observer (Fades, Zoom, Slide-up)
    const revealElements = document.querySelectorAll('.tech-orbital-container, .methodology-section, .service-card, .product-card, .why-card, .process-step-item, .portfolio-card, .tech-pill, .testimonial-card, .section-title, .section-subtitle');
    
    revealElements.forEach((el, index) => {
        el.classList.add('reveal-on-scroll');
        el.classList.add(`delay-${(index % 4) + 1}`);
    });

    const revealObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('revealed');
            }
        });
    }, {
        threshold: 0.15,
        rootMargin: '0px 0px -50px 0px'
    });

    revealElements.forEach(el => revealObserver.observe(el));

    // 6. Dynamic AI Workflow Node Pulsing Sequence
    const workflowSteps = document.querySelectorAll('.workflow-step');
    const workflowArrows = document.querySelectorAll('.workflow-arrow');

    if (workflowSteps.length > 0) {
        let currentStepIndex = 0;
        setInterval(() => {
            workflowSteps.forEach(step => step.classList.remove('active-node'));
            workflowArrows.forEach(arrow => arrow.classList.remove('active-arrow'));

            workflowSteps[currentStepIndex].classList.add('active-node');
            if (workflowArrows[currentStepIndex]) {
                workflowArrows[currentStepIndex].classList.add('active-arrow');
            }

            currentStepIndex = (currentStepIndex + 1) % workflowSteps.length;
        }, 1800);
    }

    // 7. Interactive 3D Card Hover Tilt Effect for Service & Product Cards
    const tiltCards = document.querySelectorAll('.service-card, .product-card');
    tiltCards.forEach(card => {
        card.addEventListener('mousemove', (e) => {
            const rect = card.getBoundingClientRect();
            const x = e.clientX - rect.left;
            const y = e.clientY - rect.top;
            const centerX = rect.width / 2;
            const centerY = rect.height / 2;
            const rotateX = ((y - centerY) / centerY) * -6;
            const rotateY = ((x - centerX) / centerX) * 6;

            card.style.transform = `perspective(1000px) rotateX(${rotateX}deg) rotateY(${rotateY}deg) translateY(-8px)`;
        });

        card.addEventListener('mouseleave', () => {
            card.style.transform = `perspective(1000px) rotateX(0deg) rotateY(0deg) translateY(0px)`;
        });
    });
});

