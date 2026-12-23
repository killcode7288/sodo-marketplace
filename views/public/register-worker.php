<?php // views/public/register-worker.php - Worker signup view ?>
<section id="view-register-worker" class="app-view py-5 container">
    <div class="max-w-2xl mx-auto card border border-slate-200 rounded-4 shadow-sm p-4 p-md-5 my-4">
        <div class="text-center mb-4">
            <h2 class="fw-bold mb-1">Worker & Service Provider Registration</h2>
            <p class="text-muted small mb-0">Join our network of elite service professionals and grow your business</p>
        </div>
        <form onsubmit="handleWorkerRegisterSubmit(event)">
            <h5 class="fw-bold mb-3 pb-2 border-bottom text-slate-700 fs-6"><i class="fas fa-user me-2"></i>1. Personal Information</h5>
            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <label class="form-label fw-medium">Full Name</label>
                    <input type="text" id="reg-work-name" class="form-control py-2" required placeholder="Kwame Mensah">
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-medium">Email Address</label>
                    <input type="email" id="reg-work-email" class="form-control py-2" required placeholder="kwame@example.com">
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-medium">Phone Number</label>
                    <input type="tel" id="reg-work-phone" class="form-control py-2" required placeholder="+233 24 000 0000">
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-medium">Password</label>
                    <input type="password" id="reg-work-password" class="form-control py-2" required placeholder="••••••••" minlength="6">
                </div>
            </div>

            <h5 class="fw-bold mb-3 pb-2 border-bottom text-slate-700 fs-6"><i class="fas fa-tools me-2"></i>2. Professional Profile</h5>
            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <label class="form-label fw-medium">Primary Skill / Service Category</label>
                    <select id="reg-work-skill" class="form-select py-2" required>
                        <option value="">Select Primary Service</option>
                        <option value="Plumbing">Plumbing</option>
                        <option value="Electrical">Electrical</option>
                        <option value="Carpentry">Carpentry</option>
                        <option value="Painting">Painting</option>
                        <option value="Cleaning">Cleaning</option>
                        <option value="AC Repair">AC Repair</option>
                        <option value="Mechanic">Mechanic</option>
                        <option value="Welder">Welder</option>
                        <option value="CCTV Installer">CCTV Installer</option>
                        <option value="Internet Technician">Internet Technician</option>
                        <option value="Appliance Repair">Appliance Repair</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-medium">Working Location / Area</label>
                    <select id="reg-work-location" class="form-select py-2" required>
                        <option value="">Select Working Area</option>
                        <option value="Accra">Accra</option>
                        <option value="Kumasi">Kumasi</option>
                        <option value="Tema">Tema</option>
                        <option value="Takoradi">Takoradi</option>
                    </select>
                </div>
                <div class="col-12">
                    <label class="form-label fw-medium">Professional Bio / Experience</label>
                    <textarea id="reg-work-bio" class="form-control py-2" rows="3" required placeholder="Briefly describe your years of experience, certifications, and specialties..."></textarea>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-medium">Profile Picture (URL)</label>
                    <input type="url" id="reg-work-photo" class="form-control py-2" placeholder="https://images.unsplash.com/..." value="https://images.unsplash.com/photo-1560250097-0b93528c311a?auto=format&fit=crop&w=256&q=80">
                    <div class="form-text">Default professional avatar provided.</div>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-medium">Verification ID / Document (URL)</label>
                    <input type="url" id="reg-work-doc" class="form-control py-2" placeholder="https://..." value="https://images.unsplash.com/photo-1618005182384-a83a8bd57fbe?auto=format&fit=crop&w=500&q=80">
                    <div class="form-text">Upload ID/License scan for admin approval.</div>
                </div>
            </div>

            <button type="submit" class="btn btn-brand w-100 py-2 mb-3">Submit Application</button>
            <p class="text-center text-muted small mb-0">Already registered? <a href="#" onclick="navigateTo('login'); return false;" class="text-brand fw-semibold text-decoration-none">Sign In</a></p>
        </form>
    </div>
</section>
