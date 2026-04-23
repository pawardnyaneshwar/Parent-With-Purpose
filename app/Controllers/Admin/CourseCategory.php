<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\CommonModel;

class CourseCategory extends BaseController
{
    public function __construct()
    {
        $this->session = \Config\Services::session();
        helper('slug');
        $this->commonModel = new CommonModel();
        $this->sidebarData = $this->loadSidebarCounts();
        $this->loginid = session()->get('id');
    }

    // ------------------ LIST ------------------ //
    public function index()
    {
        $db = \Config\Database::connect();

        $data['metatitle'] = "All Course Categories";

        $data['alldata'] = $db->table('pp_course_categories')
            ->orderBy('created_at', 'DESC')
            ->get()
            ->getResult();

        return view('admin/course-categories/all-category', array_merge($data, $this->sidebarData));
    }

    // ------------------ ADD ------------------ //
    public function addCategory()
    {
        $data['metatitle'] = "Add Course Category";
        return view('admin/course-categories/add-category', array_merge($data, $this->sidebarData));
    }

    // ------------------ CREATE ------------------ //
    public function createCategory()
    {
        $name   = $this->request->getPost('name');
        $status = $this->request->getPost('status');
        $slug   = $this->request->getPost('slug');

        // Sanitize slug
        $slug = strtolower(trim($slug));
        $slug = preg_replace('/[^a-z0-9-]/', '-', $slug);
        $slug = preg_replace('/-+/', '-', $slug);
        $slug = trim($slug, '-');

        if (empty($slug)) {
            $slug = strtolower(trim($name));
            $slug = preg_replace('/[^a-z0-9-]/', '-', $slug);
            $slug = preg_replace('/-+/', '-', $slug);
            $slug = trim($slug, '-');
        }

        // Unique slug check
        if ($this->slugExists($slug)) {
            $this->session->setFlashdata('error', 'This course category already exists.');
            return redirect()->back()->withInput();
        }

        $save = [
            'name'   => $name,
            'slug'   => $slug,
            'status' => $status
        ];

        if ($this->commonModel->insertData('pp_course_categories', $save)) {
            $this->session->setFlashdata('success', 'Course Category added successfully.');
            return redirect()->to(base_url('admin/course-categories'));
        }

        $this->session->setFlashdata('error', 'Something went wrong.');
        return redirect()->back()->withInput();
    }

    // ------------------ EDIT ------------------ //
    public function editCategory($id)
    {
        $data['metatitle'] = "Edit Course Category";
        $data['det']       = $this->commonModel->fs('pp_course_categories', ['id' => $id]);

        if (empty($data['det'])) {
            $this->session->setFlashdata('error', 'Category not found.');
            return redirect()->to(base_url('admin/course-categories'));
        }

        return view('admin/course-categories/edit-category', array_merge($data, $this->sidebarData));
    }

    // ------------------ UPDATE ------------------ //
    public function updateCategory()
    {
        $id     = $this->request->getPost('id');
        $name   = $this->request->getPost('name');
        $status = $this->request->getPost('status');
        $slug   = $this->request->getPost('slug');

        // Sanitize slug
        $slug = strtolower(trim($slug));
        $slug = preg_replace('/[^a-z0-9-]/', '-', $slug);
        $slug = preg_replace('/-+/', '-', $slug);
        $slug = trim($slug, '-');

        if (empty($slug)) {
            $slug = strtolower(trim($name));
            $slug = preg_replace('/[^a-z0-9-]/', '-', $slug);
            $slug = preg_replace('/-+/', '-', $slug);
            $slug = trim($slug, '-');
        }

        // Unique slug check except current ID
        if ($this->slugExists($slug, $id)) {
            $this->session->setFlashdata('error', 'Course Category already exists.');
            return redirect()->back()->withInput();
        }

        $save = [
            'name'   => $name,
            'slug'   => $slug,
            'status' => $status
        ];

        if ($this->commonModel->updateData('pp_course_categories', $save, ['id' => $id])) {
            $this->session->setFlashdata('success', 'Course Category updated successfully.');
            return redirect()->to(base_url('admin/course-categories'));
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

        // ✅ Safe to delete (could add checks for existing courses later)
        if ($this->commonModel->deleteData('pp_course_categories', ['id' => $id])) {
            $this->session->setFlashdata('success', 'Course Category deleted successfully.');
        } else {
            $this->session->setFlashdata('error', 'Delete failed.');
        }

        return redirect()->to(base_url('admin/course-categories'));
    }

    // ------------------ SLUG CHECK ------------------ //
    private function slugExists($slug, $excludeId = null)
    {
        $db = \Config\Database::connect();
        $builder = $db->table('pp_course_categories');
        $builder->where('slug', $slug);

        if ($excludeId) {
            $builder->where('id !=', $excludeId);
        }

        return $builder->countAllResults() > 0;
    }
}
