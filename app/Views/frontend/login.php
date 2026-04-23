<?= $this->include('frontend/include/head'); ?>
<?= $this->include('frontend/include/navbar'); ?>

<h2 class="text-[30px] font-[500] text-gray-900 text-center lg:text-justify mx-8 lg:mx-20 my-4">
    Login
</h2>

<div class="bg-gray-100 flex items-center justify-center">
    <div class="w-full bg-white mx-4 md:mx-20 py-6 px-6 md:px-28 md:py-16 mt-1 mb-6 md:mb-8">

        <!-- MESSAGE -->
        <div id="loginMessage"
             class="hidden mb-4 p-3 text-sm rounded"></div>

        <form id="loginForm"
              method="post"
              action="<?= base_url('login-save'); ?>"
              class="space-y-5">

    <?= csrf_field(); ?>
            <!-- ================= EMAIL ================= -->
            <div>
                <label class="block text-[16px] md:text-[17px] text-gray-900 mb-1">
                    Email Address
                </label>
                <input
                    id="loginEmail"
                    type="email"
                    name="email"
                    class="w-full h-10 border border-gray-900 px-3 text-sm
                           focus:outline-none focus:ring-1 focus:ring-gray-500"
                />
                <p id="emailError" class="text-red-600 text-sm mt-1 hidden"></p>
            </div>

            <!-- ================= PASSWORD ================= -->
            <div>
                <label class="block text-[16px] md:text-[17px] text-gray-900 mb-1">
                    Password
                </label>
                <input
                    id="loginPasswordField"
                    type="password"
                    name="password"
                    class="w-full h-10 border border-gray-900 px-3 text-sm
                           focus:outline-none focus:ring-1 focus:ring-gray-500"
                />
                <p id="passwordError" class="text-red-600 text-sm mt-1 hidden"></p>
            </div>
            <!-- ================= SHOW PASSWORD ================= -->
       


            <!-- ================= REMEMBER & FORGOT ================= -->
            <div class="flex items-center justify-between text-sm">

                     <div class="flex items-center gap-2 mt-2 select-none">
            
                <!-- hidden real checkbox -->
                <input type="checkbox" id="loginShowPasswordCheckbox" class="hidden">
            
                <!-- clickable box -->
                <div
                    id="loginShowPasswordBox"
                    class="w-5 h-5 border border-black flex items-center justify-center cursor-pointer"
                >
                    <span
                        id="loginShowPasswordTick"
                        class="text-[13px] hidden"
                    >
                        ✔
                    </span>
                </div>
            
                <!-- label (not clickable) -->
                <span class="text-[14px] md:text-[15px] font-[500] text-gray-800">
                    Show Password
                </span>
            </div>
                <a href="javascript:void(0)" id="forgotLink"

                   class="text-gray-900 text-[14px] md:text-[15px]
                          font-[500] hover:underline">
                    Forgot password?
                </a>
            </div>

            <!-- ================= REGISTER LINK ================= -->
            <p class="text-[14px] md:text-[15px] font-[500]">
                Don’t have account?
                <a href="<?= base_url('register'); ?>"
                   class="text-blue-600 hover:underline">
                    Register
                </a>
            </p>

            <!-- ================= LOGIN BUTTON ================= -->
            <div class="flex justify-center md:justify-start">
                <button
                    id="loginBtn"
                    type="submit"
                    class="w-36 md:w-44 all-btn click-sound
                           border border-black custom-shadow
                           bg-[#FEE253] text-[16px]
                           px-2 py-1.5 font-[400]
                           hover:bg-yellow-500
                           flex items-center justify-center gap-2"
                >
                    <span id="loginBtnText">Log In</span>
                    <span id="loginLoader"
                          class="hidden animate-spin border-2 border-black
                                 border-t-transparent rounded-full w-4 h-4">
                    </span>
                </button>
            </div>

        </form>
        
        <!-- ================= FORGOT PASSWORD SECTION ================= -->
<div id="forgotBox" class="hidden mt-6 space-y-4">

    <h3 class="text-[20px] font-[500] text-gray-900">
        Reset Password
    </h3>

    <div id="forgotMsg" class="hidden p-3 text-sm rounded"></div>

    <!-- EMAIL -->
    <input
        id="fpEmail"
        type="email"
        placeholder="Enter your email"
        class="w-full h-10 border border-gray-900 px-3 text-sm"
    />

    <!-- OTP -->
    <input
        id="fpOtp"
        type="text"
        placeholder="Enter OTP"
        class="hidden w-full h-10 border border-gray-900 px-3 text-sm"
    />

    <!-- NEW PASSWORD -->
    <input
        id="fpPassword"
        type="password"
        placeholder="Enter new password"
        class="hidden w-full h-10 border border-gray-900 px-3 text-sm"
    />
<!-- SHOW NEW PASSWORD -->
<div id="fpShowPasswordWrap" class="hidden flex items-center gap-2 mt-2 select-none">
    <input type="checkbox" id="fpShowPasswordCheckbox" class="hidden">

    <div
        id="fpShowPasswordBox"
        class="w-5 h-5 border border-black flex items-center justify-center cursor-pointer"
    >
        <span
            id="fpShowPasswordTick"
            class="text-[13px] hidden"
        >
            ✔
        </span>
    </div>

    <span class="text-[14px] md:text-[15px] font-[500] text-gray-800">
        Show Password
    </span>
</div>

    <!-- ACTION BUTTON -->
 <!-- ACTION BUTTON -->
<button
    id="fpBtn"
    class="w-full all-btn border border-black bg-[#FEE253] py-2
           flex items-center justify-center gap-2"
>
    <span id="fpBtnText">Send OTP</span>
    <span id="fpLoader"
          class="hidden animate-spin border-2 border-black
                 border-t-transparent rounded-full w-4 h-4">
    </span>
</button>


    <button
        id="fpBack"
        class="text-sm text-blue-600 hover:underline"
    >
        ← Back to login
    </button>
</div>

    </div>
</div>

<?= $this->include('frontend/include/footer'); ?>
<?= $this->include('frontend/include/footerjs'); ?>
<script>
document.addEventListener('DOMContentLoaded', function () {

    const checkbox = document.getElementById('loginShowPasswordCheckbox');
    const password = document.getElementById('loginPasswordField');
    const box = document.getElementById('loginShowPasswordBox');
    const tick = document.getElementById('loginShowPasswordTick');

    if (box) {
        box.addEventListener('click', function () {
            checkbox.checked = !checkbox.checked;

            if (checkbox.checked) {
                password.type = 'text';
                tick.classList.remove('hidden');
            } else {
                password.type = 'password';
                tick.classList.add('hidden');
            }
        });
    }
});
</script>

<!-- ================= LOGIN JS ================= -->
<script>
document.addEventListener('DOMContentLoaded', function () {

    const form = document.getElementById('loginForm');
    const btn = document.getElementById('loginBtn');
    const btnText = document.getElementById('loginBtnText');
    const loader = document.getElementById('loginLoader');
    const msgBox = document.getElementById('loginMessage');

    const emailInput = document.getElementById('loginEmail');
const passInput = document.getElementById('loginPasswordField');
    const emailErr = document.getElementById('emailError');
    const passErr = document.getElementById('passwordError');

   

    form.addEventListener('submit', function (e) {
        e.preventDefault();

        // Reset errors
        emailErr.classList.add('hidden');
        passErr.classList.add('hidden');
        msgBox.classList.add('hidden');

        btn.disabled = true;
        btnText.textContent = 'Please wait';
        loader.classList.remove('hidden');

       const formData = new FormData(form);
        
        // CSRF FIX
        const csrfField = document.querySelector('input[name="<?= csrf_token() ?>"]');
        formData.append(csrfField.name, csrfField.value);

        fetch(form.action, {
            method: 'POST',
            body: formData,
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(res => res.json())
        .then(data => {

            btn.disabled = false;
            btnText.textContent = 'Log In';
            loader.classList.add('hidden');

            if (data.status === 1) {

                msgBox.className =
                    'mb-4 p-3 text-sm rounded bg-green-100 text-green-800';
                msgBox.innerHTML = data.msg;
                msgBox.classList.remove('hidden');

            setTimeout(() => {
                if (data.redirect) {
                    // Open dashboard in new tab
                    window.open(data.redirect, '_blank');
            
                    // Reload current page to update navbar/session UI
            window.location.href = "<?= base_url('profile'); ?>";
                }
            }, 800);



            } else {

                // Field-wise errors
                if (data.errors) {
                    if (data.errors.email) {
                        emailErr.textContent = data.errors.email;
                        emailErr.classList.remove('hidden');
                    }
                    if (data.errors.password) {
                        passErr.textContent = data.errors.password;
                        passErr.classList.remove('hidden');
                    }
                } else {
                    msgBox.className =
                        'mb-4 p-3 text-sm rounded bg-red-100 text-red-800';
                    msgBox.innerHTML = data.msg;
                    msgBox.classList.remove('hidden');
                }

                // Auto-hide message
               // Auto-hide message ONLY if not rejected
                 // Auto-hide message ONLY if not rejected
            if (data.type !== 'rejected22') {
                setTimeout(() => {
                    msgBox.classList.add('hidden');
                }, 8000);
            }

            }
        })
        .catch(() => {
            btn.disabled = false;
            btnText.textContent = 'Log In';
            loader.classList.add('hidden');

            msgBox.className =
                'mb-4 p-3 text-sm rounded bg-red-100 text-red-800';
            msgBox.innerHTML = 'Something went wrong. Please try again.';
            msgBox.classList.remove('hidden');
        });
    });
});
</script>
<script>
document.addEventListener('DOMContentLoaded', function () {

    const loginForm = document.getElementById('loginForm');
    const forgotBox = document.getElementById('forgotBox');
    const forgotLink = document.getElementById('forgotLink');
    const backBtn = document.getElementById('fpBack');

    const fpBtn = document.getElementById('fpBtn');
    const fpBtnText = document.getElementById('fpBtnText');
    const fpLoader = document.getElementById('fpLoader');

    const msg = document.getElementById('forgotMsg');

    const email = document.getElementById('fpEmail');
    const otp = document.getElementById('fpOtp');
    const password = document.getElementById('fpPassword');

    let step = 1;

    // Show forgot password box
    forgotLink.onclick = () => {
        loginForm.classList.add('hidden');
        forgotBox.classList.remove('hidden');
    };

    // Back to login
   backBtn.onclick = () => {
        forgotBox.classList.add('hidden');
        loginForm.classList.remove('hidden');
    
        // Reset forgot password UI
        otp.classList.add('hidden');
        password.classList.add('hidden');
        document.getElementById('fpShowPasswordWrap').classList.add('hidden');
    
        document.getElementById('fpShowPasswordCheckbox').checked = false;
        document.getElementById('fpPassword').type = 'password';
        document.getElementById('fpShowPasswordTick').classList.add('hidden');
    
        fpBtn.classList.add('w-full');
        fpBtn.classList.remove('w-40', 'mx-auto');
        fpBtnText.textContent = 'Send OTP';
    
        step = 1;
    };


    fpBtn.onclick = () => {

        // Prevent multiple clicks
        if (fpBtn.disabled) return;

        msg.classList.add('hidden');

        let url = '';
        let data = new FormData();

        if (step === 1) {
            url = "<?= base_url('forgot-password'); ?>";
            data.append('email', email.value);
        }

        if (step === 2) {
            url = "<?= base_url('verify-otp'); ?>";
            data.append('email', email.value);
            data.append('otp', otp.value);
        }

        if (step === 3) {
            url = "<?= base_url('reset-password'); ?>";
            data.append('email', email.value);
            data.append('password', password.value);
        }

        // 🔒 Disable button + show loader
        fpBtn.disabled = true;
        fpBtnText.textContent = 'Please wait';
        fpLoader.classList.remove('hidden');

        fetch(url, {
            method: 'POST',
            body: data,
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(res => res.json())
        .then(res => {

            // Enable button
            fpBtn.disabled = false;
            fpLoader.classList.add('hidden');

            msg.classList.remove('hidden');
            msg.innerHTML = res.msg;

            if (!res.status) {
                msg.className = 'p-3 text-sm rounded bg-red-100 text-red-800';
                fpBtnText.textContent = step === 1 ? 'Send OTP' :
                                        step === 2 ? 'Verify OTP' :
                                        'Update Password';
                return;
            }

            msg.className = 'p-3 text-sm rounded bg-green-100 text-green-800';

            // STEP 1 → OTP SENT
            if (step === 1) {
                otp.classList.remove('hidden');
                fpBtnText.textContent = 'Verify OTP';
                step = 2;
            }

            // STEP 2 → OTP VERIFIED
            else if (step === 2) {
                password.classList.remove('hidden');
            
                // 🔥 SHOW "SHOW PASSWORD" TOGGLE
                document.getElementById('fpShowPasswordWrap').classList.remove('hidden');
            
                // Button style update
                fpBtn.classList.remove('w-full');
                fpBtn.classList.add('w-40', 'mx-auto');
            
                fpBtnText.textContent = 'Update Password';
                step = 3;
            }


            // STEP 3 → PASSWORD UPDATED
            else {
                fpBtnText.textContent = 'Done';
                setTimeout(() => location.reload(), 1500);
            }
        })
        .catch(() => {
            fpBtn.disabled = false;
            fpLoader.classList.add('hidden');
            fpBtnText.textContent = 'Try again';

            msg.className = 'p-3 text-sm rounded bg-red-100 text-red-800';
            msg.innerHTML = 'Something went wrong. Please try again.';
            msg.classList.remove('hidden');
        });
    };
});
</script>
<script>
document.addEventListener('DOMContentLoaded', function () {

    const checkbox = document.getElementById('fpShowPasswordCheckbox');
    const password = document.getElementById('fpPassword');
    const box = document.getElementById('fpShowPasswordBox');
    const tick = document.getElementById('fpShowPasswordTick');

    if (box) {
        box.addEventListener('click', function () {
            checkbox.checked = !checkbox.checked;

            if (checkbox.checked) {
                password.type = 'text';
                tick.classList.remove('hidden');
            } else {
                password.type = 'password';
                tick.classList.add('hidden');
            }
        });
    }
});
</script>

<script>
document.addEventListener('click', function (e) {
    if (e.target && e.target.id === 'requestApprovalBtn') {

        fetch("<?= base_url('request-author-approval'); ?>", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: JSON.stringify({
                email: e.target.dataset.email
            })
        })
        .then(res => res.json())
        .then(res => {
            const box = document.getElementById('loginMessage');
            box.className =
                'mb-4 p-3 text-sm rounded bg-green-100 text-green-800';
            box.innerHTML = res.msg;
            box.classList.remove('hidden');
        });
    }
});
</script>
