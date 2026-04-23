<?= $this->include('frontend/include/head'); ?>
<?= $this->include('frontend/include/navbar'); ?>


<section class="mx-5 md:mx-10 pb-10 md:pb-16 mt-4 md:mt-6 px-4 md:px-8 text-center font-dm-sans bg-white relative z-10">

    <h2 class="text-[30px] md:text-[40px] font-[500] text-black pt-6">Ask Ruchira</h2>
    <p class="pt-2 md:pt-0 text-[17px] md:text-[22px] text-[#000000] mb-8 md:mb-14 max-w-4xl mx-auto leading-relaxed">
        Ask Ruchira for thoughtful guidance and practical advice to help you navigate everyday parenting challenges with confidence.
    </p>

    <div class="grid md:grid-cols-2 gap-8 md:gap-12 justify-center max-w-4xl mx-auto">

        <!-- KID CARD -->
        <div id="kidCard"
            class="questionCard cursor-pointer hover:border-black bg-[#EEE8FF] px-8 py-8 md:py-14 rounded-none relative flex flex-col items-center justify-center min-h-auto md:min-h-[300px] border border-transparent transition-all">

            <h3 class="text-[22px] md:text-[30px] font-[400] text-black mb-5 text-center">A Kid is Having a<br>Question</h3>

            <button type="button" id="btnKidForm" class="all-btn click-sound custom-shadow bg-[#FEE253] border border-black hover:bg-yellow-400 text-black text-[14px] md:text-[15px] font-[400] px-8 py-2 md:py-2.5 transition-all duration-300 relative z-10 w-fit">
                Click here
            </button>

            <!-- Question marks decoration positioned bottom right -->
            <img src="<?= base_url('public/front/question.png') ?>" alt="Questions" class="absolute right-2 md:right-10 md:bottom-20 w-16 md:w-24 object-contain pointer-events-none">

        </div>


        <!-- PARENT CARD -->
        <div id="parentCard"
            class="questionCard cursor-pointer hover:border-black bg-[#EEE8FF] px-8 py-8 md:py-14 rounded-none relative flex flex-col items-center justify-center min-h-auto md:min-h-[300px] border border-transparent transition-all">

            <h3 class="text-[22px] md:text-[30px] font-[400] text-black mb-5 text-center">A Parent is Having a<br>Question</h3>

            <button type="button" id="btnParentForm" class="all-btn click-sound custom-shadow bg-[#FEE253] border border-black hover:bg-yellow-400 text-black text-[14px] md:text-[15px] font-[400] px-8 py-2 md:py-2.5 transition-all duration-300 relative z-10 w-fit">
                Click here
            </button>

            <!-- Question marks decoration positioned bottom right -->
            <img src="<?= base_url('public/front/question.png') ?>" alt="Questions" class="absolute right-2 md:right-10 md:bottom-20 w-16 md:w-24 object-contain pointer-events-none">

        </div>

    </div>

    <!-- FORM WRAPPER (Inside Ask Ruchira Section) -->
    <div class="max-w-[1200px] mx-auto bg-[#FDF9E8] py-10 md:py-14 px-8 md:px-16 rounded-none font-dm-sans mt-10 md:mt-20 relative w-full text-left">

    <div id="successMsg" class="hidden relative bg-green-50 border border-green-200 text-green-800 px-4 py-4 rounded-none mb-10 text-center shadow-sm">
        <button type="button" onclick="this.parentElement.classList.add('hidden')" class="absolute right-4 top-4 text-green-500 hover:text-green-700 text-3xl leading-none">&times;</button>
        <div class="flex flex-col items-center justify-center">
            <div class="w-14 h-14 bg-green-100 rounded-full flex items-center justify-center mb-4">
                <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
            </div>
            <h4 class="text-xl font-bold mb-2">Thank You for Reaching Out!</h4>
            <p class="text-green-700 mx-auto leading-relaxed">
                Your question has been successfully submitted. We appreciate you sharing your thoughts. Ruchira will review it and provide her guidance as soon as possible.
            </p>
        </div>
    </div>

    <!-- KID FORM (DEFAULT) -->
    <form id="kidForm">

        <h3 class="text-center text-[28px] md:text-[34px] font-[400] text-black mb-12">Kids Question Form</h3>

        <div class="grid md:grid-cols-2 gap-x-12 gap-y-3 md:gap-y-8">

            <div>

                <label class="block text-black font-[400] text-[15px] md:text-[17px] mb-2">First Name</label>
                <input type="text" name="name" class="block text-black font-[400] text-[15px] md:text-[17w-full bg-white border border-black rounded-none px-3 md:px-4 py-2 md:py-3 text-black focus:outline-none focus:ring-1 focus:ring-blackpx] mb-2">
                <p class="error text-red-500 text-sm mt-1"></p>
            </div>

            <div>
                <label class="block text-black font-[400] text-[15px] md:text-[17px] mb-2">Email</label>
                <input type="email" name="email" class="block text-black font-[400] text-[15px] md:text-[17w-full bg-white border border-black rounded-none px-3 md:px-4 py-2 md:py-3 text-black focus:outline-none focus:ring-1 focus:ring-blackpx] mb-2">
                <p class="error text-red-500 text-sm mt-1"></p>
            </div>

            <div>
                <label class="block text-black font-[400] text-[15px] md:text-[17px] mb-2">Age </label>
                <input type="text" name="age" class="block w-full bg-white border border-black rounded-none px-3 md:px-4 py-2 md:py-3 text-black focus:outline-none focus:ring-1 focus:ring-blackpx]">
                <p class="error text-red-500 text-sm mt-1 mb-2"></p>
            </div>

        </div>

        <div class="mt-8">
            <label class="block text-black font-[400] text-[15px] md:text-[17px] mb-2">Your Question for Ruchira</label>
            <textarea name="question" rows="3" class="block text-black font-[400] text-[15px] md:text-[17w-full bg-white border border-black rounded-none px-3 md:px-4 py-2 md:py-3 text-black focus:outline-none focus:ring-1 focus:ring-blackpx] mb-2"></textarea>
            <p class="error text-red-500 text-sm mt-1"></p>
        </div>

        <button type="submit" class="all-btn click-sound custom-shadow bg-[#FEE253] border border-black hover:bg-yellow-400 text-black text-[16px] font-[400] px-10 md:px-12 py-2 md:py-2.5 mt-6 md:mt-10 transition-all duration-300 relative z-10 w-fit flex items-center gap-2">
            <span class="btn-text">Submit</span>
            <span class="btn-loader hidden">
                <svg class="animate-spin h-5 w-5 text-black" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
            </span>
        </button>

    </form>


    <!-- PARENT FORM -->
    <form id="parentForm" class="hidden">

        <h3 class="text-center text-[28px] md:text-[34px] font-[400] text-black mb-12">Parent Question Form</h3>

        <div class="grid md:grid-cols-2 gap-x-12 gap-y-3 md:gap-y-8">

            <div>
                <label class="block text-black font-[400] text-[15px] md:text-[17px] mb-2">Name</label>
                <input type="text" name="name" class="block text-black font-[400] text-[15px] md:text-[17w-full bg-white border border-black rounded-none px-3 md:px-4 py-2 md:py-3 text-black focus:outline-none focus:ring-1 focus:ring-blackpx] mb-2">
                <p class="error text-red-500 text-sm mt-1"></p>
            </div>

            <div>
                <label class="block text-black font-[400] text-[15px] md:text-[17px] mb-2">Email</label>
                <input type="email" name="email" class="block text-black font-[400] text-[15px] md:text-[17w-full bg-white border border-black rounded-none px-3 md:px-4 py-2 md:py-3 text-black focus:outline-none focus:ring-1 focus:ring-blackpx] mb-2">
                <p class="error text-red-500 text-sm mt-1"></p>
            </div>

            <div>
                <label class="block text-black font-[400] text-[15px] md:text-[17px] mb-2">City</label>
                <input type="text" name="city" class="block w-full bg-white border border-black rounded-none px-3 md:px-4 py-2 md:py-3 text-black focus:outline-none focus:ring-1 focus:ring-black">
                <p class="error text-red-500 text-sm mt-1 mb-2"></p>
            </div>

            <div>
                <label class="block text-black font-[400] text-[15px] md:text-[17px] mb-2">No of Kids</label>
                <input type="text" name="kids_count" class="block w-full bg-white border border-black rounded-none px-3 md:px-4 py-2 md:py-3 text-black focus:outline-none focus:ring-1 focus:ring-black">
                <p class="error text-red-500 text-sm mt-1 mb-2"></p>
            </div>

            <div>
                <label class="block text-black font-[400] text-[15px] md:text-[17px] mb-2">Kids Age <span class="text-xs text-gray-600 font-normal">(e.g. 5, 8, 9...)</span></label>
                <input type="text" name="kids_age" class="block w-full bg-white border border-black rounded-none px-3 md:px-4 py-2 md:py-3 text-black focus:outline-none focus:ring-1 focus:ring-black">
                <p class="error text-red-500 text-sm mt-1 mb-2"></p>
            </div>

            <div>
                <label class="block text-black font-[400] text-[15px] md:text-[17px] mb-2">Challenge</label>
                <input type="text" name="challenge" class="block w-full bg-white border border-black rounded-none px-3 md:px-4 py-2 md:py-3 text-black focus:outline-none focus:ring-1 focus:ring-black">
                <p class="error text-red-500 text-sm mt-1 mb-2"></p>
            </div>

        </div>

        <div class="mt-8">
            <label class="block text-black font-[400] text-[15px] md:text-[17px] mb-2">Your Question for Ruchira</label>
            <textarea name="question" rows="3" class="block text-black font-[400] text-[15px] md:text-[17w-full bg-white border border-black rounded-none px-3 md:px-4 py-2 md:py-3 text-black focus:outline-none focus:ring-1 focus:ring-blackpx] mb-2"></textarea>
            <p class="error text-red-500 text-sm mt-1"></p>
        </div>

        <button type="submit" class="all-btn click-sound custom-shadow bg-[#FEE253] border border-black hover:bg-yellow-400 text-black text-[16px] font-[400] px-10 md:px-12 py-2 md:py-2.5 mt-6 md:mt-10 transition-all duration-300 relative z-10 w-fit flex items-center gap-2">
            <span class="btn-text">Submit</span>
            <span class="btn-loader hidden">
                <svg class="animate-spin h-5 w-5 text-black" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
            </span>
        </button>

    </form>

    </div>
</section>

<!-- FAQ SECTION START -->
<section class="max-w-full bg-[#EEE8FF] py-10 md:py-16 mt-0 font-dm-sans">
    <div class="mx-0 md:mx-10 pb-2 md:pb-16 mt-0 md:mt-6 px-4 md:px-8 px-6">
        <h2 class="text-[22px] md:text-[30px] font-[400] text-black mb-0 md:mb-5">FAQ's</h2>

        <div class="space-y-0 text-black">
            <?php if (!empty($featuredQuestions)): ?>
                <?php foreach ($featuredQuestions as $index => $faq): ?>
                    <div class="faq-item border-b border-black transition-colors hover:bg-black/5">
                        <button class="faq-button w-full flex justify-between items-center text-left text-[16px] md:text-[22px] font-[400] text-black focus:outline-none py-5 md:py-6">
                            <span class="pr-5 md:pr-8"><?= ($index + 1) . '. ' . esc($faq->question) ?></span>
                            <span class="faq-icon transform transition-transform duration-300 flex-shrink-0">
                                <svg class="w-5 h-5 text-black" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                            </span>
                        </button>
                        <div class="faq-answer pb-7 text-[#000000AB] text-[15px] md:text-[20px] leading-relaxed pr-8 md:pr-12" style="display: none;">
                            <?= ($faq->answer) ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p class="py-10 text-center text-gray-500">No FAQs available at the moment.</p>
            <?php endif; ?>
        </div>
    </div>
</section>
<!-- FAQ SECTION END -->

<?= $this->include('frontend/include/footer'); ?>

<?= $this->include('frontend/include/footerjs'); ?>


<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $("#kidCard").click(function() {
        $("#kidForm").removeClass("hidden").show();
        $("#parentForm").addClass("hidden").hide();
    });

    $("#parentCard").click(function() {
        $("#parentForm").removeClass("hidden").show();
        $("#kidForm").addClass("hidden").hide();
    });

    // FAQ Accordion logic
    $('.faq-button').on('click', function() {
        var answer = $(this).next('.faq-answer');
        var icon = $(this).find('.faq-icon');
        
        // Close other open answers
        $('.faq-answer').not(answer).slideUp(300);
        $('.faq-icon').not(icon).removeClass('rotate-180');
        
        // Toggle current answer
        answer.slideToggle(300);
        
        // Toggle rotate class for chevron
        if (icon.hasClass('rotate-180')) {
            icon.removeClass('rotate-180');
        } else {
            icon.addClass('rotate-180');
        }
    });
</script>


<script>
    $("#kidForm").submit(function(e) {
        e.preventDefault();
        const $form = $(this);
        const $btn = $form.find('button[type="submit"]');
        const $btnText = $btn.find('.btn-text');
        const $loader = $btn.find('.btn-loader');

        $btn.prop('disabled', true);
        $btnText.addClass('hidden');
        $loader.removeClass('hidden');

        $.ajax({
            url: "<?= base_url('ask/child') ?>",
            type: "POST",
            data: $form.serialize(),
            dataType: "json",

            success: function(res) {
                $(".error").text('');
                if (res.status == "success") {
                    $("#successMsg").removeClass('hidden');
                    window.scrollTo({ top: $("#successMsg").offset().top - 100, behavior: 'smooth' });
                    $form[0].reset();
                } else if (res.errors) {
                    for (let field in res.errors) {
                        let errorMsg = res.errors[field];
                        $form.find(`[name="${field}"]`).siblings(".error").text(errorMsg);
                    }
                } else {
                    alert(res.message);
                }
            },
            complete: function() {
                $btn.prop('disabled', false);
                $btnText.removeClass('hidden');
                $loader.addClass('hidden');
            }
        });
    });


    $("#parentForm").submit(function(e) {
        e.preventDefault();
        const $form = $(this);
        const $btn = $form.find('button[type="submit"]');
        const $btnText = $btn.find('.btn-text');
        const $loader = $btn.find('.btn-loader');

        $btn.prop('disabled', true);
        $btnText.addClass('hidden');
        $loader.removeClass('hidden');

        $.ajax({
            url: "<?= base_url('ask/parent') ?>",
            type: "POST",
            data: $form.serialize(),
            dataType: "json",

            success: function(res) {
                $(".error").text('');
                if (res.status == "success") {
                    $("#successMsg").removeClass('hidden');
                    window.scrollTo({ top: $("#successMsg").offset().top - 100, behavior: 'smooth' });
                    $form[0].reset();
                } else if (res.errors) {
                    for (let field in res.errors) {
                        let errorMsg = res.errors[field];
                        $form.find(`[name="${field}"]`).siblings(".error").text(errorMsg);
                    }
                } else {
                    alert(res.message);
                }
            },
            complete: function() {
                $btn.prop('disabled', false);
                $btnText.removeClass('hidden');
                $loader.addClass('hidden');
            }
        });
    });
</script>



</body>

</html>