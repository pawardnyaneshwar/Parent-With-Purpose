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
                  <h4 class="fw-semibold mb-8">All Courses</h4>
                  <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                      <li class="breadcrumb-item">
                        <a class="text-muted" href="<?= base_url('admin/dashboard') ?>">Dashboard</a>
                      </li>
                      <li class="breadcrumb-item" aria-current="page">Courses</li>
                    </ol>
                  </nav>
                </div>

                <div class="col-3">
                  <div class="text-center">
                    <a href="<?= base_url('admin/add-course') ?>" class="btn btn-primary">Add New Course</a>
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
                      <th>Thumbnail</th>
                      <th>Course Title</th>
                      <th>Category</th>
                      <th>Price</th>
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
                          <?php if (!empty($c->thumbnail)): ?>
                            <img src="<?= env('AWS_S3_URL') . '/uploads/courses/' . $c->thumbnail ?>" alt="" width="50" height="40" class="rounded">
                          <?php else: ?>
                            <img src="<?= base_url('back/dist/images/blog/blog-img1.jpg') ?>" alt="" width="50" height="40" class="rounded">
                          <?php endif; ?>
                        </td>
                        <td><?= $c->title ?></td>
                        <td><?= $c->category_name ?></td>
                        <td>
                          <?php if($c->discount_price > 0): ?>
                             <del class="text-muted fs-2">₹<?= $c->price ?></del> ₹<?= $c->discount_price ?>
                          <?php else: ?>
                             ₹<?= $c->price ?>
                          <?php endif; ?>
                        </td>

                        <td>
                          <?php if ($c->status == 1): ?>
                            <span class="badge bg-success">Active</span>
                          <?php else: ?>
                            <span class="badge bg-danger">Inactive</span>
                          <?php endif; ?>
                        </td>

                        <td>
                          <a class="btn btn-sm btn-primary" href="<?= base_url('admin/edit-course/'.$c->id) ?>" title="Edit Info">
                            <i class="ti ti-pencil fs-4"></i>
                          </a>
                          
                          <!-- <a class="btn btn-sm btn-info" href="<?= base_url('admin/course-media/'.$c->id) ?>" title="Media">
                            <i class="ti ti-photo fs-4"></i>
                          </a>

                          <a class="btn btn-sm btn-warning" href="<?= base_url('admin/course-curriculum/'.$c->id) ?>" title="Curriculum">
                            <i class="ti ti-list-details fs-4"></i>
                          </a>

                          <a class="btn btn-sm btn-success" href="<?= base_url('admin/course-seo/'.$c->id) ?>" title="SEO">
                            <i class="ti ti-search fs-4"></i>
                          </a> -->

                          <a class="btn btn-sm btn-danger delete-btn" href="javascript:void(0)" data-id="<?= $c->id ?>">
                            <i class="ti ti-trash fs-4"></i>
                          </a>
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

    </div>
    
    <!-- Delete Modal -->
    <div id="deleteModal" class="modal fade" tabindex="-1" aria-labelledby="deleteLabel" aria-hidden="true">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="deleteLabel">Delete Course</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body text-center">
            <h5>Are you sure you want to delete this Course?</h5>
            <form method="POST" action="<?= base_url('admin/delete-course') ?>">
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

