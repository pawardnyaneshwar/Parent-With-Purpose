<aside class="left-sidebar">
        <!-- Sidebar scroll-->
        <div>
          <div class="brand-logo d-flex align-items-center justify-content-center justify-content-between">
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
                <a class="sidebar-link" href="<?php echo base_url('admin/dashboard') ?>" aria-expanded="false">
                  <span>
                    <i class="ti ti-aperture"></i>
                  </span>
                  <span class="hide-menu">Dashboard</span>
                </a>
              </li>
               
             <li class="sidebar-item">
                <a class="sidebar-link" href="<?php echo base_url(' admin/menus') ?>" aria-expanded="false">
                  <span>
                    <i class="ti ti-building-cottage"></i>
                  </span>
                  <span class="hide-menu">Menu Management</span>
                </a>
              </li>
              
              <li class="sidebar-item">
                <a class="sidebar-link has-arrow" href="javascript:void()" aria-expanded="false">
                  <span class="d-flex">
                    <i class="ti ti-layout"></i>
                  </span>
                  <span class="hide-menu">Category Master</span>
                </a>
                <ul aria-expanded="false" class="collapse first-level">
                  <li class="sidebar-item">
                    <a href="<?php echo base_url('admin/categories') ?>" class="sidebar-link">
                      <div class="round-16 d-flex align-items-center justify-content-center">
                        <i class="ti ti-circle"></i>
                      </div>
                      <span class="hide-menu">Category</span>
                    </a>
                  </li>
                    <li class="sidebar-item">
                    <a href="<?php echo base_url('admin/subcategories') ?>" class="sidebar-link">
                      <div class="round-16 d-flex align-items-center justify-content-center">
                        <i class="ti ti-circle"></i>
                      </div>
                      <span class="hide-menu">Sub-Category</span>
                    </a>
                  </li>
                </ul>
              </li>
              <li class="sidebar-item">
                <a class="sidebar-link" href="<?php echo base_url(' admin/blogs') ?>" aria-expanded="false">
                  <span>
                    <i class="ti ti-article"></i>
                  </span>
                  <span class="hide-menu">Blog Management</span>
                </a>
              </li>
             <li class="sidebar-item">
                <a class="sidebar-link d-flex align-items-center justify-content-between"
                   href="<?= base_url('admin/blog-approvals') ?>">
            
                    <span class="d-flex align-items-center gap-2">
                        <i class="ti ti-article"></i>
                        <span class="hide-menu">Blog Approvals</span>
                    </span>
            
                    <?php if (isset($pendingBlogCount)): ?>
                        <span class="badge bg-danger rounded-pill">
                            <?= $pendingBlogCount ?>
                        </span>
                    <?php endif; ?>
            
                </a>
            </li>
                <li class="sidebar-item">
                    <a class="sidebar-link d-flex align-items-center justify-content-between"
                       href="<?= base_url('admin/login-approval') ?>">
                
                        <span class="d-flex align-items-center gap-2">
                            <i class="ti ti-user-check"></i>
                            <span class="hide-menu">A.Login Approvals</span>
                        </span>
                
                        <?php if (isset($pendingAuthorCount) && $pendingAuthorCount > 0): ?>
                            <span class="badge bg-danger rounded-pill">
                                <?= $pendingAuthorCount ?>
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
              
           
              
                 <li class="sidebar-item">
                <a class="sidebar-link has-arrow" href="javascript:void()" aria-expanded="false">
                  <span class="d-flex">
                    <i class="ti ti-shopping-cart"></i>
                  </span>
                  <span class="hide-menu">Shop Management</span>
                </a>
                <ul aria-expanded="false" class="collapse first-level">
                  <li class="sidebar-item">
                    <a href="<?php echo base_url('admin/product-categories') ?>" class="sidebar-link">
                      <div class="round-16 d-flex align-items-center justify-content-center">
                        <i class="ti ti-circle"></i>
                      </div>
                      <span class="hide-menu">Product Categories</span>
                    </a>
                  </li>
                  
                   <li class="sidebar-item">
                    <a href="<?php echo base_url('admin/products') ?>" class="sidebar-link">
                      <div class="round-16 d-flex align-items-center justify-content-center">
                        <i class="ti ti-circle"></i>
                      </div>
                      <span class="hide-menu">Products</span>
                    </a>
                  </li>
                    <li class="sidebar-item">
                    <a href="<?php echo base_url('admin/product-enquiries') ?>" class="sidebar-link">
                      <div class="round-16 d-flex align-items-center justify-content-center">
                        <i class="ti ti-circle"></i>
                      </div>
                      <span class="hide-menu">Products Enquiries</span>
                    </a>
                  </li>
                  <li class="sidebar-item">
                    <a href="<?php echo base_url('admin/kids-names') ?>" class="sidebar-link">
                      <div class="round-16 d-flex align-items-center justify-content-center">
                        <i class="ti ti-circle"></i>
                      </div>
                      <span class="hide-menu">Kids Names</span>
                    </a>
                  </li>
                </ul>
              </li>
              
              <!--<li class="sidebar-item">-->
              <!--  <a class="sidebar-link has-arrow" href="javascript:void()" aria-expanded="false">-->
              <!--    <span class="d-flex">-->
              <!--      <i class="ti ti-book"></i>-->
              <!--    </span>-->
              <!--    <span class="hide-menu">Course Management</span>-->
              <!--  </a>-->
              <!--  <ul aria-expanded="false" class="collapse first-level">-->
              <!--    <li class="sidebar-item">-->
              <!--      <a href="<?php echo base_url('admin/courses') ?>" class="sidebar-link">-->
              <!--        <div class="round-16 d-flex align-items-center justify-content-center">-->
              <!--          <i class="ti ti-circle"></i>-->
              <!--        </div>-->
              <!--        <span class="hide-menu">Create Course</span>-->
              <!--      </a>-->
              <!--    </li>-->
              <!--    <li class="sidebar-item">-->
              <!--      <a href="<?php echo base_url('admin/course-categories') ?>" class="sidebar-link">-->


              <!--        <div class="round-16 d-flex align-items-center justify-content-center">-->
              <!--          <i class="ti ti-circle"></i>-->
              <!--        </div>-->
              <!--        <span class="hide-menu">Course Category</span>-->
              <!--      </a>-->
              <!--    </li>-->
              <!--    <li class="sidebar-item">-->
              <!--      <a href="<?php echo base_url('admin/course-levels') ?>" class="sidebar-link">-->
              <!--        <div class="round-16 d-flex align-items-center justify-content-center">-->
              <!--          <i class="ti ti-circle"></i>-->
              <!--        </div>-->
              <!--        <span class="hide-menu">Course Level</span>-->
              <!--      </a>-->
              <!--    </li>-->

              <!--    <li class="sidebar-item">-->
              <!--      <a href="<?php echo base_url('admin/course-languages') ?>" class="sidebar-link">-->
              <!--        <div class="round-16 d-flex align-items-center justify-content-center">-->
              <!--          <i class="ti ti-circle"></i>-->
              <!--        </div>-->
              <!--        <span class="hide-menu">Course Language</span>-->
              <!--      </a>-->
              <!--    </li>-->
              <!--    <li class="sidebar-item">-->
              <!--      <a href="<?php echo base_url('admin/course-coupons') ?>" class="sidebar-link">-->
              <!--        <div class="round-16 d-flex align-items-center justify-content-center">-->
              <!--          <i class="ti ti-circle"></i>-->
              <!--        </div>-->
              <!--        <span class="hide-menu">Coupons</span>-->
              <!--      </a>-->
              <!--    </li>-->
              <!--  </ul>-->




              <!--</li>-->

              
              <li class="sidebar-item">
                <a class="sidebar-link" href="<?php echo base_url('admin/enquiries') ?>" aria-expanded="false">
                  <span>
                    <i class="ti ti-message"></i>
                  </span>
                  <span class="hide-menu">All Enquiries</span>
                </a>
              </li>
<li class="sidebar-item">
  <a class="sidebar-link has-arrow" href="javascript:void(0)" aria-expanded="false">
    <span class="d-flex">
      <i class="ti ti-help"></i>
    </span>
    <span class="hide-menu">Ask Questions</span>
  </a>

  <ul aria-expanded="false" class="collapse first-level">
    <!-- Parent Questions -->
    <li class="sidebar-item">
      <a href="<?php echo base_url('admin/ask-requests/parent') ?>" class="sidebar-link">
        <div class="round-16 d-flex align-items-center justify-content-center">
          <i class="ti ti-users"></i>
        </div>
        <span class="hide-menu">Questions from Parents</span>
      </a>
    </li>

    <!-- Kids Questions -->
    <li class="sidebar-item">
      <a href="<?php echo base_url('admin/ask-requests/child') ?>" class="sidebar-link">
        <div class="round-16 d-flex align-items-center justify-content-center">
          <i class="ti ti-baby-carriage"></i>
        </div>
        <span class="hide-menu">Questions from Kids</span>
      </a>
    </li>

    <!-- Featured Questions -->
    <li class="sidebar-item">
      <a href="<?php echo base_url('admin/featured-questions') ?>" class="sidebar-link">
        <div class="round-16 d-flex align-items-center justify-content-center">
          <i class="ti ti-star"></i>
        </div>
        <span class="hide-menu">Featured Questions</span>
      </a>
    </li>

  </ul>
</li>
              <li class="sidebar-item">
                <a class="sidebar-link has-arrow" href="javascript:void()" aria-expanded="false">
                  <span class="d-flex">
                    <i class="ti ti-accessible"></i>
                  </span>
                  <span class="hide-menu">System</span>
                </a>
                <ul aria-expanded="false" class="collapse first-level">
                  <li class="sidebar-item">
                    <a href="<?php echo base_url('admin/system/users') ?>" class="sidebar-link">
                      <div class="round-16 d-flex align-items-center justify-content-center">
                        <i class="ti ti-circle"></i>
                      </div>
                      <span class="hide-menu">Admin</span>
                    </a>
                  </li>
                    <li class="sidebar-item">
                    <a href="<?php echo base_url('admin/system/authors') ?>" class="sidebar-link">
                      <div class="round-16 d-flex align-items-center justify-content-center">
                        <i class="ti ti-circle"></i>
                      </div>
                      <span class="hide-menu">Authors</span>
                    </a>
                  </li>
                </ul>
              </li>
              
              <li class="sidebar-item mt-5 mb-5">
                  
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