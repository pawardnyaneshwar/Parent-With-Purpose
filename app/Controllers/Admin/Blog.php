<?php

namespace App\Controllers\Admin;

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
    $data['metatitle'] = "All Blogs";

    $blogs = $this->commonModel->allFetchd(
        'pp_blogs',
        [],
        'id',
        'DESC'
    );

    // Categories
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
       BLOG → SUBCATEGORIES MAP
    ====================================== */
    $hierarchyMap = $this->getSubcategoryHierarchyMap($subs);
    $pivot = $this->db->table('pp_blog_subcategories')->get()->getResult();

    $blogSubMap = [];
    foreach ($pivot as $p) {
        if (isset($hierarchyMap[$p->subcategory_id])) {
            $blogSubMap[$p->blog_id][] = $hierarchyMap[$p->subcategory_id];
        }
    }

    // Authors
    $authorNames = [];

    $authors = $this->commonModel->allFetchd('pp_authors');
    foreach ($authors as $a) {
        $authorNames['author'][$a->id] = $a->name;
    }

    $admins = $this->commonModel->allFetchd('pp_admin');
    foreach ($admins as $a) {
        $authorNames['admin'][$a->id] = $a->username;
    }

    $data['blogs']        = $blogs;
    $data['catNames']     = $catNames;
    $data['subNames']     = $subNames;
    $data['blogCatMap']   = $blogCatMap;
    $data['blogSubMap']   = $blogSubMap;
    $data['authorList']   = $authorNames;

    return view('admin/blogs/all-blog', array_merge($data, $this->sidebarData));
}




    /*----------------------------------------------
       ADD BLOG VIEW
    ----------------------------------------------*/
public function addBlog()
{
    $data['metatitle']   = "Add Blogs";
    $data['menus']       = $this->db->table('pp_menus')->where('status', 1)->get()->getResult();
    $data['categories']  = []; // Categories will be loaded via AJAX based on Menu

    $authors1 = $this->commonModel->allFetchd('pp_authors', ['status' => 'Active']);
    $authors2 = $this->commonModel->allFetchd('pp_admin');

    $authors = [];

    foreach ($authors1 as $a) {
        $authors[] = [
            'id'   => $a->id,
            'name' => $a->name,
            'type' => 'author'
        ];
    }

    foreach ($authors2 as $a) {
        $authors[] = [
            'id'   => $a->id,
            'name' => $a->username,
            'type' => 'admin'
        ];
    }

    $data['authors'] = $authors;
    $data['loggedAdminId'] = session()->get('id'); // ✅ ADD THIS

    return view('admin/blogs/add-blog', array_merge($data, $this->sidebarData));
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
    $title = $this->request->getPost('title');
    $short = $this->request->getPost('short_description');
    $desc  = $this->request->getPost('description');
    $contentType = $this->request->getPost('content_type');
    $status = $this->request->getPost('status');
    $pupularpodcast=$this->request->getPost('is_popular_podcast') ? 1 : 0;
    $is_books_recco    = $this->request->getPost('is_books_recco') ? 1 : 0;
    $is_meal_plan      = $this->request->getPost('is_meal_plan') ? 1 : 0;
    $metaTitle = $this->request->getPost('meta_title');
$metaDesc  = $this->request->getPost('meta_description');
    // VALIDATION
    if (empty($title) || empty($contentType)) {
        return redirect()->back()->withInput()->with('error', 'Title and Content Type are required.');
    }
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

    // MEDIA
    // ===============================
// POPULAR PODCAST = ONLY SPOTIFY
// ===============================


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
if ($pupularpodcast == 1) {

    // Must be audio
    if ($contentType !== 'audio') {
        return redirect()->back()
            ->withInput()
            ->with('error', 'Only audio blogs can be added as Popular Podcast.');
    }

    $audioUrl  = trim($this->request->getPost('audio_url'));
    $audioFile = $this->request->getFile('audio_file');

    if ($audioFile && $audioFile->isValid()) {
        return redirect()->back()
            ->withInput()
            ->with('error', 'Popular Podcast is allowed only for Spotify audio links.');
    }

    if (
        empty($audioUrl) ||
        stripos($audioUrl, 'spotify.com') === false
    ) {
        return redirect()->back()
            ->withInput()
            ->with('error', 'Popular Podcast is allowed only for Spotify audio links.');
    }
}
    
        $mediaUrl = $this->handleMedia($contentType);

        // 🎧 Spotify thumbnail (ONLY for audio + Spotify URL)
        $spotifyThumb = null;
        if ($contentType === 'audio' && filter_var($mediaUrl, FILTER_VALIDATE_URL)) {
            $spotifyThumb = $this->getSpotifyThumbnail($mediaUrl);
        }

       

    if (empty($mediaUrl) && $contentType !== 'image') {
        return redirect()->back()->withInput()->with('error', 'Please provide media');
    }
    // CHECK DUPLICATE SLUG
        $exists = $this->db->table('pp_blogs')
            ->where('slug', $slug)
            ->countAllResults();
        
        if ($exists > 0) {
            return redirect()->back()->withInput()->with('error', 'This blog title already exists. Please use another title.');

        }
        if ($pupularpodcast == 1 && $contentType !== 'audio') {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Only audio blogs can be added as Popular Podcast.');
        }
    
    
        // NEW — GET AUTHOR INFO
        list($authorID, $authorType) = explode('|', $this->request->getPost('author_id'));
        $readingTime = $this->calculateReadingTime($desc);
        // SAVE RECORD
    
        $save = [
            'author_id'         => $authorID,
            'author_type'       => $authorType,
            'category_id'       => !empty($categoryIds) ? $categoryIds[0] : 0,
            'title'             => $title,
            'slug'              => $slug,
            'content_type'      => $contentType,
            'media_url'         => $mediaUrl,
             'reading_time'      => $readingTime,
            'short_description' => $short,
            'description'       => $desc,
            'status'            => $status,
            'is_popular_read'   => $this->request->getPost('is_popular_read') ? 1 : 0,
            'is_books_recco'    =>$is_books_recco,
            'is_meal_plan'     =>$is_meal_plan,
            'is_popular_podcast'=> $pupularpodcast,
            'approval_status'    => 1,
            'meta_title'        => $metaTitle,
            'meta_description'  => $metaDesc,
              'spotify_thumbnail'   => $spotifyThumb // ✅ ADD THIS
        ];
    
    
        $blogId = $this->commonModel->insertData('pp_blogs', $save);

        /* ===============================
           SAVE MULTIPLE CATEGORIES
        ================================ */
        if (!empty($categoryIds)) {
            $batchCat = [];
            foreach ($categoryIds as $catId) {
                $batchCat[] = [
                    'blog_id'     => $blogId,
                    'category_id' => $catId
                ];
            }
            $this->db->table('pp_blog_categories')->insertBatch($batchCat);
        }
        
        /* ===============================
           SAVE MULTIPLE SUBCATEGORIES
        ================================ */
        $subcategoryIds = $this->request->getPost('subcategory_ids');
        
        if (!empty($subcategoryIds)) {
            $batch = [];
        
            foreach ($subcategoryIds as $subId) {
                $batch[] = [
                    'blog_id'        => $blogId,
                    'subcategory_id'=> $subId
                ];
            }
        
            $this->db->table('pp_blog_subcategories')->insertBatch($batch);
        }
    
        return redirect()->to('admin/blogs')->with('success', 'Blog Added Successfully.');
    }


    /*----------------------------------------------
       EDIT BLOG
    ----------------------------------------------*/
     public function editBlog($id)
    {
        $data['metatitle'] = "Edit Blogs";
    
        $data['det'] = $this->commonModel->fs('pp_blogs', ['id' => $id]);
        $data['categories'] = $this->commonModel->allFetchd('pp_categories', ['status' => 1]);
        $selectedSubs = $this->db->table('pp_blog_subcategories')
            ->where('blog_id', $id)
            ->get()
            ->getResultArray();

        $selectedCats = $this->db->table('pp_blog_categories')
            ->where('blog_id', $id)
            ->get()
            ->getResultArray();

        $data['selectedSubIds'] = array_column($selectedSubs, 'subcategory_id');
        $data['selectedCatIds'] = array_column($selectedCats, 'category_id');

        // Menus
        $data['menus'] = $this->db->table('pp_menus')->where('status', 1)->get()->getResult();

        // Get Menu from first category
        $selectedMenuId = '';
        if (!empty($data['selectedCatIds'])) {
            $cat = $this->db->table('pp_categories')
                ->select('menu_id')
                ->where('id', $data['selectedCatIds'][0])
                ->get()
                ->getRow();
            $selectedMenuId = $cat->menu_id ?? '';
        }
        $data['selectedMenuId'] = $selectedMenuId;
    
        // -----------------------------
        // Load Authors + Admins
        // -----------------------------
        $authors1 = $this->commonModel->allFetchd('pp_authors', ['status' => 'Active']);
        $authors2 = $this->commonModel->allFetchd('pp_admin');
    
        $authors = [];
    
        foreach ($authors1 as $a) {
            $authors[] = [
                'id'   => $a->id,
                'name' => $a->name,
                'type' => 'author'
            ];
        }
    
        foreach ($authors2 as $a) {
            $authors[] = [
                'id'   => $a->id,
                'name' => $a->username,
                'type' => 'admin'
            ];
        }
    
        $data['authors'] = $authors;
    
        return view('admin/blogs/edit-blog', array_merge($data, $this->sidebarData));
    }

    
/*----------------------------------------------
   UPDATE BLOG - WITH VALIDATION
----------------------------------------------*/
public function updateBlog()
{
    $id = $this->request->getPost('id');
    $old = $this->commonModel->fs('pp_blogs', ['id' => $id]);

    if (!$old) {
        return redirect()->back()->with('error', 'Blog not found.');
    }

    $categoryIds    = $this->request->getPost('category_ids') ?? [];
    $title          = $this->request->getPost('title');
    $contentType    = $this->request->getPost('content_type');
    $short          = $this->request->getPost('short_description');
    $desc           = $this->request->getPost('description');
    $status         = $this->request->getPost('status');
      // 🔹 NEW: Homepage section flags
    $isPopularRead     = $this->request->getPost('is_popular_read') ? 1 : 0;
    $isPopularPodcast  = $this->request->getPost('is_popular_podcast') ? 1 : 0;
    $isBooksRecco = $this->request->getPost('is_books_recco') ? 1 : 0;
    $isMealPlan   = $this->request->getPost('is_meal_plan') ? 1 : 0;
    $metaTitle = $this->request->getPost('meta_title');
    $metaDesc  = $this->request->getPost('meta_description');
    // Validation
    if (empty($title) || empty($contentType)) {
         return redirect()->back()->withInput()->with('error', 'Title and Content Type are required.');
      
    }
   if (empty($short) && !empty($desc)) {

    $cleanDesc = strip_tags($desc);
    $words = explode(' ', $cleanDesc);

    $short = implode(' ', array_slice($words, 0, 15)) . '...';
}
if ($isPopularPodcast == 1 && $contentType !== 'audio') {
        return redirect()->back()
            ->withInput()
            ->with('error', 'Only audio blogs can be marked as Popular Podcast.');
    }
    // SLUG
    $slug = strtolower(trim($title));
    $slug = preg_replace('/[^a-z0-9-]/', '-', $slug);
    $slug = preg_replace('/-+/', '-', $slug);
    $slug = trim($slug, '-');
// CHECK DUPLICATE SLUG
// CHECK DUPLICATE SLUG EXCLUDING CURRENT BLOG
$exists = $this->db->table('pp_blogs')
    ->where('slug', $slug)
    ->where('id !=', $id)   // ← important
    ->countAllResults();

if ($exists > 0) {
    return redirect()->back()->withInput()->with('error', 'This blog title already exists. Please use another title.');
}
// ===============================
// VIDEO VALIDATION (EDIT)
// ===============================
if ($contentType === 'video') {

    $videoUrl  = trim($this->request->getPost('video_url'));
    $videoFile = $this->request->getFile('video_file');

    // ❌ Both filled
    if (!empty($videoUrl) && $videoFile && $videoFile->isValid()) {
        return redirect()->back()
            ->withInput()
            ->with('error', 'Please provide either Video URL or Video File, not both.');
    }

    // ❌ None provided AND no existing media
    if (
        empty($videoUrl) &&
        (!$videoFile || !$videoFile->isValid()) &&
        empty($old->media_url)
    ) {
        return redirect()->back()
            ->withInput()
            ->with('error', 'Please provide a Video URL or upload a Video File.');
    }
}

// ===============================
// AUDIO VALIDATION (EDIT)
// ===============================
if ($contentType === 'audio') {

    $audioUrl  = trim($this->request->getPost('audio_url'));
    $audioFile = $this->request->getFile('audio_file');

    // ❌ Both filled
    if (!empty($audioUrl) && $audioFile && $audioFile->isValid()) {
        return redirect()->back()
            ->withInput()
            ->with('error', 'Please provide either Audio URL or Audio File, not both.');
    }

    // ❌ None provided AND no existing media
    if (
        empty($audioUrl) &&
        (!$audioFile || !$audioFile->isValid()) &&
        empty($old->media_url)
    ) {
        return redirect()->back()
            ->withInput()
            ->with('error', 'Please provide an Audio URL or upload an Audio File.');
    }
}

$isPopularPodcast = $this->request->getPost('is_popular_podcast') ? 1 : 0;

if ($isPopularPodcast == 1) {

    if ($contentType !== 'audio') {
        return redirect()->back()
            ->withInput()
            ->with('error', 'Only audio blogs can be marked as Popular Podcast.');
    }

    $audioUrl  = trim($this->request->getPost('audio_url'));
    $audioFile = $this->request->getFile('audio_file');

    if ($audioFile && $audioFile->isValid()) {
        return redirect()->back()
            ->withInput()
            ->with('error', 'Popular Podcast is allowed only for Spotify audio links.');
    }

    if (
        empty($audioUrl) &&
        (
            empty($old->media_url) ||
            stripos($old->media_url, 'spotify.com') === false
        )
    ) {
        return redirect()->back()
            ->withInput()
            ->with('error', 'Popular Podcast is allowed only for Spotify audio links.');
    }

    if (!empty($audioUrl) && stripos($audioUrl, 'spotify.com') === false) {
        return redirect()->back()
            ->withInput()
            ->with('error', 'Popular Podcast is allowed only for Spotify audio links.');
    }
}
if ($old->is_post_of_week == 1 && $status == 0) {
    return redirect()->back()
        ->withInput()
        ->with('error', 'Post of the Week cannot be set to Inactive. Please remove it from Post of the Week first.');
}
    // Handle media
    $mediaUrl = $this->handleMedia($contentType, $old->media_url);
    $spotifyThumb = $old->spotify_thumbnail;
    
    if ($contentType === 'audio' && filter_var($mediaUrl, FILTER_VALIDATE_URL)) {
        $spotifyThumb = $this->getSpotifyThumbnail($mediaUrl);
    }

    // --------------------------
    // AUTHOR VALUES
    // --------------------------
    list($authorID, $authorType) = explode('|', $this->request->getPost('author_id'));
$readingTime = $this->calculateReadingTime($desc);
    // Save
    $save = [
        'author_id'         => $authorID,
        'author_type'       => $authorType,
        'category_id'       => !empty($categoryIds) ? $categoryIds[0] : 0,
        'title'             => $title,
        'slug'              => $slug,
        'content_type'      => $contentType,
        'media_url'         => $mediaUrl,
        'reading_time'      => $readingTime,
        'short_description' => $short,
        'description'       => $desc,
        'status'            => $status,
        'is_popular_read'     => $isPopularRead,
        'is_popular_podcast'  => $isPopularPodcast,
        'is_books_recco'     => $isBooksRecco,
        'is_meal_plan'       => $isMealPlan,
        'meta_title'        => $metaTitle,
        'meta_description'  => $metaDesc,
        'spotify_thumbnail'  => $spotifyThumb // ✅ ADD
    ];

    $this->commonModel->updateData('pp_blogs', $save, ['id' => $id]);

/* ===============================
   UPDATE CATEGORIES (PIVOT)
================================ */
$this->db->table('pp_blog_categories')
    ->where('blog_id', $id)
    ->delete();

if (!empty($categoryIds)) {
    $batchCat = [];
    foreach ($categoryIds as $catId) {
        $batchCat[] = [
            'blog_id'     => $id,
            'category_id' => $catId
        ];
    }
    $this->db->table('pp_blog_categories')->insertBatch($batchCat);
}
/* ===============================
   UPDATE SUBCATEGORIES (PIVOT)
================================ */

// delete old relations
$this->db->table('pp_blog_subcategories')
    ->where('blog_id', $id)
    ->delete();

// insert new ones
$subcategoryIds = $this->request->getPost('subcategory_ids');

if (!empty($subcategoryIds)) {
    $batch = [];

    foreach ($subcategoryIds as $subId) {
        $batch[] = [
            'blog_id'        => $id,
            'subcategory_id'=> $subId
        ];
    }

    $this->db->table('pp_blog_subcategories')->insertBatch($batch);
}

    return redirect()->to(base_url('admin/blogs'))
        ->with('success', 'Blog Updated Successfully.');
}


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


public function getSubcategories()
{
    $category_id = $this->request->getGet('category_id');
    $parent_ids  = $this->request->getGet('parent_ids');

    $builder = $this->db->table('pp_subcategories')
        ->where('status', 1);

    if (is_array($category_id)) {
        $builder->whereIn('category_id', $category_id);
    } else {
        $builder->where('category_id', $category_id);
    }

    // FIRST LEVEL
    if (empty($parent_ids)) {
        $builder->where('parent_sub_id', '["0"]');
    } else {
        $builder->groupStart();
        foreach ($parent_ids as $pid) {
            $builder->orWhere("JSON_CONTAINS(parent_sub_id, '[\"{$pid}\"]')");
        }
        $builder->groupEnd();
    }

    $rows = $builder->get()->getResult();

    $data = [];

    foreach ($rows as $r) {

        $name = $r->name;

        // get parent
        $parents = !empty($r->parent_sub_id) ? json_decode($r->parent_sub_id, true) : [0];
        $parentId = $parents[0] ?? 0;

        if ($parentId != 0) {

            $parent = $this->db->table('pp_subcategories')
                ->select('name')
                ->where('id', $parentId)
                ->get()
                ->getRow();

            if ($parent) {
                $name = $parent->name . ' > ' . $name;
            }
        }

        // category name
        $cat = $this->db->table('pp_categories')
            ->select('name')
            ->where('id', $r->category_id)
            ->get()
            ->getRow();

        if ($cat) {
            $name = $cat->name . ' > ' . $name;
        }

        $data[] = [
            'id' => $r->id,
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

        return redirect()->to(base_url('admin/blogs'));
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
        return redirect()->back();
    }

    $db = \Config\Database::connect();

    $blog = $db->table('pp_blogs')->where('id', $blogId)->get()->getRow();

    if ($blog->status != 1 || $blog->approval_status != 1) {
        $this->session->setFlashdata(
            'error',
            'Only approved and active blogs can be set as Post of the Week.'
        );
        return redirect()->back();
    }

    $db->table('pp_blogs')->update(['is_post_of_week' => 0]);
    $db->table('pp_blogs')->where('id', $blogId)->update(['is_post_of_week' => 1]);

    $this->session->setFlashdata(
        'success',
        'Blog set as Post of the Week successfully.'
    );

    return redirect()->back();
}


public function approvalBlogs()
{
    $data['metatitle'] = "Blogs For Approval";

    // Pending blogs
    $blogs = $this->commonModel->allFetchd(
        'pp_blogs',
        ['approval_status' => 0]
    );

    // Categories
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

    // Authors
    $authorNames = [];

    $authors = $this->commonModel->allFetchd('pp_authors', ['status' => 'Active']);
    foreach ($authors as $a) {
        $authorNames['author'][$a->id] = $a->name;
    }

    $admins = $this->commonModel->allFetchd('pp_admin');
    foreach ($admins as $a) {
        $authorNames['admin'][$a->id] = $a->username;
    }

    $data['blogs']        = $blogs;
    $data['catNames']     = $catNames;
    $data['blogCatMap']   = $blogCatMap;
    $data['blogSubMap']   = $blogSubMap;
    $data['authorList']   = $authorNames;

    return view('admin/blogs/all-pending', array_merge($data, $this->sidebarData));
}

public function rejectBlog()
{
    $blogId  = $this->request->getPost('blog_id');
    $remark  = trim($this->request->getPost('remark'));
    $adminId = $this->session->get('id');

    if (!$blogId || !$remark || !$adminId) {
        $this->session->setFlashdata('error', 'Remark is required to reject a blog.');
        return redirect()->back();
    }

    $this->commonModel->updateData('pp_blogs', [
        'approval_status'   => 2, // Rejected
        'rejection_remark'  => $remark,
        'approved_at'       => date('Y-m-d H:i:s'),
        'approved_by'       => $adminId
    ], ['id' => $blogId]);

    $this->session->setFlashdata('success', 'Blog rejected successfully.');
    return redirect()->to(base_url('admin/blog-approvals'));
}

public function approveBlog()
{
    $blogId  = $this->request->getPost('blog_id');
    $adminId = $this->session->get('id');

    if (!$blogId || !$adminId) {
        $this->session->setFlashdata('error', 'Invalid approval request.');
        return redirect()->back();
    }

    $this->commonModel->updateData('pp_blogs', [
        'approval_status'   => 1, // Approved
        'approved_at'       => date('Y-m-d H:i:s'),
        'approved_by'       => $adminId,
        'rejection_remark'  => null
    ], ['id' => $blogId]);

    $this->session->setFlashdata('success', 'Blog approved successfully.');
    return redirect()->to(base_url('admin/blog-approvals'));
}


private function getSpotifyThumbnail($spotifyUrl)
{
    if (strpos($spotifyUrl, 'spotify.com') === false) {
        return null;
    }

    $api = "https://open.spotify.com/oembed?url=" . urlencode($spotifyUrl);

    $ch = curl_init($api);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT => 3,          // ⏱ prevent slowness
        CURLOPT_CONNECTTIMEOUT => 2,
        CURLOPT_SSL_VERIFYPEER => false,
    ]);

    $response = curl_exec($ch);
    curl_close($ch);

    if (!$response) {
        return null;
    }

    $data = json_decode($response, true);

    return $data['thumbnail_url'] ?? null;
}




    public function getCategories()
    {
        $menu_id = $this->request->getGet('menu_id');

        $categories = $this->db->table('pp_categories')
            ->select('id, name')
            ->where('menu_id', $menu_id)
            ->where('status', 1)
            ->get()
            ->getResult();

        return $this->response->setJSON($categories);
    }
}
