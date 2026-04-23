<?= $this->include('frontend/include/head'); ?>
<?= $this->include('frontend/include/navbar'); ?>
<?php
    $s3Base     = rtrim(getenv('AWS_S3_URL'), '/');
?>
<h2 class="text-[30px] font-[500] text-gray-900 text-center lg:text-justify mx-8 lg:mx-20 my-4">
        My Profile
</h2>
<div class="bg-gray-100 flex items-center justify-center">
    <div class="w-full bg-white mx-4 md:mx-20 py-6 px-6 md:px-28 md:py-16 mt-1 mb-8">

        <!-- MESSAGE -->
        <div id="profileMessage" class="hidden mb-4 p-3 text-sm rounded"></div>

<form id="profileForm" enctype="multipart/form-data" class="space-y-6">
    <?= csrf_field(); ?>

    <!-- BASIC DETAILS (2 PER ROW) -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

        <!-- FULL NAME -->
        <div>
            <label class="block text-[16px] text-gray-900 mb-1">Full Name *</label>
            <input
                type="text"
                name="name"
                placeholder="Enter your full name"
                value="<?= esc($user->name) ?>"
                class="w-full h-10 border border-gray-900 px-3 text-sm focus:outline-none focus:ring-1 focus:ring-gray-500"
            />
        </div>

        <!-- EMAIL -->
        <div>
            <label class="block text-[16px] text-gray-900 mb-1">Email *</label>
            <input
                type="email"
                name="email"
                value="<?= esc($user->email) ?>"
                placeholder="Email address"
                class="w-full h-10 border border-gray-900 px-3 text-sm focus:outline-none focus:ring-1 focus:ring-gray-500"
            />

        </div>

        <!-- PHONE -->
        <div>
            <label class="block text-[16px] text-gray-900 mb-1">Phone *</label>
            <input
                type="text"
                name="phone"
                placeholder="Enter phone number"
                value="<?= esc($user->phone) ?>"
                class="w-full h-10 border border-gray-900 px-3 text-sm focus:outline-none focus:ring-1 focus:ring-gray-500"
            />
        </div>

        <div>
            <label class="block text-[16px] text-gray-900 mb-1">LinkedIn</label>
            <input
                name="linkedin"
                placeholder="https://linkedin.com/in/username"
                value="<?= esc($user->linkedin) ?>"
                class="profile-input"
            />
        </div>

        <div>
            <label class="block text-[16px] text-gray-900 mb-1">Twitter</label>
            <input
                name="twitter"
                placeholder="https://twitter.com/username"
                value="<?= esc($user->twitter) ?>"
                class="profile-input"
            />
        </div>

        <div>
            <label class="block text-[16px] text-gray-900 mb-1">Facebook</label>
            <input
                name="facebook"
                placeholder="https://facebook.com/username"
                value="<?= esc($user->facebook) ?>"
                class="profile-input"
            />
        </div>

        <div>
            <label class="block text-[16px] text-gray-900 mb-1">Instagram</label>
            <input
                name="instagram"
                placeholder="https://instagram.com/username"
                value="<?= esc($user->instagram) ?>"
                class="profile-input"
            />
        </div>

        <!-- YOUTUBE FULL WIDTH -->
        <div >
            <label class="block text-[16px] text-gray-900 mb-1">YouTube</label>
            <input
                name="youtube"
                placeholder="https://youtube.com/@channelname"
                value="<?= esc($user->youtube) ?>"
                class="profile-input"
            />
        </div>

    </div>

    <!-- PROFILE IMAGE (SEPARATE ROW) -->
<!-- PROFILE IMAGE (SEPARATE ROW) -->
        <div>
            <label class="block text-[16px] text-gray-900 mb-1">
                Profile Image
            </label>
        
            <input type="file" name="profile_image" class="p-1.5 text-sm">
        
            <?php if (!empty($user->profile_image)): ?>
                <div class="flex items-center gap-4 mt-3">
                   <span >  Current Image:</span>
        
                    <!-- VIEW TEXT BUTTON -->
                   <button
                        type="button"
                        onclick="openProfileModal('<?= $s3Base.'/uploads/authors/' . $user->profile_image ?>')"
                        class="text-blue-600 text-[18px] underline hover:text-black font-medium"
                    >
                        View
                    </button>

                </div>
            <?php endif; ?>
        </div>


    <!-- BIOGRAPHY (LAST FIELD – FULL WIDTH) -->
    <div>
        <label class="block text-[16px] text-gray-900 mb-1">
            Biography
        </label>
        <textarea
            name="biography"
            rows="6"
            placeholder="Write a short biography about yourself..."
            class="w-full border border-gray-900 px-3 py-2 text-sm focus:outline-none focus:ring-1 focus:ring-gray-500"
        ><?= esc($user->biography) ?></textarea>
    </div>

    <!-- SAVE BUTTON -->
    <div class="flex justify-center md:justify-start pt-6">
        <button
            type="submit"
            class="w-36 md:w-44 all-btn click-sound border border-black custom-shadow
                   bg-[#FEE253] text-[16px] px-2 py-1.5 font-[400] hover:bg-yellow-500"
        >
            Save Changes
        </button>
    </div>

</form>
    </div>
</div>
<!-- PROFILE IMAGE MODAL -->
<div id="profileImageModal"
     class="fixed inset-0 bg-black/70 hidden items-center justify-center z-50">

    <div class="relative bg-white rounded-xl shadow-2xl p-4 max-w-lg w-full mx-4 animate-scale">
        
        <!-- CLOSE -->
        <button onclick="closeProfileModal()"
                class="absolute top-2 right-3 text-4xl text-gray-600 hover:text-black">
            &times;
        </button>

        <img id="profileModalImage"
             src=""
             class="w-full h-auto rounded-lg object-contain">
    </div>
</div>


<?= $this->include('frontend/include/footer'); ?>
<?= $this->include('frontend/include/footerjs'); ?>


<!-- ================= PROFILE UPDATE JS ================= -->
<script>
document.getElementById('profileForm').addEventListener('submit', function(e){
    e.preventDefault();

    const msg = document.getElementById('profileMessage');
    const formData = new FormData(this);

    fetch("<?= base_url('profile-update'); ?>", {
        method: 'POST',
        body: formData,
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
    })
    .then(res => res.json())
    .then(res => {
        msg.classList.remove('hidden');
        msg.className = res.status
            ? 'mb-4 p-3 text-sm rounded bg-green-100 text-green-800'
            : 'mb-4 p-3 text-sm rounded bg-red-100 text-red-800';
        msg.innerHTML = res.msg;
    })
    .catch(() => {
        msg.classList.remove('hidden');
        msg.className = 'mb-4 p-3 text-sm rounded bg-red-100 text-red-800';
        msg.innerHTML = 'Something went wrong. Please try again.';
    });
});
</script>
<script>
function openProfileModal(imgSrc) {
    const modal = document.getElementById('profileImageModal');
    const img   = document.getElementById('profileModalImage');

    img.src = imgSrc;
    modal.classList.remove('hidden');
    modal.classList.add('flex');
}

function closeProfileModal() {
    const modal = document.getElementById('profileImageModal');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
}
</script>

<style>
.profile-input{
    width:100%;
    height:40px;
    border:1px solid #111;
    padding:0 12px;
    font-size:14px;
}
</style>