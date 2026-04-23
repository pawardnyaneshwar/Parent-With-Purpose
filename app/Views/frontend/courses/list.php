<?= $this->include('frontend/include/head'); ?>
<?= $this->include('frontend/include/navbar'); ?>

<?php
$s3Base = rtrim(getenv('AWS_S3_URL'), '/');
$defaultProfile = base_url('public/front/images/default-profile.png');
$defaultCourseImg = base_url('back/dist/images/blog/blog-img1.jpg');

// Define autoColor function for visual consistency
if (!function_exists('autoColor')) {
    function autoColor($name) {
        $hash = crc32($name);
        return sprintf('#%06X', $hash & 0xFFFFFF);
    }
}

// INSTRUCTOR INFO (Admin)
$instructorName = $admin->username ?? 'Admin';
$instructorImg = !empty($admin->profile_image) 
    ? $s3Base . '/uploads/admin/' . $admin->profile_image 
    : $defaultProfile;

// Unified Category Color Mapping
$categoryColorMap = [];
$defaultColors = ['#1A99EE','#FEE253','#FFB3FA','#DE3B6F','#B3A7D4','#FD894F'];
if (!empty($courseCategories)) {
    foreach ($courseCategories as $i => $ccat) {
        $categoryColorMap[$ccat->name] = $defaultColors[$i] ?? autoColor($ccat->name);
    }
}
?>

<style>
.post-format-icon > a {
    position: relative;
    display: flex;
    justify-content: center;
    align-items: center;
    width: 40px;
    height: 40px;
    line-height: 40px;
    font-size: 0.875rem;
    color: #000000;
    background: rgb(255 255 255);
    border-radius: 100%;
    transition: .2s ease all;
}

.post-format-icon:hover > a {
    background-color: #FEE253;
    transform: scale(1.15);
}
</style>

<!-- HERO SECTION: LATEST COURSE -->
<section class="w-full bg-[#FBF8F5] py-8 md:py-12">
    <div class="max-w-7xl mx-auto grid grid-cols-1 md:grid-cols-2 gap-10 px-4">
        <?php if (!$first): ?>
            <div class="col-span-2 flex items-center justify-center h-96 text-center">
                <p class="text-gray-400 text-lg italic">No courses found matching your criteria.</p>
            </div>
        <?php else: ?>
            <!-- LEFT: Course Info -->
            <div class="flex flex-col justify-center">
                <h2 class="text-[28px] lg:text-[35px] font-[500] text-black leading-tight">
                    <?= esc($first->title) ?>
                </h2>
                <p class="text-gray-600 text-18 lg:text-[20px] font-[400] mt-2 md:mt-4 leading-relaxed line-clamp-3">
                    <?= esc($first->short_description) ?>
                </p>

                <!-- INSTRUCTOR INFO (MIRRORING AUTHOR) -->
                <div class="flex items-center gap-3 mt-4 md:mt-6">
                    
                </div>

                <!-- PRICE DISPLAY -->
                <div class="flex items-center gap-4 mt-4 md:mt-6">
                    <?php if (!empty($first->discount_price) && $first->discount_price > 0): ?>
                        <span class="text-[20px] md:text-[28px] font-bold text-gray-900">₹<?= number_format($first->discount_price, 2) ?></span>
                        <span class="text-[16px] md:text-[18px] text-gray-500 line-through">₹<?= number_format($first->price, 2) ?></span>
                    <?php else: ?>
                        <span class="text-[20px] md:text-[28px] font-bold text-gray-900">₹<?= number_format($first->price, 2) ?></span>
                    <?php endif; ?>
                </div>

                <!-- BUTTON GROUP -->
                <div class="flex items-center gap-3 mt-4 md:mt-8">
                    <a href="<?= base_url('course/' . $first->slug) ?>" 
                       class="all-btn click-sound custom-shadow bg-[#FEE253] text-[15px] md:text-[17px] hover:bg-yellow-400 text-black font-[400] px-5 py-2.5 md:py-3 h-10 md:h-12 flex items-center">
                        Get Started
                    </a>
                    
                    <a href="<?= base_url('course/' . $first->slug) ?>"
                       class="all-btn click-sound custom-shadow bg-white border border-black hover:bg-gray-100 flex items-center justify-center w-10 md:w-12 h-10 md:h-12">
                        <img src="<?= base_url('public/front/images/Vector.png'); ?>" alt="arrow" class="w-4 md:w-5">
                    </a>

                     
                </div>
            </div>

            <!-- RIGHT: Course Media -->
            <div class="relative h-80 lg:h-96 flex items-center justify-center group overflow-hidden">
                <?php 
                    $thumb = !empty($first->thumbnail) ? $s3Base . '/uploads/courses/' . $first->thumbnail : $defaultCourseImg;
                ?>
                <a href="<?= base_url('course/' . $first->slug) ?>" class="click-sound block w-full h-full">
                    <img src="<?= $thumb ?>" class="w-full h-full object-cover shadow" alt="<?= esc($first->title) ?>">
                    
                    <!-- OVERLAY -->
                    <div class="absolute inset-0 bg-black bg-opacity-20 opacity-0 group-hover:opacity-100 transition duration-300"></div>
                </a>

               
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- MAIN LISTING -->
<section class="bg-white">
    <div class="px-4 lg:px-12 pt-8">
        <h1 class="text-[28px] lg:text-[30px] font-[500] text-black">
            <?= isset($category) ? esc($category->name) : 'Explore Courses' ?>
        </h1>
        <p class="text-gray-600 text-[14px] mt-1">
            <?= $totalCourses ?> courses available
        </p>
    </div>
    <hr class="mt-4 mx-6 border-gray-100"/>

    <!-- BLOG-STYLE CATEGORIES SECTION -->
    <?php if (!empty($courseCategories)): ?>
    <div class="px-6 lg:px-14 mt-4 md:mt-8">
        <h3 class="text-[20px] md:text-[22px] font-[600] text-black mb-4 md:mb-6">Course Categories</h3>
        <div class="flex flex-wrap items-center gap-8">
            <?php foreach ($courseCategories as $ccat): ?>
                <?php 
                    $color = $categoryColorMap[$ccat->name] ?? autoColor($ccat->name);
                    $isActive = isset($category) && $category->id == $ccat->id;
                ?>
                <a href="<?= base_url('courses/' . $ccat->slug) ?>" class="flex items-center gap-3 group">
                    <div class="w-5 h-5 border border-black rounded-sm arrow-shadow transition group-hover:scale-110 <?= $isActive ? 'ring-2 ring-offset-2 ring-black' : '' ?>"
                         style="background: <?= $color ?>"></div>
                    <span class="text-[16px] font-[500] <?= $isActive ? 'text-blue-600 font-bold' : 'text-gray-900' ?> group-hover:text-blue-600 transition">
                        <?= esc($ccat->name) ?>
                    </span>
                </a>
            <?php endforeach; ?>
            
            <?php if (isset($category)): ?>
                <a href="<?= base_url('courses') ?>" class="text-[14px] font-[500] text-gray-400 hover:text-black underline ml-auto">
                    View All Courses
                </a>
            <?php endif; ?>
        </div>
    </div>
    <?php endif; ?>

    <!-- COURSE GRID -->
    <?php if (!empty($otherCourses)): ?>
        <div class="px-6 py-8 lg:py-12 lg:px-12 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10">
            <?php foreach ($otherCourses as $course): ?>
                <div class="bg-white rounded-lg shadow-md overflow-hidden flex flex-col relative">
                    <!-- Thumbnail Area -->
                    <div class="relative group">
                        <a href="<?= base_url('course/' . $course->slug) ?>" class="click-sound block">
                            <?php $cThumb = !empty($course->thumbnail) ? $s3Base . '/uploads/courses/' . $course->thumbnail : $defaultCourseImg; ?>
                            <img src="<?= $cThumb ?>" class="w-full h-56 object-cover" alt="<?= esc($course->title) ?>">
                            
                            <!-- OVERLAY ON HOVER -->
                            <div class="absolute inset-0 bg-black bg-opacity-20 opacity-0 group-hover:opacity-60 transition duration-300"></div>
                        </a>
                        
                       

                        <button onclick="toggleWishlist(<?= $course->id ?>, this)" 
                                class="absolute bottom-3 right-3 w-8 h-8 bg-white/90 rounded-full flex items-center justify-center hover:bg-white transition shadow-sm z-10">
                            <i class="ti ti-heart text-sm"></i>
                        </button>
                    </div>

                    <!-- Content Area -->
                    <div class="p-4 flex flex-col flex-grow">
                        <!-- Category Badge styled like blog tags -->
                        <div class="flex flex-wrap gap-2 mb-3">
                            <div class="flex items-center gap-2">
                                <?php $ccolor = $categoryColorMap[$course->category_name] ?? autoColor($course->category_name); ?>
                                <div class="w-6 h-5 border border-black arrow-shadow" style="background: <?= $ccolor ?>"></div>
                                <span class="text-[15px] font-[500] text-gray-900"><?= esc($course->category_name) ?></span>
                            </div>
                        </div>

                        <a href="<?= base_url('course/' . $course->slug) ?>" class="contents text-[18px] lg:text-[20px] font-[400] text-black leading-snug mb-4 hover:text-gray-700">
                            <?= esc($course->title) ?>
                        </a>

                        <p class="text-[15px] text-gray-700 mt-2 line-clamp-2">
                            <?= esc($course->short_description) ?>
                        </p>

                        <div class="mt-auto pt-4 flex flex-col">
                            <!-- Price -->
                            <div class="flex items-center gap-2 mb-4">
                                <?php if (!empty($course->discount_price) && $course->discount_price > 0): ?>
                                    <span class="text-[20px] font-bold text-gray-900">₹<?= number_format($course->discount_price) ?></span>
                                    <span class="text-[14px] text-gray-400 line-through">₹<?= number_format($course->price) ?></span>
                                <?php else: ?>
                                    <span class="text-[20px] font-bold text-gray-900">₹<?= number_format($course->price) ?></span>
                                <?php endif; ?>
                            </div>

                            <!-- Instructor & Action -->
                            <div class="flex items-center justify-between border-t border-gray-50 pt-4">
                               
                                <a href="<?= base_url('course/' . $course->slug) ?>" 
                                   class="all-btn click-sound custom-shadow bg-[#FEE253] text-[14px] hover:bg-yellow-400 text-black font-[400] px-4 py-2 h-9 flex items-center justify-center">
                                    Get Started
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php elseif (!$first): ?>
         <div class="py-20 text-center">
            <p class="text-[20px] font-[500] text-gray-400">No courses listed yet. Stay tuned!</p>
        </div>
    <?php endif; ?>
</section>

<!-- TOOGLE WISHLIST SCRIPT -->
<script>
async function toggleWishlist(courseId, btn) {
    if (!<?= session()->get('isStudentLoggedIn') ? 'true' : 'false' ?>) {
        window.location.href = '<?= base_url('login') ?>';
        return;
    }

    const icon = btn.querySelector('i');
    btn.disabled = true;

    try {
        const response = await fetch('<?= base_url('student/wishlist/toggle') ?>', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: `course_id=${courseId}`
        });

        const data = await response.json();
        if (data.status === 1) {
            if (data.action === 'added') {
                icon.classList.add('ti-heart-filled', 'text-red-500');
                icon.classList.remove('ti-heart');
            } else {
                icon.classList.remove('ti-heart-filled', 'text-red-500');
                icon.classList.add('ti-heart');
            }
        }
    } catch (e) {
        console.error('Wishlist error:', e);
    } finally {
        btn.disabled = false;
    }
}
</script>

<?= $this->include('frontend/include/footer'); ?>
<?= $this->include('frontend/include/footerjs'); ?>
