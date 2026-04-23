<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\CommonModel;
use App\Libraries\S3Uploader;

class Category extends BaseController
{
    public function __construct()
    {
        $this->session = \Config\Services::session();
        helper('general');
        $this->commonModel = new CommonModel();
        $this->sidebarData = $this->loadSidebarCounts();
        $this->loginid = session()->get('id');
    }

    // ------------------ LIST ------------------ //
  public function index()
{
    $db = \Config\Database::connect();

    $data['metatitle'] = "All Categories";

    $data['alldata'] = $db->table('pp_categories c')
        ->select('c.*, m.menu_name')
        ->join('pp_menus m', 'm.id = c.menu_id', 'left')
        ->orderBy('c.created_at', 'DESC')
        ->get()
        ->getResult();

    return view('admin/categories/all-category', array_merge($data, $this->sidebarData));
}


    // ------------------ ADD ------------------ //
    public function addCategory()
    {
        $data['metatitle'] = "Add Category";
        $data['menus'] = $this->commonModel->allFetchd('pp_menus', ['status' => 1]);
        $data['health_tips'] = $this->commonModel->allFetchd('pp_health_tips', ['status' => 1]);
        return view('admin/categories/add-category', array_merge($data, $this->sidebarData));
    }

    // ------------------ CREATE ------------------ //
    public function createCategory()
    {
        $name        = $this->request->getPost('name');
        $title       = $this->request->getPost('title');
        $description = $this->request->getPost('description');
        $status      = $this->request->getPost('status');

        // Generate slug
        $slug = strtolower(trim($name));
        $slug = preg_replace('/[^a-z0-9-]/', '-', $slug);
        $slug = preg_replace('/-+/', '-', $slug);
        $slug = trim($slug, '-');

        // Unique slug check
        if ($this->slugExists($slug)) {
            $this->session->setFlashdata('error', 'This category already exists.');
            return redirect()->back()->withInput();
        }

        // Upload file
        $mediaFile = null;
        $mediaType = null;


        if ($file = $this->request->getFile('media_file')) {

    if ($file->isValid() && !$file->hasMoved()) {

        $mime = $file->getMimeType();
        $s3   = new S3Uploader();

        $newName   = $file->getRandomName();
        $localPath = 'uploads/categories/' . $newName;

        // 1️⃣ temp local upload
        $file->move('uploads/categories', $newName);

        // 2️⃣ upload to S3
        $s3->upload($localPath, $localPath);

        // 3️⃣ delete local file
        unlink($localPath);

        // 4️⃣ store ONLY filename
        $mediaFile = $newName;

        if (strpos($mime, 'image') !== false) {
            $mediaType = 'image';
        } elseif (strpos($mime, 'video') !== false) {
            $mediaType = 'video';
        } elseif (strpos($mime, 'audio') !== false) {
            $mediaType = 'audio';
        }
    }
}
 // Default Blog Image upload
        $defaultBlogImage = null;
        if ($dbImgFile = $this->request->getFile('default_blog_image')) {
            if ($dbImgFile->isValid() && !$dbImgFile->hasMoved()) {
                $s3       = new S3Uploader();
                $newName  = $dbImgFile->getRandomName();
                $localPath = 'uploads/categories/' . $newName;
                $dbImgFile->move('uploads/categories', $newName);
                $s3->upload($localPath, $localPath);
                unlink($localPath);
                $defaultBlogImage = $newName;
            }
        }



        $save = [
            'name'        => $name,
            'menu_id'     => $this->request->getPost('menu_id'),   // ← ADD THIS
            'title'       => $title,
            'description' => $description,
            'media_file'  => $mediaFile,
            'default_blog_image' => $defaultBlogImage,

            'media_type'  => $mediaType,
            'slug'        => $slug,
            'status'      => $status
        ];

        if ($this->commonModel->insertData('pp_categories', $save)) {
            clearMenuCache();
            $this->session->setFlashdata('success', 'Category added successfully.');
            return redirect()->to(base_url('admin/categories'));
        }

        $this->session->setFlashdata('error', 'Something went wrong.');
        return redirect()->back()->withInput();
    }

    // ------------------ EDIT ------------------ //
    public function editCategory($id)
    {
        $data['metatitle'] = "Edit Category";
        $data['det']       = $this->commonModel->fs('pp_categories', ['id' => $id]);
        $data['menus'] = $this->commonModel->allFetchd('pp_menus', ['status' => 1]);
        $data['health_tips'] = $this->commonModel->allFetchd('pp_health_tips', ['status' => 1]);

        // convert health tips JSON to array
        $data['tips'] = !empty($data['det']->health_tips)
                        ? json_decode($data['det']->health_tips, true)
                        : [];

        return view('admin/categories/edit-category', array_merge($data, $this->sidebarData));
    }

    // ------------------ UPDATE ------------------ //
    public function updateCategory()
    {
        $id          = $this->request->getPost('id');
        $name        = $this->request->getPost('name');
        $title       = $this->request->getPost('title');
        $description = $this->request->getPost('description');
        $status      = $this->request->getPost('status');

        // slug generate
        $slug = strtolower(trim($name));
        $slug = preg_replace('/[^a-z0-9-]/', '-', $slug);
        $slug = preg_replace('/-+/', '-', $slug);
        $slug = trim($slug, '-');

        // Unique slug check except current ID
        if ($this->slugExists($slug, $id)) {
            $this->session->setFlashdata('error', 'Category already exists.');
            return redirect()->back()->withInput();
        }

        // fetch old file
        // fetch old
        $old = $this->commonModel->fs('pp_categories', ['id' => $id]);
        $mediaFile = $old->media_file;
        $mediaType = $old->media_type;
        
        if ($file = $this->request->getFile('media_file')) {
        
            if ($file->isValid() && !$file->hasMoved()) {
        
                $mime = $file->getMimeType();
                $s3   = new S3Uploader();
        
                // ❌ delete old from S3
                if (!empty($mediaFile)) {
                    $s3->deleteByName($mediaFile);
                }
        
                $newName   = $file->getRandomName();
                $localPath = 'uploads/categories/' . $newName;
        
                // temp local
                $file->move('uploads/categories', $newName);
        
                // upload to S3
                $s3->upload($localPath, $localPath);
        
                // remove local
                unlink($localPath);
        
                $mediaFile = $newName;
        
                if (strpos($mime, 'image') !== false) {
                    $mediaType = 'image';
                } elseif (strpos($mime, 'video') !== false) {
                    $mediaType = 'video';
                } elseif (strpos($mime, 'audio') !== false) {
                    $mediaType = 'audio';
                }
            }
        }

        $defaultBlogImage = $old->default_blog_image ?? null;
        if ($dbImgFile = $this->request->getFile('default_blog_image')) {
            if ($dbImgFile->isValid() && !$dbImgFile->hasMoved()) {
                $s3 = new S3Uploader();
                // Delete old default blog image from S3
                if (!empty($defaultBlogImage)) {
                    $s3->deleteByName('uploads/categories/' . $defaultBlogImage);
                }
                $newName   = $dbImgFile->getRandomName();
                $localPath = 'uploads/categories/' . $newName;
                $dbImgFile->move('uploads/categories', $newName);
                $s3->upload($localPath, $localPath);
                unlink($localPath);
                $defaultBlogImage = $newName;
            }
        }

        $save = [
            'name'        => $name,
            'menu_id'     => $this->request->getPost('menu_id'),
            'title'       => $title,
            'description' => $description,
            'media_file'  => $mediaFile,
            'default_blog_image' => $defaultBlogImage,
            'media_type'  => $mediaType,
            'slug'        => $slug,
            'status'      => $status
        ];

        if ($this->commonModel->updateData('pp_categories', $save, ['id' => $id])) {
            clearMenuCache();
            $this->session->setFlashdata('success', 'Category updated successfully.');
            return redirect()->to(base_url('admin/categories'));
        }

        $this->session->setFlashdata('error', 'Something went wrong.');
        return redirect()->back();
    }

    // ------------------ DELETE ------------------ //
   public function deleteCategory()
{
    $id = $this->request->getPost('deleteId');

    if (!$id) {
        $this->session->setFlashdata('error', 'Invalid category.');
        return redirect()->back();
    }

    $db = \Config\Database::connect();

    // 🔍 Check if any blogs exist under this category
    $blogCount = $db->table('pp_blogs')
                    ->where('category_id', $id)
                    ->countAllResults();

    if ($blogCount > 0) {
        // ❌ Block delete
        $this->session->setFlashdata(
            'error',
            'You cannot delete this category because blogs exist under it.'
        );
        return redirect()->to(base_url('admin/categories'));
    }

    // ✅ Safe to delete
    if ($this->commonModel->deleteData('pp_categories', ['id' => $id])) {
        clearMenuCache();
        $this->session->setFlashdata('success', 'Category deleted successfully.');
    } else {
        $this->session->setFlashdata('error', 'Delete failed.');
    }

    return redirect()->to(base_url('admin/categories'));
}


    // ------------------ SLUG CHECK ------------------ //
    private function slugExists($slug, $excludeId = null)
    {
        $db = \Config\Database::connect();
        $builder = $db->table('pp_categories');
        $builder->where('slug', $slug);

        if ($excludeId) {
            $builder->where('id !=', $excludeId);
        }

        return $builder->countAllResults() > 0;
    }
}
