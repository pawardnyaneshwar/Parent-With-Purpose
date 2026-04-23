<!DOCTYPE html>
<html lang="en">
  <head>
    <?= $this->include('admin/include/head.php'); ?>
    <style>
      .course-nav {
         display: flex;
         justify-content: center;
         margin-bottom: 30px;
         gap: 15px;
         align-items: center;
      }
      .course-nav a {
         font-weight: 600;
         color: #7c4dff;
         text-decoration: none;
         font-size: 16px;
      }
      .course-nav span { color: #ccc; }
      .course-nav a.active { border-bottom: 2px solid #7c4dff; padding-bottom: 5px; }
      .course-nav a.disabled { color: #999; cursor: not-allowed; pointer-events: none; }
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
                  <h4 class="fw-semibold mb-8"><?= isset($det) ? 'Edit Course' : 'Add Course' ?></h4>
                  <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                      <li class="breadcrumb-item"><a class="text-muted" href="<?= base_url('admin/dashboard') ?>">Dashboard</a></li>
                      <li class="breadcrumb-item"><a class="text-muted" href="<?= base_url('admin/courses') ?>">Courses</a></li>
                      <li class="breadcrumb-item" aria-current="page"><?= isset($det) ? 'Edit Information' : 'Basic Information' ?></li>
                    </ol>
                  </nav>
                </div>
                <div class="col-3"></div>
              </div>
            </div>
          </div>

          <?php if(isset($det)): ?>
          <div class="course-nav">
             <a href="<?= base_url('admin/edit-course/'.$det->id) ?>" class="active">Basic Information</a>
             <span><i class="ti ti-chevron-right"></i></span>
             <a href="<?= base_url('admin/course-media/'.$det->id) ?>">Image & Video</a>
             <span><i class="ti ti-chevron-right"></i></span>
             <a href="<?= base_url('admin/course-curriculum/'.$det->id) ?>">Curriculum</a>
             <span><i class="ti ti-chevron-right"></i></span>
             <a href="<?= base_url('admin/course-seo/'.$det->id) ?>">SEO Setup</a>
             <span><i class="ti ti-chevron-right"></i></span>
             <a href="<?= base_url('admin/course-review/'.$det->id) ?>">Review & Submit</a>
          </div>


          <?php endif; ?>

          <div class="card">
            <div class="card-body">

              <?= $this->include('admin/include/flash.php'); ?>

<form method="POST" action="<?= isset($det) ? base_url('admin/update-course') : base_url('admin/create-course') ?>" class="loading-form">
  <?php if(isset($det)): ?> <input type="hidden" name="id" value="<?= $det->id ?>"> <?php endif; ?>

  <div class="row">

    <div class="col-lg-12 mb-3">
      <label class="form-label">Course Title <span class="text-danger">*</span></label>
      <input type="text" name="title" class="form-control" value="<?= isset($det) ? $det->title : old('title') ?>" required>
    </div>

    <div class="col-lg-6 mb-3">
      <label class="form-label">Category <span class="text-danger">*</span></label>
      <select name="category_id" class="form-control form-select" required>
        <option value="">Select Category</option>
        <?php foreach($categories as $cat): ?>
          <option value="<?= $cat->id ?>" <?= (isset($det) && $det->category_id == $cat->id) ? 'selected' : '' ?>><?= $cat->name ?></option>
        <?php endforeach; ?>
      </select>
    </div>

    <div class="col-lg-6 mb-3">
      <label class="form-label">Level <span class="text-danger">*</span></label>
      <select name="level_id" class="form-control form-select" required>
        <option value="">Select Level</option>
        <?php foreach($levels as $lvl): ?>
          <option value="<?= $lvl->id ?>" <?= (isset($det) && $det->level_id == $lvl->id) ? 'selected' : '' ?>><?= $lvl->name ?></option>
        <?php endforeach; ?>
      </select>
    </div>

    <div class="col-lg-6 mb-3">
      <label class="form-label">Language <span class="text-danger">*</span></label>
      <select name="language_id" class="form-control form-select" required>
        <option value="">Select Language</option>
        <?php foreach($languages as $lang): ?>
          <option value="<?= $lang->id ?>" <?= (isset($det) && $det->language_id == $lang->id) ? 'selected' : '' ?>><?= $lang->name ?></option>
        <?php endforeach; ?>
      </select>
    </div>

    <div class="col-lg-6 mb-3">
      <label class="form-label">Price <span class="text-danger">*</span></label>
      <input type="number" step="0.01" name="price" class="form-control" value="<?= isset($det) ? $det->price : old('price') ?>" required>
    </div>

    <div class="col-lg-6 mb-3">
      <label class="form-label">Discount Price (Offer)</label>
      <input type="number" step="0.01" name="discount_price" class="form-control" value="<?= isset($det) ? $det->discount_price : old('discount_price') ?>">
    </div>

    <div class="col-lg-6 mb-3">
      <label class="form-label">Status <span class="text-danger">*</span></label>
      <select name="status" class="form-control form-select" required>
        <option value="1" <?= (isset($det) && $det->status == 1) ? 'selected' : '' ?>>Active</option>
        <option value="0" <?= (isset($det) && $det->status == 0) ? 'selected' : '' ?>>Inactive</option>
      </select>
    </div>

    <div class="col-lg-12 mb-3">
      <label class="form-label">Short Description</label>
      <textarea name="short_description" class="form-control" rows="2"><?= isset($det) ? $det->short_description : old('short_description') ?></textarea>
    </div>

    <div class="col-lg-12 mb-3">
      <label class="form-label">Description</label>
      <textarea name="description" class="form-control editor" rows="6"><?= isset($det) ? $det->description : old('description') ?></textarea>
    </div>

    <div class="col-lg-12 mt-3 text-start">
      <button type="submit" class="btn btn-primary"><?= isset($det) ? 'Save & Next' : 'Create & Proceed' ?></button>
      <a href="<?= base_url('admin/courses') ?>" class="btn btn-danger">Cancel</a>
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
