<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\CommonModel;

class ProductCategory extends BaseController
{
    protected $commonModel;
    protected $session;
    protected $sidebarData;

    public function __construct()
    {
        $this->session      = \Config\Services::session();
        helper('general');
        $this->commonModel  = new CommonModel();
        $this->sidebarData  = $this->loadSidebarCounts();
    }

    /* ===================== LIST ===================== */
    public function index()
    {
        $data['metatitle'] = "All Categories";

        $data['alldata'] = $this->commonModel
            ->allFetchd('product_categories');

        return view(
            'admin/product-category/all-category',
            array_merge($data, $this->sidebarData)
        );
    }

    /* ===================== ADD ===================== */
    public function addCategory()
    {
        $data['metatitle'] = "Add Category";

        return view(
            'admin/product-category/add-category',
            array_merge($data, $this->sidebarData)
        );
    }

    /* ===================== CREATE ===================== */
    public function createCategory()
    {
        $name   = trim($this->request->getPost('name'));
        $status = $this->request->getPost('status');

        if ($this->categoryExists($name)) {
            $this->session->setFlashdata('error', 'Category already exists.');
            return redirect()->back()->withInput();
        }

        $save = [
            'name'   => $name,
            'status' => $status,
        ];

        if ($this->commonModel->insertData('product_categories', $save)) {
            $this->session->setFlashdata('success', 'Category added successfully.');
            return redirect()->to(base_url('admin/product-categories'));
        }

        $this->session->setFlashdata('error', 'Something went wrong.');
        return redirect()->back()->withInput();
    }

    /* ===================== EDIT ===================== */
    public function editCategory($id)
    {
        $data['metatitle'] = "Update Category";
        $data['det'] = $this->commonModel->fs(
            'product_categories',
            ['id' => $id]
        );

        if (!$data['det']) {
            $this->session->setFlashdata('error', 'Category not found.');
            return redirect()->to(base_url('admin/product-categories'));
        }

        return view(
            'admin/product-category/edit-category',
            array_merge($data, $this->sidebarData)
        );
    }

    /* ===================== UPDATE ===================== */
    public function updateCategory()
    {
        $id     = $this->request->getPost('id');
        $name   = trim($this->request->getPost('name'));
        $status = $this->request->getPost('status');

        if ($this->categoryExists($name, $id)) {
            $this->session->setFlashdata('error', 'Category already exists.');
            return redirect()->back()->withInput();
        }

        $save = [
            'name'   => $name,
            'status' => $status,
        ];

        if ($this->commonModel->updateData(
            'product_categories',
            $save,
            ['id' => $id]
        )) {
            $this->session->setFlashdata('success', 'Category updated successfully.');
            return redirect()->to(base_url('admin/product-categories'));
        }

        $this->session->setFlashdata('error', 'Update failed.');
        return redirect()->back();
    }

    /* ===================== DELETE ===================== */
    public function deleteCategory()
    {
        $id = $this->request->getPost('deleteId');

        if (!$id) {
            $this->session->setFlashdata('error', 'Invalid category.');
            return redirect()->back();
        }

        if ($this->commonModel->deleteData(
            'product_categories',
            ['id' => $id]
        )) {
            $this->session->setFlashdata('success', 'Category deleted successfully.');
        } else {
            $this->session->setFlashdata('error', 'Delete failed.');
        }

        return redirect()->to(base_url('admin/product-categories'));
    }

    /* ===================== CHECK UNIQUE ===================== */
    private function categoryExists($name, $excludeId = null)
    {
        $db = \Config\Database::connect();
        $builder = $db->table('product_categories')
                      ->where('name', $name);

        if ($excludeId) {
            $builder->where('id !=', $excludeId);
        }

        return $builder->countAllResults() > 0;
    }
}
