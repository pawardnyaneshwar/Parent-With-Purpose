<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\CommonModel;

class KidsNames extends BaseController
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
        $data['metatitle'] = "All Kids Names";

        $data['alldata'] = $this->commonModel
            ->allFetchd('kids_names');

        return view(
            'admin/kids-names/all-names',
            array_merge($data, $this->sidebarData)
        );
    }

    /* ===================== ADD ===================== */
    public function addName()
    {
        $data['metatitle'] = "Add Kids Name";

        return view(
            'admin/kids-names/add-name',
            array_merge($data, $this->sidebarData)
        );
    }

    /* ===================== CREATE ===================== */
    public function createName()
    {
        $name    = trim($this->request->getPost('name'));
        $gender  = $this->request->getPost('gender');
        $origin  = trim($this->request->getPost('origin'));
        $meaning = trim($this->request->getPost('meaning'));
        $status  = $this->request->getPost('status');

        if ($this->nameExists($name)) {
            $this->session->setFlashdata('error', 'Name already exists.');
            return redirect()->back()->withInput();
        }

        $save = [
            'name'       => $name,
            'gender'     => $gender,
            'origin'     => $origin,
            'meaning'    => $meaning,
            'status'     => $status,
            'created_at' => date('Y-m-d H:i:s'),
        ];

        if ($this->commonModel->insertData('kids_names', $save)) {
            $this->session->setFlashdata('success', 'Name added successfully.');
            return redirect()->to(base_url('admin/kids-names'));
        }

        $this->session->setFlashdata('error', 'Something went wrong.');
        return redirect()->back()->withInput();
    }

    /* ===================== EDIT ===================== */
    public function editName($id)
    {
        $data['metatitle'] = "Update Kids Name";
        $data['det'] = $this->commonModel->fs(
            'kids_names',
            ['id' => $id]
        );

        if (!$data['det']) {
            $this->session->setFlashdata('error', 'Name not found.');
            return redirect()->to(base_url('admin/kids-names'));
        }

        return view(
            'admin/kids-names/edit-name',
            array_merge($data, $this->sidebarData)
        );
    }

    /* ===================== UPDATE ===================== */
    public function updateName()
    {
        $id      = $this->request->getPost('id');
        $name    = trim($this->request->getPost('name'));
        $gender  = $this->request->getPost('gender');
        $origin  = trim($this->request->getPost('origin'));
        $meaning = trim($this->request->getPost('meaning'));
        $status  = $this->request->getPost('status');

        if ($this->nameExists($name, $id)) {
            $this->session->setFlashdata('error', 'Name already exists.');
            return redirect()->back()->withInput();
        }

        $save = [
            'name'       => $name,
            'gender'     => $gender,
            'origin'     => $origin,
            'meaning'    => $meaning,
            'status'     => $status,
            'updated_at' => date('Y-m-d H:i:s'),
        ];

        if ($this->commonModel->updateData(
            'kids_names',
            $save,
            ['id' => $id]
        )) {
            $this->session->setFlashdata('success', 'Name updated successfully.');
            return redirect()->to(base_url('admin/kids-names'));
        }

        $this->session->setFlashdata('error', 'Update failed.');
        return redirect()->back();
    }

    /* ===================== DELETE ===================== */
    public function deleteName()
    {
        $id = $this->request->getPost('deleteId');

        if (!$id) {
            $this->session->setFlashdata('error', 'Invalid ID.');
            return redirect()->back();
        }

        if ($this->commonModel->deleteData(
            'kids_names',
            ['id' => $id]
        )) {
            $this->session->setFlashdata('success', 'Name deleted successfully.');
        } else {
            $this->session->setFlashdata('error', 'Delete failed.');
        }

        return redirect()->to(base_url('admin/kids-names'));
    }

    /* ===================== CHECK UNIQUE ===================== */
    private function nameExists($name, $excludeId = null)
    {
        $db = \Config\Database::connect();
        $builder = $db->table('kids_names')
                      ->where('name', $name);

        if ($excludeId) {
            $builder->where('id !=', $excludeId);
        }

        return $builder->countAllResults() > 0;
    }
}
