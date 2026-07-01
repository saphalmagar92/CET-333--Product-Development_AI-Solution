<?php include('header.php'); ?>

<div class="container d-flex align-items-center justify-content-center" style="min-height: 80vh; padding-top: 100px;">
    <div class="login-card shadow-lg text-center">
        <i class="fa-solid fa-lock text-primary mb-3 fs-1"></i>
        <h3>Admin Access</h3>
        
        <form action="dashboard.php" method="POST">
            <div class="mb-3 text-start">
                <label class="small text-secondary mb-2">Security Key</label>
                <input type="password" name="pass" class="form-control" placeholder="••••••••" required>
            </div>
            
            <button type="submit" class="btn btn-primary w-100 py-3 fw-bold">Login to Dashboard</button>
        </form>
        
        <div class="hint-text">
            <i class="fa-solid fa-circle-info me-1"></i> Hint: <span class="text-light">UK123</span>
        </div>
    </div>
</div>

<?php include('footer.php'); ?>