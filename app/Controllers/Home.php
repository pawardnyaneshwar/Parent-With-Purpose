<?php

namespace App\Controllers;
use App\Models\CommonModel;

class Home extends BaseController
{
    
    public function __construct()
    {
    helper(['general', 'slug']);

    $this->commonModel = new CommonModel();
    $this->db = db_connect();
    $this->db = \Config\Database::connect();
           $footerBlogs = $this->loadFooterBlogs();
    $this->footerBooksRecco = $footerBlogs['footerBooksRecco'];
    $this->footerMealPlans  = $footerBlogs['footerMealPlans'];
       
    }


// public function comming(): string
// {
//         return view('frontend/comming');

    
// }
public function index(): string
{
    helper(['form']);

    $db = \Config\Database::connect();

    $data = [];
        $data['s3Base'] = rtrim(getenv('AWS_S3_URL'), '/');

    $data['play_music'] = true;
    $data['footerBooksRecco'] = $this->footerBooksRecco;
        $data['footerMealPlans']  = $this->footerMealPlans;
    $data['menus'] = $this->loadMenu();

    /* ======================================================
       FEATURED BLOG (Post of the Week OR Latest Approved)
    ====================================================== */
    $data['featured'] = $db->table('pp_blogs b')
    ->select('
        b.*,
        a.name AS author_name,
        a.profile_image AS author_image,
        ad.username AS admin_name,
        ad.profile_image AS admin_image,
        catimg.default_blog_image
    ')
    ->join('pp_authors a', 'a.id = b.author_id AND b.author_type="author"', 'left')
    ->join('pp_admin ad', 'ad.id = b.author_id AND b.author_type="admin"', 'left')

    ->join('(SELECT bc.blog_id, c.default_blog_image
         FROM pp_blog_categories bc
         JOIN (
             SELECT blog_id, MIN(category_id) as category_id
             FROM pp_blog_categories
             GROUP BY blog_id
         ) first_cat ON first_cat.blog_id = bc.blog_id 
                      AND first_cat.category_id = bc.category_id
         JOIN pp_categories c ON c.id = bc.category_id
        ) catimg', 'catimg.blog_id = b.id', 'left')

    ->where('b.status', 1)
    ->where('b.approval_status', 1)
    ->orderBy('b.is_post_of_week', 'DESC')
    ->orderBy('b.created_at', 'DESC')
    ->get()
    ->getRow();

    if ($data['featured']) {
        $featuredBlogs = $this->attachCategories([$data['featured']]);
        $data['featured'] = $featuredBlogs[0];
    }

    /* ======================================================
       PARENTING STAGE MENU + CATEGORIES
    ====================================================== */
    $parentingMenu = $db->table('pp_menus')
        ->where('slug', 'child-by-age')
        ->where('status', 1)
        ->get()
        ->getRow();

    $parentingCategories = [];
    if ($parentingMenu) {
        $parentingCategories = $db->table('pp_categories')
            ->where('menu_id', $parentingMenu->id)
            ->where('status', 1)
            ->orderBy('id', 'ASC')
            ->get()
            ->getResult();
    }

    $data['parentingMenu'] = $parentingMenu;
    $data['parentingCategories'] = $parentingCategories;

    /* ======================================================
       POPULAR PODCASTS (Audio Only)
    ====================================================== */
    $data['popularPodcasts'] = $db->table('pp_blogs')
        ->where('status', 1)
        ->where('approval_status', 1)
        ->where('content_type', 'audio')
        ->where('is_popular_podcast', 1)
        ->orderBy('updated_at', 'DESC')
        ->limit(10)
        ->get()
        ->getResult();

    /* ======================================================
       POPULAR READS (For your colored cards section)
    ====================================================== */
    $data['popularReads'] = $db->table('pp_blogs b')
    ->select('
        b.*,
        a.name AS author_name,
        a.profile_image AS author_image,
        ad.username AS admin_name,
        ad.profile_image AS admin_image,
        catimg.default_blog_image
    ')
    ->join('pp_authors a', 'a.id = b.author_id AND b.author_type="author"', 'left')
    ->join('pp_admin ad', 'ad.id = b.author_id AND b.author_type="admin"', 'left')

->join('(SELECT bc.blog_id, c.default_blog_image
         FROM pp_blog_categories bc
         JOIN (
             SELECT blog_id, MIN(category_id) as category_id
             FROM pp_blog_categories
             GROUP BY blog_id
         ) first_cat ON first_cat.blog_id = bc.blog_id 
                      AND first_cat.category_id = bc.category_id
         JOIN pp_categories c ON c.id = bc.category_id
        ) catimg', 'catimg.blog_id = b.id', 'left')

    ->where('b.status', 1)
    ->where('b.approval_status', 1)
    ->where('b.is_popular_read', 1)
    ->orderBy('b.updated_at', 'DESC')
    ->get()
    ->getResult();

    $data['popularReads'] = $this->attachCategoryAndSubcats($data['popularReads']);

        /* ======================================================
           HOME – FIRST CATEGORY (MAX 10 BLOGS)
        ====================================================== */
        
        $homeCategory = $db->table('pp_categories')
            ->where('status', 1)
            ->orderBy('id', 'ASC')
            ->get(1)
            ->getRow();
        
        $homeCategoryBlogs = [];
        
        if ($homeCategory) {
        
            $blogs = $db->table('pp_blogs b')
                ->select('
                    b.*,
                    sc.name AS subcategory_name,
                    sc.slug AS subcategory_slug,
                    a.name AS author_name,
                    a.profile_image AS author_image,
                    ad.username AS admin_name,
                    ad.profile_image AS admin_image,
                    catimg.default_blog_image
                ')
->join('(SELECT bc.blog_id, c.default_blog_image
         FROM pp_blog_categories bc
         JOIN (
             SELECT blog_id, MIN(category_id) as category_id
             FROM pp_blog_categories
             GROUP BY blog_id
         ) first_cat ON first_cat.blog_id = bc.blog_id 
                      AND first_cat.category_id = bc.category_id
         JOIN pp_categories c ON c.id = bc.category_id
        ) catimg', 'catimg.blog_id = b.id', 'left')
                ->join('pp_subcategories sc', 'sc.id = b.subcategory_id', 'left')
                ->join('pp_authors a', 'a.id = b.author_id AND b.author_type="author"', 'left')
                ->join('pp_admin ad', 'ad.id = b.author_id AND b.author_type="admin"', 'left')
                ->join('pp_blog_categories bc', 'bc.blog_id = b.id')
                ->where('bc.category_id', $homeCategory->id)
                ->where('b.status', 1)
                ->where('b.approval_status', 1)
                ->orderBy('b.created_at', 'DESC')
                ->limit(6) // ✅ MAX 10
                ->get()
                ->getResult();
        
            // ✅ show section only if at least 3 blogs
            if (count($blogs) >= 3) {
                $blogs = $this->attachCategoryAndSubcats($blogs);

                $homeCategoryBlogs = $blogs;
            }
        }
        $homeCategoryBlogs = $this->attachCategoryAndSubcats($homeCategoryBlogs);

        $data['homeCategory']      = $homeCategory;
        $data['homeCategoryBlogs'] = $homeCategoryBlogs;

      /* ======================================================
       HOME – SECOND CATEGORY (MAX 10 BLOGS)
    ====================================================== */
    
    $secondCategory = $db->table('pp_categories')
        ->where('status', 1)
        ->orderBy('id', 'ASC')
        ->get(1, 1)
        ->getRow();
    
    $secondCategoryBlogs = [];
    
    if ($secondCategory) {
    
        $blogs = $db->table('pp_blogs b')
            ->select('
                b.*,
                sc.name AS subcategory_name,
                sc.slug AS subcategory_slug,
                a.name AS author_name,
                a.profile_image AS author_image,
                ad.username AS admin_name,
                ad.profile_image AS admin_image,
                catimg.default_blog_image
            ')
->join('(SELECT bc.blog_id, c.default_blog_image
         FROM pp_blog_categories bc
         JOIN (
             SELECT blog_id, MIN(category_id) as category_id
             FROM pp_blog_categories
             GROUP BY blog_id
         ) first_cat ON first_cat.blog_id = bc.blog_id 
                      AND first_cat.category_id = bc.category_id
         JOIN pp_categories c ON c.id = bc.category_id
        ) catimg', 'catimg.blog_id = b.id', 'left')
            ->join('pp_subcategories sc', 'sc.id = b.subcategory_id', 'left')
            ->join('pp_authors a', 'a.id = b.author_id AND b.author_type="author"', 'left')
            ->join('pp_admin ad', 'ad.id = b.author_id AND b.author_type="admin"', 'left')
            ->join('pp_blog_categories bc', 'bc.blog_id = b.id')
            ->where('bc.category_id', $secondCategory->id)
            ->where('b.status', 1)
            ->where('b.approval_status', 1)
            ->orderBy('b.created_at', 'DESC')
            ->limit(6) // ✅ MAX 10
            ->get()
            ->getResult();
    
        if (count($blogs) >= 3) {
            $blogs = $this->attachCategoryAndSubcats($blogs);

            $secondCategoryBlogs = $blogs;
        }
    }
    
    $data['secondCategory']      = $secondCategory;
    $data['secondCategoryBlogs'] = $secondCategoryBlogs;



/* ======================================================
   HOME – MULTI CATEGORY SECTIONS (MIN 3 BLOGS)
====================================================== */
/* ======================================================
   HOME – MULTI CATEGORY SECTIONS (MIN 3 BLOGS)
====================================================== */

$categories = $db->table('pp_categories')
    ->where('status', 1)
    ->orderBy('id', 'ASC')
    ->get()
    ->getResult();

$categorySections = [];

foreach ($categories as $index => $category) {

    // ⛔ skip first & second categories
    if ($index <= 1) {
        continue;
    }

    $blogs = $db->table('pp_blogs b')
        ->select('
            b.*,
            sc.name AS subcategory_name,
            sc.slug AS subcategory_slug,
            a.name AS author_name,
            a.profile_image AS author_image,
            ad.username AS admin_name,
            ad.profile_image AS admin_image,
            catimg.default_blog_image
        ')
->join('(SELECT bc.blog_id, c.default_blog_image
         FROM pp_blog_categories bc
         JOIN (
             SELECT blog_id, MIN(category_id) as category_id
             FROM pp_blog_categories
             GROUP BY blog_id
         ) first_cat ON first_cat.blog_id = bc.blog_id 
                      AND first_cat.category_id = bc.category_id
         JOIN pp_categories c ON c.id = bc.category_id
        ) catimg', 'catimg.blog_id = b.id', 'left')
        ->join('pp_subcategories sc', 'sc.id = b.subcategory_id', 'left')
        ->join('pp_authors a', 'a.id = b.author_id AND b.author_type="author"', 'left')
        ->join('pp_admin ad', 'ad.id = b.author_id AND b.author_type="admin"', 'left')
        ->join('pp_blog_categories bc', 'bc.blog_id = b.id')
        ->where('bc.category_id', $category->id)
        ->where('b.status', 1)
        ->where('b.approval_status', 1)
        ->orderBy('b.created_at', 'DESC')
        ->limit(6)
        ->get()
        ->getResult();

    if (count($blogs) >= 3) {
        $blogs = $this->attachCategoryAndSubcats($blogs);

        $categorySections[] = [
            'category' => $category,
            'blogs'    => $blogs,
            'reverse'  => count($categorySections) % 2 !== 0
        ];
    }
}

$data['categorySections'] = $categorySections;


/* ======================================================
   ALL FEATURED POSTS (DYNAMIC)
====================================================== */

/* COLOR PALETTE (15 colors) */
$colors = [
    '#1a99ee', '#fee253', '#ffb3fa', '#de3b6f', '#4ade80',
    '#f97316', '#22d3ee', '#a855f7', '#fb7185', '#34d399',
    '#60a5fa', '#facc15', '#c084fc', '#f472b6', '#38bdf8'
];

/* Categories */
$featuredCategories = $db->table('pp_categories')
    ->select('id, name, slug, default_blog_image')
    ->where('status', 1)
    ->orderBy('id', 'ASC')
    ->get()
    ->getResult();

/* Data containers */
$featuredPosts        = [];
$featuredCategoryMeta = [];
$featuredPostCount    = 0; // ✅ TOTAL COUNT

foreach ($featuredCategories as $cat) {

    $posts = $db->table('pp_blogs b')
    ->select('
        b.title,
        b.slug,
        b.created_at,
        b.media_url,
        b.content_type,
        b.spotify_thumbnail
    ')
    ->join('pp_blog_categories bc', 'bc.blog_id = b.id')
    ->where('bc.category_id', $cat->id)
        ->where('b.status', 1)
        ->where('b.approval_status', 1)
        ->orderBy('b.created_at', 'DESC')
        ->limit(10) // ✅ performance safe
        ->get()
        ->getResult();

    if (empty($posts)) {
        continue;
    }

    /* TOTAL COUNT */
    $featuredPostCount += count($posts);

    /* Stable color per category */
    $color = $colors[crc32($cat->slug) % count($colors)];

    /* Category meta for UI */
    $featuredCategoryMeta[$cat->slug] = [
        'name'  => $cat->name,
        'count' => count($posts),
        'color' => $color
    ];

    /* Posts mapping (same media logic) */
    $featuredPosts[$cat->slug] = array_map(function ($b) use ($cat) {
        $s3Base = rtrim(getenv('AWS_S3_URL'), '/');

        if ($b->content_type === 'image') {
            if (!empty($b->media_url)) {
                $thumb = $s3Base . '/uploads/blogs/' . $b->media_url;
            } elseif (!empty($cat->default_blog_image)) {
                $thumb = $s3Base . '/uploads/categories/' . $cat->default_blog_image;
            } else {
                $thumb = $s3Base . '/uploads/blogs/default-blog.png';
            }
        } elseif ($b->content_type === 'video') {
            if (strpos($b->media_url, 'youtu') !== false) {
                preg_match('/(?:youtu\.be\/|v=)([^&]+)/', $b->media_url, $m);
                $thumb = 'https://img.youtube.com/vi/' . ($m[1] ?? '') . '/hqdefault.jpg';
            } else {
                if (!empty($b->media_url)) {
                    $thumb = $s3Base . '/uploads/blogs/' . $b->media_url;
                } elseif (!empty($cat->default_blog_image)) {
                    $thumb = $s3Base . '/uploads/categories/' . $cat->default_blog_image;
                } else {
                    $thumb = $s3Base . '/uploads/blogs/default-blog.png';
                }
            }
        } else { // audio
            $thumb = !empty($b->spotify_thumbnail)
                ? $b->spotify_thumbnail
                : base_url('public/front/images/audio-placeholder.jpg');
        }

        return [
            'title' => $b->title,
            'date'  => date('d M Y', strtotime($b->created_at)),
            'url'   => base_url('blog/' . $b->slug),
            'thumb' => $thumb
        ];
    }, $posts);
}

/* PASS TO VIEW */
$data['featuredCategories']   = $featuredCategories;
$data['featuredCategoryMeta'] = $featuredCategoryMeta;
$data['featuredPostsJson']    = json_encode($featuredPosts);
$data['featuredPostCount']    = $featuredPostCount; // ✅ NEW


    /* ======================================================
       META
    ====================================================== */
    $data['meta_title'] = 'Parent Purpose | Parenting made meaningful';

    $data['meta_description'] = 'Parent Purpose is a trusted parenting platform featuring expert articles, podcasts, and practical guidance for every parenting stage.';
    
    $data['meta_keywords'] = 'parenting, kids, family, pregnancy, child care, parent purpose';

    return view('frontend/home', $data);
}


private function attachCategoryAndSubcats(array $blogs)
{
    if (empty($blogs)) return [];

    $blogs = $this->attachCategories($blogs);
    $blogs = $this->attachSubcategories($blogs);

    return $blogs;
}


public function allPopularPodcasts()
{
    $db = \Config\Database::connect();

    // Get all audio blogs (Spotify + uploaded audio)
    $allBlogs = $db->table('pp_blogs b')
->select('
    b.*,
    a.name AS author_name,
    a.profile_image AS author_image,
    ad.username AS admin_name,
    ad.profile_image AS admin_image,
    sc.name AS sub_category_name,
    sc.slug AS sub_category_slug,
    catimg.default_blog_image
')
->join('pp_authors a', 'a.id = b.author_id AND b.author_type = "author"', 'left')
->join('pp_admin ad', 'ad.id = b.author_id AND b.author_type = "admin"', 'left')
->join('pp_subcategories sc', 'sc.id = b.subcategory_id', 'left')

->join('(SELECT bc.blog_id, c.default_blog_image
         FROM pp_blog_categories bc
         JOIN (
             SELECT blog_id, MIN(category_id) as category_id
             FROM pp_blog_categories
             GROUP BY blog_id
         ) first_cat ON first_cat.blog_id = bc.blog_id 
                      AND first_cat.category_id = bc.category_id
         JOIN pp_categories c ON c.id = bc.category_id
        ) catimg', 'catimg.blog_id = b.id', 'left')

->where('b.status', 1)
->where('b.approval_status', 1)
->where('b.is_popular_podcast', 1)
->where('b.content_type', 'audio')
->orderBy('b.created_at', 'DESC')
->get()
->getResult();

    $allBlogs = $this->attachCategories($allBlogs);
    $allBlogs = $this->attachSubcategories($allBlogs);

    // Hero podcast (same logic as blogs)
    $first = !empty($allBlogs) ? $allBlogs[0] : null;

    // Pagination
    $perPage = 15;
    $page = (int)($_GET['page'] ?? 1);
    $offset = ($page - 1) * $perPage;

    $blogs = array_slice($allBlogs, $offset, $perPage);
    $totalPages = ceil(count($allBlogs) / $perPage);

    // Create dummy objects for the view
    $dummyCategory = (object)[
        'name' => 'All Podcasts',
        'slug' => 'all-podcasts'
    ];
    
    // Create a dummy subcategory level for the view
    $dummySubLevel = (object)[
        'name' => 'All Parent Podcasts',
        'slug' => 'podcasts'
    ];
    // ================= META (ALL POPULAR PODCASTS) =================
    $metaTitle = 'Popular Parenting Podcasts | Parent Purpose';
    
    $metaDescription = 'Explore popular parenting podcasts on Parent Purpose. Listen to expert advice, real stories, and practical parenting guidance in audio format.';
    
    $metaKeywords = 'parenting podcasts, pregnancy podcasts, kids podcasts, parent purpose audio';

    return view('frontend/allPopularPodcast', [
        'menus'              => $this->loadMenu(),
        'menuSlug'           => 'podcasts',
        'category'           => $dummyCategory,
        'subcategory'        => $dummySubLevel, // Add this
        'childSubcategories' => [],
        'allSubLevels'       => [$dummySubLevel], // Add at least one element
        'first'              => $first,
        'blogs'              => $blogs,
        'totalPosts'         => count($allBlogs),
        'page'               => $page,
        'totalPages'         => $totalPages,
        'meta_title'       => $metaTitle,
        'meta_description' => $metaDescription,
        'meta_keywords'    => $metaKeywords,
        'fullPath'           => ['podcasts'] // Add this
    ]);
}


public function allPopularReads()
{
    $db = \Config\Database::connect();

    // ✅ Get ALL Popular Reads (any content type)
    $allBlogs = $db->table('pp_blogs b')
->select('
    b.*,
    a.name AS author_name,
    a.profile_image AS author_image,
    ad.username AS admin_name,
    ad.profile_image AS admin_image,
    sc.name AS sub_category_name,
    sc.slug AS sub_category_slug,
    catimg.default_blog_image
')
->join('pp_authors a', 'a.id = b.author_id AND b.author_type = "author"', 'left')
->join('pp_admin ad', 'ad.id = b.author_id AND b.author_type = "admin"', 'left')
->join('pp_subcategories sc', 'sc.id = b.subcategory_id', 'left')

->join('(SELECT bc.blog_id, c.default_blog_image
         FROM pp_blog_categories bc
         JOIN (
             SELECT blog_id, MIN(category_id) as category_id
             FROM pp_blog_categories
             GROUP BY blog_id
         ) first_cat ON first_cat.blog_id = bc.blog_id 
                      AND first_cat.category_id = bc.category_id
         JOIN pp_categories c ON c.id = bc.category_id
        ) catimg', 'catimg.blog_id = b.id', 'left')

->where('b.status', 1)
->where('b.approval_status', 1)
->where('b.is_popular_read', 1)
->orderBy('b.created_at', 'DESC')
->get()
->getResult();
$allBlogs = $this->attachCategories($allBlogs);

    $allBlogs = $this->attachSubcategories($allBlogs);

foreach ($allBlogs as $blog) {
      $blog->category = $db->table('pp_categories')
        ->where('id', $blog->category_id)
        ->get()
        ->getRow();

    // Menu
    $menu = $db->table('pp_menus')
        ->where('id', $blog->category->menu_id)
        ->get()
        ->getRow();

    $blog->menuSlug = $menu->slug ?? '';
}


    // HERO
    $first = !empty($allBlogs) ? $allBlogs[0] : null;

    // PAGINATION
    $perPage = 15;
    $page = (int)($_GET['page'] ?? 1);
    $offset = ($page - 1) * $perPage;

    $blogs = array_slice($allBlogs, $offset, $perPage);
    $totalPages = ceil(count($allBlogs) / $perPage);

    // DUMMY CATEGORY (for same view)
    $dummyCategory = (object)[
        'name' => 'All Parenting Reads',
        'slug' => 'popular-reads'
    ];

    $dummySubLevel = (object)[
        'name' => 'All Parenting Reads',
        'slug' => 'popular-reads'
    ];
    // ================= META (ALL POPULAR READS) =================
    $metaTitle = 'Popular Parenting Articles | Parent Purpose';
    
    $metaDescription = 'Read the most popular parenting articles on Parent Purpose. Discover expert tips, insights, and stories for every stage of parenting.';
    
    $metaKeywords = 'parenting articles, popular reads, child care tips, parent purpose blogs';

    return view('frontend/allPopularPodcast', [ 
        'menus'        => $this->loadMenu(),
        'menuSlug'     => 'popular-reads',
        'category'     => $dummyCategory,
        'subcategory'  => $dummySubLevel,
        'childSubcategories' => [],
        'allSubLevels' => [$dummySubLevel],
        'first'        => $first,
        'blogs'        => $blogs,
        'totalPosts'   => count($allBlogs),
        'page'         => $page,
        'totalPages'   => $totalPages,
        'footerBooksRecco' => $this->footerBooksRecco,
        'footerMealPlans'  => $this->footerMealPlans,
        'meta_title'       => $metaTitle,
        'meta_description' => $metaDescription,
        'meta_keywords'    => $metaKeywords,
        'fullPath'     => ['popular-reads']
    ]);
}

 public function subscribe()
    {
        $email = trim($this->request->getPost('email'));

        // Basic validation
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return redirect()->back()->with('error1', 'Please enter a valid email address.');
        }

        // Check duplicate
        $exists = $this->commonModel->fs(
            'pp_newsletter_subscribers',
            ['email' => $email]
        );

        if ($exists) {
            return redirect()->back()->with('success1', 'You are already subscribed!');
        }

        // Save email
        $this->commonModel->insertData('pp_newsletter_subscribers', [
            'email' => $email
        ]);

        return redirect()->back()->with('success1', 'Thank you for subscribing!');
    }



    public function searchBlogs()
    {
        $q = trim($this->request->getGet('q'));

        if ($q === '') {
            throw PageNotFoundException::forPageNotFound();
        }

        /* =====================================================
           BLOG QUERY (SAME AS AUTHOR)
        ===================================================== */

        $builder = $this->db->table('pp_blogs b')
            ->select('
                b.*,
                a.name AS author_name,
                a.profile_image AS author_image,
                ad.username AS admin_name,
                ad.profile_image AS admin_image,
                c.name AS category_name,
                c.slug AS category_slug,
                m.slug AS menu_slug
            ')
            ->join('pp_authors a', 'a.id = b.author_id AND b.author_type="author"', 'left')
            ->join('pp_admin ad', 'ad.id = b.author_id AND b.author_type="admin"', 'left')
            ->join('pp_categories c', 'c.id = b.category_id', 'left')
            ->join('pp_menus m', 'm.id = c.menu_id', 'left')
            ->where('b.status', 1)
            ->where('b.approval_status', 1)
            ->groupStart()
                ->like('b.title', $q)
                ->orLike('b.short_description', $q)
                ->orLike('b.description', $q)
            ->groupEnd()
            ->orderBy('b.id', 'DESC');

        $allBlogs = $builder->get()->getResult();

        /* =====================================================
           SUBCATEGORIES (SAME LOGIC)
        ===================================================== */

        $blogIds = array_column($allBlogs, 'id');
        $subMap  = [];

        if (!empty($blogIds)) {
            $rows = $this->db->table('pp_blog_subcategories bs')
                ->select('bs.blog_id, sc.id, sc.name, sc.slug')
                ->join('pp_subcategories sc', 'sc.id = bs.subcategory_id')
                ->whereIn('bs.blog_id', $blogIds)
                ->where('sc.status', 1)
                ->get()
                ->getResult();

            foreach ($rows as $r) {
                $subMap[$r->blog_id][] = $r;
            }
        }

        foreach ($allBlogs as $b) {
            $b->subcategories = $subMap[$b->id] ?? [];
        }

        /* =====================================================
           META
        ===================================================== */

        $meta_title = 'Search results for "' . esc($q) . '" | Parent Purpose';
        $meta_description = 'Search results for "' . esc($q) . '" on Parent Purpose';

        return view('frontend/search', [
            'query'             => $q,
            'blogs'             => $allBlogs,
            'query'             => $q,
            'menus'             => $this->loadMenu(),
            'footerBooksRecco'  => $this->footerBooksRecco,
            'footerMealPlans'   => $this->footerMealPlans,
            'meta_title'        => $meta_title,
            'meta_description'  => $meta_description,
        ]);
    }


  
}
