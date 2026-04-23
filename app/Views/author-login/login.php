<!DOCTYPE html>
<html lang="en">
  <head>
      <?php echo $this->include('author-login/include/head.php'); ?>
  </head>
  <body>
    <!-- Preloader -->
    <div class="preloader">
      <img src="<?php echo base_url('public/front/images/logo_1.png') ?>" alt="loader" class="lds-ripple img-fluid" />
    </div>
    <!-- Preloader -->
    <div class="preloader">
      <img src="<?php echo base_url('public/front/images/logo_1.png') ?>" alt="loader" class="lds-ripple img-fluid" />
    </div>
    <!--  Body Wrapper -->
    <div class="page-wrapper" id="main-wrapper" data-layout="vertical" data-sidebartype="full" data-sidebar-position="fixed" data-header-position="fixed">
      <div class="position-relative overflow-hidden radial-gradient min-vh-100 d-flex align-items-center justify-content-center">
        <div class="d-flex align-items-center justify-content-center w-100">
          <div class="row justify-content-center w-100">
            <div class="col-md-8 col-lg-6 col-xxl-3">
              <div class="card mb-0">
                <div class="card-body">
                      <div class="d-flex align-items-center justify-content-between px-4 gap-3 mb-2">
                  
                  <!-- HEADING (LEFT) -->
                  <h4 class="mb-0">Author Login</h4>
                
                  <!-- LOGO (RIGHT) -->
                  <a href="<?= base_url() ?>" class="logo-img">
                    <img src="<?= base_url('public/front/images/logo_1.png') ?>" width="90" alt="Logo">
                  </a>
                
                </div>
                  <hr>
                  
                  <form method="POST" id="loginForm" action="<?php echo base_url('author-login/send-login-otp') ?>">
                    <div class="mb-3">
                      <label for="phone" class="form-label">Phone</label>
                      <input type="number" class="form-control" id="phone" name="phone" required>
                    </div>
                    
                    <button type="submit" name="" id="log-btn1" class="btn btn-primary w-100 py-8 mb-4 rounded-2">Send OTP</button>
                  </form>
                  
                  <form  id="verifyForm" method="POST" action="<?php echo base_url('author-login/verify-login-otp') ?>" style="display:none">
        	            <div class="row">
        	                <div class="col-12 mt-3">
        	                    <input type="hidden" name="orderid" id="orderid" value="" required>
        	                    <input type="hidden" name="mo" id="mo" value="" required>
        	                    <div class="form-group">
        	                    <label for="phone" class="form-label">Enter OTP</label>
                                <input type="number" class="form-control" id="userotp" name="userotp" required>
                                </div>
        	                </div>
        	                <div class="col-12 mt-3">
        	                    <input type="submit" name="" id="log-btn" class="btn btn-primary w-100 py-8 mb-4 rounded-2" value="SIGN IN">
        	                </div>
        	            </div>
        	       </form>     
                	        
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    
    <!--  Import Js Files -->
    <?php echo $this->include('author-login/include/footerjs.php'); ?>
<script>
$('form#loginForm').submit(function(e){
    e.preventDefault();

    var form = $(this);
    let url = form.attr('action');

    $.ajax({
        url: url,
        type: "POST",
        dataType: "JSON",
        data: form.serialize(), // sends ONLY phone
        beforeSend: function(){
            $('#log-btn1').html('Processing...');
            $('#log-btn1').prop('disabled', true);
        },
        success: function(data){
            if (data.status == 1) {
                toastr.success(data.msg);

                // Hide login, show verify
                $('#loginForm').hide();
                $('#verifyForm').show();

                // 🔒 lock phone field so user can’t change it
                $('#phone').prop('readonly', true);

            } else {
                toastr.error(data.msg);
                $('#log-btn1').prop('disabled', false).html('SEND OTP');
            }
        },
        complete: function(){
            $('#log-btn1').html('SEND OTP');
        }
    });
});
</script>
<script>
$('form#verifyForm').submit(function(e){
    e.preventDefault();

    var form = $(this);
    let url = form.attr('action');

    $.ajax({
        url: url,
        type: "POST",
        dataType: "JSON",
        data: {
            otp: $('#userotp').val()   // ✅ ONLY OTP
        },
        beforeSend: function(){
            $('#log-btn').html('Processing...');
            $('#log-btn').prop('disabled', true);
        },
        success: function(data){
            if (data.status == 1) {
                toastr.success(data.msg);
                setTimeout(function () {
                    window.location.href = data.redirect;
                }, 500);
            } else {
                toastr.error(data.msg);
                $('#log-btn').prop('disabled', false).html('SIGN IN');
            }
        },
        complete: function(){
            $('#log-btn').html('SIGN IN');
        }
    });
});
</script>
<script>
document.addEventListener('click', function (e) {

    if (e.target && e.target.id === 'requestApprovalBtn') {

        const btn = e.target;
        const phone = btn.dataset.phone;

        // Prevent multiple clicks
        btn.disabled = true;
        btn.innerText = 'Requesting...';

        fetch("<?= base_url('request-author-login-reapproval'); ?>", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: JSON.stringify({
                phone: phone
            })
        })
        .then(res => res.json())
        .then(res => {
            const box = document.getElementById('loginMessage');

            if (res.status) {
                box.className =
                    'mb-4 p-3 text-sm rounded bg-green-100 text-green-800';
                box.innerHTML = res.msg;
                btn.innerText = 'Request Sent';
            } else {
                box.className =
                    'mb-4 p-3 text-sm rounded bg-red-100 text-red-800';
                box.innerHTML = res.msg;
                btn.disabled = false;
                btn.innerText = 'Request Re-Approval';
            }

            box.classList.remove('hidden');
        })
        .catch(() => {
            const box = document.getElementById('loginMessage');
            box.className =
                'mb-4 p-3 text-sm rounded bg-red-100 text-red-800';
            box.innerHTML = 'Something went wrong. Please try again.';
            box.classList.remove('hidden');

            btn.disabled = false;
            btn.innerText = 'Request Re-Approval';
        });
    }
});
</script>

  </body>
</html>