<!DOCTYPE html>
<html lang="en">
  <head>
    <?= $this->include('admin/include/head.php'); ?>
    <style>
      .course-nav { display: flex; justify-content: center; margin-bottom: 30px; gap: 15px; align-items: center; }
      .course-nav a { font-weight: 600; color: #7c4dff; text-decoration: none; font-size: 16px; }
      .course-nav span { color: #ccc; }
      .course-nav a.active { border-bottom: 2px solid #7c4dff; padding-bottom: 5px; }

      .upload-thumbnail-box { 
        border: 2px dashed #dfe5ef; 
        border-radius: 12px; 
        padding: 40px 20px; 
        text-align: center; 
        cursor: pointer; 
        transition: all 0.3s ease; 
        background: #fdfdfd; 
        position: relative;
      }
      .upload-thumbnail-box:hover { border-color: #7c4dff; background: #f8f5ff; }
      .preview-container { 
        background: #f4f7fb; 
        border-radius: 12px; 
        overflow: hidden; 
        border: 1px solid #dfe5ef;
        display: flex;
        align-items: center;
        justify-content: center;
      }
      .ratio-16x9 { aspect-ratio: 16 / 9; width: 100%; }
      #video-preview-player { width: 100%; height: 100%; object-fit: cover; }
    </style>
  </head>
  <body>
    <div class="page-wrapper" id="main-wrapper" data-theme="blue_theme" data-layout="vertical" data-sidebartype="full" data-sidebar-position="fixed" data-header-position="fixed">
      <?= $this->include('admin/include/sidebar.php'); ?>

      <div class="body-wrapper">
        <?= $this->include('admin/include/header.php'); ?>

        <div class="container-fluid">

          <!-- Breadcrumb & Nav (unchanged) -->
          <div class="card bg-light-info shadow-none position-relative overflow-hidden">
            <div class="card-body px-4 py-3">
              <div class="row align-items-center">
                <div class="col-9">
                  <h4 class="fw-semibold mb-8">Edit Course - Media</h4>
                  <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                      <li class="breadcrumb-item"><a class="text-muted" href="<?= base_url('admin/dashboard') ?>">Dashboard</a></li>
                      <li class="breadcrumb-item"><a class="text-muted" href="<?= base_url('admin/courses') ?>">Courses</a></li>
                      <li class="breadcrumb-item" aria-current="page">Image & Video</li>
                    </ol>
                  </nav>
                </div>
              </div>
            </div>
          </div>

          <div class="course-nav">
             <a href="<?= base_url('admin/edit-course/'.$det->id) ?>">Basic Information</a>
             <span><i class="ti ti-chevron-right"></i></span>
             <a href="<?= base_url('admin/course-media/'.$det->id) ?>" class="active">Image & Video</a>
             <span><i class="ti ti-chevron-right"></i></span>
             <a href="<?= base_url('admin/course-curriculum/'.$det->id) ?>">Curriculum</a>
             <span><i class="ti ti-chevron-right"></i></span>
             <a href="<?= base_url('admin/course-seo/'.$det->id) ?>">SEO Setup</a>
             <span><i class="ti ti-chevron-right"></i></span>
             <a href="<?= base_url('admin/course-review/'.$det->id) ?>">Review & Submit</a>
          </div>

          <div class="card">
            <div class="card-body">

              <?= $this->include('admin/include/flash.php'); ?>

              <form method="POST" action="<?= base_url('admin/update-course-media') ?>" enctype="multipart/form-data" class="loading-form">
                <input type="hidden" name="id" value="<?= $det->id ?>">

                <div class="row g-4">
                  
                  <!-- Left: Video Preview -->
                  <div class="col-lg-6">
                    <label class="form-label fw-bold">Video Preview</label>
                    <div id="video-preview-wrap" class="preview-container ratio-16x9">
                        <div id="video-placeholder" class="text-muted text-center p-4">
                           <i class="ti ti-video fs-10 d-block mb-2"></i>
                           <span>No video source selected</span>
                        </div>
                        <iframe id="video-iframe" src="" class="d-none w-100 h-100" frameborder="0" allowfullscreen></iframe>
                        <video id="video-player" controls class="d-none w-100 h-100"></video>
                    </div>
                  </div>

                  <!-- Right: Thumbnail Preview -->
                  <div class="col-lg-6">
                    <label class="form-label fw-bold">Thumbnail Image</label>
                    <div class="upload-thumbnail-box" onclick="document.getElementById('thumb-input').click();">
                      <div id="thumb-preview-wrap">
                        <?php if (!empty($det->thumbnail)): ?>
                          <img id="thumb-preview" src="<?= env('AWS_S3_URL') . '/uploads/courses/' . $det->thumbnail ?>" class="img-fluid rounded mb-3" style="max-height: 220px;">
                        <?php else: ?>
                          <div id="thumb-placeholder" class="py-4">
                             <i class="ti ti-photo fs-10 text-muted d-block mb-2"></i>
                             <p class="text-muted mb-0">No thumbnail uploaded</p>
                          </div>
                          <img id="thumb-preview" src="" class="img-fluid rounded mb-3 d-none" style="max-height: 220px;">
                        <?php endif; ?>
                      </div>
                      <p class="text-muted mt-2">Click here to <span class="text-primary fw-bold">Choose File</span> and upload</p>
                      <input type="file" name="thumbnail" id="thumb-input" class="d-none" accept="image/*" onchange="previewThumbnail(this)">
                    </div>
                  </div>

                  <hr class="my-4">

                  <!-- Form Inputs -->
                  <div class="col-lg-12">
                    <div class="row">
                      <div class="col-md-6 mb-3">
                        <label class="form-label">Video Source <span class="text-danger">*</span></label>
                        <select name="video_source" id="media_src" class="form-control form-select" required onchange="updateVideoPreview()">
                          <option value="Youtube" <?= $det->video_source == 'Youtube' ? 'selected' : '' ?>>Youtube</option>
                          <option value="Vimeo"   <?= $det->video_source == 'Vimeo'   ? 'selected' : '' ?>>Vimeo</option>
                          <option value="Upload"  <?= $det->video_source == 'Upload'  ? 'selected' : '' ?>>Upload File</option>
                        </select>
                      </div>

                      <div class="col-md-6 mb-3" id="media-link-wrap">
                        <label class="form-label">Video Link / URL</label>
                        <input type="text" name="video_link" id="media_link" class="form-control" 
                               value="<?= $det->video_link ?>" placeholder="Paste link here..." oninput="updateVideoPreview()">
                      </div>

                      <div class="col-md-6 mb-3" id="media-file-wrap" style="display:none;">
                        <label class="form-label">Upload Video File</label>
                        <input type="file" name="video_file" id="video-file-input" class="form-control" accept="video/*" onchange="previewVideoFile(this)">
                      </div>
                    </div>
                  </div>

                  <div class="col-lg-12 mt-4">
                    <a href="<?= base_url('admin/edit-course/'.$det->id) ?>" class="btn btn-outline-secondary px-4">Previous</a>
                    <button type="submit" class="btn btn-primary px-4 ms-2">Save & Next</button>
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
      const iframe = document.getElementById('video-iframe');
      const videoPlayer = document.getElementById('video-player');
      const placeholder = document.getElementById('video-placeholder');
      const mediaSrc = document.getElementById('media_src');
      const mediaLink = document.getElementById('media_link');
      const currentVideoFile = "<?= !empty($det->video_file) ? env('AWS_S3_URL').'/uploads/courses/'.$det->video_file : '' ?>";

      function updateVideoPreview() {
        const src = mediaSrc.value;
        const link = mediaLink.value;

        // Toggle input visibility
        document.getElementById('media-link-wrap').style.display = (src === 'Upload') ? 'none' : 'block';
        document.getElementById('media-file-wrap').style.display = (src === 'Upload') ? 'block' : 'none';

        // Reset
        iframe.classList.add('d-none');
        videoPlayer.classList.add('d-none');
        placeholder.classList.add('d-none');
        iframe.src = "";

        if (src === 'Youtube' && link) {
          let videoId = extractYoutubeId(link);
          if (videoId) {
            iframe.src = `https://www.youtube.com/embed/${videoId}`;
            iframe.classList.remove('d-none');
          } else {
            placeholder.classList.remove('d-none');
          }
        } 
        else if (src === 'Vimeo' && link) {
          let videoId = extractVimeoId(link);
          if (videoId) {
            iframe.src = `https://player.vimeo.com/video/${videoId}`;
            iframe.classList.remove('d-none');
          } else {
            placeholder.classList.remove('d-none');
          }
        } 
        else if (src === 'Upload') {
          if (videoPlayer.src || currentVideoFile) {
            if (!videoPlayer.src && currentVideoFile) videoPlayer.src = currentVideoFile;
            videoPlayer.classList.remove('d-none');
          } else {
            placeholder.classList.remove('d-none');
          }
        } 
        else {
          placeholder.classList.remove('d-none');
        }
      }

      function extractYoutubeId(url) {
        const regExp = /^.*(youtu.be\/|v\/|u\/\w\/|embed\/|watch\?v=|\&v=)([^#\&\?]*).*/;
        const match = url.match(regExp);
        return (match && match[2].length === 11) ? match[2] : null;
      }

      function extractVimeoId(url) {
        const match = url.match(/vimeo\.com\/(\d+)/);
        return match ? match[1] : null;
      }

      function previewVideoFile(input) {
        if (input.files && input.files[0]) {
          const reader = new FileReader();
          reader.onload = function(e) {
            videoPlayer.src = e.target.result;
            updateVideoPreview();
          }
          reader.readAsDataURL(input.files[0]);
        }
      }

      function previewThumbnail(input) {
        if (input.files && input.files[0]) {
          const reader = new FileReader();
          reader.onload = function(e) {
            const preview = document.getElementById('thumb-preview');
            const placeholder = document.getElementById('thumb-placeholder');
            preview.src = e.target.result;
            preview.classList.remove('d-none');
            if (placeholder) placeholder.classList.add('d-none');
          }
          reader.readAsDataURL(input.files[0]);
        }
      }

      // Initial run
      updateVideoPreview();
    </script>

  </body>
</html>
