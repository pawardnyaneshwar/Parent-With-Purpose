<!DOCTYPE html>
<html lang="en">
  <head>
    <?= $this->include('admin/include/head.php'); ?>
    <style>
      .course-nav { display: flex; justify-content: center; margin-bottom: 30px; gap: 15px; align-items: center; }
      .course-nav a { font-weight: 600; color: #7c4dff; text-decoration: none; font-size: 16px; }
      .course-nav span { color: #ccc; }
      .course-nav a.active { border-bottom: 2px solid #7c4dff; padding-bottom: 5px; }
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
                  <h4 class="fw-semibold mb-8">Edit Course - SEO Setup</h4>
                  <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                      <li class="breadcrumb-item"><a class="text-muted" href="<?= base_url('admin/dashboard') ?>">Dashboard</a></li>
                      <li class="breadcrumb-item"><a class="text-muted" href="<?= base_url('admin/courses') ?>">Courses</a></li>
                      <li class="breadcrumb-item" aria-current="page">SEO Setup</li>
                    </ol>
                  </nav>
                </div>
              </div>
            </div>
          </div>

          <div class="course-nav">
             <a href="<?= base_url('admin/edit-course/'.$det->id) ?>">Basic Information</a>
             <span><i class="ti ti-chevron-right"></i></span>
             <a href="<?= base_url('admin/course-media/'.$det->id) ?>">Image & Video</a>
             <span><i class="ti ti-chevron-right"></i></span>
             <a href="<?= base_url('admin/course-curriculum/'.$det->id) ?>">Curriculum</a>
             <span><i class="ti ti-chevron-right"></i></span>
             <a href="<?= base_url('admin/course-seo/'.$det->id) ?>" class="active">SEO Setup</a>
             <span><i class="ti ti-chevron-right"></i></span>
             <a href="<?= base_url('admin/course-review/'.$det->id) ?>">Review & Submit</a>
          </div>


          <div class="card">
            <div class="card-body">

              <?= $this->include('admin/include/flash.php'); ?>

<form method="POST" action="<?= base_url('admin/update-course-seo') ?>" class="loading-form">
  <input type="hidden" name="id" value="<?= $det->id ?>">

  <div class="row">

    <div class="col-lg-12 mb-4">
      <label class="form-label">SEO Title</label>
      <input type="text" name="seo_title" class="form-control" value="<?= $det->seo_title ?>">
    </div>

    <div class="col-lg-12 mb-4">
      <label class="form-label">SEO Keywords</label>
      <textarea name="seo_keywords" class="form-control" rows="3"><?= $det->seo_keywords ?></textarea>
      <small class="text-muted">Comma separated keywords.</small>
    </div>

    <div class="col-lg-12 mb-4">
      <label class="form-label">SEO Description</label>
      <textarea name="seo_description" class="form-control" rows="4"><?= $det->seo_description ?></textarea>
    </div>

    <div class="col-lg-12 mt-4">
      <a href="<?= base_url('admin/course-curriculum/'.$det->id) ?>" class="btn btn-outline-secondary">Previous</a>
      <button type="submit" class="btn btn-primary ms-2 px-4">Save & Review</button>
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
