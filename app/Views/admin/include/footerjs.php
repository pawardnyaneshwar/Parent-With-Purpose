<script src="<?php echo base_url('back/dist/libs/jquery/dist/jquery.min.js') ?>"></script>
<script src="<?php echo base_url('back/dist/libs/simplebar/dist/simplebar.min.js') ?>"></script>
<script src="<?php echo base_url('back/dist/libs/bootstrap/dist/js/bootstrap.bundle.min.js') ?>"></script>
<!--  core files -->
<script src="<?php echo base_url('back/dist/js/app.min.js') ?>"></script>
<script src="<?php echo base_url('back/dist/js/app.init.js') ?>"></script>
<script src="<?php echo base_url('back/dist/js/app-style-switcher.js') ?>"></script>
<script src="<?php echo base_url('back/dist/js/sidebarmenu.js') ?>"></script>
<script src="<?php echo base_url('back/dist/js/custom.js') ?>"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js" integrity="sha512-VEd+nq25CkR676O+pLBnDW09R7VQX9Mdiij052gVCp5yVH3jGtH70Ho/UUv4mJDsEdTvqRCFZg0NKGiojGnUCw==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script src="<?php echo base_url('back/dist/libs/owl.carousel/dist/owl.carousel.min.js') ?>"></script>
<script src="<?php echo base_url('back/dist/libs/apexcharts/dist/apexcharts.min.js') ?>"></script>
    
<!-- Include DataTables CSS and JS from CDN -->
    <script src="<?php echo base_url('back/dist/libs/datatables.net/js/jquery.dataTables.min.js') ?>"></script>
  <script src="<?php echo base_url('back/dist/js/datatable/datatable-basic.init.js') ?>"></script>
    <script src="<?php echo base_url('back/dist/libs/select2/dist/js/select2.full.min.js') ?>" type="application/javascript"></script>
      <script src="<?php echo base_url('back/dist/libs/select2/dist/js/select2.min.js') ?>" type="application/javascript"></script>
      <script src="<?php echo base_url('back/dist/js/forms/select2.init.js') ?>" type="application/javascript"></script>
      <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
$(document).ready(function () {
    $('.select-search').select2({
        placeholder: "Select Category",
        allowClear: true,
        width: '100%'
    });
     $(document).on('submit', 'form.loading-form', function() {
            var btn = $(this).find('button[type="submit"]');
            btn.prop('disabled', true);
            btn.html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Saving...');
        });
});

</script>
    <script>
    
    // Initialize DataTable
    $(document).ready(function() {
        $('#config-table').DataTable();
    });
</script>
