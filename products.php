<?php
$page_name = 'products';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/navbar.php';
?>

<section class="pt-5 pb-4 bg-dark text-white text-center" style="padding-top: 110px !important; background: linear-gradient(135deg, var(--primary-dark), var(--primary));">
    <div class="container">
        <span class="badge-accent mb-2 d-inline-block" style="font-size: 0.75rem; padding: 0.35em 0.65em;">In-House Innovation</span>
        <h1 class="text-white font-heading fw-bold mb-2" style="font-size: 2.25rem;">Proprietary Products & SaaS</h1>
        <p class="text-light opacity-75 max-w-600 mx-auto" style="font-size: 1rem;">Explore scalable, ready-to-deploy platforms engineered by FirePhoenixDev.</p>
    </div>
</section>

<section class="py-4 mt-3 mb-4">
    <div class="container">
        <div class="row g-0 align-items-stretch mb-5 shadow-lg rounded-4 overflow-hidden" style="background: #041208;">
            <div class="col-lg-6">
                <div class="apna-glass-panel h-100" style="border-radius: 0; box-shadow: none;">
                    <div class="apna-glass-streak-1"></div>
                    <div class="apna-glass-streak-2"></div>
                    
                    <div class="position-relative z-2">
                        <span class="badge-accent mb-2 d-inline-block" style="font-size: 0.8rem; padding: 0.35em 0.65em; background-color: rgba(37, 211, 102, 0.15); color: #25D366; border: 1px solid rgba(37, 211, 102, 0.3);">WHATSAPP PLATFORM</span>
                        <h2 class="mb-2" style="color: #ffffff; font-weight: 700; font-size: 2.1rem; letter-spacing: -0.5px;">
                            Apna <span style="background: linear-gradient(90deg, #25D366, #128C7E); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">Broadcast</span>
                        </h2>
                        <p style="line-height: 1.5; color: rgba(255,255,255,0.8); font-size: 0.95rem;" class="mb-3">
                            Apna Broadcast is an official enterprise <strong style="color: #25D366; font-weight: 600;">WhatsApp Business API</strong> communication platform designed for 
                            <span style="color: #25D366; font-weight: 600;">automated messaging</span>, 
                            <span style="color: #25D366; font-weight: 600;">customer segmentation</span>, 
                            <span style="color: #25D366; font-weight: 600;">broadcast campaigns</span>, and 
                            <strong style="color: #25D366; font-weight: 600;">AI live chat</strong> support.
                        </p>
                        <a href="https://www.apanabroadcast.com/" target="_blank" rel="noopener noreferrer" class="btn-primary-custom btn-apna-cta">Request Demo <i class="bi bi-arrow-right"></i></a>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 d-flex flex-column justify-content-center p-0">
                <img src="assets/images/apna-broadcast-product.png" alt="Apna Broadcast Product UI" class="img-fluid w-100" style="height: auto; object-fit: contain; display: block;">
            </div>
        </div>

        <hr class="my-5">

        <div class="row g-0 align-items-stretch mb-5 flex-lg-row-reverse shadow-lg rounded-4 overflow-hidden" style="background: #110515;">
            <div class="col-lg-6">
                <div class="dvc-glass-panel h-100" style="border-radius: 0; box-shadow: none;">
                    <div class="dvc-glass-streak-1"></div>
                    <div class="dvc-glass-streak-2"></div>
                    
                    <div class="position-relative z-2">
                        <span class="badge-accent mb-2 d-inline-block" style="font-size: 0.8rem; padding: 0.35em 0.65em; background-color: rgba(225, 29, 72, 0.15); color: #FDA4AF; border: 1px solid rgba(225, 29, 72, 0.3);">DIGITAL IDENTITY</span>
                        <h2 class="mb-2" style="color: #ffffff; font-weight: 700; font-size: 2.1rem; letter-spacing: -0.5px;">
                            Digital Visiting Card <span style="background: linear-gradient(90deg, #9333EA, #E11D48); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">(DVC)</span>
                        </h2>
                        <p style="line-height: 1.5; color: rgba(255,255,255,0.8); font-size: 0.95rem;" class="mb-3">
                            A modern interactive <strong style="color: #E11D48; font-weight: 600;">digital business card</strong> platform enabling 
                            <span style="color: #D8B4FE; font-weight: 600;">professionals &amp; sales teams</span> to share profiles, 
                            <span style="color: #D8B4FE; font-weight: 600;">social links</span>, 
                            <span style="color: #D8B4FE; font-weight: 600;">products</span>, and 
                            <span style="color: #D8B4FE; font-weight: 600;">contact details</span> instantaneously via 
                            <strong style="color: #E11D48; font-weight: 600;">QR code</strong> or 
                            <strong style="color: #E11D48; font-weight: 600;">NFC</strong>.
                        </p>
                        <a href="https://premiumdvc.com/" target="_blank" rel="noopener noreferrer" class="btn-primary-custom btn-dvc-cta">Create Card <i class="bi bi-arrow-right"></i></a>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 d-flex flex-column justify-content-center p-0">
                <img src="assets/images/digital-visiting-card-product.png" alt="Digital Visiting Card Product UI" class="img-fluid w-100" style="height: auto; object-fit: contain; display: block;">
            </div>
        </div>
    </div>
</section>

<style>
/* Apna Broadcast Custom CTA */
.btn-apna-cta {
    background-color: #25D366 !important;
    border-color: #25D366 !important;
    color: #fff !important;
    transition: all 0.3s ease !important;
}
.btn-apna-cta:hover {
    background-color: #128C7E !important;
    border-color: #128C7E !important;
    color: #fff !important;
}

/* DVC Custom CTA */
.btn-dvc-cta {
    background: linear-gradient(90deg, #9333EA, #E11D48) !important;
    border: none !important;
    color: #fff !important;
    transition: all 0.3s ease !important;
}
.btn-dvc-cta:hover {
    background: linear-gradient(90deg, #7E22CE, #BE123C) !important;
    color: #fff !important;
    opacity: 0.9;
}

/* Apna Glass Panel Styles */
.apna-glass-panel {
    background: linear-gradient(135deg, rgba(5, 30, 15, 0.9) 0%, rgba(2, 11, 5, 0.95) 100%);
    backdrop-filter: blur(16px);
    -webkit-backdrop-filter: blur(16px);
    border-right: 1px solid rgba(37, 211, 102, 0.15);
    position: relative;
    overflow: hidden;
    padding: 2rem 2.5rem;
    height: 100%;
    display: flex;
    flex-direction: column;
    justify-content: center;
    box-shadow: inset 0 0 60px rgba(37, 211, 102, 0.05);
}

.apna-glass-panel::before {
    content: '';
    position: absolute;
    top: -50%;
    left: -50%;
    width: 200%;
    height: 200%;
    background: radial-gradient(circle at 30% 70%, rgba(37, 211, 102, 0.1), transparent 60%);
    animation: glassLightMove 8s infinite alternate ease-in-out;
    z-index: 0;
}

.apna-glass-streak-1 {
    position: absolute;
    top: -10%;
    left: -20%;
    width: 150%;
    height: 150%;
    border-radius: 50%;
    box-shadow: inset 0 0 40px rgba(37, 211, 102, 0.15);
    transform: scaleY(0.4) rotate(-15deg);
    animation: glassStreak1 10s infinite alternate ease-in-out;
    pointer-events: none;
    z-index: 1;
}

.apna-glass-streak-2 {
    position: absolute;
    bottom: -20%;
    right: -30%;
    width: 140%;
    height: 140%;
    border-radius: 50%;
    box-shadow: inset 0 0 50px rgba(37, 211, 102, 0.1);
    transform: scaleX(0.6) rotate(20deg);
    animation: glassStreak2 8s infinite alternate-reverse ease-in-out;
    pointer-events: none;
    z-index: 1;
}

@keyframes glassLightMove {
    0% { transform: translate(0, 0) scale(1); }
    100% { transform: translate(5%, -5%) scale(1.1); }
}
@keyframes glassStreak1 {
    0% { transform: scaleY(0.4) rotate(-15deg) translate(0, 0); }
    100% { transform: scaleY(0.45) rotate(-10deg) translate(30px, 15px); }
}
@keyframes glassStreak2 {
    0% { transform: scaleX(0.6) rotate(20deg) translate(0, 0); }
    100% { transform: scaleX(0.65) rotate(25deg) translate(-20px, -20px); }
}

/* DVC Glass Panel Styles */
.dvc-glass-panel {
    background: linear-gradient(135deg, rgba(36, 16, 61, 0.9) 0%, rgba(22, 11, 45, 0.95) 100%);
    backdrop-filter: blur(16px);
    -webkit-backdrop-filter: blur(16px);
    border-left: 1px solid rgba(213, 26, 99, 0.15);
    position: relative;
    overflow: hidden;
    padding: 2rem 2.5rem;
    height: 100%;
    display: flex;
    flex-direction: column;
    justify-content: center;
    box-shadow: inset 0 0 60px rgba(139, 30, 114, 0.1);
}

.dvc-glass-panel::before {
    content: '';
    position: absolute;
    top: -50%;
    left: -50%;
    width: 200%;
    height: 200%;
    background: radial-gradient(circle at 70% 30%, rgba(147, 51, 234, 0.15), transparent 60%);
    animation: glassLightMove 8s infinite alternate-reverse ease-in-out;
    z-index: 0;
}

.dvc-glass-streak-1 {
    position: absolute;
    top: -10%;
    right: -20%;
    width: 150%;
    height: 150%;
    border-radius: 50%;
    box-shadow: inset 0 0 40px rgba(225, 29, 72, 0.15);
    transform: scaleY(0.4) rotate(15deg);
    animation: dvcGlassStreak1 10s infinite alternate ease-in-out;
    pointer-events: none;
    z-index: 1;
}

.dvc-glass-streak-2 {
    position: absolute;
    bottom: -20%;
    left: -30%;
    width: 140%;
    height: 140%;
    border-radius: 50%;
    box-shadow: inset 0 0 50px rgba(147, 51, 234, 0.15);
    transform: scaleX(0.6) rotate(-20deg);
    animation: dvcGlassStreak2 8s infinite alternate-reverse ease-in-out;
    pointer-events: none;
    z-index: 1;
}

@keyframes dvcGlassStreak1 {
    0% { transform: scaleY(0.4) rotate(15deg) translate(0, 0); }
    100% { transform: scaleY(0.45) rotate(10deg) translate(-30px, 15px); }
}
@keyframes dvcGlassStreak2 {
    0% { transform: scaleX(0.6) rotate(-20deg) translate(0, 0); }
    100% { transform: scaleX(0.65) rotate(-25deg) translate(20px, -20px); }
}
</style>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
