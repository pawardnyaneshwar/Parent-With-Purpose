<div class="offcanvas offcanvas-start" data-bs-scroll="true" tabindex="-1" id="mobilenavbar" aria-labelledby="offcanvasWithBothOptionsLabel">
      <nav class="sidebar-nav scroll-sidebar">
        <div class="offcanvas-header justify-content-between">
          <img src="<?= base_url('public/front/images/logo_1.png'); ?>" alt="" class="w-50 img-fluid">
          <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body profile-dropdown mobile-navbar" data-simplebar=""  data-simplebar>
           <ul id="sidebarnav">
              <!-- ============================= -->
              <!-- Home -->
              <!-- ============================= -->
              <!--<li class="nav-small-cap">-->
              <!--  <i class="ti ti-dots nav-small-cap-icon fs-4"></i>-->
                <!--<span class="hide-menu">Home</span>-->
              <!--</li>-->
              
              <li class="sidebar-item">
                <a class="sidebar-link" href="<?php echo base_url('author-login/dashboard') ?>" aria-expanded="false">
                  <span>
                    <i class="ti ti-aperture"></i>
                  </span>
                  <span class="hide-menu">Dashboard</span>
                </a>
              </li>
             
              <!--   <li class="sidebar-item">-->
              <!--  <a class="sidebar-link" href="<?php echo base_url(' admin/menus') ?>" aria-expanded="false">-->
              <!--    <span>-->
              <!--      <i class="ti ti-building-cottage"></i>-->
              <!--    </span>-->
              <!--    <span class="hide-menu">Menu Managment</span>-->
              <!--  </a>-->
              <!--</li>-->
              <!--<li class="sidebar-item">-->
              <!--  <a class="sidebar-link has-arrow" href="javascript:void()" aria-expanded="false">-->
              <!--    <span class="d-flex">-->
              <!--      <i class="ti ti-layout"></i>-->
              <!--    </span>-->
              <!--    <span class="hide-menu">Category Master</span>-->
              <!--  </a>-->
              <!--  <ul aria-expanded="false" class="collapse first-level">-->
              <!--    <li class="sidebar-item">-->
              <!--      <a href="<?php echo base_url('admin/categories') ?>" class="sidebar-link">-->
              <!--        <div class="round-16 d-flex align-items-center justify-content-center">-->
              <!--          <i class="ti ti-circle"></i>-->
              <!--        </div>-->
              <!--        <span class="hide-menu">Category</span>-->
              <!--      </a>-->
              <!--    </li>-->
              <!--      <li class="sidebar-item">-->
              <!--      <a href="<?php echo base_url('admin/subcategories') ?>" class="sidebar-link">-->
              <!--        <div class="round-16 d-flex align-items-center justify-content-center">-->
              <!--          <i class="ti ti-circle"></i>-->
              <!--        </div>-->
              <!--        <span class="hide-menu">Sub-Category</span>-->
              <!--      </a>-->
              <!--    </li>-->
              <!--  </ul>-->
              <!--</li>-->
              <li class="sidebar-item">
                <a class="sidebar-link" href="<?php echo base_url(' admin/blogs') ?>" aria-expanded="false">
                  <span>
                    <i class="ti ti-article"></i>
                  </span>
                  <span class="hide-menu">Blog Management</span>
                </a>
              </li>
             <li class="sidebar-item">
                <a class="sidebar-link" href="<?= base_url('author-login/rejected-blogs') ?>">
                    <i class="ti ti-alert-circle"></i>
                    <span>Rejected Blogs</span>
            
                    <?php if (isset($rejectedBlogCount)): ?>
                        <span class="badge bg-danger ms-auto rounded-pill">
                            <?= $rejectedBlogCount ?>
                        </span>
                    <?php endif; ?>
                </a>
            </li>

              <!--<li class="sidebar-item">-->
              <!--  <a class="sidebar-link" href="<?php echo base_url(' admin/products') ?>" aria-expanded="false">-->
              <!--    <span>-->
              <!--      <i class="ti ti-package"></i>-->
              <!--    </span>-->
              <!--    <span class="hide-menu">Products</span>-->
              <!--  </a>-->
              <!--</li>-->
              <!--<li class="sidebar-item">-->
              <!--  <a class="sidebar-link" href="<?php echo base_url('admin/health-tips') ?>" aria-expanded="false">-->
              <!--    <span>-->
              <!--      <i class="ti ti-activity"></i>-->
              <!--    </span>-->
              <!--    <span class="hide-menu">Health Master</span>-->
              <!--  </a>-->
              <!--</li>-->
              <!--<li class="sidebar-item">-->
              <!--  <a class="sidebar-link has-arrow" href="javascript:void()" aria-expanded="false">-->
              <!--    <span class="d-flex">-->
              <!--      <i class="ti ti-accessible"></i>-->
              <!--    </span>-->
              <!--    <span class="hide-menu">System</span>-->
              <!--  </a>-->
              <!--  <ul aria-expanded="false" class="collapse first-level">-->
              <!--    <li class="sidebar-item">-->
              <!--      <a href="<?php echo base_url('admin/system/users') ?>" class="sidebar-link">-->
              <!--        <div class="round-16 d-flex align-items-center justify-content-center">-->
              <!--          <i class="ti ti-circle"></i>-->
              <!--        </div>-->
              <!--        <span class="hide-menu">Admin</span>-->
              <!--      </a>-->
              <!--    </li>-->
                 
                </ul>
              </li>
             
              <!--<li class="sidebar-item mt-5 mb-5">-->
                  
              <!--</li>-->
            </ul>
        </div>
      </nav>
    </div>
    