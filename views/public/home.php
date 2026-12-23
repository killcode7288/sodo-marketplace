<?php // views/public/home.php - Home page view ?>
<section id="view-home" class="app-view active fade-in-up">
    <!-- Hero Section -->
    <div class="hero-section text-center">
        <div class="hero-bg-blob-1"></div>
        <div class="hero-bg-blob-2"></div>

        <div class="floating-badge floating-badge-1 d-none d-md-flex">
            <i class="fas fa-shield-alt text-brand fs-5"></i>
            <span>100% Verified Professionals</span>
        </div>
        <div class="floating-badge floating-badge-2 d-none d-md-flex">
            <i class="fas fa-bolt text-warning fs-5"></i>
            <span>Under 30 Min Response</span>
        </div>

        <div class="container max-w-4xl mx-auto px-4 position-relative z-10">
            <span class="badge bg-primary-subtle text-primary px-3 py-2 rounded-pill fw-semibold mb-4 d-inline-block fade-in-up" style="animation-delay: 0.1s;"><i class="fas fa-star text-warning me-1"></i> #1 Local Skilled Services Platform</span>
            <h1 class="display-4 fw-bold mb-4 fade-in-up" style="animation-delay: 0.2s;">Professional Local Services,<br>On Demand & On Budget</h1>
            <p class="lead mb-5 text-slate-300 max-w-2xl mx-auto fade-in-up" style="animation-delay: 0.3s;">Instantly connect with top-rated plumbers, electricians, carpenters, cleaners, and skilled experts right in your neighborhood.</p>

            <!-- Search Bar Card -->
            <div class="glass-search-card p-2 max-w-3xl mx-auto text-dark text-start fade-in-up pulse-active" style="animation-delay: 0.4s;">
                <div class="card-body p-2">
                    <form class="row g-2 align-items-center" onsubmit="handleServiceSearch(event)">
                        <div class="col-md-5">
                            <div class="input-group input-group-lg border-0">
                                <span class="input-group-text bg-transparent border-0 text-muted"><i class="fas fa-search text-brand"></i></span>
                                <input type="text" id="search-keyword" class="form-control border-0 bg-transparent shadow-none form-control-lg fw-medium" placeholder="What service do you need? (e.g. Plumbing)">
                            </div>
                        </div>
                        <div class="col-md-4 border-start border-secondary-subtle d-none d-md-block">
                            <div class="input-group input-group-lg border-0">
                                <span class="input-group-text bg-transparent border-0 text-muted"><i class="fas fa-map-marker-alt text-brand"></i></span>
                                <select id="search-location" class="form-select border-0 bg-transparent shadow-none form-control-lg text-muted fw-medium">
                                    <option value="">All Locations</option>
                                    <option value="Accra">Accra</option>
                                    <option value="Kumasi">Kumasi</option>
                                    <option value="Tema">Tema</option>
                                    <option value="Takoradi">Takoradi</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <button type="submit" class="btn btn-brand w-100 btn-lg rounded-4 py-3 fw-bold shadow"><i class="fas fa-search me-2"></i>Find Pro</button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="mt-4 d-flex justify-content-center gap-4 flex-wrap fs-6 text-slate-200 fw-medium fade-in-up" style="animation-delay: 0.5s;">
                <span class="d-flex align-items-center"><i class="fas fa-check-circle text-success me-2 fs-5"></i> Background Checked</span>
                <span class="d-flex align-items-center"><i class="fas fa-check-circle text-success me-2 fs-5"></i> Upfront Pricing</span>
                <span class="d-flex align-items-center"><i class="fas fa-check-circle text-success me-2 fs-5"></i> 100% Satisfaction Guarantee</span>
            </div>
        </div>
    </div>

    <!-- Popular Categories Section -->
    <div class="container py-5 my-4">
        <div class="d-flex justify-content-between align-items-end mb-4">
            <div>
                <h2 class="fw-bold mb-1">Popular Service Categories</h2>
                <p class="text-muted mb-0">Choose from our most requested skilled local services</p>
            </div>
            <a href="#" onclick="navigateTo('services'); return false;" class="btn btn-brand-outline">View All Services <i class="fas fa-arrow-right ms-1"></i></a>
        </div>
        <div class="row g-4" id="home-categories-grid"></div>
    </div>

    <!-- How It Works Section -->
    <div class="bg-slate-100 py-5">
        <div class="container py-5">
            <div class="text-center max-w-2xl mx-auto mb-5">
                <span class="badge bg-primary-subtle text-primary px-3 py-1 rounded-pill fw-semibold mb-2">Simple Process</span>
                <h2 class="fw-bold mb-2">How SODO Marketplace Works</h2>
                <p class="text-muted">Get your job done in 4 simple steps with complete peace of mind.</p>
            </div>
            <div class="row g-4 text-center position-relative">
                <div class="col-md-3"><div class="step-card h-100 border-0"><div class="icon-box mx-auto mb-4 bg-primary-subtle text-brand fs-3 fw-bold shadow-sm">1</div><h5 class="fw-bold mb-2">Request Service</h5><p class="text-muted small mb-0">Choose a category, describe your issue, upload photos, and set your location.</p></div></div>
                <div class="col-md-3"><div class="step-card h-100 border-0"><div class="icon-box mx-auto mb-4 bg-primary-subtle text-brand fs-3 fw-bold shadow-sm">2</div><h5 class="fw-bold mb-2">Get Assigned</h5><p class="text-muted small mb-0">Our admin matches you with the best verified professional worker nearby.</p></div></div>
                <div class="col-md-3"><div class="step-card h-100 border-0"><div class="icon-box mx-auto mb-4 bg-primary-subtle text-brand fs-3 fw-bold shadow-sm">3</div><h5 class="fw-bold mb-2">Pro Arrives</h5><p class="text-muted small mb-0">The assigned worker accepts the job, arrives at your location, and finishes the task.</p></div></div>
                <div class="col-md-3"><div class="step-card h-100 border-0"><div class="icon-box mx-auto mb-4 bg-primary-subtle text-brand fs-3 fw-bold shadow-sm">4</div><h5 class="fw-bold mb-2">Rate & Review</h5><p class="text-muted small mb-0">Inspect the completed work and leave a rating to help maintain community quality.</p></div></div>
            </div>
        </div>
    </div>

    <!-- Featured Workers Section -->
    <div class="container py-5 my-4">
        <div class="text-center max-w-2xl mx-auto mb-5">
            <h2 class="fw-bold mb-2">Featured Top-Rated Workers</h2>
            <p class="text-muted">Meet some of our highest rated, background-checked service professionals.</p>
        </div>
        <div class="row g-4" id="home-featured-workers"></div>
    </div>

    <!-- Testimonials Section -->
    <div class="bg-white py-5 border-top border-bottom">
        <div class="container py-4">
            <div class="text-center max-w-2xl mx-auto mb-5">
                <h2 class="fw-bold mb-2">What Our Customers Say</h2>
                <p class="text-muted">Real reviews from verified homeowners and businesses.</p>
            </div>
            <div class="row g-4" id="home-testimonials"></div>
        </div>
    </div>

    <!-- Become a Worker CTA -->
    <div class="container py-5 my-4">
        <div class="card cta-gradient-box text-white rounded-4 border-0 overflow-hidden shadow-lg position-relative">
            <div class="row g-0 align-items-center position-relative z-1">
                <div class="col-lg-8 p-5">
                    <span class="badge bg-white text-dark px-3 py-1 rounded-pill fw-bold mb-3 shadow-sm"><i class="fas fa-briefcase text-brand me-1"></i> Career Opportunities</span>
                    <h2 class="display-6 fw-bold mb-3">Are you a skilled professional?</h2>
                    <p class="lead mb-4 opacity-90 max-w-xl">Join SODO Marketplace today. Get access to hundreds of local jobs, manage your schedule, and grow your earnings with zero marketing effort.</p>
                    <div class="d-flex gap-3 flex-wrap">
                        <button onclick="navigateTo('register-worker')" class="btn btn-light btn-lg fw-bold text-brand px-4 py-3 shadow">Register as a Worker</button>
                        <button onclick="navigateTo('about')" class="btn btn-outline-light btn-lg px-4 py-3">Learn More</button>
                    </div>
                </div>
                <div class="col-lg-4 d-none d-lg-block text-center p-4">
                    <div class="position-relative d-inline-block">
                        <img src="https://images.unsplash.com/photo-1540555700478-4be289fbecef?auto=format&fit=crop&w=600&q=80" class="img-fluid rounded-circle shadow-lg border border-4 border-white" alt="Skilled Worker" style="width: 280px; height: 280px; object-fit: cover; transition: transform 0.5s ease;" onmouseover="this.style.transform='scale(1.08)'" onmouseout="this.style.transform='scale(1)'">
                        <div class="position-absolute bottom-0 end-0 bg-white text-dark px-3 py-2 rounded-pill shadow fw-bold small d-flex align-items-center gap-1">
                            <i class="fas fa-check-circle text-success"></i> Verified Pro
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
