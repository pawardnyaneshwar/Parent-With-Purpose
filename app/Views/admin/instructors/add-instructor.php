<!DOCTYPE html>
<html lang="en">
  <head>
    <?= $this->include('admin/include/head.php'); ?>
  </head>
  <body>
    <div class="page-wrapper" id="main-wrapper" data-theme="blue_theme" data-layout="vertical" data-sidebartype="full" data-sidebar-position="fixed" data-header-position="fixed">
      <?= $this->include('admin/include/sidebar.php'); ?>

      <div class="body-wrapper">
        <?= $this->include('admin/include/header.php'); ?>

        <div class="container-fluid">

          <div class="card bg-light-info shadow-none position-relative overflow-hidden">
            <div class="card-body px-4 py-3">
              <div class="row align-items-center">
                <div class="col-9">
                  <h4 class="fw-semibold mb-8">Add Instructor</h4>
                  <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                      <li class="breadcrumb-item">
                        <a class="text-muted" href="<?= base_url('admin/dashboard') ?>">Dashboard</a>
                      </li>
                      <li class="breadcrumb-item">
                        <a class="text-muted" href="<?= base_url('admin/instructors') ?>">Instructors</a>
                      </li>
                      <li class="breadcrumb-item" aria-current="page">Add Instructor</li>
                    </ol>
                  </nav>
                </div>
                <div class="col-3"></div>
              </div>
            </div>
          </div>

          <div class="card">
            <div class="card-body">

              <?= $this->include('admin/include/flash.php'); ?>

<form method="POST" action="<?= base_url('admin/create-instructor') ?>" enctype="multipart/form-data" class="loading-form">

  <div class="row">

    <div class="col-lg-6 mb-3">
      <label class="form-label">Full Name <span class="text-danger">*</span></label>
      <input type="text" name="name" class="form-control" value="<?= old('name') ?>" required>
    </div>

    <div class="col-lg-6 mb-3">
      <label class="form-label">Email <span class="text-danger">*</span></label>
      <input type="email" name="email" class="form-control" value="<?= old('email') ?>" required>
    </div>

    <div class="col-lg-6 mb-3">
      <label class="form-label">Contact Number <span class="text-danger">*</span></label>
      <input type="text" name="contact_number" class="form-control" value="<?= old('contact_number') ?>" required>
    </div>

    <div class="col-lg-6 mb-3">
      <label class="form-label">Designation <span class="text-danger">*</span></label>
      <input type="text" name="designation" class="form-control" value="<?= old('designation') ?>" required>
    </div>

    <div class="col-lg-6 mb-3">
      <label class="form-label">Profile Image</label>
      <input type="file" name="image" class="form-control" accept="image/*">
    </div>

    <div class="col-lg-6 mb-3">
      <label class="form-label">Status <span class="text-danger">*</span></label>
      <select name="status" class="form-control form-select" required>
        <option value="1" <?= old('status') === '1' ? 'selected' : '' ?>>Active</option>
        <option value="0" <?= old('status') === '0' ? 'selected' : '' ?>>Inactive</option>
      </select>
    </div>

    <div class="col-lg-12 mb-3">
      <label class="form-label">Address</label>
      <textarea name="address" class="form-control" rows="2"><?= old('address') ?></textarea>
    </div>

    <div class="col-lg-12 mb-3">
      <label class="form-label">Bio (Description)</label>
      <textarea name="bio" class="form-control" rows="4"><?= old('bio') ?></textarea>
    </div>

    <div class="col-lg-12 mt-3">
      <button type="submit" class="btn btn-primary">Save Instructor</button>
      <a href="<?= base_url('admin/instructors') ?>" class="btn btn-danger">Cancel</a>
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
