<!DOCTYPE html>
<html lang="en">
<head><?= $this->include('admin/include/head.php'); ?>
<style>
  #course-box { display:none; border:1px solid #dee2e6; border-radius:6px; padding:12px; max-height:220px; overflow-y:auto; margin-top:8px; background:#fafafa; }
  .course-cb-row { display:flex; align-items:center; gap:8px; padding:5px 0; border-bottom:1px solid #f0f0f0; }
  .course-cb-row:last-child { border:none; }
  .course-cb-row label { margin:0; cursor:pointer; font-size:14px; }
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
              <h4 class="fw-semibold mb-8">Edit Coupon: <code><?= $det->code ?></code></h4>
              <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                  <li class="breadcrumb-item"><a class="text-muted" href="<?= base_url('admin/dashboard') ?>">Dashboard</a></li>
                  <li class="breadcrumb-item"><a class="text-muted" href="<?= base_url('admin/course-coupons') ?>">Coupons</a></li>
                  <li class="breadcrumb-item" aria-current="page">Edit</li>
                </ol>
              </nav>
            </div>
          </div>
        </div>
      </div>

      <div class="card">
        <div class="card-body">
          <?= $this->include('admin/include/flash.php'); ?>

          <?php $currentScope = empty($det->course_ids) ? 'all' : 'specific'; ?>

          <form method="POST" action="<?= base_url('admin/update-course-coupon') ?>" class="loading-form">
            <input type="hidden" name="id" value="<?= $det->id ?>">
            <div class="row">

              <div class="col-lg-6 mb-3">
                <label class="form-label">Coupon Code</label>
                <input type="text" class="form-control bg-light" value="<?= $det->code ?>" disabled>
                <small class="text-muted">Code cannot be changed after creation.</small>
              </div>

              <div class="col-lg-3 mb-3">
                <label class="form-label">Discount Type <span class="text-danger">*</span></label>
                <select name="discount_type" class="form-control form-select" required>
                  <option value="percentage" <?= $det->discount_type == 'percentage' ? 'selected' : '' ?>>Percentage (%)</option>
                  <option value="fixed"      <?= $det->discount_type == 'fixed'      ? 'selected' : '' ?>>Fixed Amount (₹)</option>
                </select>
              </div>

              <div class="col-lg-3 mb-3">
                <label class="form-label">Discount Value <span class="text-danger">*</span></label>
                <input type="number" step="0.01" name="discount_value" class="form-control" value="<?= $det->discount_value ?>" required>
              </div>

              <!-- Course Scope -->
              <div class="col-lg-12 mb-3">
                <label class="form-label fw-semibold">Apply To <span class="text-danger">*</span></label>
                <select name="scope" id="scope" class="form-control form-select" required>
                  <option value="all"      <?= $currentScope === 'all'      ? 'selected' : '' ?>>All Courses</option>
                  <option value="specific" <?= $currentScope === 'specific' ? 'selected' : '' ?>>Specific Courses</option>
                </select>

                <div id="course-box" <?= $currentScope === 'specific' ? 'style="display:block;"' : '' ?>>
                  <p class="text-muted mb-2 mt-2" style="font-size:13px;">Select one or more courses:</p>
                  <?php foreach ($courses as $course): ?>
                    <div class="course-cb-row">
                      <input type="checkbox" name="course_ids[]" value="<?= $course->id ?>" id="c_<?= $course->id ?>" class="form-check-input mt-0"
                        <?= in_array($course->id, $selectedIds) ? 'checked' : '' ?>>
                      <label for="c_<?= $course->id ?>"><?= $course->title ?></label>
                    </div>
                  <?php endforeach; ?>
                </div>
              </div>

              <div class="col-lg-4 mb-3">
                <label class="form-label">Valid From</label>
                <input type="date" name="valid_from" class="form-control" value="<?= $det->valid_from ?>">
              </div>

              <div class="col-lg-4 mb-3">
                <label class="form-label">Valid Until</label>
                <input type="date" name="valid_until" class="form-control" value="<?= $det->valid_until ?>">
              </div>

              <div class="col-lg-4 mb-3">
                <label class="form-label">Status <span class="text-danger">*</span></label>
                <select name="status" class="form-control form-select" required>
                  <option value="1" <?= $det->status == 1 ? 'selected' : '' ?>>Active</option>
                  <option value="0" <?= $det->status == 0 ? 'selected' : '' ?>>Inactive</option>
                </select>
              </div>

              <div class="col-12 mt-2">
                <button type="submit" class="btn btn-primary px-5">Update Coupon</button>
                <a href="<?= base_url('admin/course-coupons') ?>" class="btn btn-danger ms-2">Cancel</a>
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
  const scopeSel = document.getElementById('scope');
  const courseBox = document.getElementById('course-box');
  function toggleCourseBox() {
    courseBox.style.display = scopeSel.value === 'specific' ? 'block' : 'none';
  }
  scopeSel.addEventListener('change', toggleCourseBox);
</script>
</body>
</html>
