<?php

namespace App\Controllers;
use App\Models\CommonModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Blogs extends BaseController
{
    protected $db;
    protected $commonModel;

    public function __construct()
    {
        helper(['general', 'slug']);
        $this->commonModel = new CommonModel();
        $this->db = \Config\Database::connect();
                $footerBlogs = $this->loadFooterBlogs();
    $this->footerBooksRecco = $footerBlogs['footerBooksRecco'];
    $this->footerMealPlans  = $footerBlogs['footerMealPlans'];
       
    }

    /* ============================================================
       CATEGORY PAGE 
       Example: /parenting-stage/pregnancy
    ============================================================ */
    public function category($menuSlug, $categorySlug)
    {
        $db = \Config\Database::connect();
    
        /*-----------------------------------------
         1. GET CATEGORY
        ------------------------------------------*/
        $category = $db->table('pp_categories')
            ->where('slug', $categorySlug)
            ->where('status', 1)
            ->get()->getRow();
    
        if (!$category) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }
    
        /*-----------------------------------------
         2. GET MENU
        ------------------------------------------*/
        $menu = $db->table('pp_menus')
            ->where('slug', $menuSlug)
            ->get()->getRow();
    
        /*-----------------------------------------
         3. HEALTH TIPS
        ------------------------------------------*/
       
    
        /*-----------------------------------------
         4. ALL SUBCATEGORY IDS FOR THIS CATEGORY (Recursive/All levels)
        ------------------------------------------*/
        $allSubIds = $db->table('pp_subcategories')
            ->select('id')
            ->where('category_id', $category->id)
            ->where('status', 1)
            ->get()
            ->getResultArray();
    
        $allSubIds = array_column($allSubIds, 'id');
    
        /*-----------------------------------------
         5. FETCH BLOGS
        ------------------------------------------*/
     $builder = $db->table('pp_blogs b')
    ->select('b.*, 
              a.name AS author_name,
              a.profile_image AS author_image,
              ad.username AS admin_name,
              ad.profile_image AS admin_image,
              sc.name AS sub_category_name,
              sc.slug AS sub_category_slug,
              catimg.default_blog_image')

    ->join('pp_authors a', 'a.id = b.author_id AND b.author_type = "author"', 'left')
    ->join('pp_admin ad', 'ad.id = b.author_id AND b.author_type = "admin"', 'left')

    // ->join('(SELECT blog_id, MIN(category_id) as category_id 
    //          FROM pp_blog_categories 
    //          GROUP BY blog_id) bc', 'bc.blog_id = b.id', 'left')
->join('pp_blog_categories bc', 'bc.blog_id = b.id', 'left')


    ->join('(SELECT bc.blog_id, c.default_blog_image
             FROM pp_blog_categories bc
             JOIN pp_categories c ON c.id = bc.category_id
             WHERE c.default_blog_image IS NOT NULL
             AND c.default_blog_image != ""
             GROUP BY bc.blog_id
            ) catimg', 'catimg.blog_id = b.id', 'left')

    ->join('pp_blog_subcategories bs', 'bs.blog_id = b.id', 'left')
    ->join('pp_subcategories sc', 'sc.id = bs.subcategory_id', 'left')

    ->where('b.status', 1)
    ->where('b.approval_status', 1)
    ->groupStart()
    ->where('b.category_id', $category->id)
    ->orWhere('bc.category_id', $category->id);
        if (!empty($allSubIds)) {
            $builder->orWhereIn('b.subcategory_id', $allSubIds)
                    ->orWhereIn('bs.subcategory_id', $allSubIds);
        }
    
        $builder->groupEnd();
        $builder->groupBy('b.id');
    
        $allBlogs = $builder->orderBy('b.id', 'DESC')
            ->get()
            ->getResult();
    
    
    
    
        // ================= MULTI SUBCATEGORY FETCH =================
        $allBlogs = $this->attachSubcategories($allBlogs);
        $allBlogs = $this->attachCategories($allBlogs);

        /*-----------------------------------------
         6. HERO BLOGS (first 2)
        ------------------------------------------*/
        $heroBlogs = array_slice($allBlogs, 0, 2);
    
        /*-----------------------------------------
         7. SUBCATEGORY LIST (ONLY FIRST LEVEL)
        ------------------------------------------*/
        $subCategories = $db->table('pp_subcategories')
            ->where('category_id', $category->id)
            ->like('parent_sub_id', '"0"')
            ->where('status', 1)
            ->orderBy('id', 'ASC')
            ->get()
            ->getResult();
    
        /*-----------------------------------------
         8. PAGINATION
        ------------------------------------------*/
        $totalBlogs = count($allBlogs);
        $perPage = 15;
        $page = (int)($_GET['page'] ?? 1);
        $offset = ($page - 1) * $perPage;
    
        $blogs = array_slice($allBlogs, $offset, $perPage);
        $totalPages = ceil($totalBlogs / $perPage);
    
            /* ================= META : CATEGORY ================= */
            $metaTitle = $category->name . ' | Parent Purpose';
            
            $metaDescription = 'Read expert parenting articles and tips on '
                             . $category->name
                             . ' at Parent Purpose.';
            
            $metaKeywords = strtolower(
                $category->name . ', parenting, kids, family'
            );
    
    
        /*-----------------------------------------
         9. RETURN VIEW
        ------------------------------------------*/

        return view('frontend/blogs/category', [
            'menu'       => $menu,
            'category'   => $category,
            'totalpost'  => $totalBlogs,
            'subcategory'=> $subCategories,
            'heroBlogs'  => $heroBlogs,
            'blogs'      => $blogs,
            'page'       => $page,
            'totalPages' => $totalPages,
             'footerBooksRecco' => $this->footerBooksRecco,
            'footerMealPlans'  => $this->footerMealPlans,
            'menus'      => $this->loadMenu(),
            'meta_title'       => $metaTitle,
            'meta_description' => $metaDescription,
            'meta_keywords'    => $metaKeywords,
    
        ]);
    }







private function getAllChildSubcategories($parentId)
{
    $db = \Config\Database::connect();

    $children = $db->table('pp_subcategories')
        ->select('id')
        ->like('parent_sub_id', '"'.$parentId.'"')
        ->where('status', 1)
        ->get()
        ->getResultArray();

    $all = [];

    foreach ($children as $child) {
        $all[] = $child['id'];

        // Recursively fetch deeper children
        $all = array_merge($all, $this->getAllChildSubcategories($child['id']));
    }

    return $all;
}


private function getAllChildSubcategoryIds($subId)
{
    $db = \Config\Database::connect();
    $ids = [$subId];

    $children = $db->table('pp_subcategories')
        ->like('parent_sub_id', '"'.$subId.'"')
        ->where('status', 1)
        ->get()
        ->getResult();

    foreach ($children as $child) {
        $ids = array_merge($ids, $this->getAllChildSubcategoryIds($child->id));
    }

    return $ids;
}



    /* ============================================================
       SUBCATEGORY PAGE
       Example: /parenting-stage/pregnancy/birth
    ============================================================ */
public function subcategory($menuSlug, $categorySlug, $subSlug)
{
    $db = \Config\Database::connect();

    // 1. Category
    $category = $db->table('pp_categories')
        ->where('slug', $categorySlug)
        ->where('status', 1)
        ->get()->getRow();

    if (!$category) {
        throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
    }

    // 2. Menu
    $menu = $db->table('pp_menus')
        ->where('slug', $menuSlug)
        ->get()->getRow();

    // 3. Subcategory
    $subcategory = $db->table('pp_subcategories')
        ->where('slug', $subSlug)
        ->where('category_id', $category->id)
        ->where('status', 1)
        ->get()->getRow();

    if (!$subcategory) {
        throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
    }

    // 4. Child subcategories
    $childSubcategories = $db->table('pp_subcategories')
        ->where('category_id', $category->id)
        ->like('parent_sub_id', '"'.$subcategory->id.'"')
        ->where('status', 1)
        ->orderBy('id', 'ASC')
        ->get()->getResult();

    // 5. Health tips
    $healthTipIDs = json_decode($category->health_tips ?? '[]', true);
    $healthTips = [];
    if (!empty($healthTipIDs)) {
        $healthTips = $db->table('pp_health_tips')
            ->whereIn('id', $healthTipIDs)
            ->where('status', 1)
            ->get()
            ->getResultArray();
    }

    // 6. Blogs for this subcategory and its children
    $subIds = $this->getAllChildSubcategoryIds($subcategory->id);

   $allBlogs = $db->table('pp_blogs b')
    ->select('b.*, 
              a.name AS author_name, 
              a.profile_image AS author_image,
              ad.username AS admin_name,
              ad.profile_image AS admin_image,
              sc.name AS sub_category_name,
              sc.slug AS sub_category_slug,
              catimg.default_blog_image')

    ->join('pp_authors a', 'a.id = b.author_id AND b.author_type = "author"', 'left')
    ->join('pp_admin ad', 'ad.id = b.author_id AND b.author_type = "admin"', 'left')

    ->join('(SELECT bc.blog_id, c.default_blog_image
             FROM pp_blog_categories bc
             JOIN pp_categories c ON c.id = bc.category_id
             WHERE c.default_blog_image IS NOT NULL
             AND c.default_blog_image != ""
             GROUP BY bc.blog_id
            ) catimg', 'catimg.blog_id = b.id', 'left')

    ->join('pp_blog_subcategories bs', 'bs.blog_id = b.id', 'left')
    ->join('pp_subcategories sc', 'sc.id = bs.subcategory_id', 'left')

    ->groupStart()
        ->whereIn('b.subcategory_id', $subIds)
        ->orWhereIn('bs.subcategory_id', $subIds)
    ->groupEnd()

    ->where('b.status', 1)
    ->where('b.approval_status', 1)
    ->groupBy('b.id')
    ->orderBy('b.id', 'DESC')
    ->get()
    ->getResult();

    $allBlogs = $this->attachSubcategories($allBlogs);
    $allBlogs = $this->attachCategories($allBlogs);


    $totalBlogs = count($allBlogs);

    // HERO (first post)
    $first = !empty($allBlogs) ? $allBlogs[0] : null;

    // Pagination
    $perPage = 15;
    $page = (int)($_GET['page'] ?? 1);
    $offset = ($page - 1) * $perPage;
    $blogs = array_slice($allBlogs, $offset, $perPage);
    $totalPages = ceil($totalBlogs / $perPage);

    // Create allSubLevels array for breadcrumb
    $allSubLevels = [$subcategory];

    /* ================= META : SUBCATEGORY ================= */
    $metaTitle = $subcategory->name . ' | ' . $category->name . ' | Parent Purpose';
    
    $metaDescription = 'Explore parenting articles on '
                     . $subcategory->name
                     . ' under '
                     . $category->name
                     . ' at Parent Purpose.';
    
    $metaKeywords = strtolower(
        $subcategory->name . ', ' . $category->name . ', parenting'
    );

    return view('frontend/blogs/subcategory', [
        'menu'               => $menu,
        'category'           => $category,
        'subcategory'        => $subcategory,
        'childSubcategories' => $childSubcategories,
        'allSubLevels'       => $allSubLevels,
        'healthTips'         => $healthTips,
        'first'              => $first,
        'blogs'              => $blogs,
        'allBlogs'           => $allBlogs,
        'totalPosts'         => $totalBlogs,
        'totalpost'          => $totalBlogs,
        'page'               => $page,
        'totalPages'         => $totalPages,
        'menus'              => $this->loadMenu(),
         'footerBooksRecco' => $this->footerBooksRecco,
        'footerMealPlans'  => $this->footerMealPlans,
        'menuSlug'           => $menuSlug,
        'fullPath'           => [$subSlug] ,// Single slug array
        'meta_title'       => $metaTitle,
        'meta_description' => $metaDescription,
        'meta_keywords'    => $metaKeywords,

    ]);
}
/* ============================================================
   DYNAMIC SUBCATEGORY PAGE (Unlimited depth)
   Example: /parenting-stage/pregnancy/birth/pawar/grandchild
============================================================ */
public function dynamicSubcategory($menuSlug, $categorySlug, $path)
{
    $db = \Config\Database::connect();

    // Load Category
    $category = $db->table('pp_categories')
        ->where('slug', $categorySlug)
        ->where('status', 1)
        ->get()->getRow();

    if (!$category) {
        throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound("Category not found");
    }

    // Load Menu
    $menu = $db->table('pp_menus')
        ->where('slug', $menuSlug)
        ->get()->getRow();

    // Split all subcategory slugs
    $slugs = explode('/', $path);

    // Track current parent_sub_id
 $parentId = null;
$allSubLevels = [];

foreach ($slugs as $slug) {

    // If parentId is null → load ANY root-level subcategory with matching slug
    $builder = $db->table('pp_subcategories')
        ->where('slug', $slug)
        ->where('category_id', $category->id)
        ->where('status', 1);

    if ($parentId === null) {
        $builder->like('parent_sub_id', '"0"');   // first child
    } else {
        $builder->like('parent_sub_id', '"'.$parentId.'"');
    }

    $currentSub = $builder->get()->getRow();

    if (!$currentSub) {
        // fallback: find slug anywhere without parent restriction
        $currentSub = $db->table('pp_subcategories')
            ->where('slug', $slug)
            ->where('category_id', $category->id)
            ->where('status', 1)
            ->get()->getRow();
    }

    if (!$currentSub) {
        throw PageNotFoundException::forPageNotFound("Broken subcategory path: " . $slug);
    }

    $allSubLevels[] = $currentSub;
    $parentId = $currentSub->id;
}


    // Now $currentSub is the LAST subcategory in URL
    $subcategory = $currentSub;

    // Load its immediate children
    $childSubcategories = $db->table('pp_subcategories')
        ->like('parent_sub_id', '"'.$subcategory->id.'"')
        ->where('status', 1)
        ->get()
        ->getResult();

    // 6. Blogs for this subcategory and its children
    $subIds = $this->getAllChildSubcategoryIds($subcategory->id);

    $allBlogs = $db->table('pp_blogs b')
    ->select('b.*, 
              a.name AS author_name, 
              a.profile_image AS author_image,
              ad.username AS admin_name,
              ad.profile_image AS admin_image,
              sc.name AS sub_category_name,
              sc.slug AS sub_category_slug,
              catimg.default_blog_image')

    ->join('pp_authors a', 'a.id = b.author_id AND b.author_type = "author"', 'left')
    ->join('pp_admin ad', 'ad.id = b.author_id AND b.author_type = "admin"', 'left')

    ->join('(SELECT bc.blog_id, c.default_blog_image
             FROM pp_blog_categories bc
             JOIN pp_categories c ON c.id = bc.category_id
             WHERE c.default_blog_image IS NOT NULL
             AND c.default_blog_image != ""
             GROUP BY bc.blog_id
            ) catimg', 'catimg.blog_id = b.id', 'left')

    ->join('pp_blog_subcategories bs', 'bs.blog_id = b.id', 'left')
    ->join('pp_subcategories sc', 'sc.id = bs.subcategory_id', 'left')

    ->groupStart()
        ->whereIn('b.subcategory_id', $subIds)
        ->orWhereIn('bs.subcategory_id', $subIds)
    ->groupEnd()

    ->where('b.status', 1)
    ->where('b.approval_status', 1)
    ->groupBy('b.id')
    ->orderBy('b.id', 'DESC')
    ->get()
    ->getResult();

    $allBlogs = $this->attachSubcategories($allBlogs);
    $allBlogs = $this->attachCategories($allBlogs);


    $totalBlogs = count($allBlogs);

    // HERO blog (first one)
    $first = !empty($allBlogs) ? $allBlogs[0] : null;

    // Pagination setup
    $perPage = 15;
    $page = (int)($_GET['page'] ?? 1);
    $offset = ($page - 1) * $perPage;
    
    // Get paginated blogs
    $blogs = array_slice($allBlogs, $offset, $perPage);
    
    $totalPages = ceil($totalBlogs / $perPage);

    return view('frontend/blogs/subcategory', [
        'menu'               => $menu,
        'category'           => $category,
        'subcategory'        => $subcategory,
        'childSubcategories' => $childSubcategories,
        'allSubLevels'       => $allSubLevels,
        'first'              => $first,
        'blogs'              => $blogs,
        'allBlogs'           => $allBlogs,
        'totalPosts'         => $totalBlogs,
        'totalpost'          => $totalBlogs,
        'page'               => $page,
        'totalPages'         => $totalPages,
         'footerBooksRecco' => $this->footerBooksRecco,
        'footerMealPlans'  => $this->footerMealPlans,
        'menus'              => $this->loadMenu(),
        'menuSlug'           => $menuSlug,
        'fullPath'           => $slugs,
        
    ]);
}
// Add this helper method to your controller class
private function buildSubcategoryPath($subId, $subMap)
{
    $path = [];
    $currentId = $subId;
    
    while (isset($subMap[$currentId])) {
        array_unshift($path, $subMap[$currentId]['slug']);
        $currentId = $subMap[$currentId]['parent_sub_id'];
        
        if ($currentId == 0) break;
    }
    
    return $path;
}

    /* ============================================================
       SUB-SUBCATEGORY PAGE (Level 3)
       Example:
       /parenting-stage/pregnancy/birth/pawar
    ============================================================ */
   /* ============================================================
   SUB-SUBCATEGORY PAGE (Level 3)
   Example:
   /parenting-stage/pregnancy/birth/pawar
============================================================ */
public function subcategoryLevel3($menuSlug, $catSlug, $sub1Slug, $sub2Slug)
{
    // Load category
    $category = $this->db->table('pp_categories')
        ->where('slug', $catSlug)
        ->get()->getRow();

    if (!$category) {
        throw PageNotFoundException::forPageNotFound();
    }

    // Load Menu
    $menu = $this->db->table('pp_menus')
        ->where('slug', $menuSlug)
        ->get()->getRow();

    // First level subcategory (birth)
    $sub1 = $this->db->table('pp_subcategories')
        ->where('slug', $sub1Slug)
        ->where('category_id', $category->id)
        ->get()->getRow();

    if (!$sub1) {
        throw PageNotFoundException::forPageNotFound();
    }

    // Second level (pawar)
    $sub2 = $this->db->table('pp_subcategories')
        ->where('slug', $sub2Slug)
        ->like('parent_sub_id', '"'.$sub1->id.'"')
        ->get()->getRow();

    if (!$sub2) {
        throw PageNotFoundException::forPageNotFound();
    }

    // Child subcategories of sub2
    $childSubcategories = $this->db->table('pp_subcategories')
        ->like('parent_sub_id', '"'.$sub2->id.'"')
        ->where('status', 1)
        ->get()
        ->getResult();

    // Breadcrumb levels
    $allSubLevels = [$sub1, $sub2];
    $fullPath = [$sub1Slug, $sub2Slug];

    /* ----------------------------------------------------------
       ⭐ BLOG LOADING — ONLY CURRENT + DIRECT CHILD SUBCATEGORIES
       ---------------------------------------------------------- */

    // Load blogs for this subcategory and its children
    $subIds = $this->getAllChildSubcategoryIds($sub2->id);

    $allBlogs = $this->db->table('pp_blogs b')
->select('b.*, 
          a.name AS author_name, 
          a.profile_image AS author_image,
          ad.username AS admin_name,
          ad.profile_image AS admin_image,
          sc.name AS sub_category_name,
          sc.slug AS sub_category_slug,
          catimg.default_blog_image')

->join('pp_authors a', 'a.id = b.author_id AND b.author_type = "author"', 'left')
->join('pp_admin ad', 'ad.id = b.author_id AND b.author_type = "admin"', 'left')

->join('(SELECT bc.blog_id, c.default_blog_image
         FROM pp_blog_categories bc
         JOIN pp_categories c ON c.id = bc.category_id
         WHERE c.default_blog_image IS NOT NULL
         AND c.default_blog_image != ""
         GROUP BY bc.blog_id
        ) catimg', 'catimg.blog_id = b.id', 'left')

->join('pp_blog_subcategories bs', 'bs.blog_id = b.id', 'left')
->join('pp_subcategories sc', 'sc.id = bs.subcategory_id', 'left')
        ->groupStart()
            ->whereIn('b.subcategory_id', $subIds)
            ->orWhereIn('bs.subcategory_id', $subIds)
        ->groupEnd()
        ->where('b.status', 1)
        ->where('b.approval_status', 1)
        ->groupBy('b.id')
        ->orderBy('b.id', 'DESC')
        ->get()
        ->getResult();

    $allBlogs = $this->attachSubcategories($allBlogs);
    $allBlogs = $this->attachCategories($allBlogs);

    $totalBlogs = count($allBlogs);
    $first = $allBlogs[0] ?? null;

    // Pagination
    $perPage = 15;
    $page = (int)($_GET['page'] ?? 1);
    $offset = ($page - 1) * $perPage;
    $blogs = array_slice($allBlogs, $offset, $perPage);
    $totalPages = ceil($totalBlogs / $perPage);

    return view('frontend/blogs/subcategory', [
        'menu'               => $menu,
        'category'           => $category,
        'subcategory'        => $sub2, 
        'childSubcategories' => $childSubcategories,
        'allSubLevels'       => $allSubLevels,
        'fullPath'           => $fullPath,
        'first'              => $first,
        'blogs'              => $blogs,
        'allBlogs'           => $allBlogs,
        'totalPosts'         => $totalBlogs,
        'totalpost'          => $totalBlogs,
        'page'               => $page,
        'totalPages'         => $totalPages,
        'menus'              => $this->loadMenu(),
         'footerBooksRecco' => $this->footerBooksRecco,
        'footerMealPlans'  => $this->footerMealPlans,
        'menuSlug'           => $menuSlug,
    ]);
}

// main working fuction for subcategory
private function renderLevel($menuSlug, $categorySlug, $slugs)
{
    $db = \Config\Database::connect();

    /* ======================================================
       1. CATEGORY
    ====================================================== */
    $category = $db->table('pp_categories')
        ->where('slug', $categorySlug)
        ->where('status', 1)
        ->get()
        ->getRow();

    if (!$category) {
        throw PageNotFoundException::forPageNotFound();
    }

    /* ======================================================
       2. MENU
    ====================================================== */
    $menu = $db->table('pp_menus')
        ->where('slug', $menuSlug)
        ->get()
        ->getRow();

    /* ======================================================
       3. RESOLVE SUBCATEGORY LEVELS (parent → child)
    ====================================================== */
    $parentId = 0;
    $allSubLevels = [];

    foreach ($slugs as $slug) {
        $sub = $db->table('pp_subcategories')
            ->where('slug', $slug)
            ->where('category_id', $category->id)
            ->like('parent_sub_id', '"'.$parentId.'"')
            ->where('status', 1)
            ->get()
            ->getRow();

        if (!$sub) {
            throw PageNotFoundException::forPageNotFound("Invalid Subcategory: $slug");
        }

        $allSubLevels[] = $sub;
        $parentId = $sub->id;
    }

    // Deepest subcategory (current page)
    $subcategory = end($allSubLevels);

    /* ======================================================
       4. CHILD SUBCATEGORIES (for listing)
    ====================================================== */
    $childSubcategories = $db->table('pp_subcategories')
        ->like('parent_sub_id', '"'.$subcategory->id.'"')
        ->where('status', 1)
        ->get()
        ->getResult();

    /* ======================================================
       5. BUILD SUBCATEGORY IDS (Recursive/All descendants)
    ====================================================== */
    $subIds = $this->getAllChildSubcategoryIds($subcategory->id);

    /* ======================================================
       6. FETCH BLOGS
    ====================================================== */
   $allBlogs = $db->table('pp_blogs b')
    ->select('b.*, 
              a.name AS author_name,
              a.profile_image AS author_image,
              ad.username AS admin_name,
              ad.profile_image AS admin_image,
              catimg.default_blog_image')

    ->join('pp_authors a', 'a.id = b.author_id AND b.author_type = "author"', 'left')
    ->join('pp_admin ad', 'ad.id = b.author_id AND b.author_type = "admin"', 'left')

    ->join('(SELECT bc.blog_id, c.default_blog_image
             FROM pp_blog_categories bc
             JOIN pp_categories c ON c.id = bc.category_id
             WHERE c.default_blog_image IS NOT NULL
             AND c.default_blog_image != ""
             GROUP BY bc.blog_id
            ) catimg', 'catimg.blog_id = b.id', 'left')

    ->join('pp_blog_subcategories bs', 'bs.blog_id = b.id', 'left')

    ->groupStart()
        ->whereIn('b.subcategory_id', $subIds)
        ->orWhereIn('bs.subcategory_id', $subIds)
    ->groupEnd()

    ->where('b.status', 1)
    ->where('b.approval_status', 1)
    ->groupBy('b.id')
    ->orderBy('b.id', 'DESC')
    ->get()
    ->getResult();

    $allBlogs = $this->attachSubcategories($allBlogs);
    $allBlogs = $this->attachCategories($allBlogs);


    /* ======================================================
       10. HERO + COUNTS
    ====================================================== */
    $first       = $allBlogs[0] ?? null;
    $totalBlogs = count($allBlogs);

    /* ======================================================
       11. META
    ====================================================== */
    $metaTitle = $subcategory->name . ' | ' . $category->name . ' | Parent Purpose';

    $metaDescription = 'Explore parenting articles on '
        . $subcategory->name
        . ' under '
        . $category->name
        . ' at Parent Purpose.';

    $metaKeywords = strtolower(
        $subcategory->name . ', ' . $category->name . ', parenting'
    );

    /* ======================================================
       12. RETURN VIEW
    ====================================================== */
    return view('frontend/blogs/subcategory', [
        'menu'               => $menu,
        'category'           => $category,
        'subcategory'        => $subcategory,
        'childSubcategories' => $childSubcategories,
        'allSubLevels'       => $allSubLevels,
        'first'              => $first,
        'blogs'              => $allBlogs,
        'allBlogs'           => $allBlogs,
        'totalPosts'         => $totalBlogs,
        'totalpost'          => $totalBlogs,
        'menus'              => $this->loadMenu(),
        'footerBooksRecco'   => $this->footerBooksRecco,
        'footerMealPlans'    => $this->footerMealPlans,
        'menuSlug'           => $menuSlug,
        'fullPath'           => $slugs,
        'meta_title'         => $metaTitle,
        'meta_description'   => $metaDescription,
        'meta_keywords'      => $metaKeywords,
    ]);
}


public function unlimited($menuSlug, $categorySlug, $path)
{
    $slugs = explode('/', $path);

    // If more than 10 or 100 levels — no problem
    return $this->renderLevel($menuSlug, $categorySlug, $slugs);
}


    // ⬇⬇ ADD THESE BEFORE THE LAST "}" OF THE CLASS ⬇⬇


    public function level4($m,$c,$s1,$s2,$s3) {
        return $this->renderLevel($m,$c,[$s1,$s2,$s3]);
    }

    public function level5($m,$c,$s1,$s2,$s3,$s4) {
        return $this->renderLevel($m,$c,[$s1,$s2,$s3,$s4]);
    }

    public function level6($m,$c,$s1,$s2,$s3,$s4,$s5) {
        return $this->renderLevel($m,$c,[$s1,$s2,$s3,$s4,$s5]);
    }

    public function level7($m,$c,$s1,$s2,$s3,$s4,$s5,$s6) {
        return $this->renderLevel($m,$c,[$s1,$s2,$s3,$s4,$s5,$s6]);
    }

    public function level8($m,$c,$s1,$s2,$s3,$s4,$s5,$s6,$s7) {
        return $this->renderLevel($m,$c,[$s1,$s2,$s3,$s4,$s5,$s6,$s7]);
    }

    public function level9($m,$c,$s1,$s2,$s3,$s4,$s5,$s6,$s7,$s8) {
        return $this->renderLevel($m,$c,[$s1,$s2,$s3,$s4,$s5,$s6,$s7,$s8]);
    }

    public function level10($m,$c,$s1,$s2,$s3,$s4,$s5,$s6,$s7,$s8,$s9) {
        return $this->renderLevel($m,$c,[$s1,$s2,$s3,$s4,$s5,$s6,$s7,$s8,$s9]);
    }
    
public function blogContent($slug)
{
    $s3Base = rtrim(getenv('AWS_S3_URL'), '/');

    /* ======================================================
       1. FETCH BLOG
    ====================================================== */
    $blog = $this->db->table('pp_blogs')
        ->where('slug', $slug)
        ->where('status', 1)
        ->get()
        ->getRow();

    if (!$blog) {
        throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
    }

    $data['blog'] = $blog;
/* ======================================================
   2. CATEGORY
====================================================== */
$blogCategories = $this->db->table('pp_blog_categories bc')
    ->select('c.id, c.menu_id, c.name, c.slug, c.default_blog_image, m.slug as menu_slug')
    ->join('pp_categories c', 'c.id = bc.category_id')
    ->join('pp_menus m', 'm.id = c.menu_id')
    ->where('bc.blog_id', $blog->id)
    ->where('c.status', 1)
    ->orderBy('bc.category_id', 'ASC') // ✅ IMPORTANT (FIRST CATEGORY)
    ->get()
    ->getResult();

$data['blogCategories'] = $blogCategories;
$data['category'] = !empty($blogCategories) ? $blogCategories[0] : null;
$blog->default_blog_image = $data['category']->default_blog_image ?? null;

/* ======================================================
   3. MENU
====================================================== */

$category = $data['category'];

$data['menuSlug'] = $category->menu_slug ?? '';

$data['menus'] = $this->loadMenu();
    /* ======================================================
       4. BLOG SUBCATEGORIES (MULTIPLE — KEY FIX)
    ====================================================== */
    $blogSubcategories = $this->db->table('pp_blog_subcategories bs')
        ->select('sc.id, sc.name, sc.slug')
        ->join('pp_subcategories sc', 'sc.id = bs.subcategory_id')
        ->where('bs.blog_id', $blog->id)
        ->where('sc.status', 1)
        ->get()
        ->getResult();

    $data['blogSubcategories'] = $blogSubcategories;

    /* ======================================================
       5. RELATED BLOGS (CATEGORY BASED)
    ====================================================== */
   $relatedBlogs = $this->db->table('pp_blogs b')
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

->join('pp_blog_categories bc', 'bc.blog_id = b.id', 'left')

 ->join('(SELECT bc.blog_id, c.default_blog_image
             FROM pp_blog_categories bc
             JOIN pp_categories c ON c.id = bc.category_id
             WHERE c.default_blog_image IS NOT NULL
             AND c.default_blog_image != ""
             GROUP BY bc.blog_id
            ) catimg', 'catimg.blog_id = b.id', 'left')

->where('bc.category_id', $data['category']->id)
->where('b.status', 1)
->where('b.id !=', $blog->id)
->groupBy('b.id')
->orderBy('b.id', 'DESC')
->limit(6)
->get()
->getResult();
    foreach ($relatedBlogs as $rb) {

        // AUTHOR
        if ($rb->author_type === 'author') {
            $auth = $this->commonModel->fs('pp_authors', ['id' => $rb->author_id]);
            $rb->author_name  = $auth->name ?? 'Unknown';
            $rb->author_image = !empty($auth->profile_image)
                ? $s3Base . '/uploads/authors/' . $auth->profile_image
                : base_url('public/front/images/default-profile.png');
        } else {
            $adm = $this->commonModel->fs('pp_admin', ['id' => $rb->author_id]);
            $rb->author_name  = $adm->username ?? 'Unknown';
            $rb->author_image = !empty($adm->profile_image)
                ? $s3Base . '/uploads/admin/' . $adm->profile_image
                : base_url('public/front/images/default-profile.png');
        }

        $authorSlug = strtolower(str_replace(' ', '-', trim($rb->author_name)));
        $rb->author_link = base_url(
            'author/' . $authorSlug . '-' . $rb->author_id . '-' . $rb->author_type
        );
    }

    $data['relatedBlogs'] = $relatedBlogs;

    $relatedIds = array_column($relatedBlogs, 'id');

    $relatedSubcats = [];
    
    if (!empty($relatedIds)) {
        $rows = $this->db->table('pp_blog_subcategories bs')
            ->select('bs.blog_id, sc.id, sc.name, sc.slug')
            ->join('pp_subcategories sc', 'sc.id = bs.subcategory_id')
            ->whereIn('bs.blog_id', $relatedIds)
            ->where('sc.status', 1)
            ->get()
            ->getResult();
    
        foreach ($rows as $row) {
            $relatedSubcats[$row->blog_id][] = $row;
        }
    }
    
    foreach ($relatedBlogs as $rb) {
        $rb->subcategories = $relatedSubcats[$rb->id] ?? [];
    }

    /* ======================================================
       6. MAIN AUTHOR
    ====================================================== */
    $data['author'] =
        ($blog->author_type === 'author')
            ? $this->commonModel->fs('pp_authors', ['id' => $blog->author_id])
            : $this->commonModel->fs('pp_admin', ['id' => $blog->author_id]);

    /* ======================================================
       7. META
    ====================================================== */
    /* ======================================================
   META (USE BLOG META FIRST)
====================================================== */

        $data['meta_title'] = !empty($blog->meta_title)
            ? $blog->meta_title
            : $blog->title . ' | Parent With Purpose';
        
        $data['meta_description'] = !empty($blog->meta_description)
            ? $blog->meta_description
            : substr(trim(strip_tags($blog->short_description ?? '')), 0, 160);
        
        $data['meta_keywords'] = strtolower(
            ($blog->meta_title ?: $blog->title) . ', parenting, kids, family'
        );

    $data['footerBooksRecco'] = $this->footerBooksRecco;
    $data['footerMealPlans']  = $this->footerMealPlans;

    /* ======================================================
       8. VIEW
    ====================================================== */
    return view('frontend/blogs/content', $data);
}


public function blogSearch()
    {
        $q = trim($this->request->getGet('q'));

        if (strlen($q) < 2) {
            return $this->response->setJSON([]);
        }

        $db = \Config\Database::connect();

        $blogs = $db->table('pp_blogs b')
            ->select('
                b.*,
                a.name AS author_name,
                a.profile_image AS author_image,
                ad.username AS admin_name,
                ad.profile_image AS admin_image
            ')
            ->join('pp_authors a','a.id=b.author_id AND b.author_type="author"','left')
            ->join('pp_admin ad','ad.id=b.author_id AND b.author_type="admin"','left')
            ->where('b.status',1)
            ->where('b.approval_status',1)
            ->groupStart()
                ->like('b.title',$q)
                ->orLike('b.short_description',$q)
            ->groupEnd()
            ->orderBy('b.created_at','DESC')
            ->limit(30)
            ->get()
            ->getResult();

        $blogs = $this->attachCategories($blogs);
        $blogs = $this->attachSubcategories($blogs);

        return view('frontend/search/search_cards', [
            'blogs' => $blogs
        ]);
    }


    

}




