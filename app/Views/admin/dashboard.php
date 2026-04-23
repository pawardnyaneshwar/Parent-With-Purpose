<!DOCTYPE html>
<html lang="en">
  <head>
    <?php echo $this->include('admin/include/head.php'); ?>
  </head>
  <body>
    
    <!--  Body Wrapper -->
    <div class="page-wrapper" id="main-wrapper" data-theme="blue_theme"  data-layout="vertical" data-sidebartype="full" data-sidebar-position="fixed" data-header-position="fixed">
      <!-- Sidebar Start -->
        <?php echo $this->include('admin/include/sidebar.php'); ?>
      <!--  Sidebar End -->
      <!--  Main wrapper -->
      <div class="body-wrapper">
        <!--  Header Start -->
        <?php echo $this->include('admin/include/header.php'); ?>
        <!--  Header End -->
        <div class="container-fluid">
          <div class="row">
        
            <!-- TOTAL CUSTOMERS -->
            <div class="col-lg-3 item">
                <div class="card border-0 zoom-in bg-light-warning shadow-none">
                  <div class="card-body">
                    <div class="text-center">
                      <img width="50" height="50"
                           src="https://img.icons8.com/color/50/group.png"
                           alt="group" class="mb-3"/>
                      <p class="fw-semibold fs-4 text-dark mb-2">
                        Total Active Authors
                      </p>
                      <h5 class="fw-semibold fs-8 text-dark mb-0">
                        <?= $totalActiveAuthors ?? 0 ?>
                      </h5>
                    </div>
                  </div>
                </div>
            </div>
        
            <!-- TOTAL BOOKINGS (APPROVED BLOGS AS EXAMPLE) -->
            <div class="col-lg-3 item">
                <div class="card border-0 zoom-in bg-light-success shadow-none">
                  <div class="card-body">
                    <div class="text-center">
                        <img width="50" height="50"
                   src="https://img.icons8.com/color/50/ok--v1.png"
                   alt="approved" class="mb-3"/>
                      <p class="fw-semibold fs-4 text-dark mb-2">
                        Total Active Blogs
                      </p>
                      <h5 class="fw-semibold fs-8 text-dark mb-0">
                        <?= $totalApprovedBlogs ?? 0 ?>
                      </h5>
                    </div>
                  </div>
                </div>
            </div>
        
            <!-- TOTAL UNDER REVIEW / REJECTED -->
            <div class="col-lg-3 item">
                <div class="card border-0 zoom-in bg-light-danger shadow-none">
                  <div class="card-body">
                    <div class="text-center">
                      <img width="50" height="50"
                           src="https://img.icons8.com/color/50/cancel--v1.png"
                           alt="rejected" class="mb-3"/>
                      <p class="fw-semibold fs-4 text-dark mb-2">
                        Rejected Blogs
                      </p>
                      <h5 class="fw-semibold fs-8 text-dark mb-0">
                        <?= $totalRejectedBlogs ?? 0 ?>
                      </h5>
                    </div>
                  </div>
                </div>
            </div>
        
            <!-- TOTAL PROPERTIES -->
            
        
          </div>
        </div>
      </div>
    </div>
    
    <!--  Mobilenavbar -->
    <?php echo $this->include('admin/include/mobnav.php'); ?>
    <!--  Import Js Files -->
    <?php echo $this->include('admin/include/footerjs.php'); ?>
    <script src="<?php echo base_url('back/dist/js/dashboard.js') ?>"></script>
  </body>
</html>