<!-- Begin Page Content -->
<div class="container-fluid d-flex align-items-center justify-content-center" style="min-height: 80vh;">
    
    <div class="row w-100">
        <div class="col-lg-6 mx-auto">
            
            <!-- Modern Card Design -->
            <div class="card border-0 shadow-lg">
                <div class="card-body p-5 text-center">
                    
                    <!-- Icon dengan animasi -->
                    <div class="mb-4">
                        <div class="bg-danger bg-gradient rounded-circle d-inline-flex align-items-center justify-content-center" 
                             style="width: 100px; height: 100px;">
                            <i class="fas fa-ban fa-3x text-white"></i>
                        </div>
                    </div>
                    
                    <!-- Title -->
                    <h1 class="display-5 fw-bold text-danger mb-3">Access Denied</h1>
                    
                    <!-- Description -->
                    <p class="text-muted mb-4 lead">
                        You don't have the necessary permissions to access this page.
                    </p>
                    
                    <hr class="my-4">
                    
                    <!-- Error Code -->
                    <p class="text-secondary mb-4">
                        <small class="fw-bold">Error Code: 403 - Forbidden</small>
                    </p>
                    
                    <!-- Buttons -->
                    <div class="d-grid gap-2 d-md-flex justify-content-md-center">
                        <a href="<?= base_url('user/index'); ?>" class="btn btn-primary btn-lg px-4 me-md-2">
                            <i class="fas fa-home me-2"></i>Back to Home
                        </a>
                        <a href="<?= base_url('auth'); ?>" class="btn btn-outline-secondary btn-lg px-4">
                            <i class="fas fa-sign-in-alt me-2"></i>Login
                        </a>
                    </div>
                    
                </div>
            </div>
            
        </div>
    </div>
    
</div>
<!-- /.container-fluid -->