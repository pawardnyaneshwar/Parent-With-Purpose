<!DOCTYPE html>
<html lang="en">
<head>
  <?= $this->include('admin/include/head.php'); ?>
</head>

<body>

<div class="page-wrapper" id="main-wrapper" data-theme="blue_theme" data-layout="vertical"
     data-sidebartype="full" data-sidebar-position="fixed" data-header-position="fixed">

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
              <h4 class="fw-semibold mb-8">Blogs</h4>
              <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                  <li class="breadcrumb-item">
                    <a class="text-muted" href="<?= base_url('admin/dashboard') ?>">Dashboard</a>
                  </li>
                  <li class="breadcrumb-item">Blogs</li>
                </ol>
              </nav>
            </div>

            <div class="col-3 text-end">
              <a href="<?= base_url('admin/add-blog') ?>" class="btn btn-primary">Add New Blog</a>
            </div>

          </div>
        </div>
      </div>

      <!-- Blog Table -->
      <div class="card">
        <div class="card-body">

          <?= $this->include('admin/include/flash.php'); ?>

          <div class="table-responsive m-t-40">
            <table id="config-table" class="table border table-bordered no-wrap display">

              <thead>
                <tr>
                  <th>Sr</th>
                  <th>Category</th>
                  <th>Subcategory</th>
                  <th>Author</th>
                  <th>Title</th>
                  <th>Media</th>
                  <th>Add as post of Week</th>

                  <th>Status</th>
                  <th>Approval status</th>

                  <th>Created</th>
                  <th>Action</th>
                </tr>
              </thead>

             <tbody>

<?php $sr = 1; ?>
<?php foreach ($blogs as $b): ?>
<tr>

  <td><?= $sr++ ?></td>

  <!-- Category Name -->
  <td>
    <?= !empty($blogCatMap[$b->id])
        ? implode('<br>', array_map('esc', $blogCatMap[$b->id]))
        : ($catNames[$b->category_id] ?? '<span class="text-danger">Deleted</span>') ?>
  </td>

  <!-- Subcategory -->
<td>
    <?= !empty($blogSubMap[$b->id])
        ? implode('<br>', array_map('esc', $blogSubMap[$b->id]))
        : '-' ?>
</td>

<td>
    <?php 
        if (!empty($b->author_type) && !empty($b->author_id)) {

            // Get author name
            $name = $authorList[$b->author_type][$b->author_id] ?? 'Unknown';

            // Format Type
            $typeLabel = ucfirst($b->author_type); // admin → Admin, author → Author

            echo $name . ' (' . $typeLabel . ')';
        } 
        else {
            echo '<span class="text-muted">Not Set</span>';
        }
    ?>
</td>


  <!-- Blog Title -->
  <td class="blog-title"><?= esc($b->title) ?></td>

  <!-- Media Preview -->
<td>
<?php 
    $media = $b->media_url ?? '';
    $type  = $b->content_type ?? '';

    $s3Base = rtrim(getenv('AWS_S3_URL'), '/');

    // ✅ If media is already a full URL (YouTube / Spotify / external)
    if (!empty($media) && filter_var($media, FILTER_VALIDATE_URL)) {
        $mediaPath = $media;
    }
    // ✅ If media is a filename stored on S3
    elseif (!empty($media)) {
        $mediaPath = $s3Base . '/uploads/blogs/' . ltrim($media, '/');
    }
    // ❌ No media
    else {
        $mediaPath = '';
    }

    $previewLink = $mediaPath ?: base_url('public/front/images/default-blog.png');
?>

<?php if ($type === "image" || empty($mediaPath)): ?>
    <div class="position-relative" style="width:70px;height:55px;">
        <div style="width:100%;height:100%;overflow:hidden;border-radius:6px;border:1px solid #ddd;">
            <img 
                src="<?= esc($previewLink) ?>"
                style="width:100%;height:100%;object-fit:cover;"
                alt="Blog Image"
                loading="lazy"
                onerror="this.onerror=null;this.src='<?= base_url('assets/images/default-image.jpg') ?>';"
            >
        </div>
        <a href="<?= esc($previewLink) ?>" target="_blank"
           class="btn btn-xs btn-light position-absolute top-0 start-0 m-1 p-1"
           style="transform:scale(0.7);"
           title="View Image">
            <i class="fas fa-eye"></i>
        </a>
    </div>

<?php elseif ($type === "video" && $mediaPath): ?>
    <div class="d-flex align-items-center gap-2">
        <span class="badge bg-warning">
            <i class="fas fa-video me-1"></i>Video
        </span>
        <a href="<?= esc($previewLink) ?>" target="_blank"
           class="btn btn-xs btn-outline-primary"
           style="padding:5px 10px;"
           title="View Video">
            <i class="fas fa-play"></i>
        </a>
    </div>

<?php elseif ($type === "audio" && $mediaPath): ?>
    <div class="d-flex align-items-center gap-2">
        <span class="badge bg-secondary">
            <i class="fas fa-music me-1"></i>Audio
        </span>
        <a href="<?= esc($previewLink) ?>" target="_blank"
           class="btn btn-xs btn-outline-info"
           style="padding:5px 10px;"
           title="Listen Audio">
            <i class="fas fa-play"></i>
        </a>
    </div>

<?php else: ?>
    <span class="badge bg-light text-muted">
        <i class="fas fa-ban me-1"></i>No Media
    </span>
<?php endif; ?>
</td>
<td class="text-center">
    <?php if ($b->is_post_of_week == 1): ?>
        <button class="btn btn-sm btn-primary">
            <i class="ti ti-star"></i> Active
        </button>
    <?php else: ?>
        <?php if ($b->status == 1 && $b->approval_status == 1): ?>
            <form method="POST" action="<?= base_url('admin/set-post-of-week') ?>" class="d-inline">
                <input type="hidden" name="blog_id" value="<?= $b->id ?>">
                <button type="submit" class="btn btn-sm btn-outline-secondary">
                    <i class="ti ti-star"></i> Set
                </button>
            </form>
        <?php else: ?>
            <button class="btn btn-sm btn-outline-secondary" disabled>
                <i class="ti ti-lock"></i> Disabled
            </button>
        <?php endif; ?>
    <?php endif; ?>
</td>

  <!-- Status -->
  <td>
    <?= $b->status == 1 
        ? '<span class="badge bg-success">Active</span>' 
        : '<span class="badge bg-danger">Inactive</span>' ?>
  </td>
<td>
    <?php if ($b->approval_status == 1): ?>
        <span class="badge bg-success">Approved</span>
    <?php elseif ($b->approval_status == 2): ?>
        <span class="badge bg-danger">Rejected</span>
    <?php else: ?>
        <span class="badge bg-warning text-dark">Pending</span>
    <?php endif; ?>
</td>


  <!-- Created At -->
  <td><?= date("d M, Y", strtotime($b->created_at)) ?></td>

<td class="d-flex gap-1">

    <!-- EDIT -->
    <a href="<?= base_url('admin/edit-blog/' . $b->id) ?>" 
       class="btn btn-sm btn-primary">
        <i class="ti ti-pencil"></i>
    </a>

    <!-- DELETE -->
    <button class="btn btn-sm btn-danger delete-btn" data-id="<?= $b->id ?>">
        <i class="ti ti-trash"></i>
    </button>

    <!-- REJECT AGAIN (ONLY AUTHOR BLOGS) -->
    <?php if ($b->author_type === 'author' && $b->approval_status == 1): ?>
        <button class="btn btn-sm btn-warning reject-btn"
                data-id="<?= $b->id ?>">
            <i class="ti ti-x"></i> Reject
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
<div class="modal fade" id="rejectModal" tabindex="-1">
  <div class="modal-dialog">
    <form method="POST" action="<?= base_url('admin/reject-blog') ?>">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Reject Blog</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>

        <div class="modal-body">
          <input type="hidden" name="blog_id" id="rejectBlogId">
          <label>Rejection Reason</label>
          <textarea name="remark" class="form-control" required></textarea>
        </div>

        <div class="modal-footer">
          <button class="btn btn-danger">Reject</button>
        </div>
      </div>
    </form>
  </div>
</div>



<div id="deleteModal" class="modal fade" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog">
                  <div class="modal-content">
                    <div class="modal-header">
                      <h5 class="modal-title">Delete Blog</h5>
                      <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                      <h5>Are you sure you want to delete this Blog?</h5>
                      <form method="POST" action="<?= base_url('admin/delete-blog') ?>">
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
              
              
              <div id="postWeekModal" class="modal fade" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">

      <div class="modal-header">
        <h5 class="modal-title">Set Post of the Week</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body text-center">
        <p class="mb-3">
            This blog will now be set as the <b>Post of the Week</b>, replacing the previous one.
        </p>
        <input type="hidden" id="weekBlogId">
        <button class="btn btn-primary" id="confirmPostWeek">Yes</button>
        <button class="btn btn-danger" data-bs-dismiss="modal">No</button>
      </div>

    </div>
  </div>
</div>


<?= $this->include('admin/include/mobnav.php'); ?>
<?= $this->include('admin/include/footerjs.php'); ?>


<script>
$(document).on('click', '.reject-btn', function () {
    $('#rejectBlogId').val($(this).data('id'));
    $('#rejectModal').modal('show');
});
</script>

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
