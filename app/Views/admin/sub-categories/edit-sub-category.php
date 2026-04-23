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
                  <h4 class="fw-semibold mb-8">Update Subcategory</h4>
                  <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                      <li class="breadcrumb-item"><a class="text-muted" href="<?= base_url('admin/dashboard') ?>">Dashboard</a></li>
                      <li class="breadcrumb-item" aria-current="page">Update Subcategory</li>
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

              <form method="POST" action="<?= base_url('admin/update-subcategory') ?>" enctype="multipart/form-data">

                <input type="hidden" name="id" value="<?= $det->id ?>">

                <div class="row">

                  <!-- Category Select -->
                 <div class="col-lg-6 mt-3">
                      <label class="form-label">
                        Select Category <span class="text-danger">*</span>
                      </label>
                    
                      <select name="category_id"
                              class="form-control form-select select-search"
                              required>
                        <option value="">Select Category</option>
                    
                        <?php foreach ($categories as $cid => $cname): ?>
                          <option value="<?= $cid ?>"
                            <?= (!empty($det) && $det->category_id == $cid ? 'selected' : '') ?>>
                            <?= esc($cname) ?>
                          </option>
                        <?php endforeach; ?>
                      </select>
                    </div>

                  <!-- Parent Subcategory -->
                  <div class="col-lg-6 mt-3">
                    <label class="form-label">
                      Parent Subcategory 
                    </label>
                    <?php
                    // Decode the stored parent IDs, defaulting to array with 0 if empty
                    $selectedParents = !empty($det->parent_sub_id) ? json_decode($det->parent_sub_id, true) : [0];
                    if (!is_array($selectedParents)) {
                        $selectedParents = [$det->parent_sub_id];
                    }
                    ?>
                    <select name="parent_sub_id[]" class="form-control form-select select-search" multiple="multiple">
                      <option value="0" <?= in_array(0, $selectedParents) ? 'selected' : '' ?>>None (Primary Subcategory)</option>
                      <?php foreach ($allsubs as $sid => $sname): ?>
                        <option value="<?= $sid ?>" <?= in_array($sid, $selectedParents) ? 'selected' : '' ?>>
                          <?= esc($sname) ?>
                        </option>
                      <?php endforeach; ?>
                    </select>
                  </div>

                  <!-- Subcategory Name -->
                  <div class="col-lg-6 mt-3">
                    <label class="form-label">Subcategory Name <span class="text-danger">*</span></label>
                    <input type="text" name="name" value="<?= $det->name ?>" required class="form-control">
                  </div>
                    <!-- Subcategory Icon -->
                    <div class="col-lg-6 mt-3">
                      <label class="form-label">
                        Subcategory Icon
                      </label>
                    
                      <input type="file"
                             name="icon_image"
                             class="form-control"
                             accept="image/*">
                    
                      <!-- helper text -->
                      <small class="form-text text-muted">
                        Recommended icon size:
                        <strong>56 × 56 px</strong>.
                        Please upload a square image.
                      </small>
                    
                      <!-- Existing icon preview -->
                      <?php if (!empty($det->icon_image)): ?>
                        <div class="mt-2 d-flex align-items-center gap-2">
                          <img src="<?= $s3Base .'/uploads/subcategory-icons/' . $det->icon_image ?>"
                               alt="Subcategory Icon"
                               width="56"
                               height="56"
                               style="object-fit: cover; border-radius: 8px; border: 1px solid #ddd;">
                    
                          <small class="text-muted">
                            Upload new image to replace
                          </small>
                        </div>
                      <?php endif; ?>
                    </div>

                  <!-- Status -->
                  <div class="col-lg-6 mt-3">
                    <label class="form-label">Status <span class="text-danger">*</span></label>
                    <select name="status" class="form-control form-select" required>
                      <option value="1" <?= ($det->status == 1 ? 'selected' : '') ?>>Active</option>
                      <option value="0" <?= ($det->status == 0 ? 'selected' : '') ?>>Inactive</option>
                    </select>
                  </div>

                  <!-- Submit -->
                  <div class="col-lg-12 mt-3">
                    <input type="submit" class="btn btn-primary" value="Update Subcategory">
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