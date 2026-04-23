<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\CommonModel;
use App\Libraries\S3Uploader;

class Health_Tips extends BaseController
{
    public function __construct()
    {
        $this->session = \Config\Services::session();
        helper(['general', 'form']);
        $this->commonModel = new CommonModel();
        $this->sidebarData = $this->loadSidebarCounts();

        $this->loginid = session()->get('id');
    }

    // ------------------ LIST ------------------ //
    public function index()
    {
        $data['metatitle'] = "All Health Tips";
        $data['alldata'] = $this->commonModel->allFetchd('pp_health_tips');

        return view('admin/health_tips/all', array_merge($data, $this->sidebarData));
    }

    // ------------------ ADD ------------------ //
    public function addHealthTip()
    {
        $data['metatitle'] = "Add Health Tip";
        return view('admin/health_tips/add', array_merge($data, $this->sidebarData));
    }

    // ------------------ CREATE ------------------ //
    public function createHealthTip()
    {
        $name   = $this->request->getPost('name');
        $status = $this->request->getPost('status');

        if (!$name) {
            $this->session->setFlashdata('error', 'Health Tip name is required.');
            return redirect()->back()->withInput();
        }

        // ------------------ Upload Image ------------------ //
        $img = $this->request->getFile('image');
        $imageName = null;
        
        if ($img && $img->isValid() && !$img->hasMoved()) {
        
            $s3 = new S3Uploader();
        
            $imageName = $img->getRandomName();
            $localPath = 'uploads/health/' . $imageName;
        
            // temp local upload
            $img->move('uploads/health', $imageName);
        
            // upload to S3
            $s3->upload($localPath, $localPath);
        
            // remove local file
            unlink($localPath);
        
        } else {
            $this->session->setFlashdata('error', 'Image is required.');
            return redirect()->back()->withInput();
        }


        $save = [
            'name'       => $name,
            'image'      => $imageName,
            'status'     => $status,
            'created_at' => date('Y-m-d H:i:s')
        ];

        if ($this->commonModel->insertData('pp_health_tips', $save)) {
            $this->session->setFlashdata('success', 'Health Tip added successfully.');
            return redirect()->to(base_url('admin/health-tips'));
        }

        $this->session->setFlashdata('error', 'Failed to add.');
        return redirect()->back()->withInput();
    }

    // ------------------ EDIT ------------------ //
    public function editHealthTip($id)
    {
        $data['metatitle'] = "Edit Health Tip";
        $data['det'] = $this->commonModel->fs('pp_health_tips', ['id' => $id]);

        if (!$data['det']) {
            $this->session->setFlashdata('error', 'Invalid record.');
            return redirect()->to(base_url('admin/health-tips'));
        }

        return view('admin/health_tips/edit', array_merge($data, $this->sidebarData));
    }

    // ------------------ UPDATE ------------------ //
    public function updateHealthTip()
    {
        $id     = $this->request->getPost('id');
        $name   = $this->request->getPost('name');
        $status = $this->request->getPost('status');

        $old = $this->commonModel->fs('pp_health_tips', ['id' => $id]);

        if (!$old) {
            $this->session->setFlashdata('error', 'Health Tip not found.');
            return redirect()->to(base_url('admin/health-tips'));
        }

        // ------------------ Upload Updated Image ------------------ //
        $img = $this->request->getFile('image');
        $imageName = $old->image;
        
        if ($img && $img->isValid() && !$img->hasMoved()) {
        
            $s3 = new S3Uploader();
        
            // delete old from S3
            if (!empty($old->image)) {
                $s3->deleteByName($old->image);
            }
        
            $newName   = $img->getRandomName();
            $localPath = 'uploads/health/' . $newName;
        
            // temp local upload
            $img->move('uploads/health', $newName);
        
            // upload to S3
            $s3->upload($localPath, $localPath);
        
            // cleanup
            unlink($localPath);
        
            $imageName = $newName;
        }


        $save = [
            'name'       => $name,
            'image'      => $imageName,
            'status'     => $status,
            'updated_at' => date('Y-m-d H:i:s')
        ];

        if ($this->commonModel->updateData('pp_health_tips', $save, ['id' => $id])) {
            $this->session->setFlashdata('success', 'Health Tip updated successfully.');
            return redirect()->to(base_url('admin/health-tips'));
        }

        $this->session->setFlashdata('error', 'Update failed.');
        return redirect()->back();
    }

    // ------------------ DELETE ------------------ //
    public function deleteHealthTip()
    {
        $id = $this->request->getPost('deleteId');

        $old = $this->commonModel->fs('pp_health_tips', ['id' => $id]);

        if (!$old) {
            $this->session->setFlashdata('error', 'Record not found.');
            return redirect()->to(base_url('admin/health-tips'));
        }

        // delete image
        if (!empty($old->image) && file_exists('uploads/health/' . $old->image)) {
            unlink('uploads/health/' . $old->image);
        }

        if ($this->commonModel->deleteData('pp_health_tips', ['id' => $id])) {
            $this->session->setFlashdata('success', 'Health Tip deleted.');
        } else {
            $this->session->setFlashdata('error', 'Delete failed.');
        }

        return redirect()->to(base_url('admin/health-tips'));
    }
}
