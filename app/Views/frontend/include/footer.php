<!-- Tailwind CDN -->
<script src="https://cdn.tailwindcss.com"></script>
<section class="relative bg-white py-20 md:py-28 overflow-hidden" style="z-index:0;">
    <!-- Yellow bubbles (replace with your actual image paths) -->
    <img src="<?php echo base_url('public/images/bubble.png'); ?>" 
         alt="bubble" class="absolute -top-[2rem] -left-[1rem] md:-top-20 md:-left-4 w-28 sm:w-32 md:w-40 lg:w-60">

    <img src="<?php echo base_url('public/images/bubble.png'); ?>" 
         alt="bubble" class="absolute -top-8 -right-6 md:-top-16 md:-right-16 w-24 sm:w-28 md:w-36 lg:w-42">

    <img src="<?php echo base_url('public/images/bubble.png'); ?>" 
         alt="bubble" class="absolute -bottom-10 -right-2 md:-bottom-20 md:-right-4 w-32 sm:w-36 md:w-44 lg:w-60">

    <div class="container mx-auto px-4 text-center relative z-10">
        <h2 class="text-3xl md:text-[40px] font-[500] text-gray-900 mb-6 tracking-0">
            Sign up to our Newsletter
        </h2>
        <p class="text-[#828282] mb-6 md:mb-8 text-[17px] md:text-[18px] font-[400]">
            Stay up to date with the latest news, announcements and articles
        </p>
        <?php if (session()->getFlashdata('success1')): ?>
        <p id="flashMessage1"
           class="text-green-600 text-sm mb-4">
            <?= session()->getFlashdata('success1') ?>
        </p>
        <?php endif; ?>
        
        <?php if (session()->getFlashdata('error1')): ?>
            <p id="flashMessage"
               class="text-red-600 text-sm mb-4">
                <?= session()->getFlashdata('error1') ?>
            </p>
        <?php endif; ?>


        <form
            action="<?= base_url('newsletter/subscribe') ?>"
            method="post"
            class="flex flex-col sm:flex-row justify-center items-center max-w-lg mx-auto"
        >
            <input 
                type="email"
                name="email"
                placeholder="Enter your email"
                class="w-full sm:w-auto flex-grow px-2 py-2 md:px-4 md:py-4 mb-3 sm:mb-0
                       rounded-lg border border-gray-400 focus:outline-none
                       focus:ring-2 focus:ring-yellow-400 focus:border-transparent text-sm"
                required
            >
        
            <button 
                type="submit"
                class="all-btn click-sound bg-[#fee253] hover:bg-yellow-500
                       text-gray-900 text-[14px] font-[400]
                       px-5 py-3 md:px-6 md:py-4 rounded-lg sm:ml-4
                       transition-all duration-200"
            >
                Subscribe
            </button>
        </form>

    </div>
</section>

<section class="bg-[#f3f0ff] py-10 px-4">
  <div class="max-w-9xl mx-auto grid grid-cols-1 md:grid-cols-3 gap-10">

<!-- ===== Column 1: Best Books ===== -->
<div class="bg-white p-5 shadow-sm">
  <h2 class="text-[18px] font-[500] text-gray-500 mb-10">
    BOOKS RECCOMMENDARIONS FOR KIDS
  </h2>

  <?php if (!empty($footerBooksRecco)): ?>
    <div class="space-y-4">
      <?php foreach ($footerBooksRecco as $b): ?>
        <?php $img = blogThumb($b); ?>

        <a href="<?= base_url('blog/' . $b->slug) ?>"
           class="flex items-center gap-3 hover:opacity-90">

          <img src="<?= esc($img) ?>"
               alt="<?= esc($b->title) ?>"
               class="w-20 h-20 md:w-24 md:h-24 object-cover">

          <div>
            <h3 class="text-gray-800 font-[400] text-[16px] md:text-[17px] line-clamp-2">
              <?= esc($b->title) ?>
            </h3>
            <p class="text-gray-500 text-[13px] md:text-[14px] font-[500]">
              <?= date('d F Y', strtotime($b->created_at)) ?>
            </p>
          </div>
        </a>
      <?php endforeach; ?>
    </div>

  <?php else: ?>
    <div class="py-12 text-center text-gray-400 text-[15px] italic">
      No blogs found
    </div>
  <?php endif; ?>
</div>


<!-- ===== Column 2: Meal Plans ===== -->
<div class="bg-white p-5 shadow-sm">
  <h2 class="text-[18px] font-[500] text-gray-500 mb-10">
    MEAL PLAN
  </h2>

  <?php if (!empty($footerMealPlans)): ?>
    <div class="space-y-4">
      <?php foreach ($footerMealPlans as $b): ?>
        <?php $img = blogThumb($b); ?>

        <a href="<?= base_url('blog/' . $b->slug) ?>"
           class="flex items-center gap-3 hover:opacity-90">

          <img src="<?= esc($img) ?>"
               alt="<?= esc($b->title) ?>"
               class="w-20 h-20 md:w-24 md:h-24 object-cover">

          <div>
            <h3 class="text-gray-800 font-[400] text-[16px] md:text-[17px] line-clamp-2">
              <?= esc($b->title) ?>
            </h3>
            <p class="text-gray-500 text-[13px] md:text-[14px] font-[500]">
              <?= date('d F Y', strtotime($b->created_at)) ?>
            </p>
          </div>
        </a>
      <?php endforeach; ?>
    </div>

  <?php else: ?>
    <div class="py-12 text-center text-gray-400 text-[15px] italic">
      No blogs found
    </div>
  <?php endif; ?>
</div>



<!-- ===== Column 3: Instagram Profile (Full Feed via Elfsight) ===== -->
<!-- LightWidget -->

<div class="bg-white p-5 shadow-sm text-center">
  <h3 class="font-semibold text-gray-800 mb-3">PP Insta Widget</h3>
  <p class="text-gray-600 text-xs mb-2">
    Follow us and stay connected on Instagram!
  </p>

  <!-- INSTAGRAM FEED (ELFSIGHT) -->
  <div class="elfsight-app-e6aa0e92-484c-42b8-a658-f410dcee757a" data-elfsight-app-lazy></div>
</div>

<!-- Load Elfsight script ONCE per page (preferably before </body>) -->
<script src="https://elfsightcdn.com/platform.js" async></script>
  </div>


</section>
<footer id="footer11" class="bg-white border-t border-gray-300">
  <div class="max-w-7xl mx-auto py-10 px-4 grid md:grid-cols-4 gap-6 md:gap-8 relative items-start">

    <!-- Column 1: Logo -->
    <div class="flex justify-start md:justify-start items-center">
      <img src="<?= base_url('public/front/images/logo1.png'); ?>" alt="Parent Purpose Logo" class="h-20 w-auto" />
    </div>

    <!-- Column 2: Contact Form -->
    <div class="md:col-span-1">
      <p class="text-[23px] font-medium leading-tight mb-4 text-center md:text-left">
        We’re here to help you every step of the way!
      </p>
       <?php if (session()->getFlashdata('footer_success')): ?>
          <div id="footerSuccessBox"
               class="relative mb-3 rounded border border-green-300 bg-green-50 p-3 text-green-800 text-sm">
            <button type="button"
                    onclick="this.parentElement.style.display='none'"
                    class="absolute right-0 -top-3 text-green-600 text-4xl">
              &times;
            </button>
            <?= session()->getFlashdata('footer_success') ?>
          </div>
        <?php endif; ?>
        
        <?php if (session()->getFlashdata('footer_error')): ?>
          <div id="footerErrorBox"
               class="relative mb-3 rounded border border-red-300 bg-red-50 p-3 text-red-700 text-sm">
            <button type="button"
                    onclick="this.parentElement.style.display='none'"
                    class="absolute right-0 -top-3 text-red-500 text-4xl">
              &times;
            </button>
            <div class="[&_ul]:list-none [&_ul]:pl-0">
              <?= session()->getFlashdata('footer_error') ?>
            </div>
          </div>
        <?php endif; ?>

<form id="footerContactForm"
      class="flex flex-col gap-3"
      method="post"
      action="<?= base_url('contact/save'); ?>">

  <?= csrf_field() ?>
  <input type="hidden" name="source" value="footer">

  <div class="flex flex-col sm:flex-row gap-3">
    <input type="text"
           name="footer_first_name"
           value="<?= old('footer_first_name') ?>"
           placeholder="First Name"
           required
           class="w-full sm:w-1/2 border border-gray-400 px-3 py-2 text-sm rounded">

    <input type="text"
           name="footer_last_name"
           value="<?= old('footer_last_name') ?>"
           placeholder="Last Name"
           required
           class="w-full sm:w-1/2 border border-gray-400 px-3 py-2 text-sm rounded">
  </div>

  <input type="email"
         name="footer_email"
         value="<?= old('footer_email') ?>"
         placeholder="Email"
         required
         class="w-full border border-gray-400 px-3 py-2 text-sm rounded">

  <input type="text"
         name="footer_phone"
         value="<?= old('footer_phone') ?>"
         placeholder="Mobile Number"
         required
         class="w-full border border-gray-400 px-3 py-2 text-sm rounded">

  <textarea name="footer_message"
            placeholder="Message"
            rows="3"
            
            class="w-full border border-gray-400 px-3 py-2 text-sm resize-none rounded"><?= old('footer_message') ?></textarea>

  <button type="submit"
          id="footerSubmitBtn"
          class="all-btn click-sound self-center mt-2 w-48 md:w-full
                 bg-[#FEE253] text-black px-4 py-2 font-medium border border-black rounded">
    Send Message
  </button>
</form>


    </div>

    <!-- Column 3: Menu -->
    <div class="text-sm space-y-2.5 ml-0 md:ml-28 text-center md:text-left">
      <ul class="space-y-2.5 mb-4">
        <li><a href="<?= base_url(); ?>" class="hover:underline">HOME</a></li>
        <li><a href="<?= base_url('about-us'); ?>" class="hover:underline">ABOUT US</a></li>
        <!--<li><a href="#" class="hover:underline">BLOGS</a></li>-->
            <li><a href="<?= base_url('contact-us'); ?>" class="hover:underline">CONTACT US</a></li>
        <li><a href="<?= base_url('shop'); ?>" class="hover:underline">SHOP NOW</a></li>
      </ul>
    </div>

    <!-- Column 4: Social Icons -->
  <?php if (!empty($footerAdmin)): ?>
<div class="text-sm space-y-4 text-center md:text-left">
  <div class="flex flex-wrap justify-center md:justify-start gap-4 mt-0 md:mt-4 md:mt-10">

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
        <img src="<?= base_url('public/icon/2.png') ?>"
             alt="YouTube"
             class="w-12 h-12 hover:scale-110 transition-transform">
      </a>
     <?php endif; ?>

    <?php if (!empty($footerAdmin->email)): ?>
      <a href="mailto:<?= esc($footerAdmin->email) ?>">
        <img src="<?= base_url('public/icon/1.png') ?>"
             alt="Email"
             class="w-12 h-12 hover:scale-110 transition-transform">
      </a>
    <?php endif; ?>

  </div>
</div>
<?php endif; ?>


    <!-- Address -->
    <div class="md:absolute md:right-0 md:bottom-14 text-sm w-full md:w-[40%] mt-0 md:mt-6 md:mt-0 text-center md:text-left">
      <p class="font-semibold mb-1">ADDRESS:</p>
      <p>Lokmat Bhavan, Jalna Road Aurangabad 431001<br>Maharashtra, India</p>
    </div>

  </div>

  <!-- Bottom Bar -->
  <div class="bg-black text-white text-center text-[14px] md:text-[16px] font-medium py-3">
    COPYRIGHT 2025 PARENT WITH PURPOSE
  </div>
</footer>

<!-- ======================== ASK MODAL SYSTEM ======================== -->
<style>
/* ===== Custom Scrollbar ===== */

/* width */
::-webkit-scrollbar {
  width: 6px;
}

/* Track */
::-webkit-scrollbar-track {
  background: #f1f1f1;
}

/* Handle */
::-webkit-scrollbar-thumb {
  background: #361655;
  border-radius: 10px;
}

/* Handle on hover */
::-webkit-scrollbar-thumb:hover {
  background: #4b1d73;
}
  /* ─── FLOATING WIDGET BUTTON ─── */
  .ask-widget-wrap {
    position: fixed;
     bottom: 5%;
    right: 2%;
    z-index: 99998;
    display: flex; align-items: center; gap: 10px;
  }

.ask-widget-label {
    background: #fff;
    color: #000000;
    padding: 8px 16px;
    border-radius: 20px;
    font-size: 15px;
    font-weight: 500;
    box-shadow: 0 1px 3px rgb(6 4 4 / 50%);
    white-space: nowrap;
    animation: askLabelPulse 2s ease-in-out infinite;
    cursor: pointer;
}
  @keyframes askLabelPulse {
    0%, 100% { transform: scale(1); }
    50% { transform: scale(1.05); }
  }

  .ask-widget-btn img {
    width: 60px; height: 60px;
    border-radius: 50%;
    border: none; cursor: pointer;
    display: flex; align-items: center; justify-content: center;
    box-shadow: 0 4px 20px rgba(54,22,85,0.4);
    transition: transform .3s, box-shadow .3s;
    overflow: hidden;
  }
  .ask-widget-btn:hover {
    transform: scale(1.1);
  }
  .ask-widget-btn img {
 border-radius: 50%;
  }
  .ask-widget-btn svg {
    width: 28px; height: 28px;
  }

  /* ─── CHAT POPUP (Bottom-right, NOT fullscreen) ─── */
  .ask-chat-popup {
    position: fixed;
    bottom: 96px; right: 20px;
    z-index: 99999;
    width: 380px; max-width: calc(100vw - 40px);
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 12px 48px rgba(0,0,0,0.25);
    display: none;
    flex-direction: column;
    animation: askPopUp .3s ease;
    max-height: calc(100vh - 130px);
  }
  .ask-chat-popup.active { display: flex; }

  @keyframes askPopUp {
    from { opacity:0; transform: translateY(20px) scale(0.95); }
    to   { opacity:1; transform: translateY(0) scale(1); }
  }

  /* ─── HEADER ─── */
  .ask-chat-header {
    background: #361655;
    color: #fff;
    padding: 16px 18px;
    display: flex; align-items: center; gap: 12px;
    position: relative;
  }
  .ask-chat-header-avatar {
    width: 42px; height: 42px;
    border-radius: 50%;
    background: #FEE253;
    display: flex; align-items: center; justify-content: center;
    font-size: 20px; flex-shrink: 0;
  }
  .ask-chat-header-info h4 {
    margin: 0; font-size: 16px; font-weight: 600;
  }
  .ask-chat-header-info p {
    margin: 3px 0 0; font-size: 12px; opacity: 0.8;
  }
  .ask-chat-header-info p span {
    display: inline-block;
    width: 7px; height: 7px;
    background: #22c55e;
    border-radius: 50%;
    width: 44px; height: 44px;
    border-radius: 50%;
    background: #FEE253;
    display: flex; align-items: center; justify-content: center;
    font-size: 22px; flex-shrink: 0;
  }
  .ask-chat-header-title { flex: 1; }
  .ask-chat-header-title h4 { margin: 0; font-size: 16px; font-weight: 600; color: #fff; }
  .ask-chat-header-title p { margin: 2px 0 0; font-size: 12px; opacity: 0.85; display: flex; align-items: center; gap: 5px; }
  .ask-chat-header-title .status-dot { width: 8px; height: 8px; background: #22c55e; border-radius: 50%; }

  .ask-chat-close {
    background: rgba(255,255,255,0.2);
    border: none; color: #fff;
    width: 32px; height: 32px; border-radius: 50%;
    cursor: pointer; display: flex; align-items: center; justify-content: center;
    font-size: 25px; transition: background .2s;
  }
  .ask-chat-close:hover { background: rgba(255,255,255,0.35); }

  /* Body */
  .ask-chat-body {
    background: #fdfdfd;
    padding: 24px 20px;
    overflow-y: auto;
    flex: 1;
  }
  .ask-bubble {
    background: #f3f4f6;
    border-radius: 4px 16px 16px 16px;
    padding: 14px 18px;
    margin-bottom: 20px;
    font-size: 14px; line-height: 1.6;
    color: #1f2937;
    max-width: 85%;
    box-shadow: 0 1px 2px rgba(0,0,0,0.05);
  }

  /* Option Buttons/Cards */
  .ask-option-btn {
    background: #fff;
    border: 1px solid #e5e7eb;
    border-radius: 12px;
    padding: 16px;
    margin-bottom: 12px;
    cursor: pointer;
    display: flex; align-items: center; gap: 14px;
    transition: all .2s;
    text-align: left; width: 100%;
  }
  .ask-option-btn:hover {
    border-color: #FEE253;
    background: #fffcea;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0,0,0,0.08);
  }
  .ask-option-btn .icon {
    width: 44px; height: 44px; border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    font-size: 22px; flex-shrink: 0;
  }

  /* Form Helpers */
  .ask-back-link {
    display: inline-flex; align-items: center; gap: 5px;
    color: rgba(255,255,255,0.8); font-size: 13px;
    cursor: pointer; transition: color .2s; margin-bottom: 0;
  }
  .ask-back-link:hover { color: #fff; }

  .ask-input {
    width: 100%; padding: 10px 14px;
    border: 1px solid #d1d5db; border-radius: 8px;
    font-size: 14px; margin-bottom: 12px;
    outline: none; transition: border-color .2s;
  }
  .ask-input:focus { border-color: #361655; }

  .ask-btn-submit {
    width: 100%; padding: 10px;
    background: #FEE253; color: #000;
    border: none; border-radius: 8px;
    font-weight: 600; cursor: pointer;
    transition: background .2s;
  }
  .ask-btn-submit:hover { background: #fdd835; }
  .ask-btn-submit:disabled { opacity: 0.6; cursor: not-allowed; }

  .ask-error-msg {
    color: #dc2626; font-size: 12px; text-align: center; margin-top: -6px; margin-bottom: 10px; display: none;
  }
   @media (max-width: 769px) {
  .ask-widget-wrap {
   
    right: 2%;
  }
   }
</style>

<!-- CHAT WIDGET TRIGGER -->
<div class="ask-widget-wrap" id="askWidgetWrap" onclick="toggleAskChat()">
  <div class="ask-widget-label">Ask Ruchira?</div>
  <button class="ask-widget-btn">
    <img src="<?php echo base_url('public/r1.jpeg'); ?>" alt="icon" class="avatar-img">
  </button>
</div>

<!-- CHAT POPUP 1: CHOOSER -->
<div id="askChooserModal" class="ask-chat-popup">
  <div class="ask-chat-header">
    <div class="ask-chat-header-avatar"><img src="<?php echo base_url('public/r1.jpeg'); ?>" alt="icon" class="avatar-img" style="
    border-radius: 50px;
"></div>
    <div class="ask-chat-header-title">
      <h4>Parent with Purpose</h4>
      <p><span class="status-dot"></span> Online - We're here to help</p>
    </div>
    <button class="ask-chat-close" onclick="toggleAskChat()">&times;</button>
  </div>
  
  <div class="ask-chat-body" id="askChooserDefault">
    <div class="ask-bubble">
     “No question is too small or too big.
Every family and every child deserves to be heard.”
    </div>
    
    <div class="ask-option-btn" onclick="openAskParent()">
      <div class="icon" style="background:#fef3c7;">👨‍👩‍👧</div>
      <div>
        <div style="font-weight:600; font-size:15px;">Ask as a Parent</div>
        <div style="font-size:12px; color:#6b7280;">Ask your parenting question</div>
      </div>
    </div>

    <div class="ask-option-btn" onclick="openAskChild()">
      <div class="icon" style="background:#dbeafe;">👶</div>
      <div>
        <div style="font-weight:600; font-size:15px;">Ask as a Child</div>
        <div style="font-size:12px; color:#6b7280;">Talk to us</div>
      </div>
    </div>
  </div>

  <!-- Success State -->
  <div class="ask-chat-body" id="askChooserSuccess" style="display:none; text-align:center;">
    <div style="width: 50px;height: 50px;border-radius:50%;background: #17c056;color:white;display:flex;align-items:center;justify-content:center;font-size:34px;margin:0 auto 15px;">✔</div>
    <h3 style="font-size:22px; margin-bottom:10px;">Thank You for Reaching Out!</h3>
    <p style="color:#6b7280; font-size:14px; margin-bottom:20px;">Your question has been successfully submitted. Ruchira will review it and provide guidance as soon as possible.</p>
    <button onclick="resetAskChooser()" class="ask-btn-submit" style="width:auto; padding:10px 25px;">Ask Another</button>
  </div>
</div>

<!-- CHAT POPUP 2: PARENT FORM -->
<div id="askParentModal" class="ask-chat-popup">
  <div class="ask-chat-header">
    <div class="ask-chat-header-title">
      <div class="ask-back-link" onclick="backToChooser('askParentModal')">← Back</div>
      <h4 style="margin-top:2px;">Ask as a Parent</h4>
    </div>
    <button class="ask-chat-close" onclick="toggleAskChat()">&times;</button>
  </div>
  
  <div class="ask-chat-body">
    <div class="ask-bubble">Parenting doubts, behaviour issues, discipline, screen time, emotional struggles.</div>
    
 <form id="askParentForm" onsubmit="submitAskForm(event, 'parent')">

<input class="ask-input" type="text" name="name" placeholder="Name *" required>
<p class="ask-field-error text-red-600 text-[11px] mt-[-10px] mb-2" data-field="name"></p>

<input class="ask-input" type="email" name="email" placeholder="Email *" required>
<p class="ask-field-error text-red-600 text-[11px] mt-[-10px] mb-2" data-field="email"></p>

<input class="ask-input" type="text" name="city" placeholder="City of Residence">
<p class="ask-field-error text-red-600 text-[11px] mt-[-10px] mb-2" data-field="city"></p>

<input class="ask-input" type="number" name="kids_count" placeholder="Number of Kids">
<p class="ask-field-error text-red-600 text-[11px] mt-[-10px] mb-2" data-field="kids_count"></p>

<input class="ask-input" type="text" name="kids_age" id="kidsAge" placeholder="Age of Kids (e.g. 5, 8, 9...)">
<p class="ask-field-error text-red-600 text-[11px] mt-[-10px] mb-2" data-field="kids_age"></p>
<textarea class="ask-input" name="challenge" rows="2"
placeholder="Current challenge in a sentence"></textarea>
<p class="ask-field-error text-red-600 text-[11px] mt-[-10px] mb-2" data-field="challenge"></p>

<textarea class="ask-input" name="question" rows="3"
placeholder="Your Question *" required></textarea>
<p class="ask-field-error text-red-600 text-[11px] mt-[-10px] mb-2" data-field="question"></p>

<p id="askParentError" class="ask-error-msg">
Please fill all required fields.
</p>

<button type="submit" class="ask-btn-submit flex items-center justify-center gap-2" id="askParentSubmitBtn">
<span class="btn-text">Submit Request</span>
<span class="btn-loader hidden">
<svg class="animate-spin h-5 w-5 text-black" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
<circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
<path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
</svg>
</span>
</button>

</form>
  </div>
</div>

<!-- CHAT POPUP 3: CHILD FORM -->
<div id="askChildModal" class="ask-chat-popup">
  <div class="ask-chat-header">
    <div class="ask-chat-header-title">
      <div class="ask-back-link" onclick="backToChooser('askChildModal')">← Back</div>
      <h4 style="margin-top:2px;">Ask as a Child</h4>
    </div>
    <button class="ask-chat-close" onclick="toggleAskChat()">&times;</button>
  </div>
  
  <div class="ask-chat-body">
    <div class="ask-bubble">Friendship problems, studies, body changes, fears, parents fighting, bullying.</div>
    
   <form id="askChildForm" onsubmit="submitAskForm(event, 'child')">

<input class="ask-input" type="text" name="name" placeholder="Name *" required>
<p class="ask-field-error text-red-600 text-[11px] mt-[-10px] mb-2" data-field="name"></p>

<input class="ask-input" type="email" name="email" placeholder="Email *" required>
<p class="ask-field-error text-red-600 text-[11px] mt-[-10px] mb-2" data-field="email"></p>

<input class="ask-input" type="number" name="age" placeholder="Age">
<p class="ask-field-error text-red-600 text-[11px] mt-[-10px] mb-2" data-field="age"></p>

<textarea class="ask-input" name="question" rows="3"
placeholder="Your Question *" required></textarea>
<p class="ask-field-error text-red-600 text-[11px] mt-[-10px] mb-2" data-field="question"></p>

<p id="askChildError" class="ask-error-msg">
Please fill all required fields.
</p>

<button type="submit" class="ask-btn-submit flex items-center justify-center gap-2" id="askChildSubmitBtn">
<span class="btn-text">Submit Request</span>
<span class="btn-loader hidden">
<svg class="animate-spin h-5 w-5 text-black" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
<circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
<path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
</svg>
</span>
</button>

</form>
  </div>
</div>
<!-- =================== END ASK MODAL SYSTEM =================== -->


<script src="https://cdn.lightwidget.com/widgets/lightwidget.js"></script>
<!-- LightWidget WIDGET --><script src="https://cdn.lightwidget.com/widgets/lightwidget.js"></script>
<script>
  // Auto-hide flash
  setTimeout(() => {
    document.getElementById('footerSuccessBox')?.remove();
    document.getElementById('footerErrorBox')?.remove();
  }, 5000);

  // Disable multiple submit
  const fForm = document.getElementById('footerContactForm');
  const fBtn  = document.getElementById('footerSubmitBtn');

  if (fForm && fBtn) {
    fForm.addEventListener('submit', () => {
      fBtn.disabled = true;
      fBtn.innerText = 'Sending...';
      fBtn.classList.add('opacity-60', 'cursor-not-allowed');
    });
  }
</script>

<script>
  setTimeout(() => {
    const msg = document.getElementById('flashMessage1');
    if (msg) {
      msg.style.transition = 'opacity 0.5s ease';
      msg.style.opacity = '0';
      setTimeout(() => msg.remove(), 500);
    }
  }, 8000); // ⏱ 5 seconds
</script>
