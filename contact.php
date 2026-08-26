<?php
$page_name = 'contact';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/navbar.php';

$msg_sent = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $msg_sent = true;
}
?>

<section class="py-5 bg-dark text-white text-center" style="padding-top: 140px !important; background: linear-gradient(135deg, var(--primary-dark), var(--primary));">
    <div class="container">
        <span class="badge-accent mb-2">Get In Touch</span>
        <h1 class="text-white display-4 font-heading fw-bold">Let's Build Something Great</h1>
        <p class="text-muted lead max-w-600 mx-auto">Have a new project, software requirement, or AI automation idea? Contact our engineering team today.</p>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-5">
                <span class="badge-accent mb-2">Direct Contact</span>
                <h2 class="mb-4">Speak With Our Tech Leads</h2>
                <p class="text-muted mb-4">We respond to all project inquiries within 4 business hours.</p>

                <div class="d-flex align-items-center mb-4">
                    <div class="service-icon-wrapper mb-0 me-3"><i class="bi bi-envelope"></i></div>
                    <div>
                        <h6 class="mb-0 fw-bold">Email Us</h6>
                        <span class="text-muted">hello@firephoenixdev.com</span>
                    </div>
                </div>

                <div class="d-flex align-items-center mb-4">
                    <div class="service-icon-wrapper mb-0 me-3"><i class="bi bi-telephone"></i></div>
                    <div>
                        <h6 class="mb-0 fw-bold">Call Us</h6>
                        <span class="text-muted">+91 (800) 555-0199</span>
                    </div>
                </div>

                <div class="d-flex align-items-center mb-4">
                    <div class="service-icon-wrapper mb-0 me-3"><i class="bi bi-whatsapp"></i></div>
                    <div>
                        <h6 class="mb-0 fw-bold">WhatsApp Direct</h6>
                        <span class="text-muted">+91 (800) 555-0199</span>
                    </div>
                </div>
            </div>

            <div class="col-lg-7">
                <div class="p-4 p-md-5 rounded-4 bg-white border shadow-sm">
                    <?php if ($msg_sent): ?>
                        <div class="alert alert-success d-flex align-items-center mb-4" role="alert">
                            <i class="bi bi-check-circle-fill me-2 fs-4"></i>
                            <div>Thank you! Your message has been received. Our team will get back to you shortly.</div>
                        </div>
                    <?php endif; ?>

                    <h3 class="mb-4">Start Your Project</h3>
                    <form action="contact.php" method="POST">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="name" class="form-label font-heading fw-semibold">Your Name *</label>
                                <input type="text" class="form-control p-3" id="name" name="name" required placeholder="John Doe">
                            </div>
                            <div class="col-md-6">
                                <label for="email" class="form-label font-heading fw-semibold">Email Address *</label>
                                <input type="email" class="form-control p-3" id="email" name="email" required placeholder="john@company.com">
                            </div>
                            <div class="col-md-6">
                                <label for="phone" class="form-label font-heading fw-semibold">Phone Number</label>
                                <input type="text" class="form-control p-3" id="phone" name="phone" placeholder="+91 9876543210">
                            </div>
                            <div class="col-md-6">
                                <label for="service" class="form-label font-heading fw-semibold">Service Required</label>
                                <select class="form-select p-3" id="service" name="service">
                                    <option value="web">Website Development</option>
                                    <option value="software">Software Engineering</option>
                                    <option value="ai">AI & WhatsApp Automation</option>
                                    <option value="products">Proprietary Product Inquiry</option>
                                    <option value="growth">Digital Growth & Marketing</option>
                                </select>
                            </div>
                            <div class="col-12">
                                <label for="message" class="form-label font-heading fw-semibold">Project Overview *</label>
                                <textarea class="form-control p-3" id="message" name="message" rows="4" required placeholder="Tell us about your project goals, timelines, and technical requirements..."></textarea>
                            </div>
                            <div class="col-12 mt-4">
                                <button type="submit" class="btn-primary-custom w-100 justify-content-center p-3 fs-5">
                                    Send Message <i class="bi bi-send-fill ms-2"></i>
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
