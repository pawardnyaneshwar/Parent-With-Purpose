<!DOCTYPE html>
<html lang="en">
<head><?= $this->include('admin/include/head.php'); ?></head>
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
              <h4 class="fw-semibold mb-8">Course Coupons</h4>
              <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                  <li class="breadcrumb-item"><a class="text-muted" href="<?= base_url('admin/dashboard') ?>">Dashboard</a></li>
                  <li class="breadcrumb-item" aria-current="page">Coupons</li>
                </ol>
              </nav>
            </div>
            <div class="col-3 text-end">
              <a href="<?= base_url('admin/add-course-coupon') ?>" class="btn btn-primary">+ Add Coupon</a>
            </div>
          </div>
        </div>
      </div>

      <div class="card">
        <div class="card-body">
          <?= $this->include('admin/include/flash.php'); ?>
          <div class="table-responsive">
            <table id="config-table" class="table border table-bordered no-wrap">
              <thead>
                <tr>
                  <th>#</th>
                  <th>Code</th>
                  <th>Discount</th>
                  <th>Applies To</th>
                  <th>Valid From</th>
                  <th>Valid Until</th>
                  <th>Status</th>
                  <th>Action</th>
                </tr>
              </thead>
              <tbody>
                <?php $i = 0; foreach ($alldata as $c): $i++; ?>
                <tr>
                  <td><?= $i ?></td>
                  <td><code><?= $c->code ?></code></td>
                  <td>
                    <?php if ($c->discount_type === 'percentage'): ?>
                      <span class="badge bg-primary"><?= $c->discount_value ?>% OFF</span>
                    <?php else: ?>
                      <span class="badge bg-warning text-dark">₹<?= number_format($c->discount_value, 0) ?> OFF</span>
                    <?php endif; ?>
                  </td>
                  <td>
                    <?php if (!empty($c->course_labels)): ?>
                      <?php
                        $names = explode(', ', $c->course_labels);
                        echo htmlspecialchars($names[0]);
                        if (count($names) > 1) echo ' <span class="badge bg-light-info text-info">+' . (count($names) - 1) . ' more</span>';
                      ?>
                    <?php else: ?>
                      <span class="badge bg-light-success text-success">All Courses</span>
                    <?php endif; ?>
                  </td>
                  <td><?= $c->valid_from  ?: '<span class="text-muted">—</span>' ?></td>
                  <td><?= $c->valid_until ?: '<span class="text-muted">No expiry</span>' ?></td>
                  <td>
                    <?= $c->status
                      ? '<span class="badge bg-light-success text-success">Active</span>'
                      : '<span class="badge bg-light-danger text-danger">Inactive</span>' ?>
                  </td>
                  <td>
                    <a href="<?= base_url('admin/edit-course-coupon/'.$c->id) ?>" class="btn btn-sm btn-primary"><i class="ti ti-pencil"></i></a>
                    <button class="btn btn-sm btn-danger delete-btn" data-id="<?= $c->id ?>"><i class="ti ti-trash"></i></button>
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


<!-- Delete Modal -->
<div id="deleteModal" class="modal fade" tabindex="-1" aria-labelledby="deleteLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="deleteLabel">Delete Coupon</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body text-center">
        <h5>Are you sure you want to delete this Coupon?</h5>
        <form method="POST" action="<?= base_url('admin/delete-course-coupon') ?>">
          <input type="hidden" name="deleteId" id="deleteId">
          <div class="form-group text-center mt-3">
            <input type="submit" class="btn btn-primary" value="Yes">
            <button type="button" class="btn btn-danger" data-bs-dismiss="modal">No</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>


<?= $this->include('admin/include/mobnav.php'); ?>
<?= $this->include('admin/include/footerjs.php'); ?>

<script>
  $(document).on('click', '.delete-btn', function() {
      let id = $(this).data('id');
      $('#deleteId').val(id);
      $('#deleteModal').modal('show');
  });
</script>

</body>
</html>

