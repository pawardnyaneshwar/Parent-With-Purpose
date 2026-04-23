<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\CommonModel;

class CourseLevel extends BaseController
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

        $data['metatitle'] = "All Course Levels";

        $data['alldata'] = $db->table('pp_course_levels')
            ->orderBy('created_at', 'DESC')
            ->get()
            ->getResult();

        return view('admin/course-levels/all-level', array_merge($data, $this->sidebarData));
    }

    // ------------------ ADD ------------------ //
    public function addLevel()
    {
        $data['metatitle'] = "Add Course Level";
        return view('admin/course-levels/add-level', array_merge($data, $this->sidebarData));
    }

    // ------------------ CREATE ------------------ //
    public function createLevel()
    {
        $name   = $this->request->getPost('name');
        $status = $this->request->getPost('status');

        $save = [
            'name'   => $name,
            'status' => $status
        ];

        if ($this->commonModel->insertData('pp_course_levels', $save)) {
            $this->session->setFlashdata('success', 'Course Level added successfully.');
            return redirect()->to(base_url('admin/course-levels'));
        }

        $this->session->setFlashdata('error', 'Something went wrong.');
        return redirect()->back()->withInput();
    }

    // ------------------ EDIT ------------------ //
    public function editLevel($id)
    {
        $data['metatitle'] = "Edit Course Level";
        $data['det']       = $this->commonModel->fs('pp_course_levels', ['id' => $id]);

        if (empty($data['det'])) {
            $this->session->setFlashdata('error', 'Level not found.');
            return redirect()->to(base_url('admin/course-levels'));
        }

        return view('admin/course-levels/edit-level', array_merge($data, $this->sidebarData));
    }

    // ------------------ UPDATE ------------------ //
    public function updateLevel()
    {
        $id     = $this->request->getPost('id');
        $name   = $this->request->getPost('name');
        $status = $this->request->getPost('status');

        $save = [
            'name'   => $name,
            'status' => $status
        ];

        if ($this->commonModel->updateData('pp_course_levels', $save, ['id' => $id])) {
            $this->session->setFlashdata('success', 'Course Level updated successfully.');
            return redirect()->to(base_url('admin/course-levels'));
        }

        $this->session->setFlashdata('error', 'Something went wrong.');
        return redirect()->back();
    }

    // ------------------ DELETE ------------------ //
    public function deleteLevel()
    {
        $id = $this->request->getPost('deleteId');

        if (!$id) {
            $this->session->setFlashdata('error', 'Invalid level.');
            return redirect()->back();
        }

        if ($this->commonModel->deleteData('pp_course_levels', ['id' => $id])) {
            $this->session->setFlashdata('success', 'Course Level deleted successfully.');
        } else {
            $this->session->setFlashdata('error', 'Delete failed.');
        }

        return redirect()->to(base_url('admin/course-levels'));
    }
}
