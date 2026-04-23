<?= $this->include('frontend/include/head'); ?>
<?= $this->include('frontend/include/navbar'); ?>

<style>
.blog-description p:has(> strong:only-child) strong {
    font-size: 1.5em;
    font-weight: 500;
    color: #4b0082;
    margin: 28px 0 12px;
    line-height: 1.3;
}
/* HEADINGS MAIN STYLE */
.blog-description h1,
.blog-description h2,
.blog-description h3,
.blog-description h4,
.blog-description h5,
.blog-description h6 {
    font-size: 26px !important;
    font-weight: 600 !important;
    color: #4b0082 !important;
    font-family: 'DM Sans', sans-serif !important;
    line-height: 1.4;
    margin-top: 28px;
    margin-bottom: 10px;
}

/* 🔥 FORCE ALL INNER TAGS (span, strong, etc) */
.blog-description h1 *,
.blog-description h2 *,
.blog-description h3 *,
.blog-description h4 *,
.blog-description h5 *,
.blog-description h6 * {
    font-size: inherit !important;
    color: #4b0082 !important;
    font-family: 'DM Sans', sans-serif !important;
}


.blog-description p {
    margin-bottom: 12px;
}



/* ===============================
   LIST ITEM HEADING FIX
   (Strong text inside <li>)
================================ */

/* Make strong text inside list items look like mini-headings */
.blog-description li > strong,
.blog-description li strong:first-child {
    font-weight: 500 !important;
    color: #374151 !important;
    display: inline;
}

/* Ensure list text stays readable */
.blog-description li {
    font-size: 18px;
    line-height: 1.7;
    margin-bottom: 12px;
}

/* Special rule for paragraphs that contain only &nbsp; */
.blog-description p:has(> strong:only-child) {
    margin-top: 20px;
}

/* Normal paragraphs stay readable */
.blog-description p {
    font-size: 18px;
    line-height: 1.7;
    margin-bottom: 5px;
}

/* Reset headings to browser default */
.blog-description h1,
.blog-description h2,
.blog-description h3,
.blog-description h4,
.blog-description h5,
.blog-description h6 {
    font-size: 1.5em;
    color: #4b0082;
    font-weight:500 !important;
        margin-top: 20px;
}
b, strong {
        font-weight:500 !important;

}
/* TEXT SIZE CONTROL */
.blog-description p,
.blog-description li {
    font-size: 18px !important;
    line-height: 1.7;
    color: #374151;
}

/* 🔥 override inline span font-size */
.blog-description p *,
.blog-description li * {
    font-size: inherit !important;
}

/* REMOVE THIS ❌ */
/* .blog-description span { font-size: 18px; } */
/* Keep paragraph text readable */
.blog-description p,
.blog-description li,
.blog-description span {
    font-size: 18px;
    line-height: 1.7;
}

/* Paragraphs & normal text */
.blog-description p,
.blog-description li,
.blog-description a,
.blog-description span {
    font-size: 18px ;
    line-height: 1.7;
    color: #374151; /* gray-700 */
}



/* Images stay responsive */
.blog-description img {
    max-width: 100%;
    height: auto;
}

/* Links styling */
.blog-description a {
    color: #1a99ee;
    text-decoration: underline;
}

.blog-description a:hover {
    color: #111827;
}

/* Lists spacing */
.blog-description ul,
.blog-description ol {
    padding-left: 1.25rem;
    margin: 16px 0;
}




.blog-description {
          font-family: 'DM Sans', sans-serif !important;
    /*font-size: 18px ;*/
    line-height: 1.8;
    color: #374151;
    background-color: white;;
}
.blog-description a {
    color: #4b0082 !important;
    font-weight: 500;
}

.blog-description a:hover {
    color: #3a0066 !important;
    text-decoration: underline;
}

.blog-description * {
          font-family: 'DM Sans', sans-serif !important;
}


.blog-description iframe,
.blog-description video,
.blog-description audio {
    margin: 0px 0;
    width: 100%;
    max-height: 420px;
    border-radius: 8px;
    display: block;
}
.blog-description ul,
.blog-description ol {
    all: revert !important;
}





.blog-description hr {
    margin: 0px 0;
    border: none;
    border-top: 1px solid #ddd;
}
#heightmedia {
    height: 100%;
}
@media (max-width: 769px) {
    #heightmedia {
        height: 28vh;
    }
}

}
</style>
<?php
use App\Models\CommonModel;
$this->commonModel = new CommonModel();

// Add database connection
$db = \Config\Database::connect();

$s3Base     = rtrim(getenv('AWS_S3_URL'), '/');
$defaultImg = base_url('public/front/images/default-profile.png');


// Add this function
function getBlogHierarchyForContentPage($blog, $category, $menuSlug, $db) {
    $hierarchy = [];
    
    // 1. MAIN CATEGORY (always first)
    $hierarchy[] = [
        'name' => $category->name,
        'slug' => $category->slug,
        'url' => base_url($menuSlug . '/' . $category->slug),
        'color' => 'bg-[#1a99ee]' // Blue for main category
    ];
    
    // 2. Get all parent subcategories for this blog
    // First, get the blog's subcategory
    $subcategory = $db->table('pp_subcategories')
                     ->where('slug', $blog->sub_category_slug)
                     ->get()
                     ->getRow();
    
    if ($subcategory) {
        // Get all parent subcategories (build hierarchy)
        $parentIds = $subcategory->parent_ids ? json_decode($subcategory->parent_ids, true) : [];
        
        // If there are parent subcategories, fetch them
        if (!empty($parentIds)) {
            $parents = $db->table('pp_subcategories')
                         ->whereIn('id', $parentIds)
                         ->orderBy('FIELD(id, ' . implode(',', $parentIds) . ')')
                         ->get()
                         ->getResult();
            
            foreach ($parents as $index => $parent) {
                $hierarchy[] = [
                    'name' => $parent->name,
                    'slug' => $parent->slug,
                    'url' => base_url($menuSlug . '/' . $category->slug . '/' . $parent->slug),
                    'color' => 'bg-[#FFB3FA]' // Pink for parent levels
                ];
            }
        }
        
        // 3. Add the blog's own subcategory (last)
        $hierarchy[] = [
            'name' => $subcategory->name,
            'slug' => $subcategory->slug,
            'url' => base_url($menuSlug . '/' . $category->slug . '/' . $subcategory->slug),
            'color' => 'bg-[#FEE253]' // Yellow for current subcategory
        ];
    }
    
    return $hierarchy;
}

function embedMediaFromText($html)
{
    /* =========================================
       1. Protect existing <a> tags completely
    ========================================= */
    $anchors = [];
    $i = 0;

    $html = preg_replace_callback('/<a\b[^>]*>.*?<\/a>/is', function ($m) use (&$anchors, &$i) {
        $key = "###ANCHOR{$i}###";
        $anchors[$key] = $m[0];
        $i++;
        return $key;
    }, $html);

    /* =========================================
       2. Protect all other HTML tags
    ========================================= */
    $placeholders = [];
    $j = 0;

    $html = preg_replace_callback('/<[^>]+>/', function ($m) use (&$placeholders, &$j) {
        $key = "###HTML{$j}###";
        $placeholders[$key] = $m[0];
        $j++;
        return $key;
    }, $html);

    /* =========================================
       3. Convert ONLY clean plain-text URLs
    ========================================= */
    $html = preg_replace_callback('~\bhttps?://[^\s<"]+~i', function ($match) {

        // Clean URL from junk
        $url = rtrim($match[0], '.,)"\'<>');

        /* ---------- IMAGE ---------- */
        if (preg_match('/\.(jpg|jpeg|png|webp|gif)$/i', $url)) {
            return '
            <div class="my-6">
                <img src="'.$url.'" alt="" style="max-width:100%; border-radius:8px;">
            </div>';
        }

        /* ---------- YOUTUBE ---------- */
        if (preg_match('/(?:youtu\.be\/|v=)([^&]+)/', $url, $m)) {
            return '
            <div style="width:100%; aspect-ratio:16/9; margin:24px 0;">
                <iframe src="https://www.youtube.com/embed/'.$m[1].'"
                        style="width:100%; height:100%; border:0;"
                        allowfullscreen>
                </iframe>
            </div>';
        }

        /* ---------- SPOTIFY ---------- */
        if (preg_match('/spotify\.com\/(track|episode|show)\/([a-zA-Z0-9]+)/', $url, $m)) {
            return '
            <div class="my-6">
                <iframe style="border-radius:12px"
                        src="https://open.spotify.com/embed/'.$m[1].'/'.$m[2].'"
                        width="100%" height="170" frameborder="0">
                </iframe>
            </div>';
        }

        /* ---------- MP4 ---------- */
        if (preg_match('/\.mp4$/i', $url)) {
            return '
            <video controls style="width:100%; margin:24px 0;">
                <source src="'.$url.'" type="video/mp4">
            </video>';
        }

        /* ---------- MP3 ---------- */
        if (preg_match('/\.mp3$/i', $url)) {
            return '
            <audio controls style="width:100%; margin:24px 0;">
                <source src="'.$url.'" type="audio/mpeg">
            </audio>';
        }

        /* ---------- NORMAL LINK ---------- */
        return '<a href="'.$url.'" target="_blank" rel="noopener">'.$url.'</a>';

    }, $html);

    /* =========================================
       4. Restore HTML tags
    ========================================= */
    foreach ($placeholders as $key => $tag) {
        $html = str_replace($key, $tag, $html);
    }

    foreach ($anchors as $key => $tag) {
        $html = str_replace($key, $tag, $html);
    }

    return $html;
}


?>



<section class="w-full bg-white py-12">
    <div class="max-w-7xl mx-auto grid grid-cols-1 md:grid-cols-2 gap-4 lg:gap-10 px-4">

        <!-- LEFT SIDE â€“ IMAGE/VIDEO/AUDIO -->
<div class="relative max-h-96 w-full overflow-hidden">

    <?php
        $isVideo = false;
        $isAudio = false;
        $mediaUrl = "";
        $embedPlayer = "";
        $videoFile = "";

        /* IMAGE */
       if ($blog->content_type === "image") {
          if (!empty($blog->media_url)) {
                $mediaUrl = $s3Base . '/uploads/blogs/' . $blog->media_url;
            
            } elseif (!empty($blog->default_blog_image)) {
                $mediaUrl = $s3Base . '/uploads/categories/' . $blog->default_blog_image;
            
            } else {
                $mediaUrl =$s3Base. '/uploads/blogs/default-blog.png';
            }
        }

        /* VIDEO */
        elseif ($blog->content_type == "video") {
            $isVideo = true;

            // YOUTUBE
            if (strpos($blog->media_url, "youtu") !== false) {
                preg_match('/(?:youtu\.be\/|v=)([^&]+)/', $blog->media_url, $m);
                $ytID = $m[1] ?? "";

                $embedPlayer = '
                    <iframe width="100%" height="100%" 
                        src="https://www.youtube.com/embed/'.$ytID.'"
                        frameborder="0"
                        allowfullscreen>
                    </iframe>
                ';
            }

            // UPLOADED MP4
            else {
                $videoFile = $s3Base . "/uploads/blogs/" . $blog->media_url;
                $mediaUrl = $videoFile; // used for preview
            }
        }

        /* AUDIO */
        elseif ($blog->content_type == "audio") {
            $isAudio = true;

            if (strpos($blog->media_url, "spotify.com") !== false) {
                // UPDATED REGEX TO INCLUDE ALBUM TYPE
                preg_match('/spotify\.com\/(album|episode|track|show|playlist)\/([a-zA-Z0-9]+)/', $blog->media_url, $m);

                $spotifyType = $m[1] ?? "";
                $spotifyID   = $m[2] ?? "";

                if ($spotifyID) {
                    // For albums, shows, playlists - use different embed size
                    if (in_array($spotifyType, ['album', 'show', 'playlist'])) {
                        $embedPlayer = '
                            <div id="heightmedia" class="w-full" >
                                <iframe 
                                    src="https://open.spotify.com/embed/'.$spotifyType.'/'.$spotifyID.'"
                                    width="100%" 
                                    height="380"
                                    style="border-radius:12px"
                                    frameborder="0"
                                    allow="autoplay; clipboard-write; encrypted-media; fullscreen; picture-in-picture">
                                </iframe>
                            </div>';
                    } else {
                        // For tracks and episodes - original height
                        $embedPlayer = '
                            <div id="heightmedia" class="w-full" >
                                <iframe 
                                    src="https://open.spotify.com/embed/'.$spotifyType.'/'.$spotifyID.'"
                                    width="100%" 
                                    height="100%"
                                    style="border-radius:12px"
                                    frameborder="0"
                                    allow="autoplay; clipboard-write; encrypted-media; fullscreen; picture-in-picture">
                                </iframe>
                            </div>';
                    }

                    // Also try to get thumbnail for preview
                    $api = "https://open.spotify.com/oembed?url=" . urlencode($blog->media_url);
                    $json = @file_get_contents($api);
                    if ($json) {
                        $data = json_decode($json, true);
                        $mediaUrl = $data['thumbnail_url'] ?? base_url('public/front/images/audio-placeholder.jpg');
                    } else {
                        $mediaUrl = base_url('public/front/images/audio-placeholder.jpg');
                    }
                } else {
                    // Fallback if no ID found
                    $embedPlayer = '
                        <div id="heightmedia" class="w-full" >
                            <iframe 
                                src="https://open.spotify.com/embed/'.urlencode($blog->media_url).'"
                                width="100%" 
                                height="100%"
                                style="border-radius:12px"
                                frameborder="0"
                                allow="autoplay; clipboard-write; encrypted-media; fullscreen; picture-in-picture">
                            </iframe>
                        </div>';
                    $mediaUrl = base_url('public/front/images/audio-placeholder.jpg');
                }
            } else {
                // Uploaded audio file
                $embedPlayer = '
                    <audio controls style="width:100%; margin-top:120px;">
                        <source src="'.$s3Base . "/uploads/blogs/".$blog->media_url.'" type="audio/mpeg">
                    </audio>';
                $mediaUrl = base_url('public/front/images/audio-placeholder.jpg');
            }
        }
    ?>


    <!-- =======================
         YOUTUBE / SPOTIFY PLAYER
         ======================= -->
    <?php if ($embedPlayer && !$videoFile): ?>
        <?= $embedPlayer ?>
    <?php elseif (!$embedPlayer && $isAudio): ?>
        <!-- FALLBACK: Show thumbnail if no embed player generated -->
        <img src="<?= $mediaUrl ?>" class="w-full h-full object-cover">
        
        <!-- PLAY BUTTON OVERLAY FOR AUDIO -->
        <div class="absolute inset-0 flex items-center justify-center">
            <a href="<?= $blog->media_url ?>" target="_blank" 
               class="click-sound w-16 h-16 bg-white bg-opacity-80 rounded-full flex items-center justify-center shadow-xl hover:bg-[#FEE253] transition-all">
                <img src="<?= base_url('public/front/play1.svg'); ?>" class="w-10 h-10">
            </a>
        </div>
    <?php endif; ?>


    <!-- =======================
         UPLOADED MP4 PREVIEW
         ======================= -->
    <?php if ($videoFile): ?>

<div id="videoWrapper" class="relative w-full h-full">

    <!-- PREVIEW FRAME -->
    <video 
        id="previewVideo"
        src="<?= $videoFile ?>"
        class="w-full h-full object-cover"
        preload="metadata"
        muted
        playsinline
        onloadedmetadata="this.currentTime = 0.2;"
        style="pointer-events:none;">
    </video>

    <!-- CENTER PLAY BUTTON -->
    <div id="playBtn"
         class="post-format-icon absolute top-3 right-3 absolute inset-0 flex items-center justify-center cursor-pointer">
        <div class="w-16 h-16 bg-white bg-opacity-80 rounded-full flex items-center justify-center shadow-xl cs-format-video">
            <img  src="<?= base_url('public/front/play1.svg'); ?>" class="w-10 h-10">
        </div>
    </div>

</div>
<script>
document.getElementById("playBtn").addEventListener("click", function () {
    window.open("<?= $videoFile ?>", "_blank");
});
</script>



    <?php endif; ?>


    <!-- IMAGE FALLBACK -->
    <?php if (!$isVideo && !$isAudio && !$embedPlayer): ?>
        <img src="<?= $mediaUrl ?>" class="w-full h-full object-fill">
    <?php endif; ?>


    <!-- READING TIME -->
    <div class="absolute sm:bottom-10 bottom-8 lg:bottom-10 left-6 flex items-center gap-2 text-white text-[16px] font-semibold drop-shadow-md">
        <img src="<?= base_url('public/icon/clock.png') ?>" class="w-5 h-5">
        <?= (!empty($blog->reading_time) ? esc($blog->reading_time)." read" : "1 min read") ?>
    </div>

</div>



        <!-- RIGHT SIDE -->
        <div>
            <!-- TAG SECTION -->
<!-- TAG SECTION -->
<div class="flex gap-5 mb-3 flex-wrap">

    <!-- ALL CATEGORIES -->
    <?php if (!empty($blogCategories)): ?>
        <?php foreach ($blogCategories as $cat): ?>
            <a href="<?= base_url($cat->menu_slug . '/' . $cat->slug) ?>"
               class="click-sound flex items-center gap-2">
                <div class="w-6 h-5 bg-[#FEE253] border border-black arrow-shadow"></div>
                <span class="text-[15px] font-[500] text-gray-900 capitalize">
                    <?= esc($cat->name) ?>
                </span>
            </a>
        <?php endforeach; ?>
    <?php endif; ?>

    <!-- BLOG SUBCATEGORIES -->
    <?php if (!empty($blogSubcategories)): ?>
        <?php foreach ($blogSubcategories as $sc): ?>
            <?php 
                // Find parent category for this subcategory to build correct URL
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
            <!--   class="click-sound flex items-center gap-2">-->
            <!--    <div class="w-6 h-5 bg-[#1A99EE] border border-black arrow-shadow"></div>-->
            <!--    <span class="text-[15px] font-[500] text-gray-900 capitalize">-->
            <!--        <?= esc($sc->name) ?>-->
            <!--    </span>-->
            <!--</a>-->
        <?php endforeach; ?>
    <?php endif; ?>

</div>


            <!-- BLOG TITLE -->
            <h1 class="text-[30px] lg:text-[36px] font-[600] leading-tight text-gray-800">
                <?= esc($blog->title) ?>
            </h1>

            <!-- SHORT DESCRIPTION -->
            <p class="text-gray-700 text-[18px] mt-4 leading-relaxed">
                <?= esc($blog->short_description) ?>
            </p>

            <!-- AUTHOR DETAILS -->
            <?php
                $authorName  = $author->name ?? $author->username;
                $authorImg = !empty($author->profile_image)
                    ? $s3Base . '/' . (
                        $blog->author_type === 'author'
                            ? 'uploads/authors/'
                            : 'uploads/admin/'
                      ) . $author->profile_image
                    : $defaultImg;
            ?>

            <div class="flex gap-6 mt-6 text-[18px]">
            
                <?php if (!empty($author->facebook)): ?>
                    <a href="<?= $author->facebook ?>" target="_blank">
                        <img src="<?= base_url('public/front/face.png') ?>" 
                             class="click-sound w-8 h-8 hover:scale-110 transition-transform" alt="Facebook">
                    </a>
                <?php endif; ?>
            
                <?php if (!empty($author->instagram)): ?>
                    <a href="<?= $author->instagram ?>" target="_blank">
                        <img src="<?= base_url('public/front/insta.png') ?>" 
                             class="click-sound w-8 h-8 hover:scale-110 transition-transform" alt="Instagram">
                    </a>
                <?php endif; ?>
            
                <?php if (!empty($author->linkedin)): ?>
                    <a href="<?= $author->linkedin ?>" target="_blank">
                        <img src="<?= base_url('public/front/link.png') ?>" 
                             class="click-sound w-8 h-8 hover:scale-110 transition-transform" alt="LinkedIn">
                    </a>
                <?php endif; ?>
            
                <?php if (!empty($author->twitter)): ?>
                    <a href="<?= $author->twitter ?>" target="_blank">
                        <img src="<?= base_url('public/front/twit.png') ?>" 
                             class="click-sound w-8 h-8 hover:scale-110 transition-transform" alt="Twitter">
                    </a>
                <?php endif; ?>
            
            </div>
        </div>
    </div>
<div class="blog-description mx-4 sm:mx-16 md:mx-24 lg:mx-48 xl:mx-72 mt-10 lg:mt-14">
    <?= $blog->description ?>
        <div class="block md:flex items-flex-start gap-2 lg:gap-4 mt-8 md:mt-10">
 <?php
            // AUTHOR NAME
            $authorName = ($blog->author_type === 'author')
                ? $author->name
                : $authorName;

            // CREATE AUTHOR SLUG â†’ john-doe-12-author
            $authorSlug = strtolower(str_replace(' ', '-', trim($authorName)));
            $uniqueAuthorSlug = $authorSlug . '-' . $blog->author_id . '-' . $blog->author_type;

            // FINAL URL
            $authorLink = base_url('author/' . $uniqueAuthorSlug);

            // AUTHOR IMAGE
           $authorImage = !empty($author->profile_image)
                ? $s3Base . '/' . (
                    $blog->author_type === 'author'
                        ? 'uploads/authors/'
                        : 'uploads/admin/'
                  ) . $author->profile_image
                : $defaultImg;
        ?>

        <!-- PROFILE IMAGE -->
<!-- PROFILE IMAGE -->
<a href="<?= $authorLink ?>">
    <div class="mt-3 w-14 h-14 lg:w-16 lg:h-16 rounded-full overflow-hidden shadow-md shrink-0">
        <img src="<?= $authorImage ?>" class="w-full h-full object-cover" />
    </div>
</a>



        <div> <a href="<?= $authorLink ?>">
            <h1 style="
    font-size: unset;
    color: #000000;
    text-decoration: none;
"
 class="text-[20px] font-[500]"><?= esc($authorName) ?></h1>
          </a>
            <p class="text-gray-600  font-[400] text-[18px] mt-4 leading-relaxed">
                <?= !empty($author->biography) ? esc($author->biography) : "No biography available."; ?>
            </p>
             <div class="flex gap-6 mt-4 text-[18px]">
            
                <?php if (!empty($author->facebook)): ?>
                    <a href="<?= $author->facebook ?>" target="_blank">
                        <img src="<?= base_url('public/front/assets/face.png') ?>" 
                             class="w-7 h-7 click-sound hover:scale-110 transition-transform" alt="Facebook">
                    </a>
                <?php endif; ?>
            
                <?php if (!empty($author->instagram)): ?>
                    <a href="<?= $author->instagram ?>" target="_blank">
                        <img src="<?= base_url('public/front/assets/insta.png') ?>" 
                             class="w-7 h-7 click-sound hover:scale-110 transition-transform" alt="Instagram">
                    </a>
                <?php endif; ?>
            
                <?php if (!empty($author->linkedin)): ?>
                    <a href="<?= $author->linkedin ?>" target="_blank">
                        <img src="<?= base_url('public/front/assets/link.png') ?>" 
                             class="w-7 h-7 click-sound hover:scale-110 transition-transform" alt="LinkedIn">
                    </a>
                <?php endif; ?>
            
                <?php if (!empty($author->twitter)): ?>
                    <a href="<?= $author->twitter ?>" target="_blank">
                        <img src="<?= base_url('public/front/assets/twit.png') ?>" 
                             class="w-7 h-7 click-sound hover:scale-110 transition-transform" alt="Twitter">
                    </a>
                <?php endif; ?>
            
            </div>
            

           
        </div>

    </div>

</div>
</section>
<?php if (!empty($relatedBlogs)): ?>
<section class="bg-white mx-auto">
    <div class="max-w-7xl mx-auto gap-4 lg:gap-10 px-4 pb-12">
        <hr class="pb-10">
        <h2 class="text-[18px] font-[500] mb-8 lg:mb-10">You May Also Like</h2>

        <div class="space-y-16">

            <?php foreach ($relatedBlogs as $b): ?>
            <?php
                $url = base_url("blog/" . $b->slug);

                // MEDIA HANDLING
                $mediaUrl = "";
                $isVideo = false;
                $isAudio = false;

                if ($b->content_type == "image") {
                                if (!empty($b->media_url)) {
                $mediaUrl = $s3Base . '/uploads/blogs/' . $b->media_url;
        
            } elseif (!empty($b->default_blog_image)) {
                $mediaUrl = $s3Base . '/uploads/categories/' . $b->default_blog_image;
        
            } else {
                $mediaUrl = $s3Base . '/uploads/blogs/default-blog.png';
            }
                } elseif ($b->content_type == "video") {
                    $isVideo = true;
                    if (strpos($b->media_url, "youtu") !== false) {
                        preg_match('/(?:youtu\.be\/|v=)([^&]+)/', $b->media_url, $yt);
                        $ytID = $yt[1] ?? "";
                        $mediaUrl = "https://img.youtube.com/vi/$ytID/maxresdefault.jpg";
                    } else {
                        $mediaUrl = $s3Base ."/uploads/blogs/" . $b->media_url;
                    }
                } elseif ($b->content_type == "audio") {
                    $isAudio = true;
                    if (strpos($b->media_url, "spotify.com") !== false) {
                        $api = "https://open.spotify.com/oembed?url=" . urlencode($b->media_url);
                        $json = @file_get_contents($api);
                        $thumb = null;
                        if ($json) {
                            $spotify = json_decode($json, true);
                            $thumb = $spotify["thumbnail_url"] ?? null;
                        }
                        $mediaUrl = $thumb ?: base_url("public/front/images/audio-placeholder.jpg");
                    } else {
                        $mediaUrl = base_url("public/front/images/audio-placeholder.jpg");
                    }
                }

                // CATEGORY URL
                $slugs = $b->full_path ?? [];
                $levels = $b->all_levels ?? [];
                
                $currentUrl = "";
                $parentName = $category->name ?? '';
                $parentUrl = base_url("$menuSlug/" . ($category->slug ?? ''));

                if (!empty($slugs) && !empty($category) && !empty($menuSlug)) {
                    $currentUrl = base_url("$menuSlug/$category->slug/" . implode("/", $slugs));
                }
            ?>

            <!-- MAIN CARD -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-10 bg-white">

                <!-- LEFT = MEDIA WITH PLAY BUTTON -->
                <div class="relative group">
                       <!-- ðŸ”¥ BLUR BACKGROUND (ONLY AUDIO) -->
    <?php if ($isAudio): ?>
        <div class="absolute inset-0 bg-cover bg-center blur-bg"
             style="background-image: url('<?= $mediaUrl ?>');filter:blur(7px);">
        </div>
    <?php endif; ?>
                    <!-- Media Container -->
                    <a href="<?= $url ?>" class="block relative">
                        <?php if ($isVideo && strpos($b->media_url, "youtu") === false): ?>
                            <!-- Uploaded MP4 Thumbnail -->
                            <video 
                                src="<?= $mediaUrl ?>"
                                class="w-full h-60 lg:h-80 object-cover"
                                preload="metadata"
                                muted
                                playsinline
                                onloadedmetadata="this.currentTime = 0.1;"
                                style="pointer-events:none;">
                            </video>
                        <?php elseif ($isAudio && strpos($b->media_url, "spotify.com") === false): ?>
                            <!-- Uploaded Audio Placeholder -->
                            <img src="<?= base_url('public/front/images/audio-placeholder.jpg') ?>"
                                 class="w-full h-60 lg:h-96 object-cover">
                        <?php else: ?>
                            <!-- Image / YouTube Thumb / Spotify Thumb -->
                              <!-- Image / YouTube / Spotify -->
            <img src="<?= $mediaUrl ?>" 
                 class="w-full h-60 lg:h-96 <?= $isAudio ? 'object-contain' : 'object-cover' ?>">
                        <?php endif; ?>

                        <!-- Hover Overlay -->
                        <div class="w-full h-60 lg:h-96 absolute inset-0 bg-black bg-opacity-20 opacity-0 
                                    group-hover:opacity-60 transition duration-300"></div>
                        
                        <!-- PLAY BUTTON IN CORNER (Only for Video/Audio) -->
                        <?php if ($isVideo): ?>
                            <span class="post-format-icon absolute top-3 right-3 
                                      flex items-center justify-center 
                                      w-12 h-12 bg-white rounded-full 
                                      shadow-lg hover:bg-[#FEE253] 
                                      transition-all duration-300 
                                      hover:scale-110">
                                <!-- Play Icon - Use your play1.svg -->
                                <img src="<?= base_url('public/front/play1.svg') ?>" 
                                     class="w-6 h-6" alt="Play">
                            </span>
                        <?php endif; ?>
                        <?php if ($isAudio): ?>
                            <span class="post-format-icon absolute top-3 right-3 
                                      flex items-center justify-center 
                                      w-12 h-12 bg-white rounded-full 
                                      shadow-lg hover:bg-[#FEE253] 
                                      transition-all duration-300 
                                      hover:scale-110">
                                <!-- Play Icon - Use your play1.svg -->
                                <img src="<?= base_url('public/front/music4.png') ?>" 
                                     class="w-6 h-6" alt="Play">
                            </span>
                        <?php endif; ?>
                    </a>
                </div>

                <!-- RIGHT = CONTENT -->
                <div class="flex flex-col justify-start">
                    <!-- CATEGORY TAGS -->
                    <!-- CATEGORY TAGS -->
                    <!--<div class="flex gap-2 md:gap-4 mb-3 flex-wrap">-->
                    
                        <!-- MAIN CATEGORY -->
                        <!--<a href="<?= base_url($menuSlug . '/' . $category->slug) ?>"-->
                        <!--   class="click-sound flex items-center gap-1 md:gap-2 text-[15px] font-[500] hover:text-gray-600">-->
                        <!--    <span class="w-6 h-5 bg-[#FEE253] border border-black arrow-shadow"></span>-->
                        <!--    <?= esc($category->name) ?>-->
                        <!--</a>-->
                    
                        <!-- BLOG SUBCATEGORIES -->
                        <?php if (!empty($b->subcategories)): ?>
                            <?php foreach ($b->subcategories as $sc): ?>
                                <!--<a href="<?= base_url($menuSlug . '/' . $category->slug . '/' . implode('/', buildSubcategoryPath($sc->id))) ?>"-->
                                <!--   class="click-sound flex items-center gap-1 md:gap-2 text-[15px] font-[500] hover:text-gray-600">-->
                                <!--    <span class="w-6 h-5 bg-[#1A99EE] border border-black arrow-shadow"></span>-->
                                <!--    <?= esc($sc->name) ?>-->
                                <!--</a>-->
                            <?php endforeach; ?>
                        <?php endif; ?>
                    
                    <!--</div>-->


                    <!-- TITLE -->
                    <a href="<?= $url ?>" class="click-sound contents">
                        <h3 class="contents text-[26px] lg:text-[35px] font-[500] leading-snug transition duration-200 hover:text-gray-600">
                            <?= esc($b->title) ?>
                        </h3>
                    </a>
<?php
$shortDesc = !empty($b->short_description)
    ? $b->short_description
    : strip_tags($b->description ?? '');
?>

<p class="text-[15px] text-gray-700 mb-4">
  <?= esc($shortDesc) ?>
</p>
                    <!-- AUTHOR -->
                    <div class="flex items-center gap-4 mt-4">
                        <a href="<?= $b->author_link ?>">
                            <img src="<?= $b->author_image ?>" class="click-sound w-10 h-10 lg:w-12 lg:h-12 rounded-full object-cover">
                        </a>
                        <a href="<?= $b->author_link ?>" class="click-sound text-gray-900 font-[500] text-[16px] hover:text-gray-600">
                            <?= esc($b->author_name) ?>
                        </a>
                        <span class="text-gray-500 text-[14px]">
                            <?= date("d M Y", strtotime($b->created_at)) ?>
                        </span>
                    </div>

                   

                    <!-- READ MORE -->
                    <a href="<?= $url ?>" class="click-sound mt-3 text-[16px] text-black font-[600] underline">
                        Read More
                    </a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<?= $this->include('frontend/include/footer'); ?>
<?= $this->include('frontend/include/footerjs'); ?>
</body>

</html>