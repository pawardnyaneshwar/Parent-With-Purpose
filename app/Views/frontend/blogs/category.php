<?= $this->include('frontend/include/head'); ?>


<?= $this->include('frontend/include/navbar'); ?>
<style>
    .cs-overlay-content a {
    position: relative;
    z-index: 1;
}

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
.post-format-icon > a.cs-format-video {
    width: 40px;
    height: 40px;
    display: flex;
    justify-content: center;
    align-items: center;
    border-radius: 50%;
    transition: .2s ease all;
background-image: url('<?= base_url('public/front/play1.svg') ?>');
    background-repeat: no-repeat;
    background-size: 30px;
    background-position: center;
}

.post-format-icon .cs-format-video:after {
    content: "\e91c";
}
.post-format-icon > a:after {
    position: relative;
    font-family: "cs-icons";
    font-style: normal;
    opacity: 1;
    width: auto;
}

.post-format-icon:hover > a {
    background-color: #FEE253;   /* Only change color */
    transform: scale(1.15);
}

</style>
<?php
$db = \Config\Database::connect();

$s3Base = rtrim(getenv('AWS_S3_URL'), '/');
$defaultProfile = base_url('public/front/images/default-profile.png');
$audioPlaceholder = base_url('public/front/images/audio-placeholder.jpg');


function getSpotifyThumbnail($url) {
    $api = "https://open.spotify.com/oembed?url=" . urlencode($url);

    $response = @file_get_contents($api);
    if ($response !== false) {
        $json = json_decode($response, true);
        return $json['thumbnail_url'] ?? null;
    }

    return null;
}
?>

<section class="w-full bg-white py-0 lg:px-14 lg:py-12">
    <div class="max-w-7xl mx-auto px-4 lg:px-0 grid grid-cols-1 md:grid-cols-2 gap-0 lg:gap-14 items-center">

        <!-- LEFT: Category Image -->
       <div class="w-full mt-12 relative">

    <!-- IMAGE BORDER WRAPPER -->
    <div class="border border-transparent [border-image:linear-gradient(to_bottom,#FAD0B4,#E37078)_1] overflow-hidden relative">

        <!-- IMAGE -->
        <img 
            src="<?= !empty($category->media_file) 
                ? $s3Base . '/uploads/categories/' . $category->media_file 
                : $audioPlaceholder ?>"
            alt="<?= esc($category->name) ?>"
            class="border-4 border-white w-full h-80 md:h-96 object-cover"
        >


        <!-- BLACK OVERLAY -->
        <div class="border-4 border-white absolute inset-0 bg-black/30"></div>
        <!-- You can adjust:
                bg-black/20 → lighter
                bg-black/40 → darker -->
    </div>

    <!-- TITLE -->
    <h2 class="absolute left-10 bottom-10 text-[40px] lg:text-[50px] font-[500] text-white drop-shadow-lg">
        <?= $category->name ?>
    </h2>

</div>

        <!-- RIGHT: Text + Health Tips -->
        <div class="flex flex-col  py-8 md:py-0">

            <!-- Title -->
            <h2 class="text-[30px] md:text-[35px] font-[500] text-black leading-snug">
                <?= $category->title ?>
            </h2>

            <!-- Description -->
            <p class="text-[#000000CC] text-[400] text-[18px] md:text-[20px] leading-relaxed max-w-lg">
                <?= $category->description ?>
            </p>

            <!-- Health Tips Icons -->
<?php if (!empty($subcategory)): ?>

<div class="mt-8 flex justify-center">

    <div class="grid grid-cols-3 sm:grid-cols-6 gap-6" style="width:85%;">
    
        <?php foreach ($subcategory as $sub): ?>

            <?php
                $subUrl = base_url($menu->slug . '/' . $category->slug . '/' . implode('/', buildSubcategoryPath($sub->id)));
                $icon   = !empty($sub->icon_image)
                    ? $s3Base . '/uploads/subcategory-icons/' . $sub->icon_image
                    : base_url('assets/images/default-icon.png');
            ?>

            <a href="<?= $subUrl ?>" class="flex flex-col items-center text-center group">

                <!-- ICON -->
                <div
                    style="background: linear-gradient(180deg, #FAD4BB 0%, #F39962 50%, #E37078 100%);"
                    class="w-14 h-14 lg:w-16 lg:h-16 rounded-full flex items-center justify-center transition-transform group-hover:scale-105">

                    <img
                        src="<?= $icon ?>"
                        alt="<?= esc($sub->name) ?>"
                        class="w-6 h-6 lg:w-8 lg:h-8 object-contain">
                </div>

                <!-- LABEL -->
                <p class="text-[13px] lg:text-[14px] font-[400] mt-2 uppercase text-gray-900">
                    <?= esc($sub->name) ?>
                </p>

            </a>

        <?php endforeach; ?>

    </div>

</div>

<?php endif; ?>
        </div>

    </div>
</section>



<?php 


if (!empty($heroBlogs)): 

    // Safe assignments
    $first  = $heroBlogs[0] ?? null;
    $second = $heroBlogs[1] ?? null;
?>

<section class="w-full bg-[#FBF8F5] py-12">
    <div class="max-w-7xl mx-auto grid grid-cols-1 md:grid-cols-2 gap-10 px-4">

        <!-- LEFT SIDE — Blog #1 (Always show if exists) -->
        <?php if (!empty($first)): ?>
        <div class="flex flex-col justify-center">

            <h2 class="text-[28px] lg:text-[35px] font-[500] text-black leading-tight">
                <?= esc($first->title) ?>
            </h2>

            <p class="text-gray-600 text-18 lg:text-[20px] font=[400] mt-4 leading-relaxed">
                <?= esc($first->short_description) ?>
            </p>

            <?php
                // AUTHOR NAME
                $author = ($first->author_type == 'author')
                            ? $first->author_name 
                            : $first->admin_name;
                
                // AUTHOR IMAGE  
                // AUTHOR IMAGE
                $authorImg = $defaultProfile;
                
                if ($first->author_type === 'author') {
                    if (!empty($first->author_image)) {
                        $authorImg = $s3Base . '/uploads/authors/' . $first->author_image;
                    }
                } else {
                    if (!empty($first->admin_image)) {
                        $authorImg = $s3Base . '/uploads/admin/' . $first->admin_image;
                    }
                }


                
                // DATE
                $date = date('d M Y', strtotime($first->created_at));
                ?>
                
                <div class="flex items-center gap-3 mt-6">
               <?php 
                    $authorSlug = strtolower(str_replace(' ', '-', trim($author)));
                    $uniqueAuthorSlug = $authorSlug . '-' . $first->author_id . '-' . $first->author_type;
                    $authorLink = base_url('author/' . $uniqueAuthorSlug);
                    ?>
                    
                    <a href="<?= $authorLink ?>" class="flex items-center gap-3">
                        <img src="<?= $authorImg ?>" class="click-sound w-10 h-10 rounded-full object-cover">
                    </a>
                    
                    <div>
                        <p class="font-medium text-black text-[16px]">
                    
                            <a href="<?= $authorLink ?>" 
                               class="click-sound font-[500] text-gray-900 text-[16px] hover:text-gray-700">
                                <?= $author ?>
                            </a>
                    
                            <span class="mx-2 text-[14px] font-[500] text-gray-500">
                                <?= $date ?>
                            </span>
                    
                        </p>
                    </div>
  </div>


         <!-- Button Group -->
        <div class="flex items-center justify-start md:justify-start gap-3 mt-6">
        
            <!-- Button 1 – Continue Reading -->
            <a href="<?= base_url('blog/'.$first->slug) ?>"
               class="all-btn click-sound custom-shadow bg-[#FEE253] text-[15px] md:text-[17px] hover:bg-yellow-400 
                      text-black font-[400] px-5 py-2.5 md:py-3 h-10 md:h-12 flex items-center">
                Continue Reading
            </a>
        
            <!-- Button 2 – Arrow -->
            <a href="<?= base_url('blog/'.$first->slug) ?>"
               class="all-btn click-sound custom-shadow bg-white border border-black hover:bg-gray-100 
                      flex items-center justify-center w-10 md:w-12 h-10 md:h-12">
                <img src="<?= base_url('public/front/images/Vector.png'); ?>" 
                     alt="arrow" 
                     class="w-4 md:w-5">
            </a>
        
        </div>


        </div>
        <?php endif; ?>


        <!-- RIGHT SIDE — Blog #2 (Show only if exists) -->
       <!-- RIGHT SIDE — Blog #2 -->
<!-- RIGHT SIDE — SHOW MEDIA OF FIRST BLOG ONLY -->
<div class="relative h-80 lg:h-96 overflow-hidden flex items-center justify-center group">


<?php if (!empty($first)): ?>

    <?php 
    
        $mediaUrl = "";
        $isVideo  = false;
        $isAudio  = false;

        // IMAGE
        if ($first->content_type === 'image') {
            
            if (!empty($first->media_url)) {
                $mediaUrl = $s3Base . '/uploads/blogs/' . $first->media_url;
        
            } elseif (!empty($first->category->default_blog_image)) {
                $mediaUrl = $s3Base . '/uploads/categories/' . $first->category->default_blog_image;
        
            } else {
                $mediaUrl = $s3Base . '/uploads/blogs/default-blog.png';
            }


        }


        // VIDEO
        else if ($first->content_type == 'video') {

            $isVideo = true;

            if (strpos($first->media_url, 'youtube') !== false || strpos($first->media_url, 'youtu.be') !== false) {
                preg_match('/(?:youtu\.be\/|v=)([^&]+)/', $first->media_url, $match);
                $ytID = $match[1] ?? '';
                $mediaUrl = "https://img.youtube.com/vi/$ytID/maxresdefault.jpg";
            } else {
               $mediaUrl = $s3Base . '/uploads/blogs/' . $b->media_url;
            }
        }

        // AUDIO
        else if ($first->content_type == 'audio') {

            $isAudio = true;

            // 🎵 Spotify audio (USE SAVED THUMBNAIL)
            if (strpos($first->media_url, 'spotify.com') !== false) {

                $mediaUrl = !empty($first->spotify_thumbnail)
                    ? $first->spotify_thumbnail
                    : base_url('uploads/blogs/podcast.jpg');

            } else {
                $mediaUrl = base_url('uploads/blogs/podcast.jpg');
            }
        }

        // Reading Time
        $time = trim($first->reading_time ?? '');
        $showTime = ($time === "" || $time === null) ? "0 min read" : esc($time)." read";
    ?>
<?php if ( $first->content_type == 'audio'): ?>
    <!-- 🔥 BLUR BACKGROUND (ONLY AUDIO) -->
    <div class="absolute inset-0 bg-cover bg-center blur-bg"
         style="background-image: url('<?= $mediaUrl ?>');filter:blur(7px);">
    </div>
<?php endif; ?>
<a href="<?= base_url('blog/'.$first->slug) ?>" class="click-sound block w-full h-full relative z-10">

    <!-- IMAGE -->
   <img 
    src="<?= $mediaUrl ?>" 
    class="w-full h-80 lg:h-96 <?= $isAudio ? 'object-contain' : 'object-cover' ?> shadow relative"
    loading="lazy">

    <!-- HOVER BLACK OVERLAY -->
    <div class="absolute inset-0 bg-black bg-opacity-20 opacity-0 group-hover:opacity-60 transition duration-300"></div>

    <!-- TITLE + READING TIME -->
    <div class="absolute bottom-4 left-6 right-6 text-white drop-shadow-xl space-y-2 z-10">

        

        <div class="flex items-center gap-2 text-[15px] font-semibold">
            <img src="<?= base_url('public/icon/clock.png'); ?>"
                 class="w-4 h-4"
                 alt="Clock">
            <?= $showTime ?>
        </div>

    </div>

</a>


    <!-- TITLE -->
    <div class="mx-10 absolute bottom-8 text-white text-[22px] lg:text-[24px] font-[700] drop-shadow-xl z-10">
        <?= esc($first->title) ?>
    </div>

    <!-- VIDEO ICON -->
    <?php if ($isVideo): ?>
        <span class="post-format-icon absolute top-4 right-4">
            <a class="cs-format-video" href="<?= base_url('blog/'.$first->slug) ?>"></a>
        </span>
    <?php endif; ?>

    <!-- AUDIO ICON -->
  
<?php if ($isAudio): ?>
    <span class="click-sound post-format-icon absolute top-4 right-4 z-30">
        <a href="<?= base_url('blog/'.$first->slug) ?>"
           class="w-10 h-10 flex items-center justify-center rounded-full
                  bg-white/90 hover:bg-white transition">

            <img src="<?= base_url('public/front/music4.png') ?>"
                 class="w-6 h-6"
                 alt="Audio">
        </a>
    </span>
<?php endif; ?>

<?php else: ?>

    <p class="text-gray-400 text-center text-lg italic">No blog found.</p>

<?php endif; ?>

</div>



    </div>
</section>

<?php endif; ?>
<section class="bg-white">
<?php
function autoColor($name) {
    $hash = crc32($name);
    $color = sprintf('#%06X', $hash & 0xFFFFFF);
    return $color;
}
?>


<div class="px-8 lg:px-12 pt-4">
    <h1 class="text-[28px] lg:text-[30px] font-[500] text-black">
        <?= $category->name ?>
    </h1>

    <p class="text-gray-600 text-[14px] mt-1">
        <?= $totalpost ?> posts
    </p>
</div>
<hr class="mt-4 mx-6"/>
<?php if (!empty($subcategory)): ?>
    <div class="px-12 lg:px-14 mt-6">

    <h3 class="text-[20px] font-[600] text-black mb-4">Sub–Categories</h3>

    <div class="flex flex-wrap items-center gap-8">

        <?php 
            // Your required default colors
            $defaultColors = [
                '#1A99EE', // blue
                '#FEE253', // yellow
                '#FFB3FA', // pink
                '#DE3B6F', // red-pink
                '#B3A7D4', // purple
                '#FD894F'  // orange
            ];

            $index = 0;
        ?>

        <?php foreach ($subcategory as $sub): ?>

            <?php 
                $subUrl = base_url($menu->slug . '/' . $category->slug . '/' . implode('/', buildSubcategoryPath($sub->id)));

                // Use default 6 colors first
                if ($index < count($defaultColors)) {
                    $color = $defaultColors[$index];
                } else {
                    // Auto-generate next colors
                    $color = autoColor($sub->name);
                }

                $index++;
            ?>

            <a href="<?= $subUrl ?>" class="click-sound flex items-center gap-2">

                <!-- Color Box -->
                <div class="w-5 h-5 border border-black rounded-sm arrow-shadow" style="background: <?= $color ?>"></div>

                <!-- Subcategory Label -->
                <span class="text-[16px] font-[500] text-gray-900">
                    <?= $sub->name ?>
                </span>

            </a>

        <?php endforeach; ?>

    </div>

</div>
<?php endif; ?>
<?php if (!empty($blogs)): ?>

<div class="px-8 py-8 lg:py-12 lg:px-12 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10">

<?php foreach ($blogs as $b): ?>

    <?php
        $url       = base_url("blog/". $b->slug);
        $author    = $b->author_type == 'author' ? $b->author_name : $b->admin_name;
       
       if ($b->author_type === 'author') {
            // Author Image (S3)
            $authorImg = !empty($b->author_image)
                ? $s3Base . '/uploads/authors/' . $b->author_image
                : '';
        } else {
            // Admin Image (S3)
            $authorImg = !empty($b->admin_image)
                ? $s3Base . '/uploads/admin/' . $b->admin_image
                : '';
        }

        $date      = date('d M Y', strtotime($b->created_at));

        /* -------------------------
           DETECT MEDIA TYPE (IMAGE / VIDEO / AUDIO)
        ------------------------- */

        $mediaUrl = "";
        $isVideo  = false;
        $isAudio  = false;

        // IMAGE
        if ($b->content_type == 'image') {
            if (!empty($b->media_url)) {
            $mediaUrl = $s3Base . '/uploads/blogs/' . $b->media_url;
        
        } elseif (!empty($b->default_blog_image)) {
            $mediaUrl = $s3Base . '/uploads/categories/' . $b->default_blog_image;
        
        } else {
            $mediaUrl =$s3Base. '/uploads/blogs/default-blog.png';
        }

        }

        // VIDEO
        else if ($b->content_type == 'video') {
            $isVideo = true;

            // YouTube
            if (strpos($b->media_url, 'youtu') !== false) {
                preg_match('/(?:youtu\.be\/|v=)([^&]+)/', $b->media_url, $match);
                $ytID = $match[1] ?? '';
                $mediaUrl = "https://img.youtube.com/vi/$ytID/maxresdefault.jpg";
            } 
            // Uploaded video
            else {
                $mediaUrl = $s3Base . '/uploads/blogs/' . $b->media_url;

                
            }
        }

        // AUDIO
        else if ($b->content_type == 'audio') {
            $isAudio = true;
        
            // 🎵 Spotify audio (USE SAVED THUMBNAIL)
            if (strpos($b->media_url, 'spotify.com') !== false) {
        
                $mediaUrl = !empty($b->spotify_thumbnail)
                    ? $b->spotify_thumbnail
                    : base_url('public/front/images/audio-placeholder.jpg');
        
            } else {
                $mediaUrl ='';
            }
        }

    ?>

<div class="bg-white rounded-lg shadow-md overflow-hidden flex flex-col relative group">

    <!-- IMAGE WRAPPER (for overlay + hover effects) -->
<div class="relative group">
  <?php if ($isAudio): ?>
        <div class="absolute inset-0 bg-cover bg-center blur-bg"
             style="background-image: url('<?= $mediaUrl ?>');filter:blur(7px);">
        </div>
    <?php endif; ?>

    <!-- MAIN CLICKABLE MEDIA -->
    <a href="<?= $url ?>" class="click-sound block relative z-10">
    <!-- MAIN CLICKABLE MEDIA -->

        <?php if ($isVideo && strpos($b->media_url, 'youtu') === false): ?>

            <video 
                src="<?= $mediaUrl ?>"
                class="w-full h-56 object-fill pregnancy-image"
                preload="metadata"
                muted
                playsinline
                onloadedmetadata="this.currentTime = 0.1;"
                style="pointer-events:none;">
            </video>

        <?php elseif ($isAudio && strpos($b->media_url, 'spotify.com') === false): ?>

            <img src="<?= base_url('public/front/images/audio-placeholder.jpg') ?>"
                 class="w-full h-56 object-cover pregnancy-image">

        <?php else: ?>

              <!-- IMAGE / SPOTIFY -->
            <img src="<?= $mediaUrl ?>"
                 class="w-full h-56 <?= $isAudio ? 'object-contain' : 'object-cover' ?> pregnancy-image">

        <?php endif; ?>

        <!-- HOVER OVERLAY -->
        <div class="absolute inset-0 bg-black/0 group-hover:bg-black/40 transition"></div>

        <!-- READING TIME -->
        <div class="absolute bottom-3 left-3 flex items-center gap-2 text-white 
                    text-[15px] font-semibold drop-shadow-md opacity-0 
                    group-hover:opacity-100 transition z-20">
            <img src="<?= base_url('public/icon/clock.png'); ?>" class="w-5 h-5">
            <?= !empty($b->reading_time) ? esc($b->reading_time).' read' : '1 min read'; ?>
        </div>
    </a>

    <!-- 🎥 VIDEO ICON -->
    <?php if ($isVideo): ?>
        <span class="click-sound post-format-icon absolute top-3 right-3">
            <a class="cs-format-video" href="<?= $url ?>"></a>
        </span>
    <?php endif; ?>

    <!-- 🎵 AUDIO ICON -->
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
            <!--<a href="<?= base_url($cat->menu_slug . '/' . $cat->slug) ?>"-->
            <!--   class="click-sound flex items-center gap-1 md:gap-2 hover:text-gray-700">-->
            <!--    <div class="w-6 h-5 bg-[#FEE253] border border-black arrow-shadow"></div>-->
            <!--    <span class="text-[15px] font-[500] text-gray-900">-->
            <!--        <?= esc($cat->name) ?>-->
            <!--    </span>-->
            <!--</a>-->
        <?php endforeach; ?>
    <?php endif; ?>

    <!-- SUBCATEGORIES -->
    <?php if (!empty($b->subcategories)): ?>
        <?php foreach ($b->subcategories as $sub): ?>
            <?php 
                // We need to build the correct path for each subcategory
                // For performance, we'll assume they belong to the current category if not found, 
                // but let's try to be accurate if possible.
                // In category.php, we have $db available.
                $subCatData = $db->table('pp_subcategories sc')
                    ->select('c.slug as cat_slug, m.slug as menu_slug')
                    ->join('pp_categories c', 'c.id = sc.category_id')
                    ->join('pp_menus m', 'm.id = c.menu_id')
                    ->where('sc.id', $sub->id)
                    ->get()
                    ->getRow();
                
                $scUrl = base_url(($subCatData->menu_slug ?? $menu->slug) . '/' . ($subCatData->cat_slug ?? $category->slug) . '/' . implode('/', buildSubcategoryPath($sub->id)));
            ?>
            <!--<a href="<?= $scUrl ?>"-->
            <!--   class="click-sound flex items-center gap-1 md:gap-2 hover:text-gray-700">-->
            <!--    <div class="w-6 h-5 bg-[#1a99ee] border border-black arrow-shadow"></div>-->
            <!--    <span class="text-[15px] font-[500] text-gray-900">-->
            <!--        <?= esc($sub->name) ?>-->
            <!--    </span>-->
            <!--</a>-->
        <?php endforeach; ?>
    <?php endif; ?>

</div>

        <!-- TITLE -->
        <a href="<?= $url ?>" class="contents">
            <p class="click-sound contents text-[18px] lg:text-[20px] font-[400] text-black leading-snug mb-4 hover:text-gray-700">
                <?= $b->title ?>
            </p>
        </a>

<?php
$shortDesc = !empty($b->short_description)
    ? $b->short_description
    : strip_tags($b->description ?? '');
?>

<p class="text-[15px] text-gray-700 mt-1">
  <?= esc($shortDesc) ?>
</p>

        <!-- AUTHOR + READ MORE -->
        <div class="mt-auto">
            <div class="flex items-center gap-3 mb-2">
                
                <?php 
                    $authorSlug = strtolower(str_replace(' ', '-', trim($author)));
                    $uniqueAuthorSlug = $authorSlug . '-' . $b->author_id . '-' . $b->author_type;
                    $authorLink = base_url('author/' . $uniqueAuthorSlug);
                ?>
        
                <!-- CLICKABLE IMAGE -->
                <a href="<?= $authorLink ?>">
                    <img src="<?= $authorImg ?>" class="click-sound w-10 h-10 rounded-full object-cover">
                </a>
        
                <div>
                    <!-- CLICKABLE AUTHOR NAME -->
                    <a href="<?= $authorLink ?>" 
                       class="click-sound font-[500] text-gray-900 text-[16px] hover:text-gray-700">
                        <?= $author ?>
                    </a>
        
                    <span class="px-2 text-gray-600 text-[14px]">
                        <?= $date ?>
                    </span>
                </div>
        
            </div>


            <a href="<?= $url ?>" class="click-sound text-black underline text-[16px] font-[500] hover:text-gray-700">Read More</a>
        </div>

    </div>

</div>

<?php endforeach; ?>

</div>
<?php else: ?>

<div class="px-8 py-12 text-center">
    <p class="text-[20px] font-[500] text-gray-600">No blogs found.</p>
</div>

<?php endif; ?>



</section>
<?php if (!empty($totalPages) && $totalPages > 1): ?>

<div class="bg-white flex justify-center mt-4 mb-4 py-4 items-center gap-4 text-[16px] font-[500]">

    <!-- Previous -->
    <?php if ($page > 1): ?>
        <a href="?page=<?= $page - 1 ?>" class="click-sound text-black hover:underline">
            ← Previous
        </a>
    <?php else: ?>
        <span class="text-gray-400">← Previous</span>
    <?php endif; ?>


    <!-- PAGE NUMBERS -->
    <div class="flex items-center gap-4">

        <?php for ($i = 1; $i <= $totalPages; $i++): ?>

            <?php
            // Show only:
            // - first page
            // - last page
            // - current page
            // - pages around current page
            // - ellipsis between gaps
            if (
                $i == 1 ||
                $i == $totalPages ||
                abs($i - $page) <= 1
            ):
            ?>

                <?php if ($i == $page): ?>
                    <span class="text-black font-bold"><?= $i ?></span>
                <?php else: ?>
                    <a href="?page=<?= $i ?>" class="click-sound text-black hover:underline"><?= $i ?></a>
                <?php endif; ?>

            <?php
            // Add ellipsis when there is a gap
            elseif ($i == 2 && $page > 3):
                ?>
                <span class="text-gray-400">…</span>

            <?php elseif ($i == $totalPages - 1 && $page < $totalPages - 2): ?>
                <span class="text-gray-400">…</span>

            <?php endif; ?>

        <?php endfor; ?>

    </div>


    <!-- Next -->
    <?php if ($page < $totalPages): ?>
        <a href="?page=<?= $page + 1 ?>" class="click-sound text-black hover:underline">
            Next →
        </a>
    <?php else: ?>
        <span class="text-gray-400">Next →</span>
    <?php endif; ?>

</div>

<?php endif; ?>

<?= $this->include('frontend/include/footer'); ?>

<?= $this->include('frontend/include/footerjs'); ?>








</body>
</html>














