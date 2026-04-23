<!DOCTYPE html>
<html lang="en">

<head>
  <?= $this->include('author-login/include/head.php'); ?>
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

<div class="page-wrapper" id="main-wrapper" data-theme="blue_theme" data-layout="vertical"
     data-sidebartype="full" data-sidebar-position="fixed" data-header-position="fixed">

  <?= $this->include('author-login/include/sidebar.php'); ?>

  <div class="body-wrapper">

    <?= $this->include('author-login/include/header.php'); ?>

    <div class="container-fluid">

      <!-- Heading -->
      <div class="card bg-light-info shadow-none position-relative overflow-hidden">
        <div class="card-body px-4 py-3">
          <h4 class="fw-semibold mb-8">Update Blog</h4>
           <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
              <li class="breadcrumb-item">
                <a class="text-muted" href="<?= base_url('author-login/dashboard') ?>">Dashboard</a>
              </li>
              <li class="breadcrumb-item" aria-current="page">Update Blog</li>
            </ol>
          </nav>
        </div>
      </div>

      <div class="card">
        <div class="card-body">

          <?= $this->include('author-login/include/flash.php'); ?>

          <form action="<?= base_url('author-login/update-blog') ?>" class="loading-form" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="id" value="<?= $det->id ?>">

            <div class="row">

              <!-- Select Menu -->
              <div class="col-lg-6">
                <div class="mb-3">
                  <label class="form-label">Select Menu</label>
                  <select class="form-control select2" name="menu_id" id="menu_id">
                    <option value="">Select Menu</option>
                    <?php foreach ($menus as $m): ?>
                     <option value="<?= $m->id ?>"
<?= ($selectedMenuId == $m->id) ? 'selected' : '' ?>>
<?= esc($m->menu_name) ?>
</option>
                    <?php endforeach; ?>
                  </select>
                   
                </div>
              </div>

              <!-- Select Category -->
              <div class="col-lg-6">
                <div class="mb-3">
                  <label class="form-label">Select Category <span class="text-danger">*</span></label>
                  <select class="form-control select2" name="category_ids[]" id="category_id" multiple required>
                    <option value="">Select Category</option>
                    <?php foreach ($categories as $c): ?>
                      <option value="<?= $c->id ?>" <?= (in_array($c->id, $selectedCatIds)) ? 'selected' : '' ?>>
                        <?= esc($c->name) ?>
                      </option>
                    <?php endforeach; ?>
                  </select>
                  <small class="text-muted">
                            You can select multiple categories.
                        </small>
                </div>
              </div>

              <!-- Subcategory (Multi-level) -->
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

              <!-- Blog Title -->
              <div class="col-lg-6">
                <div class="mb-3">
                  <label class="form-label">Blog Title <span class="text-danger">*</span></label>
                  <input type="text" class="form-control" name="title" value="<?= esc($det->title, 'attr') ?>" required>
                </div>
              </div>

              <!-- Content Type -->
              <!--<div class="col-lg-6">-->
              <!--  <div class="mb-3">-->
              <!--    <label class="form-label">Content Type</label>-->
              <!--    <select class="form-control" name="content_type" id="content_type" required>-->
              <!--      <option value="image" <?= ($det->content_type == 'image') ? 'selected' : '' ?>>Image</option>-->
              <!--      <option value="video" <?= ($det->content_type == 'video') ? 'selected' : '' ?>>Video</option>-->
              <!--      <option value="audio" <?= ($det->content_type == 'audio') ? 'selected' : '' ?>>Audio</option>-->
              <!--    </select>-->
              <!--  </div>-->
              <!--</div>-->
              <input type="hidden" name="content_type" id="content_type" value="<?= esc($det->content_type) ?>">

              <!-- MEDIA FIELDS -->
              <div class="col-lg-6">
                <div class="mb-3">
                  <label class="form-label">Media File / URL</label>

                  <?php
                      $media   = $det->media_url ?? '';
                      $type    = $det->content_type ?? '';
                      $s3Base  = rtrim(getenv('AWS_S3_URL'), '/');

                      // Resolve media URL
                      if (!empty($media) && filter_var($media, FILTER_VALIDATE_URL)) {
                          $mediaLink = $media; // external (YouTube / Spotify)
                      } elseif (!empty($media)) {
                          $mediaLink = $s3Base . '/uploads/blogs/' . ltrim($media, '/'); // S3 file
                      } else {
                          $mediaLink = '';
                      }
                  ?>

                  <!-- IMAGE -->
                  <div class="media-block media-image <?= ($type === 'image') ? '' : 'd-none' ?>">
                      <input type="file" name="image_file" class="form-control" accept="image/*">
                      <small class="form-text text-muted">
                          Recommended image size: <strong>1040 x 800 px</strong> (4:3 ratio). 
                          Minimum size: 800 x 600 px.
                      </small>
                      <?php if ($type === 'image' && $mediaLink): ?>
                          <div class="existing-media-preview mt-2">
                              <a href="<?= esc($mediaLink) ?>" target="_blank"
                                 class="btn btn-sm btn-info">View Image</a>
                              <small class="text-muted ms-2">(Upload new to replace)</small>
                          </div>
                      <?php endif; ?>
                  </div>

                  <!-- VIDEO -->
                  <div class="media-block media-video <?= ($type === 'video') ? '' : 'd-none' ?>">
                      <input type="text" name="video_url" class="form-control video-url-field"
                             value="<?= ($type === 'video' && filter_var($media, FILTER_VALIDATE_URL)) ? esc($media) : '' ?>"
                             placeholder="Video URL (YouTube, Vimeo)">

                      <input type="file" name="video_file" class="form-control mt-2 video-file-field" accept="video/*">

                      <?php if ($type === 'video' && $mediaLink): ?>
                          <div class="existing-media-preview mt-2">
                              <a href="<?= esc($mediaLink) ?>" target="_blank"
                                 class="btn btn-sm btn-info">View Video</a>
                              <small class="text-muted ms-2">(Upload new to replace)</small>
                          </div>
                      <?php endif; ?>

                      <small class="text-muted">Either URL or File upload is required</small>
                  </div>

                  <!-- AUDIO -->
                  <div class="media-block media-audio <?= ($type === 'audio') ? '' : 'd-none' ?>">
                      <input type="text" name="audio_url" class="form-control audio-url-field"
                             value="<?= ($type === 'audio' && filter_var($media, FILTER_VALIDATE_URL)) ? esc($media) : '' ?>"
                             placeholder="Audio URL (Spotify / stream)">

                      <input type="file" name="audio_file" class="form-control mt-2 audio-file-field" accept="audio/*">

                      <?php if ($type === 'audio' && $mediaLink): ?>
                          <div class="existing-media-preview mt-2">
                              <a href="<?= esc($mediaLink) ?>" target="_blank"
                                 class="btn btn-sm btn-info">Listen Audio</a>
                              <small class="text-muted ms-2">(Upload new to replace)</small>
                          </div>
                      <?php endif; ?>

                      <small class="text-muted">Either URL or File upload is required</small>
                  </div>
                </div>
              </div>
              
              <!-- Short Description -->
              <div class="col-lg-6">
                <div class="mb-3">
                  <label class="form-label">Short Description<span class="text-danger">*</span></label>
                  <textarea class="form-control" name="short_description" required rows="2"><?= $det->short_description ?></textarea>
                </div>
              </div>

              <!-- FULL DESCRIPTION -->
              <div class="col-lg-12">
                <div class="mb-3">
                  <label class="form-label">Full Description (supports video embed, links, social)</label>
                  <textarea class="form-control ckeditor" name="description"><?= $det->description ?></textarea>
                </div>
              </div>

              <!-- Submit -->
              <div class="col-lg-12">
                    <button type="submit" class="btn btn-primary">
                        <?= ($det->approval_status == 2) ? 'Update & Resubmit' : 'Update Blog' ?>
                    </button>
              </div>

            </div>

          </form>

        </div>
      </div>

    </div>
  </div>
</div>

<?= $this->include('author-login/include/mobnav.php'); ?>
<?= $this->include('author-login/include/footerjs.php'); ?>
<script src="https://cdn.ckeditor.com/4.22.1/full-all/ckeditor.js"></script>

<script>
$(document).ready(function() {
$(document).on('keyup','.sub-search-global',function(){

    let value = $(this).val().toLowerCase();

    $('.sub-item').each(function(){

        let text = $(this).text().toLowerCase();

        $(this).toggle(text.includes(value));

    });

});

$('.select2').select2({
    width:'100%',
    closeOnSelect:false,
    placeholder:"Select options"
});

let selectedSubs = <?= json_encode($selectedSubIds ?? []) ?>;
selectedSubs = selectedSubs.map(Number);

const initialCategoryIds = <?= json_encode($selectedCatIds ?? []) ?>;
const initialMenuId = "<?= $selectedMenuId ?? '' ?>";

console.log("Selected Sub IDs:", selectedSubs);


/* =====================
   MENU → CATEGORY
===================== */

$(document).on('change','#menu_id',function(){

    let menuId = $(this).val();

    $('#category_id').html('<option value="">Select Category</option>');

    if(!menuId) return;

    $.ajax({
        url:"<?= base_url('author-login/get-categories') ?>",
        type:"GET",
        data:{menu_id:menuId},
        dataType:"json",
        success:function(res){

            res.forEach(function(row){
                $('#category_id').append('<option value="'+row.id+'">'+row.name+'</option>');
            });

            if(initialCategoryIds.length){
                $('#category_id').val(initialCategoryIds).trigger('change');
            }

        }
    });

});


/* =====================
   CATEGORY → SUBCATEGORY
===================== */

$('#category_id').change(function(){

    let catIds = $(this).val();

    $('#subcategory-wrapper').html('');

    if(!catIds || !catIds.length) return;

    loadSubcategories(catIds,[],1);

});


function loadSubcategories(categoryId,parentIds,level){

    if(!parentIds || !parentIds.length){
        parentIds=[];
    }

    $.ajax({
        url:"<?= base_url('author-login/get-subcategories') ?>",
        type:"GET",
        data:{
            category_id:categoryId,
            parent_ids:parentIds
        },
        dataType:"json",
        success:function(res){

            if(!res || !res.length) return;

            let html = `
            <div class="sub-level-wrapper card mt-3 p-3" data-level="${level}">
            <div class="d-flex justify-content-between mb-2">
            <h6 class="mb-0">Subcategory Level ${level}</h6>
            </div>
            <div class="row sub-list">`;

            res.forEach(function(r){

                let checked = selectedSubs.includes(parseInt(r.id)) ? 'checked' : '';

                html += `
                <div class="col-lg-4 col-md-6 sub-item">
                <div class="form-check">
                <input class="form-check-input sub-checkbox"
                       type="checkbox"
                       value="${r.id}"
                       data-level="${level}"
                       name="subcategory_ids[]"
                       ${checked}>
                <label class="form-check-label">${r.name}</label>
                </div>
                </div>`;

            });

            html += `</div></div>`;

            $('#subcategory-wrapper').append(html);


            /* AUTO LOAD NEXT LEVEL (EDIT PAGE) */

            let selectedInLevel=[];

            res.forEach(function(r){

                if(selectedSubs.includes(parseInt(r.id))){
                    selectedInLevel.push(parseInt(r.id));
                }

            });

            if(selectedInLevel.length){
                loadSubcategories(categoryId,selectedInLevel,level+1);
            }

        }
    });

}


/* =====================
   SUBCATEGORY CHANGE
===================== */

$(document).on('change','.sub-checkbox',function(){

    let level=$(this).data('level');
    let catId=$('#category_id').val();
    let val=parseInt($(this).val());

    if($(this).is(':checked')){

        if(!selectedSubs.includes(val)){
            selectedSubs.push(val);
        }

    }else{

        selectedSubs=selectedSubs.filter(id=>id!==val);

    }

    let parentIds=[];

    $('.sub-checkbox[data-level="'+level+'"]:checked').each(function(){

        parentIds.push(parseInt($(this).val()));

    });


    $('.sub-level-wrapper').each(function(){

        if($(this).data('level')>level){
            $(this).remove();
        }

    });


    if(parentIds.length){
        loadSubcategories(catId,parentIds,level+1);
    }

});


/* =====================
   INITIAL LOAD
===================== */

if(initialMenuId){
    $('#menu_id').val(initialMenuId).trigger('change');
}
else if(initialCategoryIds.length){
    loadSubcategories(initialCategoryIds,[],1);
}

    /* =========================
       MEDIA TYPE SWITCH
    ========================= */
    let isInitialLoad = true;

    function switchMedia(type) {
        $(".media-block").addClass("d-none");

        $('input[name="image_file"]').removeAttr('required');
        $('.video-url-field, .audio-url-field').removeAttr('required');
        $('.video-file-field, .audio-file-field').removeAttr('required');

        if (!isInitialLoad) {
            $('input[type="file"]').val('');
            $('input[type="text"][name*="_url"]').val('');
        }

        if (type === "image") {
            $(".media-image").removeClass("d-none");
        } else if (type === "video") {
            $(".media-video").removeClass("d-none");
            if (!isInitialLoad) {
                $('.video-url-field').attr('required', 'required');
            }
        } else if (type === "audio") {
            $(".media-audio").removeClass("d-none");
            if (!isInitialLoad) {
                $('.audio-url-field').attr('required', 'required');
            }
        }

        isInitialLoad = false;
    }

    switchMedia("<?= $det->content_type ?>");

    // $("#content_type").on("change", function() {
    //     switchMedia($(this).val());
    // });

    /* =========================
       VIDEO / AUDIO VALIDATION
    ========================= */
    $('.video-url-field, .audio-url-field').on('input', function() {
        const type = $("#content_type").val();
        const fileField = type === 'video' ? $('.video-file-field') : $('.audio-file-field');

        if ($(this).val().trim() !== '') {
            fileField.removeAttr('required');
        }
    });

    $('.video-file-field, .audio-file-field').on('change', function() {
        const type = $("#content_type").val();
        const urlField = type === 'video' ? $('.video-url-field') : $('.audio-url-field');

        if ($(this).val() !== '') {
            urlField.removeAttr('required');
        }
    });

    /* =========================
       INITIAL LOAD
    ========================= */
    

});
/* =========================
   CKEDITOR
========================= */
if (typeof CKEDITOR !== 'undefined') {
    $('.ckeditor').each(function() {
        CKEDITOR.replace(this, {
            height: 400,
            extraPlugins: 'embed,autoembed,autogrow,image2,pastefromword',
            removePlugins: 'easyimage,cloudservices',
            embed_provider: '//ckeditor.iframe.ly/api/oembed?url={url}&callback={callback}',
            allowedContent: true,
            autoGrow_minHeight: 300,
            autoGrow_maxHeight: 800
        });
    });
}
</script>

</body>
</html>