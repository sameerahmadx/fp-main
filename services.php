<?php
$page_name = 'services';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/navbar.php';
?>

<section class="py-5 bg-dark text-white text-center style-hero" style="padding-top: 140px !important; background: linear-gradient(135deg, var(--primary-dark), var(--primary));">
    <div class="container">
        <span class="badge-accent mb-2">Our Capabilities</span>
        <h1 class="text-white display-4 font-heading fw-bold">Engineering Excellence for Modern Brands</h1>
        <p class="text-muted lead max-w-600 mx-auto">We provide comprehensive technology development and digital strategy solutions built for speed and security.</p>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-6">
                <div class="service-card p-4">
                    <div class="service-icon-wrapper"><i class="bi bi-laptop"></i></div>
                    <h3>Website Development</h3>
                    <p class="text-muted">High-performing, ultra-fast websites designed with modern UX standards to turn visitors into long-term clients.</p>
                    <ul class="list-unstyled">
                        <li class="mb-2"><i class="bi bi-check-circle-fill text-accent me-2"></i> Custom PHP & Web Engineering</li>
                        <li class="mb-2"><i class="bi bi-check-circle-fill text-accent me-2"></i> Responsive Mobile First Design</li>
                        <li class="mb-2"><i class="bi bi-check-circle-fill text-accent me-2"></i> Core Web Vitals Optimization</li>
                    </ul>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="service-card p-4">
                    <div class="service-icon-wrapper"><i class="bi bi-gear-wide-connected"></i></div>
                    <h3>Software Engineering</h3>
                    <p class="text-muted">Tailor-made software platforms, portal management tools, and APIs built around your business rules.</p>
                    <ul class="list-unstyled">
                        <li class="mb-2"><i class="bi bi-check-circle-fill text-accent me-2"></i> Scalable Backend Architecture</li>
                        <li class="mb-2"><i class="bi bi-check-circle-fill text-accent me-2"></i> Secure Relational Databases</li>
                        <li class="mb-2"><i class="bi bi-check-circle-fill text-accent me-2"></i> Custom API Integrations</li>
                    </ul>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="service-card p-4">
                    <div class="service-icon-wrapper"><i class="bi bi-cpu"></i></div>
                    <h3>AI Automation</h3>
                    <p class="text-muted">Integrate intelligent AI bots, WhatsApp conversational engines, and workflow tools into your daily operations.</p>
                    <ul class="list-unstyled">
                        <li class="mb-2"><i class="bi bi-check-circle-fill text-accent me-2"></i> WhatsApp AI Customer Assistant</li>
                        <li class="mb-2"><i class="bi bi-check-circle-fill text-accent me-2"></i> Automated Lead Qualification</li>
                        <li class="mb-2"><i class="bi bi-check-circle-fill text-accent me-2"></i> CRM Workflow Triggering</li>
                    </ul>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="service-card p-4">
                    <div class="service-icon-wrapper"><i class="bi bi-rocket-takeoff"></i></div>
                    <h3>Digital Growth & Marketing</h3>
                    <p class="text-muted">Strategic digital campaigns, technical SEO, and social presence growth to scale online inquiries.</p>
                    <ul class="list-unstyled">
                        <li class="mb-2"><i class="bi bi-check-circle-fill text-accent me-2"></i> Technical & On-Page SEO</li>
                        <li class="mb-2"><i class="bi bi-check-circle-fill text-accent me-2"></i> Social Media & Content Growth</li>
                        <li class="mb-2"><i class="bi bi-check-circle-fill text-accent me-2"></i> Targeted Lead Acquisition</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
