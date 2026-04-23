<?php

namespace App\Controllers\Admin;
use App\Models\CommonModel;
use App\Controllers\BaseController;

class Menus extends BaseController
{
    public function __construct()
    {
        $this->session = \Config\Services::session();
        helper('general');
        $this->commonModel = new CommonModel();
        $this->loginid = session()->get('id');
            $this->sidebarData = $this->loadSidebarCounts();

    }

    // ----------------------- LIST ----------------------- //
    public function menus()
    {
        $data['metatitle'] = "All Menus";
        $data['alldata']   = $this->commonModel->allFetchd('pp_menus');
        return view('admin/menus/all-menu', array_merge($data, $this->sidebarData));
    }

    // ----------------------- ADD ----------------------- //
    public function addMenu()
    {
        $data['metatitle'] = "Add Menu";
        return view('admin/menus/add-menu', array_merge($data, $this->sidebarData));
    }

    // ----------------------- CREATE ----------------------- //
    public function createMenu()
    {
        $menu_name = $this->request->getVar('menu_name');
        $slug      = $this->request->getVar('slug');
        $status    = $this->request->getVar('status');

        // Ensure slug created if empty
        if (empty($slug)) {
            $slug = strtolower(trim($menu_name));
            $slug = preg_replace('/[^a-z0-9-]/', '-', $slug);
            $slug = preg_replace('/-+/', '-', $slug);
            $slug = trim($slug, '-');
        }

        // Check duplicate slug
        if ($this->slugExists($slug)) {
            $this->session->setFlashdata('error', 'Slug already exists.');
            return redirect()->back()->withInput();
        }

        $save = [
            'menu_name' => $menu_name,
            'parent_id' => 0,   // Always main menu
            'slug'      => $slug,
            'status'    => $status
        ];

        if ($this->commonModel->insertData('pp_menus', $save)) {
            cache()->delete('main_menu');
            $this->session->setFlashdata('success', 'Menu Added Successfully.');
            return redirect()->to(base_url('admin/menus'));
        }

        $this->session->setFlashdata('error', 'Something went wrong.');
        return redirect()->back();
    }

    // ----------------------- EDIT ----------------------- //
    public function editMenu($id)
    {
        $data['metatitle'] = "Edit Menu";
        $data['det'] = $this->commonModel->fs('pp_menus', ['id' => $id]);
        return view('admin/menus/edit-menu', array_merge($data, $this->sidebarData));
    }

    // ----------------------- UPDATE ----------------------- //
    public function updateMenu()
    {
        $id        = $this->request->getVar('menuid');
        $menu_name = $this->request->getVar('menu_name');
        $slug      = $this->request->getVar('slug');
        $status    = $this->request->getVar('status');

        // Regenerate slug if empty
        if (empty($slug)) {
            $slug = strtolower(trim($menu_name));
            $slug = preg_replace('/[^a-z0-9-]/', '-', $slug);
            $slug = preg_replace('/-+/', '-', $slug);
            $slug = trim($slug, '-');
        }

        // Duplicate slug check (ignore current ID)
        if ($this->slugExists($slug, $id)) {
            $this->session->setFlashdata('error', 'Slug already exists.');
            return redirect()->back()->withInput();
        }

        $save = [
            'menu_name' => $menu_name,
            'parent_id' => 0,   // Always main menu
            'slug'      => $slug,
            'status'    => $status
        ];

        if ($this->commonModel->updateData('pp_menus', $save, ['id' => $id])) {
            cache()->delete('main_menu');
            $this->session->setFlashdata('success', 'Menu Updated Successfully.');
            return redirect()->to(base_url('admin/menus'));
        }

        $this->session->setFlashdata('error', 'Something went wrong.');
        return redirect()->back();
    }

    // ----------------------- SLUG CHECK ----------------------- //
    private function slugExists($slug, $excludeId = null)
    {
        $db = \Config\Database::connect();
        $builder = $db->table('pp_menus');

        $builder->where('slug', $slug);

        if ($excludeId) {
            $builder->where('id !=', $excludeId);
        }

        return $builder->countAllResults() > 0;
    }
}
