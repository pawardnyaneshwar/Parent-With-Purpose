<!DOCTYPE html>
<html lang="en">
<head>
  <?= $this->include('admin/include/head.php'); ?>
</head>

<body>

<div class="page-wrapper" id="main-wrapper" data-theme="blue_theme"
     data-layout="vertical" data-sidebartype="full"
     data-sidebar-position="fixed" data-header-position="fixed">

  <!-- Sidebar -->
  <?= $this->include('admin/include/sidebar.php'); ?>

  <!-- Main Wrapper -->
  <div class="body-wrapper">

    <!-- Header -->
    <?= $this->include('admin/include/header.php'); ?>

    <div class="container-fluid">

      <!-- Title Card -->
      <div class="card bg-light-info shadow-none position-relative overflow-hidden">
        <div class="card-body px-4 py-3">
          <div class="row align-items-center">
            <div class="col-9">
              <h4 class="fw-semibold mb-8">Login Approval</h4>
              <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                  <li class="breadcrumb-item">
                    <a class="text-muted" href="<?= base_url('admin/dashboard') ?>">Dashboard</a>
                  </li>
                  <li class="breadcrumb-item">Authors</li>
                  <li class="breadcrumb-item">Login Approval</li>
                </ol>
              </nav>
            </div>
          </div>
        </div>
      </div>

      <!-- Table -->
      <div class="card">
        <div class="card-body">

          <?= $this->include('admin/include/flash.php'); ?>

          <div class="table-responsive m-t-40">
            <table id="config-table"
                   class="table border table-bordered no-wrap display">

              <thead>
                <tr>
                  <th>Sr</th>
                  <th>Name</th>
                  <th>Email</th>
                  <th>Phone</th>
                  <th>Profile</th>
                  <th>Approval Status</th>
                  <th>Created</th>
                  <th>Action</th>
                </tr>
              </thead>

              <tbody>

              <?php $sr = 1; ?>
              <?php foreach ($authors as $a): ?>
              <tr>

                <td><?= $sr++ ?></td>

                <td><?= esc($a->name) ?></td>

                <td><?= esc($a->email) ?></td>

                <td><?= esc($a->phone) ?></td>

                <!-- Profile Image -->
                <td>
                  <?php if (!empty($a->profile_image)): ?>
                    <img src="<?= getenv('AWS_S3_URL') ?>/uploads/authors/<?= esc($a->profile_image) ?>"
                         width="45" height="45"
                         class="rounded"
                         style="object-fit:cover;">
                  <?php else: ?>
                    <span class="badge bg-light text-muted">N/A</span>
                  <?php endif; ?>
                </td>

                <!-- Approval Status -->
                <td>
                  <?php if ($a->admin_approved == 0): ?>
                    <span class="badge bg-warning">Pending</span>
                  <?php elseif ($a->admin_approved == 1): ?>
                    <span class="badge bg-success">Approved</span>
                  <?php else: ?>
                    <span class="badge bg-danger">Rejected</span>
                  <?php endif; ?>
                </td>

                <td><?= date('d M, Y', strtotime($a->created)) ?></td>

                <!-- Actions -->
                <td class="text-center">
                    <a href="<?= base_url('admin/system/edit-author/' . $a->id) ?>"
                       class="btn btn-sm btn-primary me-1">
                        <i class="ti ti-eye"></i>
                    </a>

                  <?php if ($a->admin_approved != 1): ?>
                  <!-- Approve -->
                  <form method="post"
                        action="<?= base_url('admin/approve-author') ?>"
                        class="d-inline">
                    <input type="hidden" name="author_id" value="<?= $a->id ?>">
                    <button class="btn btn-sm btn-success">
                      Approve
                    </button>
                  </form>
                  <?php endif; ?>

                  <?php if ($a->admin_approved != 2): ?>
                  <!-- Reject -->
                  <button type="button"
                          class="btn btn-sm btn-danger reject-btn"
                          data-id="<?= $a->id ?>">
                    Reject
                  </button>
                  <?php endif; ?>

                </td>

              </tr>
              <?php endforeach; ?>

              </tbody>

            </table>
          </div>

        </div>
      </div>

    </div>

  </div>

</div>

<!-- Reject Modal -->
<div class="modal fade" id="rejectModal" tabindex="-1">
  <div class="modal-dialog">
    <form method="post"
          action="<?= base_url('admin/reject-author') ?>"
          class="modal-content">

      <div class="modal-header">
        <h5 class="modal-title">Reject Author</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body">
        <input type="hidden" name="author_id" id="rejectAuthorId">

        <textarea name="remark"
                  class="form-control"
                  rows="4"
                  placeholder="Enter rejection reason"
                  required></textarea>
      </div>

      <div class="modal-footer">
        <button type="submit"
                class="btn btn-danger"
                id="rejectSubmitBtn">
            <span class="spinner-border spinner-border-sm me-1 d-none"
                  id="rejectLoader"></span>
            Reject
        </button>
        <button type="button" class="btn btn-secondary"
                data-bs-dismiss="modal">Cancel</button>
      </div>

    </form>
  </div>
</div>

<?= $this->include('admin/include/mobnav.php'); ?>
<?= $this->include('admin/include/footerjs.php'); ?>
<script>
$(document).on('submit', '#rejectModal form', function () {

    // Disable button
    $('#rejectSubmitBtn').prop('disabled', true);

    // Show loader
    $('#rejectLoader').removeClass('d-none');

});
</script>

<script>
$(document).on('click', '.reject-btn', function () {
  $('#rejectAuthorId').val($(this).data('id'));
  $('#rejectModal').modal('show');
});
</script>

</body>
</html>
