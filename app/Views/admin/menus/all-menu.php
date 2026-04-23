<!DOCTYPE html>
<html lang="en">
  <head>
    <?= $this->include('admin/include/head.php'); ?>
  </head>
  <body>
    
    <!--  Body Wrapper -->
    <div class="page-wrapper" id="main-wrapper" data-theme="blue_theme" data-layout="vertical" data-sidebartype="full" data-sidebar-position="fixed" data-header-position="fixed">

      <!-- Sidebar Start -->
      <?= $this->include('admin/include/sidebar.php'); ?>
      <!-- Sidebar End -->

      <!--  Main wrapper -->
      <div class="body-wrapper">

        <!--  Header Start -->
        <?= $this->include('admin/include/header.php'); ?>
        <!--  Header End -->

        <div class="container-fluid">

          <div class="card bg-light-info shadow-none position-relative overflow-hidden">
            <div class="card-body px-4 py-3">
              <div class="row align-items-center">

                <div class="col-9">
                  <h4 class="fw-semibold mb-8">All Menus</h4>
                  <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                      <li class="breadcrumb-item">
                        <a class="text-muted" href="<?= base_url('admin/dashboard') ?>">Dashboard</a>
                      </li>
                      <li class="breadcrumb-item" aria-current="page">Menus</li>
                    </ol>
                  </nav>
                </div>

                <div class="col-3">
                  <div class="text-center">
                    <a href="<?= base_url('admin/add-menu') ?>" class="btn btn-primary">Add New</a>
                  </div>
                </div>

              </div>
            </div>
          </div>

          <div class="card">
            <div class="card-body">

              <?= $this->include('admin/include/flash.php'); ?>

              <div class="table-responsive m-t-40">
                <table id="config-table" class="table border display table-bordered no-wrap">

                  <thead>
                    <tr>
                      <th>Sr</th>
                      <th>Menu Name</th>
                      <th>Slug</th>
                 
                      <th>Status</th>
                      <th>Action</th>
                    </tr>
                  </thead>

                  <tbody>
                      <?php $sr=0; ?>
                    <?php foreach($alldata as $m): 
                    $sr++; ?>
                    
                    <tr>
                      <td><?= $sr ?></td>
                      <td><?= $m->menu_name ?></td>
                      <td><?= $m->slug ?></td>

                 


                      <td>
                        <?php
                          if($m->status == '1') {
                            echo '<span class="mb-1 badge bg-success">Active</span>';
                          } else {
                            echo '<span class="mb-1 badge bg-danger">Inactive</span>';
                          }
                        ?>
                      </td>

                      <td>
                        <a class="btn mb-1 btn-sm waves-effect waves-light btn-primary"
                           href="<?= base_url('admin/edit-menu/'.$m->id) ?>">
                          <i class="ti ti-pencil fs-4"></i>
                        </a>
                      </td>
                    </tr>
                    <?php endforeach; ?>
                  </tbody>

                </table>
              </div>

            </div>
          </div>

        </div>

      </div>
    </div>

    <!--  Mobilenavbar -->
    <?= $this->include('admin/include/mobnav.php'); ?>

    <!--  Import Js Files -->
    <?= $this->include('admin/include/footerjs.php'); ?>

  </body>
</html>
