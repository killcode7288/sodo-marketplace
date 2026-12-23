<?php // views/worker/dashboard.php - Worker dashboard view (sidebar + 6 tabs) ?>
<div id="worker-wrapper" class="app-view container py-4">
    <div class="row g-4">
        <!-- Sidebar -->
        <div class="col-lg-3">
            <div class="dashboard-card p-3 shadow-sm">
                <div class="text-center pb-3 mb-3 border-bottom">
                    <img src="" id="work-sidebar-avatar" class="rounded-circle mx-auto mb-2 object-fit-cover shadow-sm" style="width: 80px; height: 80px;" alt="Worker Avatar">
                    <h5 class="fw-bold mb-1" id="work-sidebar-name">Worker Name</h5>
                    <span class="badge bg-warning-subtle text-warning-emphasis fw-semibold mb-1" id="work-sidebar-skill">Skill</span>
                    <div id="work-sidebar-status-badge"></div>
                </div>
                <nav class="nav flex-column">
                    <a href="#" class="sidebar-link work-nav-link" id="nav-work-home" onclick="showWorkerTab('home'); return false;"><i class="fas fa-home"></i> Dashboard Home</a>
                    <a href="#" class="sidebar-link work-nav-link" id="nav-work-available" onclick="showWorkerTab('available'); return false;"><i class="fas fa-briefcase"></i> Available Jobs</a>
                    <a href="#" class="sidebar-link work-nav-link" id="nav-work-assigned" onclick="showWorkerTab('assigned'); return false;"><i class="fas fa-tasks"></i> Assigned Jobs</a>
                    <a href="#" class="sidebar-link work-nav-link" id="nav-work-earnings" onclick="showWorkerTab('earnings'); return false;"><i class="fas fa-wallet"></i> Earnings</a>
                    <a href="#" class="sidebar-link work-nav-link" id="nav-work-reviews" onclick="showWorkerTab('reviews'); return false;"><i class="fas fa-star"></i> My Reviews</a>
                    <a href="#" class="sidebar-link work-nav-link" id="nav-work-profile" onclick="showWorkerTab('profile'); return false;"><i class="fas fa-user-cog"></i> Profile Settings</a>
                    <hr class="my-2">
                    <a href="#" class="sidebar-link text-danger" onclick="handleLogout(); return false;"><i class="fas fa-sign-out-alt text-danger"></i> Logout</a>
                </nav>
            </div>
        </div>

        <!-- Main Content Area -->
        <div class="col-lg-9">
            <!-- Tab 1: Dashboard Home -->
            <div id="work-tab-home" class="work-tab-content">
                <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
                    <div>
                        <h3 class="fw-bold mb-1">Worker Dashboard</h3>
                        <p class="text-muted mb-0">Manage your assigned tasks, track earnings, and update job statuses.</p>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <span class="fw-medium text-muted small">Availability:</span>
                        <select id="work-status-toggle" class="form-select form-select-sm w-auto fw-semibold" onchange="toggleWorkerStatus(this.value)">
                            <option value="Active">Active / Available</option>
                            <option value="Busy">Busy</option>
                        </select>
                    </div>
                </div>
                <div class="row g-4 mb-4">
                    <div class="col-md-4"><div class="dashboard-card p-4 border-start border-primary border-4 shadow-sm"><h6 class="text-muted fw-semibold mb-2">Assigned Jobs</h6><h2 class="fw-bold mb-0" id="work-stat-assigned">0</h2></div></div>
                    <div class="col-md-4"><div class="dashboard-card p-4 border-start border-success border-4 shadow-sm"><h6 class="text-muted fw-semibold mb-2">Completed Jobs</h6><h2 class="fw-bold mb-0" id="work-stat-completed">0</h2></div></div>
                    <div class="col-md-4"><div class="dashboard-card p-4 border-start border-warning border-4 shadow-sm"><h6 class="text-muted fw-semibold mb-2">Total Earnings</h6><h2 class="fw-bold mb-0" id="work-stat-earnings">GH&#8373; 0.00</h2></div></div>
                </div>
                <div class="dashboard-card p-4 shadow-sm mb-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="fw-bold mb-0">Active Assigned Tasks</h5>
                        <a href="#" onclick="showWorkerTab('assigned'); return false;" class="text-brand text-decoration-none small fw-semibold">View All</a>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light"><tr><th>Job Title</th><th>Customer</th><th>Address</th><th>Status</th><th>Actions</th></tr></thead>
                            <tbody id="work-active-jobs-table"></tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Tab 2: Available Jobs -->
            <div id="work-tab-available" class="work-tab-content" style="display: none;">
                <div class="dashboard-card p-4 shadow-sm">
                    <h4 class="fw-bold mb-1">Available Jobs in Your Area</h4>
                    <p class="text-muted mb-4">Jobs matching your skills and location assigned by admin or pending acceptance.</p>
                    <div id="work-available-list" class="row g-4"></div>
                </div>
            </div>

            <!-- Tab 3: Assigned Jobs -->
            <div id="work-tab-assigned" class="work-tab-content" style="display: none;">
                <div class="dashboard-card p-4 shadow-sm">
                    <h4 class="fw-bold mb-4">All Assigned Jobs</h4>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light"><tr><th>ID</th><th>Job Title</th><th>Customer</th><th>Address</th><th>Date</th><th>Status</th><th>Update Status</th><th>Details</th></tr></thead>
                            <tbody id="work-all-assigned-table"></tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Tab 4: Earnings -->
            <div id="work-tab-earnings" class="work-tab-content" style="display: none;">
                <div class="dashboard-card p-4 shadow-sm mb-4">
                    <h4 class="fw-bold mb-4">Earnings Dashboard</h4>
                    <div class="row g-4 mb-4">
                        <div class="col-md-6">
                            <div class="p-4 bg-success-subtle rounded-4 border border-success-subtle">
                                <h6 class="text-success-emphasis fw-bold mb-1">Net Payout Available</h6>
                                <h2 class="display-6 fw-bold text-success-emphasis mb-0" id="work-earnings-net">GH&#8373; 0.00</h2>
                                <p class="small text-success-emphasis mb-0 mt-2"><i class="fas fa-check-circle me-1"></i> Ready for withdrawal</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="p-4 bg-slate-100 rounded-4 border border-slate-200">
                                <h6 class="text-muted fw-bold mb-1">Completed Tasks Count</h6>
                                <h2 class="display-6 fw-bold text-slate-800 mb-0" id="work-earnings-count">0</h2>
                                <p class="small text-muted mb-0 mt-2">Average payout per task: GH&#8373; 1,500.00</p>
                            </div>
                        </div>
                    </div>
                    <h5 class="fw-bold mb-3">Completed Jobs History</h5>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light"><tr><th>Job ID</th><th>Title</th><th>Customer</th><th>Completion Date</th><th>Amount Earned</th></tr></thead>
                            <tbody id="work-earnings-table"></tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Tab 5: Reviews -->
            <div id="work-tab-reviews" class="work-tab-content" style="display: none;">
                <div class="dashboard-card p-4 shadow-sm">
                    <h4 class="fw-bold mb-1">Customer Reviews</h4>
                    <p class="text-muted mb-4">Feedback and ratings received from your clients.</p>
                    <div id="work-reviews-list" class="row g-4"></div>
                </div>
            </div>

            <!-- Tab 6: Profile Settings -->
            <div id="work-tab-profile" class="work-tab-content" style="display: none;">
                <div class="dashboard-card p-4 shadow-sm max-w-2xl">
                    <h4 class="fw-bold mb-4">Worker Profile Settings</h4>
                    <form onsubmit="handleWorkerProfileUpdate(event)">
                        <div class="row g-3">
                            <div class="col-md-6"><label class="form-label fw-medium">Full Name</label><input type="text" id="work-prof-name" class="form-control py-2" required></div>
                            <div class="col-md-6"><label class="form-label fw-medium">Email Address</label><input type="email" id="work-prof-email" class="form-control py-2" required disabled></div>
                            <div class="col-md-6"><label class="form-label fw-medium">Phone Number</label><input type="tel" id="work-prof-phone" class="form-control py-2" required></div>
                            <div class="col-md-6"><label class="form-label fw-medium">Working Location</label><select id="work-prof-location" class="form-select py-2" required>
                                <option value="Accra">Accra</option>
                                <option value="Kumasi">Kumasi</option>
                                <option value="Tema">Tema</option>
                                <option value="Takoradi">Takoradi</option>
                            </select></div>
                            <div class="col-md-6"><label class="form-label fw-medium">Primary Skill</label><select id="work-prof-skill" class="form-select py-2" required>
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
                            </select></div>
                            <div class="col-md-6"><label class="form-label fw-medium">Profile Image URL</label><input type="url" id="work-prof-photo" class="form-control py-2" required></div>
                            <div class="col-12"><label class="form-label fw-medium">Bio / Experience</label><textarea id="work-prof-bio" class="form-control py-2" rows="3" required></textarea></div>
                            <div class="col-12 mt-4"><button type="submit" class="btn btn-brand py-2 px-4">Save Changes</button></div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
