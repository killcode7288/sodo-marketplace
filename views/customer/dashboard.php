<?php // views/customer/dashboard.php - Customer dashboard view (sidebar + 5 tabs) ?>
<div id="customer-wrapper" class="app-view container py-4">
    <div class="row g-4">
        <!-- Sidebar -->
        <div class="col-lg-3">
            <div class="dashboard-card p-3 shadow-sm">
                <div class="text-center pb-3 mb-3 border-bottom">
                    <div class="bg-brand text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-2 fw-bold fs-4" style="width: 64px; height: 64px;" id="cust-sidebar-avatar">C</div>
                    <h5 class="fw-bold mb-1" id="cust-sidebar-name">Customer Name</h5>
                    <span class="badge bg-primary-subtle text-primary fw-semibold">Customer Account</span>
                </div>
                <nav class="nav flex-column">
                    <a href="#" class="sidebar-link cust-nav-link" id="nav-cust-home" onclick="showCustomerTab('home'); return false;"><i class="fas fa-home"></i> Dashboard Home</a>
                    <a href="#" class="sidebar-link cust-nav-link" id="nav-cust-request" onclick="showCustomerTab('request'); return false;"><i class="fas fa-plus-circle"></i> Request Service</a>
                    <a href="#" class="sidebar-link cust-nav-link" id="nav-cust-requests" onclick="showCustomerTab('requests'); return false;"><i class="fas fa-list-alt"></i> My Requests</a>
                    <a href="#" class="sidebar-link cust-nav-link" id="nav-cust-reviews" onclick="showCustomerTab('reviews'); return false;"><i class="fas fa-star"></i> Ratings & Reviews</a>
                    <a href="#" class="sidebar-link cust-nav-link" id="nav-cust-profile" onclick="showCustomerTab('profile'); return false;"><i class="fas fa-user-cog"></i> Profile Settings</a>
                    <hr class="my-2">
                    <a href="#" class="sidebar-link text-danger" onclick="handleLogout(); return false;"><i class="fas fa-sign-out-alt text-danger"></i> Logout</a>
                </nav>
            </div>
        </div>

        <!-- Main Content Area -->
        <div class="col-lg-9">
            <!-- Tab 1: Dashboard Home -->
            <div id="cust-tab-home" class="cust-tab-content">
                <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
                    <div>
                        <h3 class="fw-bold mb-1">Customer Dashboard</h3>
                        <p class="text-muted mb-0">Welcome back! Here is an overview of your service activity.</p>
                    </div>
                    <button class="btn btn-brand" onclick="showCustomerTab('request')"><i class="fas fa-plus me-2"></i>Book New Service</button>
                </div>
                <div class="row g-4 mb-4">
                    <div class="col-md-4"><div class="dashboard-card p-4 border-start border-primary border-4 shadow-sm"><h6 class="text-muted fw-semibold mb-2">Active Requests</h6><h2 class="fw-bold mb-0" id="cust-stat-active">0</h2></div></div>
                    <div class="col-md-4"><div class="dashboard-card p-4 border-start border-success border-4 shadow-sm"><h6 class="text-muted fw-semibold mb-2">Completed Jobs</h6><h2 class="fw-bold mb-0" id="cust-stat-completed">0</h2></div></div>
                    <div class="col-md-4"><div class="dashboard-card p-4 border-start border-warning border-4 shadow-sm"><h6 class="text-muted fw-semibold mb-2">Total Spent</h6><h2 class="fw-bold mb-0" id="cust-stat-spent">GH&#8373; 0.00</h2></div></div>
                </div>
                <div class="dashboard-card p-4 shadow-sm mb-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="fw-bold mb-0">Recent Service Requests</h5>
                        <a href="#" onclick="showCustomerTab('requests'); return false;" class="text-brand text-decoration-none small fw-semibold">View All</a>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light"><tr><th>Service</th><th>Category</th><th>Date</th><th>Status</th><th>Assigned Pro</th><th>Action</th></tr></thead>
                            <tbody id="cust-recent-requests-table"></tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Tab 2: Request Service -->
            <div id="cust-tab-request" class="cust-tab-content" style="display: none;">
                <div class="dashboard-card p-4 shadow-sm">
                    <h4 class="fw-bold mb-1">Request a Service</h4>
                    <p class="text-muted mb-4">Fill out the details below. Our admin will match you with the best available professional.</p>
                    <form onsubmit="handleCreateRequestSubmit(event)">
                        <div class="row g-4">
                            <div class="col-md-6"><label class="form-label fw-medium">Service Category</label><select id="req-category" class="form-select py-2" required></select></div>
                            <div class="col-md-6"><label class="form-label fw-medium">Problem / Job Title</label><input type="text" id="req-title" class="form-control py-2" required placeholder="e.g. Leaking kitchen sink pipe"></div>
                            <div class="col-12"><label class="form-label fw-medium">Detailed Description</label><textarea id="req-desc" class="form-control py-2" rows="4" required placeholder="Please describe the issue, required tools, or specific instructions..."></textarea></div>
                            <div class="col-md-6"><label class="form-label fw-medium">Service Address / Location</label><input type="text" id="req-address" class="form-control py-2" required placeholder="e.g. 12 Ring Road, East Legon"></div>
                            <div class="col-md-6"><label class="form-label fw-medium">Area / Neighborhood</label><select id="req-area" class="form-select py-2" required>
                                <option value="">Select Area</option>
                                <option value="Accra">Accra</option>
                                <option value="Kumasi">Kumasi</option>
                                <option value="Tema">Tema</option>
                                <option value="Takoradi">Takoradi</option>
                            </select></div>
                            <div class="col-12"><label class="form-label fw-medium">Upload Optional Image (URL)</label><input type="url" id="req-image" class="form-control py-2" placeholder="https://images.unsplash.com/..." value="https://images.unsplash.com/photo-1585704032915-c3400ca199e7?auto=format&fit=crop&w=600&q=80"><div class="form-text">Provide a photo of the issue for better pro matching.</div></div>
                            <div class="col-12"><button type="submit" class="btn btn-brand py-2 px-4"><i class="fas fa-paper-plane me-2"></i>Submit Service Request</button></div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Tab 3: My Requests -->
            <div id="cust-tab-requests" class="cust-tab-content" style="display: none;">
                <div class="dashboard-card p-4 shadow-sm">
                    <h4 class="fw-bold mb-4">My Service Requests History</h4>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light"><tr><th>ID</th><th>Title</th><th>Category</th><th>Date</th><th>Status</th><th>Assigned Worker</th><th>Actions</th></tr></thead>
                            <tbody id="cust-all-requests-table"></tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Tab 4: Ratings & Reviews -->
            <div id="cust-tab-reviews" class="cust-tab-content" style="display: none;">
                <div class="dashboard-card p-4 shadow-sm">
                    <h4 class="fw-bold mb-1">My Submitted Reviews</h4>
                    <p class="text-muted mb-4">Reviews and ratings you have left for service professionals.</p>
                    <div id="cust-reviews-list" class="row g-4"></div>
                </div>
            </div>

            <!-- Tab 5: Profile Settings -->
            <div id="cust-tab-profile" class="cust-tab-content" style="display: none;">
                <div class="dashboard-card p-4 shadow-sm max-w-xl">
                    <h4 class="fw-bold mb-4">Profile Settings</h4>
                    <form onsubmit="handleCustomerProfileUpdate(event)">
                        <div class="mb-3"><label class="form-label fw-medium">Full Name</label><input type="text" id="cust-prof-name" class="form-control py-2" required></div>
                        <div class="mb-3"><label class="form-label fw-medium">Email Address</label><input type="email" id="cust-prof-email" class="form-control py-2" required disabled><div class="form-text">Email cannot be changed.</div></div>
                        <div class="mb-4"><label class="form-label fw-medium">Phone Number</label><input type="tel" id="cust-prof-phone" class="form-control py-2" required></div>
                        <button type="submit" class="btn btn-brand py-2 px-4">Save Changes</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
