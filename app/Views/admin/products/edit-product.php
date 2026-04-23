<!DOCTYPE html>
<html lang="en">
  <head>
    <?= $this->include('admin/include/head.php'); ?>
  </head>
  <body>
  <?php
            $media   = $det->media_url ?? '';
            $type    = $det->content_type ?? '';
            $s3Base  = rtrim(getenv('AWS_S3_URL'), '/'); ?>
    <div class="page-wrapper" id="main-wrapper" data-theme="blue_theme" data-layout="vertical" data-sidebartype="full" data-sidebar-position="fixed" data-header-position="fixed">

      <?= $this->include('admin/include/sidebar.php'); ?>

      <div class="body-wrapper">

        <?= $this->include('admin/include/header.php'); ?>

        <div class="container-fluid">

          <!-- Header Card -->
          <div class="card bg-light-info shadow-none position-relative overflow-hidden">
            <div class="card-body px-4 py-3">
              <div class="row align-items-center">

                <div class="col-9">
                  <h4 class="fw-semibold mb-8">Update Product</h4>
                  <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                      <li class="breadcrumb-item"><a class="text-muted" href="<?= base_url('admin/dashboard') ?>">Dashboard</a></li>
                      <li class="breadcrumb-item" aria-current="page">Update Product</li>
                    </ol>
                  </nav>
                </div>

                <div class="col-3"></div>

              </div>
            </div>
          </div>

          <!-- Form Card -->
          <div class="card">
            <div class="card-body">

              <?= $this->include('admin/include/flash.php'); ?>

<?= session()->getFlashdata('validation')
    ? '<div class="alert alert-danger">'.session()->getFlashdata('validation')->listErrors().'</div>'
    : '' ?>

<form method="POST"
      action="<?= base_url('admin/update-product') ?>"
      enctype="multipart/form-data">

  <input type="hidden" name="id" value="<?= $det->id ?>">

  <div class="row">

<div class="col-lg-6">
  <div class="mb-3 form-group">
    <label class="form-label">
      Categories <span class="text-danger">*</span>
    </label>

    <select name="category_ids[]"
            class="form-control form-select select2"
            multiple
            required>

      <?php foreach ($categories as $cat): ?>
        <option value="<?= $cat->id ?>"
          <?= in_array(
                $cat->id,
                old('category_ids', $selectedCategoryIds ?? [])
             ) ? 'selected' : '' ?>>
          <?= esc($cat->name) ?>
        </option>
      <?php endforeach; ?>

    </select>

    <small class="text-muted">You can select multiple categories</small>
  </div>
</div>


    <!-- Product Name -->
    <div class="col-lg-6">
      <div class="mb-3 form-group">
        <label class="form-label">Product Name / Title <span class="text-danger">*</span></label>
        <input type="text"
               name="name"
               id="product_name"
               class="form-control"
               value="<?= old('name', $det->name) ?>"
               required>
      </div>
    </div>

    <!-- Slug (Readonly) -->
    <div class="col-lg-6">
      <div class="mb-3 form-group">
        <label class="form-label">Slug</label>
        <input type="text"
               name="slug"
               id="product_slug"
               class="form-control"
               value="<?= old('slug', $det->slug) ?>"
               readonly>
      </div>
    </div>
<!-- Product Price -->
<div class="col-lg-6">
  <div class="mb-3 form-group">
    <label class="form-label">
      Product Price <span class="text-danger">*</span>
    </label>
    <input type="number"
           name="price"
           class="form-control"
           step="0.01"
           min="0"
           value="<?= old('price', $det->price) ?>"
           required>
  </div>
</div>

    <!-- Short Description -->
    <div class="col-lg-6">
      <div class="mb-3 form-group">
        <label class="form-label">Short Description <span class="text-danger">*</span></label>
        <textarea name="description"
                  rows="2"
                  class="form-control"
                  required><?= old('description', $det->description) ?></textarea>
      </div>
    </div>

    <!-- Product URL -->
    <div class="col-lg-6">
      <div class="mb-3 form-group">
        <label class="form-label">Product URL <span class="text-danger">*</span></label>
        <input type="url"
               name="product_url"
               class="form-control"
               value="<?= old('product_url', $det->product_url) ?>"
               required>
      </div>
    </div>

    <!-- Product Image -->
    <div class="col-lg-6">
      <div class="mb-3 form-group">
        <label class="form-label">Product Image</label>
        <input type="file"
               name="product_image"
               class="form-control"
               accept="image/*" >

        <?php if (!empty($det->image)): ?>
          <div class="mt-2">
            <img src="<?= $s3Base.'/uploads/products/'.$det->image ?>"
                 height="80"
                 class="rounded border">
          </div>
        <?php endif; ?>
      </div>
    </div>
    <!-- Product Gallery Images -->
<!--<div class="col-lg-12">-->
<!--  <div class="mb-3 form-group">-->
<!--    <label class="form-label">Product Gallery Images</label>-->

    <!-- Upload New Gallery Images -->
<!--    <input type="file"-->
<!--           name="gallery_images[]"-->
<!--           class="form-control"-->
<!--           accept="image/*"-->
<!--           multiple>-->

<!--    <small class="text-muted">-->
<!--      You can upload multiple images (optional)-->
<!--    </small>-->

    <!-- Existing Gallery Images -->
<!--    <php-->
<!--      $gallery = json_decode(det->gallery_images ?? '[]', true);-->
<!--    ?>-->

<!--    <php if (empty($gallery)): ?>-->
<!--      <div class="mt-3 d-flex flex-wrap gap-2">-->
<!--        <pp foreac $gallery as $img): ?>-->
<!--          <div style="position:relative;">-->
<!--            <img src="<= $s3Base.'/uploads/products/gallery/'.$img ?>"-->
<!--                 height="70"-->
<!--                 class="rounded border">-->

            <!-- Delete Gallery Image -->
<!--           <a href="javascript:void(0)"-->
<!--               class="delete-gallery-img"-->
<!--               data-id="<= $et->id ?>"-->
<!--               data-img="<= $img ?>"-->
<!--               style="position:absolute;-->
<!--                      top:-6px;-->
<!--                      right:-6px;-->
<!--                      background:#dc3545;-->
<!--                      color:#fff;-->
<!--                      width:20px;-->
<!--                      height:20px;-->
<!--                      border-radius:50%;-->
<!--                      font-size:12px;-->
<!--                      text-align:center;-->
<!--                      line-height:20px;-->
<!--                      text-decoration:none;">-->
<!--              ×-->
<!--            </a>-->

<!--          </div>-->
<!--        <php endforeach; ?>-->
<!--      </div>-->
<!--    <php else: ?>-->
<!--      <p class="text-muted mt-2">No gallery images uploaded.</p>-->
<!--    <php endif; ?>-->

<!--  </div>-->
<!--</div>-->


<!--    <hr class="my-3">-->

    <!-- FAQs -->
<!--    <div class="col-lg-12">-->
<!--      <div class="mb-3 form-group">-->
<!--        <label class="form-label">FAQs</label>-->

<!--        <php-->
<!--          $faqs = od('faq_question')-->
<!--             [-->
<!--                'question' => od('faq_question'),-->
<!--                'answer'   => old'faq_answer')-->
<!--              -->
<!--            : json_decode($det->aqs ?? '{}', true);-->

<!--          $questions = $faqs['qestion'] ?? [''];-->
<!--          $answers   = $aqs['answer'] ?? [''];-->
<!--        ?>-->

<!--        <div id="faqWrapper">-->
<!--          <php foeach ($questions as $i => $q): ?>-->
<!--          <div class="row mb-3 faq-item">-->

<!--            <div class="col-12 col-lg-5 mb-2 mb-lg-0">-->
<!--              <input type="text"-->
<!--                     name="faq_question[]"-->
<!--                     class="form-control"-->
<!--                     placeholder="Question"-->
<!--                     value="<= ec($q) ?>">-->
<!--            </div>-->

<!--            <div class="col-12 col-lg-5 mb-2 mb-lg-0">-->
<!--              <input type="text"-->
<!--                     name="faq_answer[]"-->
<!--                     class="form-control"-->
<!--                     placeholder="Answer"-->
<!--                     value="<= ec(answers[$i] ?? '') ?>">-->
<!--            </div>-->

<!--            <div class="col-12 col-lg-2 d-flex justify-content-center align-items-center">-->
<!--              <button type="button" class="btn btn-sm btn-danger remove-faq">-->
<!--                <i class="ti ti-trash"></i>-->
<!--              </button>-->
<!--            </div>-->

<!--          </div>-->
<!--          <php endforeach; ?>-->
<!--        </div>-->

<!--        <button type="button" class="btn btn-outline-primary mt-2" id="addFaq">-->
<!--          + Add FAQ-->
<!--        </button>-->
<!--      </div>-->
<!--    </div>-->

    <!-- Gender -->
    <div class="col-lg-6">
      <div class="mb-3 form-group">
        <?php 
          $selectedGender = json_decode($det->gender ?? '[]', true) ?: [];
        ?>
        <label class="form-label">Gender (Leave empty for all / Unisex)</label>
        <select name="gender[]" class="form-control form-select select2" multiple>
          <option value="Boys" <?= in_array('Boys', old('gender', $selectedGender)) ? 'selected' : '' ?>>Boys</option>
          <option value="Girls" <?= in_array('Girls', old('gender', $selectedGender)) ? 'selected' : '' ?>>Girls</option>
        </select>
        <small class="text-muted">You can select multiple or leave empty</small>
      </div>
    </div>

    <!-- Age Groups -->
    <div class="col-lg-6">
      <div class="mb-3 form-group">
        <?php 
          $selectedAgeGroup = json_decode($det->age_group ?? '[]', true) ?: [];
        ?>
        <label class="form-label">Age Groups (Leave empty for all)</label>
        <select name="age_group[]" class="form-control form-select select2" multiple>
          <option value="0-2 Years (Infants/Babies)" <?= in_array('0-2 Years (Infants/Babies)', old('age_group', $selectedAgeGroup)) ? 'selected' : '' ?>>0-2 Years (Infants/Babies)</option>
          <option value="3-5 Years (Toddlers)" <?= in_array('3-5 Years (Toddlers)', old('age_group', $selectedAgeGroup)) ? 'selected' : '' ?>>3-5 Years (Toddlers)</option>
          <option value="6-12 Years (Kids)" <?= in_array('6-12 Years (Kids)', old('age_group', $selectedAgeGroup)) ? 'selected' : '' ?>>6-12 Years (Kids)</option>
          <option value="13-19 Years (Teens)" <?= in_array('13-19 Years (Teens)', old('age_group', $selectedAgeGroup)) ? 'selected' : '' ?>>13-19 Years (Teens)</option>
          <option value="Adults" <?= in_array('Adults', old('age_group', $selectedAgeGroup)) ? 'selected' : '' ?>>Adults</option>
        </select>
        <small class="text-muted">You can select multiple or leave empty</small>
      </div>
    </div>

    <!-- Status -->
    <div class="col-lg-6">
      <div class="mb-3 form-group">
        <label class="form-label">Status <span class="text-danger">*</span></label>
        <select name="status" class="form-control form-select" required>
          <option value="1" <?= old('status', $det->status) == 1 ? 'selected' : '' ?>>Active</option>
          <option value="0" <?= old('status', $det->status) == 0 ? 'selected' : '' ?>>Inactive</option>
        </select>
      </div>
    </div>

    <!-- Submit -->
    <div class="col-lg-12">
      <input type="submit" class="btn btn-primary mt-3" value="Update Product">
    </div>

  </div>
</form>

            </div>
          </div>

        </div>
      </div>

    </div>
<!-- Delete Gallery Image Modal -->
<div id="deleteGalleryModal" class="modal fade" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">

      <div class="modal-header">
        <h5 class="modal-title">Delete Gallery Image</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body">
        <h5>Are you sure you want to delete this image?</h5>

        <form method="POST" action="<?= base_url('admin/delete-product-gallery-image') ?>">
          <input type="hidden" name="product_id" id="galleryProductId">
          <input type="hidden" name="image_name" id="galleryImageName">

          <div class="form-group text-center mt-3">
            <input type="submit" class="btn btn-primary" value="Yes">
            <button type="button" class="btn btn-danger" data-bs-dismiss="modal">
              No
            </button>
          </div>
        </form>
      </div>

    </div>
  </div>
</div>

    <?= $this->include('admin/include/mobnav.php'); ?>
    <?= $this->include('admin/include/footerjs.php'); ?>
<script>
  function makeSlug(text) {
    return text.toLowerCase().trim()
      .replace(/[^a-z0-9]+/g, '-')
      .replace(/(^-|-$)/g, '');
  }

  document.getElementById('product_name').addEventListener('keyup', function () {
    document.getElementById('product_slug').value = makeSlug(this.value);
  });
</script>
<script>
  $(document).on('click', '.delete-gallery-img', function () {
    $('#galleryProductId').val($(this).data('id'));
    $('#galleryImageName').val($(this).data('img'));
    $('#deleteGalleryModal').modal('show');
  });
</script>

<script>
  document.getElementById('addFaq').addEventListener('click', function () {
    document.getElementById('faqWrapper').insertAdjacentHTML('beforeend', `
      <div class="row mb-3 faq-item">
        <div class="col-12 col-lg-5 mb-2 mb-lg-0">
          <input type="text" name="faq_question[]" class="form-control" placeholder="Question">
        </div>
        <div class="col-12 col-lg-5 mb-2 mb-lg-0">
          <input type="text" name="faq_answer[]" class="form-control" placeholder="Answer">
        </div>
        <div class="col-12 col-lg-2 d-flex justify-content-center align-items-center">
          <button type="button" class="btn btn-sm btn-danger remove-faq">
            <i class="ti ti-trash"></i>
          </button>
        </div>
      </div>
    `);
  });

  document.addEventListener('click', function(e) {
    if (e.target.closest('.remove-faq')) {
      e.target.closest('.faq-item').remove();
    }
  });
</script>

  </body>
</html>
