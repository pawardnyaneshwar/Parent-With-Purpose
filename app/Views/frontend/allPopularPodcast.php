<?= $this->include('frontend/include/head'); ?>
<?= $this->include('frontend/include/navbar'); ?>

<?php

$s3Base = rtrim(getenv('AWS_S3_URL'), '/');

// Define autoColor function at the VERY BEGINNING of block text-[13px] text-gray-600the view
function autoColor($name) {
    $hash = crc32($name);
    $color = sprintf('#%06X', $hash & 0xFFFFFF);
    return $color;
}

// Build breadcrumb labels using fullPath
$breadcrumbNames = [];

// Load each slug's real name from database (safe)
$db = \Config\Database::connect();
foreach ($fullPath as $slug) {
    $row = $db->table('pp_subcategories')
             ->where('slug', $slug)
             ->get()
             ->getRow();
    if ($row) {
        $breadcrumbNames[] = $row->name;
    }
}

// Build any unlimited depth URL
function buildPath($menuSlug, $categorySlug, $fullPath, $extra = '')
{
    $url = $menuSlug . '/' . $categorySlug;

    if (!empty($fullPath)) {
        $url .= '/' . implode('/', $fullPath);
    }

    if (!empty($extra)) {
        $url .= '/' . $extra;
    }

    return base_url($url);
}
?>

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

<section class="w-full bg-[#FBF8F5] py-12">
    <div class="max-w-7xl mx-auto grid grid-cols-1 md:grid-cols-2 gap-10 px-4">

        <!-- LEFT SIDE — Hero (first blog) -->
        <?php if (!empty($first)): ?>
        <div class="flex flex-col justify-center">

            <h2 class="text-[28px] lg:text-[35px] font-[500] text-black leading-tight">
                <?= esc($first->title) ?>
            </h2>

            <p class="text-gray-600 text-18 lg:text-[20px] font=[400] mt-4 leading-relaxed">
                <?= esc($first->short_description) ?>
            </p>

            <div class="flex items-center gap-3 mt-6">

  <?php
    // Get author name
    $author = ($first->author_type == 'author')
        ? ($first->author_name ?? '')
        : ($first->admin_name ?? '');

    // Generate slug
    $authorSlug = strtolower(str_replace(' ', '-', trim($author)));

    // Build full author URL
    $uniqueAuthorSlug = $authorSlug . '-' . $first->author_id . '-' . $first->author_type;
    $authorLink = base_url('author/' . $uniqueAuthorSlug);

    // Get author image according to type
    if ($first->author_type == 'author') {
        // For authors - check if profile_image exists in the data
        if (!empty($first->author_image)) {
            $authorImg = $s3Base.'/uploads/authors/' . $first->author_image;
        } else {
            $authorImg = base_url('public/front/images/default-profile.png');
        }
    } else {
        // For admins - check if profile_image exists in the data
        if (!empty($first->admin_image)) {
            $authorImg = $s3Base.'/uploads/admin/' . $first->admin_image;
        } else {
            $authorImg = base_url('public/front/images/default-profile.png');
        }
    }
?>

<!-- CLICKABLE IMAGE -->
<a href="<?= $authorLink ?>">
    <img src="<?= $authorImg ?>"
         class="click-sound w-10 h-10 rounded-full object-cover">
</a>


    <div>
        <p class="font-medium text-black text-[16px]">

            <!-- CLICKABLE AUTHOR NAME -->
            <a href="<?= $authorLink ?>" 
               class="click-sound font-[500] text-gray-900 text-[16px] hover:text-gray-700">
                <?= esc($author) ?>
            </a>

            <span class="mx-2 text-[14px] font-[500] text-gray-500">
                <?= date('d M Y', strtotime($first->created_at)) ?>
            </span>
        </p>
    </div>

</div>


            <!-- Button Group -->
            <div class="flex items-center justify-start md:justify-start gap-3 mt-6">
                <a href="<?= base_url('blog/'.$first->slug) ?>"
                   class="all-btn click-sound custom-shadow bg-[#FEE253] text-[15px] md:text-[17px] hover:bg-yellow-400 
                          text-black font-[400] px-5 py-2.5 md:py-3 h-10 md:h-12 flex items-center">
                    Continue Reading
                </a>

                <a href="<?= base_url('blog/'.$first->slug) ?>"
                   class="all-btn click-sound custom-shadow bg-white border border-black hover:bg-gray-100 
                          flex items-center justify-center w-10 md:w-12 h-10 md:h-12">
                    <img src="<?= base_url('public/front/images/Vector.png'); ?>" alt="arrow" class="w-4 md:w-5">
                </a>
            </div>

        </div>
        <?php endif; ?>

        <!-- RIGHT SIDE — Media for first blog -->
<div class="relative min-h-80 flex items-center justify-center group">
<?php if (!empty($first)): ?>

    <?php
        $mediaUrl = '';
        $isVideo = false;
        $isAudio = false;

        if ($first->content_type == 'image') {

    if (!empty($first->media_url)) {
        $mediaUrl = $s3Base . '/uploads/blogs/' . $first->media_url;

    } elseif (!empty($first->default_blog_image)) {
        $mediaUrl = $s3Base . '/uploads/categories/' . $first->default_blog_image;

    } else {
        $mediaUrl = $s3Base . '/uploads/blogs/default-blog.png';
    }
          

        } elseif ($first->content_type == 'video') {

            $isVideo = true;

            if (strpos($first->media_url, 'youtu') !== false) {
                preg_match('/(?:youtu\.be\/|v=)([^&]+)/', $first->media_url, $match);
                $ytID = $match[1] ?? '';
                $mediaUrl = "https://img.youtube.com/vi/$ytID/maxresdefault.jpg";
            } else {
                // Uploaded video
                $mediaUrl = $s3Base.'/uploads/blogs/' . $first->media_url;
            }

        }elseif ($first->content_type === 'audio') {

            $isAudio = true;
        
            // 1️⃣ If Spotify thumbnail is already stored in DB
            if (!empty($first->spotify_thumbnail)) {
                $mediaUrl = $first->spotify_thumbnail;
        
            }
            // 2️⃣ Spotify link but thumbnail missing
            elseif (!empty($first->media_url) && strpos($first->media_url, 'spotify.com') !== false) {
                $mediaUrl = base_url('uploads/blogs/podcast.jpg');
        
            }
            // 3️⃣ Normal audio fallback
            else {
                $mediaUrl = base_url('uploads/blogs/podcast.jpg');
            }
        }


        $time = trim($first->reading_time ?? '');
        $showTime = ($time === "" || $time === null) ? "0 min read" : esc($time) ." read";
    ?>

<?php if ($isAudio): ?>
    <!-- 🔥 BLUR BACKGROUND -->
    <div class="absolute inset-0 bg-cover bg-center blur-bg"
         style="background-image: url('<?= $mediaUrl ?>');filter:blur(7px);">
    </div>
<?php endif; ?>
    <!-- MEDIA OUTPUT (VIDEO / IMAGE / AUDIO) -->
    <?php if ($isVideo && strpos($first->media_url, 'youtu') === false): ?>

        <!-- UPLOADED VIDEO → paused preview -->
        <video 
            src="<?= $mediaUrl ?>"
            class="w-full h-80 lg:h-96 object-cover shadow"
            preload="metadata"
            muted
            playsinline
            onloadedmetadata="this.currentTime = 0.1;"
            style="pointer-events: none;">
        </video>

    <?php elseif ($isAudio && strpos($first->media_url, 'spotify.com') === false): ?>

        <!-- UPLOADED AUDIO → placeholder -->
        <img 
            src="<?= base_url('uploads/blogs/podcast.jpg') ?>" 
            class="w-full h-80 lg:h-96 object-cover shadow">

    <?php else: ?>

        <!-- IMAGE / YOUTUBE THUMBNAIL / SPOTIFY THUMBNAIL -->
       <img 
    src="<?= $mediaUrl ?>" 
    class="w-full h-80 lg:h-96 <?= $isAudio ? 'object-contain' : 'object-cover' ?> shadow relative">

    <?php endif; ?>


    <!-- OVERLAY -->
    <div class="absolute w-full h-80 lg:h-96 self-center  inset-0 bg-black bg-opacity-20 opacity-0 group-hover:opacity-100 transition duration-300"></div>

    <!-- READING TIME -->
    <div class="absolute bottom-4 left-6 flex items-center gap-2 
                text-white text-[16px] font-semibold drop-shadow-md">

        <img src="<?= base_url('public/icon/clock.png'); ?>"
             class="w-5 h-5 object-contain">

        <?= $showTime ?>
    </div>

    <!-- VIDEO / AUDIO ICON -->
    <?php if ($isVideo): ?>
        <span class="click-sound post-format-icon absolute top-4 right-4">
            <a class="cs-format-video" href="<?= base_url('blog/'.$first->slug) ?>"></a>
        </span>
    <?php endif; ?>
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

<section class="bg-white">
<div class="px-8 lg:px-12 pt-4">
    <h1 class="text-[28px] lg:text-[30px] font-[500] text-black">
        <?php 
        if (!empty($allSubLevels) && is_array($allSubLevels) && count($allSubLevels) > 0) {
            $lastSub = end($allSubLevels);
            echo esc($lastSub->name);
        } elseif (!empty($subcategory)) {
            echo esc($subcategory->name);
        } else {
            echo esc($category->name ?? 'Subcategory');
        }
        ?>
    </h1>

    <p class="text-gray-600 text-[14px] mt-1">
        <?= esc($totalPosts ?? 0) ?> posts
    </p>
</div>

<hr class="mt-4 mx-6"/>

<?php if (!empty($blogs) || !empty($first)): ?>
<div class="px-8 py-8 lg:py-12 lg:px-12 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10">

<?php foreach ($blogs as $index => $b): ?>

<?php
    // 🎨 BACKGROUND COLOR LOGIC (ONLY NEW PART)
   

    $url  = base_url('blog/' . $b->slug);
    $date = date('d M Y', strtotime($b->created_at));

    $mediaUrl = "";
    $isVideo  = false;
    $isAudio  = false;

    if ($b->content_type == 'image') {
        
    if (!empty($b->media_url)) {
        $mediaUrl = $s3Base . '/uploads/blogs/' . $b->media_url;

    } elseif (!empty($b->default_blog_image)) {
        $mediaUrl = $s3Base . '/uploads/categories/' . $b->default_blog_image;

    } else {
        $mediaUrl = $s3Base . '/uploads/blogs/default-blog.png';
    }
    } elseif ($b->content_type == 'video') {
        $isVideo = true;
        if (strpos($b->media_url, 'youtu') !== false) {
            preg_match('/(?:youtu\.be\/|v=)([^&]+)/', $b->media_url, $match);
            $mediaUrl = "https://img.youtube.com/vi/".($match[1] ?? '')."/maxresdefault.jpg";
        } else {
            $mediaUrl = $s3Base.'/uploads/blogs/' . $b->media_url;
        }
    } elseif ($b->content_type == 'audio') {
        $isAudio = true;
        $mediaUrl = !empty($b->spotify_thumbnail)
            ? $b->spotify_thumbnail
            : base_url('uploads/blogs/podcast.jpg');
    }
?>

<!-- CARD -->
<div class="rounded-lg shadow-md overflow-hidden flex flex-col relative"
     style="background-color: #ffffff;">

<div class="relative group">
      <!-- 🔥 BLUR BACKGROUND (ONLY AUDIO) -->
    <?php if ($isAudio): ?>
        <div class="absolute inset-0 bg-cover bg-center blur-bg"
             style="background-image: url('<?= $mediaUrl ?>');filter:blur(7px);">
        </div>
    <?php endif; ?>

    <!-- MAIN CLICKABLE MEDIA -->
    <a href="<?= $url ?>" class="click-sound block relative z-10">
 

<?php if ($isVideo && strpos($b->media_url, 'youtu') === false): ?>
    <video src="<?= $mediaUrl ?>" class="w-full h-56 object-cover" muted preload="metadata"></video>
<?php else: ?>
    <img src="<?= $mediaUrl ?>"
                 class="w-full h-56 <?= $isAudio ? 'object-contain' : 'object-cover' ?> pregnancy-image">
<?php endif; ?>

<div class="absolute inset-0 bg-black bg-opacity-20 opacity-0 group-hover:opacity-60 transition"></div>


 <div class="absolute bottom-3 left-3 flex items-center gap-2 text-white 
                    text-[15px] font-semibold drop-shadow-md opacity-0 
                    group-hover:opacity-100 transition-all duration-300 z-20">

            <img src="<?= base_url('public/icon/clock.png'); ?>" class="w-5 h-5 object-contain">
            <?= !empty($b->reading_time) ? esc($b->reading_time) . " read" : "1 min read"; ?>
        </div>
        </a>
        <?php if ($isVideo): ?>
<span class="click-sound post-format-icon absolute top-3 right-3">
    <a class="cs-format-video" href="<?= $url ?>"></a>
</span>
<?php endif; ?>

<?php if ($isAudio): ?>
    <span class="click-sound post-format-icon absolute top-3 right-3 z-30">
        <a href="<?= $url ?>"
           class="w-10 h-10 flex items-center justify-center rounded-full bg-white/90 transition">
            <img src="<?= base_url('public/front/music4.png') ?>" class="w-6 h-6" alt="Audio">
        </a>
    </span>
<?php endif; ?>
</div>

<div class="p-4 flex flex-col flex-grow">

<!-- CATEGORY TAGS -->
<div class="flex items-center gap-2 md:gap-4 mb-3 flex-wrap">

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

    <!-- ALL SUBCATEGORIES -->
    <?php if (!empty($b->subcategories)): ?>
        <?php foreach ($b->subcategories as $sc): ?>
            <?php 
                // We need $db in allPopularPodcast.php too
                $subCatData = $db->table('pp_subcategories sc')
                    ->select('c.slug as cat_slug, m.slug as menu_slug')
                    ->join('pp_categories c', 'c.id = sc.category_id')
                    ->join('pp_menus m', 'm.id = c.menu_id')
                    ->where('sc.id', $sc->id)
                    ->get()
                    ->getRow();
                
                $scUrl = base_url(($subCatData->menu_slug ?? $b->menuSlug) . '/' . ($subCatData->cat_slug ?? $b->category->slug) . '/' . implode('/', buildSubcategoryPath($sc->id)));
            ?>
            <!--<a href="<?= $scUrl ?>"-->
            <!--   class="click-sound flex items-center gap-1 md:gap-2 hover:text-gray-700">-->
            <!--    <div class="w-6 h-5 bg-[#1a99ee] border border-black arrow-shadow"></div>-->
            <!--    <span class="text-[15px] font-[500] text-gray-900">-->
            <!--        <?= esc($sc->name) ?>-->
            <!--    </span>-->
            <!--</a>-->
        <?php endforeach; ?>
    <?php endif; ?>

</div>

<a href="<?= $url ?>" class="click-sound contents">
    <p class="contents text-[18px] lg:text-[20px] font-[400] text-black mb-4 hover:text-gray-700">
        <?= esc($b->title) ?>
    </p>
</a>
<?php
                $shortDesc = !empty($b->short_description)
                    ? $b->short_description
                    : strip_tags($b->description ?? '');
                ?>
                
                <p class="text-[15px] text-gray-700 my-1">
                  <?= esc($shortDesc) ?>
                </p>
<!-- AUTHOR -->
<?php
$author = $b->author_type === 'author'
    ? $b->author_name
    : $b->admin_name;

$authorImg = '';

if ($b->author_type === 'author' && !empty($b->author_image)) {
    $authorImg = $s3Base.'/uploads/authors/'.$b->author_image;
} elseif ($b->author_type === 'admin' && !empty($b->admin_image)) {
    $authorImg = $s3Base.'/uploads/admin/'.$b->admin_image;
} else {
    $authorImg = base_url('public/front/images/default-profile.png');
}

$authorSlug = strtolower(str_replace(' ', '-', trim($author)));
$authorLink = base_url("author/{$authorSlug}-{$b->author_id}-{$b->author_type}");
?>


<div class="flex items-center gap-3 mt-auto">
<a href="<?= $authorLink ?>">
    <img src="<?= $authorImg ?>" class="click-sound w-10 h-10 rounded-full object-cover">
</a>
<div>
    <a href="<?= $authorLink ?>" class="click-sound font-[500] text-[15px] hover:text-gray-700"><?= esc($author) ?></a>
    <span class="px-2 text-gray-600 text-[14px]"><?= $date ?></span>
</div>
</div>

<a href="<?= $url ?>" class="click-sound mt-2 underline text-[16px] font-[500] hover:text-gray-700">Read More</a>

</div>
</div>

<?php endforeach; ?>
</div>

<?php else: ?>
<div class="px-8 py-12 text-center text-gray-600">No blogs found.</div>
<?php endif; ?>
</section>

<!-- PAGINATION -->
<?php if (!empty($totalPages) && $totalPages > 1): ?>
    <div class="px-8 py-4 flex justify-center">
        <nav class="flex items-center space-x-2">
            <?php if ($page > 1): ?>
                <a href="?page=<?= $page - 1 ?>" class="click-sound px-3 py-2 border rounded hover:bg-gray-100">Previous</a>
            <?php endif; ?>
            
            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                <a href="?page=<?= $i ?>" 
                   class="click-sound px-3 py-2 border rounded <?= $i == $page ? 'bg-blue-500 text-white' : 'hover:bg-gray-100' ?>">
                    <?= $i ?>
                </a>
            <?php endfor; ?>
            
            <?php if ($page < $totalPages): ?>
                <a href="?page=<?= $page + 1 ?>" class="click-sound px-3 py-2 border rounded hover:bg-gray-100">Next</a>
            <?php endif; ?>
        </nav>
    </div>
<?php endif; ?>

<?= $this->include('frontend/include/footer'); ?>
<?= $this->include('frontend/include/footerjs'); ?>
</body>
</html>