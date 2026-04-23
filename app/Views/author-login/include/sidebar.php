<aside class="left-sidebar">
        <!-- Sidebar scroll-->
        <div>
          <div class="brand-logo d-flex align-items-center justify-content-center">
            <a href="" class="text-nowrap logo-img">
              <img src="<?php echo base_url('public/front/images/logo_1.png') ?>" class="dark-logo" width="100" alt="" />
              <img src="<?php echo base_url('public/front/images/logo_1.png') ?>" class="light-logo"  width="100" alt="" />
            </a>
            <hr>
            <div class="close-btn d-lg-none d-block sidebartoggler cursor-pointer" id="sidebarCollapse">
              <i class="ti ti-x fs-8 text-muted"></i>
            </div>
          </div>
          <!-- Sidebar navigation-->
          <nav class="sidebar-nav scroll-sidebar" data-simplebar>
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
               
             <!--<li class="sidebar-item">-->
             <!--   <a class="sidebar-link" href="<?php echo base_url(' admin/menus') ?>" aria-expanded="false">-->
             <!--     <span>-->
             <!--       <i class="ti ti-building-cottage"></i>-->
             <!--     </span>-->
             <!--     <span class="hide-menu">Menu Managment</span>-->
             <!--   </a>-->
             <!-- </li>-->
              
             <!-- <li class="sidebar-item">-->
             <!--   <a class="sidebar-link has-arrow" href="javascript:void()" aria-expanded="false">-->
             <!--     <span class="d-flex">-->
             <!--       <i class="ti ti-layout"></i>-->
             <!--     </span>-->
             <!--     <span class="hide-menu">Category Master</span>-->
             <!--   </a>-->
             <!--   <ul aria-expanded="false" class="collapse first-level">-->
             <!--     <li class="sidebar-item">-->
             <!--       <a href="<?php echo base_url('admin/categories') ?>" class="sidebar-link">-->
             <!--         <div class="round-16 d-flex align-items-center justify-content-center">-->
             <!--           <i class="ti ti-circle"></i>-->
             <!--         </div>-->
             <!--         <span class="hide-menu">Category</span>-->
             <!--       </a>-->
             <!--     </li>-->
             <!--       <li class="sidebar-item">-->
             <!--       <a href="<?php echo base_url('admin/subcategories') ?>" class="sidebar-link">-->
             <!--         <div class="round-16 d-flex align-items-center justify-content-center">-->
             <!--           <i class="ti ti-circle"></i>-->
             <!--         </div>-->
             <!--         <span class="hide-menu">Sub-Category</span>-->
             <!--       </a>-->
             <!--     </li>-->
             <!--   </ul>-->
             <!-- </li>-->
              <li class="sidebar-item">
                <a class="sidebar-link" href="<?php echo base_url(' author-login/blogs') ?>" aria-expanded="false">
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
              <!-- <li class="sidebar-item">-->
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
              <!--      <li class="sidebar-item">-->
              <!--      <a href="<?php echo base_url('admin/system/authors') ?>" class="sidebar-link">-->
              <!--        <div class="round-16 d-flex align-items-center justify-content-center">-->
              <!--          <i class="ti ti-circle"></i>-->
              <!--        </div>-->
              <!--        <span class="hide-menu">Authors</span>-->
              <!--      </a>-->
              <!--    </li>-->
                </ul>
              
              </li>
              
            
            </ul>
          </nav>
          <div class="fixed-profile p-3 bg-light-secondary rounded sidebar-ad mt-3">
            <div class="hstack gap-3">
              <div class="john-img">
                <img src="../../dist/images/profile/user-1.jpg" class="rounded-circle" width="40" height="40" alt="">
              </div>
              <div class="john-title">
                <h6 class="mb-0 fs-4 fw-semibold">Mathew</h6>
                <span class="fs-2 text-dark">Designer</span>
              </div>
              <button class="border-0 bg-transparent text-primary ms-auto" tabindex="0" type="button" aria-label="logout" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="logout">
                <i class="ti ti-power fs-6"></i>
              </button>
            </div>
          </div>  
          <!-- End Sidebar navigation -->
        </div>
        <!-- End Sidebar scroll-->
      </aside>