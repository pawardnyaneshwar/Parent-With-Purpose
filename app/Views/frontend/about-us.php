<?= $this->include('frontend/include/head'); ?>
<?= $this->include('frontend/include/navbar'); ?>
<style>
@keyframes fadeUpSlow {
  0% {
    opacity: 0;
    transform: translateY(30px);
  }
  100% {
    opacity: 1;
    transform: translateY(0);
  }
}

.fade-up-bubble {
  opacity: 0;
}

.show-bubbles .fade-up-bubble {
  animation: fadeUpSlow 1.6s ease-out forwards;
}

.swiper-slide {
    flex-shrink: 0;
    width: 100%;
    height: 100%;
    position: relative;
    transition-property: transform;
    display: flex !important;
}

.swiper-pagination-bullet-active {
    background: black !important;
}
</style>


    <h2 class="text-[30px] font-[500] text-gray-900 text-center lg:text-justify mx-8 lg:mx-20 my-4">About Us</h2>

<section class="w-full bg-[#ffffff] py-4 lg:py-12">
  <div class="container mx-auto">

    <!-- Heading -->

    <!-- TWO COLUMN LAYOUT -->
    <div class="grid grid-cols-1 lg:grid-cols-[58%_40%] justify-between  items-start">


      <!-- LEFT CONTENT -->
      <div class="mt-0 lg:mt-8">
        <h3 class="text-[32px] lg:text-[40px] font-[500] text-gray-900 leading-snug text-center">
          India's Most Trusted Parenting<br />
          Platform
        </h3>

        <p class="text-gray-800 mt-3 text-[24px] lg:text-[30px] font-[400] text-center">
          For the people who make choices for their home
        </p>

        <!-- Stats -->
<div id="bubbleSection" class="flex flex-wrap justify-center">

  <!-- Bubble 1 -->
  <div 
    class="relative w-36 h-36 lg:w-60 lg:h-60 flex items-center justify-center text-center fade-up-bubble"
    style="animation-delay:0.2s;"
  >
    <img src="<?= base_url('public/front/images/aboutUs/bubble1.png'); ?>" class="relative -left-8 lg:-left-0 lg:absolute inset-0 w-full h-full object-contain" />
    <p class="absolute -left-3 lg:-left-0 text-[10px] lg:relative lg:text-[13px] font-[600] text-gray-900 px-2">
      Over 2 million<br>active users each<br>month
    </p>
  </div>

  <!-- Bubble 2 -->
  <div 
    class="relative w-40 h-40 lg:w-64 lg:h-64 flex items-center justify-center text-center mt-14 fade-up-bubble"
    style="animation-delay:0.6s;"
  >
    <img src="<?= base_url('public/front/images/aboutUs/bubble2.png'); ?>" class="relative -left-8 lg:-left-0 lg:absolute inset-0 w-full h-full object-contain" />
    <p class="absolute -left-3 lg:-left-0 text-[10px] lg:relative lg:text-[13px] font-[600] text-gray-900 px-2">
      Wide reach across<br>multiple cities and<br>platforms
    </p>
  </div>

  <!-- Bubble 3 -->
  <div 
    class="relative w-36 h-36 lg:w-60 lg:h-60 flex items-center justify-center text-center fade-up-bubble"
    style="animation-delay:1s;"
  >
    <img src="<?= base_url('public/front/images/aboutUs/bubble1.png'); ?>" class="relative -left-8 lg:-left-0 lg:absolute inset-0 w-full h-full object-contain" />
    <p class="absolute -left-3 lg:-left-0 text-[10px] lg:relative lg:text-[13px] font-[600] text-gray-900 px-2">
      Engaged, trust-driven<br>audience
    </p>
  </div>

</div>




      </div>

      <!-- RIGHT IMAGE -->
      <div class="flex justify-center md:justify-start lg:justify-start p-2 md:p-0">
        <img
          src="<?= base_url('public/front/images/aboutUs/i.png'); ?>"
          alt="about-image"
          class="w-full max-w-lg"
        />
      </div>

    </div>


<div class="relative mt-6 mb-4 lg:mt-12 lg:mb-6">

  <!-- Background image with blur -->
  <div 
    class="absolute left-1/2 -translate-x-1/2 top-0 bg-no-repeat bg-center bg-contain opacity-30"
   style="
      background-image: url('https://yellow-coyote-619625.hostingersite.com/public/front/images/aboutUs/hand.png');
      width: 100%;     /* change size here */
      height: 100%;    /* same ratio */
      top: 18%;
    "
  ></div>

  <!-- Text stays sharp -->
  <p class="text-gray-600 leading-7 text-[18px] leading-[30px]  lg:text-[20px] font-[500] lg:leading-[35px] text-center max-w-6xl mx-auto px-4">
   Renowned Mindfulness, Relationship & Parenting Coach | Puberty & Adolescence Expert | Transactional Analyst 
With over 16 years of experience, Ruchira Darda is a sought-after coach, speaker, and educator dedicated to strengthening family dynamics and emotional well-being. 
A TEDx speaker, she is an ACC-certified coach, NLP practitioner, Certified Family Counsellor, Parent Coach, and Sex Educator for children and teens.
Ruchira has coached more than 1,000 individuals and impacted over 10,000 children, teens, and adults through her transformative workshops. She is also the author of eight children’s books.
Her areas of expertise include mindfulness, parent coaching, family counselling, puberty and adolescence guidance, communication mastery in relationships, leadership, well-being, and lifestyle coaching.
She offers keynotes, personal coaching and counselling,group workshops, and corporate training.
  </p>

</div>


  </div>
</section>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

<section class="py-6 lg:py-10" style="background:#ebe4ff;">
    <div class="container mx-auto text-center">
        <h2 class="text-[26px] px-2 lg:px-0 lg:text-[30px] font-[500] mb-8 lg:mb-12">
            Brands Built and Owned by Our Company
        </h2>

        <!-- Swiper -->
        <div class="swiper myBrandsSlider" style="width:100%; max-width:1200px; margin:auto;">
            <div class="swiper-wrapper">

                <!-- Slide 1 -->
                <div class="swiper-slide flex justify-center items-center">
                    <img src="<?= base_url('public/front/images/aboutUs/brand1.png'); ?>" class="w-36 h-auto" />
                </div>

                <!-- Slide 2 -->
                <div class="swiper-slide flex justify-center items-center">
                    <img src="<?= base_url('public/front/images/aboutUs/brand2.png'); ?>" class="w-36 h-auto" />
                </div>

                <!-- Slide 3 -->
                <div class="swiper-slide flex justify-center items-center">
                    <img src="<?= base_url('public/front/images/aboutUs/brand3.png'); ?>" class="w-36 h-auto" />
                </div>

                <!-- Slide 4 -->
                <div class="swiper-slide flex justify-center items-center">
                    <img src="<?= base_url('public/front/images/logo_1.png'); ?>" class="w-28 h-auto" />
                </div>
 <div class="swiper-slide flex justify-center items-center">
                    <img src="<?= base_url('public/front/images/aboutUs/brand4.png'); ?>" class="w-36 h-auto" />
                </div>
            </div>
<br/><br/>
            <!-- Pagination Dots -->
            <div class="swiper-pagination mt-4"></div>
        </div>

    </div>
</section>


<!--<section class="py-6 lg:py-10 bg-white">-->
<!--  <h2 class="text-[#361655] text-[22px] lg:text-[24px] font-[500] mx-8 mb-6 lg:mx-16 lg:mb-10">-->
<!--      Reasons to Trust Us-->
<!--  </h2>-->

<!--  <div class="px-4 lg:px-0 flex flex-wrap gap-10 justify-center">-->

    <!-- Card 1 -->
<!--    <div class="card w-full md:w-[24rem] flex-shrink-0">-->
<!--      <div class="bg-[#B3E7FF] rounded-xl px-6 py-6 shadow-md  transition h-full">-->
<!--    <h2 class="text-[21px] lg:text-[25px] font-[500] text-gray-900 mb-4">Reach & Relevance</h2>-->


<!--        <ul class="list-disc pl-5 text-[16px] lg:text-[18px] text-gray-800 leading-relaxed space-y-3">-->
<!--          <li>Over 20 million digital users across social and web platforms.</li>-->
<!--          <li>Strong presence on Instagram, YouTube, Facebook, WhatsApp, and Email.</li>-->
<!--          <li>Comprehensive web content catering to parenting needs from birth to age 16.</li>-->
<!--          <li>Podcasts featured on Apple and Spotify for thought leadership.</li>-->
<!--          <li>YouTube channel with over 250 million views.</li>-->
<!--        </ul>-->

<!--      </div>-->
<!--    </div>-->

    <!-- Card 2 -->
<!--    <div class="card w-full md:w-[24rem] flex-shrink-0">-->
<!--      <div class="bg-[#FDF2BA] rounded-xl px-6 py-6 shadow-md  transition h-full">-->

<!--        <h3 class="text-[21px] lg:text-[25px] font-[500] text-gray-900 mb-4">Credibility & Trust</h3>-->

<!--        <ul class="list-disc pl-5 text-[16px] lg:text-[18px] text-gray-800 leading-relaxed space-y-3">-->
<!--          <li>75% of our users are moms, the primary decision-makers in households.</li>-->
<!--          <li>65% of users discover something new on our platform.</li>-->
<!--          <li>40% repeat users showing brand loyalty and trust for their parenting journey.</li>-->
<!--          <li>Recognized as a leading voice in parenting and family lifestyle.</li>-->
<!--          <li>Partnerships with top institutions, schools, and parenting experts.</li>-->
<!--        </ul>-->

<!--      </div>-->
<!--    </div>-->

    <!-- Card 3 -->
<!--    <div class="card w-full md:w-[24rem] flex-shrink-0">-->
<!--      <div class="bg-[#B3E7FF] rounded-xl px-6 py-6 shadow-md  transition h-full">-->

<!--        <h3 class="text-[21px] lg:text-[25px] font-[500] text-gray-900 mb-4">Impact & Innovation</h3>-->

<!--        <ul class="list-disc pl-5 text-[16px] lg:text-[18px] text-gray-800 leading-relaxed space-y-3">-->
<!--          <li>AI-driven insights combined with SEO strategies for optimal visibility.</li>-->
<!--          <li>Smart, data-led content for every parent moment.</li>-->
<!--          <li>360° reach across social, WhatsApp, email, and more.</li>-->
<!--          <li>Expertise in designing tailored campaigns for brands.</li>-->
<!--          <li>Proven success in creating habit-forming, repeat engagement with parents.</li>-->
<!--        </ul>-->

<!--      </div>-->
<!--    </div>-->

<!--  </div>-->
<!--</section>-->

<section class="py-6 lg:py-10 bg-white">

  <div class="max-w-7xl mx-auto px-6 lg:px-16">

    <h2 class="text-[#361655] text-[22px] lg:text-[24px] font-[500] mb-6 lg:mb-10">
        Reasons to Trust Us
    </h2>

    <div class="flex flex-wrap gap-5 justify-center">

      <!-- Card 1 -->
      <div class="card w-full md:w-[23rem] flex-shrink-0">
        <div class="bg-[#B3E7FF] rounded-xl px-6 py-6 shadow-md h-full">
          <h2 class="text-[21px] lg:text-[25px] font-[500] text-gray-900 mb-4">Reach & Relevance</h2>

          <ul class="list-disc pl-5 text-[16px] lg:text-[18px] text-gray-800 leading-relaxed space-y-3">
            <li>Over 20 million digital users across social and web platforms.</li>
            <li>Strong presence on Instagram, YouTube, Facebook, WhatsApp, and Email.</li>
            <li>Comprehensive web content catering to parenting needs from birth to age 16.</li>
            <li>Podcasts featured on Apple and Spotify for thought leadership.</li>
            <li>YouTube channel with over 250 million views.</li>
          </ul>
        </div>
      </div>

      <!-- Card 2 -->
      <div class="card w-full md:w-[23rem] flex-shrink-0">
        <div class="bg-[#FDF2BA] rounded-xl px-6 py-6 shadow-md h-full">
          <h3 class="text-[21px] lg:text-[25px] font-[500] text-gray-900 mb-4">Credibility & Trust</h3>

          <ul class="list-disc pl-5 text-[16px] lg:text-[18px] text-gray-800 leading-relaxed space-y-3">
            <li>75% of our users are moms, the primary decision-makers in households.</li>
            <li>65% of users discover something new on our platform.</li>
            <li>40% repeat users showing brand loyalty and trust for their parenting journey.</li>
            <li>Recognized as a leading voice in parenting and family lifestyle.</li>
            <li>Partnerships with top institutions, schools, and parenting experts.</li>
          </ul>
        </div>
      </div>

      <!-- Card 3 -->
      <div class="card w-full md:w-[23rem] flex-shrink-0">
        <div class="bg-[#B3E7FF] rounded-xl px-6 py-6 shadow-md h-full">
          <h3 class="text-[21px] lg:text-[25px] font-[500] text-gray-900 mb-4">Impact & Innovation</h3>

          <ul class="list-disc pl-5 text-[16px] lg:text-[18px] text-gray-800 leading-relaxed space-y-3">
            <li>AI-driven insights combined with SEO strategies for optimal visibility.</li>
            <li>Smart, data-led content for every parent moment.</li>
            <li>360� reach across social, WhatsApp, email, and more.</li>
            <li>Expertise in designing tailored campaigns for brands.</li>
            <li>Proven success in creating habit-forming, repeat engagement with parents.</li>
          </ul>
        </div>
      </div>

    </div>

  </div>

</section>
<section class="bg-[#FBF8F5] py-4 md:py-10 px-4 md:px-14 lg:px-14">
    <div class="">
        
        <div class="grid grid-cols-1 lg:grid-cols-2 lg:items-center">
            
            <!-- Left Content -->
            <div class="flex flex-col justify-start">
                
                <!-- Subtitle -->
                <p class="text-[#371756] text-center md:text-left text-[22px] md:text-[24px] font-[500] my-6">
                    Being There for Parents Every Step
                </p>

                <!-- Main Heading -->
                <h2 class="text-[26px] md:text-[30px] lg:text-[35px] font-[500] text-gray-900 leading-tight mb-8">
                    Changing how families across India learn, grow, and make smart choices 
                    every day—#ParentingMadeSimple.
                </h2>

                <!-- Features List -->
                <div class="space-y-6 mb-10">
                    
                    <!-- Feature 1 -->
                    <div class="flex gap-4 items-center">
                        <div class="w-6 h-6 flex-shrink-0">
                            <img 
                                src="<?= base_url('public/front/images/Vector1.png'); ?>" 
                                alt="check" 
                                class="w-full h-full object-contain"
                            />
                        </div>
                        <p class="text-gray-700 text-[17px] font-[400] md:text-[17px] leading-relaxed">
                            Practical Advice from Experts in Mindful Parenting
                        </p>
                    </div>

                    <!-- Feature 2 -->
                    <div class="flex gap-4 items-center">
                        <div class="w-6 h-6 flex-shrink-0">
                            <img 
                                src="<?= base_url('public/front/images/Vector1.png'); ?>" 
                                alt="check" 
                                class="w-full h-full object-contain"
                            />
                        </div>
                        <p class="text-gray-700 text-[17px] font-[400] md:text-[17px] leading-relaxed">
                            Stay updated with the latest in education and child development
                        </p>
                    </div>

                    <!-- Feature 3 -->
                    <div class="flex gap-4 items-center">
                        <div class="w-6 h-6 flex-shrink-0">
                            <img 
                                src="<?= base_url('public/front/images/Vector1.png'); ?>" 
                                alt="check" 
                                class="w-full h-full object-contain"
                            />
                        </div>
                        <p class="text-gray-700 text-[17px] font-[400] md:text-[17px] leading-relaxed">
                            Genuine Stories Parents Can Rely On
                        </p>
                    </div>

                    <!-- Feature 4 -->
                    <div class="flex gap-4 items-center">
                        <div class="w-6 h-6 flex-shrink-0">
                            <img 
                                src="<?= base_url('public/front/images/Vector1.png'); ?>" 
                                alt="check" 
                                class="w-full h-full object-contain"
                            />
                        </div>
                        <p class="text-gray-700 text-[17px] font-[400] md:text-[17px] leading-relaxed">
                            Useful Tools for Everyday Family Decisions
                        </p>
                    </div>

                </div>

            </div>

            <!-- Right Illustration -->
            <div class="flex justify-center items-center">
                <img 
                    src="<?= base_url('public/front/images/aboutUs/new1.png'); ?>" 
                    alt="Illustration" 
                    class="w-full max-w-full h-auto object-contain"
                />
            </div>
            
        </div>
    </div>
</section>

<section class="bg-white py-6 lg:py-10 px-4 md:px-10 lg:px-10 my-4 mx-4 lg:mx-12">

    <!-- Title -->
    <h2 class="text-[#371756] text-[22px] md:text-[26px] font-[600] mb-10">
        Campaigns with Proven Results
    </h2>

    <!-- BLOCK 1 -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-10 mb-12">

        <!-- Left Image -->
        <div class="flex justify-center">
            <img 
                src="<?= base_url('public/front/images/aboutUs/p1.png'); ?>" 
                alt="Campaign Image" 
                class="w-[550px] max-w-full h-[22rem]  object-cover border-4 border-black"
            />
        </div>

        <!-- Right Content (VERTICALLY CENTERED) -->
        <div class="flex flex-col justify-center text-gray-900 text-[17px]  lg:text-[18px] font-[400] leading-relaxed space-y-3">
            <p>Ruchira is a SoBo girl from Cathedral and John Connon High School, a Bachelor's degree in Commerce from H.R. College, Mumbai and an LLB from Government Law College, Mumbai.</p>
            <p>She is an ACC Certified Coach and is in the process of becoming an ICF certified coach.</p>
            <p>She is a Certified NLP Practitioner.</p>
            <p>She is an author of 8 children's books.</p>
            <p>She is a Certified Parenting & Family Coach, Mindfulness Practitioner, a sought after Motivational Speaker and a columnist with over 300 columns published in Lokmat Times.</p>
        </div>

    </div>

    <!-- BLOCK 2 -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-10 mb-12">
            <div class="block lg:hidden flex justify-center">
            <img 
                src="<?= base_url('public/front/images/aboutUs/i3.jpeg'); ?>" 
                alt="Campaign Image" 
                class="w-[550px] max-w-full h-[22rem]  object-cover border-4 border-black"
            />
        </div>
        <!-- Left Content (VERTICALLY CENTERED) -->
        <div class="flex flex-col justify-center text-gray-900 text-[17px]  lg:text-[18px] font-[400] leading-relaxed space-y-3">
            <p>She has conducted sessions on Conscious Parenting and Customized Parenting with several mommy bloggers on Instagram as well as Parenting workshops for several individuals and EO & YPO Forums.</p>
            <p>She is also facilitating the book 'How to talk so kids will listen and listen so kids will talk'. Her workshop titled Parent with Purpose was a resounding success at the YFLO in Ahmedabad.</p>
            <p>She is regularly speaking at schools, colleges and other organizations on Parenting, Entrepreneurship and Mindful Living.</p>
        </div>

        <!-- Right Image -->
        <div class="hidden lg:block flex justify-center">
            <img 
                src="<?= base_url('public/front/images/aboutUs/i3.jpeg'); ?>" 
                alt="Campaign Image" 
                class="w-[550px] max-w-full h-[22rem]  object-cover border-4 border-black"
            />
        </div>

    </div>

    <!-- BLOCK 3 -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-10 mb-12">

        <!-- Left Image -->
        <div class="flex justify-center">
            <img 
                src="<?= base_url('public/front/images/aboutUs/i4.jpeg'); ?>" 
                alt="Campaign Image" 
                class="w-[550px] max-w-full h-[26rem]  object-cover border-4 border-black"
            />
        </div>

        <!-- Right Content (VERTICALLY CENTERED) -->
        <div class="flex flex-col justify-center text-gray-900 text-[17px]  lg:text-[18px] font-[400] leading-relaxed space-y-3">
            <p>She has fiercely led her team to establish Lokmat MahaMarathon as the most sought after running brand in the state of Maharashtra. With the event now being conducted in every major city of Maharashtra including Maha Mumbai, Nashik, Aurangabad, Nagpur, Kolhapur and Pune.</p>
            <p>Her brand Lokmat Campus Club recently made the Asia Book of Records for maximum children drawing on a single day with 4.75 Lakh children in over 1000 schools participating in 35 districts of Maharashtra and Goa.</p>
        </div>

    </div>

    <!-- BLOCK 4 -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-10">
            <div class="block lg:hidden flex justify-center">
            <img 
                src="<?= base_url('public/front/images/aboutUs/p1.png'); ?>" 
                alt="Campaign Image" 
                class="w-[550px] max-w-full h-[22rem]  object-cover border-4 border-black"
            />
        </div>
        <!-- Left Content (VERTICALLY CENTERED) -->
        <div class="flex flex-col justify-center text-gray-900 text-[17px]  lg:text-[18px] font-[400] leading-relaxed space-y-3">
            <p>She recently spoke at a TEDx event on 'how the knowledge of personality science can reduce divorces due to incompatibility'.</p>
            <p>Ruchira has coached thousands of individuals across the world on the Science of Personalities and the nuances of Parenting.</p>
            <p>She has conducted In-Depth sessions on Personalities EO & YPO Forums in Nepal, Delhi, Pune, Coimbatore and Mumbai.</p>
            <p>She has conducted workshops for teenagers on identifying Personalities and using the knowledge to carve out great relationships and to design work and study schedules.</p>
        </div>

        <!-- Right Image -->
        <div class="hidden lg:block flex justify-center">
            <img 
                src="<?= base_url('public/front/images/aboutUs/p1.png'); ?>" 
                alt="Campaign Image" 
                class="w-[550px] max-w-full h-[22rem]  object-cover border-4 border-black"
            />
        </div>

    </div>

</section>


<section class="bg-white py-6 pb-28 lg:pb-6 lg:py-10 px-4 md:px-10 lg:px-10">

  <!-- GRID: 8 + 4 layout -->
  <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">

    <!-- LEFT COLUMN (col-8) -->
    <div class="lg:col-span-8">

      <!-- Heading -->
      <h2 class="text-[#371756] text-[22px] md:text-[26px] font-[600] mb-6">
        Our Role in Changing the World
      </h2>

      <!-- Card 1 + Card 2 in a single row -->
      <div class="grid grid-cols-1 md:grid-cols-2 gap-10">

        <!-- Card 1 -->
        <div class="rounded-[1.75rem] bg-[#EEE8FF] border border-[#000]
          shadow-[0_10px_25px_rgba(0,0,0,0.08)] px-6 py-7 flex flex-col justify-between">

          <div class="space-y-3">
            <h3 class="text-[18px] md:text-[22px] font-[500] text-gray-900">
              Nurturing the next generation,<br class="hidden md:block" />
              one parent at a time
            </h3>
            <p class="text-[15px] lg:text-[17px] font-[400] leading-relaxed text-gray-800">
                Parenting isn't a perfect path - it's a journey of learning, love, and growth. We're here to walk beside you through every high and low.
                Together, we help you raise confident, compassionate children.
            </p>
          <!--    <div class="flex justify-end pt-0 lg:pt-6">-->
          <!--   <button class="all-btn click-sound inline-flex items-center px-4 py-2 text-[14px] font-[500]-->
          <!--  bg-[#ffd45a] border border-black rounded-[0.3rem]-->
          <!--  shadow-[3px_3px_0_0_#000] transition">-->
          <!--  Read more-->
          <!--</button></div>-->
          </div>

         
        </div>

        <!-- Card 2 -->
        <div class="rounded-[1.75rem] bg-[#C0E8DF] border border-[#000]
          shadow-[0_10px_25px_rgba(0,0,0,0.08)] px-6 py-7 flex flex-col justify-between">

          <div class="space-y-3">
            <h3 class="text-[18px] md:text-[22px] font-[500] text-gray-900">
              Empowered parents raise empowered children
            </h3>
            <p class="text-[15px] lg:text-[17px] font-[400] leading-relaxed text-gray-800">
                Every parent deserves support, encouragement, and someone who listens.
                We believe that small, consistent steps in parenting can create meaningful,lasting change.
                Let’s grow together and build a brighter future for every child.
            </p>
          <!--    <div class="flex justify-end">-->
          <!--   <button class="all-btn click-sound inline-flex items-center px-4 py-2 text-[14px] font-[500]-->
          <!--  bg-[#ffd45a] border border-black rounded-[0.3rem]-->
          <!--  shadow-[3px_3px_0_0_#000] transition">-->
          <!--  Read more-->
          <!--</button></div>-->
          </div>

         
        </div>

      </div>
    </div>

    <!-- RIGHT COLUMN (col-4) -->
    <div class="lg:col-span-4">

      <!-- Card 3 -->
      <!-- RIGHT COLUMN (col-4, card aligned bottom) -->
<div class="h-[130%]  lg:h-[100%] lg:col-span-4 flex items-end">

  <!-- Card 3 -->
  <div class="h-[100%] relative rounded-[1.75rem]  border border-[#000]
    shadow-[0_10px_25px_rgba(0,0,0,0.08)] flex flex-col justify-between w-full">

    <div class="bg-[#FD894F] rounded-t-[1.75rem]  space-y-3 px-7 pb-4 pt-7">
      <h3 class="text-[18px] md:text-[22px] font-[500] text-gray-900">
        Walking with you through every phase of parenting
      </h3>
      <p class="text-[15px] lg:text-[17px] font-[400] leading-relaxed text-gray-800">
        Every parent faces questions, challenges, and joys. We provide clarity, comfort, and connection to support you. As parents grow, their children and communities flourish.
      </p>
    <!--    <div class="flex justify-end">-->
    <!--   <button class="all-btn click-sound inline-flex items-center px-4 py-2 text-[14px] font-[500]-->
    <!--  bg-[#ffd45a] border border-black rounded-[0.3rem]-->
    <!--  shadow-[3px_3px_0_0_#000] transition">-->
    <!--  Read more-->
    <!--</button></div>-->
    </div>

   
        <div class="flex justify-center w-[4rem]">
    <img src="<?= base_url('public/front/images/aboutUs/child1.png'); ?>"
         class="absolute bottom-0 right-32 w-[12rem] object-contain"></div>
  </div>

</div>


    </div>

  </div>

</section>

<section class="bg-[#FDF9E8] py-0 lg:py-2 px-4 md:px-10 lg:px-16">
  <div class="grid grid-cols-1 lg:grid-cols-12 gap-0 lg:gap-10">

    <!-- LEFT SIDE (col-6 or col-5) -->
    <div class="lg:col-span-5 space-y-4 mt-4 lg:mt-8">

      <!-- Heading -->
      <h2 class="text-[#361655] text-[26px] md:text-[36px] font-[500]">
        Social Interaction
      </h2>

      <!-- Sub Text -->
      <p class="text-[15px] lg:text-[22px] font-[400] text-gray-800 leading-relaxed">
        Creating a community of over 100 dedicated<br />
        parents driving positive change
      </p>

      <!-- Social Icons -->
     <?php if (!empty($footerAdmin)): ?>

<!-- Main Social Icons -->
<div class="flex flex-wrap gap-4">

  <?php if (!empty($footerAdmin->facebook)): ?>
    <a href="<?= esc($footerAdmin->facebook) ?>" target="_blank">
      <img src="<?= base_url('public/icon/facebook.png') ?>"
           alt="Facebook"
           class="w-12 h-12 lg:w-14 lg:h-14 hover:scale-110 transition-transform">
    </a>
  <?php endif; ?>

  <?php if (!empty($footerAdmin->instagram)): ?>
    <a href="<?= esc($footerAdmin->instagram) ?>" target="_blank">
      <img src="<?= base_url('public/icon/insta.png') ?>"
           alt="Instagram"
           class="w-12 h-12 lg:w-14 lg:h-14 hover:scale-110 transition-transform">
    </a>
  <?php endif; ?>

  <?php if (!empty($footerAdmin->linkedin)): ?>
    <a href="<?= esc($footerAdmin->linkedin) ?>" target="_blank">
      <img src="<?= base_url('public/icon/link.png') ?>"
           alt="LinkedIn"
           class="w-12 h-12 lg:w-14 lg:h-14 hover:scale-110 transition-transform">
    </a>
  <?php endif; ?>

  <?php if (!empty($footerAdmin->whatsapp_number)): ?>
    <a href="https://wa.me/<?= esc($footerAdmin->whatsapp_number) ?>" target="_blank">
      <img src="<?= base_url('public/icon/what.png') ?>"
           alt="WhatsApp"
           class="w-12 h-12 lg:w-14 lg:h-14 hover:scale-110 transition-transform">
    </a>
  <?php endif; ?>

</div>

<!-- Secondary Icons -->
<div class="flex flex-wrap gap-6 mt-2">


    <a href="<?= esc($footerAdmin->youtube) ?>" target="_blank">
      <img src="<?= base_url('public/icon/2.png') ?>"
           alt="YouTube"
           class="w-10 h-10 lg:w-12 lg:h-12 hover:scale-110 transition-transform">
    </a>
 

  <?php if (!empty($footerAdmin->email)): ?>
    <a href="mailto:<?= esc($footerAdmin->email) ?>">
      <img src="<?= base_url('public/icon/1.png') ?>"
           alt="Email"
           class="w-10 h-10 lg:w-12 lg:h-12 hover:scale-110 transition-transform">
    </a>
  <?php endif; ?>

</div>

<?php endif; ?>

    </div>

    <!-- RIGHT SIDE (map image col-7) -->
    <div class="lg:col-span-7 flex justify-center lg:justify-end">
      <img 
        src="<?= base_url('public/front/images/aboutUs/map2.png'); ?>" 
        alt="World Map" 
        class="w-full max-w-[650px] h-[22rem] object-contain"
      />
    </div>

  </div>
</section>

<section 
  class="relative w-full h-[250px] md:h-[500px] lg:h-[630px] flex items-center justify-center">

    <!-- Background Image -->
    <img 
      src="<?= base_url('public/front/images/aboutUs/bg1.png'); ?>" 
      alt="Hero Background" 
      class="absolute inset-0 w-full h-full object-fill"
    />

    <!-- Dark Overlay -->
    <div class="absolute inset-0 bg-black/40"></div>

    <!-- Centered Text -->
    <div class="relative z-10 text-center px-4">
      <h1 class="text-white text-[25px] md:text-[35px] lg:text-[47px] font-[700] leading-snug">
        Empowering parents to raise thoughtful,<br />
        confident, and happy children.
      </h1>
    </div>

</section>
<section class="relative w-full py-6 lg:py-16">

  <!-- Background split -->
  <div class="absolute inset-0 top-1/3 bg-[#ebe4ff]"></div>
  <div class="absolute inset-0 bg-white h-[20%] lg:h-[40%]"></div>

  <!-- CONTENT -->
  <div class="relative z-10 max-w-7xl mx-auto lg:mx-20 px-4 md:px-0 
              grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">

    <!-- LEFT COLUMN (Image) -->
    <div class="lg:col-span-4 flex justify-center lg:justify-start order-1 lg:order-1">

      <img 
        src="<?= base_url('public/front/images/aboutUs/last.png'); ?>" 
        alt="Parents Image"
        class="w-[18rem] md:w-[22rem] lg:w-[25rem] 
               relative lg:absolute lg:-bottom-24 lg:-left-10 object-contain"
      />
    </div>

    <!-- RIGHT COLUMN (Card) -->
    <div class="lg:col-span-8 order-2 lg:order-2">

      <!-- Shadow -->
      <div class="relative">

        <div class="absolute -left-[10px] -bottom-[10px] w-full h-full
                    border-l border-b border-black rounded-[1.5rem] bg-[#EEE8FF] hidden lg:block"></div>

        <!-- CARD -->
        <div class="relative bg-[#c8f5e5] border border-[#9fd9c6]
           rounded-[1.5rem] p-6 md:p-8 border-l border-b border-black">

          <p class="text-gray-700 text-[14px] font-[500] mb-2">Contact Us</p>

          <h2 class="text-[22px] md:text-[26px] font-[600] text-gray-900 mb-3">
            Empowering Parents To Raise Joyful Kids
          </h2>

          <p class="text-[15px] text-gray-700 leading-relaxed mb-4">
            Want to advertise your exciting product or partner with us? Contact us at<br>
            <a href="mailto:business@parentingwithpurpose.com" class="text-blue-700 underline">
              business@parentingwithpurpose.com
            </a>
          </p>

          <div class="grid grid-cols-1 md:grid-cols-2 gap-3 md:gap-4 text-[15px] text-gray-800">
            <p class="flex items-start gap-2">
              <img src="<?= base_url('public/front/images/Vector1.png'); ?>" class="w-5 h-5 mt-1">
              Guidance for intentional interaction
            </p>

            <p class="flex items-start gap-2">
              <img src="<?= base_url('public/front/images/Vector1.png'); ?>" class="w-5 h-5 mt-1">
              Practical advice for thoughtful connection
            </p>

            <p class="flex items-start gap-2">
              <img src="<?= base_url('public/front/images/Vector1.png'); ?>" class="w-5 h-5 mt-1">
              Perspectives on aware parenting
            </p>

            <p class="flex items-start gap-2">
              <img src="<?= base_url('public/front/images/Vector1.png'); ?>" class="w-5 h-5 mt-1">
              Understandings of present-centered parenting
            </p>
          </div>

        <a href="<?= base_url('contact-us') ?>">
          <button
            type="button"
            class="all-btn click-sound mt-5 inline-flex items-center px-5 py-2
                   bg-[#ffd45a] border border-black rounded-[0.4rem]
                   shadow-[3px_3px_0_0_#000] font-[500] text-[14px]
                   transition">
            Join now
          </button>
        </a>


        </div>
      </div>

    </div>

  </div>

</section>

<script>
var swiper = new Swiper(".myBrandsSlider", {
    slidesPerView: 4,          // default (desktop)
    spaceBetween: 30,
    loop: true,
    speed: 2000,
    autoplay: {
        delay: 1000,
        disableOnInteraction: false,
    },
    allowTouchMove: true,
    pagination: {
        el: ".swiper-pagination",
        clickable: true,
    },

    // 👉 Breakpoints for responsive behavior
    breakpoints: {
        0: {              // Mobile
            slidesPerView: 2,
            spaceBetween: 20,
        },
        768: {            // Tablet and above
            slidesPerView: 3,
            spaceBetween: 25,
        },
        1024: {           // Desktop
            slidesPerView: 4,
            spaceBetween: 30,
        }
    }
});
</script>



<?= $this->include('frontend/include/footer'); ?>

<?= $this->include('frontend/include/footerjs'); ?>

<script>
window.addEventListener("load", function () {
    document.getElementById("bubbleSection").classList.add("show-bubbles");
});
</script>






</body>
</html>














