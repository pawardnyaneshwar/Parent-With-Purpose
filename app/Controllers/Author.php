<?php
namespace App\Controllers;
use App\Models\CommonModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Author extends BaseController
{
    protected $db;
    protected $commonModel;

    public function __construct()
    {
        helper('general');
        $this->commonModel = new CommonModel();
        $this->db = \Config\Database::connect();
           $footerBlogs = $this->loadFooterBlogs();
    $this->footerBooksRecco = $footerBlogs['footerBooksRecco'];
    $this->footerMealPlans  = $footerBlogs['footerMealPlans'];
  
    }


public function author($uniqueSlug, $page = 1)
{
    $db = \Config\Database::connect();

    // FORMAT: slug-id-type
    // Example: dnyaneshwar-1-author
    //          admin-ketan-5-admin

    $parts = explode('-', $uniqueSlug);

    if (count($parts) < 3) {
        throw PageNotFoundException::forPageNotFound("Invalid author slug");
    }

    // Type is last
    $type = strtolower(array_pop($parts)); // "author" or "admin"

    // ID is second last
    $authorId = array_pop($parts);

    // Name slug (not used in DB)
    $nameSlug = implode('-', $parts);

    // FETCH CORRECT AUTHOR
    if ($type === "author") {
        $author = $db->table('pp_authors')
            ->where('id', $authorId)
            ->where('status', 'Active')
            ->get()
            ->getRow();
    } else {
        // ADMIN AUTHOR
        $author = $db->table('pp_admin')
            ->where('id', $authorId)
            ->get()
            ->getRow();
    }

    if (!$author) {
        throw PageNotFoundException::forPageNotFound("Author Not Found");
    }

    // LOAD BLOGS
   $builder = $db->table('pp_blogs b')
    ->select('
    b.*,
    a.name AS author_name,
    a.profile_image AS author_image,
    ad.username AS admin_name,
    ad.profile_image AS admin_image,
    c.name AS category_name,
    c.slug AS category_slug,
    m.slug AS menu_slug,
    catimg.default_blog_image
')
    ->join('pp_authors a', 'a.id = b.author_id AND b.author_type="author"', 'left')
    ->join('pp_admin ad', 'ad.id = b.author_id AND b.author_type="admin"', 'left')
->join('(SELECT bc.blog_id, c.default_blog_image
         FROM pp_blog_categories bc
         JOIN pp_categories c ON c.id = bc.category_id
         WHERE c.default_blog_image IS NOT NULL
         AND c.default_blog_image != ""
         GROUP BY bc.blog_id
        ) catimg', 'catimg.blog_id = b.id', 'left')

->join('pp_categories c', 'c.id = b.category_id', 'left')
->join('pp_menus m', 'm.id = c.menu_id', 'left')
    ->where('b.author_type', $type)
    ->where('b.author_id', $authorId)
    ->where('b.status', 1)
    ->where('b.approval_status', 1)
    ->orderBy('b.id', 'DESC');

$allBlogs = $builder->get()->getResult();
$blogIds = array_column($allBlogs, 'id');

$subMap = [];

if (!empty($blogIds)) {
    $rows = $db->table('pp_blog_subcategories bs')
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

/* Attach to blog objects */
$blogs = $this->attachCategories($allBlogs);
$blogs = $this->attachSubcategories($blogs);


    // PAGINATION
    $totalBlogs = count($blogs); // Use processed blogs array
    $perPage = 12;
    $page = (int)$page;
    $offset = ($page - 1) * $perPage;

    $pagedBlogs = array_slice($blogs, $offset, $perPage);
    $totalPages = ceil($totalBlogs / $perPage);
// NORMALIZED DISPLAY NAME & IMAGE FOR BOTH AUTHOR + ADMIN
        $author->display_name = ($type === "author") 
            ? $author->name 
            : $author->username;
        
        $author->display_image = (!empty($author->profile_image))
            ? ($type === "author"
                ? base_url('uploads/authors/' . $author->profile_image)
                : base_url('uploads/admin/' . $author->profile_image))
            : base_url('public/front/images/default-profile.png');
// CREATE UNIQUE AUTHOR SLUG (FOR BOTH AUTHOR & ADMIN)
$authorSlug = strtolower(str_replace(' ', '-', trim(
    $type === 'author' ? $author->name : $author->username
)));

$uniqueSlug = $authorSlug . '-' . $authorId . '-' . $type;
/* ======================================================
   META : AUTHOR PAGE
====================================================== */

// Display name (author or admin)
$displayName = ($type === 'author')
    ? $author->name
    : $author->username;

// Meta Title
$meta_title = $displayName . ' | Parent Purpose';

// Meta Description
$meta_description = 'Read parenting articles, podcasts, and insights by '
                  . $displayName
                  . ' on Parent Purpose. Discover expert guidance and real-life experiences.';

// Meta Keywords (optional – Google ignores but fine to keep)
$meta_keywords = strtolower(
    $displayName . ', parenting author, parent purpose'
);

    return view('frontend/author/author', [
        'author'      => $author,
        'uniqueSlug'  => $uniqueSlug,   // ✅ IMPORTANT
        'type'        => $type,
        'blogs'       => $pagedBlogs,
        'totalBlogs'  => $totalBlogs,
        'page'        => $page,
        'totalPages'  => $totalPages,
        'menus'       => $this->loadMenu(),
        'footerBooksRecco'=> $this->footerBooksRecco,
        'footerMealPlans'  => $this->footerMealPlans,
        'meta_title'       => $meta_title,
        'meta_description' => $meta_description,
        'meta_keywords'    => $meta_keywords,

    ]);
}




    

}  // ← MAKE SURE THIS IS THE LAST LINE OF THE FILE





