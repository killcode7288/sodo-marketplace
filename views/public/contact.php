<?php // views/public/contact.php - Contact view ?>
<section id="view-contact" class="app-view py-5 container">
    <div class="max-w-4xl mx-auto">
        <div class="text-center mb-5">
            <h1 class="display-5 fw-bold mb-3">Contact Us</h1>
            <p class="lead text-muted">Have questions, feedback, or need support? We're here to help.</p>
        </div>
        <div class="row g-5">
            <div class="col-md-5">
                <div class="card border-0 bg-slate-100 p-4 h-100 rounded-4">
                    <h4 class="fw-bold mb-4">Get in Touch</h4>
                    <div class="d-flex align-items-start gap-3 mb-4">
                        <div class="icon-box bg-white text-brand flex-shrink-0"><i class="fas fa-map-marker-alt"></i></div>
                        <div>
                            <h6 class="fw-bold mb-1">Office Address</h6>
                            <p class="text-muted small mb-0">123 Marketplace Ave, Accra, Greater Accra Region</p>
                        </div>
                    </div>
                    <div class="d-flex align-items-start gap-3 mb-4">
                        <div class="icon-box bg-white text-brand flex-shrink-0"><i class="fas fa-phone-alt"></i></div>
                        <div>
                            <h6 class="fw-bold mb-1">Phone Number</h6>
                            <p class="text-muted small mb-0">+233 20 000 0000</p>
                        </div>
                    </div>
                    <div class="d-flex align-items-start gap-3 mb-4">
                        <div class="icon-box bg-white text-brand flex-shrink-0"><i class="fas fa-envelope"></i></div>
                        <div>
                            <h6 class="fw-bold mb-1">Email Support</h6>
                            <p class="text-muted small mb-0">support@sodomarketplace.com</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-7">
                <div class="card border border-slate-200 p-4 rounded-4 shadow-sm">
                    <h4 class="fw-bold mb-4">Send us a Message</h4>
                    <form onsubmit="handleContactSubmit(event)">
                        <div class="mb-3">
                            <label class="form-label fw-medium">Your Name</label>
                            <input type="text" class="form-control" required placeholder="John Doe">
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-medium">Email Address</label>
                            <input type="email" class="form-control" required placeholder="john@example.com">
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-medium">Subject</label>
                            <input type="text" class="form-control" required placeholder="Service Inquiry">
                        </div>
                        <div class="mb-4">
                            <label class="form-label fw-medium">Message</label>
                            <textarea class="form-control" rows="5" required placeholder="How can we help you?"></textarea>
                        </div>
                        <button type="submit" class="btn btn-brand w-100 py-2">Send Message</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
