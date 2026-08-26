<?php
$page_name = 'blog';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/navbar.php';
?>

<section class="py-5 bg-dark text-white text-center" style="padding-top: 140px !important; background: linear-gradient(135deg, var(--primary-dark), var(--primary));">
    <div class="container">
        <span class="badge-accent mb-2">Knowledge Base</span>
        <h1 class="text-white display-4 font-heading fw-bold">Insights & Technology</h1>
        <p class="text-muted lead max-w-600 mx-auto">Articles, engineering thoughts, and growth strategies from the FirePhoenixDev team.</p>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-6 col-lg-4">
                <div class="portfolio-card h-100">
                    <div class="portfolio-img-box"><i class="bi bi-robot"></i></div>
                    <div class="portfolio-body">
                        <span class="badge bg-primary mb-2">AI Automation</span>
                        <h4>How WhatsApp AI Bots are Revolutionizing Lead Conversion in 2026</h4>
                        <p class="text-muted small">Learn how automated AI agents connected to WhatsApp API reduce response times from hours to seconds.</p>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-4">
                <div class="portfolio-card h-100">
                    <div class="portfolio-img-box"><i class="bi bi-speedometer2"></i></div>
                    <div class="portfolio-body">
                        <span class="badge bg-primary mb-2">Web Engineering</span>
                        <h4>Optimizing PHP & Core Web Vitals for Sub-Second Page Load</h4>
                        <p class="text-muted small">A practical technical guide on lightweight CSS architecture and server caching for enterprise speed.</p>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-4">
                <div class="portfolio-card h-100">
                    <div class="portfolio-img-box"><i class="bi bi-person-vcard"></i></div>
                    <div class="portfolio-body">
                        <span class="badge bg-primary mb-2">Digital Transformation</span>
                        <h4>Why Modern Teams are Switching to Digital Visiting Cards</h4>
                        <p class="text-muted small">How NFC and digital contact cards streamline corporate networking and lead retention.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
