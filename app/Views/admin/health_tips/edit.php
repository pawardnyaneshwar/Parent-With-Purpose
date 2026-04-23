<!DOCTYPE html>
<html lang="en">
  <head>
    <?= $this->include('admin/include/head.php'); ?>
  </head>
  <body>

    <div class="page-wrapper" id="main-wrapper" 
         data-theme="blue_theme" data-layout="vertical"
         data-sidebartype="full" data-sidebar-position="fixed"
         data-header-position="fixed">

      <?= $this->include('admin/include/sidebar.php'); ?>

      <div class="body-wrapper">

        <?= $this->include('admin/include/header.php'); ?>

        <div class="container-fluid">

          <!-- Header Card -->
          <div class="card bg-light-info shadow-none position-relative overflow-hidden">
            <div class="card-body px-4 py-3">
              <div class="row align-items-center">

                <div class="col-9">
                  <h4 class="fw-semibold mb-8">Update Health Tip</h4>
                  <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                      <li class="breadcrumb-item"><a class="text-muted" href="<?= base_url('admin/dashboard') ?>">Dashboard</a></li>
                      <li class="breadcrumb-item" aria-current="page">Update Health Tip</li>
                    </ol>
                  </nav>
                </div>

                <div class="col-3"></div>

              </div>
            </div>
          </div>

          <!-- Form Card -->
          <div class="card">
            <div class="card-body">

              <?= $this->include('admin/include/flash.php'); ?>

              <form method="POST" action="<?= base_url('admin/update-health-tip') ?>" enctype="multipart/form-data">

                <input type="hidden" name="id" value="<?= $det->id ?>">

                <div class="row">

                  <!-- Name -->
                  <div class="col-lg-6 mt-3">
                    <label class="form-label">Health Tip Name <span class="text-danger">*</span></label>
                    <input type="text" name="name" required class="form-control" value="<?= $det->name ?>">
                  </div>
                <?php
                    $s3Base   = rtrim(getenv('AWS_S3_URL'), '/');
                    $imageUrl = !empty($det->image)
                        ? $s3Base . '/uploads/health/' . $det->image
                        : '';
                ?>

                  <!-- Upload Image -->
            <div class="col-lg-6 mt-3">
                <label class="form-label">
                    Upload Image
                    <?php if (empty($det->image)): ?>
                        <span class="text-danger">*</span>
                    <?php endif; ?>
                </label>
            
                <input type="file"
                       name="image"
                       class="form-control"
                       <?php if (empty($det->image)): ?> required <?php endif; ?>>
            
                <label class="form-label mt-3 d-block">Current Image</label>
            
                <?php if ($imageUrl): ?>
                    <img src="<?= esc($imageUrl) ?>"
                         height="80"
                         class="rounded border"
                         alt="Health Tip Image">
                <?php else: ?>
                    <p class="text-danger">No image uploaded — Image is required.</p>
                <?php endif; ?>
            </div>


                  <!-- Status -->
                  <div class="col-lg-6 mt-3">
                    <label class="form-label">Status <span class="text-danger">*</span></label>
                    <select name="status" class="form-control form-select" required>
                      <option value="1" <?= ($det->status == 1 ? 'selected' : '') ?>>Active</option>
                      <option value="0" <?= ($det->status == 0 ? 'selected' : '') ?>>Inactive</option>
                    </select>
                  </div>

                  <!-- Submit -->
                  <div class="col-lg-12 mt-4">
                    <input type="submit" class="btn btn-primary" value="Update Health Tip">
                  </div>

                </div>

              </form>

            </div>
          </div>

        </div>
      </div>

    </div>

    <?= $this->include('admin/include/mobnav.php'); ?>
    <?= $this->include('admin/include/footerjs.php'); ?>

  </body>
</html>
