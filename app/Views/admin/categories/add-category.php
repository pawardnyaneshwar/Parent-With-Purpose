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
                  <h4 class="fw-semibold mb-8">Add Category</h4>
                  <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                      <li class="breadcrumb-item">
                        <a class="text-muted" href="<?= base_url('admin/dashboard') ?>">Dashboard</a>
                      </li>
                      <li class="breadcrumb-item" aria-current="page">Add Category</li>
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

<form method="POST" action="<?= base_url('admin/create-category') ?>" enctype="multipart/form-data">

  <div class="row">

    <div class="col-lg-6 mb-3">
      <label class="form-label">Category Name <span class="text-danger">*</span></label>
      <input type="text" name="name" class="form-control" value="<?= old('name') ?>" required>
    </div>
 
    <div class="col-lg-6 mb-3">
      <label class="form-label">Select Menu <span class="text-danger">*</span></label>
      <select name="menu_id" class="form-control" required>
        <option value="">Select Menu</option>
        <?php foreach ($menus as $m): ?>
          <option value="<?= $m->id ?>" <?= old('menu_id') == $m->id ? 'selected' : '' ?>>
            <?= $m->menu_name ?>
          </option>
        <?php endforeach; ?>
      </select>
    </div>

    <div class="col-lg-6 mb-3">
      <label class="form-label">Upload Image <span class="text-danger">*</span></label>
      <input type="file" name="media_file" class="form-control" required>
    </div>

  

    <div class="col-lg-6 mb-3">
      <label class="form-label">Title <span class="text-danger">*</span></label>
      <input type="text" name="title" class="form-control" value="<?= old('title') ?>" required>
    </div>
    <div class="col-lg-6 mb-3">
      <label class="form-label">Default Blog Image</label>
      <input type="file" name="default_blog_image" class="form-control" accept="image/*">
    </div>
    <div class="col-lg-6">
      <label class="form-label">Description <span class="text-danger">*</span></label>
      <textarea name="description" class="form-control" rows="2" required><?= old('description') ?></textarea>
    </div>

    <div class="col-lg-6 mb-3">
      <label class="form-label">Status <span class="text-danger">*</span></label>
      <select name="status" class="form-control form-select" required>
        <option value="1" <?= old('status') === '1' ? 'selected' : '' ?>>Active</option>
        <option value="0" <?= old('status') === '0' ? 'selected' : '' ?>>Deactive</option>
      </select>
    </div>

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
