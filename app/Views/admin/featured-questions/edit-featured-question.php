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
                  <h4 class="fw-semibold mb-8">Edit Featured Question</h4>
                  <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                      <li class="breadcrumb-item">
                        <a class="text-muted" href="<?= base_url('admin/dashboard') ?>">Dashboard</a>
                      </li>
                      <li class="breadcrumb-item">
                        <a class="text-muted" href="<?= base_url('admin/featured-questions') ?>">Featured Questions</a>
                      </li>
                      <li class="breadcrumb-item" aria-current="page">Edit</li>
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

<form method="POST" class="loading-form" action="<?= base_url('admin/update-featured-question') ?>">
  <input type="hidden" name="id" value="<?= $det->id ?>">

  <div class="row">

    <div class="col-lg-12 mb-3">
      <label class="form-label">Question <span class="text-danger">*</span></label>
      <textarea name="question" class="form-control" rows="2" required><?= $det->question ?></textarea>
    </div>

    <div class="col-lg-12 mb-3">
      <label class="form-label">Answer <span class="text-danger">*</span></label>
      <textarea name="answer" class="form-control" rows="4" required><?= $det->answer ?></textarea>
    </div>

    <div class="col-lg-6 mb-3">
      <label class="form-label">Status <span class="text-danger">*</span></label>
      <select name="status" class="form-control form-select" required>
        <option value="1" <?= $det->status == '1' ? 'selected' : '' ?>>Active</option>
        <option value="0" <?= $det->status == '0' ? 'selected' : '' ?>>Deactive</option>
      </select>
    </div>

    <div class="col-lg-12 mt-3">
<button type="submit" class="btn btn-primary">
  Update Question
</button>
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
