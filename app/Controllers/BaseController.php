<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use CodeIgniter\HTTP\CLIRequest;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

/**
 * Class BaseController
 *
 * BaseController provides a convenient place for loading components
 * and performing functions that are needed by all your controllers.
 * Extend this class in any new controllers:
 *     class Home extends BaseController
 *
 * For security be sure to declare any new methods as protected or private.
 */
abstract class BaseController extends Controller
{
    /**
     * Instance of the main Request object.
     *
     * @var CLIRequest|IncomingRequest
     */
    protected $request;
    protected $footerAdmin;

    /**
     * An array of helpers to be loaded automatically upon
     * class instantiation. These helpers will be available
     * to all other controllers that extend BaseController.
     *
     * @var list<string>
     */
    protected $helpers = [];

    /**
     * Be sure to declare properties for any property fetch you initialized.
     * The creation of dynamic property is deprecated in PHP 8.2.
     */
    // protected $session;

    /**
     * @return void
     */
    // public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    // {
    //     // Do Not Edit This Line
    //     parent::initController($request, $response, $logger);

    //     // Preload any models, libraries, etc, here.

    //     // E.g.: $this->session = service('session');
    // }
    public function initController(
    RequestInterface $request,
    ResponseInterface $response,
    LoggerInterface $logger
) {
    // ❗ Do not remove this
    parent::initController($request, $response, $logger);

    // =============================
    // Load Footer Admin (Global)
    // =============================
    $this->footerAdmin = $this->loadFooterAdmin();
    $courseCategories = $this->loadCourseCategories();

    // Make available to all views
    service('renderer')->setVar('footerAdmin', $this->footerAdmin);
    service('renderer')->setVar('courseCategories', $courseCategories);

}

    
// protected function getSubcategories1($categoryId, $parentId = 0, $parentPath = '')
// {
//     $db = \Config\Database::connect();

//     $subs = $db->table('pp_subcategories')
//                 ->where('category_id', $categoryId)
//                 ->like('parent_sub_id', '"'.$parentId.'"')
//                 ->where('status', 1)
//                 ->get()->getResult();

//     foreach ($subs as $sub) {

//         // Build path
//         $sub->full_path = trim($parentPath . '/' . $sub->slug, '/');

//         // Children
//         $sub->children = $this->getSubcategories1(
//             $categoryId,
//             $sub->id,
//             $sub->full_path
//         );
//     }

//     return $subs;
// }
// protected function getSubcategories1($categoryId, $parentId = 0, $parentPath = '')
// {
//     $db = \Config\Database::connect();

//     if ($parentId == 0) {

//         // ROOT LEVEL (Month-1, Month-2...)
//         $subs = $db->table('pp_subcategories')
//             ->where('category_id', $categoryId)
//             ->groupStart()
//                 ->where('parent_sub_id', '0')
//                 ->orWhere('parent_sub_id', '[]')
//                 ->orLike('parent_sub_id', '"0"')
//             ->groupEnd()
//             ->where('status', 1)
//             ->get()->getResult();

//     } else {

//         // CHILD LEVEL (weeks etc)
//         $subs = $db->table('pp_subcategories')
//             ->where('category_id', $categoryId)
//             ->like('parent_sub_id', '"'.$parentId.'"')
//             ->where('status', 1)
//             ->get()->getResult();
//     }

//     foreach ($subs as $sub) {

//         $sub->full_path = trim($parentPath . '/' . $sub->slug, '/');

//         $sub->children = $this->getSubcategories1(
//             $categoryId,
//             $sub->id,
//             $sub->full_path
//         );
//     }

//     return $subs;
// }

protected function getSubcategories1($categoryId, $parentId = 0, $parentPath = '')
{
    static $allSubs = [];
    static $loadedCategory = null;

    $db = \Config\Database::connect();

    // Load all subcategories only once per category
    if ($loadedCategory !== $categoryId) {

        $allSubs = $db->table('pp_subcategories')
            ->where('category_id', $categoryId)
            ->where('status', 1)
            ->orderBy('id', 'ASC')
            ->get()
            ->getResult();

        $loadedCategory = $categoryId;
    }

    $subs = [];

    foreach ($allSubs as $sub) {

        $parents = json_decode($sub->parent_sub_id, true);
        $pId = $parents[0] ?? 0;

        if ($pId == $parentId) {

            $sub->full_path = trim($parentPath . '/' . $sub->slug, '/');

            // Recursive children
            $sub->children = $this->getSubcategories1(
                $categoryId,
                $sub->id,
                $sub->full_path
            );

            $subs[] = $sub;
        }
    }

    return $subs;
}
// protected function loadMenu()
// {
//     $db = \Config\Database::connect();

//     $menus = $db->table('pp_menus')
//                 ->where('status', 1)
//                 ->get()->getResult();

//     foreach ($menus as $m) {

//         $categories = $db->table('pp_categories')
//                          ->where('menu_id', $m->id)
//                          ->where('status', 1)
//                          ->get()->getResult();

//         foreach ($categories as $cat) {

//             // Load multilevel subcategories
//             $cat->subcategories = $this->getSubcategories1($cat->id, 0);
//         }

//         $m->categories = $categories;
//     }

//     return $menus;
// }
// protected function loadMenu()
// {
//     $db = \Config\Database::connect();

//     // ✅ Only menus that have at least one active category
//     $menus = $db->table('pp_menus m')
//         ->select('m.*')
//         ->join('pp_categories c', 'c.menu_id = m.id AND c.status = 1', 'inner')
//         ->where('m.status', 1)
//         ->groupBy('m.id')
//         ->get()
//         ->getResult();

//     foreach ($menus as $m) {

//         $categories = $db->table('pp_categories')
//             ->where('menu_id', $m->id)
//             ->where('status', 1)
//             ->get()
//             ->getResult();

//         foreach ($categories as $cat) {
//             // Load multilevel subcategories
//             $cat->subcategories = $this->getSubcategories1($cat->id, 0);
//         }

//         $m->categories = $categories;
//     }

//     return $menus;
// }
// protected function loadMenu()
// {
//     $db = \Config\Database::connect();

//     // ✅ Load ALL active menus
//     $menus = $db->table('pp_menus')
//         ->where('status', 1)
//         ->orderBy('id', 'ASC')
//         ->get()
//         ->getResult();

//     foreach ($menus as $m) {

//         // Load active categories for this menu
//         $categories = $db->table('pp_categories')
//             ->where('menu_id', $m->id)
//             ->where('status', 1)
//             ->get()
//             ->getResult();

//         foreach ($categories as $cat) {
//             // Multilevel subcategories
//             $cat->subcategories = $this->getSubcategories1($cat->id, 0);
//         }

//         // Attach categories (may be empty array)
//         $m->categories = $categories;
//     }

//     return $menus;
// }
protected function loadMenu()
{
    $cache = cache();

    // Check cache first
    if ($menus = $cache->get('main_menu')) {
        return $menus;
    }

    $db = \Config\Database::connect();

    // Get menus
    $menus = $db->table('pp_menus')
        ->where('status', 1)
        ->orderBy('id', 'ASC')
        ->get()
        ->getResult();

    foreach ($menus as $m) {

        // Get categories
        $categories = $db->table('pp_categories')
            ->where('menu_id', $m->id)
            ->where('status', 1)
            ->orderBy('id', 'ASC')
            ->get()
            ->getResult();

        foreach ($categories as $cat) {

            // Use your existing function
            $cat->subcategories = $this->getSubcategories1($cat->id, 0);

        }

        $m->categories = $categories;
    }

    // Save menu in cache for 1 hour
    $cache->save('main_menu', $menus, 3600);

    return $menus;
}
protected function loadFooterBlogs()
{
    $db = \Config\Database::connect();

    return [
        // 📚 Best Books Reccos for Kids
        'footerBooksRecco' => $db->table('pp_blogs')
            ->where([
                'is_books_recco'  => 1,
                'status'          => 1,
                'approval_status' => 1
            ])
            ->orderBy('created_at', 'DESC')
            ->limit(5)
            ->get()
            ->getResult(),

        // 🍽 Meal Plans
        'footerMealPlans' => $db->table('pp_blogs')
            ->where([
                'is_meal_plan'    => 1,
                'status'          => 1,
                'approval_status' => 1
            ])
            ->orderBy('created_at', 'DESC')
            ->limit(5)
            ->get()
            ->getResult()
    ];
}

protected function loadSidebarCounts()
{
    $db = \Config\Database::connect();

    $data = [];

    /* =========================
       ADMIN COUNTS
    ========================= */

    // Pending blog approvals (Admin)
    $data['pendingBlogCount'] = $db->table('pp_blogs')
        ->where('approval_status', 0) // Pending
        ->countAllResults();


    /* =========================
       AUTHOR COUNTS
    ========================= */

    $authorId = session()->get('authorid');

    if ($authorId) {
        // Rejected blogs for logged-in author
        $data['rejectedBlogCount'] = $db->table('pp_blogs')
            ->where('author_id', $authorId)
            ->where('author_type', 'author')
            ->where('approval_status', 2) // Rejected
            ->countAllResults();

        // Optional: Pending blogs for author
        $data['authorPendingCount'] = $db->table('pp_blogs')
            ->where('author_id', $authorId)
            ->where('author_type', 'author')
            ->where('approval_status', 0)
            ->countAllResults();
    } else {
        $data['rejectedBlogCount']  = 0;
        $data['authorPendingCount'] = 0;
    }
  $data['pendingAuthorCount'] = $db->table('pp_authors')
        ->where('admin_approved', 0) // Pending
        ->countAllResults();
    return $data;
}
protected function loadFooterAdmin()
{
    $db = \Config\Database::connect();

    return $db->table('pp_admin')
        ->select('username,email,profile_image,facebook,instagram,linkedin,youtube,whatsapp_number')
        ->orderBy('id', 'ASC')
        ->limit(1)
        ->get()
        ->getRow();
}

protected function loadCourseCategories()
{
    $db = \Config\Database::connect();
    return $db->table('pp_course_categories')
        ->where('status', 1)
        ->orderBy('id', 'ASC')
        ->get()
        ->getResult();
}





    protected function attachSubcategories($blogs)
    {
        if (empty($blogs)) return $blogs;

        $db = \Config\Database::connect();
        $blogIds = array_column($blogs, 'id');
        $blogSubcats = [];

        if (!empty($blogIds)) {
            $rows = $db->table('pp_blog_subcategories bs')
                ->select('bs.blog_id, sc.id, sc.name, sc.slug')
                ->join('pp_subcategories sc', 'sc.id = bs.subcategory_id')
                ->whereIn('bs.blog_id', $blogIds)
                ->where('sc.status', 1)
                ->get()
                ->getResult();

            foreach ($rows as $row) {
                $blogSubcats[$row->blog_id][] = $row;
            }
        }

        foreach ($blogs as $blog) {
            $blog->subcategories = $blogSubcats[$blog->id] ?? [];
        }

        return $blogs;
    }

    protected function attachCategories($blogs)
    {
        if (empty($blogs)) return $blogs;

        $db = \Config\Database::connect();
        $blogIds = array_column($blogs, 'id');
        $blogCats = [];

        if (!empty($blogIds)) {
            $rows = $db->table('pp_blog_categories bc')
                ->select('bc.blog_id, c.id, c.name, c.slug, c.default_blog_image, m.slug as menu_slug')
                ->join('pp_categories c', 'c.id = bc.category_id')
                ->join('pp_menus m', 'm.id = c.menu_id')
                ->whereIn('bc.blog_id', $blogIds)
                ->where('c.status', 1)
                ->orderBy('bc.category_id', 'ASC') // ✅ FORCE FIRST CATEGORY
                ->get()
                ->getResult();

            foreach ($rows as $row) {
                $blogCats[$row->blog_id][] = $row;
            }
        }

       
        foreach ($blogs as $blog) {
            $blog->categories = $blogCats[$blog->id] ?? [];
            // For backward compatibility / single category views
            if (!empty($blog->categories)) {
                $blog->category = $blog->categories[0];
                $blog->menuSlug = $blog->category->menu_slug;
                // Default image from first category (used as fallback when blog has no image)
                $blog->category_default_image = $blog->categories[0]->default_blog_image ?? null;
            } else {
                $blog->category_default_image = null;
            }
        }


        return $blogs;
    }

    // protected function getSubcategoryHierarchyMap($allSubcategories)
    // {
    //     $subMap = [];
    //     foreach ($allSubcategories as $s) {
    //         $subMap[$s->id] = $s;
    //     }

    //     $hierarchyMap = [];
    //     foreach ($allSubcategories as $s) {
    //         $path = [];
    //         $currentId = $s->id;

    //         while (isset($subMap[$currentId])) {
    //             $current = $subMap[$currentId];
    //             array_unshift($path, $current->name);

    //             $parents = !empty($current->parent_sub_id) ? json_decode($current->parent_sub_id, true) : [0];
    //             $parentId = is_array($parents) ? $parents[0] : (int)$parents;

    //             if ($parentId === 0 || !isset($subMap[$parentId]) || $parentId == $currentId) {
    //                 break;
    //             }
    //             $currentId = $parentId;
    //         }

    //         $hierarchyMap[$s->id] = implode(' > ', $path);
    //     }

    //     return $hierarchyMap;
    // }
    protected function getSubcategoryHierarchyMap($allSubcategories)
{
    $subMap = [];
    foreach ($allSubcategories as $s) {
        $subMap[$s->id] = $s;
    }

    $hierarchyMap = [];

    foreach ($allSubcategories as $s) {

        $path = [];
        $currentId = $s->id;

        while (isset($subMap[$currentId])) {

            $current = $subMap[$currentId];
            array_unshift($path, $current->name);

            $parents = !empty($current->parent_sub_id)
                ? json_decode($current->parent_sub_id, true)
                : [0];

            $parentId = is_array($parents) ? $parents[0] : (int)$parents;

            if ($parentId === 0 || !isset($subMap[$parentId]) || $parentId == $currentId) {
                break;
            }

            $currentId = $parentId;
        }

        // 🔹 Get category name
        $categoryName = '';
        if (!empty($s->category_id)) {

            $cat = $this->db->table('pp_categories')
                ->select('name')
                ->where('id', $s->category_id)
                ->get()
                ->getRow();

            if ($cat) {
                $categoryName = $cat->name . ' > ';
            }
        }

        $hierarchyMap[$s->id] = $categoryName . implode(' > ', $path);
    }

    return $hierarchyMap;
}
}
