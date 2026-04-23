<!DOCTYPE html>
<html lang="en">
  <head>
    <?= $this->include('admin/include/head.php'); ?>
    <style>
      .course-nav { display: flex; justify-content: center; margin-bottom: 30px; gap: 15px; align-items: center; }
      .course-nav a { font-weight: 600; color: #7c4dff; text-decoration: none; font-size: 16px; }
      .course-nav span { color: #ccc; }
      .course-nav a.active { border-bottom: 2px solid #7c4dff; padding-bottom: 5px; }
      .review-section { margin-bottom: 30px; border-bottom: 1px solid #eee; padding-bottom: 20px; }
      .review-label { font-weight: 700; color: #555; width: 180px; display: inline-block; }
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
                  <h4 class="fw-semibold mb-8">Review & Submit</h4>
                  <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                      <li class="breadcrumb-item"><a class="text-muted" href="<?= base_url('admin/dashboard') ?>">Dashboard</a></li>
                      <li class="breadcrumb-item"><a class="text-muted" href="<?= base_url('admin/courses') ?>">Courses</a></li>
                      <li class="breadcrumb-item" aria-current="page">Review</li>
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
             <a href="<?= base_url('admin/course-seo/'.$det->id) ?>">SEO Setup</a>
             <span><i class="ti ti-chevron-right"></i></span>
             <a href="<?= base_url('admin/course-review/'.$det->id) ?>" class="active">Review & Submit</a>
          </div>

          <div class="card">
            <div class="card-body">

              <?= $this->include('admin/include/flash.php'); ?>

              <div class="review-section">
                <h5 class="mb-4 text-primary">1. Basic Information</h5>
                <div class="mb-2"><span class="review-label">Title:</span> <?= $det->title ?></div>
                <div class="mb-2"><span class="review-label">Category:</span> <?= $det->category_name ?></div>
                <div class="mb-2"><span class="review-label">Level:</span> <?= $det->level_name ?></div>
                <div class="mb-2"><span class="review-label">Language:</span> <?= $det->language_name ?></div>
                <div class="mb-2"><span class="review-label">Instructor:</span> <?= $det->instructor_name ?></div>
                <div class="mb-2"><span class="review-label">Price:</span> ₹<?= $det->price ?> (Discount: ₹<?= $det->discount_price ?>)</div>
                <div class="mb-2"><span class="review-label">Status:</span> <?= $det->status == 1 ? 'Active' : 'Inactive' ?></div>
              </div>

              <div class="review-section">
                <h5 class="mb-4 text-primary">2. Media</h5>
                <div class="row">
                   <div class="col-md-4">
                      <label class="review-label">Thumbnail:</label><br>
                      <?php if($det->thumbnail): ?>
                        <img src="<?= env('AWS_S3_URL') . 'uploads/courses/' . $det->thumbnail ?>" class="img-fluid rounded shadow-sm mt-2" style="max-height: 150px;">
                      <?php else: ?>
                        <p class="text-muted">No thumbnail uploaded.</p>
                      <?php endif; ?>
                   </div>
                   <div class="col-md-8">
                      <div class="mb-2"><span class="review-label">Video Source:</span> <?= $det->video_source ?></div>
                      <div class="mb-2"><span class="review-label">Video Link:</span> <a href="<?= $det->video_link ?>" target="_blank"><?= $det->video_link ?></a></div>
                   </div>
                </div>
              </div>

              <div class="review-section">
                <h5 class="mb-4 text-primary">3. Curriculum Summary</h5>
                <p><strong>Total Modules:</strong> <?= count($modules) ?></p>
                <div class="accordion" id="curriculumAccordion">
                  <?php foreach($modules as $index => $m): ?>
                    <div class="accordion-item">
                      <h2 class="accordion-header">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#mod<?= $m->id ?>">
                          <?= $m->serial_number ?>. <?= $m->module_name ?> (<?= count($m->lessons) ?> Lessons)
                        </button>
                      </h2>
                      <div id="mod<?= $m->id ?>" class="accordion-collapse collapse" data-bs-parent="#curriculumAccordion">
                        <div class="accordion-body">
                          <ul class="list-group list-group-flush">
                            <?php foreach($m->lessons as $l): ?>
                              <li class="list-group-item d-flex justify-content-between align-items-center">
                                <?= $l->serial_number ?>. <?= $l->lesson_name ?>
                                <span class="badge bg-light-info text-dark rounded-pill"><?= $l->visibility ?></span>
                              </li>
                            <?php endforeach; ?>
                          </ul>
                        </div>
                      </div>
                    </div>
                  <?php endforeach; ?>
                </div>
              </div>

              <div class="review-section border-0">
                <h5 class="mb-4 text-primary">4. SEO Details</h5>
                <div class="mb-2"><span class="review-label">SEO Title:</span> <?= $det->seo_title ?></div>
                <div class="mb-2"><span class="review-label">SEO Keywords:</span> <?= $det->seo_keywords ?></div>
                <div class="mb-2"><span class="review-label">SEO Description:</span> <?= $det->seo_description ?></div>
              </div>

              <div class="mt-5 text-center">
                <a href="<?= base_url('admin/course-seo/'.$det->id) ?>" class="btn btn-outline-secondary px-4 me-3">Previous Step</a>
                <a href="<?= base_url('admin/courses') ?>" class="btn btn-primary px-5 py-2 fw-bold" style="background: #7c4dff; border: none;">Finish & Publish Course</a>
              </div>

            </div>
          </div>

        </div>
      </div>
    </div>

    <?= $this->include('admin/include/mobnav.php'); ?>
    <?= $this->include('admin/include/footerjs.php'); ?>

  </body>
</html>
