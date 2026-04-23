<!DOCTYPE html>
<html lang="en">
  <head>
    <?php echo $this->include('author-login/include/head.php'); ?>
  </head>
  <body>
    
    <!--  Body Wrapper -->
    <div class="page-wrapper" id="main-wrapper" data-theme="blue_theme"  data-layout="vertical" data-sidebartype="full" data-sidebar-position="fixed" data-header-position="fixed">
      <!-- Sidebar Start -->
        <?php echo $this->include('author-login/include/sidebar.php'); ?>
      <!--  Sidebar End -->
      <!--  Main wrapper -->
      <div class="body-wrapper">
        <!--  Header Start -->
        <?php echo $this->include('author-login/include/header.php'); ?>
        <!--  Header End -->
<div class="container-fluid">
  <div class="row">

    <!-- MY APPROVED BLOGS -->
    <div class="col-lg-3 item">
        <div class="card border-0 zoom-in bg-light-success shadow-none">
          <div class="card-body">
            <div class="text-center">
              <img width="50" height="50"
                   src="https://img.icons8.com/color/50/ok--v1.png"
                   alt="approved" class="mb-3"/>
              <p class="fw-semibold fs-4 text-dark mb-2">
                My Approved Blogs
              </p>
              <h5 class="fw-semibold fs-8 text-dark mb-0">
                <?= $myApprovedBlogs ?? 0 ?>
              </h5>
            </div>
          </div>
        </div>
    </div>

    <!-- MY PENDING BLOGS -->
    <div class="col-lg-3 item">
        <div class="card border-0 zoom-in bg-light-warning shadow-none">
          <div class="card-body">
            <div class="text-center">
              <img width="50" height="50"
                   src="https://img.icons8.com/color/50/hourglass--v1.png"
                   alt="pending" class="mb-3"/>
              <p class="fw-semibold fs-4 text-dark mb-2">
                My Pending Blogs
              </p>
              <h5 class="fw-semibold fs-8 text-dark mb-0">
                <?= $myPendingBlogs ?? 0 ?>
              </h5>
            </div>
          </div>
        </div>
    </div>

    <!-- MY REJECTED BLOGS -->
    <div class="col-lg-3 item">
        <div class="card border-0 zoom-in bg-light-danger shadow-none">
          <div class="card-body">
            <div class="text-center">
              <img width="50" height="50"
                   src="https://img.icons8.com/color/50/cancel--v1.png"
                   alt="rejected" class="mb-3"/>
              <p class="fw-semibold fs-4 text-dark mb-2">
                My Rejected Blogs
              </p>
              <h5 class="fw-semibold fs-8 text-dark mb-0">
                <?= $myRejectedBlogs ?? 0 ?>
              </h5>
            </div>
          </div>
        </div>
    </div>

  </div>
</div>
      </div>
    </div>
    
    <!--  Mobilenavbar -->
    <?php echo $this->include('author-login/include/mobnav.php'); ?>
    <!--  Import Js Files -->
    <?php echo $this->include('author-login/include/footerjs.php'); ?>
    <script src="<?php echo base_url('back/dist/js/dashboard.js') ?>"></script>
  </body>
</html>