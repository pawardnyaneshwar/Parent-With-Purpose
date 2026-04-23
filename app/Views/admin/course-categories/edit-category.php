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
                  <h4 class="fw-semibold mb-8">Edit Course Category</h4>
                  <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                      <li class="breadcrumb-item">
                        <a class="text-muted" href="<?= base_url('admin/dashboard') ?>">Dashboard</a>
                      </li>
                      <li class="breadcrumb-item">
                        <a class="text-muted" href="<?= base_url('admin/course-categories') ?>">Course Categories</a>
                      </li>
                      <li class="breadcrumb-item" aria-current="page">Edit Course Category</li>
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

<form method="POST" action="<?= base_url('admin/update-course-category') ?>" class="loading-form">
  <input type="hidden" name="id" value="<?= $det->id ?>">

  <div class="row">

    <div class="col-lg-6 mb-3">
      <label class="form-label">Category Name <span class="text-danger">*</span></label>
      <input type="text" name="name" id="name" class="form-control" value="<?= $det->name ?>" required>
    </div>

    <div class="col-lg-6 mb-3">
      <label class="form-label">Slug <span class="text-danger">*</span></label>
      <input type="text" name="slug" id="slug" class="form-control" value="<?= $det->slug ?>" required>
    </div>


    <div class="col-lg-6 mb-3">
      <label class="form-label">Status <span class="text-danger">*</span></label>
      <select name="status" class="form-control form-select" required>
        <option value="1" <?= $det->status == 1 ? 'selected' : '' ?>>Active</option>
        <option value="0" <?= $det->status == 0 ? 'selected' : '' ?>>Inactive</option>
      </select>
    </div>

    <div class="col-lg-12 mt-3">
      <button type="submit" class="btn btn-primary">Update Category</button>
      <a href="<?= base_url('admin/course-categories') ?>" class="btn btn-danger">Cancel</a>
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

    <script>
      $(document).ready(function() {
        $('#name').on('keyup', function() {
          let name = $(this).val();
          let slug = name.toLowerCase()
                         .replace(/[^a-z0-9-]/g, '-')
                         .replace(/-+/g, '-')
                         .replace(/^-+|-+$/g, '');
          $('#slug').val(slug);
        });
      });
    </script>

</html>
