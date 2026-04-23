<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\CommonModel;

class CourseLanguage extends BaseController
{
    public function __construct()
    {
        $this->session = \Config\Services::session();
        $this->commonModel = new CommonModel();
        $this->sidebarData = $this->loadSidebarCounts();
    }

    // ------------------ LIST ------------------ //
    public function index()
    {
        $db = \Config\Database::connect();

        $data['metatitle'] = "All Course Languages";

        $data['alldata'] = $db->table('pp_course_languages')
            ->orderBy('created_at', 'DESC')
            ->get()
            ->getResult();

        return view('admin/course-languages/all-language', array_merge($data, $this->sidebarData));
    }

    // ------------------ ADD ------------------ //
    public function addLanguage()
    {
        $data['metatitle'] = "Add Course Language";
        return view('admin/course-languages/add-language', array_merge($data, $this->sidebarData));
    }

    // ------------------ CREATE ------------------ //
    public function createLanguage()
    {
        $name   = $this->request->getPost('name');
        $status = $this->request->getPost('status');

        $save = [
            'name'   => $name,
            'status' => $status
        ];

        if ($this->commonModel->insertData('pp_course_languages', $save)) {
            $this->session->setFlashdata('success', 'Course Language added successfully.');
            return redirect()->to(base_url('admin/course-languages'));
        }

        $this->session->setFlashdata('error', 'Something went wrong.');
        return redirect()->back()->withInput();
    }

    // ------------------ EDIT ------------------ //
    public function editLanguage($id)
    {
        $data['metatitle'] = "Edit Course Language";
        $data['det']       = $this->commonModel->fs('pp_course_languages', ['id' => $id]);

        if (empty($data['det'])) {
            $this->session->setFlashdata('error', 'Language not found.');
            return redirect()->to(base_url('admin/course-languages'));
        }

        return view('admin/course-languages/edit-language', array_merge($data, $this->sidebarData));
    }

    // ------------------ UPDATE ------------------ //
    public function updateLanguage()
    {
        $id     = $this->request->getPost('id');
        $name   = $this->request->getPost('name');
        $status = $this->request->getPost('status');

        $save = [
            'name'   => $name,
            'status' => $status
        ];

        if ($this->commonModel->updateData('pp_course_languages', $save, ['id' => $id])) {
            $this->session->setFlashdata('success', 'Course Language updated successfully.');
            return redirect()->to(base_url('admin/course-languages'));
        }

        $this->session->setFlashdata('error', 'Something went wrong.');
        return redirect()->back();
    }

    // ------------------ DELETE ------------------ //
    public function deleteLanguage()
    {
        $id = $this->request->getPost('deleteId');

        if (!$id) {
            $this->session->setFlashdata('error', 'Invalid language.');
            return redirect()->back();
        }

        if ($this->commonModel->deleteData('pp_course_languages', ['id' => $id])) {
            $this->session->setFlashdata('success', 'Course Language deleted successfully.');
        } else {
            $this->session->setFlashdata('error', 'Delete failed.');
        }

        return redirect()->to(base_url('admin/course-languages'));
    }
}
