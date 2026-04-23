<!DOCTYPE html>
<html lang="en">
  <head>
    <?php echo $this->include('admin/include/head.php'); ?>
  </head>
  <body>
    
    <!--  Body Wrapper -->
    <div class="page-wrapper" id="main-wrapper" data-theme="blue_theme"  data-layout="vertical" data-sidebartype="full" data-sidebar-position="fixed" data-header-position="fixed">
      <!-- Sidebar Start -->
        <?php echo $this->include('admin/include/sidebar.php'); ?>
      <!--  Sidebar End -->
      <!--  Main wrapper -->
      <div class="body-wrapper">
        <!--  Header Start -->
        <?php echo $this->include('admin/include/header.php'); ?>
        <!--  Header End -->
        <div class="container-fluid">
            <div class="card bg-light-info shadow-none position-relative overflow-hidden">
            <div class="card-body px-4 py-3">
              <div class="row align-items-center">
                <div class="col-9">
                  <h4 class="fw-semibold mb-8">Add User</h4>
                  <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                      <li class="breadcrumb-item"><a class="text-muted " href="<?php echo base_url('admin/dashboard') ?>">Dashboard</a></li>
                      <li class="breadcrumb-item" aria-current="page">Add User</li>
                    </ol>
                  </nav>
                </div>
                <div class="col-3">
                  
                </div>
              </div>
            </div>
            </div>
            <div class="card">
                <div class="card-body">
                    <?php echo $this->include('admin/include/flash.php'); ?>
<form method="POST" action="<?= base_url('admin/system/create-user') ?>" enctype="multipart/form-data">
<div class="row">
    <div class="col-lg-12">
        <div class="row">    

            <!-- Name -->
            <div class="col-lg-6">
                <div class="mb-3 form-group">
                  <label class="form-label">Name <span class="text-danger">*</span></label>
                  <input name="username" id="username"
                         value="<?= old('username') ?>"
                         required class="form-control">
                </div>
            </div>

            <!-- Email -->
            <div class="col-lg-6">
                <div class="mb-3 form-group">
                  <label class="form-label">Email <span class="text-danger">*</span></label>
                  <input name="email" id="email"
                         value="<?= old('email') ?>"
                         required class="form-control">
                </div>
            </div>

            <!-- Password -->
            <div class="col-lg-6">
                <div class="mb-3 form-group">
                  <label class="form-label">Password <span class="text-danger">*</span></label>
                  <input type="password" name="password" id="password"
                         required class="form-control">
                </div>
            </div>

            <!-- Profile Image -->
            <div class="col-lg-6">
                <div class="mb-3 form-group">
                  <label class="form-label">Profile Image</label>
                  <input type="file" name="profile_image" class="form-control">
                  <small class="text-muted">Image will need to be reselected if validation fails</small>
                </div>
            </div>

            <!-- LinkedIn -->
            <div class="col-lg-6">
                <div class="mb-3 form-group">
                  <label class="form-label">LinkedIn</label>
                  <input type="text" name="linkedin"
                         value="<?= old('linkedin') ?>"
                         class="form-control"
                         placeholder="https://linkedin.com/...">
                </div>
            </div>

            <!-- Twitter -->
            <div class="col-lg-6">
                <div class="mb-3 form-group">
                  <label class="form-label">Twitter</label>
                  <input type="text" name="twitter"
                         value="<?= old('twitter') ?>"
                         class="form-control"
                         placeholder="https://twitter.com/...">
                </div>
            </div>

            <!-- Facebook -->
            <div class="col-lg-6">
                <div class="mb-3 form-group">
                  <label class="form-label">Facebook</label>
                  <input type="text" name="facebook"
                         value="<?= old('facebook') ?>"
                         class="form-control"
                         placeholder="https://facebook.com/...">
                </div>
            </div>

            <!-- Instagram -->
            <div class="col-lg-6">
                <div class="mb-3 form-group">
                  <label class="form-label">Instagram</label>
                  <input type="text" name="instagram"
                         value="<?= old('instagram') ?>"
                         class="form-control"
                         placeholder="https://instagram.com/...">
                </div>
            </div>

            <!-- YouTube -->
            <div class="col-lg-6">
                <div class="mb-3 form-group">
                  <label class="form-label">YouTube</label>
                  <input type="text" name="youtube"
                         value="<?= old('youtube') ?>"
                         class="form-control"
                         placeholder="https://youtube.com/@channelname">
                </div>
            </div>

            <!-- WhatsApp Number -->
            <div class="col-lg-6">
                <div class="mb-3 form-group">
                  <label class="form-label">WhatsApp Number</label>
                  <input type="text" name="whatsapp_number"
                         value="<?= old('whatsapp_number') ?>"
                         class="form-control"
                         placeholder="9876543210">
                </div>
            </div>

            <!-- Biography -->
            <div class="col-lg-12">
                <div class="mb-3 form-group">
                    <label class="form-label">Biography</label>
                    <textarea name="biography" id="biography"
                              class="form-control" rows="2"
                              placeholder="Write your biography..."><?= old('biography') ?></textarea>
                </div>
            </div>

            <!-- Submit Button -->
            <div class="col-lg-12">
                <input type="submit" class="btn btn-primary" value="Save">
            </div>

        </div>
    </div>
</div>
</form>

                </div>
            </div>
        </div>
      </div>
    </div>
    
    <!--  Mobilenavbar -->
    <?php echo $this->include('admin/include/mobnav.php'); ?>
    <!--  Import Js Files -->
    <?php echo $this->include('admin/include/footerjs.php'); ?>

  </body>
</html>