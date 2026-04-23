<!DOCTYPE html>
<html lang="en">

<head>
  <?= $this->include('admin/include/head.php'); ?>
    <style>
      .sub-level-wrapper{
border:1px solid #e5e5e5;
border-radius:8px;
background:#fafafa;
}

.sub-item{
margin-bottom:8px;
}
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
          <h4 class="fw-semibold mb-8">Add Blog</h4>
          <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
              <li class="breadcrumb-item">
                <a class="text-muted" href="<?= base_url('admin/dashboard') ?>">Dashboard</a>
              </li>
              <li class="breadcrumb-item" aria-current="page">Add Blog</li>
            </ol>
          </nav>
        </div>
      </div>

      <div class="card">
        <div class="card-body">

          <?= $this->include('admin/include/flash.php'); ?>

            <form action="<?= base_url('admin/save-blog') ?>" class="loading-form" method="POST" enctype="multipart/form-data">
                <div class="row">
            
                    <div class="col-lg-6">
                        <div class="mb-3">
                            <label class="form-label">Select Menu <span class="text-danger">*</span></label>
                            <select class="form-control select2" id="menu_id" name="menu_id">
                                <option value="">Select Menu</option>
                                <?php foreach ($menus as $m): ?>
                                    <option value="<?= $m->id ?>" <?= (old('menu_id') == $m->id) ? 'selected' : '' ?>>
                                        <?= esc($m->menu_name) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div class="col-lg-6">
                        <div class="mb-3">
                            <label class="form-label">Select Category <span class="text-danger">*</span></label>
                            <select class="form-control select2" name="category_ids[]" id="category_id" multiple required>
                                <option value="">Select Category</option>
                            </select>
                            <small class="text-muted">
                                You can select multiple categories.
                            </small>
                        </div>
                    </div>
            
              <div class="col-lg-12">
<div class="mb-3">

<label class="form-label">Select Subcategory</label>

<input type="text"
       class="form-control sub-search-global mb-1"
       placeholder="Search Subcategory...">
<small class="text-muted">
You can select multiple subcategories.
</small>
<div id="subcategory-wrapper"></div>

</div>
</div>
            
                    <!-- Title -->
                    <div class="col-lg-6">
                        <div class="mb-3">
                            <label class="form-label">Blog Title <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" 
                                   name="title" 
                                   value="<?= old('title') ?>" required>
                        </div>
                    </div>
            
                    <!-- Content Type -->
                    <div class="col-lg-6">
                        <div class="mb-3">
                            <label class="form-label">Content Type</label>
                            <select class="form-control" name="content_type" id="content_type" required>
                                <option value="image" <?= old('content_type') == 'image' ? 'selected' : '' ?>>Image</option>
                                <option value="video" <?= old('content_type') == 'video' ? 'selected' : '' ?>>Video</option>
                                <option value="audio" <?= old('content_type') == 'audio' ? 'selected' : '' ?>>Audio</option>
                            </select>
                        </div>
                    </div>
            
                    <!-- IMAGE -->
                    <div class="col-lg-6">
                        <div class="mb-3">
                            <label class="form-label">Media File / URL</label>
            
                            <div class="media-block media-image">
                                <input type="file" name="image_file" class="form-control mt-2" accept="image/*">
                               <small class="form-text text-muted">
                            Recommended image size: <strong>1040 x 800 px</strong> (4:3 ratio).  
                            Minimum size: 800 x 600 px.
                        </small>
            
                            </div>
            
                            <!-- VIDEO -->
                            <div class="media-block media-video d-none">
                                <input type="text" name="video_url"
                                       class="form-control video-url-field"
                                       placeholder="Video URL"
                                       value="<?= old('video_url') ?>">
                                <input type="file" name="video_file" class="form-control mt-2 video-file-field" accept="video/*">
                            </div>
            
                            <!-- AUDIO -->
                            <div class="media-block media-audio d-none">
                                <input type="text" name="audio_url"
                                       class="form-control audio-url-field"
                                       placeholder="Audio URL"
                                       value="<?= old('audio_url') ?>">
                                <input type="file" name="audio_file" class="form-control mt-2 audio-file-field" accept="audio/*">
                            </div>
                        </div>
                    </div>
            
                    <!-- Short Description -->
                    <div class="col-lg-6">
                        <div class="mb-3">
                            <label class="form-label">Short Description</label>
                            <textarea class="form-control" name="short_description" rows="2"><?= old('short_description') ?></textarea>
                        </div>
                    </div>
            
                    <!-- Description -->
                    <div class="col-lg-12">
                        <div class="mb-3">
                            <label class="form-label">Description</label>
                            <textarea class="form-control ckeditor" name="description" rows="6"><?= old('description') ?></textarea>
                        </div>
                    </div>
            
                    <!-- Status -->
                    <div class="col-lg-6">
                        <div class="mb-3">
                            <label class="form-label">Status <span class="text-danger">*</span></label>
                            <select name="status" class="form-control">
                                <option value="1" <?= old('status') == '1' ? 'selected' : '' ?>>Active</option>
                                <option value="0" <?= old('status') == '0' ? 'selected' : '' ?>>Inactive</option>
                            </select>
                        </div>
                    </div>
            
                    <!-- Author -->
                    <div class="col-lg-6">
                        <div class="mb-3">
                            <label class="form-label">Select Author <span class="text-danger">*</span></label>
                           <select class="form-control select2" name="author_id" required>
                                    <option value="">Select Author</option>
                                
                                    <?php foreach ($authors as $a): ?>
                                        <?php
                                            $value = $a['id'].'|'.$a['type'];
                                
                                            // ✅ Default select logged-in admin
                                            $isSelected =
                                                old('author_id') === $value ||
                                                ($a['type'] === 'admin' && $a['id'] == $loggedAdminId && !old('author_id'));
                                        ?>
                                        <option value="<?= $value ?>" <?= $isSelected ? 'selected' : '' ?>>
                                            <?= esc($a['name']) ?> (<?= ucfirst($a['type']) ?>)
                                        </option>
                                    <?php endforeach; ?>
                                </select>
            
                        </div>
                    </div>
            <!-- Homepage Sections -->
            <!-- Homepage Sections -->
            <div class="col-lg-12">
                <div class="mb-3">
                    <label class="form-label fw-semibold">Show on Homepage</label>
            
                    <div class="d-flex flex-wrap gap-4">
            
                        <!-- Popular Reads -->
                        <div class="form-check popular-read-wrapper">
                            <input class="form-check-input"
                                   type="checkbox"
                                   name="is_popular_read"
                                   value="1"
                                   <?= old('is_popular_read') ? 'checked' : '' ?>>
                            <label class="form-check-label">
                                Parenting Reads
                            </label>
                        </div>
            
                        <!-- Popular Podcast -->
                        <div class="form-check">
                            <input class="form-check-input"
                                   type="checkbox"
                                   name="is_popular_podcast"
                                   value="1"
                                   <?= old('is_popular_podcast') ? 'checked' : '' ?>>
                            <label class="form-check-label">
                                Parent Podcast 
                            </label>
                        </div>
            
                        <!-- Best Books Reccos -->
                        <div class="form-check">
                            <input class="form-check-input"
                                   type="checkbox"
                                   name="is_books_recco"
                                   value="1"
                                   <?= old('is_books_recco') ? 'checked' : '' ?>>
                            <label class="form-check-label">
                                Book Reccommendarions for kids 
                            </label>
                        </div>
            
                        <!-- Meal Plans -->
                        <div class="form-check">
                            <input class="form-check-input"
                                   type="checkbox"
                                   name="is_meal_plan"
                                   value="1"
                                   <?= old('is_meal_plan') ? 'checked' : '' ?>>
                            <label class="form-check-label">
                                Meal Plan
                            </label>
                        </div>
            
                    </div>
            
                    <small class="text-muted d-block mt-1">
                        Select the sections where this blog should appear.
                    </small>
                </div>
            </div>
            <h5 class="mt-3 mb-3">SEO Meta Section</h5>
<hr>
            <!-- Meta Title -->
<div class="col-lg-6">
    <div class="mb-3">
        <label class="form-label">Meta Title</label>
        <input type="text"
               class="form-control"
               name="meta_title"
               value="<?= old('meta_title') ?>"
               placeholder="SEO Meta Title">
    </div>
</div>



<!-- Meta Description -->
<div class="col-lg-6">
    <div class="mb-3">
        <label class="form-label">Meta Description</label>
        <textarea class="form-control"
                  name="meta_description"
                  rows="2"
                  placeholder="SEO Meta Description"><?= old('meta_description') ?></textarea>
    </div>
</div>
            
                    <!-- Submit -->
                    <div class="col-lg-12">
                        <button type="submit" class="btn btn-primary">Save Blog</button>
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
<script src="https://cdn.ckeditor.com/4.22.1/full-all/ckeditor.js"></script>

<script>
$(document).ready(function () {
    
    $(document).on('keyup','.sub-search-global',function(){

    let value = $(this).val().toLowerCase();

    $('.sub-item').each(function(){

        let text = $(this).text().toLowerCase();

        $(this).toggle(text.includes(value));

    });

});

    function togglePopularRead() {
        const type = $('#content_type').val();
    
        if (type === 'image') {
            $('.popular-read-wrapper').show();
        } else {
            // hide & uncheck
            $('.popular-read-wrapper').hide();
            $('.popular-read-wrapper input[type="checkbox"]').prop('checked', false);
        }
    }

// run on page load (important for validation fail / edit)
togglePopularRead();

// run on content type change
$('#content_type').on('change', function () {
    togglePopularRead();
});

    
    $('.select2').select2();

    // =========================
    // OLD VALUES (VALIDATION FAIL SUPPORT)
    // =========================
    const oldMenuId        = "<?= old('menu_id') ?>";
    const oldCategoryIds    = <?= json_encode(old('category_ids') ?? []) ?>;
    const oldSubcategoryIds = <?= json_encode(old('subcategory_ids') ?? []) ?>;
let selectedSubIds = oldSubcategoryIds.map(String);
    // =========================
    // LOAD SUBCATEGORIES FUNCTION
    // =========================
   function loadSubcategories(categoryId, parentIds, level) {
        if (!parentIds || parentIds.length === 0) {
            parentIds = [];
        }

        // prevent duplicate level loading
        if ($('.sub-level-wrapper[data-level="' + level + '"]').length > 0) {
            return;
        }

        $.ajax({
            url: "<?= base_url('admin/get-subcategories-by-category') ?>",
            type: "GET",
            data: {
                category_id: categoryId,
                parent_ids: parentIds
            },
            dataType: "json",
            success: function(res) {
                if (!res || res.length === 0) {
                    return;
                }

                let html = `
                <div class="sub-level-wrapper card mt-3 p-3"
                     data-level="${level}">
                    <div class="d-flex justify-content-between mb-2">
                        <h6 class="mb-0">Subcategory Level ${level}</h6>
                    </div>
                    <div class="row sub-list">`;

                res.forEach(function(r) {
                    const isChecked = selectedSubIds.includes(String(r.id));
                    html += `
                    <div class="col-lg-4 col-md-6 sub-item">
                        <div class="form-check">
                            <input class="form-check-input sub-checkbox"
                               type="checkbox"
                               value="${r.id}"
                               data-level="${level}"
                               name="subcategory_ids[]"
                               ${isChecked ? 'checked' : ''}>
                            <label class="form-check-label">
                                ${r.name}
                            </label>
                        </div>
                    </div>`;
                });

                html += `</div></div>`;
                $('#subcategory-wrapper').append(html);

                // Recursively load next level if there are checked items
                let nextParentIds = [];
                $('.sub-checkbox[data-level="' + level + '"]:checked').each(function() {
                    nextParentIds.push($(this).val());
                });

                if (nextParentIds.length > 0) {
                    loadSubcategories(categoryId, nextParentIds, level + 1);
                }
            }
        });
    }

    $(document).on('change', '.sub-checkbox', function() {
        let level = $(this).data('level');
        let catId = $('#category_id').val();
        let val = String($(this).val());

        // Update global selection state
        if ($(this).is(':checked')) {
            if (!selectedSubIds.includes(val)) {
                selectedSubIds.push(val);
            }
        } else {
            selectedSubIds = selectedSubIds.filter(id => id !== val);
        }

        let parentIds = [];
        $('.sub-checkbox[data-level="' + level + '"]:checked').each(function() {
            parentIds.push($(this).val());
        });

        // remove deeper levels
        $('.sub-level-wrapper').each(function() {
            if ($(this).data('level') > level) {
                $(this).remove();
            }
        });

        if (parentIds.length) {
            loadSubcategories(catId, parentIds, level + 1);
        }
    });
    // =========================
    // CATEGORY CHANGE
    // =========================
    /* =====================================
       MENU → CATEGORY
    ===================================== */
    $('#menu_id').on('change', function () {
        let menuId = $(this).val();
        $('#category_id').html('<option value="">Select Category</option>');

        if (!menuId) return;

        $.ajax({
            url: "<?= base_url('admin/get-categories') ?>",
            type: "GET",
            data: { menu_id: menuId },
            dataType: "json",
            success: function (res) {
                $.each(res, function (i, row) {
                    $('#category_id').append('<option value="' + row.id + '">' + row.name + '</option>');
                });

                console.log("Categories loaded for menu:", menuId, res);

                // If old category IDs exist (after validation fail), select them
                if (oldCategoryIds.length > 0) {
                    $('#category_id').val(oldCategoryIds).trigger('change');
                } else {
                    $('#category_id').trigger('change');
                }
            },
            error: function (xhr) {
                console.error("Error loading categories:", xhr.responseText);
            }
        });
    });

    $('#category_id').on('change', function () {
        const catIds = $(this).val();
        $('#subcategory-wrapper').html('');

        if (!catIds || catIds.length === 0) {
            return;
        }

        loadSubcategories(catIds, [], 1);
    });

    $(document).on('change', '.sub-level', function () {
        let parentIds = $(this).val(); // array
        let level = $(this).data('level');
        let catId = $('#category_id').val();

        $(this).closest('.sub-level-wrapper').nextAll().remove();

        if (parentIds && parentIds.length) {
            loadSubcategories(catId, parentIds, level+1);
        }
    });

    // =========================
    // AUTO LOAD AFTER VALIDATION FAIL
    // =========================
   if (oldMenuId) {
        $('#menu_id').trigger('change');
    }


    // =========================
    // CONTENT TYPE SWITCH (UNCHANGED)
    // =========================
    function switchMedia(type) {
        $(".media-block").addClass("d-none");

        $('input[name="image_file"]').removeAttr('required');
        $('.video-url-field').removeAttr('required');
        $('.audio-url-field').removeAttr('required');
        $('.video-file-field').removeAttr('required');
        $('.audio-file-field').removeAttr('required');

        if (type === "image") {
            $(".media-image").removeClass("d-none");
            // $('input[name="image_file"]').attr('required', 'required'); // Optional image
        } 
        else if (type === "video") {
            $(".media-video").removeClass("d-none");
            $('.video-url-field').attr('required', 'required');
        } 
        else if (type === "audio") {
            $(".media-audio").removeClass("d-none");
            $('.audio-url-field').attr('required', 'required');
        }
    }

    function setupMediaValidation() {
        $('.video-url-field').on('input', function() {
            $(this).val().trim() !== ''
                ? $('.video-file-field').removeAttr('required')
                : $('.video-file-field').attr('required', 'required');
        });

        $('.video-file-field').on('change', function() {
            $(this).val() !== ''
                ? $('.video-url-field').removeAttr('required')
                : $('.video-url-field').attr('required', 'required');
        });

        $('.audio-url-field').on('input', function() {
            $(this).val().trim() !== ''
                ? $('.audio-file-field').removeAttr('required')
                : $('.audio-file-field').attr('required', 'required');
        });

        $('.audio-file-field').on('change', function() {
            $(this).val() !== ''
                ? $('.audio-url-field').removeAttr('required')
                : $('.audio-url-field').attr('required', 'required');
        });
    }

    function initializeMedia() {
        const selectedType = $('#content_type').val() || 'image';
        switchMedia(selectedType);
        setupMediaValidation();
    }

    initializeMedia();

    $('#content_type').on('change', function() {
        $('input[type="file"]').val('');
        $('input[type="text"][name*="_url"]').val('');
        switchMedia($(this).val());
    });

    // =========================
    // CKEDITOR (UNCHANGED)
    // =========================
    if (typeof CKEDITOR !== 'undefined') {
        $('.ckeditor').each(function () {
            CKEDITOR.replace(this, { height: 400 });
        });
    }
});
</script>

</body>
</html>