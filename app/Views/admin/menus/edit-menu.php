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
                  <h4 class="fw-semibold mb-8">Update Menu</h4>
                  <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                      <li class="breadcrumb-item">
                        <a class="text-muted" href="<?= base_url('admin/dashboard') ?>">Dashboard</a>
                      </li>
                      <li class="breadcrumb-item">Update Menu</li>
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

<form method="POST" action="<?= base_url('admin/update-menu') ?>">

  <input type="hidden" name="menuid" value="<?= $det->id ?>">
  <input type="hidden" name="parent_id" value="0">

  <div class="row">

    <!-- Menu Name -->
    <div class="col-lg-4">
      <div class="mb-3 form-group">
        <label class="form-label">Menu Name <span class="text-danger">*</span></label>
        <input type="text"
               name="menu_name"
               id="menu_name"
               class="form-control"
               required
               value="<?= old('menu_name', $det->menu_name) ?>">
      </div>
    </div>

    <!-- Slug (HIDDEN & NOT EDITABLE) -->
    <input type="hidden"
           name="slug"
           id="slug"
           value="<?= old('slug', $det->slug) ?>">

    <!-- Status -->
    <div class="col-lg-4">
      <div class="mb-3 form-group">
        <label class="form-label">Status <span class="text-danger">*</span></label>
        <select name="status" class="form-control form-select" required>
          <option value="1" <?= old('status', $det->status) == 1 ? 'selected' : '' ?>>Active</option>
          <option value="0" <?= old('status', $det->status) == 0 ? 'selected' : '' ?>>Inactive</option>
        </select>
      </div>
    </div>

    <!-- Submit -->
    <div class="col-lg-12 mt-3">
      <input type="submit" class="btn btn-primary" value="Update Menu">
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
const menuInput = document.getElementById('menu_name');
const slugInput = document.getElementById('slug');

let originalName = menuInput.value;

menuInput.addEventListener('keyup', function () {
    if (this.value !== originalName) {
        let text = this.value.toLowerCase().trim();
        text = text.replace(/[^a-z0-9]+/g, '-');
        slugInput.value = text;
    }
});
</script>


  </body>
</html>
