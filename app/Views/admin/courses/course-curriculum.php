<!DOCTYPE html>
<html lang="en">
  <head>
    <?= $this->include('admin/include/head.php'); ?>
    <style>
      .course-nav { display: flex; justify-content: center; margin-bottom: 30px; gap: 15px; align-items: center; }
      .course-nav a { font-weight: 600; color: #7c4dff; text-decoration: none; font-size: 16px; }
      .course-nav span { color: #ccc; }
      .course-nav a.active { border-bottom: 2px solid #7c4dff; padding-bottom: 5px; }
      .module-card { border: 1px solid #eee; margin-bottom: 15px; }
    </style>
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
                  <h4 class="fw-semibold mb-8">Course Curriculum</h4>
                  <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                      <li class="breadcrumb-item"><a class="text-muted" href="<?= base_url('admin/dashboard') ?>">Dashboard</a></li>
                      <li class="breadcrumb-item"><a class="text-muted" href="<?= base_url('admin/courses') ?>">Courses</a></li>
                      <li class="breadcrumb-item" aria-current="page">Curriculum</li>
                    </ol>
                  </nav>
                </div>
              </div>
            </div>
          </div>

          <div class="course-nav">
             <a href="<?= base_url('admin/edit-course/'.$det->id) ?>">Basic Information</a>
             <span><i class="ti ti-chevron-right"></i></span>
             <a href="<?= base_url('admin/course-media/'.$det->id) ?>">Image & Video</a>
             <span><i class="ti ti-chevron-right"></i></span>
             <a href="<?= base_url('admin/course-curriculum/'.$det->id) ?>" class="active">Curriculum</a>
             <span><i class="ti ti-chevron-right"></i></span>
             <a href="<?= base_url('admin/course-seo/'.$det->id) ?>">SEO Setup</a>
             <span><i class="ti ti-chevron-right"></i></span>
             <a href="<?= base_url('admin/course-review/'.$det->id) ?>">Review & Submit</a>
          </div>


          <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center bg-white border-bottom">
                <h5 class="mb-0">Module List</h5>
                <button class="btn btn-dark" data-bs-toggle="modal" data-bs-target="#addModuleModal">
                  <i class="ti ti-plus"></i> Add Module
                </button>
            </div>
            <div class="card-body">

              <?= $this->include('admin/include/flash.php'); ?>

              <div class="table-responsive">
                <table class="table border table-bordered">
                  <thead class="bg-light">
                    <tr>
                      <th>Serial</th>
                      <th>Module Name</th>
                      <th>Total Lessons</th>
                      <th>Status</th>
                      <th>Action</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php if(empty($modules)): ?>
                      <tr><td colspan="5" class="text-center">No modules added yet.</td></tr>
                    <?php endif; ?>
                    <?php foreach($modules as $m): ?>
                      <tr>
                        <td><?= $m->serial_number ?></td>
                        <td><?= $m->module_name ?></td>
                        <td><?= $m->total_lessons ?></td>
                        <td>
                          <?php if($m->status == 1): ?>
                            <span class="badge bg-light-success text-success">Active</span>
                          <?php else: ?>
                            <span class="badge bg-light-danger text-danger">Inactive</span>
                          <?php endif; ?>
                        </td>
                        <td>
                           <a href="<?= base_url('admin/course-lessons/'.$m->id) ?>" class="btn btn-sm btn-primary">
                             <i class="ti ti-list"></i> Lessons
                           </a>
                           <button class="btn btn-sm btn-outline-primary ms-1 edit-module-btn" 
                                   data-bs-toggle="modal" data-bs-target="#editModuleModal"
                                   data-id="<?= $m->id ?>"
                                   data-name="<?= $m->module_name ?>"
                                   data-serial="<?= $m->serial_number ?>"
                                   data-status="<?= $m->status ?>">
                             <i class="ti ti-pencil"></i>
                           </button>
                           <button class="btn btn-sm btn-danger ms-1 del-module-btn"
                                   data-bs-toggle="modal" data-bs-target="#deleteModuleModal"
                                   data-id="<?= $m->id ?>"
                                   data-name="<?= $m->module_name ?>">
                             <i class="ti ti-trash"></i>
                           </button>
                        </td>
                      </tr>
                    <?php endforeach; ?>
                  </tbody>
                </table>
              </div>

              <div class="mt-4">
                <a href="<?= base_url('admin/course-media/'.$det->id) ?>" class="btn btn-outline-secondary">Previous</a>
                <a href="<?= base_url('admin/course-seo/'.$det->id) ?>" class="btn btn-primary ms-2">Next</a>
              </div>

            </div>
          </div>

        </div>
      </div>
    </div>

    <!-- Add Module Modal -->
    <div class="modal fade" id="addModuleModal" tabindex="-1">
      <div class="modal-dialog">
        <form action="<?= base_url('admin/add-module') ?>" method="POST">
           <input type="hidden" name="course_id" value="<?= $det->id ?>">
          <div class="modal-content">
            <div class="modal-header">
               <h5 class="modal-title">Create Module</h5>
               <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
               <div class="mb-3">
                 <label class="form-label">Name <span class="text-danger">*</span></label>
                 <input type="text" name="module_name" class="form-control" required>
               </div>
               <div class="mb-3">
                 <label class="form-label">Serial <span class="text-danger">*</span></label>
                 <input type="number" name="serial_number" class="form-control" value="<?= (count($modules) + 1) ?>" required>
               </div>
               <div class="mb-3">
                 <label class="form-label d-block">Visibility Status</label>
                 <div class="form-check form-switch">
                   <input class="form-check-input" type="checkbox" name="status" checked>
                 </div>
               </div>
            </div>
            <div class="modal-footer">
              <button type="submit" class="btn btn-primary w-100 py-2" style="background-color: #7c4dff; border: none;">Save Module</button>
            </div>
          </div>
        </form>
      </div>
    </div>

    <!-- Edit Module Modal -->
    <div class="modal fade" id="editModuleModal" tabindex="-1">
      <div class="modal-dialog">
        <form action="<?= base_url('admin/update-module') ?>" method="POST">
           <input type="hidden" name="id" id="edit_module_id">
          <div class="modal-content">
            <div class="modal-header">
               <h5 class="modal-title">Edit Module</h5>
               <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
               <div class="mb-3">
                 <label class="form-label">Name <span class="text-danger">*</span></label>
                 <input type="text" name="module_name" id="edit_module_name" class="form-control" required>
               </div>
               <div class="mb-3">
                 <label class="form-label">Serial <span class="text-danger">*</span></label>
                 <input type="number" name="serial_number" id="edit_module_serial" class="form-control" required>
               </div>
               <div class="mb-3">
                 <label class="form-label d-block">Visibility Status</label>
                 <div class="form-check form-switch">
                   <input class="form-check-input" type="checkbox" name="status" id="edit_module_status">
                 </div>
               </div>
            </div>
            <div class="modal-footer">
              <button type="submit" class="btn btn-primary w-100 py-2" style="background-color: #7c4dff; border: none;">Update Module</button>
            </div>
          </div>
        </form>
      </div>
    </div>

    <div class="modal fade" id="deleteModuleModal" tabindex="-1">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="deleteLabel">Delete Module</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body text-center">
            <h5>Are you sure you want to delete this Module?</h5>
            <p class="text-danger"><strong>Module: <span id="del_module_name"></span></strong></p>
            <p class="text-muted small">This will also remove all lessons inside it.</p>
            <form method="POST" action="<?= base_url('admin/delete-module') ?>">
              <input type="hidden" name="deleteId" id="del_module_id">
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
       $(document).on('click', '.edit-module-btn', function() {
          $('#edit_module_id').val($(this).data('id'));
          $('#edit_module_name').val($(this).data('name'));
          $('#edit_module_serial').val($(this).data('serial'));
          $('#edit_module_status').prop('checked', $(this).data('status') == 1);
       });

       // Delete module modal
       $(document).on('click', '.del-module-btn', function() {
          var id   = $(this).data('id');
          var name = $(this).data('name');
          $('#del_module_name').text(name);
          $('#del_module_id').val(id);
       });

       // Submit button loader
       $(document).on('submit', 'form', function() {
         var btn = $(this).find('[type=submit]');
         btn.prop('disabled', true)
            .html('<span class="spinner-border spinner-border-sm me-1" role="status"></span> Saving...');
       });
    </script>

  </body>
</html>
