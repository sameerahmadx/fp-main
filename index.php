<?php
$page_name = 'home';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/navbar.php';
?>

<!-- 6. Hero Section -->
<section class="hero-section">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-7">
                <div class="badge-accent mb-3">
                    <i class="bi bi-cpu-fill"></i> Next-Gen Tech & AI Partner
                </div>
                <h1 class="hero-title animated-gradient-text">
                    We Build Digital Solutions That Move Businesses Forward.
                </h1>
                <p class="hero-subtitle">
                    Websites, Custom Software, AI Automations & Digital Solutions — engineered around your business workflow for maximum scale.
                </p>
                <div class="d-flex flex-wrap gap-3">
                    <a href="contact.php" class="btn-primary-custom">
                        Start a Project <i class="bi bi-arrow-right"></i>
                    </a>
                    <a href="services.php" class="btn-secondary-custom">
                        Explore Our Services <i class="bi bi-grid"></i>
                    </a>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="hero-visual-wrapper d-flex align-items-center justify-content-center" style="position: relative; height: 100%; min-height: 500px; padding: 2rem 0; background: transparent;">
                    <div class="hero-central-glow"></div>
                    <img src="assets/images/hero-service-v3.png" alt="FirePhoenix Digital Services" class="img-fluid" style="object-fit: contain; width: 100%; max-height: 700px; position: relative; z-index: 2; background: transparent; border: none; box-shadow: none; filter: none; border-radius: 0; transform: scale(1.08);">
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 7. Trust / Statistics Section -->
<section class="stats-section">
    <div class="container">
        <div class="row g-4">
            <div class="col-6 col-md-3">
                <div class="stat-item">
                    <div class="stat-icon"><i class="bi bi-patch-check"></i></div>
                    <div class="stat-number" data-target="50" data-suffix="+">0</div>
                    <div class="stat-label">Projects Delivered</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-item">
                    <div class="stat-icon"><i class="bi bi-buildings"></i></div>
                    <div class="stat-number" data-target="30" data-suffix="+">0</div>
                    <div class="stat-label">Businesses Served</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-item">
                    <div class="stat-icon"><i class="bi bi-headset"></i></div>
                    <div class="stat-number" data-target="24" data-suffix="/7">0</div>
                    <div class="stat-label">Continuous Support</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-item">
                    <div class="stat-icon"><i class="bi bi-lightning-charge"></i></div>
                    <div class="stat-number" data-target="3" data-suffix=" Days">0</div>
                    <div class="stat-label">Website Delivery</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 8. Services Section -->
<section class="pt-3 pb-5 mb-5">
    <div class="container">
        <div class="text-center">
            <span class="badge-accent mb-2">Core Capabilities</span>
            <h2 class="section-title">Everything You Need to Build, Scale & Grow.</h2>
            <p class="section-subtitle">We design and execute custom end-to-end digital solutions that give your organization an unfair technological advantage.</p>
        </div>

        <div class="row g-4">
            <div class="col-lg-3 col-md-6">
                <div class="service-card">
                    <div class="service-icon-wrapper">
                        <i class="bi bi-laptop"></i>
                    </div>
                    <h4>Web Development</h4>
                    <p>Modern, responsive and high-performing websites built specifically for your business growth and conversion.</p>
                    <a href="services.php" class="text-decoration-none font-heading fw-bold text-accent">Learn More <i class="bi bi-arrow-right ms-1"></i></a>
                </div>
            </div>

            <div class="col-lg-3 col-md-6">
                <div class="service-card">
                    <div class="service-icon-wrapper">
                        <i class="bi bi-gear-wide-connected"></i>
                    </div>
                    <h4>Software Engineering</h4>
                    <p>Custom software applications and web portals engineered specifically for your operational workflows.</p>
                    <a href="services.php" class="text-decoration-none font-heading fw-bold text-accent">Learn More <i class="bi bi-arrow-right ms-1"></i></a>
                </div>
            </div>

            <div class="col-lg-3 col-md-6">
                <div class="service-card">
                    <div class="service-icon-wrapper">
                        <i class="bi bi-cpu"></i>
                    </div>
                    <h4>AI Automation</h4>
                    <p>Automate repetitive operations with intelligent AI agents and automated workflows designed for your business.</p>
                    <a href="services.php" class="text-decoration-none font-heading fw-bold text-accent">Learn More <i class="bi bi-arrow-right ms-1"></i></a>
                </div>
            </div>

            <div class="col-lg-3 col-md-6">
                <div class="service-card">
                    <div class="service-icon-wrapper">
                        <i class="bi bi-rocket-takeoff"></i>
                    </div>
                    <h4>Digital Growth</h4>
                    <p>SEO, Social Media, and targeted digital marketing strategies to acquire qualified leads and grow online revenue.</p>
                    <a href="services.php" class="text-decoration-none font-heading fw-bold text-accent">Learn More <i class="bi bi-arrow-right ms-1"></i></a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 9. AI Automation Feature Section -->
<section class="ai-section">
    <div class="container text-center">
        <span class="badge-accent mb-3" style="background: rgba(255,107,44,0.2); color: #FF7A00;">Future-Ready Business</span>
        <h2 class="section-title text-white">What If Your Business Could Work Smarter?</h2>
        <p class="section-subtitle text-light">Automate repetitive operations with AI-powered workflows designed specifically for your business infrastructure.</p>

        <!-- Workflow Visual -->
        <div class="workflow-container">
            <div class="workflow-step">
                <i class="bi bi-person-circle"></i>
                <span>Customer</span>
            </div>

            <div class="workflow-arrow"><i class="bi bi-chevron-right d-none d-md-inline"></i><i class="bi bi-chevron-down d-md-none"></i></div>

            <div class="workflow-step">
                <i class="bi bi-whatsapp"></i>
                <span>WhatsApp API</span>
            </div>

            <div class="workflow-arrow"><i class="bi bi-chevron-right d-none d-md-inline"></i><i class="bi bi-chevron-down d-md-none"></i></div>

            <div class="workflow-step" style="border-color: var(--accent); background: rgba(255,107,44,0.2);">
                <i class="bi bi-robot" style="color: var(--accent);"></i>
                <span class="text-white">AI Agent</span>
            </div>

            <div class="workflow-arrow"><i class="bi bi-chevron-right d-none d-md-inline"></i><i class="bi bi-chevron-down d-md-none"></i></div>

            <div class="workflow-step">
                <i class="bi bi-gear-fill"></i>
                <span>Automation</span>
            </div>

            <div class="workflow-arrow"><i class="bi bi-chevron-right d-none d-md-inline"></i><i class="bi bi-chevron-down d-md-none"></i></div>

            <div class="workflow-step">
                <i class="bi bi-database-fill-check"></i>
                <span>CRM / DB</span>
            </div>

            <div class="workflow-arrow"><i class="bi bi-chevron-right d-none d-md-inline"></i><i class="bi bi-chevron-down d-md-none"></i></div>

            <div class="workflow-step">
                <i class="bi bi-check-circle-fill" style="color: var(--cyan);"></i>
                <span>Business Action</span>
            </div>
        </div>
    </div>
</section>

<!-- 10. Products Section -->
<section class="pt-2 pb-4 mb-4">
    <div class="container">
        <div class="text-center mb-3">
            <span class="badge-accent mb-1">Proprietary Solutions</span>
            <h2 class="section-title mb-2">Built by FirePhoenixDev</h2>
            <p class="section-subtitle text-primary fw-normal mb-0">Battle-tested SaaS products and digital platforms engineered by<br>our in-house team.</p>
        </div>

        <div class="row g-3 align-items-stretch justify-content-center">
            <!-- Product 1 -->
            <div class="col-lg-4">
                <div class="product-card theme-apna d-flex flex-column h-100 p-0 overflow-hidden border-0">
                    <div class="product-mockup-img">
                        <img src="assets/images/apna-broadcast.png" alt="Apana Broadcast">
                    </div>
                    <div class="product-card-content flex-grow-1 custom-pad pb-0">
                        <h3>Apana Broadcast</h3>
                        <p class="card-desc">Enterprise WhatsApp Business communication platform for automated broadcasting and support.</p>
                    </div>
                    <div class="product-card-footer mt-auto custom-pad pt-0 d-flex justify-content-end">
                        <a href="products.php" class="btn-product btn-sm-custom">Learn More <i class="bi bi-arrow-right ms-1"></i></a>
                    </div>
                </div>
            </div>

            <!-- Product 2 -->
            <div class="col-lg-4">
                <div class="product-card theme-dvc d-flex flex-column h-100 p-0 overflow-hidden border-0">
                    <div class="product-mockup-img">
                        <img src="assets/images/digital-visiting-card.png" alt="Digital Visiting Card">
                    </div>
                    <div class="product-card-content flex-grow-1 custom-pad pb-0">
                        <h3>Digital Visiting Card</h3>
                        <p class="card-desc">Professional digital identity and interactive business contact card system for modern teams.</p>
                    </div>
                    <div class="product-card-footer mt-auto custom-pad pt-0 d-flex justify-content-end">
                        <a href="products.php" class="btn-product btn-sm-custom">Learn More <i class="bi bi-arrow-right ms-1"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 11. Why FirePhoenixDev -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="text-center mb-4">
            <span class="badge-accent mb-2">Our Advantage</span>
            <h2 class="section-title mb-2">Why Businesses Choose FirePhoenixDev</h2>
            <p class="section-subtitle text-primary fw-normal mb-0">We bridge the gap between complex software engineering and pragmatic business results.</p>
        </div>

        <div class="row g-4 align-items-stretch">
            <div class="col-md-6 col-lg-3">
                <div class="why-card h-100">
                    <div class="why-num">01</div>
                    <h4 class="why-title">Business First</h4>
                    <p class="why-desc mb-0">We deeply analyze your business objectives before writing a single line of code.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="why-card h-100">
                    <div class="why-num">02</div>
                    <h4 class="why-title">Modern Tech Stack</h4>
                    <p class="why-desc mb-0">We leverage high-performance frameworks and AI tools for enterprise durability.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="why-card h-100">
                    <div class="why-num">03</div>
                    <h4 class="why-title">Custom Architecture</h4>
                    <p class="why-desc mb-0">No cookie-cutter templates. Every solution is custom engineered for your workflow.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="why-card h-100">
                    <div class="why-num">04</div>
                    <h4 class="why-title">Continuous Support</h4>
                    <p class="why-desc mb-0">We provide reliable ongoing maintenance, security updates, and performance tuning.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 12. Our Clients (Moved here) -->
<?php
    $client_logos = glob('assets/images/clients/*.{jpg,jpeg,png,gif,webp}', GLOB_BRACE);
    $total_logos = count($client_logos);
    if($total_logos > 0) {
        $logos_per_row = ceil($total_logos / 3);
        $row1_logos = array_slice($client_logos, 0, $logos_per_row);
        $row2_logos = array_slice($client_logos, $logos_per_row, $logos_per_row);
        $row3_logos = array_slice($client_logos, $logos_per_row * 2);
?>
<section class="py-4 overflow-hidden bg-white">
    <div class="container text-center mb-3">
        <h2 class="section-title">Our Clients</h2>
    </div>

    <!-- Row 1: Left to Right -->
    <div class="marquee-container mb-4">
        <div class="marquee-track left-to-right">
            <div class="marquee-content">
                <?php foreach($row1_logos as $logo): ?>
                    <div class="client-logo-box">
                        <img src="<?= htmlspecialchars($logo) ?>" alt="Client Logo" loading="lazy">
                    </div>
                <?php endforeach; ?>
            </div>
            <div class="marquee-content">
                <?php foreach($row1_logos as $logo): ?>
                    <div class="client-logo-box">
                        <img src="<?= htmlspecialchars($logo) ?>" alt="Client Logo" loading="lazy">
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <!-- Row 2: Right to Left -->
    <div class="marquee-container mb-4">
        <div class="marquee-track right-to-left">
            <div class="marquee-content">
                <?php foreach($row2_logos as $logo): ?>
                    <div class="client-logo-box">
                        <img src="<?= htmlspecialchars($logo) ?>" alt="Client Logo" loading="lazy">
                    </div>
                <?php endforeach; ?>
            </div>
            <div class="marquee-content">
                <?php foreach($row2_logos as $logo): ?>
                    <div class="client-logo-box">
                        <img src="<?= htmlspecialchars($logo) ?>" alt="Client Logo" loading="lazy">
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <!-- Row 3: Left to Right -->
    <div class="marquee-container">
        <div class="marquee-track left-to-right-alt">
            <div class="marquee-content">
                <?php foreach($row3_logos as $logo): ?>
                    <div class="client-logo-box">
                        <img src="<?= htmlspecialchars($logo) ?>" alt="Client Logo" loading="lazy">
                    </div>
                <?php endforeach; ?>
            </div>
            <div class="marquee-content">
                <?php foreach($row3_logos as $logo): ?>
                    <div class="client-logo-box">
                        <img src="<?= htmlspecialchars($logo) ?>" alt="Client Logo" loading="lazy">
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>
<?php } ?>

<style>
.marquee-container {
    overflow: hidden;
    position: relative;
    width: 100%;
    -webkit-mask-image: linear-gradient(to right, transparent, black 5%, black 95%, transparent);
    mask-image: linear-gradient(to right, transparent, black 5%, black 95%, transparent);
}
.marquee-track {
    display: flex;
    width: max-content;
}
.marquee-content {
    display: flex;
    gap: 24px;
    padding-right: 24px;
}
.left-to-right {
    animation: scroll-l-to-r 40s linear infinite;
}
.right-to-left {
    animation: scroll-r-to-l 35s linear infinite;
}
.left-to-right-alt {
    animation: scroll-l-to-r 45s linear infinite;
}
@keyframes scroll-l-to-r {
    0% { transform: translateX(-50%); }
    100% { transform: translateX(0%); }
}
@keyframes scroll-r-to-l {
    0% { transform: translateX(0%); }
    100% { transform: translateX(-50%); }
}
.client-logo-box {
    width: 140px;
    height: 65px;
    background: transparent;
    display: flex;
    justify-content: center;
    align-items: center;
    transition: transform 0.3s ease, opacity 0.3s ease;
    flex-shrink: 0;
}
.client-logo-box:hover {
    transform: scale(1.05);
    opacity: 0.8;
}
.client-logo-box img {
    max-width: 100%;
    max-height: 100%;
    object-fit: contain;
    display: block;
}
@media (max-width: 992px) {
    .client-logo-box {
        width: 120px;
        height: 55px;
    }
}
@media (max-width: 768px) {
    .client-logo-box {
        width: 90px;
        height: 45px;
    }
    .marquee-content {
        gap: 16px;
        padding-right: 16px;
    }
}
</style>

<!-- 13. Portfolio Section (Commented Out) -->
<!-- 
<section class="py-5 bg-light">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-end mb-4">
            <div>
                <span class="badge-accent mb-2">Case Studies</span>
                <h2 class="section-title mb-0">Selected Work</h2>
            </div>
            <a href="portfolio.php" class="btn-outline-dark-custom">View All Work <i class="bi bi-arrow-right"></i></a>
        </div>

        <div class="row g-4">
            <div class="col-md-6 col-lg-3">
                <div class="portfolio-card">
                    <div class="portfolio-img-box">
                        <i class="bi bi-globe2"></i>
                    </div>
                    <div class="portfolio-body">
                        <span class="badge bg-secondary mb-2">Web App</span>
                        <h5>Bright Vista Portal</h5>
                        <p class="small text-muted mb-0">Corporate consultancy platform with real-time dynamic dashboard.</p>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <div class="portfolio-card">
                    <div class="portfolio-img-box">
                        <i class="bi bi-shop"></i>
                    </div>
                    <div class="portfolio-body">
                        <span class="badge bg-secondary mb-2">E-Commerce</span>
                        <h5>Nexus Marketplace</h5>
                        <p class="small text-muted mb-0">Custom digital store with automated payment workflow.</p>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <div class="portfolio-card">
                    <div class="portfolio-img-box">
                        <i class="bi bi-cpu"></i>
                    </div>
                    <div class="portfolio-body">
                        <span class="badge bg-secondary mb-2">AI Solution</span>
                        <h5>AutoLead AI Bot</h5>
                        <p class="small text-muted mb-0">Smart WhatsApp agent for auto qualification & booking.</p>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <div class="portfolio-card">
                    <div class="portfolio-img-box">
                        <i class="bi bi-shield-check"></i>
                    </div>
                    <div class="portfolio-body">
                        <span class="badge bg-secondary mb-2">Enterprise</span>
                        <h5>VeriSync HR Platform</h5>
                        <p class="small text-muted mb-0">Secure credential verification & compliance management system.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
-->



<!-- 15. Client Feedback Carousel -->
<section class="py-5 bg-light overflow-hidden">
    <div class="container">
        <div class="text-center mb-4">
            <span class="badge-accent mb-2">Client Feedback</span>
            <h2 class="section-title">What Our Clients Say</h2>
        </div>
        
        <?php
            // Dynamically load all images from the feedback directory
            $feedback_images = glob('assets/images/feedback/*.{jpg,jpeg,png,gif}', GLOB_BRACE);
        ?>

        <!-- Swiper -->
        <div class="swiper feedbackSwiper py-4">
            <div class="swiper-wrapper">
                <?php foreach ($feedback_images as $img): ?>
                <div class="swiper-slide">
                    <div class="feedback-card">
                        <img src="<?= htmlspecialchars($img) ?>" alt="Client Feedback">
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <div class="swiper-pagination"></div>
        </div>
    </div>
</section>

<!-- Swiper CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
<style>
    .feedbackSwiper {
        width: 100%;
        padding-bottom: 50px;
    }
    .swiper-slide {
        display: flex;
        justify-content: center;
        align-items: center;
        transition: transform 0.8s ease, opacity 0.8s ease, filter 0.8s ease;
        opacity: 0.85;
        transform: scale(0.85);
        filter: blur(0px);
        -webkit-filter: blur(0px);
    }
    .swiper-slide-active {
        opacity: 1;
        transform: scale(1.05);
        z-index: 2;
        filter: blur(0px);
        -webkit-filter: blur(0px);
    }
    .feedback-card {
        background: var(--white);
        border-radius: 12px;
        box-shadow: 0 4px 15px rgba(17,31,92,0.05);
        overflow: hidden;
        width: 100%;
        max-width: 500px;
        height: 350px; /* Fixed height for consistent card sizes */
        padding: 24px; /* Keep image from touching the edges */
        display: flex;
        align-items: center;
        justify-content: center;
        transition: box-shadow 0.8s ease;
        border: 1px solid rgba(17,31,92,0.05);
    }
    .swiper-slide-active .feedback-card {
        box-shadow: 0 15px 35px rgba(17,31,92,0.12);
        border-color: rgba(255, 107, 44, 0.3); /* Subtle orange accent border */
    }
    .feedback-card img {
        width: 100%;
        height: 100%;
        object-fit: contain; /* Prevents stretching and cropping */
        display: block;
    }
    .swiper-pagination-bullet-active {
        background: var(--accent) !important;
    }
</style>

<!-- Swiper JS -->
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    var swiper = new Swiper('.feedbackSwiper', {
        slidesPerView: 1,
        spaceBetween: 20,
        centeredSlides: true,
        loop: true,
        speed: 800, // Smooth transition duration
        autoplay: {
            delay: 3000,
            disableOnInteraction: false,
            pauseOnMouseEnter: true, // Pause on hover
        },
        pagination: {
            el: '.swiper-pagination',
            clickable: true,
        },
        breakpoints: {
            768: {
                slidesPerView: 2,
                spaceBetween: 30,
            },
            992: {
                slidesPerView: 3,
                spaceBetween: 40,
            }
        }
    });
});
</script>




<!-- 17. Our Directors -->
<section class="pb-5 bg-light overflow-hidden" id="directors-section" style="padding-top: 0; margin-top: -40px;">
    <div class="container">
        <div class="text-center mb-4">
            <h2 class="section-title">Our Directors</h2>
            <p class="section-subtitle text-primary fw-normal mb-0">The team guiding FirephoenixDev with vision, security, and technical excellence.</p>
        </div>

        <div class="row g-4 justify-content-center">
            <!-- Director 1: Chaitanya Holkar -->
            <div class="col-lg-3 col-md-5 col-sm-8">
                <div class="director-card" data-hover="navy">
                    <div class="director-img-wrapper">
                        <img src="assets/images/directors/chaitanya-holkar.png" alt="Chaitanya Holkar - Founder & CEO">
                    </div>
                    <div class="director-content">
                        <div class="director-title-row">
                            <span class="director-name">Chaitanya Holkar</span>
                            <span class="director-divider"></span>
                            <span class="director-role">Founder &amp; CEO</span>
                        </div>
                        <p class="director-desc">Visionary entrepreneur driving company growth, strategy, and partnerships with a strong focus on scalable, long-term business systems.</p>
                    </div>
                </div>
            </div>

            <!-- Director 2: Harshada Holkar -->
            <div class="col-lg-3 col-md-5 col-sm-8">
                <div class="director-card" data-hover="navy">
                    <div class="director-img-wrapper">
                        <img src="assets/images/directors/harshada-holkar.png" alt="Harshada Holkar - Co-Founder">
                    </div>
                    <div class="director-content">
                        <div class="director-title-row">
                            <span class="director-name">Harshada Holkar</span>
                            <span class="director-divider"></span>
                            <span class="director-role">Co-Founder</span>
                        </div>
                        <p class="director-desc">IT &amp; Cyber Security professional ensuring secure, reliable, and compliant technology solutions for businesses.</p>
                    </div>
                </div>
            </div>

            <!-- Director 3: Apurva Ringane -->
            <div class="col-lg-3 col-md-5 col-sm-8">
                <div class="director-card" data-hover="navy">
                    <div class="director-img-wrapper">
                        <img src="assets/images/directors/apurva-ringane.png" alt="Apurva Ringane - CTO">
                    </div>
                    <div class="director-content">
                        <div class="director-title-row">
                            <span class="director-name">Apurva Ringane</span>
                            <span class="director-divider"></span>
                            <span class="director-role">CTO</span>
                        </div>
                        <p class="director-desc">Heads technology, AI, and system architecture, driving innovation, scalability, and technical excellence.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
/* --- Our Directors Section --- */
/* --- Our Directors Section --- */

.director-card {
    border-radius: 6px;
    overflow: hidden;
    border: 1px solid var(--card-border);
    box-shadow: var(--shadow-sm);
    background: var(--white);
    height: 100%;
    display: flex;
    flex-direction: column;
}

/* Image wrapper */
.director-img-wrapper {
    width: 100%;
    aspect-ratio: 1 / 1;
    overflow: hidden;
    flex-shrink: 0;
}
.director-img-wrapper img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    object-position: top center;
    display: block;
}

/* Content area */
.director-content {
    padding: 12px 16px 16px;
    position: relative;
    z-index: 1;
    overflow: hidden;
    flex-grow: 1;
    display: flex;
    flex-direction: column;
    transition: color 0.4s ease;
}

/* Left-to-right fill pseudo-element */
.director-content::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    z-index: -1;
    transform: scaleX(0);
    transform-origin: left center;
    transition: transform 0.4s cubic-bezier(0.25, 0.8, 0.25, 1);
}

/* Per-card hover colors */
.director-card[data-hover="navy"] .director-content::before {
    background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
}

/* Trigger fill on hover */
.director-card:hover .director-content::before {
    transform: scaleX(1);
}

/* Title row: Name | Role */
.director-title-row {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 10px;
    flex-wrap: wrap;
}
.director-name {
    font-family: var(--font-heading);
    font-weight: 600;
    font-size: 0.9rem;
    color: var(--primary);
    transition: color 0.4s ease;
    white-space: nowrap;
}
.director-divider {
    width: 1px;
    height: 12px;
    background: rgba(17, 31, 92, 0.2);
    flex-shrink: 0;
    transition: background 0.4s ease;
}
.director-role {
    font-size: 0.75rem;
    color: var(--text-muted);
    font-weight: 400;
    transition: color 0.4s ease;
}
.director-desc {
    font-size: 0.78rem;
    line-height: 1.45;
    color: #4a5568;
    margin: 0;
    transition: color 0.4s ease;
}

/* Hover text color changes */
.director-card:hover .director-name {
    color: var(--white);
}
.director-card:hover .director-divider {
    background: rgba(255,255,255,0.4);
}
.director-card:hover .director-role {
    color: rgba(255,255,255,0.85);
}
.director-card:hover .director-desc {
    color: rgba(255,255,255,0.9);
}

/* Responsive */
@media (max-width: 767px) {
    .director-content {
        padding: 10px 14px 14px;
    }
}
</style>


<?php require_once __DIR__ . '/includes/footer.php'; ?>
