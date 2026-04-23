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
                  <h4 class="fw-semibold mb-8">All Instructors</h4>
                  <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                      <li class="breadcrumb-item">
                        <a class="text-muted" href="<?= base_url('admin/dashboard') ?>">Dashboard</a>
                      </li>
                      <li class="breadcrumb-item" aria-current="page">Instructors</li>
                    </ol>
                  </nav>
                </div>

                <div class="col-3">
                  <div class="text-center">
                    <a href="<?= base_url('admin/add-instructor') ?>" class="btn btn-primary">Add New</a>
                  </div>
                </div>

              </div>
            </div>
          </div>

          <div class="card">
            <div class="card-body">

              <?= $this->include('admin/include/flash.php'); ?>

              <div class="table-responsive m-t-40">
                <table id="config-table" class="table border display table-bordered no-wrap">
                  <thead>
                    <tr>
                      <th>Sr</th>
                      <th>Image</th>
                      <th>Name</th>
                      <th>Email</th>
                      <th>Contact</th>
                      <th>Status</th>
                      <th>Action</th>
                    </tr>
                  </thead>

                  <tbody>
                    <?php $sr = 0; ?>
                    <?php foreach ($alldata as $c): $sr++; ?>
                      <tr>
                        <td><?= $sr ?></td>
                        <td>
                          <?php if (!empty($c->image)): ?>
                            <img src="<?= env('AWS_S3_URL') . '/uploads/instructors/' . $c->image ?>" alt="" width="50" height="50" class="rounded-circle">
                          <?php else: ?>
                            <img src="<?= base_url('back/dist/images/profile/user-1.jpg') ?>" alt="" width="50" height="50" class="rounded-circle">
                          <?php endif; ?>
                        </td>
                        <td><?= $c->name ?></td>
                        <td><?= $c->email ?></td>
                        <td><?= $c->contact_number ?></td>

                        <td>
                          <?php if ($c->status == 1): ?>
                            <span class="badge bg-success">Active</span>
                          <?php else: ?>
                            <span class="badge bg-danger">Inactive</span>
                          <?php endif; ?>
                        </td>

                        <td>
                          <a class="btn btn-sm btn-primary" href="<?= base_url('admin/edit-instructor/'.$c->id) ?>">
                            <i class="ti ti-pencil fs-4"></i>
                          </a>

                          <a class="btn btn-sm btn-danger delete-btn" href="javascript:void(0)" data-id="<?= $c->id ?>">
                            <i class="ti ti-trash fs-4"></i>
                          </a>
                        </td>
                      </tr>
                    <?php endforeach; ?>
                  </tbody>
                </table>
              </div>

              <!-- Delete Modal -->
              <div id="deleteModal" class="modal fade" tabindex="-1" aria-labelledby="deleteLabel" aria-hidden="true">
                <div class="modal-dialog">
                  <div class="modal-content">
                    <div class="modal-header">
                      <h5 class="modal-title" id="deleteLabel">Delete Instructor</h5>
                      <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                      <h5>Are you sure you want to delete this Instructor?</h5>
                      <form method="POST" action="<?= base_url('admin/delete-instructor') ?>">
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

            </div>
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
