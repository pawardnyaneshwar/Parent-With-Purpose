<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\CommonModel;

class FeaturedQuestions extends BaseController
{
    protected $session;
    protected $commonModel;
    protected $sidebarData;
    protected $loginid;

    public function __construct()
    {
        $this->session = \Config\Services::session();
        helper('general');
        $this->commonModel = new CommonModel();
        $this->sidebarData = $this->loadSidebarCounts();
        $this->loginid = session()->get('id');
    }

    public function index()
    {
        $data['metatitle'] = "All Featured Questions";
        $data['alldata'] = $this->commonModel->allFetchd('pp_featured_questions');

        return view('admin/featured-questions/all-featured-questions', array_merge($data, $this->sidebarData));
    }

    public function add()
    {
        $data['metatitle'] = "Add Featured Question";
        return view('admin/featured-questions/add-featured-question', array_merge($data, $this->sidebarData));
    }

    public function create()
    {
        $question = $this->request->getPost('question');
        $answer   = $this->request->getPost('answer');
        $status   = $this->request->getPost('status');

        $save = [
            'question' => $question,
            'answer'   => $answer,
            'status'   => $status
        ];

        if ($this->commonModel->insertData('pp_featured_questions', $save)) {
            $this->session->setFlashdata('success', 'Featured Question added successfully.');
            return redirect()->to(base_url('admin/featured-questions'));
        }

        $this->session->setFlashdata('error', 'Something went wrong.');
        return redirect()->back()->withInput();
    }

    public function edit($id)
    {
        $data['metatitle'] = "Edit Featured Question";
        $data['det']       = $this->commonModel->fs('pp_featured_questions', ['id' => $id]);

        return view('admin/featured-questions/edit-featured-question', array_merge($data, $this->sidebarData));
    }

    public function update()
    {
        $id       = $this->request->getPost('id');
        $question = $this->request->getPost('question');
        $answer   = $this->request->getPost('answer');
        $status   = $this->request->getPost('status');

        $save = [
            'question' => $question,
            'answer'   => $answer,
            'status'   => $status
        ];

        if ($this->commonModel->updateData('pp_featured_questions', $save, ['id' => $id])) {
            $this->session->setFlashdata('success', 'Featured Question updated successfully.');
            return redirect()->to(base_url('admin/featured-questions'));
        }

        $this->session->setFlashdata('error', 'Something went wrong.');
        return redirect()->back();
    }

    public function delete()
    {
        $id = $this->request->getPost('deleteId');

        if ($this->commonModel->deleteData('pp_featured_questions', ['id' => $id])) {
            $this->session->setFlashdata('success', 'Featured Question deleted successfully.');
        } else {
            $this->session->setFlashdata('error', 'Delete failed.');
        }

        return redirect()->to(base_url('admin/featured-questions'));
    }
}
