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
                  <h4 class="fw-semibold mb-8">Lesson List</h4>
                  <p class="mb-0">Course: <?= $course->title ?> >> Module: <?= $module->module_name ?></p>
                </div>
              </div>
            </div>
          </div>

          <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center bg-white border-bottom">
                <h5 class="mb-0">Module : <?= $module->module_name ?></h5>
                <button class="btn btn-dark" data-bs-toggle="modal" data-bs-target="#addLessonModal">
                  <i class="ti ti-plus"></i> Add Lesson
                </button>
            </div>
            <div class="card-body">
              <?= $this->include('admin/include/flash.php'); ?>

              <div class="table-responsive">
                <table class="table border table-bordered">

                  <thead class="bg-light">
                    <tr>
                      <th>Serial</th>
                      <th>Name</th>
                      <th>Visibility</th>
                      <th>Status</th>
                      <th>Action</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php if(empty($lessons)): ?>
                      <tr><td colspan="5" class="text-center">No lessons added yet.</td></tr>
                    <?php endif; ?>
                    <?php foreach($lessons as $l): ?>
                      <tr>
                        <td><?= $l->serial_number ?></td>
                        <td><?= $l->lesson_name ?></td>
                        <td>
                           <span class="badge bg-<?= $l->visibility == 'Public' ? 'light-success text-success' : 'light-danger text-danger' ?>">
                             <?= $l->visibility ?>
                           </span>
                        </td>
                        <td><span class="badge bg-light-success text-success">Active</span></td>
                        <td>
                           <button class="btn btn-sm btn-outline-primary edit-lesson-btn"
                                   data-bs-toggle="modal" data-bs-target="#editLessonModal"
                                   data-id="<?= $l->id ?>"
                                   data-name="<?= $l->lesson_name ?>"
                                   data-serial="<?= $l->serial_number ?>"
                                   data-source="<?= $l->video_source ?>"
                                   data-video="<?= $l->lesson_video ?>"
                                   data-videofile="<?= $l->video_file ?>"
                                   data-duration="<?= $l->duration ?>"
                                   data-public="<?= $l->visibility == 'Public' ? 1 : 0 ?>"
                                   data-status="<?= $l->status ?>">
                                   <div class="d-none lesson-desc-data"><?= $l->description ?></div>
                             <i class="ti ti-pencil"></i>
                           </button>
                           <button class="btn btn-sm btn-danger ms-1 del-lesson-btn"
                                   data-bs-toggle="modal" data-bs-target="#deleteLessonModal"
                                   data-id="<?= $l->id ?>"
                                   data-name="<?= $l->lesson_name ?>">
                             <i class="ti ti-trash"></i>
                           </button>
                        </td>
                      </tr>
                    <?php endforeach; ?>
                  </tbody>
                </table>
              </div>

              <div class="mt-4">
                <a href="<?= base_url('admin/course-curriculum/'.$course->id) ?>" class="btn btn-outline-secondary">Previous</a>
                <a href="<?= base_url('admin/course-curriculum/'.$course->id) ?>" class="btn btn-primary ms-2">Back to Modules</a>
              </div>

            </div>
          </div>

        </div>
      </div>
    </div>

    <div class="modal fade" id="deleteLessonModal" tabindex="-1">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="deleteLabel">Delete Lesson</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body text-center">
            <h5>Are you sure you want to delete this Lesson?</h5>
            <p class="text-danger"><strong>Lesson: <span id="del_lesson_name"></span></strong></p>
            <form method="POST" action="<?= base_url('admin/delete-lesson') ?>">
              <input type="hidden" name="deleteId" id="del_lesson_id">
              <div class="form-group text-center mt-3">
                <input type="submit" class="btn btn-primary" value="Yes">
                <button type="button" class="btn btn-danger" data-bs-dismiss="modal">No</button>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>


    <!-- Add Lesson Modal -->
    <div class="modal fade" id="addLessonModal" tabindex="-1">
      <div class="modal-dialog modal-lg">
        <form action="<?= base_url('admin/add-lesson') ?>" method="POST" enctype="multipart/form-data">
           <input type="hidden" name="module_id" value="<?= $module->id ?>">
          <div class="modal-content">
            <div class="modal-header">
               <h5 class="modal-title">Create New Lesson</h5>
               <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
               <div class="mb-3">
                 <label class="form-label">Name *</label>
                 <input type="text" name="lesson_name" class="form-control" required>
               </div>

               <div class="mb-3">
                 <label class="form-label">Video Source *</label>
                 <select name="video_source" class="form-control form-select add-src" required>
                    <option value="Youtube">Youtube</option>
                    <option value="Vimeo">Vimeo</option>
                    <option value="Upload">Upload File</option>
                 </select>
               </div>

               <!-- Link input (shown for Youtube/Vimeo) -->
               <div class="mb-3 add-link-wrap">
                 <label class="form-label">Video Link *</label>
                 <input type="text" name="lesson_video" class="form-control" placeholder="https://...">
               </div>

               <!-- File input (shown only for Upload) -->
               <div class="mb-3 add-file-wrap" style="display:none;">
                 <label class="form-label">Upload Video File *</label>
                 <input type="file" name="video_file" class="form-control" accept="video/*">
               </div>

               <div class="mb-3">
                 <label class="form-label">Video Duration (minutes) *</label>
                 <input type="text" name="duration" class="form-control" required>
               </div>
               <div class="mb-3">
                 <label class="form-label">Serial *</label>
                 <input type="number" name="serial_number" class="form-control" value="<?= (count($lessons) + 1) ?>" required>
               </div>
               <div class="mb-3">
                 <label class="form-label">Description</label>
                 <textarea name="description" class="form-control editor" rows="4"></textarea>
               </div>
               <div class="mb-3 d-flex justify-content-between align-items-center">
                  <label class="form-label mb-0">Make it Public</label>
                  <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" name="is_public" checked>
                  </div>
               </div>
               <div class="mb-3 d-flex justify-content-between align-items-center">
                  <label class="form-label mb-0">Visibility Status</label>
                  <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" name="status" checked>
                  </div>
               </div>
            </div>
            <div class="modal-footer">
              <button type="submit" class="btn btn-primary w-100 py-2" style="background-color:#7c4dff;border:none;">Save Lesson</button>
            </div>
          </div>
        </form>
      </div>
    </div>

    <!-- Edit Lesson Modal -->
    <div class="modal fade" id="editLessonModal" tabindex="-1">
      <div class="modal-dialog modal-lg">
        <form action="<?= base_url('admin/update-lesson') ?>" method="POST" enctype="multipart/form-data">
           <input type="hidden" name="id" id="edit_lesson_id">
          <div class="modal-content">
            <div class="modal-header">
               <h5 class="modal-title">Edit Lesson</h5>
               <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
               <div class="mb-3">
                 <label class="form-label">Name *</label>
                 <input type="text" name="lesson_name" id="edit_lesson_name" class="form-control" required>
               </div>

               <div class="mb-3">
                 <label class="form-label">Video Source *</label>
                 <select name="video_source" id="edit_lesson_source" class="form-control form-select" required>
                    <option value="Youtube">Youtube</option>
                    <option value="Vimeo">Vimeo</option>
                    <option value="Upload">Upload File</option>
                 </select>
               </div>

               <!-- Link input -->
               <div class="mb-3" id="edit-link-wrap">
                 <label class="form-label">Video Link</label>
                 <input type="text" name="lesson_video" id="edit_lesson_video" class="form-control" placeholder="https://...">
                 <small class="mt-1 d-block" id="edit_link_view"></small>
               </div>

               <!-- File input -->
               <div class="mb-3" id="edit-file-wrap" style="display:none;">
                 <label class="form-label">Upload New Video File</label>
                 <input type="file" name="video_file" class="form-control" accept="video/*">
                 <small class="mt-1 d-block" id="edit_file_view"></small>
               </div>

               <div class="mb-3">
                 <label class="form-label">Video Duration (minutes) *</label>
                 <input type="text" name="duration" id="edit_lesson_duration" class="form-control" required>
               </div>
               <div class="mb-3">
                 <label class="form-label">Serial *</label>
                 <input type="number" name="serial_number" id="edit_lesson_serial" class="form-control" required>
               </div>
               <div class="mb-3">
                 <label class="form-label">Description</label>
                 <textarea name="description" id="edit_lesson_description" class="form-control editor" rows="4"></textarea>
               </div>
               <div class="mb-3 d-flex justify-content-between align-items-center">
                  <label class="form-label mb-0">Make it Public</label>
                  <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" name="is_public" id="edit_lesson_public">
                  </div>
               </div>
               <div class="mb-3 d-flex justify-content-between align-items-center">
                  <label class="form-label mb-0">Visibility Status</label>
                  <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" name="status" id="edit_lesson_status">
                  </div>
               </div>
            </div>
            <div class="modal-footer">
              <button type="submit" class="btn btn-primary w-100 py-2" style="background-color:#7c4dff;border:none;">Update Lesson</button>
            </div>
          </div>
        </form>
      </div>
    </div>

    <?= $this->include('admin/include/mobnav.php'); ?>
    <?= $this->include('admin/include/footerjs.php'); ?>

    <script>
      // ---- ADD modal: toggle link vs file ----
      function toggleAddVideo() {
        var src = document.querySelector('.add-src').value;
        document.querySelector('.add-link-wrap').style.display = (src === 'Upload') ? 'none' : 'block';
        document.querySelector('.add-file-wrap').style.display = (src === 'Upload') ? 'block' : 'none';
      }
      document.querySelector('.add-src').addEventListener('change', toggleAddVideo);

      // ---- EDIT modal: toggle link vs file ----
      function toggleEditVideo() {
        var src = document.getElementById('edit_lesson_source').value;
        document.getElementById('edit-link-wrap').style.display = (src === 'Upload') ? 'none' : 'block';
        document.getElementById('edit-file-wrap').style.display = (src === 'Upload') ? 'block' : 'none';
      }
      document.getElementById('edit_lesson_source').addEventListener('change', toggleEditVideo);

      // ---- Populate EDIT modal ----
      $(document).on('click', '.edit-lesson-btn', function() {
        var src    = $(this).data('source');
        var video  = $(this).data('video');     // full URL (Youtube/Vimeo)
        var vfile  = $(this).data('videofile'); // S3 filename (Upload)

        $('#edit_lesson_id').val($(this).data('id'));
        $('#edit_lesson_name').val($(this).data('name'));
        $('#edit_lesson_serial').val($(this).data('serial'));
        $('#edit_lesson_source').val(src);
        $('#edit_lesson_video').val(video);
        $('#edit_lesson_duration').val($(this).data('duration'));

        toggleEditVideo();

        // -- 'View' link for existing link (Youtube/Vimeo)
        if (video) {
          $('#edit_link_view').html('<a href="' + video + '" target="_blank" class="text-primary text-decoration-none"><i class="ti ti-external-link"></i> View current video</a>');
        } else {
          $('#edit_link_view').html('');
        }

        // -- 'View' link for existing uploaded file (S3)
        if (vfile) {
          var fileUrl = '<?= env('AWS_S3_URL') ?>/uploads/lessons/' + vfile;
          $('#edit_file_view').html('<a href="' + fileUrl + '" target="_blank" class="text-primary text-decoration-none"><i class="ti ti-external-link"></i> View Uploaded Video</a>');
        } else {
          $('#edit_file_view').html('No file uploaded yet');
        }


        var desc = $(this).find('.lesson-desc-data').html();
        if (typeof tinymce !== 'undefined' && tinymce.get('edit_lesson_description')) {
          tinymce.get('edit_lesson_description').setContent(desc || '');
        } else {
          $('#edit_lesson_description').val(desc);
        }

        $('#edit_lesson_public').prop('checked', $(this).data('public') == 1);
        $('#edit_lesson_status').prop('checked', $(this).data('status') == 1);
      });

      // Delete lesson modal
      $(document).on('click', '.del-lesson-btn', function() {
        var id   = $(this).data('id');
        var name = $(this).data('name');
        $('#del_lesson_name').text(name);
        $('#del_lesson_id').val(id);
      });

      // Submit button loader (prevent double-submit)
      $(document).on('submit', 'form', function() {
        // For file uploads (video) keep button disabled but show uploading text
        var isUpload = $(this).attr('enctype') === 'multipart/form-data' &&
                       $(this).find('input[type=file]').filter(function(){ return this.value; }).length > 0;
        var label = isUpload ? '<span class="spinner-border spinner-border-sm me-1" role="status"></span> Uploading...'
                             : '<span class="spinner-border spinner-border-sm me-1" role="status"></span> Saving...';
        var btn = $(this).find('[type=submit]');
        btn.prop('disabled', true).html(label);
      });
    </script>


  </body>
</html>


