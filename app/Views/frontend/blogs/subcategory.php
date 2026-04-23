<?= $this->include('frontend/include/head'); ?>

<?= $this->include('frontend/include/navbar'); ?>

<?php
$s3Base = rtrim(getenv('AWS_S3_URL'), '/');
$defaultProfile = base_url('public/front/images/default-profile.png');
$audioPlaceholder = base_url('public/front/images/audio-placeholder.jpg');

// Define autoColor function at the VERY BEGINNING of the view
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
        <!-- If there are no blogs, show centered message -->
        <?php if (empty($first)): ?>
        <div class="col-span-2 flex items-center justify-center h-96 text-center">
            <p class="text-gray-400 text-lg italic">
                No blogs found.
            </p>
        </div>
        
        <?php else: ?>
        <!-- LEFT SIDE â€” Hero (first blog) -->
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
                if ($first->author_type == 'author') {
                    // Author image from pp_authors table
                    $authorImg = !empty($first->author_image)
                        ? $s3Base . '/' .'uploads/authors/' . $first->author_image
                        : base_url('public/front/images/default-profile.png');
                } else {
                    // Admin image from pp_admin
                    $authorImg = !empty($first->admin_image)
                        ? $s3Base . '/' .'uploads/admin/' . $first->admin_image
                        : base_url('public/front/images/default-profile.png');
                }
        // Generate slug
        $authorSlug = strtolower(str_replace(' ', '-', trim($author)));

        // Build full author URL
        $uniqueAuthorSlug = $authorSlug . '-' . $first->author_id . '-' . $first->author_type;
        $authorLink = base_url('author/' . $uniqueAuthorSlug);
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

        <!-- RIGHT SIDE â€” Media for first blog -->
        <div class="relative h-80 lg:h-96 flex items-center justify-center group overflow-hidden">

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
                $mediaUrl = $s3Base. '/uploads/blogs/default-blog.png';
            }

                } elseif ($first->content_type == 'video') {
                    $isVideo = true;

                    if (strpos($first->media_url, 'youtu') !== false) {
                        preg_match('/(?:youtu\.be\/|v=)([^&]+)/', $first->media_url, $match);
                        $ytID = $match[1] ?? '';
                        $mediaUrl = "https://img.youtube.com/vi/$ytID/maxresdefault.jpg";
                    } else {
                        $mediaUrl = $s3Base . '/' .'uploads/blogs/' . $first->media_url;
                    }

                } elseif ($first->content_type == 'audio') {
                    $isAudio = true;

                    $mediaUrl = !empty($first->spotify_thumbnail)
                        ? $first->spotify_thumbnail
                        : base_url('public/front/images/audio-placeholder.jpg');
                }

                $time = trim($first->reading_time ?? '');
                $showTime = $time ? esc($time) . ' read' : '0 min read';
            ?>

         <?php if ($isAudio): ?>
        <div class="absolute inset-0 bg-cover bg-center blur-bg"
             style="background-image: url('<?= $mediaUrl ?>');filter:blur(7px);">
        </div>
    <?php endif; ?>

    <!-- ✅ IMAGE CLICKABLE -->
    <a href="<?= base_url('blog/'.$first->slug) ?>" class="click-sound block w-full h-full relative z-10">


                <?php if ($isVideo && strpos($first->media_url, 'youtu') === false): ?>

                    <video
                        src="<?= $mediaUrl ?>"
                        class="w-full h-80 lg:h-96 object-cover shadow"
                        preload="metadata"
                        muted
                        playsinline
                        onloadedmetadata="this.currentTime = 0.1;"
                        style="pointer-events:none;">
                    </video>

                <?php else: ?>

                     <img
                src="<?= $mediaUrl ?>"
                class="w-full h-80 lg:h-96 <?= $isAudio ? 'object-contain' : 'object-cover' ?> shadow">

                <?php endif; ?>

                <!-- OVERLAY -->
                <div class="absolute inset-0 bg-black bg-opacity-20 opacity-0 
                            group-hover:opacity-100 transition duration-300"></div>

                <!-- READING TIME -->
                <div class="absolute bottom-4 left-6 flex items-center gap-2 
                            text-white text-[16px] font-semibold drop-shadow-md z-20">
                    <img src="<?= base_url('public/icon/clock.png'); ?>" class="w-5 h-5">
                    <?= $showTime ?>
                </div>

            </a>

            <!-- ðŸŽ¥ VIDEO ICON (OUTSIDE IMAGE LINK) -->
            <?php if ($isVideo): ?>
                <span class="click-sound post-format-icon absolute top-4 right-4 z-30">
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


        </div>
        <?php endif; ?>

    </div>
</section>
<section class="bg-white">
<div class="px-8 lg:px-12 pt-4">
    <h1 class="text-[28px] lg:text-[30px] font-[500] text-black">
        <?php 
        // Safely get the last subcategory name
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

<?php if (!empty($childSubcategories)): ?>
<div class="px-12 lg:px-14 mt-6">
    <h3 class="text-[20px] font-[600] text-black mb-4">Subâ€“Categories</h3>

    <div class="flex flex-wrap items-center gap-8">
        <?php 
            $defaultColors = ['#1A99EE','#FEE253','#FFB3FA','#DE3B6F','#B3A7D4','#FD894F'];
            $index = 0;
        ?>

        <?php foreach ($childSubcategories as $sub): ?>
            <?php 
                $color = $defaultColors[$index] ?? autoColor($sub->name);
                $index++;

                // next level path
                $subUrl = buildPath($menuSlug, $category->slug, $fullPath, $sub->slug);
            ?>
            <a href="<?= $subUrl ?>" class="flex items-center gap-2">
                <div class="click-sound w-5 h-5 border border-black rounded-sm arrow-shadow"
                     style="background: <?= $color ?>"></div>
                <span class="text-[16px] font-[500] text-gray-900"><?= esc($sub->name) ?></span>
            </a>
        <?php endforeach; ?>
    </div>
</div>
<?php endif; ?>


<!-- BLOG GRID OR "No blogs found" -->
<?php if (!empty($blogs) || !empty($first)): ?>
    <div class="px-8 py-8 lg:py-12 lg:px-12 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10">

    <?php
    // show first (hero) also as a card if you want it repeated; if you want to exclude it from the grid, only loop $blogs
    // Here we'll include $blogs (which are items AFTER $first)
    foreach ($blogs as $b):
        $url       = base_url('blog/' . $b->slug); // Changed to direct blog URL
        $author    = $b->author_type == 'author' ? $b->author_name : $b->admin_name;
        $authorImg = base_url('public/front/images/default-profile.png');
           if ($b->author_type == 'author') {
                    // Author image from pp_authors table
                    $authorImg = !empty($b->author_image)
                        ? $s3Base . '/' .'uploads/authors/' . $b->author_image
                        : base_url('public/front/images/default-profile.png');
                } else {
                    // Admin image from pp_admin
                    $authorImg = !empty($b->admin_image)
                        ? $s3Base . '/' .'uploads/admin/' . $b->admin_image
                        : base_url('public/front/images/default-profile.png');
                }
        $date      = date('d M Y', strtotime($b->created_at));

        $mediaUrl = "";
        $isVideo  = false;
        $isAudio  = false;

        if ($b->content_type == 'image') {
             if (!empty($b->media_url)) {
                $mediaUrl = $s3Base . '/uploads/blogs/' . $b->media_url;
        
            } elseif (!empty($b->default_blog_image)) {
                $mediaUrl = $s3Base . '/uploads/categories/' . $b->default_blog_image;
        
            } else {
                 $mediaUrl = $s3Base. '/uploads/blogs/default-blog.png';
            }
        } elseif ($b->content_type == 'video') {
            $isVideo = true;
            if (strpos($b->media_url, 'youtu') !== false) {
                preg_match('/(?:youtu\.be\/|v=)([^&]+)/', $b->media_url, $match);
                $ytID = $match[1] ?? '';
                $mediaUrl = "https://img.youtube.com/vi/$ytID/maxresdefault.jpg";
            } else {
                $mediaUrl = $s3Base . '/' .'uploads/blogs/' . $b->media_url;
            }
        } elseif ($b->content_type == 'audio') {

            $isAudio = true;
        
            // ðŸŽµ Spotify audio (USE SAVED THUMBNAIL)
            if (strpos($b->media_url, 'spotify.com') !== false) {
        
                $mediaUrl = !empty($b->spotify_thumbnail)
                    ? $b->spotify_thumbnail
                    : base_url('public/front/images/audio-placeholder.jpg');
        
            } else {
                $mediaUrl = '';
            }
        }

        
       

    ?>
        <div class="bg-white rounded-lg shadow-md overflow-hidden flex flex-col relative">
            
<div class="relative group">
      <!-- 🔥 BLUR BACKGROUND (ONLY AUDIO) -->
    <?php if ($isAudio): ?>
        <div class="absolute inset-0 bg-cover bg-center blur-bg"
             style="background-image: url('<?= $mediaUrl ?>');filter:blur(7px);">
        </div>
    <?php endif; ?>

    <a href="<?= $url ?>" class="click-sound block relative z-10">

    <?php if ($isVideo && strpos($b->media_url, 'youtu') === false): ?>

        <!-- UPLOADED VIDEO â†’ show paused frame, not playable -->
        <video 
            src="<?= $mediaUrl ?>"
            class="w-full h-56 object-fill pregnancy-image"
            preload="metadata"
            muted
            playsinline
            onloadedmetadata="this.currentTime = 0.1;"
            style="pointer-events: none;">
        </video>

    <?php elseif ($isAudio && strpos($b->media_url, 'spotify.com') === false): ?>

        <!-- UPLOADED AUDIO â†’ show placeholder -->
        <img 
            src="<?= base_url('public/front/images/audio-placeholder.jpg') ?>" 
            class="w-full h-56 object-fill pregnancy-image">

    <?php else: ?>

        <!-- NORMAL IMAGE, YOUTUBE THUMBNAIL, SPOTIFY THUMBNAIL -->
        <img 
            src="<?= $mediaUrl ?>" 
            class="w-full h-56 <?= $isAudio ? 'object-contain' : 'object-fill' ?> pregnancy-image">

    <?php endif; ?>


    <!-- BLACK OVERLAY ON HOVER -->
    <div class="absolute inset-0 bg-black bg-opacity-20 opacity-0 group-hover:opacity-60 transition duration-300"></div>

    <!-- ICONS -->
  

    <!-- READING TIME -->
    <div class="absolute bottom-2 left-2 flex items-center gap-2 text-white text-[14px] font-semibold drop-shadow-md
                opacity-0 group-hover:opacity-100 transition duration-300">
        <img src="<?= base_url('public/icon/clock.png'); ?>" class="w-4 h-4 object-contain">
        <?= ($b->reading_time ? esc($b->reading_time) . ' read' : '1 min read') ?>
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
<?php
if (!function_exists('correctSubUrl')) {

    function correctSubUrl($menuSlug, $categorySlug, $allSubLevels, $bSlug)
    {
        // Convert allSubLevels to an array of slugs properly
        $levels = [];
        foreach ($allSubLevels as $lvl) {
            if (is_object($lvl)) {
                $levels[] = $lvl->slug;
            } elseif (is_string($lvl)) {
                $levels[] = $lvl;
            }
        }

        // ---------- CASE 1: Blog is from deepest level ----------
        if ($bSlug === end($levels)) {
            return base_url($menuSlug . '/' . $categorySlug . '/' . implode('/', $levels));
        }

        // ---------- CASE 2: Blog is from PARENT level ----------
        if (in_array($bSlug, $levels)) {
            $index = array_search($bSlug, $levels);
            $newPath = array_slice($levels, 0, $index + 1);
            return base_url($menuSlug . '/' . $categorySlug . '/' . implode('/', $newPath));
        }

        // ---------- CASE 3: Blog is from CHILD level ----------
        $newPath = $levels;
        $newPath[] = $bSlug;

        return base_url($menuSlug . '/' . $categorySlug . '/' . implode('/', $newPath));
    }
}

?>


      

<?php
// PARENT DATA SAFE
$parentName = $allSubLevels[count($allSubLevels)-2]->name ?? null;
$parentSlug = $allSubLevels[count($allSubLevels)-2]->slug ?? null;

$parentUrl = null;
if ($parentSlug) {
    $parentUrl = correctSubUrl($menuSlug, $category->slug, $allSubLevels, $parentSlug);
}
?>

<!-- BOTH TAGS IN SAME ROW -->
<div class="flex flex-wrap gap-2 md:gap-4 mb-3">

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

    <!-- ALL BLOG SUBCATEGORIES -->
    <?php if (!empty($b->subcategories)): ?>
        <?php foreach ($b->subcategories as $sc): ?>
            <?php 
                // Build correct path for each subcategory
                $subCatData = $db->table('pp_subcategories sc')
                    ->select('c.slug as cat_slug, m.slug as menu_slug')
                    ->join('pp_categories c', 'c.id = sc.category_id')
                    ->join('pp_menus m', 'm.id = c.menu_id')
                    ->where('sc.id', $sc->id)
                    ->get()
                    ->getRow();
                
                $scUrl = base_url(($subCatData->menu_slug ?? $menuSlug) . '/' . ($subCatData->cat_slug ?? $category->slug) . '/' . implode('/', buildSubcategoryPath($sc->id)));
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


                <a href="<?= $url ?>" class="contents">
                    <p class="click-sound contents text-[18px] lg:text-[20px] font-[400] text-black leading-snug mb-4 hover:text-gray-700"><?= esc($b->title) ?></p>
                </a>
<?php
$shortDesc = !empty($b->short_description)
    ? $b->short_description
    : strip_tags($b->description ?? '');
?>

<p class="text-[15px] text-gray-700 mt-1">
  <?= esc($shortDesc) ?>
</p>
                <div class="mt-auto">
    <div class="flex items-center gap-3 mb-2">

        <?php 
            $authorSlug = strtolower(str_replace(' ', '-', trim($author)));
            $uniqueAuthorSlug = $authorSlug . '-' . $b->author_id . '-' . $b->author_type;
            $authorLink = base_url('author/' . $uniqueAuthorSlug);
        ?>

        <!-- CLICKABLE IMAGE -->
        <a href="<?= $authorLink ?>">
            <img src="<?= $authorImg ?>" 
                 class="click-sound w-10 h-10 rounded-full object-cover">
        </a>

        <!-- CLICKABLE AUTHOR NAME -->
        <a href="<?= $authorLink ?>"
           class="click-sound font-[500] text-gray-900 text-[16px] hover:text-gray-700">
            <?= $author ?>
        </a>

        <!-- DATE -->
        <span class="px-2 text-gray-600 text-[14px]">
            <?= $date ?>
        </span>
    </div>

    <!-- READ MORE BUTTON -->
    <a href="<?= $url ?>" 
       class="click-sound text-black underline text-[16px] font-[500] hover:text-gray-700">
        Read More
    </a>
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