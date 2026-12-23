<?php // views/public/login.php - Login form view ?>
<section id="view-login" class="app-view py-5 container">
    <div class="max-w-md mx-auto card border border-slate-200 rounded-4 shadow-sm p-4 p-md-5 my-5">
        <div class="text-center mb-4">
            <img src="assets/images/sodo-logo.svg" alt="SODO logo" style="width:54px;height:54px;" class="mb-3">
            <h2 class="fw-bold mb-1">Welcome Back</h2>
            <p class="text-muted small mb-0">Sign in to your SODO Marketplace account</p>
        </div>

        <!-- Role Picker Tabs -->
        <ul class="nav nav-pills nav-fill bg-light rounded-pill p-1 mb-4 small fw-semibold" role="tablist" id="login-role-tabs">
            <li class="nav-item"><button type="button" class="nav-link rounded-pill active" data-role="customer" onclick="selectLoginRole('customer')"><i class="fas fa-user me-1"></i>Customer</button></li>
            <li class="nav-item"><button type="button" class="nav-link rounded-pill" data-role="worker" onclick="selectLoginRole('worker')"><i class="fas fa-hard-hat me-1"></i>Worker</button></li>
            <li class="nav-item"><button type="button" class="nav-link rounded-pill" data-role="admin" onclick="selectLoginRole('admin')"><i class="fas fa-shield-alt me-1"></i>Admin</button></li>
        </ul>

        <form onsubmit="handleLoginSubmit(event)">
            <input type="hidden" id="login-expected-role" value="customer">
            <div class="mb-3">
                <label class="form-label fw-medium">Email Address</label>
                <input type="email" id="login-email" class="form-control py-2" required placeholder="name@example.com">
            </div>
            <div class="mb-3">
                <label class="form-label fw-medium">Password</label>
                <input type="password" id="login-password" class="form-control py-2" required placeholder="••••••••">
            </div>
            <button type="submit" class="btn btn-brand w-100 py-2 mb-3" id="login-submit-btn">Sign In as Customer</button>
        </form>

        <details class="mb-3 small">
            <summary class="text-brand fw-semibold" style="cursor:pointer;">Use a test account to explore the dashboards</summary>
            <div class="bg-light rounded-3 p-3 mt-2 d-flex flex-column gap-2">
                <button type="button" class="btn btn-sm btn-outline-primary text-start" onclick="fillTestLogin('customer')"><i class="fas fa-user me-1"></i> <strong>Customer:</strong> customer@sodo.com / password123</button>
                <button type="button" class="btn btn-sm btn-outline-primary text-start" onclick="fillTestLogin('worker')"><i class="fas fa-hard-hat me-1"></i> <strong>Worker:</strong> worker@sodo.com / password123</button>
                <button type="button" class="btn btn-sm btn-outline-primary text-start" onclick="fillTestLogin('admin')"><i class="fas fa-shield-alt me-1"></i> <strong>Admin:</strong> admin@sodo.com / password123</button>
            </div>
        </details>

        <div class="text-center pt-3 border-top border-slate-100">
            <p class="text-muted small mb-2">Don't have an account yet?</p>
            <div class="d-flex justify-content-center gap-3">
                <a href="#" onclick="navigateTo('register-customer'); return false;" class="text-brand text-decoration-none fw-semibold small">Register as Customer</a>
                <span class="text-muted">|</span>
                <a href="#" onclick="navigateTo('register-worker'); return false;" class="text-brand text-decoration-none fw-semibold small">Register as Worker</a>
            </div>
        </div>
    </div>
</section>
