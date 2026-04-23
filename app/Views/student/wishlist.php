<?= $this->include('frontend/include/head'); ?>
<?= $this->include('frontend/include/navbar'); ?>

<div class="container py-5">
    <h2 class="text-[30px] font-[500] text-gray-900 mb-6"> My Wishlist </h2>

    <?php if (empty($wishlist)): ?>
        <div class="bg-gray-50 border border-dashed border-gray-300 rounded-lg p-10 text-center">
            <p class="text-gray-500 mb-4">Your wishlist is empty.</p>
            <a href="<?= base_url('courses') ?>" class="inline-block bg-[#FEE253] border border-black px-6 py-2 font-[500] hover:bg-yellow-500">
                Browse Courses
            </a>
        </div>
    <?php else: ?>
        <div class="row g-4">
            <?php foreach ($wishlist as $course): ?>
                <div class="col-md-4 col-lg-3">
                    <div class="bg-white border border-gray-200 rounded-lg overflow-hidden shadow-sm hover:shadow-md transition-shadow">
                        <div class="relative group">
                            <img src="<?= env('AWS_S3_URL') . '/uploads/courses/' . $course->thumbnail ?>" 
                                 class="w-full h-40 object-cover" alt="<?= esc($course->title) ?>">
                            <div class="absolute top-2 right-2">
                                <button onclick="toggleWishlist(<?= $course->id ?>, this)" class="bg-white rounded-full p-2 shadow-sm text-red-500">
                                    <i class="ti ti-heart-filled"></i>
                                </button>
                            </div>
                        </div>
                        <div class="p-4">
                            <span class="text-xs font-semibold text-blue-600 uppercase tracking-wider">
                                <?= esc($course->category_name) ?>
                            </span>
                            <h3 class="mt-1 text-lg font-bold text-gray-900 line-clamp-2">
                                <a href="<?= base_url('course/' . $course->slug) ?>"><?= esc($course->title) ?></a>
                            </h3>
                            <div class="mt-3 flex items-center justify-between">
                                <span class="text-xl font-bold text-gray-900">₹<?= number_format($course->price, 2) ?></span>
                                <a href="<?= base_url('course/' . $course->slug) ?>" class="text-sm font-semibold text-blue-600 hover:underline">
                                    View Details
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<?= $this->include('frontend/include/footer'); ?>
<?= $this->include('frontend/include/footerjs'); ?>

<script>
function toggleWishlist(courseId, btn) {
    if (!confirm('Remove this course from your wishlist?')) return;

    fetch('<?= base_url('student/wishlist/toggle') ?>', {
        method: 'POST',
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'Content-Type': 'application/x-www-form-urlencoded'
        },
        body: 'course_id=' + courseId
    })
    .then(res => res.json())
    .then(data => {
        if (data.status === 1) {
            location.reload();
        } else {
            alert(data.msg);
        }
    });
}
</script>
