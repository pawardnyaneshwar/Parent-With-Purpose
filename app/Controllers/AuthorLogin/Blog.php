<?php

namespace App\Controllers\AuthorLogin;

use App\Controllers\BaseController;
use App\Models\CommonModel;
use App\Libraries\S3Uploader;

class Blog extends BaseController
{
    public function __construct()
    {
        $this->session = \Config\Services::session();
        helper('general');
            $this->db = \Config\Database::connect();
        $this->sidebarData = $this->loadSidebarCounts();

        $this->commonModel = new CommonModel();
    }

    /*----------------------------------------------
       LIST BLOGS
    ----------------------------------------------*/
public function blogs()
{
    $data['metatitle'] = "My Blogs";

    // Logged-in author ID
    $authorId = session()->get('authorid');

    // Only own blogs
    $blogs = $this->commonModel->allFetchd(
        'pp_blogs',
        [
            'author_id'   => $authorId,
            'author_type' => 'author'
        ]
    );

    // Categories & Subcategories
    $cats = $this->commonModel->allFetchd('pp_categories');
    $subs = $this->commonModel->allFetchd('pp_subcategories');

    $catNames = [];
    $subNames = [];

    foreach ($cats as $c) {
        $catNames[$c->id] = $c->name;
    }

    foreach ($subs as $s) {
        $subNames[$s->id] = $s->name;
    }

    /* =====================================
       BLOG → CATEGORIES MAP (PIVOT)
    ====================================== */
    $pivotCats = $this->db->table('pp_blog_categories')->get()->getResult();
    $blogCatMap = [];
    foreach ($pivotCats as $pc) {
        if (isset($catNames[$pc->category_id])) {
            $blogCatMap[$pc->blog_id][] = $catNames[$pc->category_id];
        }
    }

    /* =====================================
       BLOG → SUBCATEGORIES MAP (PIVOT)
    ====================================== */
    $hierarchyMap = $this->getSubcategoryHierarchyMap($subs);
    $pivot = $this->db->table('pp_blog_subcategories')->get()->getResult();

    $blogSubMap = [];
    foreach ($pivot as $p) {
        if (isset($hierarchyMap[$p->subcategory_id])) {
            $blogSubMap[$p->blog_id][] = $hierarchyMap[$p->subcategory_id];
        }
    }

    // Author list
    $authorList = [];
    $authors = $this->commonModel->allFetchd('pp_authors', ['status' => 'Active']);
    foreach ($authors as $a) {
        $authorList[$a->id] = $a->name;
    }

    $data['blogs']      = $blogs;
    $data['catNames']   = $catNames;
    $data['subNames']   = $subNames;
    $data['blogCatMap'] = $blogCatMap; // ✅ NEW
    $data['blogSubMap'] = $blogSubMap;
    $data['authorList'] = $authorList;

    return view(
        'author-login/blogs/all-blog',
        array_merge($data, $this->sidebarData)
    );
}




    /*----------------------------------------------
       ADD BLOG VIEW
    ----------------------------------------------*/
public function addBlog()
{
    $data['metatitle'] = "Add Blog";

    // Menus
    $data['menus'] = $this->db->table('pp_menus')
        ->where('status',1)
        ->get()
        ->getResult();

    return view(
        'author-login/blogs/add-blog',
        array_merge($data, $this->sidebarData)
    );
}



    /*----------------------------------------------
       SAVE BLOG
    ----------------------------------------------*/
/*----------------------------------------------
   SAVE BLOG - FIXED VERSION
----------------------------------------------*/
public function saveBlog()
{
    $categoryIds = $this->request->getPost('category_ids') ?? [];
    $title       = $this->request->getPost('title');
    $short       = $this->request->getPost('short_description');
    $desc        = $this->request->getPost('description');
    $contentType = $this->request->getPost('content_type');
    $subcategoryIds = $this->request->getPost('subcategory_ids') ?? [];

    // 🔐 AUTHOR FROM SESSION (ONLY)
    $authorID   = session()->get('authorid');
    $authorType = 'author';

    if (!$authorID) {
        return redirect()->to('author-login')->with('error', 'Session expired. Please login again.');
    }
// AUTO GENERATE SHORT DESCRIPTION
if (empty($short) && !empty($desc)) {

    $cleanDesc = strip_tags($desc);
    $words = explode(' ', $cleanDesc);

    $short = implode(' ', array_slice($words, 0, 15)) . '...';
}
    // VALIDATION
    if (empty($title) || empty($contentType)) {
        return redirect()->back()->withInput()
            ->with('error', 'Title and Content Type are required.');
    }

    // SLUG
    $slug = strtolower(trim($title));
    $slug = preg_replace('/[^a-z0-9-]/', '-', $slug);
    $slug = preg_replace('/-+/', '-', $slug);
    $slug = trim($slug, '-');

    // DUPLICATE SLUG CHECK
    $exists = $this->db->table('pp_blogs')
        ->where('slug', $slug)
        ->countAllResults();

    if ($exists > 0) {
        return redirect()->back()->withInput()
            ->with('error', 'This blog title already exists.');
    }
// ===============================
        // VIDEO VALIDATION
        // ===============================
        if ($contentType === 'video') {
        
            $videoUrl  = trim($this->request->getPost('video_url'));
            $videoFile = $this->request->getFile('video_file');
        
            if (!empty($videoUrl) && $videoFile && $videoFile->isValid()) {
                return redirect()->back()
                    ->withInput()
                    ->with('error', 'Please provide either Video URL or Video File, not both.');
            }
        
            if (empty($videoUrl) && (!$videoFile || !$videoFile->isValid())) {
                return redirect()->back()
                    ->withInput()
                    ->with('error', 'Please provide a Video URL or upload a Video File.');
            }
        }
        
        // ===============================
        // AUDIO VALIDATION
        // ===============================
        if ($contentType === 'audio') {
        
            $audioUrl  = trim($this->request->getPost('audio_url'));
            $audioFile = $this->request->getFile('audio_file');
        
            if (!empty($audioUrl) && $audioFile && $audioFile->isValid()) {
                return redirect()->back()
                    ->withInput()
                    ->with('error', 'Please provide either Audio URL or Audio File, not both.');
            }
        
            if (empty($audioUrl) && (!$audioFile || !$audioFile->isValid())) {
                return redirect()->back()
                    ->withInput()
                    ->with('error', 'Please provide an Audio URL or upload an Audio File.');
            }
        }

    // MEDIA
    $mediaUrl = $this->handleMedia($contentType);
    if (empty($mediaUrl) && $contentType !== 'image') {
        return redirect()->back()->withInput()
            ->with('error', 'Please provide media');
    }

    // READING TIME
    $readingTime = $this->calculateReadingTime($desc);

    // 🔒 AUTHOR CANNOT SET HOMEPAGE FLAGS
    $save = [
        'author_id'          => $authorID,
        'author_type'        => 'author',
        'title'              => $title,
        'slug'               => $slug,
        'content_type'       => $contentType,
        'media_url'          => $mediaUrl,
        'reading_time'       => $readingTime,
        'short_description'  => $short,
        'description'        => $desc,
        'status'             => 1,
        'approved_at'     => null,
        'approved_by'     => null,
        'rejection_remark'=> null,
        'category_id'        => !empty($categoryIds) ? $categoryIds[0] : 0,
        'is_popular_read'    => 0,
        'is_popular_podcast' => 0,
    ];

$blogId = $this->commonModel->insertData('pp_blogs', $save);
/* ===============================
   SAVE MULTIPLE CATEGORIES
================================ */

if(!empty($categoryIds)){

    $batch = [];

    foreach($categoryIds as $cid){

        $batch[] = [
            'blog_id' => $blogId,
            'category_id' => $cid
        ];

    }

    $this->db->table('pp_blog_categories')->insertBatch($batch);
}
/* ===============================
   SAVE MULTIPLE SUBCATEGORIES
================================ */
if (!empty($subcategoryIds)) {

    $subcategoryIds = array_unique($subcategoryIds);

    $batch = [];

    foreach ($subcategoryIds as $subId) {

        $batch[] = [
            'blog_id' => $blogId,
            'subcategory_id' => $subId
        ];

    }

    if (!empty($batch)) {
        $this->db->table('pp_blog_subcategories')->insertBatch($batch);
    }
}

    return redirect()->to('author-login/blogs')
        ->with('success', 'Blog submitted successfully for admin approval.');
}



    /*----------------------------------------------
       EDIT BLOG
    ----------------------------------------------*/
public function editBlog($id)
{
    $authorId = session()->get('authorid');

    $blog = $this->commonModel->fs('pp_blogs', [
        'id' => $id,
        'author_id' => $authorId,
        'author_type' => 'author'
    ]);

    if (!$blog) {
        return redirect()->to('author-login/blogs')
            ->with('error', 'Unauthorized access.');
    }

    $data['metatitle'] = "Edit Blog";
    $data['det'] = $blog;

    // Get all active menus
    $data['menus'] = $this->db->table('pp_menus')
        ->where('status', 1)
        ->get()
        ->getResult();

    /* ===============================
       GET SELECTED CATEGORIES
    =============================== */
    $blogCats = $this->db->table('pp_blog_categories')
        ->where('blog_id', $id)
        ->get()
        ->getResultArray();

    $data['selectedCatIds'] = array_column($blogCats, 'category_id');

    /* ===============================
       GET MENU FROM FIRST CATEGORY
    =============================== */
    $selectedMenuId = '';

    if (!empty($data['selectedCatIds'])) {

        $firstCategory = $this->db->table('pp_categories')
            ->select('menu_id')
            ->where('id', $data['selectedCatIds'][0])
            ->get()
            ->getRow();

        $selectedMenuId = $firstCategory->menu_id ?? '';
    }

    $data['selectedMenuId'] = $selectedMenuId;

    /* ===============================
       GET SELECTED SUBCATEGORIES
    =============================== */
    $selectedSubs = $this->db->table('pp_blog_subcategories')
        ->where('blog_id', $id)
        ->get()
        ->getResultArray();

    $data['selectedSubIds'] = array_column($selectedSubs, 'subcategory_id');

    /* ===============================
       ALL CATEGORIES (FOR AJAX)
    =============================== */
    $data['categories'] = $this->commonModel->allFetchd(
        'pp_categories',
        ['status' => 1]
    );

    return view(
        'author-login/blogs/edit-blog',
        array_merge($data, $this->sidebarData)
    );
}
// public function editBlog($id)
// {
//     $authorId = session()->get('authorid');

//     $blog = $this->commonModel->fs('pp_blogs', [
//         'id'        => $id,
//         'author_id' => $authorId,
//         'author_type' => 'author'
//     ]);

//     if (!$blog) {
//         return redirect()->to('author-login/blogs')
//             ->with('error', 'Unauthorized access.');
//     }

//     $data['metatitle'] = "Edit Blog";
//     $data['det']       = $blog;
//     $data['categories'] = $this->commonModel->allFetchd(
//         'pp_categories',
//         ['status' => 1]
//     );
//     $selectedSubs = $this->db->table('pp_blog_subcategories')
//     ->where('blog_id', $id)
//     ->get()
//     ->getResultArray();

//     $data['selectedSubIds'] = array_column($selectedSubs, 'subcategory_id');


//     return view('author-login/blogs/edit-blog', array_merge($data, $this->sidebarData));
// }


  
/*----------------------------------------------
   UPDATE BLOG - WITH VALIDATION
----------------------------------------------*/
public function updateBlog()
{
    $id = $this->request->getPost('id');
    $authorId = session()->get('authorid');

    $old = $this->commonModel->fs('pp_blogs', [
        'id'        => $id,
        'author_id' => $authorId,
        'author_type' => 'author'
    ]);

    if (!$old) {
        return redirect()->back()->with('error', 'Unauthorized action.');
    }

$categoryIds = $this->request->getPost('category_ids') ?? [];
$subcategoryIds = $this->request->getPost('subcategory_ids') ?? [];
    $title          = $this->request->getPost('title');
    $contentType    = $this->request->getPost('content_type');
    $short          = $this->request->getPost('short_description');
    $desc           = $this->request->getPost('description');
    $status         = $old->status;

    if (empty($title) || empty($contentType)) {
        return redirect()->back()->withInput()
            ->with('error', 'Title and Content Type are required.');
    }
// AUTO GENERATE SHORT DESCRIPTION
if (empty($short) && !empty($desc)) {

    $cleanDesc = strip_tags($desc);
    $words = explode(' ', $cleanDesc);

    $short = implode(' ', array_slice($words, 0, 15)) . '...';
}
    // SLUG
    $slug = strtolower(trim($title));
    $slug = preg_replace('/[^a-z0-9-]/', '-', $slug);
    $slug = preg_replace('/-+/', '-', $slug);
    $slug = trim($slug, '-');

    // DUPLICATE CHECK
    $exists = $this->db->table('pp_blogs')
        ->where('slug', $slug)
        ->where('id !=', $id)
        ->countAllResults();

    if ($exists > 0) {
        return redirect()->back()->withInput()
            ->with('error', 'This blog title already exists.');
    }
// ===============================
        // VIDEO VALIDATION
        // ===============================
        if ($contentType === 'video') {
        
            $videoUrl  = trim($this->request->getPost('video_url'));
            $videoFile = $this->request->getFile('video_file');
        
            if (!empty($videoUrl) && $videoFile && $videoFile->isValid()) {
                return redirect()->back()
                    ->withInput()
                    ->with('error', 'Please provide either Video URL or Video File, not both.');
            }
        
            if (empty($videoUrl) && (!$videoFile || !$videoFile->isValid())) {
                return redirect()->back()
                    ->withInput()
                    ->with('error', 'Please provide a Video URL or upload a Video File.');
            }
        }
        
        // ===============================
        // AUDIO VALIDATION
        // ===============================
        if ($contentType === 'audio') {
        
            $audioUrl  = trim($this->request->getPost('audio_url'));
            $audioFile = $this->request->getFile('audio_file');
        
            if (!empty($audioUrl) && $audioFile && $audioFile->isValid()) {
                return redirect()->back()
                    ->withInput()
                    ->with('error', 'Please provide either Audio URL or Audio File, not both.');
            }
        
            if (empty($audioUrl) && (!$audioFile || !$audioFile->isValid())) {
                return redirect()->back()
                    ->withInput()
                    ->with('error', 'Please provide an Audio URL or upload an Audio File.');
            }
        }
    // MEDIA
    $mediaUrl = $this->handleMedia($contentType, $old->media_url);
    $readingTime = $this->calculateReadingTime($desc);

    // 🔒 AUTHOR UPDATE (NO POPULAR FLAGS)
    $save = [
        'title'              => $title,
        'slug'               => $slug,
        'content_type'       => $contentType,
        'media_url'          => $mediaUrl,
        'reading_time'       => $readingTime,
        'short_description'  => $short,
        'description'        => $desc,
        'status'             => $old->status,
        'approval_status'    => 0,      // Pending again
        'approved_at'        => null,
        'approved_by'        => null,
        'rejection_remark'   => null,

        // reset approval (recommended)
        'category_id'        => !empty($categoryIds) ? $categoryIds[0] : 0,
        'is_popular_read'    => 0,
        'is_popular_podcast' => 0,
    ];

$this->commonModel->updateData('pp_blogs', $save, ['id' => $id]);
/* ===============================
   UPDATE CATEGORIES (PIVOT)
================================ */
/* ===============================
   UPDATE CATEGORIES (PIVOT)
================================ */

$categoryIds = $this->request->getPost('category_ids') ?? [];

// delete old
$this->db->table('pp_blog_categories')
    ->where('blog_id', $id)
    ->delete();

if(!empty($categoryIds)){

    $batch = [];

    foreach($categoryIds as $cid){

        $batch[] = [
            'blog_id' => $id,
            'category_id' => $cid
        ];

    }

    $this->db->table('pp_blog_categories')->insertBatch($batch);
}
/* ===============================
   UPDATE SUBCATEGORIES (PIVOT)
================================ */

/* ===============================
   UPDATE SUBCATEGORIES (PIVOT)
================================ */

// delete old relations
$this->db->table('pp_blog_subcategories')
    ->where('blog_id', $id)
    ->delete();

if (!empty($subcategoryIds)) {

    // remove duplicate subcategories
    $subcategoryIds = array_unique($subcategoryIds);

    $batch = [];

    foreach ($subcategoryIds as $subId) {

        $batch[] = [
            'blog_id' => $id,
            'subcategory_id' => $subId
        ];

    }

    if (!empty($batch)) {
        $this->db->table('pp_blog_subcategories')->insertBatch($batch);
    }
}

    return redirect()->to('author-login/blogs')
        ->with('success', 'Blog updated and sent for admin approval.');
}


  

    /*----------------------------------------------
       MEDIA HANDLER
    ----------------------------------------------*/
/*----------------------------------------------
   MEDIA HANDLER - IMPROVED VERSION
----------------------------------------------*/
private function handleMedia($contentType, $oldPath = "")
{
    // $oldPath = OLD FILENAME ONLY (e.g. abc.png)
    $mediaUrl = $oldPath;
    $s3 = new S3Uploader();

    // ==========================
    // IMAGE
    // ==========================
    if ($contentType === "image") {

        $file = $this->request->getFile('image_file');

        if ($file && $file->isValid() && !$file->hasMoved()) {

            // delete old image from S3
            if (!empty($oldPath)) {
                $s3->deleteByName($oldPath);
            }

            $newName   = $file->getRandomName();
            $localPath = 'uploads/blogs/' . $newName;

            // move locally
            $file->move('uploads/blogs', $newName);

            // upload to S3 under uploads/blogs/
            $s3->upload($localPath, 'uploads/blogs/' . $newName);

            // delete local file
            unlink($localPath);

            // ✅ STORE ONLY FILE NAME IN DB
            $mediaUrl = $newName;
        } elseif (empty($oldPath)) {
            // Default image for new blogs if none uploaded
            $mediaUrl = '';
        }
    }

    // ==========================
    // VIDEO
    // ==========================
    elseif ($contentType === "video") {

        $url  = trim($this->request->getPost('video_url') ?? '');
        $file = $this->request->getFile('video_file');

        if ($file && $file->isValid() && !$file->hasMoved()) {

            if (!empty($oldPath)) {
                $s3->deleteByName($oldPath);
            }

            $newName   = $file->getRandomName();
            $localPath = 'uploads/blogs/' . $newName;

            $file->move('uploads/blogs', $newName);

            $s3->upload($localPath, 'uploads/blogs/' . $newName);
            unlink($localPath);

            // ✅ STORE ONLY FILE NAME
            $mediaUrl = $newName;

        } elseif (!empty($url)) {
            // external video (YouTube, Vimeo)
            $mediaUrl = $url;
        }
    }

    // ==========================
    // AUDIO
    // ==========================
    elseif ($contentType === "audio") {

        $url  = trim($this->request->getPost('audio_url') ?? '');
        $file = $this->request->getFile('audio_file');

        if ($file && $file->isValid() && !$file->hasMoved()) {

            if (!empty($oldPath)) {
                $s3->deleteByName($oldPath);
            }

            $newName   = $file->getRandomName();
            $localPath = 'uploads/blogs/' . $newName;

            $file->move('uploads/blogs', $newName);

            $s3->upload($localPath, 'uploads/blogs/' . $newName);
            unlink($localPath);

            // ✅ STORE ONLY FILE NAME
            $mediaUrl = $newName;

        } elseif (!empty($url)) {
            // external audio (Spotify)
            $mediaUrl = $url;
        }
    }

    if ($contentType === "image" && empty($mediaUrl)) {
        $mediaUrl = '';
    }

    return $mediaUrl;
}
// public function getSubcategories()
// {
//     $category_id = $this->request->getGet('category_id');

//     if (!$category_id) {
//         return $this->response->setJSON([]);
//     }

//     $subcats = $this->db->table('pp_subcategories')
//         ->where('category_id', $category_id)
//         ->where('status', 1)
//         ->get()
//         ->getResult();

//     $hierarchyMap = $this->getSubcategoryHierarchyMap($subcats);

//     $data = [];
//     foreach ($subcats as $s) {
//         $data[] = [
//             'id'   => $s->id,
//             'name' => $hierarchyMap[$s->id] ?? $s->name
//         ];
//     }

//     // Sort by name
//     usort($data, function($a, $b) {
//         return strcmp($a['name'], $b['name']);
//     });

//     return $this->response->setJSON($data);
// }

// public function getSubcategories()
// {
//     $category_id = $this->request->getGet('category_id');
//     $parent_ids  = $this->request->getGet('parent_ids');

//     $builder = $this->db->table('pp_subcategories')
//         ->where('status', 1);

//     if (is_array($category_id)) {
//         $builder->whereIn('category_id', $category_id);
//     } else {
//         $builder->where('category_id', $category_id);
//     }

//     // FIRST LEVEL
//     if (empty($parent_ids)) {

//         $builder->where('parent_sub_id', '["0"]');

//     } else {

//         $builder->groupStart();

//         foreach ($parent_ids as $pid) {

//             $builder->orWhere(
//                 "JSON_CONTAINS(parent_sub_id, '[\"{$pid}\"]')"
//             );

//         }

//         $builder->groupEnd();
//     }

//     return $this->response->setJSON(
//         $builder->get()->getResult()
//     );
// }
public function getSubcategories()
{
    $category_id = $this->request->getGet('category_id');
    $parent_ids  = $this->request->getGet('parent_ids');

    $builder = $this->db->table('pp_subcategories s')
        ->select('s.*, c.name as category_name')
        ->join('pp_categories c','c.id = s.category_id','left')
        ->where('s.status', 1);

    if (is_array($category_id)) {
        $builder->whereIn('s.category_id', $category_id);
    } else {
        $builder->where('s.category_id', $category_id);
    }

    if (empty($parent_ids)) {

        $builder->where('s.parent_sub_id', '["0"]');

    } else {

        $builder->groupStart();

        foreach ($parent_ids as $pid) {

            $builder->orWhere(
                "JSON_CONTAINS(s.parent_sub_id, '[\"{$pid}\"]')"
            );

        }

        $builder->groupEnd();
    }

    $rows = $builder->get()->getResult();

    $data = [];

    foreach ($rows as $r) {

        $name = $r->name;
        
        $parentIds = json_decode($r->parent_sub_id, true);
        
        if (!empty($parentIds) && $parentIds[0] != "0") {
        
            $parent = $this->db->table('pp_subcategories')
                ->where('id', $parentIds[0])
                ->get()
                ->getRow();
        
            if ($parent) {
                $name = $parent->name . ' > ' . $name;
            }
        }
        
        $name = $r->category_name . ' > ' . $name;
        $data[] = [
            'id'   => $r->id,
            'name' => $name
        ];
    }

    return $this->response->setJSON($data);
}

 public function deleteBlog()
    {
        $id = $this->request->getPost('deleteId');

        if ($this->commonModel->deleteData('pp_blogs', ['id' => $id])) {
            $this->session->setFlashdata('success', 'Blog deleted.');
        } else {
            $this->session->setFlashdata('error', 'Delete failed.');
        }

        return redirect()->to(base_url('author-login/blogs'));
    }
    
    
    private function calculateReadingTime($text)
    {
        $cleanText = strip_tags($text);
    
        $wordCount = str_word_count($cleanText);
    
        $minutes = ceil($wordCount / 300);
        return $minutes . ' min';
    }
    
    
public function setPostOfWeek()
{
    $blogId = $this->request->getPost('blog_id');

    if (!$blogId) {
        $this->session->setFlashdata('error', 'Invalid blog selected.');
        return $this->response->setStatusCode(400);
    }

    $db = \Config\Database::connect();

    $db->table('pp_blogs')->update(['is_post_of_week' => 0]);

    $db->table('pp_blogs')
       ->where('id', $blogId)
       ->update(['is_post_of_week' => 1]);

    $this->session->setFlashdata(
        'success',
        'Blog set as Post of the Week successfully.'
    );

    return $this->response->setJSON(['status' => true]);
}

public function rejectedBlogs()
{
    $data['metatitle'] = "Rejected Blogs";

    $authorId = session()->get('authorid');

    $blogs = $this->commonModel->allFetchd(
        'pp_blogs',
        [
            'author_id'       => $authorId,
            'author_type'     => 'author',
            'approval_status' => 2 // Rejected
        ]
    );

    // Categories & Subcategories
    $cats = $this->commonModel->allFetchd('pp_categories');
    $subs = $this->commonModel->allFetchd('pp_subcategories');

    $catNames = [];
    $subNames = [];

    foreach ($cats as $c) {
        $catNames[$c->id] = $c->name;
    }

    foreach ($subs as $s) {
        $subNames[$s->id] = $s->name;
    }

    /* =====================================
       BLOG → SUBCATEGORIES MAP (PIVOT)
    ====================================== */
    $hierarchyMap = $this->getSubcategoryHierarchyMap($subs);
    $pivot = $this->db->table('pp_blog_subcategories')->get()->getResult();

    $blogSubMap = [];
    foreach ($pivot as $p) {
        if (isset($hierarchyMap[$p->subcategory_id])) {
            $blogSubMap[$p->blog_id][] = $hierarchyMap[$p->subcategory_id];
        }
    }

    // Author list
    $authorList = [];
    $authors = $this->commonModel->allFetchd('pp_authors', ['status' => 'Active']);
    foreach ($authors as $a) {
        $authorList[$a->id] = $a->name;
    }

    $data['blogs']        = $blogs;
    $data['catNames']     = $catNames;
    $data['blogSubMap']   = $blogSubMap;   // ✅ IMPORTANT
    $data['authorList']   = $authorList;
    $data['rejectedCount'] = count($blogs);

    return view(
        'author-login/blogs/rejected-blog',
        array_merge($data, $this->sidebarData)
    );
}
public function getCategories()
{
    $menu_id = $this->request->getGet('menu_id');

    $categories = $this->db->table('pp_categories')
        ->select('id,name')
        ->where('menu_id', $menu_id)
        ->where('status', 1)
        ->get()
        ->getResult();

    return $this->response->setJSON($categories);
}

    
}
