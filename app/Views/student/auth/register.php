<?= $this->include('frontend/include/head'); ?>
<?= $this->include('frontend/include/navbar'); ?>

<h2 class="text-[30px] font-[500] text-gray-900 text-center lg:text-justify mx-8 lg:mx-20 my-4">
    Student Register
</h2>

<div class="bg-gray-100 flex items-center justify-center">
    <div class="w-full bg-white mx-4 md:mx-20 py-6 px-6 md:px-28 md:py-16 mt-1 mb-6 md:mb-8">

        <div id="registerMessage" class="hidden mb-4 p-3 text-sm rounded"></div>

        <form id="studentRegisterForm" method="post" action="<?= base_url('student/register-save'); ?>" class="space-y-5">
            <?= csrf_field(); ?>
            <div>
                <label class="block text-[16px] md:text-[17px] text-gray-900 mb-1">Full Name</label>
                <input type="text" name="name" class="w-full h-10 border border-gray-900 px-3 text-sm focus:outline-none" required />
            </div>

            <div>
                <label class="block text-[16px] md:text-[17px] text-gray-900 mb-1">Email Address</label>
                <input type="email" name="email" class="w-full h-10 border border-gray-900 px-3 text-sm focus:outline-none" required />
            </div>

            <div>
                <label class="block text-[16px] md:text-[17px] text-gray-900 mb-1">Mobile Number</label>
                <input type="text" name="phone" class="w-full h-10 border border-gray-900 px-3 text-sm focus:outline-none" required />
            </div>

            <div>
                <label class="block text-[16px] md:text-[17px] text-gray-900 mb-1">Password</label>
                <input id="passwordField" type="password" name="password" class="w-full h-10 border border-gray-900 px-3 text-sm focus:outline-none" required />
            </div>

            <div class="flex items-center justify-between text-sm">
                <div class="flex items-center gap-2 select-none">
                    <input type="checkbox" id="showPasswordCheckbox" class="hidden">
                    <div id="showPasswordBox" class="w-5 h-5 border border-black flex items-center justify-center cursor-pointer">
                        <span id="showPasswordTick" class="text-[13px] hidden">✔</span>
                    </div>
                    <span class="text-[14px] md:text-[15px] font-[500] text-gray-800">Show Password</span>
                </div>
            </div>

            <p class="text-[14px] md:text-[15px] font-[500]">
                Already have an account? <a href="<?= base_url('login'); ?>" class="text-blue-600 hover:underline">Log in here</a>
            </p>


            <div class="flex justify-center md:justify-start">
                <button id="registerBtn" type="submit" class="w-36 md:w-44 border border-black bg-[#FEE253] px-2 py-1.5 font-[400] hover:bg-yellow-500 flex items-center justify-center gap-2">
                    <span id="registerBtnText">Register</span>
                    <span id="registerLoader" class="hidden animate-spin border-2 border-black border-t-transparent rounded-full w-4 h-4"></span>
                </button>
            </div>
        </form>
    </div>
</div>

<?= $this->include('frontend/include/footer'); ?>
<?= $this->include('frontend/include/footerjs'); ?>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const checkbox = document.getElementById('showPasswordCheckbox');
    const password = document.getElementById('passwordField');
    const box = document.getElementById('showPasswordBox');
    const tick = document.getElementById('showPasswordTick');

    box.addEventListener('click', () => {
        checkbox.checked = !checkbox.checked;
        password.type = checkbox.checked ? 'text' : 'password';
        tick.classList.toggle('hidden', !checkbox.checked);
    });

    const form = document.getElementById('studentRegisterForm');

    const btn = document.getElementById('registerBtn');
    const btnText = document.getElementById('registerBtnText');
    const loader = document.getElementById('registerLoader');
    const msgBox = document.getElementById('registerMessage');

    form.addEventListener('submit', function (e) {
        e.preventDefault();
        btn.disabled = true;
        btnText.textContent = 'Please wait';
        loader.classList.remove('hidden');
        msgBox.classList.add('hidden');

        fetch(form.action, {
            method: 'POST',
            body: new FormData(form),
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(res => res.json())
        .then(data => {
            btn.disabled = false;
            btnText.textContent = 'Register';
            loader.classList.add('hidden');
            msgBox.classList.remove('hidden');
            if (data.status === 1) {
                msgBox.className = 'mb-4 p-3 text-sm rounded bg-green-100 text-green-800';
                msgBox.innerHTML = data.msg;
                form.reset();
                setTimeout(() => window.location.href = '<?= base_url('login') ?>', 2000);
            } else {
                msgBox.className = 'mb-4 p-3 text-sm rounded bg-red-100 text-red-800';
                msgBox.innerHTML = data.msg;
            }
        });
    });
});
</script>
