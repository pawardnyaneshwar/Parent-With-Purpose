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
                  <h4 class="fw-semibold mb-8">Update Author</h4>
                  <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                      <li class="breadcrumb-item"><a class="text-muted " href="<?php echo base_url('admin/dashboard') ?>">Dashboard</a></li>
                      <li class="breadcrumb-item" aria-current="page">Update Author</li>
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
<form method="POST" action="<?php echo base_url('admin/system/update-author') ?>" enctype="multipart/form-data">
<div class="row">
    <div class="col-lg-12">
        <div class="row">

            <!-- ID -->
            <input type="hidden" name="tableid" value="<?php echo $det->id ?>">

            <!-- Name -->
            <div class="col-lg-6">
                <div class="mb-3 form-group">
                    <label class="form-label">Full Name <span class="text-danger">*</span></label>
                    <input name="name" id="name" required class="form-control"
                           value="<?= old('name') !== null ? old('name') : $det->name ?>">
                </div>
            </div>

            <!-- Email -->
            <div class="col-lg-6">
                <div class="mb-3 form-group">
                    <label class="form-label">Email <span class="text-danger">*</span></label>
                    <input type="email" name="email" id="email" required class="form-control"
                           value="<?= old('email') !== null ? old('email') : $det->email ?>">
                </div>
            </div>

            <!-- Phone -->
            <div class="col-lg-6">
                <div class="mb-3 form-group">
                    <label class="form-label">Phone <span class="text-danger">*</span></label>
                    <input type="number" name="phone" id="phone" required class="form-control"
                           value="<?= old('phone') !== null ? old('phone') : $det->phone ?>">
                </div>
            </div>

            <!-- Profile Image -->
           <div class="col-lg-6">
                <div class="mb-3 form-group">
                    <label class="form-label">Profile Image</label>
                    <input type="file" name="profile_image" class="form-control">
            
                    <?php if (!empty($det->profile_image)): ?>
                        <?php
                            $s3Base = rtrim(getenv('AWS_S3_URL'), '/');
                            $imgUrl = $s3Base . '/uploads/authors/' . $det->profile_image;
                        ?>
                        <img src="<?= esc($imgUrl) ?>"
                             width="80"
                             class="mt-2"
                             style="border-radius:5px;"
                             alt="Author Profile Image">
                    <?php endif; ?>
                </div>
            </div>


            <!-- LinkedIn -->
            <div class="col-lg-6">
                <div class="mb-3 form-group">
                    <label class="form-label">LinkedIn</label>
                    <input type="text" name="linkedin" class="form-control"
                           value="<?= old('linkedin') !== null ? old('linkedin') : $det->linkedin ?>">
                </div>
            </div>

            <!-- Twitter -->
            <div class="col-lg-6">
                <div class="mb-3 form-group">
                    <label class="form-label">Twitter</label>
                    <input type="text" name="twitter" class="form-control"
                           value="<?= old('twitter') !== null ? old('twitter') : $det->twitter ?>">
                </div>
            </div>

            <!-- Facebook -->
            <div class="col-lg-6">
                <div class="mb-3 form-group">
                    <label class="form-label">Facebook</label>
                    <input type="text" name="facebook" class="form-control"
                           value="<?= old('facebook') !== null ? old('facebook') : $det->facebook ?>">
                </div>
            </div>

            <!-- Instagram -->
            <div class="col-lg-6">
                <div class="mb-3 form-group">
                    <label class="form-label">Instagram</label>
                    <input type="text" name="instagram" class="form-control"
                           value="<?= old('instagram') !== null ? old('instagram') : $det->instagram ?>">
                </div>
            </div>
            <!-- YouTube -->
            <div class="col-lg-6">
                <div class="mb-3 form-group">
                    <label class="form-label">YouTube</label>
                    <input type="text"
                           name="youtube"
                           class="form-control"
                           placeholder="https://youtube.com/@channelname"
                           value="<?= old('youtube') !== null ? old('youtube') : ($det->youtube ?? '') ?>">
                </div>
            </div>

            <!-- Biography -->
            <div class="col-lg-6">
                <div class="mb-3 form-group">
                    <label class="form-label">Biography</label>
                    <textarea name="biography" id="biography" class="form-control" rows="2"
                        placeholder="Write author biography..."><?= 
                            old('biography') !== null ? old('biography') : ($det->biography ?? '') 
                        ?></textarea>
                </div>
            </div>

            <!-- Status -->
            <div class="col-lg-6">
                <div class="mb-3 form-group">
                    <label class="form-label">Status <span class="text-danger">*</span></label>
                    <select name="status" id="status" required class="form-control form-select">
                        <option value="" hidden>Select Status</option>

                        <option value="Active"
                            <?= old('status') !== null 
                                ? (old('status') == 'Active' ? 'selected' : '') 
                                : ($det->status == 'Active' ? 'selected' : '') ?>>
                            Active
                        </option>

                        <option value="Deactive"
                            <?= old('status') !== null 
                                ? (old('status') == 'Deactive' ? 'selected' : '') 
                                : ($det->status == 'Deactive' ? 'selected' : '') ?>>
                            Deactive
                        </option>
                    </select>
                </div>
            </div>

            <!-- Save Button -->
            <div class="col-lg-12">
                <input type="submit" class="btn btn-primary" value="Update">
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