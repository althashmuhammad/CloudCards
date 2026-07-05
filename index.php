<?php

require_once 'config/config.php';

$pageTitle = 'CloudCard — Your Professional Digital Identity';
include 'includes/header.php';
include 'includes/navbar.php';
?>

<style>
/* Landing Page Specific Overrides */
body {
    background: #FAFBFC;
}
.navbar {
    background: #ffffff;
    border-bottom: 1px solid #f1f5f9;
}
.nav-actions-public {
    display: flex;
    align-items: center;
    gap: 16px;
}
.nav-login-link {
    font-size: 0.9rem;
    font-weight: 500;
    color: #475569;
}
.btn-get-started {
    background: #2563EB;
    box-shadow: none;
    border-radius: 99px;
    padding: 8px 20px;
}

.hero { padding: 80px 0 60px; background: none; }
.hero::before { display: none; }

.landing-badge {
    background: #eff6ff;
    color: #3b82f6;
    border: 1px solid #bfdbfe;
    font-size: 0.75rem;
    padding: 6px 16px;
    border-radius: 99px;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    margin-bottom: 24px;
    font-weight: 600;
}
.landing-badge svg { width: 12px; height: 12px; fill: currentColor; }

.landing-hero-title {
    font-size: clamp(2.5rem, 6vw, 4rem);
    color: #0f172a;
    letter-spacing: -0.03em;
    margin-bottom: 16px;
    line-height: 1.1;
}
.text-blue { color: #2563EB; }

.mobile-only { display: none; }
.desktop-only { display: inline; }

.landing-hero-sub {
    font-size: clamp(1rem, 2vw, 1.25rem);
    color: #64748b;
    margin: 0 auto 40px;
    max-width: 500px;
}

.hero-buttons {
    display: flex;
    gap: 12px;
    justify-content: center;
    flex-direction: row;
}

.btn-hero {
    border-radius: 12px;
    padding: 14px 28px;
    font-size: 1rem;
    font-weight: 600;
    justify-content: center;
}
.btn-hero-primary {
    background: #2563EB;
    box-shadow: none;
}
.btn-hero-primary:hover {
    background: #1d4ed8;
    transform: none;
    box-shadow: none;
}
.btn-hero-secondary {
    background: #ffffff;
    color: #334155;
    border: 1px solid #e2e8f0;
    box-shadow: none;
}
.btn-hero-secondary:hover {
    border-color: #cbd5e1;
    color: #0f172a;
    transform: none;
    box-shadow: none;
}

.hero-url-preview-pill {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 10px 24px;
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 99px;
    color: #64748b;
    font-size: 0.9rem;
    margin-top: 48px;
    box-shadow: 0 4px 6px rgba(0,0,0,0.02);
}
.dot-green {
    width: 6px;
    height: 6px;
    background: #10b981;
    border-radius: 50%;
}

.landing-features-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 20px;
    padding: 60px 0;
}
.landing-feature-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 16px;
    padding: 32px 24px;
    text-align: left;
    box-shadow: 0 4px 20px rgba(0,0,0,0.03);
}
.landing-feature-icon {
    width: 40px;
    height: 40px;
    background: #eff6ff;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 20px;
    color: #3b82f6;
}
.landing-feature-icon svg { width: 20px; height: 20px; }
.landing-feature-card h3 { font-size: 1rem; color: #0f172a; margin-bottom: 8px; font-weight: 700; }
.landing-feature-card p { font-size: 0.85rem; color: #64748b; line-height: 1.6; }

.landing-cta-wrapper {
    padding: 40px 0 80px;
}
.landing-cta-block {
    background: #2563EB;
    border-radius: 24px;
    padding: 60px 40px;
    text-align: center;
    max-width: 800px;
    margin: 0 auto;
}
.landing-cta-block h2 {
    color: #ffffff;
    font-size: 2rem;
    margin-bottom: 12px;
}
.landing-cta-block p {
    color: rgba(255,255,255,0.9);
    font-size: 1rem;
    margin-bottom: 32px;
}
.btn-cta {
    background: #ffffff;
    color: #0f172a;
    border-radius: 99px;
    padding: 14px 28px;
    box-shadow: none;
    font-weight: 600;
}
.btn-cta:hover { background: #f8fafc; transform: none; box-shadow: none; }

.landing-footer {
    border-top: 1px solid #f1f5f9;
    padding: 24px 0;
    text-align: center;
    color: #94a3b8;
    font-size: 0.85rem;
}

@media (max-width: 768px) {
    .hero { padding: 40px 0 30px; }
    .nav-login-link { font-size: 0.8rem; }
    .btn-get-started { padding: 6px 12px; font-size: 0.8rem; }
    .logo { font-size: 1.1rem; }
    
    .landing-features-grid { grid-template-columns: 1fr; gap: 16px; padding: 40px 0; }
    .hero-buttons { flex-direction: column; width: 100%; max-width: 320px; margin: 0 auto; gap: 12px; }
    .btn-hero { width: 100%; padding: 12px 20px; font-size: 0.95rem; }
    .landing-cta-block { padding: 40px 24px; border-radius: 20px; }
    
    .mobile-only { display: inline; }
    .desktop-only { display: none; }
    
    .landing-hero-title { font-size: 2.2rem; line-height: 1.1; }
    .landing-hero-sub { font-size: 0.95rem; margin-bottom: 24px; }
    .landing-badge { padding: 4px 12px; font-size: 0.7rem; margin-bottom: 16px; border-radius: 99px; }
    
    .hero-url-preview-pill {
        margin-top: 32px;
        padding: 8px 16px;
        font-size: 0.8rem;
    }
}
</style>

<section class="hero">
    <div class="container hero-content text-center">
        <span class="landing-badge">
            <svg viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
            Free forever - No credit card required
        </span>
        <h1 class="landing-hero-title">Create Your Cloud<span class="desktop-only"> Card</span><br class="mobile-only"><span class="mobile-only">Card<br></span><span class="desktop-only"><br></span><span class="text-blue">for Free</span></h1>
        <p class="landing-hero-sub">Your Resume. Your Portfolio. Your Digital Identity.</p>
        <div class="hero-buttons">
            <a href="<?= BASE_URL ?>register.php" class="btn btn-hero btn-hero-primary">Create Free Card <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="margin-left:4px"><path d="M9 18l6-6-6-6"/></svg></a>
            <a href="<?= BASE_URL ?>login.php" class="btn btn-hero btn-hero-secondary">Login</a>
        </div>
        <div class="hero-url-preview-pill">
            <span class="dot-green"></span> johndoe.cloudcard.com
        </div>
    </div>
</section>

<section class="container">
    <div class="landing-features-grid">
        <div class="landing-feature-card">
            <div class="landing-feature-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"></path><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"></path></svg>
            </div>
            <h3>Share with one link</h3>
            <p>Your own username.cloudcard.com URL, live instantly.</p>
        </div>
        <div class="landing-feature-card">
            <div class="landing-feature-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
            </div>
            <h3>Professional profile</h3>
            <p>Resume, portfolio, and bio unified in one clean page.</p>
        </div>
        <div class="landing-feature-card">
            <div class="landing-feature-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><line x1="2" y1="12" x2="22" y2="12"></line><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"></path></svg>
            </div>
            <h3>Personal subdomain</h3>
            <p>Your name, your brand &mdash; a URL that's entirely yours.</p>
        </div>
        <div class="landing-feature-card">
            <div class="landing-feature-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="5" y="2" width="14" height="20" rx="2" ry="2"></rect><line x1="12" y1="18" x2="12.01" y2="18"></line></svg>
            </div>
            <h3>Mobile friendly</h3>
            <p>Pixel-perfect on every screen size and device.</p>
        </div>
    </div>
</section>

<section class="landing-cta-wrapper">
    <div class="container">
        <div class="landing-cta-block">
            <h2>Ready to stand out?</h2>
            <p>Join thousands of professionals sharing their Cloud Card every day.</p>
            <a href="<?= BASE_URL ?>register.php" class="btn btn-cta">Create your free card <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="margin-left:4px"><path d="M9 18l6-6-6-6"/></svg></a>
        </div>
    </div>
</section>

<footer class="landing-footer">
    <div class="container">
        <p>&copy; 2025 Cloud Card - Built for professionals everywhere</p>
    </div>
</footer>

<?php include 'includes/footer.php'; ?>
