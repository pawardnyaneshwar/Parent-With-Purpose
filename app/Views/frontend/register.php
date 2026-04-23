<?= $this->include('frontend/include/head'); ?>
<?= $this->include('frontend/include/navbar'); ?>

<?php $validation = session()->getFlashdata('validation'); ?>

<h2 class="text-[30px] font-[500] text-gray-900 text-center md:text-left mx-6 md:mx-20 my-6">
    Register
</h2>

<div class="bg-gray-100 flex items-center justify-center">
    <div class="w-full bg-white mx-4 md:mx-20 py-6 px-6 md:px-28 md:py-16 mt-1 mb-6 md:mb-8">

     <div id="formMessage" class="hidden mb-4 p-3 text-sm rounded"></div>

<form id="registerForm"
      method="post"
      action="<?= base_url('register-save'); ?>"
      class="space-y-5">

            <!-- ================= EMAIL ================= -->
            <!-- ================= NAME ================= -->
<div>
    <label class="block text-[16px] md:text-[17px] text-gray-900 mb-1">
        Name
    </label>
    <input
        type="text"
        name="name"
        value="<?= old('name'); ?>"
        class="w-full h-10 border border-gray-900 px-3 text-sm
               focus:outline-none focus:ring-1 focus:ring-gray-500"
    />

    <?php if ($validation && $validation->hasError('name')): ?>
        <p class="text-red-600 text-sm mt-1">
            <?= $validation->getError('name'); ?>
        </p>
    <?php endif; ?>
</div>

            <div>
                <label class="block text-[16px] md:text-[17px] text-gray-900 mb-1">
                    Email Address
                </label>
                <input
                    type="email"
                    name="email"
                    value="<?= old('email'); ?>"
                    class="w-full h-10 border border-gray-900 px-3 text-sm focus:outline-none focus:ring-1 focus:ring-gray-500"
                />

                <?php if ($validation && $validation->hasError('email')): ?>
                    <p class="text-red-600 text-sm mt-1">
                        <?= $validation->getError('email'); ?>
                    </p>
                <?php endif; ?>
            </div>

            <!-- ================= MOBILE ================= -->
            <div>
                <label class="block text-[16px] md:text-[17px] text-gray-900 mb-1">
                    Mobile Number
                </label>
                <input
                    type="text"
                    name="phone"
                    value="<?= old('phone'); ?>"
                    class="w-full h-10 border border-gray-900 px-3 text-sm focus:outline-none focus:ring-1 focus:ring-gray-500"
                />

               

                <?php if ($validation && $validation->hasError('phone')): ?>
                    <p class="text-red-600 text-sm mt-1">
                        <?= $validation->getError('phone'); ?>
                    </p>
                <?php endif; ?>
            </div>

            <!-- ================= PASSWORD ================= -->
            <div>
                <label class="block text-[16px] md:text-[17px] text-gray-900 mb-1">
                    Password
                </label>
                <input
                    id="passwordField"
                    type="password"
                    name="password"
                    class="w-full h-10 border border-gray-900 px-3 text-sm focus:outline-none focus:ring-1 focus:ring-gray-500"
                />

                <?php if ($validation && $validation->hasError('password')): ?>
                    <p class="text-red-600 text-sm mt-1">
                        <?= $validation->getError('password'); ?>
                    </p>
                <?php endif; ?>
            </div>

            <!-- ================= SHOW PASSWORD ================= -->
            <div class="flex items-center gap-2 mt-2 select-none">

                <input type="checkbox" id="showPasswordCheckbox" class="hidden">

                <div
                    id="showPasswordBox"
                    class="w-5 h-5 border border-black flex items-center justify-center cursor-pointer"
                >
                    <span id="showPasswordTick" class="text-[13px] hidden">✔</span>
                </div>

                <span class="text-[14px] md:text-[15px] font-[500] text-gray-800">
                    Show Password
                </span>
            </div>

            <!-- ================= SUBMIT ================= -->
            <div class="flex justify-center md:justify-start">
            <button
    id="registerBtn"
    type="submit"
    class="w-36 md:w-44 all-btn click-sound border border-black custom-shadow
           bg-[#FEE253] text-[16px] px-2 py-1.5 font-[400]
           hover:bg-yellow-500 flex items-center justify-center gap-2"
>
    <span id="btnText">Register</span>
    <span id="btnLoader" class="hidden animate-spin border-2 border-black border-t-transparent rounded-full w-4 h-4"></span>
</button>
            </div>

            <!-- ================= LOGIN LINK ================= -->
            <div class="pt-4">
                <a href="<?= base_url('authors-login'); ?>"
                   class="inline-flex click-sound items-center gap-2 cursor-pointer select-none">

                    <div class="w-6 h-5 bg-[#FD894F] border border-black arrow-shadow"></div>

                    <span class="text-[15px] font-[500] text-gray-800">
                        Log In
                    </span>
                </a>
            </div>

        </form>
    </div>
</div>

<!-- ================= SHOW PASSWORD SCRIPT ================= -->
<script>
document.addEventListener('DOMContentLoaded', function () {
    const checkbox = document.getElementById('showPasswordCheckbox');
    const password = document.getElementById('passwordField');
    const box = document.getElementById('showPasswordBox');
    const tick = document.getElementById('showPasswordTick');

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
});
</script>
<script>
document.addEventListener('DOMContentLoaded', function () {

    const form = document.getElementById('registerForm');
    const btn = document.getElementById('registerBtn');
    const btnText = document.getElementById('btnText');
    const btnLoader = document.getElementById('btnLoader');
    const msgBox = document.getElementById('formMessage');

    form.addEventListener('submit', function (e) {
        e.preventDefault();

        // Disable button + show loader
        btn.disabled = true;
        btn.classList.add('opacity-60', 'cursor-not-allowed');
        btnText.textContent = 'Please wait';
        btnLoader.classList.remove('hidden');

        msgBox.classList.add('hidden');
        msgBox.innerHTML = '';

        const formData = new FormData(form);

        fetch(form.action, {
            method: 'POST',
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(res => res.json())
        .then(data => {

            // Enable button
            btn.disabled = false;
            btn.classList.remove('opacity-60', 'cursor-not-allowed');
            btnText.textContent = 'Register';
            btnLoader.classList.add('hidden');

            msgBox.classList.remove('hidden');

            if (data.status === 1) {
                msgBox.className = 'mb-4 p-3 text-sm rounded bg-green-100 text-green-800';
                msgBox.innerHTML = data.msg;
                form.reset();
            } else {
                msgBox.className = 'mb-4 p-3 text-sm rounded bg-red-100 text-red-800';
                msgBox.innerHTML = data.msg;
            }
        })
        .catch(() => {
            btn.disabled = false;
            btnLoader.classList.add('hidden');
            btnText.textContent = 'Register';

            msgBox.className = 'mb-4 p-3 text-sm rounded bg-red-100 text-red-800';
            msgBox.innerHTML = 'Something went wrong. Please try again.';
            msgBox.classList.remove('hidden');
        });
    });
});
</script>


<?= $this->include('frontend/include/footer'); ?>
<?= $this->include('frontend/include/footerjs'); ?>
