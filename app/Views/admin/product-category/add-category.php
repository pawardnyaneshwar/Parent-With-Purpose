<!DOCTYPE html>
<html lang="en">
  <head>
    <?= $this->include('admin/include/head.php'); ?>
    <style>
        .select2-selection--multiple {
            padding-bottom: 10px !important;
        }
    </style>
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
                  <h4 class="fw-semibold mb-8">Add Product Category</h4>
                  <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                      <li class="breadcrumb-item">
                        <a class="text-muted" href="<?= base_url('admin/dashboard') ?>">Dashboard</a>
                      </li>
                      <li class="breadcrumb-item" aria-current="page">Add Product Category</li>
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

<form method="POST" action="<?= base_url('admin/create-product-category') ?>">

  <div class="row">

    <!-- Category Name -->
    <div class="col-lg-6">
      <label class="form-label">
        Category Name <span class="text-danger">*</span>
      </label>
      <input
        type="text"
        name="name"
        class="form-control"
        value="<?= old('name') ?>"
        required
      >
    </div>

    <!-- Status -->
    <div class="col-lg-6">
      <label class="form-label">
        Status <span class="text-danger">*</span>
      </label>
      <select name="status" class="form-control form-select" required>
        <option value="1" <?= old('status') === '1' ? 'selected' : '' ?>>
          Active
        </option>
        <option value="0" <?= old('status') === '0' ? 'selected' : '' ?>>
          Deactive
        </option>
      </select>
    </div>

    <!-- Submit -->
    <div class="col-lg-12 mt-3">
      <input type="submit" class="btn btn-primary" value="Save Category">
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


</script>


  </body>
</html>
