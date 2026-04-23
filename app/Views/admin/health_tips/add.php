<!DOCTYPE html>
<html lang="en">
  <head>
    <?= $this->include('admin/include/head.php'); ?>
  </head>
  <body>

    <div class="page-wrapper" id="main-wrapper" data-theme="blue_theme" data-layout="vertical"
         data-sidebartype="full" data-sidebar-position="fixed" data-header-position="fixed">

      <?= $this->include('admin/include/sidebar.php'); ?>

      <div class="body-wrapper">

        <?= $this->include('admin/include/header.php'); ?>

        <div class="container-fluid">

          <!-- Top Card -->
          <div class="card bg-light-info shadow-none position-relative overflow-hidden">
            <div class="card-body px-4 py-3">
              <div class="row align-items-center">
                <div class="col-9">
                  <h4 class="fw-semibold mb-8">Add Health Tip</h4>
                  <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                      <li class="breadcrumb-item">
                        <a class="text-muted" href="<?= base_url('admin/dashboard') ?>">Dashboard</a>
                      </li>
                      <li class="breadcrumb-item" aria-current="page">Add Health Tip</li>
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

              <form method="POST" action="<?= base_url('admin/create-health-tip') ?>" enctype="multipart/form-data">
                <div class="row">
                  <div class="col-lg-12">
                    <div class="row">

                      <!-- Health Tip Name -->
                      <div class="col-lg-6">
                        <div class="mb-3 form-group">
                          <label class="form-label">Health Tip Name <span class="text-danger">*</span></label>
                          <input type="text" name="name" required class="form-control">
                        </div>
                      </div>

                      <!-- Single Image -->
                      <div class="col-lg-6">
                        <div class="mb-3 form-group">
                          <label class="form-label">Image <span class="text-danger">*</span></label>
                          <input type="file" name="image" class="form-control" required>
                        </div>
                      </div>

                      <!-- Status -->
                      <div class="col-lg-6">
                        <div class="mb-3 form-group">
                          <label class="form-label">Status <span class="text-danger">*</span></label>
                          <select name="status" required class="form-control form-select">
                            <option value="1">Active</option>
                            <option value="0">Inactive</option>
                          </select>
                        </div>
                      </div>

                      <!-- Submit Button -->
                      <div class="col-lg-12">
                        <input type="submit" class="btn btn-primary mt-3" value="Save Health Tip">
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

    <?= $this->include('admin/include/mobnav.php'); ?>
    <?= $this->include('admin/include/footerjs.php'); ?>

  </body>
</html>
