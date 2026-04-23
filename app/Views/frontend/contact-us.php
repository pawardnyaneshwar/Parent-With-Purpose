<?= $this->include('frontend/include/head'); ?>
<?= $this->include('frontend/include/navbar'); ?>


    <h2 class="text-[30px] font-[500] text-gray-900 text-center lg:text-justify mx-8 lg:mx-20 my-4">Contact Us</h2>


<section class="bg-white mx-auto py-12   px-4 md:px-12 2xl:px-12 pb-10 2xl:py-12 2xl:pb-10">
  <div class="2xl:max-w-screen-2xl mx-auto px-0 lg:px-4">
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 lg:gap-12 2xl:gap-14 items-start">

      <!-- LEFT CONTENT -->
<div class="space-y-10">

  <!-- EMAIL INFO -->
  <div class="flex items-start gap-5 lg:gap-12">
    <div class="w-12 h-12 min-w-[48px] flex items-center justify-center rounded-full bg-[#C0E8DF]">
      <img src="<?= base_url('public/front/images/contactus/hand.png'); ?>" alt="Email" class="w-6 h-5 object-contain">
    </div>

    <p class="text-[18px] font-[400] text-gray-800 leading-7">
      We love hearing from fellow parents! Whether you have a question,
      suggestion, feedback, or simply want to say hello, please reach out to us at
      <a href="mailto:info@parentwithpurpose.com" class="font-[600] text-blue-600 font-medium">
        info@parentwithpurpose.com
      </a>.
      <br><br>
      Interested in sharing your parenting experiences?
      <span class="font-medium text-gray-900 cursor-pointer">Click here</span> to join the conversation.
    </p>
  </div>

  <!-- BUSINESS INFO -->
  <div class="flex items-start gap-5 lg:gap-12">
    <div class="w-12 h-12 min-w-[48px] flex items-center justify-center rounded-full bg-[#C0E8DF]">
      <img src="<?= base_url('public/front/images/contactus/phone.png'); ?>" alt="Business" class="w-6 h-6 object-contain">
    </div>

    <p class="text-[18px] font-[400] text-gray-800 leading-7">
      If you wish to showcase your exciting product to the world or explore
      advertising and business partnership opportunities with us, please contact us at <br/>
      <a href="mailto:business@parentwithpurpose.com" class="font-[600] text-blue-600 font-medium">
        business@parentwithpurpose.com
      </a>.
    </p>
  </div>

  <!-- ADDRESS / PHONE -->
<!-- ADDRESS / PHONE + SOCIAL -->
<div class="flex items-start gap-5 lg:gap-12">
  
  <!-- ICON -->
  <div class="w-12 h-12 min-w-[48px] flex items-center justify-center rounded-full bg-[#EEE8FF]">
    <img src="<?= base_url('public/front/images/contactus/mail.png'); ?>" alt="Phone" class="w-6 h-6 object-contain">
  </div>

  <!-- TEXT + SOCIAL -->
  <div class="space-y-6">

    <p class="text-[18px] font-[400] text-gray-800 leading-7">
      For all queries on Summer Fun Factory & the KSP Mom Boss Course,
      you can reach us on <strong>9819368429</strong>.
      Or come say hi to us at A-5, Worli Seaside CHS, Narayan Pujari Nagar,
      Khan AG Khan Road, Worli, Mumbai-18.
    </p>

    <!-- SOCIAL INSIDE 3RD SECTION -->
    <div class="space-y-4">
      <p class="text-[18px] font-[400] text-gray-800 leading-7">
        You can also reach us at our social media handles:
      </p>

     <?php if (!empty($footerAdmin)): ?>
<div class="grid grid-cols-4 gap-2 max-w-max">

  <?php if (!empty($footerAdmin->facebook)): ?>
    <a href="<?= esc($footerAdmin->facebook) ?>" target="_blank">
      <img src="<?= base_url('public/icon/facebook.png') ?>"
           alt="Facebook"
           class="w-12 h-12 hover:scale-110 transition-transform">
    </a>
  <?php endif; ?>

  <?php if (!empty($footerAdmin->instagram)): ?>
    <a href="<?= esc($footerAdmin->instagram) ?>" target="_blank">
      <img src="<?= base_url('public/icon/insta.png') ?>"
           alt="Instagram"
           class="w-12 h-12 hover:scale-110 transition-transform">
    </a>
  <?php endif; ?>

  <?php if (!empty($footerAdmin->linkedin)): ?>
    <a href="<?= esc($footerAdmin->linkedin) ?>" target="_blank">
      <img src="<?= base_url('public/icon/link.png') ?>"
           alt="LinkedIn"
           class="w-12 h-12 hover:scale-110 transition-transform">
    </a>
  <?php endif; ?>

  <?php if (!empty($footerAdmin->whatsapp_number)): ?>
    <a href="https://wa.me/<?= esc($footerAdmin->whatsapp_number) ?>" target="_blank">
      <img src="<?= base_url('public/icon/what.png') ?>"
           alt="WhatsApp"
           class="w-12 h-12 hover:scale-110 transition-transform">
    </a>
  <?php endif; ?>

  <?php if (!empty($footerAdmin->youtube)): ?>
    <a href="<?= esc($footerAdmin->youtube) ?>" target="_blank">
      <img src="<?= base_url('public/icon/you.png') ?>"
           alt="YouTube"
           class="w-10 h-10 hover:scale-110 transition-transform">
    </a>
  <?php endif; ?>

  <?php if (!empty($footerAdmin->email)): ?>
    <a href="mailto:<?= esc($footerAdmin->email) ?>">
      <img src="<?= base_url('public/icon/email.png') ?>"
           alt="Email"
           class="w-10 h-10 hover:scale-110 transition-transform">
    </a>
  <?php endif; ?>

</div>
<?php endif; ?>


    </div>

  </div>
</div>


</div>

      <!-- RIGHT FORM -->
<div class="bg-[#FBF8F5] p-8">

   <?php if (session()->getFlashdata('success')): ?>
  <div id="successBox"
       class="relative mb-5 rounded border border-green-300 bg-green-50 p-4 text-green-800">

    <button type="button"
            onclick="document.getElementById('successBox').style.display='none'"
            class="absolute right-3 -top-2 text-green-600 hover:text-green-800 text-[40px]">
      &times;
    </button>

    <?= session()->getFlashdata('success') ?>
  </div>
<?php endif; ?>

<?php if (session()->getFlashdata('error')): ?>
  <div id="errorBox"
       class="relative mb-5 rounded border border-red-300 bg-red-50 p-4 text-red-700">

    <button type="button"
            onclick="document.getElementById('errorBox').style.display='none'"
            class="absolute right-3 -top-3 text-red-500 hover:text-red-700 text-[40px]">
      &times;
    </button>

    <div class="space-y-1 text-[15px] [&_ul]:list-none [&_ul]:pl-0">
      <?= session()->getFlashdata('error') ?>
    </div>
  </div>
<?php endif; ?>

  <form action="<?= base_url('contact/save'); ?>" method="post" class="space-y-6">

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
      <div>
        <label class="block text-[18px] font-[400] mb-2">First Name</label>
        <input type="text" name="first_name" value="<?= old('first_name') ?>" required
          class="w-full border px-3 py-2 focus:outline-none focus:ring-1 focus:ring-yellow-400">
      </div>

      <div>
        <label class="block text-[18px] font-[400] mb-2">Last Name</label>
        <input type="text" name="last_name" value="<?= old('last_name') ?>" required
          class="w-full border px-3 py-2 focus:outline-none focus:ring-1 focus:ring-yellow-400">
      </div>
    </div>

    <div>
      <label class="block text-[18px] font-[400] mb-2">Email</label>
      <input type="email" name="email" value="<?= old('email') ?>" required
        class="w-full border px-3 py-2 focus:outline-none focus:ring-1 focus:ring-yellow-400">
    </div>

    <div>
      <label class="block text-[18px] font-[400] mb-2">Phone</label>
      <input type="text" name="phone" value="<?= old('phone') ?>"
        class="w-full border px-3 py-2 focus:outline-none focus:ring-1 focus:ring-yellow-400">
    </div>

    <div>
      <label class="block text-[18px] font-[400] mb-2">Message</label>
      <textarea name="message" rows="4"
        class="w-full border px-3 py-2 focus:outline-none focus:ring-1 focus:ring-yellow-400"><?= old('message') ?></textarea>
    </div>

    <button type="submit"
        id="submitBtn"
        class="w-[30%] all-btn click-sound self-center send-btn mt-2
               bg-[#FEE253] text-black px-4 py-2 font-medium
               hover:bg-yellow-500 border border-black">
  Submit
</button>


  </form>
</div>

    </div>
  </div>
</section>
<script>
  const form = document.querySelector('form');
  const btn  = document.getElementById('submitBtn');

  form.addEventListener('submit', function () {
    btn.disabled = true;
    btn.innerText = 'Submitting...';
    btn.classList.add('opacity-60', 'cursor-not-allowed');
  });
</script>

<script>
  setTimeout(() => {
    const successBox = document.getElementById('successBox');
    const errorBox   = document.getElementById('errorBox');

    if (successBox) successBox.style.display = 'none';
    if (errorBox)   errorBox.style.display = 'none';
  }, 4000); 
</script>

<?= $this->include('frontend/include/footer'); ?>

<?= $this->include('frontend/include/footerjs'); ?>








</body>
</html>














