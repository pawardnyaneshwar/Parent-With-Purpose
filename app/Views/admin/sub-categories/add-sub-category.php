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
                  <h4 class="fw-semibold mb-8">Add Subcategory</h4>
                  <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                      <li class="breadcrumb-item">
                        <a class="text-muted" href="<?= base_url('admin/dashboard') ?>">Dashboard</a>
                      </li>
                      <li class="breadcrumb-item" aria-current="page">Add Subcategory</li>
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

              <form method="POST" action="<?= base_url('admin/create-subcategory') ?>" enctype="multipart/form-data">
                <div class="row">
                  <div class="col-lg-12">
                    <div class="row">

                      <!-- Select Main Category -->
                     <div class="col-lg-6">
                      <div class="mb-3 form-group">
                        <label class="form-label">
                          Select Category <span class="text-danger">*</span>
                        </label>
                    
                        <select name="category_id"
                                class="form-control select-search"
                                required>
                          <option value="">Select Category</option>
                    
                          <?php foreach ($categories as $id => $name): ?>
                            <option value="<?= $id ?>"><?= esc($name) ?></option>
                          <?php endforeach; ?>
                        </select>
                      </div>
                    </div>


                      <!-- Select Parent Subcategory -->
                      <div class="col-lg-6">
                        <div class="mb-3 form-group">
                          <label class="form-label">
                            Parent Subcategories
                          </label>
                          <select name="parent_sub_id[]" class="form-control select-search" multiple="multiple">
                            <option value="0">None (Primary Subcategory)</option>
                            <?php foreach ($allsubs as $sid => $sname): ?>
                              <option value="<?= $sid ?>"><?= esc($sname) ?></option>
                            <?php endforeach; ?>
                          </select>
                        </div>
                      </div>

                      <!-- Subcategory Name -->
                      <div class="col-lg-6">
                        <div class="mb-3 form-group">
                          <label class="form-label">Subcategory Name <span class="text-danger">*</span></label>
                          <input type="text" name="name" required class="form-control">
                        </div>
                      </div>
                        <!-- Subcategory Icon -->
                        <div class="col-lg-6">
                          <div class="mb-3 form-group">
                            <label class="form-label">
                              Subcategory Icon
                            </label>
                        
                            <input type="file"
                                   name="icon_image"
                                   class="form-control"
                                   accept="image/*"
                                   >
                        
                            <!-- helper text like screenshot -->
                            <small class="form-text text-muted">
                              Recommended icon size:
                              <strong>56 × 56 px</strong>.
                              Please upload a square image.
                            </small>
                          </div>
                        </div>

                      <!-- Status -->
                      <div class="col-lg-6">
                        <div class="mb-3 form-group">
                          <label class="form-label">Status <span class="text-danger">*</span></label>
                          <select name="status" required class="form-control form-select">
                            <option value="1">Active</option>
                            <option value="0">Inactive</option>
                          </select>
                        </div>
                      </div>

                      <div class="col-lg-12">
                        <input type="submit" class="btn btn-primary mt-3" value="Save Subcategory">
                      </div>

                    </div>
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