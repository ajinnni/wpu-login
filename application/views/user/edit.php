<!-- Begin Page Content -->
<div class="container-fluid">

    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-user-edit text-primary"></i> <?= $title; ?>
        </h1>
        <a href="<?= base_url('user'); ?>" class="btn btn-sm btn-secondary shadow-sm">
            <i class="fas fa-arrow-left fa-sm"></i> Back to Profile
        </a>
    </div>

    <div class="row">
        <div class="col-lg-9">
            
            <!-- Flash Message -->
            <?= $this->session->flashdata('message'); ?>

            <!-- Card Edit Profile -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Edit Your Profile Information</h6>
                </div>
                <div class="card-body">

                    <?= form_open_multipart('user/edit'); ?>
                    
                    <!-- Email Field (Readonly) -->
                    <div class="form-group row">
                        <label for="email" class="col-sm-3 col-form-label">
                            <i class="fas fa-envelope text-primary"></i> Email Address
                        </label>
                        <div class="col-sm-9">
                            <input type="text" class="form-control bg-light" id="email" name="email" 
                                   value="<?= $user['email']; ?>" readonly>
                            <small class="form-text text-muted">Email cannot be changed</small>
                        </div>
                    </div>

                    <hr>

                    <!-- Full Name Field -->
                    <div class="form-group row">
                        <label for="name" class="col-sm-3 col-form-label">
                            <i class="fas fa-user text-success"></i> Full Name *
                        </label>
                        <div class="col-sm-9">
                            <input type="text" class="form-control <?= form_error('name') ? 'is-invalid' : ''; ?>" 
                                   id="name" name="name" value="<?= set_value('name', $user['name']); ?>" 
                                   placeholder="Enter your full name">
                            <?= form_error('name', '<div class="invalid-feedback">', '</div>'); ?>
                        </div>
                    </div>

                    <hr>

                    <!-- Profile Picture -->
                    <div class="form-group row">
                        <label class="col-sm-3 col-form-label">
                            <i class="fas fa-image text-info"></i> Profile Picture
                        </label>
                        <div class="col-sm-9">
                            
                            <!-- Current Picture Preview -->
                            <div class="mb-3">
                                <div class="border rounded p-3 bg-light text-center" style="max-width: 250px;">
                                    <p class="text-muted mb-2 small">Current Picture:</p>
                                    <img src="<?= base_url('assets/img/profile/') . $user['image']; ?>" 
                                         class="img-thumbnail shadow-sm" 
                                         alt="Current Profile Picture"
                                         style="max-width: 200px; max-height: 200px; object-fit: cover;">
                                </div>
                            </div>

                            <!-- Upload New Picture -->
                            <div class="custom-file">
                                <input type="file" class="custom-file-input" id="image" name="image" 
                                       accept="image/jpeg,image/jpg,image/png,image/gif">
                                <label class="custom-file-label" for="image">Choose new picture (optional)</label>
                            </div>
                            <small class="form-text text-muted">
                                <i class="fas fa-info-circle"></i> 
                                Accepted formats: JPG, JPEG, PNG, GIF. Max size: 2MB
                            </small>

                        </div>
                    </div>

                    <hr class="mb-4">

                    <!-- Submit Button -->
                    <div class="form-group row">
                        <div class="col-sm-9 offset-sm-3">
                            <button type="submit" class="btn btn-primary btn-lg px-5">
                                <i class="fas fa-save"></i> Update Profile
                            </button>
                            <a href="<?= base_url('user'); ?>" class="btn btn-secondary btn-lg ml-2">
                                <i class="fas fa-times"></i> Cancel
                            </a>
                        </div>
                    </div>

                    </form>

                </div>
            </div>
            <!-- End Card -->

        <!-- Sidebar Info -->
        <div class="col-lg-3">
            
         
            </div>

           

</div>
<!-- /.container-fluid -->

</div>
<!-- End of Main Content -->