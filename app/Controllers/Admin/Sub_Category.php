<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\CommonModel;
use App\Libraries\S3Uploader;

class Sub_Category extends BaseController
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
        $data['metatitle'] = "All Subcategories";

        $data['alldata'] = $this->commonModel->allFetchd('pp_subcategories');
        $data['s3Base']  = rtrim(getenv('AWS_S3_URL'), '/');

        // get category names
        $cats = $this->commonModel->allFetchd('pp_categories');
        $catArr = [];
        foreach ($cats as $c) { $catArr[$c->id] = $c->name; }
        $data['categories'] = $catArr;

        // get all subcategory names for parent mapping
        $subs = $this->commonModel->allFetchd('pp_subcategories');
        $subArr = [];
        foreach ($subs as $s) { $subArr[$s->id] = $s->name; }
        $data['subnames'] = $subArr;

        return view('admin/sub-categories/all-sub-category', array_merge($data, $this->sidebarData));
    }

    // ------------------ ADD ------------------ //
    public function addSubcategory()
    {
        $data['metatitle'] = "Add Subcategory";

        // load categories
        $cats = $this->commonModel->allFetchd('pp_categories', ['status' => 1]);
        $catArr = [];
        foreach ($cats as $c) { $catArr[$c->id] = $c->name; }
        $data['categories'] = $catArr;

        // load all existing subcategories (for parent selection)
        $subs = $this->commonModel->allFetchd('pp_subcategories');
        $subArr = [];
        foreach ($subs as $s) { $subArr[$s->id] = $s->name; }
        $data['allsubs'] = $subArr;

        return view('admin/sub-categories/add-sub-category', array_merge($data, $this->sidebarData));
    }

    // ------------------ CREATE ------------------ //
   public function createSubcategory()
{
    $category_id   = $this->request->getPost('category_id');
    $postedParents = $this->request->getPost('parent_sub_id');
    $parent_sub_id = json_encode(!empty($postedParents) ? $postedParents : ["0"]);
    $name          = $this->request->getPost('name');
    $status        = $this->request->getPost('status');

    // slug
    $slug = strtolower(trim($name));
    $slug = preg_replace('/[^a-z0-9-]/', '-', $slug);
    $slug = preg_replace('/-+/', '-', $slug);
    $slug = trim($slug, '-');

    if ($this->slugExists($slug)) {
        $this->session->setFlashdata('error', 'Subcategory already exists.');
        return redirect()->back()->withInput();
    }

    $save = [
        'category_id'   => $category_id,
        'parent_sub_id' => $parent_sub_id,
        'name'          => $name,
        'slug'          => $slug,
        'status'        => $status
    ];

    // 🔥 ICON IMAGE UPLOAD → S3 (same style as Blog)
    $icon = $this->request->getFile('icon_image');
    if ($icon && $icon->isValid() && !$icon->hasMoved()) {

        $s3 = new \App\Libraries\S3Uploader();

        $newName   = $icon->getRandomName();
        $localPath = 'uploads/subcategory-icons/' . $newName;

        // move locally
        $icon->move('uploads/subcategory-icons', $newName);

        // upload to S3
        $s3->upload($localPath, 'uploads/subcategory-icons/' . $newName);

        // remove local file
        unlink($localPath);

        // store only filename
        $save['icon_image'] = $newName;
    }

    if ($this->commonModel->insertData('pp_subcategories', $save)) {
        clearMenuCache();

        $this->session->setFlashdata('success', 'Subcategory added.');
        return redirect()->to(base_url('admin/subcategories'));
    }

    $this->session->setFlashdata('error', 'Failed to add.');
    return redirect()->back()->withInput();
}

    // ------------------ EDIT ------------------ //
    public function editSubcategory($id)
    {
        $data['metatitle'] = "Edit Subcategory";
        $data['det'] = $this->commonModel->fs('pp_subcategories', ['id' => $id]);
             $data['s3Base']  = rtrim(getenv('AWS_S3_URL'), '/');

        // categories
        $cats = $this->commonModel->allFetchd('pp_categories', ['status' => 1]);
        $catArr = [];
        foreach ($cats as $c) { $catArr[$c->id] = $c->name; }
        $data['categories'] = $catArr;

        // all subs except current one
        $subs = $this->commonModel->allFetchd('pp_subcategories');
        $subArr = [];
        foreach ($subs as $s) {
            if ($s->id != $id) {
                $subArr[$s->id] = $s->name;
            }
        }
        $data['allsubs'] = $subArr;

        return view('admin/sub-categories/edit-sub-category', array_merge($data, $this->sidebarData));
    }

    // ------------------ UPDATE ------------------ //
public function updateSubcategory()
{
    $id            = $this->request->getPost('id');
    $category_id   = $this->request->getPost('category_id');
    $postedParents = $this->request->getPost('parent_sub_id');
    $parent_sub_id = json_encode(!empty($postedParents) ? $postedParents : ["0"]);
    $name          = $this->request->getPost('name');
    $status        = $this->request->getPost('status');

    // existing record
    $det = $this->commonModel->fs('pp_subcategories', ['id' => $id]);

    if (!$det) {
        $this->session->setFlashdata('error', 'Subcategory not found.');
        return redirect()->back();
    }

    // slug
    $slug = strtolower(trim($name));
    $slug = preg_replace('/[^a-z0-9-]/', '-', $slug);
    $slug = preg_replace('/-+/', '-', $slug);
    $slug = trim($slug, '-');

    if ($this->slugExists($slug, $id)) {
        $this->session->setFlashdata('error', 'Name already exists.');
        return redirect()->back()->withInput();
    }

    $save = [
        'category_id'   => $category_id,
        'parent_sub_id' => $parent_sub_id,
        'name'          => $name,
        'slug'          => $slug,
        'status'        => $status
    ];

    // 🔥 ICON IMAGE UPDATE → S3
    $icon = $this->request->getFile('icon_image');
    if ($icon && $icon->isValid() && !$icon->hasMoved()) {

        $s3 = new \App\Libraries\S3Uploader();

        // delete old icon from S3
        if (!empty($det->icon_image)) {
            $s3->deleteByName1('uploads/subcategory-icons/' . $det->icon_image);
        }

        $newName   = $icon->getRandomName();
        $localPath = 'uploads/subcategory-icons/' . $newName;

        // move locally
        $icon->move('uploads/subcategory-icons', $newName);

        // upload to S3
        $s3->upload($localPath, 'uploads/subcategory-icons/' . $newName);

        // delete local
        unlink($localPath);

        // save filename only
        $save['icon_image'] = $newName;
    }

    if ($this->commonModel->updateData('pp_subcategories', $save, ['id' => $id])) {
        clearMenuCache();

        $this->session->setFlashdata('success', 'Subcategory updated.');
        return redirect()->to(base_url('admin/subcategories'));
    }

    $this->session->setFlashdata('error', 'Update failed.');
    return redirect()->back();
}
public function deleteSubcategory()
{
    $id = $this->request->getPost('deleteId');

    if (!$id) {
        $this->session->setFlashdata('error', 'Invalid subcategory.');
        return redirect()->back();
    }

    $db = \Config\Database::connect();

    // 🔍 Check if blogs exist
    $blogCount = $db->table('pp_blogs')
                    ->where('subcategory_id', $id)
                    ->countAllResults();

    if ($blogCount > 0) {
        $this->session->setFlashdata(
            'error',
            'You cannot delete this subcategory because blogs exist under it.'
        );
        return redirect()->to(base_url('admin/subcategories'));
    }

    // fetch subcategory (for icon)
    $det = $this->commonModel->fs('pp_subcategories', ['id' => $id]);

    // 🔥 DELETE ICON FROM S3
    if (!empty($det->icon_image)) {
        $s3 = new \App\Libraries\S3Uploader();
        $s3->deleteByName1('uploads/subcategory-icons/' . $det->icon_image);
    }

    // delete DB record
    if ($this->commonModel->deleteData('pp_subcategories', ['id' => $id])) {
        clearMenuCache();
        $this->session->setFlashdata('success', 'Subcategory deleted successfully.');
    } else {
        $this->session->setFlashdata('error', 'Delete failed.');
    }

    return redirect()->to(base_url('admin/subcategories'));
}



    // ------------------ SLUG EXISTS ------------------ //
    private function slugExists($slug, $excludeId = null)
    {
        // Dropped unique slug constraint to support exact hierarchical URL paths, e.g /month-1/week-1/health and /month-2/week-1/health
        return false;
    }
}
