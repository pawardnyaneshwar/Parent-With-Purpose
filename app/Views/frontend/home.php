<?= $this->include('frontend/include/head'); ?>
<?= $this->include('frontend/include/navbar'); ?>
<?php $baseUrl =base_url(); ?>
<style>

.swiper-wrapper {
    align-items: stretch !important;
}

.swiper-slide {
    display: flex !important;
    height: auto !important;
}

.swiper-slide > div {
    display: flex;
    flex-direction: column;
    width: 100%;
}

.scroll-content.auto-scroll {
  animation: verticalScroll 18s linear infinite;
}

.scroll-content:not(.auto-scroll) {
  animation: none;
}
/* GRID: 1-2-1-2 FLOW */
.posts-grid {
  display: grid;
  grid-template-columns: repeat(2, minmax(0, 1fr));
  gap: 1rem;
}



/*aoudp  puase button style*/
.audio-control {
    position: fixed;
    bottom: 20%;
    right: 2%;
    width: 50px;
    height: 50px;
    cursor: pointer;
    background:#FEE253;
    border-radius:50%;
    z-index: 9999;
}

.audio-control img {
    width: 100%;
    height: 100%;
    display: block;
    padding:5px;
}

/* Cross line */
.audio-control .mute-line {
    display: none;
    position: absolute;
    top: 50%;
    left: 7px;
    width: 35px;
    height: 2px;
    background: #000000;
    transform: rotate(-45deg);
    border-radius: 50%;
}

/* Show cross when paused */
.audio-control.paused .mute-line {
    display: block;
}

/* MOBILE */
@media (max-width: 767px) {
  .posts-grid {
    grid-template-columns: 1fr;
  }
}

/* TEXT SAFETY */
.line-clamp-2 {
  display: -webkit-box;
  -webkit-line-clamp: 2;
  -webkit-box-orient: vertical;
  overflow: hidden;
}

/* AUTO SCROLL */
.scroll-container {
  overflow: hidden;
  position: relative;
}

.scroll-content.auto-scroll {
  display: flex;
  flex-direction: column;
  animation: verticalScroll 30s linear infinite;
}

@keyframes verticalScroll {
  from {
    transform: translateY(0);
  }
  to {
    transform: translateY(-50%);
  }
}



</style>
<?php 
$db = \Config\Database::connect();
$s3Base = rtrim(getenv('AWS_S3_URL'), '/');

?>
<?php if (!empty($featured)): ?>
<section 
  class="flex flex-col md:flex-row gap-0 md:gap-10 justify-between items-start md:pt-10 lg:pt-20 py-10 md:py-16 px-4 md:px-20 xl:px-24 xl:py-20 bg-cover bg-center bg-no-repeat min-h-screen min-h-[100%] lg:min-h-[50vh] md:min-h-[90vh] 2xl:px-28"
  style="background-image: url('<?= base_url('public/front/images/bg.png'); ?>');"
>

  <!-- LEFT SIDE -->
  <div class="flex-1 flex flex-col self-center lg:self-left justify-center text-center md:text-left">

    <p class="font-dm-sans font-medium text-[18px] md:text-[22px] text-stone-900 mb-3 md:mb-4">
      POST OF THE WEEK
    </p>

    <h1 
      class="font-[500] text-[24px] leading-snug md:text-[45px] md:leading-tight text-stone-800 tracking-wide md:tracking-wider mb-4 md:mb-6"
      style="font-family: 'DM Sans', sans-serif;"
    >
      <?= esc($featured->title) ?>
    </h1>

    <p class="font-dm-sans font-normal text-[16px] md:text-[20px] leading-[26px] md:leading-[30px] text-gray-500 mb-6 md:mb-8 max-w-full md:max-w-[46rem]">
      <?= esc($featured->short_description) ?>
    </p>

    <!-- AUTHOR -->
    <?php
      $authorName = ($featured->author_type === 'author')
          ? $featured->author_name
          : $featured->admin_name;

          $authorImg = ($featured->author_type === 'author')
        ? (!empty($featured->author_image)
            ? $s3Base . '/uploads/authors/' . $featured->author_image
            : '')
        : (!empty($featured->admin_image)
            ? $s3Base . '/uploads/admin/' . $featured->admin_image
            : '');


      $date = date('d M Y', strtotime($featured->created_at));
      $url  = base_url('blog/'.$featured->slug);
    ?>

   <div class="flex items-center justify-center md:justify-start gap-3 mb-6 md:mb-8">

  <?php
    // Build author page URL (same logic as cards)
    $authorSlug = strtolower(str_replace(' ', '-', trim($authorName)));
    $uniqueAuthorSlug = $authorSlug . '-' . $featured->author_id . '-' . $featured->author_type;
    $authorLink = base_url('author/' . $uniqueAuthorSlug);
  ?>

  <!-- CLICKABLE IMAGE -->
  <a href="<?= $authorLink ?>">
    <img src="<?= $authorImg ?>" 
         class="click-sound w-10 h-10 md:w-12 md:h-12 rounded-full object-cover">
  </a>

  <div>
    <!-- CLICKABLE AUTHOR NAME -->
    <a href="<?= $authorLink ?>" 
       class="click-sound text-[16px] md:text-[18px] font-[500] text-gray-800 hover:text-gray-600">
      <?= esc($authorName) ?>
    </a>

    <span class="mx-2 md:mx-4 text-sm text-gray-500">
      <?= $date ?>
    </span>
  </div>

</div>


    <!-- BUTTONS -->
    <div class="flex items-center justify-center md:justify-start gap-3">

      <a href="<?= $url ?>"
         class="all-btn click-sound custom-shadow bg-[#FEE253] text-[15px] md:text-[17px] hover:bg-yellow-400 text-black font-[400] px-5 py-2.5 md:py-3 h-10 md:h-12 flex items-center">
        Continue Reading
      </a>

      <a href="<?= $url ?>"
         class="all-btn click-sound custom-shadow bg-white border border-black hover:bg-gray-100 flex items-center justify-center w-10 md:w-12 h-10 md:h-12">
        <img src="<?= base_url('public/front/images/Vector.png'); ?>" class="w-4 md:w-5">
      </a>

    </div>

  </div>

  <!-- RIGHT SIDE -->
<div class="w-full md:w-[45%] lg:w-[45%]  xl:w-[45%] flex flex-col justify-start items-center md:items-end mt-10 md:mt-0">

<?php
    $mediaUrl = '';
    $isVideo  = false;
    $isAudio  = false;

    /* IMAGE */
    if ($featured->content_type === 'image') {

       if (!empty($featured->media_url)) {
            $mediaUrl = $s3Base . '/uploads/blogs/' . $featured->media_url;
        } elseif (!empty($featured->default_blog_image)) {
            $mediaUrl = $s3Base . '/uploads/categories/' . $featured->default_blog_image;
        } else {
            $mediaUrl = $s3Base . '/uploads/blogs/default-blog.png';
        }

    }

    /* VIDEO */
    elseif ($featured->content_type === 'video') {

        $isVideo = true;

        if (strpos($featured->media_url, 'youtu') !== false) {
            preg_match('/(?:youtu\.be\/|v=)([^&]+)/', $featured->media_url, $m);
            $ytID = $m[1] ?? '';
            $mediaUrl = "https://img.youtube.com/vi/$ytID/maxresdefault.jpg";
        } else {
            $mediaUrl =  $s3Base .'/uploads/blogs/' . $featured->media_url;
        }
    }

    /* AUDIO (UPLOADED + SPOTIFY) */
    elseif ($featured->content_type === 'audio') {

        $isAudio = true;

        // 🎵 Spotify audio (USE SAVED THUMBNAIL)
        if (strpos($featured->media_url, 'spotify.com') !== false) {

            $mediaUrl = !empty($featured->spotify_thumbnail)
                ? $featured->spotify_thumbnail
                : base_url('public/front/images/audio-placeholder.jpg');

        }
        // 🎵 Uploaded audio file (mp3, wav, etc.)
        else {
            $mediaUrl = base_url('public/front/images/audio-placeholder.jpg');
        }
    }
?>

<div class="relative w-full h-auto max-h-[600px] group">
<a href="<?= $url ?>" class="click-sound block">
    <!-- MEDIA OUTPUT -->
    <?php if ($isVideo && strpos($featured->media_url, 'youtu') === false): ?>

        <!-- Uploaded video preview -->
        <video 
            src="<?= $mediaUrl ?>"
            class="w-full h-auto max-h-[600px] object-cover shadow-sm rounded-lg"
            preload="metadata"
            muted
            playsinline
            onloadedmetadata="this.currentTime = 0.1;"
            style="pointer-events:none;">
        </video>

    <?php else: ?>

        <!-- Image / YouTube thumb / Spotify thumb / Audio placeholder -->
        <img 
            src="<?= $mediaUrl ?>"
            class="w-full h-auto max-h-[600px] object-cover shadow-sm rounded-lg"
            loading="lazy"
            onerror="this.src='<?= base_url('public/front/images/audio-placeholder.jpg') ?>'">

    <?php endif; ?>

    <!-- OVERLAY -->
    <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-40 transition-all rounded-lg"></div>

    <!-- PLAY ICON (VIDEO + AUDIO) -->
    <?php if ($isVideo): ?>
        <span class="click-sound post-format-icon absolute top-3 right-3 z-20">
            <a class="cs-format-video" href="<?= $url ?>"></a>
        </span>
    <?php endif; ?>

    <?php if ($isAudio): ?>
        <span class="click-sound post-format-icon absolute top-3 right-3 z-20">
            <a class="cs-format-audio" href="<?= $url ?>"></a>
        </span>
    <?php endif; ?>
</div>
</a>
</div>

</section>
 <?php else: ?>
      <div class="flex items-center justify-center min-h-[300px]">
        <p class="text-[22px] font-[500] text-gray-500">No blog found</p>
      </div>
<?php endif; ?>




<section class="bg-white py-10 sm:py-12 2xl:mx-1 px-5 sm:px-6 md:px-10 2xl:px-12 text-center">

  <!-- Heading -->
  <h2 class="text-[26px] sm:text-[32px] md:text-[40px] font-[500] text-gray-900 mb-6 sm:mb-8 leading-tight">
    Pick Your Phase
  </h2>

  <!-- Cards Wrapper -->
<div class="max-w-4xl mx-auto">
  <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-7 justify-items-center">

    <?php if (!empty($parentingCategories)): ?>
      <?php foreach ($parentingCategories as $index => $cat): ?>

        <?php
          // Alternate animation direction
          $direction = ($index % 2 === 0) ? 'bottom' : 'top';

          // Category Image
          $image = !empty($cat->media_file)
              ?  $s3Base .'/uploads/categories/' . $cat->media_file
              : base_url('public/images/default-category.png');

          // Category URL → menu-slug/category-slug
          $url = base_url($parentingMenu->slug . '/' . $cat->slug);
        ?>

        <a href="<?= $url ?>" class="click-sound relative group  overflow-hidden rounded-2xl shadow-md">

          <img 
            src="<?= $image ?>" 
            alt="<?= esc($cat->name) ?>" 
            class="w-full aspect-square 2xl:h-48 object-cover transition-transform duration-500 group-hover:scale-105"
          />

          <!-- Overlay animation -->
          <div class="absolute inset-0 
              <?= $direction === 'bottom'
                  ? 'translate-y-0 group-hover:-translate-y-full'
                  : 'translate-y-0 group-hover:translate-y-full' ?>
              bg-black/30 transition-transform duration-500 ease-in-out">
          </div>

          <!-- Title -->
          <div class="absolute inset-0 flex items-center justify-center">
            <p class="text-white text-[16px] sm:text-[20px] md:text-[22px] font-dm-sans font-[700] px-2 leading-snug text-center">
              <?= esc($cat->name) ?>
            </p>
          </div>

        </a>

      <?php endforeach; ?>
    <?php else: ?>
      <p class="text-gray-500 text-lg">No parenting stages found.</p>
    <?php endif; ?>

  </div>
</div>
  <!-- Description -->
  <p class="text-[16px] sm:text-[18px] md:text-[20px] mt-6 sm:mt-8 max-w-xl sm:max-w-3xl mx-auto text-gray-800 font-dm-sans leading-relaxed px-4 sm:px-0">
    Choose the stage that aligns most closely with your current parenting experience to unlock
    personalized resources, guidance, and assistance.
  </p>

</section>

<section class="max-w-7xl xl:max-w-screen-2xl mx-auto md:mx-12 px-4 md:px-4 md:px-12 py-10 ">
  <?php
function spotifyEmbedUrl($url)
{
    if (preg_match('#spotify\.com/(episode|track|show)/([a-zA-Z0-9]+)#', $url, $matches)) {
        return "https://open.spotify.com/embed/" . $matches[1] . "/" . $matches[2];
    }
    return $url;
}
?>

  <!-- Heading + Show More -->
  <div class="flex items-center justify-between mb-12">
    <h1 class="text-[22px] md:text-[24px] font-[500] font-dm-sans text-[#361655]">
      PARENT PODCASTS
    </h1>

    <a href="<?= base_url('all-parent-podcasts') ?>"
      <button class="all-btn click-sound custom-shadow bg-[#FEE253] text-[16px] px-2 py-1 sm:px-2 sm:py-2 sm:text-[16px] md:text-[17px] font-dm-sans text-black px-3 py-2 font-[400] hover:bg-yellow-500 ">
      Show more
    </button>
    </a>
  </div>

  <!-- Swiper -->
<div class="swiper mypodcast">
  <div class="swiper-wrapper">

    <?php if (!empty($popularPodcasts)): ?>
      <?php foreach ($popularPodcasts as $p): ?>
        <?php if (!empty($p->media_url)): ?>

        <div class="swiper-slide h-auto">
          <div class="customcard h-fit self-start flex flex-col gap-4 p-4 border border-gray-800 rounded-3xl bg-white mb-2">

            <!-- CLICKABLE TITLE + THUMBNAIL -->
            <a href="<?= base_url('blog/'.$p->slug) ?>"
               class="click-sound group relative block rounded-xl overflow-hidden">

              <div class="flex gap-4 relative z-10">
                <img
                  src="<?= !empty($p->spotify_thumbnail)
                          ? esc($p->spotify_thumbnail)
                          : base_url('uploads/blogs/podcast.jpg') ?>"
                  class="w-20 sm:w-24 h-20 sm:h-24 rounded-lg object-cover flex-shrink-0">

                <div class="flex-1 min-w-0">
                  <p class="text-[13px] sm:text-[15px] text-gray-900 font-[400]">
                    Podcast
                  </p>
                  <p class="text-[14px] sm:text-[16px] font-[400] font-dm-sans text-gray-900 line-clamp-2">
                    <?= esc($p->title ?? '') ?>
                  </p>
                </div>
              </div>

              <!-- WHITE HOVER OVERLAY -->
              <div class="absolute inset-0 bg-white opacity-0 group-hover:opacity-30 transition duration-300"></div>
            </a>

            <!-- PLAYER AREA (NO REDIRECT) -->
            <?php if (strpos($p->media_url, 'spotify.com') !== false): ?>
              <div class="spotify-player"
                     id="player-<?= $p->id ?>"
                     data-embed="<?= esc(spotifyEmbedUrl($p->media_url)) ?>">
                <button
                  type="button"
                  class="play-btn w-full flex items-center justify-center gap-3 bg-gray-100 py-3 rounded-full hover:bg-[#FEE253]">
                  ▶ Play
                </button>

              </div>
            <?php else: ?>
              <a href="<?= base_url('blog/'.$p->slug) ?>"
                 class="click-sound w-full text-center bg-gray-100 py-3 rounded-full hover:bg-[#FEE253] transition">
                ▶ Open
              </a>
            <?php endif; ?>

          </div>
        </div>

        <?php endif; ?>
      <?php endforeach; ?>
    <?php else: ?>
      <div class="swiper-slide text-center text-gray-500">
        No podcast found
      </div>
    <?php endif; ?>

  </div>
</div>

</section>


<?php
if (!function_exists('randomPastelColor')) {
    function randomPastelColor()
    {
        $r = rand(200, 245);
        $g = rand(200, 245);
        $b = rand(200, 245);
        return "rgb($r, $g, $b)";
    }
}
?>


<section class="bg-white" >
  <div class="max-w-7xl xl:max-w-screen-2xl  mx-auto xl:mx-12 px-4 md:px-4 2xl:px-12 py-10 justify-self-center">

    <!-- HEADER -->
    <div class="flex items-center justify-between mb-12">
      <h1 class="text-[22px] md:text-[24px] font-[500] font-dm-sans text-[#361655]">
        PARENTING READS
      </h1>

      <a href="<?= base_url('all-parenting-reads') ?>">
        <button class="all-btn click-sound custom-shadow bg-[#FEE253] text-[16px] px-3 py-2 font-[400] hover:bg-yellow-500">
          Show more
        </button>
      </a>
    </div>

    <?php if (!empty($popularReads)): ?>

    <!-- 🔥 SWIPER -->
    <div class="swiper popularReadsSwiper">
      <div class="swiper-wrapper">

        <?php foreach ($popularReads as $index => $b): ?>
        <?php 
          // 🎨 BACKGROUND COLORS
          if ($index === 0) {
              $cardBg = '#b3e7ff';
          } elseif ($index === 1) {
              $cardBg = '#fdf2ba';
          } else {
              $cardBg = randomPastelColor();
          }

          $url  = base_url('blog/' . $b->slug);
          $date = date('d M Y', strtotime($b->created_at));

          // MEDIA
          $mediaUrl = '';
          $isVideo = false;
          $isAudio = false;

          if ($b->content_type === 'image') {
               if (!empty($b->media_url)) {
            $mediaUrl = $s3Base . '/uploads/blogs/' . $b->media_url;
        } elseif (!empty($b->default_blog_image)) {
            $mediaUrl = $s3Base . '/uploads/categories/' . $b->default_blog_image;
        } else {
            $mediaUrl = $s3Base . '/uploads/blogs/default-blog.png';
        }
    
          } elseif ($b->content_type === 'video') {
              $isVideo = true;
              if (strpos($b->media_url, 'youtu') !== false) {
                  preg_match('/(?:youtu\.be\/|v=)([^&]+)/', $b->media_url, $m);
                  $mediaUrl = "https://img.youtube.com/vi/".($m[1] ?? '')."/maxresdefault.jpg";
              } else {
                  $mediaUrl = $s3Base .'/uploads/blogs/' . $b->media_url;
              }
          } elseif ($b->content_type === 'audio') {
              $isAudio = true;
              $mediaUrl = !empty($b->spotify_thumbnail)
                  ? $b->spotify_thumbnail
                  : base_url('uploads/blogs/podcast.jpg');
          }
        ?>

        <!-- SLIDE -->
<div class="swiper-slide h-auto flex">
             <div class="rounded-lg shadow-md overflow-hidden flex flex-col relative h-full w-full"
               style="background-color: <?= $cardBg ?>;">

            <!-- IMAGE -->
<div class="relative group">

  <!-- FULL IMAGE CLICK AREA -->
  <a href="<?= $url ?>" class="block click-sound">

    <?php if ($isVideo && strpos($b->media_url, 'youtu') === false): ?>
      <video src="<?= $mediaUrl ?>"
             class="w-full h-56 object-cover"
             muted
             preload="metadata"
             playsinline
             style="pointer-events:none"></video>
    <?php else: ?>
      <img src="<?= $mediaUrl ?>" class="w-full h-56 ">
    <?php endif; ?>

    <!-- DARK OVERLAY -->
    <div class="absolute inset-0 bg-black bg-opacity-0 
                group-hover:bg-opacity-40 transition-all duration-300"></div>

  </a>

  <!-- VIDEO ICON -->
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

  <!-- ⭐ READING TIME -->
  <div class="absolute bottom-3 left-3 flex items-center gap-2 text-white 
              text-[15px] font-semibold drop-shadow-md
              opacity-0 group-hover:opacity-100 transition-all duration-300 z-20 pointer-events-none">

    <img src="<?= base_url('public/icon/clock.png'); ?>" class="w-5 h-5 object-contain">

    <?= !empty($b->reading_time) ? esc($b->reading_time).' read' : '1 min read' ?>
  </div>

</div>

            <!-- CONTENT -->
            <div class="p-4 flex flex-col flex-1">

              <!-- TAGS (UNCHANGED) -->
<div class="flex items-center gap-2 md:gap-4 mb-3 flex-wrap">

    <!-- ALL CATEGORIES -->
    <?php if (!empty($b->categories)): ?>
        <?php foreach ($b->categories as $cat): ?>
            <!--<a href="<?= base_url($cat->menu_slug . '/' . $cat->slug) ?>"-->
            <!--   class="click-sound flex items-center gap-1 md:gap-2 hover:text-gray-700">-->
            <!--    <div class="w-6 h-5 bg-[#FEE253] border border-black arrow-shadow"></div>-->
            <!--    <span class="text-[15px] font-[500]">-->
            <!--        <?= esc($cat->name) ?>-->
            <!--    </span>-->
            <!--</a>-->
        <?php endforeach; ?>
    <?php endif; ?>

    <!-- MULTIPLE SUBCATEGORIES -->
    <?php foreach ($b->subcategories as $sc): ?>
        <!--<a href="<?= base_url($b->menuSlug . '/' . $b->category->slug . '/' . implode('/', buildSubcategoryPath($sc->id))) ?>"-->
        <!--   class="click-sound flex items-center gap-1 md:gap-2 hover:text-gray-700">-->
        <!--    <div class="w-6 h-5 bg-[#1a99ee] border border-black arrow-shadow"></div>-->
        <!--    <span class="text-[15px] font-[500]">-->
        <!--        <?= esc($sc->name) ?>-->
        <!--    </span>-->
        <!--</a>-->
    <?php endforeach; ?>

</div>

              <!-- TITLE -->
              <a href="<?= $url ?>" class="click-sound contents">
                <p class="contents text-[18px] lg:text-[20px] font-[400] text-black mb-4">
                  <?= esc($b->title) ?>
                </p>
              </a>
                <!-- SHORT DESCRIPTION -->
              <?php
                $shortDesc = !empty($b->short_description)
                    ? $b->short_description
                    : strip_tags($b->description ?? '');
                ?>
                
                <p class="text-[15px] text-gray-700 mb-4 mt-1">
                  <?= esc($shortDesc) ?>
                </p>
              <!-- AUTHOR -->
              <?php
               
              $author = ($b->author_type === 'author') 
                    ? $b->author_name 
                    : $b->admin_name;
                
                if ($b->author_type === 'author') {
                    $authorImg = !empty($b->author_image)
                        ? $s3Base . '/uploads/authors/' . $b->author_image
                        : '';
                } else {
                    $authorImg = !empty($b->admin_image)
                        ? $s3Base . '/uploads/admin/' . $b->admin_image
                        : '';
                }

                $authorSlug = strtolower(str_replace(' ','-',trim($author)));
                $authorLink = base_url("author/$authorSlug-{$b->author_id}-{$b->author_type}");
              ?>

              <div class="flex items-center gap-3 mt-auto">
                <a href="<?= $authorLink ?>">
                  <img src="<?= $authorImg ?>" class="click-sound w-10 h-10 rounded-full object-cover">
                </a>
                <div>
                  <a href="<?= $authorLink ?>" class="click-sound font-[500] text-[15px]"><?= esc($author) ?></a>
                  <span class="ms-3 text-[13px] text-gray-600"><?= $date ?></span>
                </div>
              </div>

              <a href="<?= $url ?>" class="click-sound mt-2 underline text-[16px] font-[500]">
                Read More
              </a>

            </div>
          </div>
        </div>

        <?php endforeach; ?>
      </div>
    </div>

    <?php else: ?>
      <div class="flex items-center justify-center min-h-[300px]">
        <p class="text-[22px] font-[500] text-gray-500">No blogs found</p>
      </div>
    <?php endif; ?>

  </div>
</section>



 <section class="bg-white">
        <div class="max-w-7xl xl:max-w-screen-2xl  mx-auto xl:mx-12  px-4 md:px-4 2xl:px-12 py-10 2xl:py-0 2xl:pb-10 justify-self-center">
            <!-- Main Grid -->
            <div class="grid grid-cols-1 lg:grid-cols-2 lg:items-center">
                
                <!-- Left Content -->
                <div class="flex flex-col justify-start">
                    
                    <!-- Subtitle -->
                    <p class="text-[#371756] text-center md:text-left text-[22px] md:text-[24px] font-[500] mb-8">
                        Your Parenting Companion
                    </p>

                    <!-- Main Heading -->
                    <h2 class="text-[26px] md:text-[30px] lg:text-[35px] font-[500] text-gray-900 leading-tight mb-8">
                        Parent with Purpose is your resource pool for EVERYTHING PARENTING . Think of us as your gang of girlfriends sharing advice, suggestions, and experiences from experts and fellow parents.

                    </h2>

                    <!-- Features List -->
         <div class="space-y-6 mb-10">
                        
    <!-- Feature 1 -->
    <div class="flex gap-4 items-start">
        <div class="check-icon w-6 h-6 flex-shrink-0 mt-1">
            <img 
                src="<?= base_url('public/front/images/Vector1.png'); ?>" 
                alt="check" 
                class="w-full h-full object-contain"
            />
        </div>
        <p class="text-gray-700 text-[17px] font-[400] leading-relaxed">
            <span class="font-[500] text-gray-900">
                Find Your Child's Stage
            </span><br>
            Content organized by age—from pregnancy to teens—so you get advice that’s relevant right now.
        </p>
    </div>

    <!-- Feature 2 -->
    <div class="flex gap-4 items-start">
        <div class="check-icon w-6 h-6 flex-shrink-0 mt-1">
            <img 
                src="<?= base_url('public/front/images/Vector1.png'); ?>" 
                alt="check" 
                class="w-full h-full object-contain"
            />
        </div>
        <p class="text-gray-700 text-[17px] font-[400] leading-relaxed">
            <span class="font-[500] text-gray-900">
                Learn Your Way
            </span><br>
            Articles, videos, podcasts, and courses—available in formats that fit your schedule and learning style.
        </p>
    </div>

    <!-- Feature 3 -->
    <div class="flex gap-4 items-start">
        <div class="check-icon w-6 h-6 flex-shrink-0 mt-1">
            <img 
                src="<?= base_url('public/front/images/Vector1.png'); ?>" 
                alt="check" 
                class="w-full h-full object-contain"
            />
        </div>
        <p class="text-gray-700 text-[17px] font-[400] leading-relaxed">
            <span class="font-[500] text-gray-900">
                Curated Solutions Ready
            </span><br>
            Expert-vetted book lists, meal plans, product recommendations, and India-focused resources—no endless searching needed.
        </p>
    </div>

</div>


                   

                </div>

                <!-- Right Illustration -->
                <div class="flex justify-center items-center">
  <img 
    src="<?= base_url('public/images/school.png'); ?>" 
    alt="Illustration" 
    class="w max-w h-auto object-contain"
  />
</div>


            </div>
             <!-- CTA Button -->
                    <div>
                         <a href="<?= base_url('contact-us'); ?>">
                        <button class="all-btn click-sound contact-btn">
                            Contact Us
                        </button>
                        </a>
                    </div>
        </div>
    </section>
    
    
 
    
<?php if (!empty($homeCategoryBlogs)): ?>

<section class="max-w-7xl xl:max-w-screen-2xl  mx-auto xl:mx-12 px-4 md:px-4 2xl:px-12 py-10 justify-self-center">

  <!-- HEADER -->
  <div class="flex items-center justify-between mb-12">
    <h1 class="uppercase text-[22px] md:text-[24px] font-[500] font-dm-sans text-[#361655]">
        <?= esc($homeCategory->name) ?>
    </h1>

    <a href="<?= base_url($parentingMenu->slug . '/' . $homeCategory->slug) ?>"
       class="all-btn click-sound custom-shadow bg-[#FEE253] text-[16px] px-3 py-2 
              font-dm-sans text-black font-[400] hover:bg-yellow-500 inline-block">
        Show more
    </a>
  </div>

  <!-- SWIPER -->
  <div class="swiper mySwiper">
    <div class="swiper-wrapper">

<?php foreach ($homeCategoryBlogs as $b): ?>

<?php
    $url = base_url('blog/' . $b->slug);
    $date = date('d M Y', strtotime($b->created_at));

    /* MEDIA */
    $mediaUrl = '';
    $isVideo  = false;
    $isAudio  = false;

    if ($b->content_type === 'image') {
          if (!empty($b->media_url)) {
            $mediaUrl = $s3Base . '/uploads/blogs/' . $b->media_url;
        } elseif (!empty($b->default_blog_image)) {
            $mediaUrl = $s3Base . '/uploads/categories/' . $b->default_blog_image;
        } else {
            $mediaUrl = $s3Base . '/uploads/blogs/default-blog.png';
        }
    }
    elseif ($b->content_type === 'video') {
        $isVideo = true;
        if (strpos($b->media_url, 'youtu') !== false) {
            preg_match('/(?:youtu\.be\/|v=)([^&]+)/', $b->media_url, $m);
            $mediaUrl = "https://img.youtube.com/vi/".($m[1] ?? '')."/maxresdefault.jpg";
        } else {
            $mediaUrl =  $s3Base .'/uploads/blogs/' . $b->media_url;
        }
    }
    elseif ($b->content_type === 'audio') {
        $isAudio = true;
        $mediaUrl = (strpos($b->media_url, 'spotify.com') !== false && !empty($b->spotify_thumbnail))
            ? $b->spotify_thumbnail
            : base_url('public/front/images/audio-placeholder.jpg');
    }

    /* AUTHOR */
    $authorName = $b->author_type === 'author' ? $b->author_name : $b->admin_name;
    $authorImg = ($b->author_type === 'author')
          ? (!empty($b->author_image)
              ?  $s3Base .'/uploads/authors/'.$b->author_image
              : base_url('public/front/images/default-profile.png'))
          : (!empty($b->admin_image)
              ?  $s3Base .'/uploads/admin/'.$b->admin_image
              : base_url('public/front/images/default-profile.png'));

    $authorSlug = strtolower(str_replace(' ', '-', trim($authorName)));
    $authorLink = base_url('author/' . $authorSlug . '-' . $b->author_id . '-' . $b->author_type);
?>

<div class="swiper-slide">
<div class="bg-white rounded-lg shadow-md overflow-hidden flex flex-col w-full h-full">

<!-- IMAGE AREA -->
<div class="relative">

    <!-- IMAGE CLICKABLE -->
    <a href="<?= $url ?>" class="click-sound block">
        <?php if ($isVideo && strpos($b->media_url, 'youtu') === false): ?>
            <video src="<?= $mediaUrl ?>"
                   class="w-full h-56 2xl:h-60 object-cover pregnancy-image"
                   preload="metadata" muted playsinline
                   onloadedmetadata="this.currentTime=0.1;"
                   style="pointer-events:none;"></video>
        <?php else: ?>
            <img src="<?= $mediaUrl ?>"
                 class="w-full h-56 2xl:h-60 pregnancy-image">
        <?php endif; ?>
    </a>

    <!-- OVERLAY (FIXED – DOES NOT BLOCK CLICKS) -->
    <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-40 
                transition-all duration-300 pointer-events-none"></div>

    <!-- VIDEO ICON (CLICKABLE) -->
    <?php if ($isVideo): ?>
        <span class="click-sound post-format-icon absolute top-3 right-3 z-30">
            <a class="cs-format-video" href="<?= $url ?>"></a>
        </span>
    <?php endif; ?>

    <!-- AUDIO ICON (CLICKABLE) -->
    <?php if ($isAudio): ?>
      <span class="click-sound post-format-icon absolute top-3 right-3 z-30">
        <a href="<?= $url ?>"
           class="w-10 h-10 flex items-center justify-center rounded-full bg-white/90 transition">
            <img src="<?= base_url('public/front/music4.png') ?>" class="w-6 h-6" alt="Audio">
        </a>
    </span>
    <?php endif; ?>

    <!-- READING TIME -->
    <div class="absolute bottom-3 left-3 flex items-center gap-2 text-white
                text-[15px] font-semibold drop-shadow-md opacity-0
                group-hover:opacity-100 transition-all duration-300 z-30">
        <img src="<?= base_url('public/icon/clock.png'); ?>" class="w-5 h-5">
        <?= !empty($b->reading_time) ? esc($b->reading_time) . ' read' : '1 min read'; ?>
    </div>

</div>

<!-- CONTENT -->
<div class="p-4 flex flex-col flex-1">
<div class="flex items-center gap-2 md:gap-4 mb-3 flex-wrap">
    <!-- TAGS -->
    <!-- ALL CATEGORIES -->
    <?php if (!empty($b->categories)): ?>
        <?php foreach ($b->categories as $cat): ?>
            <!--<a href="<?= base_url($cat->menu_slug . '/' . $cat->slug) ?>"-->
            <!--   class="click-sound flex items-center gap-1 md:gap-2 hover:text-gray-700">-->
            <!--    <div class="w-6 h-5 bg-[#FEE253] border border-black arrow-shadow"></div>-->
            <!--    <span class="text-[15px] font-[500]">-->
            <!--        <?= esc($cat->name) ?>-->
            <!--    </span>-->
            <!--</a>-->
        <?php endforeach; ?>
    <?php endif; ?>

    <!-- MULTIPLE SUBCATEGORIES -->
    <?php foreach ($b->subcategories as $sc): ?>
        <!--<a href="<?= base_url($b->menuSlug . '/' . $b->category->slug . '/' . implode('/', buildSubcategoryPath($sc->id))) ?>"-->
        <!--   class="click-sound flex items-center  md:gap-2 hover:text-gray-700">-->
        <!--    <div class="w-6 h-5 bg-[#1a99ee] border border-black arrow-shadow"></div>-->
        <!--    <span class="text-[15px] font-[500]">-->
        <!--        <?= esc($sc->name) ?>-->
        <!--    </span>-->
        <!--</a>-->
    <?php endforeach; ?>

</div>


    <!-- TITLE (SAME AS STATIC) -->
    <a href="<?= $url ?>" class="click-sound contents">
        <p class="contents text-[18px] lg:text-[20px] font-[400] text-black leading-snug mb-4">
            <?= esc($b->title) ?>
        </p>
    </a>
    <?php
        $shortDesc = !empty($b->short_description)
            ? $b->short_description
            : strip_tags($b->description ?? '');
    ?>
    
    <p class="text-[15px] text-gray-700 mb-4 mt-1">
      <?= esc($shortDesc) ?>
    </p>
    <!-- AUTHOR + DATE (FIXED) -->
   <div class="mt-auto flex items-center gap-3">

    <!-- AUTHOR IMAGE -->
    <a href="<?= $authorLink ?>">
        <img src="<?= $authorImg ?>" class="click-sound w-10 h-10 rounded-full object-cover">
    </a>

    <!-- AUTHOR NAME + DATE (INLINE) -->
    <div class="flex items-center gap-2">
        <a href="<?= $authorLink ?>"
           class="click-sound font-[500] text-gray-900 text-[16px] hover:text-gray-700">
            <?= esc($authorName) ?>
        </a>

        

        <span class="ms-3 text-gray-600 text-[14px]">
            <?= $date ?>
        </span>
    </div>


</div>
<a href="<?= $url ?>"
   class="click-sound inline-block mt-3 text-black underline text-[16px] font-[500] hover:text-gray-700">
   Read More
</a>

</div>
</div>

</div>

<?php endforeach; ?>


    </div>
  </div>
</section>

<?php endif; ?>
    
<section class="bg-white">

  <div class="max-w-7xl xl:max-w-screen-2xl  mx-auto xl:mx-12 px-4 md:px-4 2xl:px-12 py-10 justify-self-center">

    <!-- HEADER -->
    <div class="flex justify gap-20 items-center flex-wrap mb-6 px-3">
      <div class="flex items-center gap-3">
       <h2 class="text-[24px] font-[500] font-dm-sans text-[#361655]">
          All Featured Posts  (<?= $featuredPostCount ?>)
         
        </h2>
      </div>

      <!-- CATEGORY BUTTONS -->
  <div id="categoryRow" class="flex flex-wrap gap-10">
<?php foreach ($featuredCategories as $i => $cat): ?>

<?php
  $colors = ['#1a99ee', '#fee253', '#ffb3fa', '#de3b6f', '#4ade80', '#f97316'];
  $color  = $colors[crc32($cat->slug) % count($colors)];
?>

<button
  class="category-btn click-sound flex items-center gap-2 <?= $i === 0 ? 'active' : '' ?>"
  data-category="<?= esc($cat->slug) ?>">

  <span class="border border-black arrow-shadow w-6 h-5 flex items-center justify-center"
        style="background-color: <?= $color ?>;">
    <span class="tick text-white text-[14px]">✔</span>
  </span>

  <span class="text-[15px] font-[500]">
    <?= esc($cat->name) ?>
  </span>

</button>
<?php endforeach; ?>
</div>

    </div>

    <hr class="border-black"/>

    <!-- POSTS GRID -->
    <div class="pt-12 grid grid-cols-1 lg:grid-cols-3 gap-8">

      <!-- POSTS -->
      <div class="lg:col-span-2">
        <div class="scroll-container">
          <div class="scroll-content" id="scrollContent"></div>
        </div>
      </div>

      <!-- QR -->
      <div class="flex click-sound flex-col items-center justify-center text-center">
        <a href="#" class="text-[20px] text-[#361655] font-[500] mb-3 hover:underline">
          Chat With Us On WhatsApp<br/>To Know More
        </a>
        <img src="<?= base_url('public/images/whatsapp_qr.png'); ?>" class="w-52 h-52 lg:w-60 lg:h-60" />
      </div>

    </div>
  </div>
</section>

<script>
  const allPosts = <?= $featuredPostsJson ?>;
</script>



<?php if (!empty($secondCategoryBlogs)): ?>

<section class="max-w-7xl xl:max-w-screen-2xl 2xl:max-w-8xl  mx-auto xl:mx-12 px-4 md:px-4 2xl:px-12 py-10 justify-self-center">

  <!-- HEADER -->
  <div class="flex items-center justify-between mb-12">
    <h1 class="uppercase text-[22px] md:text-[24px] font-[500] font-dm-sans text-[#361655]">
        <?= esc($secondCategory->name) ?>
    </h1>

    <a  href="<?= base_url($parentingMenu->slug . '/' . $secondCategory->slug) ?>"
       class="all-btn click-sound custom-shadow bg-[#FEE253] text-[16px] px-3 py-2 
              font-dm-sans text-black font-[400] hover:bg-yellow-500 inline-block">
        Show more
    </a>
  </div>

  <!-- SWIPER -->
  <div class="swiper mySwiper">
    <div class="swiper-wrapper">

<?php foreach ($secondCategoryBlogs as $b): ?>

<?php
    $url = base_url('blog/' . $b->slug);
    $date = date('d M Y', strtotime($b->created_at));

    /* MEDIA */
    $mediaUrl = '';
    $isVideo  = false;
    $isAudio  = false;

    if ($b->content_type === 'image') {
        if (!empty($b->media_url)) {
            $mediaUrl = $s3Base . '/uploads/blogs/' . $b->media_url;
        } elseif (!empty($b->default_blog_image)) {
            $mediaUrl = $s3Base . '/uploads/categories/' . $b->default_blog_image;
        } else {
            $mediaUrl = $s3Base . '/uploads/blogs/default-blog.png';
        }
    }
    elseif ($b->content_type === 'video') {
        $isVideo = true;
        if (strpos($b->media_url, 'youtu') !== false) {
            preg_match('/(?:youtu\.be\/|v=)([^&]+)/', $b->media_url, $m);
            $mediaUrl = "https://img.youtube.com/vi/".($m[1] ?? '')."/maxresdefault.jpg";
        } else {
            $mediaUrl =  $s3Base .'/uploads/blogs/' . $b->media_url;
        }
    }
    elseif ($b->content_type === 'audio') {
        $isAudio = true;
        $mediaUrl = (strpos($b->media_url, 'spotify.com') !== false && !empty($b->spotify_thumbnail))
            ? $b->spotify_thumbnail
            : base_url('public/front/images/audio-placeholder.jpg');
    }

    /* AUTHOR */
    $authorName = $b->author_type === 'author' ? $b->author_name : $b->admin_name;
   $authorImg = ($b->author_type === 'author')
          ? (!empty($b->author_image)
              ?  $s3Base .'/uploads/authors/'.$b->author_image
              : base_url('public/front/images/default-profile.png'))
          : (!empty($b->admin_image)
              ?  $s3Base .'/uploads/admin/'.$b->admin_image
              : base_url('public/front/images/default-profile.png'));
    $authorSlug = strtolower(str_replace(' ', '-', trim($authorName)));
    $authorLink = base_url('author/' . $authorSlug . '-' . $b->author_id . '-' . $b->author_type);
?>

<div class="swiper-slide">
<div class="bg-white rounded-lg shadow-md overflow-hidden flex flex-col w-full h-full">

<!-- IMAGE AREA -->
<div class="relative">

    <!-- IMAGE CLICKABLE -->
    <a href="<?= $url ?>" class="click-sound block">
        <?php if ($isVideo && strpos($b->media_url, 'youtu') === false): ?>
            <video src="<?= $mediaUrl ?>"
                   class="w-full h-56 2xl:h-60 object-cover pregnancy-image"
                   preload="metadata" muted playsinline
                   onloadedmetadata="this.currentTime=0.1;"
                   style="pointer-events:none;"></video>
        <?php else: ?>
            <img src="<?= $mediaUrl ?>"
                 class="w-full h-56 2xl:h-60  pregnancy-image">
        <?php endif; ?>
    </a>

    <!-- OVERLAY (FIXED – DOES NOT BLOCK CLICKS) -->
    <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-40 
                transition-all duration-300 pointer-events-none"></div>

    <!-- VIDEO ICON (CLICKABLE) -->
    <?php if ($isVideo): ?>
        <span class="click-sound post-format-icon absolute top-3 right-3 z-30">
            <a class="cs-format-video" href="<?= $url ?>"></a>
        </span>
    <?php endif; ?>

    <!-- AUDIO ICON (CLICKABLE) -->
    <?php if ($isAudio): ?>
         <span class="click-sound post-format-icon absolute top-3 right-3 z-30">
        <a href="<?= $url ?>"
           class="w-10 h-10 flex items-center justify-center rounded-full bg-white/90 transition">
            <img src="<?= base_url('public/front/music4.png') ?>" class="w-6 h-6" alt="Audio">
        </a>
    </span>
    <?php endif; ?>

    <!-- READING TIME -->
    <div class="absolute bottom-3 left-3 flex items-center gap-2 text-white
                text-[15px] font-semibold drop-shadow-md opacity-0
                group-hover:opacity-100 transition-all duration-300 z-30">
        <img src="<?= base_url('public/icon/clock.png'); ?>" class="w-5 h-5">
        <?= !empty($b->reading_time) ? esc($b->reading_time) . ' read' : '1 min read'; ?>
    </div>

</div>

<!-- CONTENT -->
<div class="p-4 flex flex-col flex-1">

    <!-- TAGS -->
  <!-- TAGS -->
<div class="flex items-center gap-2 md:gap-4 mb-3 flex-wrap">

    <!-- ALL CATEGORIES -->
    <?php if (!empty($b->categories)): ?>
        <?php foreach ($b->categories as $cat): ?>
            <!--<a href="<?= base_url($cat->menu_slug . '/' . $cat->slug) ?>"-->
            <!--   class="click-sound flex items-center gap-1 md:gap-2 hover:text-gray-700">-->
            <!--    <div class="w-6 h-5 bg-[#FEE253] border border-black arrow-shadow"></div>-->
            <!--    <span class="text-[15px] font-[500]">-->
            <!--        <?= esc($cat->name) ?>-->
            <!--    </span>-->
            <!--</a>-->
        <?php endforeach; ?>
    <?php endif; ?>

    <!-- MULTIPLE SUBCATEGORIES -->
    <?php foreach ($b->subcategories as $sc): ?>
        <!--<a href="<?= base_url($b->menuSlug . '/' . $b->category->slug . '/' . implode('/', buildSubcategoryPath($sc->id))) ?>"-->
        <!--   class="click-sound flex items-center  md:gap-2 hover:text-gray-700">-->
        <!--    <div class="w-6 h-5 bg-[#1a99ee] border border-black arrow-shadow"></div>-->
        <!--    <span class="text-[15px] font-[500]">-->
        <!--        <?= esc($sc->name) ?>-->
        <!--    </span>-->
        <!--</a>-->
    <?php endforeach; ?>

</div>


    <!-- TITLE (SAME AS STATIC) -->
    <a href="<?= $url ?>" class="click-sound contents">
        <p class="contents text-[18px] lg:text-[20px] font-[400] text-black leading-snug mb-4">
            <?= esc($b->title) ?>
        </p>
    </a>
 <?php
                $shortDesc = !empty($b->short_description)
                    ? $b->short_description
                    : strip_tags($b->description ?? '');
                ?>
                
                <p class="text-[15px] text-gray-700 mb-4 mt-1">
                  <?= esc($shortDesc) ?>
                </p>
    <!-- AUTHOR + DATE (FIXED) -->
   <div class="mt-auto flex items-center gap-3">

    <!-- AUTHOR IMAGE -->
    <a href="<?= $authorLink ?>">
        <img src="<?= $authorImg ?>" class="click-sound w-10 h-10 rounded-full object-cover">
    </a>

    <!-- AUTHOR NAME + DATE (INLINE) -->
    <div class="flex items-center gap-2">
        <a href="<?= $authorLink ?>"
           class="click-sound font-[500] text-gray-900 text-[16px] hover:text-gray-700">
            <?= esc($authorName) ?>
        </a>

        

        <span class="ms-3 text-gray-600 text-[14px]">
            <?= $date ?>
        </span>
    </div>


</div>
<a href="<?= $url ?>"
   class="click-sound inline-block mt-3 text-black underline text-[16px] font-[500] hover:text-gray-700">
   Read More
</a>

</div>

</div>
</div>

<?php endforeach; ?>


    </div>
  </div>
</section>

<?php endif; ?>

<!--<section class=" bg-white">-->
<!--  <div class="max-w-7xl 2xl:max-w-screen-2xl mx-auto px-4 md:px-4 2xl:px-12 py-10">-->
    <!-- Heading -->
<!--    <h2 class="text-2xl md:text-[33px] font-[500] text-[#361655] mb-12 md:mb-20">-->
<!--      Parent Empowerment Courses-->
<!--    </h2>-->

    <!-- Cards Wrapper -->
<!--    <div class="relative flex flex-col md:flex-row justify-center 2xl:justify-between items-center md:items-end mb-10 gap-8 md:gap-0">-->

      <!-- Left Card -->
<!--      <div class="relative bg-[#FDF2BA] p-3 flex-shrink-0 -->
<!--                  w-full max-w-[400px] 2xl:max-w-[450px]  flex justify-center items-end md:mr-20">-->
        <!-- Speech Bubble -->
<!--        <div class="absolute bottom-[16rem] left-[80%] md:left-[15rem] 2xl:bottom-[18rem] 2xl:left-[17rem] transform -translate-x-1/2 md:translate-x-0 w-40 md:w-60">-->
<!--          <img src="<?= base_url('public/images/courses/logo.png') ?>" -->
<!--               alt="Speech Bubble" class="w-full">-->
<!--          <div class="absolute inset-0 flex flex-col items-center justify-center -->
<!--                      text-[10px] md:text-[11px] top-[2rem] font-[600] text-[#3A285C] leading-tight text-center">-->
<!--            New Video Every<br>Monday & Saturday-->
<!--          </div>-->
<!--        </div>-->

        <!-- Person Image -->
<!--        <img src="<?= base_url('public/images/courses/ruchira.png') ?>" -->
<!--             alt="Parent" class="border-[6px] border-white w-full h-auto object-contain">-->
<!--      </div>-->

      <!-- Button Positioned Above Middle & Right Cards -->
          <!-- ✅ Button Positioned Above 2nd & 3rd Cards -->
<!--      <div class="relative md:absolute top:[10rem] md:top-0 md:right-0 z-10">-->
<!--        <a href="#" -->
<!--           class="all-btn click-sound custom-shadow bg-[#FEE253] text-[17px] font-dm-sans text-black px-3 py-2 font-[400] hover:bg-yellow-500   border border-black ">-->
<!--          Explore More Courses-->
<!--        </a>-->
<!--      </div>-->

      <!-- Middle Card -->
<!--      <div class="bg-white overflow-hidden w-full max-w-[360px] 2xl:max-w-[380px] flex flex-col justify-end md:mr-12">-->
<!--        <img src="<?= base_url('public/images/courses/course1.png') ?>" -->
<!--             alt="Newborn Care" class="w-full object-cover">-->
<!--        <div class="p-4 text-left">-->
<!--          <h3 class="text-[20px] md:text-[22px] font-[500] text-gray-800">Newborn Care 101</h3>-->
<!--          <p class="text-[15px] md:text-[17px] font-[400] text-gray-800">Understanding your baby's needs in the first 3 months</p>-->
<!--        </div>-->
<!--      </div>-->

      <!-- Right Card -->
<!--      <div class="bg-white overflow-hidden w-full max-w-[360px] 2xl:max-w-[380px] flex flex-col justify-end mt-4 md:mt-0">-->
<!--        <img src="<?= base_url('public/images/courses/course1.png') ?>" -->
<!--             alt="Newborn Care" class="w-full object-cover">-->
<!--        <div class="p-4 text-left">-->
<!--          <h3 class="text-[20px] md:text-[22px] font-[500] text-gray-800">Newborn Care 101</h3>-->
<!--          <p class="text-[15px] md:text-[17px] font-[400] text-gray-800">Understanding your baby's needs in the first 3 months</p>-->
<!--        </div>-->
<!--      </div>-->

<!--    </div>-->
<!--  </div>-->
<!--</section>-->
<?php if (!empty($categorySections)): ?>
<?php foreach ($categorySections as $section): ?>

<section class="max-w-7xl xl:max-w-screen-2xl 2xl:max-w-8xl mx-auto xl:mx-12 px-4 md:px-4 2xl:px-12 py-10 justify-self-center">

  <!-- HEADER -->
  <div class="flex items-center justify-between mb-12">
    <h1 class="uppercase text-[22px] md:text-[24px] font-[500] font-dm-sans text-[#361655]">
        <?= esc($section['category']->name) ?>
    </h1>

    <a href="<?= base_url($parentingMenu->slug . '/' . $section['category']->slug) ?>"
       class="all-btn click-sound custom-shadow bg-[#FEE253] px-3 py-2
              font-dm-sans text-black font-[400] hover:bg-yellow-500 inline-block">
        Show more
    </a>
  </div>

  <!-- SWIPER -->
  <div class="swiper allSwiper <?= $section['reverse'] ? 'swiper-reverse' : '' ?>">
    <div class="swiper-wrapper">

<?php foreach ($section['blogs'] as $b): ?>

<?php
    $url  = base_url('blog/' . $b->slug);
    $date = date('d M Y', strtotime($b->created_at));

    /* MEDIA */
    $mediaUrl = '';
    $isVideo  = false;
    $isAudio  = false;

    if ($b->content_type === 'image') {
         if (!empty($b->media_url)) {
            $mediaUrl = $s3Base . '/uploads/blogs/' . $b->media_url;
        } elseif (!empty($b->default_blog_image)) {
            $mediaUrl = $s3Base . '/uploads/categories/' . $b->default_blog_image;
        } else {
            $mediaUrl = $s3Base . '/uploads/blogs/default-blog.png';
        }
    } elseif ($b->content_type === 'video') {
        $isVideo = true;
        if (strpos($b->media_url, 'youtu') !== false) {
            preg_match('/(?:youtu\.be\/|v=)([^&]+)/', $b->media_url, $m);
            $mediaUrl = 'https://img.youtube.com/vi/' . ($m[1] ?? '') . '/maxresdefault.jpg';
        } else {
            $mediaUrl =  $s3Base .'/uploads/blogs/' . $b->media_url;
        }
    } elseif ($b->content_type === 'audio') {
        $isAudio = true;
        $mediaUrl = (strpos($b->media_url, 'spotify.com') !== false && !empty($b->spotify_thumbnail))
            ? $b->spotify_thumbnail
            : base_url('public/front/images/audio-placeholder.jpg');
    }

    /* AUTHOR */
    $authorName = ($b->author_type === 'author') ? $b->author_name : $b->admin_name;

    $authorImg = ($b->author_type === 'author')
        ? (!empty($b->author_image)
            ?  $s3Base .'/uploads/authors/' . $b->author_image
            : base_url('public/front/images/default-profile.png'))
        : (!empty($b->admin_image)
            ?  $s3Base .'/uploads/admin/' . $b->admin_image
            : base_url('public/front/images/default-profile.png'));

    $authorSlug = strtolower(str_replace(' ', '-', trim($authorName)));
    $authorLink = base_url('author/' . $authorSlug . '-' . $b->author_id . '-' . $b->author_type);
?>

<!-- CARD -->
<div class="swiper-slide">
<div class="bg-white rounded-lg shadow-md overflow-hidden flex flex-col w-full h-full">

  <!-- IMAGE AREA -->
  <div class="relative overflow-hidden group">

    <?php if ($isAudio): ?>
        <!-- 🔥 BLUR BACKGROUND (ONLY AUDIO) -->
        <div class="absolute inset-0 bg-cover bg-center blur-bg"
             style="background-image: url('<?= $mediaUrl ?>');filter:blur(7px);">
        </div>
    <?php endif; ?>

    <a href="<?= $url ?>" class="click-sound block relative z-10">
      <?php if ($isVideo && strpos($b->media_url, 'youtu') === false): ?>
        <video src="<?= $mediaUrl ?>"
               class="w-full h-56 2xl:h-60 object-cover pregnancy-image"
               preload="metadata" muted playsinline
               onloadedmetadata="this.currentTime=0.1;"
               style="pointer-events:none;"></video>
      <?php else: ?>
        <img src="<?= $mediaUrl ?>"
     class="w-full h-56 2xl:h-60 <?= $isAudio ? 'object-contain' : 'object-cover' ?> pregnancy-image">
      <?php endif; ?>
    </a>

    <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-40
                transition-all duration-300 pointer-events-none"></div>

    <?php if ($isVideo): ?>
      <span class="click-sound post-format-icon absolute top-3 right-3 z-30">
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

    <div class="absolute bottom-3 left-3 flex items-center gap-2 text-white
                text-[15px] font-semibold drop-shadow-md opacity-0
                group-hover:opacity-100 transition-all duration-300 z-30">
      <img src="<?= base_url('public/icon/clock.png'); ?>" class="w-5 h-5">
      <?= !empty($b->reading_time) ? esc($b->reading_time) . ' read' : '1 min read'; ?>
    </div>

  </div>

  <!-- CONTENT -->
  <div class="p-4 flex flex-col flex-1">

    <!-- TAGS -->
<div class="flex items-center gap-2 md:gap-4 mb-3 flex-wrap">

    <!-- ALL CATEGORIES -->
    <?php if (!empty($b->categories)): ?>
        <?php foreach ($b->categories as $cat): ?>
            <!--<a href="<?= base_url($cat->menu_slug . '/' . $cat->slug) ?>"-->
            <!--   class="click-sound flex items-center gap-1 md:gap-2 hover:text-gray-700">-->
            <!--    <div class="w-6 h-5 bg-[#FEE253] border border-black arrow-shadow"></div>-->
            <!--    <span class="text-[15px] font-[500]">-->
            <!--        <?= esc($cat->name) ?>-->
            <!--    </span>-->
            <!--</a>-->
        <?php endforeach; ?>
    <?php endif; ?>

    <!-- MULTIPLE SUBCATEGORIES -->
    <?php foreach ($b->subcategories as $sc): ?>
        <!--<a href="<?= base_url($b->menuSlug . '/' . $b->category->slug . '/' . implode('/', buildSubcategoryPath($sc->id))) ?>"-->
        <!--   class="click-sound flex items-center  md:gap-2 hover:text-gray-700">-->
        <!--    <div class="w-6 h-5 bg-[#1a99ee] border border-black arrow-shadow"></div>-->
        <!--    <span class="text-[15px] font-[500]">-->
        <!--        <?= esc($sc->name) ?>-->
        <!--    </span>-->
        <!--</a>-->
    <?php endforeach; ?>

</div>
    <div class="flex flex-col flex-1">

    <!-- TITLE -->
    <a href="<?= $url ?>" class="click-sound contents">
      <p class="contents text-[18px] lg:text-[20px] font-[400] text-black leading-snug mb-4 line-clamp-2">
        <?= esc($b->title) ?>
      </p>
    </a>
 <?php
                $shortDesc = !empty($b->short_description)
                    ? $b->short_description
                    : strip_tags($b->description ?? '');
                ?>
                
                <p class="text-[15px] text-gray-700 mb-4 mt-1 line-clamp-3">
                  <?= esc($shortDesc) ?>
                </p>
</div>
    <!-- AUTHOR -->
    <div class="mt-auto">
    <div class="flex items-center gap-3">
      <a href="<?= $authorLink ?>">
        <img src="<?= $authorImg ?>" class="click-sound w-10 h-10 rounded-full object-cover">
      </a>

      <div class="flex items-center gap-2">
        <a href="<?= $authorLink ?>"
           class="click-sound font-[500] text-gray-900 text-[16px] hover:text-gray-700">
          <?= esc($authorName) ?>
        </a>
        <span class="ms-3 text-gray-600 text-[14px]"><?= $date ?></span>
      </div>
    </div>

    <a href="<?= $url ?>"
       class="click-sound inline-block mt-3 text-black underline text-[16px] font-[500] hover:text-gray-700">
      Read More
    </a>
    </div>

  </div>
</div>
</div>

<?php endforeach; ?>

    </div>
  </div>
</section>

<?php endforeach; ?>
<?php endif; ?>


<?php if (!empty($play_music)) : ?>
<audio id="bgAudio" loop>
    <source src="<?= base_url('public/front/images/bgmusic.mp3'); ?>" type="audio/mpeg">
</audio>

<div id="audioControl" class=" audio-control paused" style="outline: 1px solid rgba(0, 0, 0, 0.4);" data-no-click-sound>
    <img src="<?= base_url('public/front/sound.png'); ?>" alt="Sound" class="">
    <span class="mute-line"></span>
</div>

<script>
document.addEventListener("mousedown", function (e) {
    const audio = document.getElementById("bgAudio");
    const btn   = document.getElementById("audioControl");
    
    // 🔥 Prevent interference if clicking the button itself
    if (e.target.closest('#audioControl')) return;

    if (audio) {
      if (localStorage.getItem('bgMusic') === 'paused') return;
      audio.muted = false;
      audio.volume = 0.2;
      audio.play().catch(err => console.log("Audio play failed after interaction:", err));
    }
}, { once: true });
</script>
<?php endif; ?>



 



<?= $this->include('frontend/include/footer'); ?>

<?= $this->include('frontend/include/footerjs'); ?>


<script>
document.addEventListener('click', function (e) {
    const btn = e.target.closest('.play-btn');
    const closeBtn = e.target.closest('.close-spotify');

    // Handle Close Button
    if (closeBtn) {
        const container = closeBtn.closest('.spotify-player');
        if (container) {
            container.innerHTML = `
                <button type="button"
                    class="click-sound play-btn w-full flex items-center justify-center gap-3 bg-gray-100 py-3 rounded-full hover:bg-[#FEE253]">
                    ▶ Play
                </button>
            `;
        }
        return;
    }

    // Handle Play Button
    if (!btn) return;
    e.preventDefault();

    const container = btn.closest('.spotify-player');
    if (!container) return;

    const embedUrl = container.dataset.embed;

    // Pause Background music if playing
    const bgAudio = document.getElementById('bgAudio');
    if (bgAudio && !bgAudio.paused) {
        bgAudio.pause();
        const audioControl = document.getElementById('audioControl');
        if (audioControl) audioControl.classList.add('paused');
        localStorage.setItem('bgMusic', 'paused');
    }

    // reset others
    document.querySelectorAll('.spotify-player').forEach(el => {
        if (el !== container) {
            el.innerHTML = `
                <button type="button"
                    class="click-sound play-btn w-full flex items-center justify-center gap-3 bg-gray-100 py-3 rounded-full hover:bg-[#FEE253]">
                    ▶ Play
                </button>
            `;
        }
    });

 container.innerHTML = `
    <div class="relative group">
        <button type="button" class="close-spotify absolute -top-3 -right-3 bg-white text-black border border-black rounded-full w-8 h-8 flex items-center justify-center shadow-lg z-50 hover:bg-red-500 hover:text-white transition-all">
            &times;
        </button>
        <iframe
            src="${embedUrl}?utm_source=generator"
            width="100%"
            height="152"
            frameborder="0"
            allow="autoplay; clipboard-write; encrypted-media; fullscreen; picture-in-picture"
            allowfullscreen
            class="rounded-xl shadow-md">
        </iframe>
        <div class="text-center mt-2">
            <a href="${embedUrl.replace('embed/', '')}" 
               target="_blank" 
               class="text-[12px] text-gray-500 underline hover:text-black transition">
               Can't play? Open in Spotify
            </a>
        </div>
    </div>
    `;
});
</script>
<?php if (!empty($play_music)) : ?>
<script>
document.addEventListener('DOMContentLoaded', function () {

    const audio = document.getElementById('bgAudio');
    const btn   = document.getElementById('audioControl');

    if (!audio || !btn) return;

    audio.volume = 0.2;

    // Restore state
    const saved = localStorage.getItem('bgMusic');

    if (saved === 'playing') {
        audio.play().catch(() => {});
        btn.classList.remove('paused');
    } else if (saved === 'paused') {
        audio.pause();
        btn.classList.add('paused');
    } else {
        // Default: paused on load (will play on interaction if not explicitly paused)
        audio.pause();
        btn.classList.add('paused');
    }

    // ✅ Sync UI with actual audio state
    audio.addEventListener('play', () => {
        btn.classList.remove('paused');
    });
    audio.addEventListener('pause', () => {
        btn.classList.add('paused');
    });

    btn.addEventListener('click', function (e) {
        e.preventDefault();
        e.stopImmediatePropagation(); 

        if (!audio.paused) {
            audio.pause();
            localStorage.setItem('bgMusic', 'paused');
        } else {
            audio.play().then(() => {
                localStorage.setItem('bgMusic', 'playing');
            }).catch(() => {});
        }
    });

});
</script>


<?php endif; ?>

<script>
document.addEventListener("scroll", function () {

    const audio = document.getElementById("bgAudio");
    const btn   = document.getElementById("audioControl");

    if (!audio) return;

    // ❌ Respect user pause
    if (localStorage.getItem('bgMusic') === 'paused') return;

    audio.volume = 0.2;
    audio.play().then(() => {
        if (btn) btn.classList.remove('paused');
        localStorage.setItem('bgMusic', 'playing');
    }).catch(() => {});

}, { once: true });
</script>


</body>
</html>














              
              
              
              
              
              
              
              
              
              
              
              
              
              
              
              
              
              
              
              
              
              
              
              
              