<?php
$page_name = 'portfolio';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/navbar.php';
?>

<section class="py-5 bg-dark text-white text-center" style="padding-top: 140px !important; background: linear-gradient(135deg, var(--primary-dark), var(--primary));">
    <div class="container">
        <span class="badge-accent mb-2">Case Studies</span>
        <h1 class="text-white display-4 font-heading fw-bold">Our Selected Work</h1>
        <p class="text-muted lead max-w-600 mx-auto">Explore recent web, software, and AI engineering projects built for our clients.</p>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-6 col-lg-4">
                <div class="portfolio-card h-100">
                    <div class="portfolio-img-box"><i class="bi bi-globe2"></i></div>
                    <div class="portfolio-body">
                        <span class="badge bg-secondary mb-2">Website & Portal</span>
                        <h4>Bright Vista Enterprise</h4>
                        <p class="text-muted small">Complete corporate website redesign with integrated client inquiry routing and custom CMS backend.</p>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-4">
                <div class="portfolio-card h-100">
                    <div class="portfolio-img-box"><i class="bi bi-shop"></i></div>
                    <div class="portfolio-body">
                        <span class="badge bg-secondary mb-2">E-Commerce</span>
                        <h4>Nexus Marketplace</h4>
                        <p class="text-muted small">High-speed PHP e-commerce platform built for high volume transactions and automated invoicing.</p>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-4">
                <div class="portfolio-card h-100">
                    <div class="portfolio-img-box"><i class="bi bi-robot"></i></div>
                    <div class="portfolio-body">
                        <span class="badge bg-secondary mb-2">AI Workflow</span>
                        <h4>AutoLead AI Agent</h4>
                        <p class="text-muted small">Intelligent WhatsApp customer qualification bot connected to a central database.</p>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-4">
                <div class="portfolio-card h-100">
                    <div class="portfolio-img-box"><i class="bi bi-shield-check"></i></div>
                    <div class="portfolio-body">
                        <span class="badge bg-secondary mb-2">Software Platform</span>
                        <h4>VeriSync Verification Suite</h4>
                        <p class="text-muted small">Cloud-based candidate background verification system built for enterprise HR departments.</p>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-4">
                <div class="portfolio-card h-100">
                    <div class="portfolio-img-box"><i class="bi bi-person-vcard"></i></div>
                    <div class="portfolio-body">
                        <span class="badge bg-secondary mb-2">Mobile Web</span>
                        <h4>Premium DVC System</h4>
                        <p class="text-muted small">Dynamic digital business card generator with instant QR sharing and vCard download support.</p>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-4">
                <div class="portfolio-card h-100">
                    <div class="portfolio-img-box"><i class="bi bi-chat-quote"></i></div>
                    <div class="portfolio-body">
                        <span class="badge bg-secondary mb-2">SaaS Product</span>
                        <h4>Apana WhatsApp Broadcast</h4>
                        <p class="text-muted small">Omnichannel broadcast messaging dashboard with analytics, scheduling, and API hooks.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
