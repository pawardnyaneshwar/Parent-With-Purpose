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
                  <h4 class="fw-semibold mb-8">Update Category</h4>
                  <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                      <li class="breadcrumb-item">
                        <a class="text-muted" href="<?= base_url('admin/dashboard') ?>">Dashboard</a>
                      </li>
                      <li class="breadcrumb-item" aria-current="page">Update Category</li>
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

<form method="POST" action="<?= base_url('admin/update-category') ?>" enctype="multipart/form-data">

  <input type="hidden" name="id" value="<?= $det->id ?>">

  <div class="row">

    <!-- Category Name -->
    <div class="col-lg-6">
      <label class="form-label">Category Name <span class="text-danger">*</span></label>
      <input type="text"
             name="name"
             class="form-control"
             required
             value="<?= old('name', $det->name) ?>">
    </div>

    <!-- Select Menu -->
    <div class="col-lg-6">
      <label class="form-label">Select Menu <span class="text-danger">*</span></label>
      <select name="menu_id" class="form-control" required>
        <option value="">Select Menu</option>
        <?php foreach ($menus as $m): ?>
          <option value="<?= $m->id ?>"
            <?= old('menu_id', $det->menu_id) == $m->id ? 'selected' : '' ?>>
            <?= $m->menu_name ?>
          </option>
        <?php endforeach; ?>
      </select>
    </div>
<?php
    $s3Base = rtrim(getenv('AWS_S3_URL'), '/');

    $mediaUrl = !empty($det->media_file)
        ? $s3Base . '/uploads/categories/' . $det->media_file
        : '';
?>

    <!-- Upload Media -->
       <div class="col-lg-6 mt-3">
        <label class="form-label">Upload Image</label>
    
        <input type="file"
               name="media_file"
               class="form-control"
               accept="image/*,video/*,audio/*">
    
        <?php if (!empty($mediaUrl)): ?>
            <p class="mt-2">
                Current File:
                <a href="<?= esc($mediaUrl) ?>"
                   target="_blank"
                   style="color: blue; text-decoration: underline;">
                    View
                </a>
            </p>
        <?php endif; ?>
    </div>


    <!-- Health Tips -->
   

    <!-- Title -->
    <div class="col-lg-6 mt-3">
      <label class="form-label">Title <span class="text-danger">*</span></label>
      <input type="text"
             name="title"
             class="form-control"
             required
             value="<?= old('title', $det->title) ?>">
    </div>
  <!-- Default Blog Image -->
    <?php
        $s3Base2 = rtrim(getenv('AWS_S3_URL'), '/');
        $defaultBlogImgUrl = !empty($det->default_blog_image)
            ? $s3Base2 . '/uploads/categories/' . $det->default_blog_image
            : '';
    ?>
    <div class="col-lg-6 mt-3">
        <label class="form-label">Default Blog Image</label>
        <input type="file" name="default_blog_image" class="form-control" accept="image/*">
        <?php if (!empty($defaultBlogImgUrl)): ?>
            <p class="mt-2">
                Current Default:
                <a href="<?= esc($defaultBlogImgUrl) ?>"
                   target="_blank"
                   style="color: blue; text-decoration: underline;">
                    View
                </a>
            </p>
        <?php endif; ?>
    </div>

    <!-- Description -->
    <div class="col-lg-6 mt-3">
      <label class="form-label">Description <span class="text-danger">*</span></label>
      <textarea name="description"
                class="form-control"
                rows="2"
                required><?= old('description', $det->description) ?></textarea>
    </div>

    <!-- Status -->
    <div class="col-lg-6 mt-3">
      <label class="form-label">Status <span class="text-danger">*</span></label>
      <select name="status" class="form-control form-select" required>
        <option value="1" <?= old('status', $det->status) == 1 ? 'selected' : '' ?>>Active</option>
        <option value="0" <?= old('status', $det->status) == 0 ? 'selected' : '' ?>>Inactive</option>
      </select>
    </div>

    <!-- Submit -->
    <div class="col-lg-12 mt-3">
      <input type="submit" class="btn btn-primary" value="Update Category">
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




