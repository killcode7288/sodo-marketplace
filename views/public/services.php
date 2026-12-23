<?php // views/public/services.php - Services list view ?>
<section id="view-services" class="app-view py-5 container">
    <div class="text-center max-w-2xl mx-auto mb-5">
        <h1 class="display-5 fw-bold mb-3">Our Services</h1>
        <p class="lead text-muted">Browse our comprehensive list of skilled professional services. Book instantly or request a custom quote.</p>
        <div class="input-group input-group-lg mt-4 max-w-xl mx-auto shadow-sm">
            <span class="input-group-text bg-white border-end-0"><i class="fas fa-search text-muted"></i></span>
            <input type="text" id="services-filter-input" class="form-control border-start-0 shadow-none" placeholder="Filter services..." onkeyup="filterServicesList()">
        </div>
    </div>
    <div class="row g-4" id="all-services-grid"></div>
</section>
