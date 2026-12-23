<?php // views/public/register-customer.php - Customer signup view ?>
<section id="view-register-customer" class="app-view py-5 container">
    <div class="max-w-lg mx-auto card border border-slate-200 rounded-4 shadow-sm p-4 p-md-5 my-4">
        <div class="text-center mb-4">
            <h2 class="fw-bold mb-1">Customer Registration</h2>
            <p class="text-muted small mb-0">Create an account to hire verified local professionals</p>
        </div>
        <form onsubmit="handleCustomerRegisterSubmit(event)">
            <div class="mb-3">
                <label class="form-label fw-medium">Full Name</label>
                <input type="text" id="reg-cust-name" class="form-control py-2" required placeholder="John Doe">
            </div>
            <div class="mb-3">
                <label class="form-label fw-medium">Email Address</label>
                <input type="email" id="reg-cust-email" class="form-control py-2" required placeholder="john@example.com">
            </div>
            <div class="mb-3">
                <label class="form-label fw-medium">Phone Number</label>
                <input type="tel" id="reg-cust-phone" class="form-control py-2" required placeholder="+233 20 000 0000">
            </div>
            <div class="mb-4">
                <label class="form-label fw-medium">Password</label>
                <input type="password" id="reg-cust-password" class="form-control py-2" required placeholder="••••••••" minlength="6">
            </div>
            <button type="submit" class="btn btn-brand w-100 py-2 mb-3">Create Customer Account</button>
            <p class="text-center text-muted small mb-0">Already have an account? <a href="#" onclick="navigateTo('login'); return false;" class="text-brand fw-semibold text-decoration-none">Sign In</a></p>
        </form>
    </div>
</section>
