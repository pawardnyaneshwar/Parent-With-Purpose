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
                  <h4 class="fw-semibold mb-8">All Product Enquiries</h4>
                  <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                      <li class="breadcrumb-item"><a class="text-muted" href="<?= base_url('admin/dashboard') ?>">Dashboard</a></li>
                      <li class="breadcrumb-item" aria-current="page">Product Enquiries</li>
                    </ol>
                  </nav>
                </div>

               

              </div>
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
       <tr>
          <th>Sr.No</th>
          <th>Product</th>
          <th>Name</th>
          <th>Email</th>
          <th>Phone</th>
          <th>City</th>
          <th>Region</th>
          <th>Date</th>
          <th>Action</th>
</tr>
      </tr>
    </thead>

    <tbody>
      <?php $sr = 0;
         $s3Base  = rtrim(getenv('AWS_S3_URL'), '/');
        ?>
      <?php foreach ($alldata as $e): $sr++; ?>
        <tr>
          <td><?= $sr ?></td>
          <td><?= esc($e->product_name ?? '-') ?></td>
          <td><?= esc($e->name) ?></td>
          <td><?= esc($e->email) ?></td>
          <td><?= esc($e->phone) ?></td>
          <td><?= esc($e->city ?? '-') ?></td>
          <td><?= esc($e->region ?? '-') ?></td>
          <td><?= date('d M Y H:i', strtotime($e->created_at)) ?></td>
         <td> <button class="btn btn-sm btn-danger delete-btn"
                    data-id="<?= $e->id ?>">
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
                      <h5>Are you sure you want to delete this product Enquiry?</h5>
                      <form method="POST" action="<?= base_url('admin/delete-product-enquiry') ?>">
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
