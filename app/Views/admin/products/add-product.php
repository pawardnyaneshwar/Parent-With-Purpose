<!DOCTYPE html>
<html lang="en">
  <head>
    <?= $this->include('admin/include/head.php'); ?>
  </head>
  <body>

    <div class="page-wrapper" id="main-wrapper" data-theme="blue_theme" data-layout="vertical"
         data-sidebartype="full" data-sidebar-position="fixed" data-header-position="fixed">

      <?= $this->include('admin/include/sidebar.php'); ?>

      <div class="body-wrapper">

        <?= $this->include('admin/include/header.php'); ?>

        <div class="container-fluid">

          <!-- Top Card -->
          <div class="card bg-light-info shadow-none position-relative overflow-hidden">
            <div class="card-body px-4 py-3">
              <div class="row align-items-center">
                <div class="col-9">
                  <h4 class="fw-semibold mb-8">Add Product</h4>
                  <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                      <li class="breadcrumb-item">
                        <a class="text-muted" href="<?= base_url('admin/dashboard') ?>">Dashboard</a>
                      </li>
                      <li class="breadcrumb-item" aria-current="page">Add Product</li>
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

<?= session()->getFlashdata('validation') 
    ? '<div class="alert alert-danger">'.session()->getFlashdata('validation')->listErrors().'</div>' 
    : '' ?>

<form method="POST"
      action="<?= base_url('admin/create-product') ?>"
      enctype="multipart/form-data">

  <div class="row">
<!-- Product Category -->
<!-- Product Categories (Multiple) -->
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
          <?= in_array($cat->id, old('category_ids', [])) ? 'selected' : '' ?>>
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
               value="<?= old('name') ?>"
               required>
      </div>
    </div>

    <!-- Slug -->
    <div class="col-lg-6">
      <div class="mb-3 form-group">
        <label class="form-label">Slug <span class="text-danger">*</span></label>
      <input type="text"
       name="slug"
       id="product_slug"
       class="form-control"
       value="<?= old('slug') ?>"
       readonly
       required>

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
               placeholder="Enter product price"
               value="<?= old('price') ?>"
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
                  required><?= old('description') ?></textarea>
      </div>
    </div>

    <!-- Product URL -->
    <div class="col-lg-6">
      <div class="mb-3 form-group">
        <label class="form-label">Product URL <span class="text-danger">*</span></label>
        <input type="url"
               name="product_url"
               class="form-control"
               placeholder="https://example.com"
               value="<?= old('product_url') ?>" required>
      </div>
    </div>

    <!-- Product Image -->
    <div class="col-lg-6">
      <div class="mb-3 form-group">
        <label class="form-label">Product Image <span class="text-danger">*</span></label>
        <input type="file"
               name="product_image"
               class="form-control"
               accept="image/*"
               required>
        <small class="text-muted">
          Image must be re-selected if validation fails
        </small>
      </div>
    </div>
    <!-- Product Gallery Images (Multiple) -->
<!--    <div class="col-lg-6">-->
<!--  <div class="mb-3 form-group">-->
<!--    <label class="form-label">Product Gallery Images</label>-->
<!--    <input type="file"-->
<!--           name="gallery_images[]"-->
<!--           class="form-control"-->
<!--           accept="image/*"-->
<!--           multiple>-->

<!--    <small class="text-muted">-->
<!--      You can select multiple images (hold Ctrl / Cmd)-->
<!--    </small>-->
<!--  </div>-->
<!--</div>-->

<!--<hr/>-->
    <!-- FAQs -->
<!--<div class="col-lg-12">-->
<!--  <div class="mb-3 form-group">-->
<!--    <label class="form-label">FAQs</label>-->

 <!--      $faqQuestions = old('faq_question') ?? [''];-->
 <!--      $faqAnswers   = old('faq_answer') ?? [''];-->

<!--    <div id="faqWrapper">-->
<!--       foreach ($faqQuestions as $i => $q): ?>
<!--      <div class="row mb-3 faq-item">-->

        <!-- Question -->
<!--        <div class="col-12 col-lg-5 mb-2 mb-lg-0">-->
<!--          <input type="text"-->
<!--                 name="faq_question[]"-->
<!--                 class="form-control"-->
<!--                 placeholder="Question"-->
<!--                 value="<c($q) ?>">-->
<!--        </div>-->

        <!-- Answer -->
<!--        <div class="col-12 col-lg-5 mb-2 mb-lg-0">-->
<!--          <input type="text"-->
<!--                 name="faq_answer[]"-->
<!--                 class="form-control"-->
<!--                 placeholder="Answer"-->
<!--                 value="< esc($faqAnswers[$i] ?? '') ?>">-->
<!--        </div>-->

        <!-- Delete Button -->
<!--        <div class="col-12 col-lg-2 d-flex justify-content-center align-items-center">-->
<!--          <button type="button" class="btn btn-sm btn-danger remove-faq">-->
<!--            <i class="ti ti-trash"></i>-->
<!--          </button>-->
<!--        </div>-->

<!--      </div>-->
<!--       endforeach; ?>-->
<!--    </div>-->

<!--    <button type="button" class="btn btn-outline-primary mt-2" id="addFaq">-->
<!--      + Add FAQ-->
<!--    </button>-->
<!--  </div>-->
<!--</div>-->

    <!-- Gender -->
    <div class="col-lg-6">
      <div class="mb-3 form-group">
        <label class="form-label">Gender (Leave empty for all / Unisex)</label>
        <select name="gender[]" class="form-control form-select select2" multiple>
          <option value="Boys" <?= in_array('Boys', old('gender', [])) ? 'selected' : '' ?>>Boys</option>
          <option value="Girls" <?= in_array('Girls', old('gender', [])) ? 'selected' : '' ?>>Girls</option>
        </select>
        <small class="text-muted">You can select multiple or leave empty</small>
      </div>
    </div>

    <!-- Age Groups -->
    <div class="col-lg-6">
      <div class="mb-3 form-group">
        <label class="form-label">Age Groups (Leave empty for all)</label>
        <select name="age_group[]" class="form-control form-select select2" multiple>
          <option value="0-2 Years (Infants/Babies)" <?= in_array('0-2 Years (Infants/Babies)', old('age_group', [])) ? 'selected' : '' ?>>0-2 Years (Infants/Babies)</option>
          <option value="3-5 Years (Toddlers)" <?= in_array('3-5 Years (Toddlers)', old('age_group', [])) ? 'selected' : '' ?>>3-5 Years (Toddlers)</option>
          <option value="6-12 Years (Kids)" <?= in_array('6-12 Years (Kids)', old('age_group', [])) ? 'selected' : '' ?>>6-12 Years (Kids)</option>
          <option value="13-19 Years (Teens)" <?= in_array('13-19 Years (Teens)', old('age_group', [])) ? 'selected' : '' ?>>13-19 Years (Teens)</option>
          <option value="Adults" <?= in_array('Adults', old('age_group', [])) ? 'selected' : '' ?>>Adults</option>
        </select>
        <small class="text-muted">You can select multiple or leave empty</small>
      </div>
    </div>

    <!-- Status -->
    <div class="col-lg-6">
      <div class="mb-3 form-group">
        <label class="form-label">Status <span class="text-danger">*</span></label>
       <select name="status" class="form-control form-select" required>
  <option value="">Select Status</option>

      <option value="1"
        <?= old('status') === null || old('status') == '1' ? 'selected' : '' ?>>
        Active
      </option>
    
      <option value="0"
        <?= old('status') == '0' ? 'selected' : '' ?>>
        Inactive
      </option>
    </select>

      </div>
    </div>

    <!-- Submit -->
    <div class="col-lg-12">
      <input type="submit" class="btn btn-primary mt-3" value="Save Product">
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
  document.getElementById('addFaq').addEventListener('click', function () {
    document.getElementById('faqWrapper').insertAdjacentHTML('beforeend', `
  <div class="row mb-3 faq-item">

    <div class="col-12 col-lg-5 mb-2 mb-lg-0">
      <input type="text"
             name="faq_question[]"
             class="form-control"
             placeholder="Question">
    </div>

    <div class="col-12 col-lg-5 mb-2 mb-lg-0">
      <input type="text"
             name="faq_answer[]"
             class="form-control"
             placeholder="Answer">
    </div>

    <div class="col-12 col-lg-2 d-flex justify-content-center align-items-center">
      <button type="button"
              class="btn btn-sm btn-danger remove-faq">
        <i class="ti ti-trash"></i>
      </button>
    </div>

  </div>
`);

  });

  document.addEventListener('click', function(e) {
    if (e.target.classList.contains('remove-faq')) {
      e.target.closest('.faq-item').remove();
    }
  });
</script>

  </body>
</html>
