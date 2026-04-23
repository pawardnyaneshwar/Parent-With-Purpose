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
            <div class="card bg-light-info shadow-none position-relative overflow-hidden">
            <div class="card-body px-4 py-3">
              <div class="row align-items-center">
                <div class="col-9">
                  <h4 class="fw-semibold mb-8">Authors</h4>
                  <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                      <li class="breadcrumb-item"><a class="text-muted " href="<?php echo base_url('admin/dashboard') ?>">Dashboard</a></li>
                      <li class="breadcrumb-item" aria-current="page">Authors</li>
                    </ol>
                  </nav>
                </div>
                <div class="col-3">
                  <div class="text-center ">  
                    <!--<img src="<?php echo base_url('back/dist/images/breadcrumb/ChatBc.png') ?>" alt="" class="img-fluid mb-n4">-->
                    <a href="<?php echo base_url('admin/system/add-author') ?>" class="btn btn-primary">Add New</a>
                  </div>
                </div>
              </div>
            </div>
            </div>
          <div class="card">
                        <div class="card-body">
                            <?php echo $this->include('admin/include/flash.php'); ?>
                            <!--<div class=" m-t-40">-->
                            <div class="table-responsive m-t-40">
                              <table id="config-table" class="table border display table-bordered no-wrap">
    <thead>
        <tr>
            <th>No</th>
            <th>Profile</th>
            <th>Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Facebook</th>
            <th>Instagram</th>
            <th>LinkedIn</th>
            <th>Twitter</th>
            <th>YouTube</th>
            <th>Login Approval Status</th>
            <th>Status</th>
            <th>Action</th>
        </tr>
    </thead>

    <tbody>
        <?php
        $sr = 0;
        foreach($alldata as $ci)
        {
            $sr++;

            // Profile Image
            $s3Base = rtrim(getenv('AWS_S3_URL'), '/');

            $img = !empty($ci->profile_image)
                ? $s3Base . '/uploads/authors/' . $ci->profile_image
                : base_url('uploads/default/user.png');
            ?>
        <tr>
            <td><?php echo $sr ?></td>

            <!-- Profile Image -->
            <td>
                <img src="<?php echo $img ?>" width="45" height="45" style="border-radius:50%;object-fit:cover;">
            </td>

            <!-- Name -->
            <td><?php echo $ci->name ?></td>

            <!-- Email -->
            <td><?php echo $ci->email ?></td>

            <!-- Phone -->
            <td><?php echo $ci->phone ?></td>

            <!-- Facebook -->
            <td>
                <?php if(!empty($ci->facebook)) { ?>
                    <a href="<?php echo $ci->facebook ?>" target="_blank" class="text-primary">View</a>
                <?php } ?>
            </td>

            <!-- Instagram -->
            <td>
                <?php if(!empty($ci->instagram)) { ?>
                    <a href="<?php echo $ci->instagram ?>" target="_blank" class="text-primary">View</a>
                <?php } ?>
            </td>

            <td>
                <?php if(!empty($ci->linkedin)) { ?>
                    <a href="<?php echo $ci->linkedin ?>" target="_blank" class="text-primary">View</a>
                <?php } ?>
            </td>
             <td>
                <?php if(!empty($ci->twitter)) { ?>
                    <a href="<?php echo $ci->twitter ?>" target="_blank" class="text-primary">View</a>
                <?php } ?>
            </td>
            <!-- YouTube -->
            <td>
                <?php if (!empty($ci->youtube)) { ?>
                    <a href="<?php echo $ci->youtube ?>" target="_blank" class="text-primary">View</a>
                <?php } else { ?>
                    -
                <?php } ?>
            </td>
<!-- Approval Status -->
<td>
    <?php if ($ci->admin_approved == 0) { ?>
        <span class="badge bg-warning">Pending</span>
    <?php } elseif ($ci->admin_approved == 1) { ?>
        <span class="badge bg-success">Approved</span>
    <?php } else { ?>
        <span class="badge bg-danger">Rejected</span>
    <?php } ?>
</td>

            <!-- Status -->
            <td>
                <?php if($ci->status == 'Active') { ?>
                    <span class="badge bg-success">Active</span>
                <?php } else { ?>
                    <span class="badge bg-danger">Inactive</span>
                <?php } ?>
            </td>

            <!-- Edit Button -->
            <td>
                <a class="btn btn-sm btn-primary" href="<?php echo base_url('admin/system/edit-author/'.$ci->id) ?>">
                    <i class="ti ti-pencil fs-4"></i>
                </a>
            </td>
        </tr>
        <?php } ?>
    </tbody>
</table>

                            </div>
                        </div>
                    </div>
        </div>
      </div>
    </div>
    <!--Delete Modal-->
			<div id="deleteModal" class="modal fade" tabindex="-1" aria-labelledby="myModalLabel" aria-hidden="true">
            	<div class="modal-dialog">
            		<div class="modal-content">
            			<div class="modal-header">
            				<h5 class="modal-title" id="myModalLabel">Delete Bed Type</h5>
            				<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            			</div>
            			<div class="modal-body">
            			    <h5>Are you sure you want to delete this Bed Type?</h5>
            				<form method="POST" action="<?php echo base_url('admin/delete-bed-type') ?>" class="needs-validation" novalidate>
            				    <input type="hidden" name="deleteId" id="deleteId">
                                <div class="form-group text-center">
                                    <input type="submit" class="btn btn-primary" id="submit" name="submit" value="Yes">
                                    <button type="button" class="btn btn-danger" data-bs-dismiss="modal">No</button>
                                </div>
            				</form>
            				
            				
            			</div>
            		</div>
            	</div>
            </div>
            <!-- End Delete Modal -->
    <!--  Mobilenavbar -->
    <?php echo $this->include('admin/include/mobnav.php'); ?>
    <!--  Import Js Files -->
    <?php echo $this->include('admin/include/footerjs.php'); ?>
    <script>
        function openDeleteModal(id)
    {
        var deleteId=document.getElementById('deleteId');
        deleteId.value=id;
        $('#deleteModal').modal('show');
    }
    </script>
  </body>
</html>