<?php
// includes/navbar.php - Top navigation bar
?>
<nav class="navbar navbar-expand-lg site-navbar py-3 sticky-top" style="top: 0; z-index: 1040;">
    <div class="container-fluid px-3 px-md-4 px-xl-5 position-relative">
        <a class="navbar-brand d-flex align-items-center gap-2" href="#" onclick="navigateTo('home'); return false;" aria-label="SODO Marketplace home">
            <img src="assets/images/sodo-logo.svg" class="brand-logo-img" alt="SODO Marketplace logo">
            <span>SODO <span class="text-brand">Marketplace</span></span>
        </a>
        <div class="d-flex align-items-center gap-2 site-navbar-actions order-lg-3">
            <!-- Mobile-only compact auth CTA -->
            <div id="mobile-auth-cta" class="d-flex d-lg-none align-items-center gap-2"></div>
            <!-- Desktop-only auth CTA (always visible, no hamburger required) -->
            <div id="desktop-auth-cta" class="d-none d-lg-flex align-items-center gap-2"></div>
            <button class="theme-toggle" type="button" onclick="toggleDarkMode()" aria-label="Toggle dark mode" aria-pressed="false">
                <i id="theme-toggle-icon" class="fas fa-moon"></i>
            </button>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
        </div>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0 fw-medium">
                <li class="nav-item"><a class="nav-link" href="#" onclick="navigateTo('home'); closeMobileNav(); return false;">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="#" onclick="navigateTo('services'); closeMobileNav(); return false;">Services</a></li>
                <li class="nav-item"><a class="nav-link" href="#" onclick="navigateTo('about'); closeMobileNav(); return false;">About Us</a></li>
                <li class="nav-item"><a class="nav-link" href="#" onclick="navigateTo('contact'); closeMobileNav(); return false;">Contact</a></li>
            </ul>
            <!-- Hamburger-only auth section (mobile users who open the menu) -->
            <div class="d-flex d-lg-none align-items-center gap-3" id="auth-nav-section">
                <!-- Dynamic Auth Content inserted here via JS -->
            </div>
        </div>
    </div>
</nav>

<!-- TOAST NOTIFICATIONS -->
<div class="toast-container position-fixed bottom-0 end-0 p-3">
    <div id="liveToast" class="toast align-items-center text-bg-primary border-0" role="alert" aria-live="assertive" aria-atomic="true">
        <div class="d-flex">
            <div class="toast-body" id="toastMessage">Notification message</div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
    </div>
</div>
