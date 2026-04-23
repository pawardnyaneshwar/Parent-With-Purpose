<!DOCTYPE html>
<html lang="en">
  <head>
    <?= $this->include('admin/include/head.php'); ?>
    <style>
        table.dataTable.table-striped>tbody>tr.odd>* {
            box-shadow: inset 0 0 0 9999px rgb(0 0 0 / 0%);
        }
        .table>:not(caption)>*>* {
            padding: 16px 16px;
            color:  #000000;
        }
    </style>
  </head>
  <body>

    <div class="page-wrapper" id="main-wrapper" data-theme="blue_theme" data-layout="vertical"
         data-sidebartype="full" data-sidebar-position="fixed" data-header-position="fixed">

      <?= $this->include('admin/include/sidebar.php'); ?>

      <div class="body-wrapper">

        <?= $this->include('admin/include/header.php'); ?>

        <div class="container-fluid">

          <!-- Header Card -->
          <div class="card bg-light-info shadow-none position-relative overflow-hidden">
            <div class="card-body px-4 py-3">
              <div class="row align-items-center">

                <div class="col-9">
                  <h4 class="fw-semibold mb-8">All Health Tips</h4>
                  <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                      <li class="breadcrumb-item">
                        <a class="text-muted" href="<?= base_url('admin/dashboard') ?>">Dashboard</a>
                      </li>
                      <li class="breadcrumb-item" aria-current="page">Health Tips</li>
                    </ol>
                  </nav>
                </div>

                <div class="col-3 text-end">
                  <a href="<?= base_url('admin/add-health-tip') ?>" class="btn btn-primary">Add New</a>
                </div>

              </div>
            </div>
          </div>

          <!-- List Card -->
          <div class="card">
            <div class="card-body">

              <?= $this->include('admin/include/flash.php'); ?>

              <div class="table-responsive mt-3">
                <table id="config-table" class="table table-bordered table-striped">
                  <thead>
                    <tr>
                      <th>Sr</th>
                      <th>Image</th>
                      <th>Name</th>
                      <th>Status</th>
                      <th>Action</th>
                    </tr>
                  </thead>

                  <tbody>
                    <?php $sr = 1; ?>
                    <?php foreach ($alldata as $h): ?>
                      <tr>
                        <td><?= $sr++ ?></td>

                        <!-- Single Image -->
                        <td>
                            <?php
                                $s3Base   = rtrim(getenv('AWS_S3_URL'), '/');
                                $imageUrl = !empty($h->image)
                                    ? $s3Base . '/uploads/health/' . $h->image
                                    : '';
                            ?>
                        
                            <?php if ($imageUrl): ?>
                                <img src="<?= esc($imageUrl) ?>"
                                     height="50"
                                     style="border-radius:4px;"
                                     alt="Health Tip Image">
                            <?php else: ?>
                                <span class="text-muted">No image</span>
                            <?php endif; ?>
                        </td>


                        <!-- Name -->
                        <td><?= $h->name ?></td>

                        <!-- Status -->
                        <td>
                          <?php if ($h->status == 1): ?>
                            <span class="badge bg-success">Active</span>
                          <?php else: ?>
                            <span class="badge bg-danger">Inactive</span>
                          <?php endif; ?>
                        </td>

                        <!-- Actions -->
                        <td>
                          <a class="btn btn-sm btn-primary"
                             href="<?= base_url('admin/edit-health-tip/'.$h->id) ?>">
                            <i class="ti ti-pencil fs-4"></i>
                          </a>

                          <a class="btn btn-sm btn-danger delete-btn"
                             href="javascript:void(0)" data-id="<?= $h->id ?>">
                            <i class="ti ti-trash fs-4"></i>
                          </a>
                        </td>
                      </tr>
                    <?php endforeach; ?>
                  </tbody>

                </table>
              </div>

              <!-- Delete Modal -->
              <div id="deleteModal" class="modal fade" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog">
                  <div class="modal-content">
                    <div class="modal-header">
                      <h5 class="modal-title">Delete Health Tip</h5>
                      <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                      <h5>Are you sure you want to delete this health tip?</h5>

                      <form method="POST" action="<?= base_url('admin/delete-health-tip') ?>">
                        <input type="hidden" name="deleteId" id="deleteId">

                        <div class="text-center mt-3">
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
      function openDeleteModal(id) {
        document.getElementById('deleteId').value = id;
        $('#deleteModal').modal('show');
      }

      $(document).on('click', '.delete-btn', function() {
        openDeleteModal($(this).data('id'));
      });
    </script>

  </body>
</html>
