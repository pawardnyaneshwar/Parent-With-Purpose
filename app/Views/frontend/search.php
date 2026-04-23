<?= $this->include('frontend/include/head'); ?>
<?= $this->include('frontend/include/navbar'); ?>
<?php 
$db = \Config\Database::connect();
?>
<!-- SEARCH RESULT TITLE -->
<section class="bg-white px-8 pt-8">
    <h1 class="text-[22px] font-[500] text-black">
        Search results for: "<span class="font-[600]"><?= esc($query) ?></span>"
    </h1>
</section>

<?php if (empty($blogs)): ?>

    <section class="bg-white px-8 py-20 text-center">
        <p class="text-gray-500 text-lg">No related blogs found.</p>
    </section>

<?php else: ?>

<section class="bg-white px-8 py-8">
<div class="lg:px-12 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10">

<?php foreach ($blogs as $b): ?>

    <?php
        $url = base_url("blog/" . $b->slug);
        
        /* AUTHOR NAME */
        $author = ($b->author_type == 'author') ? $b->author_name : $b->admin_name;
        
        /* AUTHOR IMAGE (S3) */
        $s3Base = rtrim(getenv('AWS_S3_URL'), '/');
        $defaultImg = base_url('public/front/images/default-profile.png');
        
        $authorImg = ($b->author_type == 'author')
            ? (!empty($b->author_image)
                ? $s3Base . '/uploads/authors/' . $b->author_image
                : $defaultImg)
            : (!empty($b->admin_image)
                ? $s3Base . '/uploads/admin/' . $b->admin_image
                : $defaultImg);
        

        $date = date('d M Y', strtotime($b->created_at));

        /* -----------------------------------------
           MEDIA DETECTION
        ------------------------------------------ */

        $mediaUrl = "";
        $isVideo  = false;
        $isAudio  = false;

        if ($b->content_type == 'image') {
               $mediaUrl = !empty($b->media_url)
                ? $s3Base . '/uploads/blogs/' . $b->media_url
                : '';

        }

        // VIDEO
        else if ($b->content_type == 'video') {
            $isVideo = true;

            if (strpos($b->media_url, 'youtu') !== false) {
                preg_match('/(?:youtu\.be\/|v=)([^&]+)/', $b->media_url, $match);
                $ytID = $match[1] ?? '';
                $mediaUrl = "https://img.youtube.com/vi/$ytID/maxresdefault.jpg";
            } else {
                $mediaUrl = $s3Base . '/uploads/blogs/' . $b->media_url;

            }
        }

        // AUDIO
        else if ($b->content_type == 'audio') {
            $isAudio = true;

            if (strpos($b->media_url, 'spotify.com') !== false) {
                $api  = "https://open.spotify.com/oembed?url=" . urlencode($b->media_url);
                $json = @file_get_contents($api);
                $thumb = null;

                if ($json) {
                    $data = json_decode($json, true);
                    $thumb = $data['thumbnail_url'] ?? null;
                }

                $mediaUrl = $thumb ?: base_url('public/front/images/audio-placeholder.jpg');

            } else {
                $mediaUrl = base_url('public/front/images/audio-placeholder.jpg');
            }
        }

        /* SLUG FOR AUTHOR LINK */
        $authorSlug        = strtolower(str_replace(' ', '-', trim($author)));
        $uniqueAuthorSlug  = $authorSlug . '-' . $b->author_id . '-' . $b->author_type;
    ?>

<div class="bg-white rounded-lg shadow-md overflow-hidden flex flex-col relative group">

    <div class="relative">
    <a href="<?= $url ?>" class="click-sound block">

        <!-- MEDIA DISPLAY -->
        <?php if ($isVideo && strpos($b->media_url, 'youtu') === false): ?>

            <!-- UPLOADED VIDEO → show paused first frame -->
            <video 
                src="<?= $mediaUrl ?>"
                class="w-full h-56 object-cover pregnancy-image"
                preload="metadata"
                muted
                playsinline
                onloadedmetadata="this.currentTime = 0.1;"
                style="pointer-events: none;">
            </video>

        <?php elseif ($isAudio && strpos($b->media_url, 'spotify.com') === false): ?>

            <!-- UPLOADED AUDIO → placeholder -->
            <img src="<?= base_url('public/front/images/audio-placeholder.jpg') ?>"
                 class="w-full h-56 object-cover pregnancy-image">

        <?php else: ?>

            <!-- IMAGE / YouTube Thumbnail / Spotify Thumbnail -->
            <img src="<?= $mediaUrl ?>" class="w-full h-56 object-cover pregnancy-image">

        <?php endif; ?>

        <!-- HOVER OVERLAY -->
        <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-40 transition-all duration-300"></div>

        <!-- VIDEO ICON -->
        

        <!-- ⭐ READING TIME -->
        <div class="absolute bottom-3 left-3 flex items-center gap-2 text-white 
                    text-[15px] font-semibold drop-shadow-md opacity-0 
                    group-hover:opacity-100 transition-all duration-300 z-20">

            <img src="<?= base_url('public/icon/clock.png'); ?>" class="w-5 h-5 object-contain">

            <?= !empty($b->reading_time) ? esc($b->reading_time) . " read" : "1 min read"; ?>
        </div>
</a>
<?php if ($isVideo): ?>
            <span class="click-sound post-format-icon absolute top-3 right-3 z-20">
                <a class="cs-format-video" href="<?= $url ?>"></a>
            </span>
        <?php endif; ?>

        <!-- AUDIO ICON -->
        <?php if ($isAudio): ?>
            <span class="click-sound post-format-icon absolute top-3 right-3 z-30">
                <a href="<?= $url ?>"
                   class="w-10 h-10 flex items-center justify-center rounded-full bg-white/90 transition">
                    <img src="<?= base_url('public/front/music4.png') ?>" class="w-6 h-6" alt="Audio">
                </a>
            </span>
        <?php endif; ?>
    </div>


    <!-- CARD CONTENT -->
    <div class="p-4 flex flex-col flex-grow">

        <!-- TAGS -->
<div class="flex gap-2 md:gap-4 mb-4 flex-wrap">

    <!-- ALL CATEGORIES -->
    <?php if (!empty($b->categories)): ?>
        <?php foreach ($b->categories as $cat): ?>
            <a href="<?= base_url($cat->menu_slug . '/' . $cat->slug) ?>"
               class="click-sound flex items-center gap-1 md:gap-2 hover:text-gray-600">
                <div class="w-6 h-5 bg-[#FEE253] border border-black arrow-shadow"></div>
                <span class="text-[15px] font-[500] text-gray-900">
                    <?= esc($cat->name) ?>
                </span>
            </a>
        <?php endforeach; ?>
    <?php endif; ?>

    <!-- MULTIPLE SUBCATEGORIES -->
    <?php if (!empty($b->subcategories)): ?>
        <?php foreach ($b->subcategories as $sc): ?>
            <?php 
                // We need $db in search.php too
                $subCatData = $db->table('pp_subcategories sc')
                    ->select('c.slug as cat_slug, m.slug as menu_slug')
                    ->join('pp_categories c', 'c.id = sc.category_id')
                    ->join('pp_menus m', 'm.id = c.menu_id')
                    ->where('sc.id', $sc->id)
                    ->get()
                    ->getRow();
                
                $scUrl = base_url(($subCatData->menu_slug ?? $b->menu_slug) . '/' . ($subCatData->cat_slug ?? $b->category_slug) . '/' . implode('/', buildSubcategoryPath($sc->id)));
            ?>
            <a href="<?= $scUrl ?>"
               class="click-sound flex items-center gap-1 md:gap-2 hover:text-gray-600">
                <div class="w-6 h-5 bg-[#1A99EE] border border-black arrow-shadow"></div>
                <span class="text-[15px] font-[500] text-gray-900">
                    <?= esc($sc->name) ?>
                </span>
            </a>
        <?php endforeach; ?>
    <?php endif; ?>

</div>

        <!-- TITLE -->
        <a href="<?= $url ?>" class="contents">
            <p class="contents click-sound text-[18px] lg:text-[20px] font-[400] text-black leading-snug mb-4 hover:text-gray-600">
                <?= esc($b->title) ?>
            </p>
        </a>

        <!-- AUTHOR + DATE -->
        <div class="mt-3">
            <div class="flex items-center gap-3 mb-2">

                <img src="<?= $authorImg ?>" class="click-sound w-10 h-10 rounded-full object-cover">

                <div>
                    <a href="<?= base_url('author/' . $uniqueAuthorSlug) ?>"
                       class="click-sound font-[500] text-gray-900 text-[16px] hover:text-gray-600">
                        <?= $author ?>
                    </a>
                    <span class="px-2 text-gray-600 text-[14px]"><?= $date ?></span>
                </div>

            </div>

            <a href="<?= $url ?>" class="click-sound text-black underline text-[16px] font-[500] hover:text-gray-600">Read More</a>
        </div>

    </div>

</div>

<?php endforeach; ?>

</div>
</section>

<?php endif; ?>

<?= $this->include('frontend/include/footer'); ?>

<?= $this->include('frontend/include/footerjs'); ?>