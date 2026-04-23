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

          <!-- Top Card -->
          <div class="card bg-light-info shadow-none position-relative overflow-hidden">
            <div class="card-body px-4 py-3">
              <div class="row align-items-center">

                <div class="col-9">
                  <h4 class="fw-semibold mb-8">All Products</h4>
                  <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                      <li class="breadcrumb-item"><a class="text-muted" href="<?= base_url('admin/dashboard') ?>">Dashboard</a></li>
                      <li class="breadcrumb-item" aria-current="page">Products</li>
                    </ol>
                  </nav>
                </div>

                <div class="col-3 text-center">
                  <a href="<?= base_url('admin/add-product') ?>" class="btn btn-primary">Add New</a>
                </div>

              </div>
            </div>
          </div>

          <!-- Filter Card -->
          <div class="card mb-3">
            <div class="card-body">
              <form method="GET" action="<?= base_url('admin/products') ?>" class="row align-items-end">
                <!-- Category Filter -->
                <div class="col-lg-3 col-md-4 mb-2 mb-lg-0">
                  <label class="form-label">Category</label>
                  <select name="category_id" class="form-control form-select select2">
                    <option value="">All Categories</option>
                    <?php foreach ($categories as $cat): ?>
                      <option value="<?= $cat->id ?>" <?= ($filter['category_id'] ?? '') == $cat->id ? 'selected' : '' ?>>
                        <?= esc($cat->name) ?>
                      </option>
                    <?php endforeach; ?>
                  </select>
                </div>

                <!-- Gender Filter -->
                <div class="col-lg-3 col-md-4 mb-2 mb-lg-0">
                  <label class="form-label">Gender</label>
                  <select name="gender" class="form-control form-select select2">
                    <option value="">All Genders</option>
                    <option value="Boys" <?= ($filter['gender'] ?? '') == 'Boys' ? 'selected' : '' ?>>Boys</option>
                    <option value="Girls" <?= ($filter['gender'] ?? '') == 'Girls' ? 'selected' : '' ?>>Girls</option>
                  </select>
                </div>

                <!-- Age Group Filter -->
                <div class="col-lg-3 col-md-4 mb-2 mb-lg-0">
                  <label class="form-label">Age Group</label>
                  <select name="age_group" class="form-control form-select select2">
                    <option value="">All Ages</option>
                    <option value="0-2 Years (Infants/Babies)" <?= ($filter['age_group'] ?? '') == '0-2 Years (Infants/Babies)' ? 'selected' : '' ?>>0-2 Years (Infs/Babies)</option>
                    <option value="3-5 Years (Toddlers)" <?= ($filter['age_group'] ?? '') == '3-5 Years (Toddlers)' ? 'selected' : '' ?>>3-5 Years (Toddlers)</option>
                    <option value="6-12 Years (Kids)" <?= ($filter['age_group'] ?? '') == '6-12 Years (Kids)' ? 'selected' : '' ?>>6-12 Years (Kids)</option>
                    <option value="13-19 Years (Teens)" <?= ($filter['age_group'] ?? '') == '13-19 Years (Teens)' ? 'selected' : '' ?>>13-19 Years (Teens)</option>
                    <option value="Adults" <?= ($filter['age_group'] ?? '') == 'Adults' ? 'selected' : '' ?>>Adults</option>
                  </select>
                </div>

                <!-- Buttons -->
                <div class="col-lg-3 col-md-12 d-flex gap-2">
                  <button type="submit" class="btn btn-primary w-100">Filter</button>
                  <a href="<?= base_url('admin/products') ?>" class="btn btn-outline-secondary w-100">Reset</a>
                </div>
              </form>
            </div>
          </div>

          <!-- List Card -->
          <div class="card">
            <div class="card-body">

              <?= $this->include('admin/include/flash.php'); ?>

            <div class="table-responsive m-t-40">
  <table id="config-table" class="table border display table-bordered no-wrap">
    <thead>
      <tr>
        <th>Sr</th>
        <th>Image</th>
        <th>Name</th>
        <th>Category</th>
        <th>Gender</th>
        <th>Age Group</th>
        <th>Price</th>
        <th>Slug</th>
        <th>Status</th>
        <th>Action</th>
      </tr>
    </thead>

    <tbody>
      <?php $sr = 0;
         $s3Base  = rtrim(getenv('AWS_S3_URL'), '/');
        ?>
      <?php foreach ($alldata as $p): $sr++; ?>
        <tr>
          <td><?= $sr ?></td>

          <!-- Image -->
          <td>
            <?php if (!empty($p->image)): ?>
              <img src="<?= $s3Base.'/uploads/products/'.$p->image ?>"
                   height="45"
                   class="rounded border">
            <?php else: ?>
              <span class="text-muted">No Image</span>
            <?php endif; ?>
          </td>

          <!-- Name -->
          <td><?= esc($p->name) ?></td>
          <!-- Category -->
            <td>
              <?php if (!empty($p->category_name)): ?>
                <?php foreach (explode(',', $p->category_name) as $cat): ?>
                  <span class="badge bg-info me-1">
                    <?= esc(trim($cat)) ?>
                  </span>
                <?php endforeach; ?>
              <?php else: ?>
                <span class="text-muted">-</span>
              <?php endif; ?>
            </td>

          <!-- Gender -->
          <td>
            <?php 
              $genders = json_decode($p->gender ?? '[]', true) ?: [];
              if (!empty($genders)):
                foreach ($genders as $g): ?>
                  <span class="badge bg-primary me-1"><?= esc($g) ?></span>
                <?php endforeach;
              else: ?>
                <span class="text-muted">Unisex / All</span>
            <?php endif; ?>
          </td>

          <!-- Age Group -->
          <td>
            <?php 
              $ages = json_decode($p->age_group ?? '[]', true) ?: [];
              if (!empty($ages)):
                foreach ($ages as $a): ?>
                  <span class="badge bg-secondary me-1"><?= esc($a) ?></span>
                <?php endforeach;
              else: ?>
                <span class="text-muted">All Ages</span>
            <?php endif; ?>
          </td>


        <td><?= esc($p->price) ?></td>
          <!-- Slug -->
          <td>
            <span class="badge bg-light text-dark"><?= esc($p->slug) ?></span>
          </td>



          <!-- FAQs -->
            <!--<td class="text-center">-->
            <!--  <php if (!empty($p->faqs)): ?>-->
            <!--    <button-->
            <!--      type="button"-->
            <!--      class="btn btn-sm btn-outline-info view-faqs"-->
            <!--      data-faqs='<= esc($p->faqs, 'attr') ?>'-->
            <!--      title="View FAQs">-->
            <!--      <i class="ti ti-eye"></i>-->
            <!--    </button>-->
            <!--  <php else: ?>-->
            <!--    <span class="text-muted">—</span>-->
            <!--  <php endif; ?>-->
            <!--</td>-->


          <!-- Status -->
          <td>
            <?php if ($p->status == 1): ?>
              <span class="badge bg-success">Active</span>
            <?php else: ?>
              <span class="badge bg-danger">Inactive</span>
            <?php endif; ?>
          </td>

          <!-- Actions -->
          <td>
            <a class="btn btn-sm btn-primary"
               href="<?= base_url('admin/edit-product/'.$p->id) ?>">
              <i class="ti ti-pencil fs-4"></i>
            </a>

            <button class="btn btn-sm btn-danger delete-btn"
                    data-id="<?= $p->id ?>">
              <i class="ti ti-trash fs-4"></i>
            </button>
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
                      <h5 class="modal-title">Delete Product</h5>
                      <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                      <h5>Are you sure you want to delete this product?</h5>
                      <form method="POST" action="<?= base_url('admin/delete-product') ?>">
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
    
<!-- FAQ Modal -->
<div class="modal fade" id="faqModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
    <div class="modal-content">

      <div class="modal-header">
        <h5 class="modal-title">Product FAQs</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body">
        <div id="faqModalContent">
          <p class="text-muted text-center">No FAQs available</p>
        </div>
      </div>

    </div>
  </div>
</div>

    <?= $this->include('admin/include/mobnav.php'); ?>
    <?= $this->include('admin/include/footerjs.php'); ?>
<script>
  $(document).on('click', '.view-faqs', function () {
    let faqsData = $(this).data('faqs');
    let html = '';

    try {
      let faqs = typeof faqsData === 'string'
        ? JSON.parse(faqsData)
        : faqsData;

      if (faqs.question && faqs.question.length) {
        faqs.question.forEach((q, i) => {
          if (q && faqs.answer[i]) {
            html += `
              <div class="mb-3">
                <h6 class="fw-semibold">Q${i + 1}. ${q}</h6>
                <p class="mb-0 text-muted">${faqs.answer[i]}</p>
              </div>
              <hr>`;
          }
        });
      }

      if (!html) {
        html = '<p class="text-muted text-center">No FAQs available</p>';
      }

    } catch (e) {
      html = '<p class="text-danger">Invalid FAQ data</p>';
    }

    $('#faqModalContent').html(html);
    $('#faqModal').modal('show');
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
