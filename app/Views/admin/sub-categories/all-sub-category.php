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
                  <h4 class="fw-semibold mb-8">All Subcategories</h4>
                  <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                      <li class="breadcrumb-item"><a class="text-muted" href="<?= base_url('admin/dashboard') ?>">Dashboard</a></li>
                      <li class="breadcrumb-item" aria-current="page">Subcategories</li>
                    </ol>
                  </nav>
                </div>

                <div class="col-3 text-center">
                  <a href="<?= base_url('admin/add-subcategory') ?>" class="btn btn-primary">Add New</a>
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
                      <th>Name</th>
                      <th>Category</th>
                      <th>Parent Subcategory</th>
                      
                      <th>Slug</th>
                      <th>Status</th>
                      <th>Action</th>
                    </tr>
                  </thead>

                  <tbody>
                    <?php $sr = 0; ?>
                    <?php foreach ($alldata as $s): $sr++; ?>
                      <tr>
                        <td><?= $sr ?></td>
                        <td><?= $s->name ?></td>
                        <td><?= $categories[$s->category_id] ?? 'Unknown' ?></td>
                        <td>
                          <?php
                            $parents = !empty($s->parent_sub_id) ? json_decode($s->parent_sub_id, true) : [0];
                            if (!is_array($parents)) { $parents = [$s->parent_sub_id]; }
                            $names = [];
                            foreach ($parents as $pid) {
                                if ($pid == 0) {
                                    $names[] = 'None';
                                } else {
                                    $names[] = $subnames[$pid] ?? 'Unknown';
                                }
                            }
                            echo esc(implode(', ', $names));
                          ?>
                        </td>
                        <td><?= $s->slug ?></td>

                        <td>
                          <?php if ($s->status == 1): ?>
                            <span class="badge bg-success">Active</span>
                          <?php else: ?>
                            <span class="badge bg-danger">Inactive</span>
                          <?php endif; ?>
                        </td>

                        <td>
                          <a class="btn btn-sm btn-primary" href="<?= base_url('admin/edit-subcategory/'.$s->id) ?>">
                            <i class="ti ti-pencil fs-4"></i>
                          </a>
                          <a class="btn btn-sm btn-danger delete-btn" href="javascript:void(0)" data-id="<?= $s->id ?>">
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
                      <h5 class="modal-title">Delete Subcategory</h5>
                      <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                      <h5>Are you sure you want to delete this Subcategory?</h5>
                      <form method="POST" action="<?= base_url('admin/delete-subcategory') ?>">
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
      function openDeleteModal(id) {
        document.getElementById('deleteId').value = id;
        $('#deleteModal').modal('show');
      }

      $(document).on('click', '.delete-btn', function() {
        let id = $(this).data('id');
        openDeleteModal(id);
      });
    </script>
  </body>
</html>