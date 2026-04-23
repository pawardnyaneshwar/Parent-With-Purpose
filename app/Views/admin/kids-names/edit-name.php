<!DOCTYPE html>
<html lang="en">
  <head>
    <?= $this->include('admin/include/head.php'); ?>
  </head>
  <body>
    
    <!--  Body Wrapper -->
    <div class="page-wrapper" id="main-wrapper" data-theme="blue_theme" data-layout="vertical" data-sidebartype="full" data-sidebar-position="fixed" data-header-position="fixed">

      <!-- Sidebar Start -->
      <?= $this->include('admin/include/sidebar.php'); ?>
      <!-- Sidebar End -->

      <!--  Main wrapper -->
      <div class="body-wrapper">

        <!--  Header Start -->
        <?= $this->include('admin/include/header.php'); ?>
        <!--  Header End -->

        <div class="container-fluid">

          <div class="card bg-light-info shadow-none position-relative overflow-hidden">
            <div class="card-body px-4 py-3">
              <div class="row align-items-center">
                <div class="col-9">
                  <h4 class="fw-semibold mb-8">Update Kids Name</h4>
                  <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                      <li class="breadcrumb-item">
                        <a class="text-muted" href="<?= base_url('admin/dashboard') ?>">Dashboard</a>
                      </li>
                      <li class="breadcrumb-item">
                        <a class="text-muted" href="<?= base_url('admin/kids-names') ?>">Kids Names</a>
                      </li>
                      <li class="breadcrumb-item" aria-current="page">Update</li>
                    </ol>
                  </nav>
                </div>
              </div>
            </div>
          </div>

          <div class="card">
            <div class="card-body">
              <form action="<?= base_url('admin/update-kids-name') ?>" method="post">
                <input type="hidden" name="id" value="<?= $det->id ?>">
                <div class="row">
                  <div class="col-md-6 mb-3">
                    <label class="form-label">Name <span class="text-danger">*</span></label>
                    <input type="text" name="name" class="form-control" value="<?= esc($det->name) ?>" required>
                  </div>
                  <div class="col-md-6 mb-3">
                    <label class="form-label">Gender <span class="text-danger">*</span></label>
                    <select name="gender" class="form-control" required>
                      <option value="Boys" <?= $det->gender == 'Boys' ? 'selected' : '' ?>>Boys</option>
                      <option value="Girls" <?= $det->gender == 'Girls' ? 'selected' : '' ?>>Girls</option>
                      <option value="Unisex" <?= $det->gender == 'Unisex' ? 'selected' : '' ?>>Unisex</option>
                    </select>
                  </div>
                  <div class="col-md-12 mb-3">
                    <label class="form-label">Origin</label>
                    <input type="text" name="origin" class="form-control" value="<?= esc($det->origin) ?>" placeholder="Enter Origin (e.g. Sanskrit, Hebrew)">
                  </div>
                  <div class="col-md-12 mb-3">
                    <label class="form-label">Meaning</label>
                    <textarea name="meaning" class="form-control" rows="3"><?= esc($det->meaning) ?></textarea>
                  </div>
                  <div class="col-md-6 mb-3">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-control">
                      <option value="1" <?= $det->status == 1 ? 'selected' : '' ?>>Active</option>
                      <option value="0" <?= $det->status == 0 ? 'selected' : '' ?>>Inactive</option>
                    </select>
                  </div>
                </div>

                <div class="mt-4">
                  <button type="submit" class="btn btn-primary">Update Name</button>
                  <a href="<?= base_url('admin/kids-names') ?>" class="btn btn-danger">Cancel</a>
                </div>
              </form>
            </div>
          </div>

        </div>

      </div>
    </div>

    <!--  Mobilenavbar -->
    <?= $this->include('admin/include/mobnav.php'); ?>

    <!--  Import Js Files -->
    <?= $this->include('admin/include/footerjs.php'); ?>
  </body>
</html>
