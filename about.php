<?php
$page_name = 'about';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/navbar.php';
?>

<!-- 1. About Hero & Intro -->
<section class="pb-4 bg-dark text-white" style="padding-top: 105px !important; background: linear-gradient(135deg, var(--primary-dark), #0a1122);">
    <div class="container mt-3 mb-1">
        <div class="row align-items-center g-4">
            <div class="col-lg-7 reveal reveal-left">
                <span class="badge-accent mb-2 d-inline-block" style="font-size: 0.75rem; padding: 0.35em 0.65em;">About Us</span>
                <h1 class="animated-gradient-heading font-heading fw-bold mb-3 mt-1" style="font-size: 2.3rem; line-height: 1.2;">Transforming Business Ideas into Powerful Digital Solutions</h1>
                <p class="text-light opacity-75 mb-3" style="font-size: 0.95rem; line-height: 1.6;">
                    At FirePhoenixDev, we specialize in <strong class="text-white">Website Development</strong>, <strong class="text-white">Custom Software</strong>, <strong class="text-white">Mobile Apps</strong>, <strong class="text-white">AI Automation</strong>, <strong class="text-white">Digital Marketing</strong>, <strong class="text-white">WhatsApp API</strong>, and <strong class="text-white">Enterprise Applications</strong>.
                </p>
                <p class="text-light opacity-75 mb-0" style="font-size: 0.95rem; line-height: 1.6;">
                    Our mission is to help ambitious brands accelerate their <strong class="text-white">digital transformation</strong> with scalable, secure, and future-ready solutions that improve customer engagement and drive sustainable business growth.
                </p>
            </div>
            <div class="col-lg-5 text-center reveal reveal-right">
                <img src="assets/images/about_intro_tech.png" alt="Digital Technology Workplace" class="img-fluid rounded-4 shadow-sm w-100" style="object-fit: cover; max-height: 290px;">
            </div>
        </div>
    </div>
</section>

<!-- 2. Mission & Vision Section -->
<section class="py-4 bg-light">
    <div class="container my-2">
        <div class="row g-4 align-items-stretch">
            <!-- Mission -->
            <div class="col-lg-6 d-flex">
                <div class="card border-0 shadow-sm rounded-4 w-100 p-4 position-relative overflow-hidden about-card-hover reveal reveal-left" style="background: linear-gradient(135deg, var(--primary-dark), #1a2a44);">
                    <div class="mb-3 reveal reveal-scale reveal-delay-200">
                        <div class="d-inline-flex align-items-center justify-content-center text-accent rounded-circle" style="width: 50px; height: 50px; background: rgba(255, 99, 71, 0.1);">
                            <i class="bi bi-bullseye fs-4"></i>
                        </div>
                    </div>
                    <h4 class="fw-bold mb-2 text-white">India’s First Premium IT Company</h4>
                    <h6 class="text-accent fw-bold mb-3 text-uppercase" style="letter-spacing: 1px; font-size: 0.75rem;">Our Mission</h6>
                    <p class="text-light opacity-75 mb-0" style="line-height: 1.6; font-size: 0.95rem;">
                        To eliminate generic, outdated software development and deliver clean, modern, high-speed digital architecture engineered around real business objectives. We combine design simplicity with technical polish to elevate our client's market position.
                    </p>
                </div>
            </div>
            <!-- Vision -->
            <div class="col-lg-6 d-flex">
                <div class="card border-0 shadow-sm rounded-4 w-100 p-4 position-relative overflow-hidden about-card-hover reveal reveal-right" style="background: var(--primary-dark);">
                    <div class="mb-3 reveal reveal-scale reveal-delay-200">
                        <div class="d-inline-flex align-items-center justify-content-center text-accent rounded-circle" style="width: 50px; height: 50px; background: rgba(255, 99, 71, 0.1);">
                            <i class="bi bi-rocket-takeoff fs-4"></i>
                        </div>
                    </div>
                    <h4 class="fw-bold mb-2 text-white">Digitally Empowering Businesses Across India</h4>
                    <h6 class="text-accent fw-bold mb-3 text-uppercase" style="letter-spacing: 1px; font-size: 0.75rem;">Our Vision</h6>
                    <p class="text-light opacity-75 mb-0" style="line-height: 1.6; font-size: 0.95rem;">
                        To become the premier architecture and innovation partner for ambitious brands worldwide, pioneering a future where scalable technology solutions and artificial intelligence universally empower businesses to realize their highest potential.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 3. Our Approach & Commitment -->
<section class="py-4 bg-light">
    <div class="container my-2">
        <div class="row g-4 align-items-stretch">
            <!-- Approach -->
            <div class="col-lg-6 d-flex">
                <div class="card shadow-sm rounded-4 w-100 p-4 position-relative about-card-hover reveal reveal-left" style="background: #ffffff; border: 1px solid rgba(26, 42, 68, 0.15) !important;">
                    <div class="mb-3 reveal reveal-scale reveal-delay-100">
                        <i class="bi bi-diagram-3 text-accent fs-2"></i>
                    </div>
                    <h6 class="text-muted fw-bold mb-2 text-uppercase" style="letter-spacing: 1px; font-size: 0.75rem;">Our Approach</h6>
                    <h4 class="fw-bold mb-3" style="color: var(--primary-dark);">Delivering Smart Strategies for Sustainable Business Growth</h4>
                    <p class="text-muted mb-0" style="line-height: 1.6; font-size: 0.95rem;">
                        We believe in a structured, data-driven methodology that prioritizes your real-world objectives. Instead of blindly writing code, we architect the strategy first to ensure the technology directly solves market challenges.
                    </p>
                </div>
            </div>
            <!-- Commitment -->
            <div class="col-lg-6 d-flex">
                <div class="card shadow-sm rounded-4 w-100 p-4 position-relative about-card-hover reveal reveal-right" style="background: #ffffff; border: 1px solid rgba(26, 42, 68, 0.15) !important;">
                    <div class="mb-3 reveal reveal-scale reveal-delay-100">
                        <i class="bi bi-shield-check text-accent fs-2"></i>
                    </div>
                    <h6 class="text-muted fw-bold mb-2 text-uppercase" style="letter-spacing: 1px; font-size: 0.75rem;">Our Commitment</h6>
                    <h4 class="fw-bold mb-3" style="color: var(--primary-dark);">Supporting Your Business Growth at Every Stage</h4>
                    <p class="text-muted mb-3" style="line-height: 1.6; font-size: 0.95rem;">
                        From initial deployment through post-launch scaling, our enterprise-grade support ensures your digital infrastructure remains robust and secure.
                    </p>
                    
                    <div class="p-3 rounded-2 reveal reveal-up reveal-delay-200" style="background-color: rgba(255, 99, 71, 0.05); border-left: 3px solid var(--accent);">
                        <p class="mb-0 fw-semibold" style="color: var(--primary-dark); font-size: 0.9rem; line-height: 1.4;">
                            "Your growth is not just a project—it is a partnership we remain committed to."
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 4. Compact Social Impact Section -->
<section class="py-4 bg-light border-top">
    <div class="container my-2">
        <div class="row g-0 align-items-stretch shadow-sm rounded-4 overflow-hidden bg-white border mx-auto" style="max-width: 950px;">
            <!-- Left: Visual -->
            <div class="col-lg-4 d-flex p-0 reveal reveal-left">
                <img src="assets/images/about_social_impact.png" alt="Social Impact" class="img-fluid w-100" style="object-fit: cover; min-height: 100%;">
            </div>
            <!-- Right: Content -->
            <div class="col-lg-8 p-3 py-4 p-md-4 d-flex flex-column justify-content-center reveal reveal-right">
                <h3 class="fw-bold mb-2 reveal reveal-up" style="color: var(--primary-dark);">We Rise by Lifting Others</h3>
                <h6 class="text-accent fw-bold mb-3 text-uppercase reveal reveal-up reveal-delay-100" style="letter-spacing: 1px; font-size: 0.75rem;">Our Commitment to Social Impact</h6>
                <p class="text-muted mb-3" style="line-height: 1.6; font-size: 0.95rem;">
                    FirePhoenixDev supports social impact through its partnership with Shree Gurudev Foundation, contributing toward education, healthcare, community empowerment, and meaningful social development.
                </p>
                
                <div class="d-inline-flex flex-wrap align-items-center justify-content-center py-2 px-4 rounded-3 border reveal reveal-scale reveal-delay-200 mt-2" style="background-color: var(--primary-dark); width: fit-content; margin: 0 auto;">
                    <span class="text-accent fw-bold me-2 count-up" data-target="40" style="font-size: 1.6rem; line-height: 1;">0.00%</span>
                    <span class="text-light opacity-75 me-2" style="font-size: 0.95rem;">of our profits donated to</span>
                    <span class="text-white fw-semibold" style="font-size: 0.95rem;">Shree Gurudev Foundation</span>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
/* Subtle card hover effect */
.about-card-hover {
    transition: box-shadow 0.3s ease;
}
.about-card-hover:hover {
    box-shadow: 0 8px 25px rgba(0,0,0,0.06) !important;
    /* Keeps cards completely stable during hover as requested */
}

/* Scroll Animation Base Classes */
.reveal {
    opacity: 0;
    transition: all 800ms cubic-bezier(0.25, 1, 0.5, 1);
}
.reveal.active {
    opacity: 1;
    transform: none !important;
}

/* Specific start states */
.reveal-left { transform: translateX(-40px); }
.reveal-right { transform: translateX(40px); }
.reveal-up { transform: translateY(20px); }
.reveal-scale { transform: translateY(10px) scale(0.92); }

/* Delay helpers for internal nested elements */
.reveal-delay-100 { transition-delay: 100ms; }
.reveal-delay-200 { transition-delay: 200ms; }

/* Reduced motion and mobile adjustments */
@media (prefers-reduced-motion: reduce) {
    .reveal {
        transition: opacity 600ms ease;
        transform: none !important;
    }
}
@media (max-width: 768px) {
    .reveal-left { transform: translateX(-20px); }
    .reveal-right { transform: translateX(20px); }
}

/* Animated Gradient Heading */
.animated-gradient-heading {
    background: linear-gradient(
        110deg,
        #ffffff 38%,
        #fff5e6 44%,
        var(--accent) 49%,
        #ffc107 51%,
        var(--accent) 53%,
        #fff5e6 58%,
        #ffffff 64%
    );
    background-size: 300% auto;
    color: transparent;
    -webkit-text-fill-color: transparent;
    -webkit-background-clip: text;
    background-clip: text;
    animation: sweepLeftToRight 7.5s linear infinite;
}

@keyframes sweepLeftToRight {
    0% { background-position: 200% center; }
    100% { background-position: -100% center; }
}
</style>

<script>
document.addEventListener("DOMContentLoaded", function() {
    // Scroll Reveal using IntersectionObserver
    const observerOptions = {
        root: null,
        rootMargin: '0px',
        threshold: 0.15 // trigger when 15% visible
    };

    const observer = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('active');
                
                // Optional Number Counter for 40% Metric
                if (entry.target.querySelector('.count-up') || entry.target.classList.contains('count-up')) {
                    let counter = entry.target.querySelector('.count-up') || entry.target;
                    let target = parseFloat(counter.getAttribute('data-target'));
                    let duration = 1000;
                    let start = null;
                    
                    function animateCount(timestamp) {
                        if (!start) start = timestamp;
                        let progress = timestamp - start;
                        let percentage = Math.min(progress / duration, 1);
                        // Easing out
                        let current = target * (1 - Math.pow(1 - percentage, 3)); 
                        counter.innerHTML = current.toFixed(2) + '%';
                        
                        if (progress < duration) {
                            window.requestAnimationFrame(animateCount);
                        } else {
                            counter.innerHTML = target.toFixed(2) + '%';
                        }
                    }
                    window.requestAnimationFrame(animateCount);
                }
                
                observer.unobserve(entry.target); // Run strictly once
            }
        });
    }, observerOptions);

    // Attach observer to all elements with .reveal class
    document.querySelectorAll('.reveal').forEach((el) => {
        observer.observe(el);
    });
});
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
