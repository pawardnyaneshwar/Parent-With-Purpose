<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\CommonModel;
use App\Libraries\S3Uploader;

class Instructor extends BaseController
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

        $data['metatitle'] = "All Instructors";

        $data['alldata'] = $db->table('pp_course_instructors')
            ->orderBy('created_at', 'DESC')
            ->get()
            ->getResult();

        return view('admin/instructors/all-instructor', array_merge($data, $this->sidebarData));
    }

    // ------------------ ADD ------------------ //
    public function addInstructor()
    {
        $data['metatitle'] = "Add Instructor";
        return view('admin/instructors/add-instructor', array_merge($data, $this->sidebarData));
    }

    // ------------------ CREATE ------------------ //
    public function createInstructor()
    {
        $name           = $this->request->getPost('name');
        $email          = $this->request->getPost('email');
        $contact_number = $this->request->getPost('contact_number');
        $designation    = $this->request->getPost('designation');
        $address        = $this->request->getPost('address');
        $bio            = $this->request->getPost('bio');
        $status         = $this->request->getPost('status');

        $mediaFile = null;
        if ($file = $this->request->getFile('image')) {
            if ($file->isValid() && !$file->hasMoved()) {
                $s3        = new S3Uploader();
                $newName   = $file->getRandomName();
                $localPath = 'uploads/instructors/' . $newName;

                // Ensure directory exists
                if (!is_dir('uploads/instructors')) {
                    mkdir('uploads/instructors', 0777, true);
                }

                $file->move('uploads/instructors', $newName);
                $s3->upload($localPath, $localPath);
                unlink($localPath);
                $mediaFile = $newName;
            }
        }

        $save = [
            'name'           => $name,
            'email'          => $email,
            'contact_number' => $contact_number,
            'designation'    => $designation,
            'address'        => $address,
            'bio'            => $bio,
            'image'          => $mediaFile,
            'status'         => $status
        ];

        if ($this->commonModel->insertData('pp_course_instructors', $save)) {
            $this->session->setFlashdata('success', 'Instructor added successfully.');
            return redirect()->to(base_url('admin/instructors'));
        }

        $this->session->setFlashdata('error', 'Something went wrong.');
        return redirect()->back()->withInput();
    }

    // ------------------ EDIT ------------------ //
    public function editInstructor($id)
    {
        $data['metatitle'] = "Edit Instructor";
        $data['det']       = $this->commonModel->fs('pp_course_instructors', ['id' => $id]);

        if (empty($data['det'])) {
            $this->session->setFlashdata('error', 'Instructor not found.');
            return redirect()->to(base_url('admin/instructors'));
        }

        return view('admin/instructors/edit-instructor', array_merge($data, $this->sidebarData));
    }

    // ------------------ UPDATE ------------------ //
    public function updateInstructor()
    {
        $id             = $this->request->getPost('id');
        $name           = $this->request->getPost('name');
        $email          = $this->request->getPost('email');
        $contact_number = $this->request->getPost('contact_number');
        $designation    = $this->request->getPost('designation');
        $address        = $this->request->getPost('address');
        $bio            = $this->request->getPost('bio');
        $status         = $this->request->getPost('status');

        $old = $this->commonModel->fs('pp_course_instructors', ['id' => $id]);
        $mediaFile = $old->image;

        if ($file = $this->request->getFile('image')) {
            if ($file->isValid() && !$file->hasMoved()) {
                $s3 = new S3Uploader();

                // Delete old from S3
                if (!empty($mediaFile)) {
                    $s3->deleteByName('uploads/instructors/' . $mediaFile);
                }

                $newName   = $file->getRandomName();
                $localPath = 'uploads/instructors/' . $newName;

                if (!is_dir('uploads/instructors')) {
                    mkdir('uploads/instructors', 0777, true);
                }

                $file->move('uploads/instructors', $newName);
                $s3->upload($localPath, $localPath);
                unlink($localPath);
                $mediaFile = $newName;
            }
        }

        $save = [
            'name'           => $name,
            'email'          => $email,
            'contact_number' => $contact_number,
            'designation'    => $designation,
            'address'        => $address,
            'bio'            => $bio,
            'image'          => $mediaFile,
            'status'         => $status
        ];

        if ($this->commonModel->updateData('pp_course_instructors', $save, ['id' => $id])) {
            $this->session->setFlashdata('success', 'Instructor updated successfully.');
            return redirect()->to(base_url('admin/instructors'));
        }

        $this->session->setFlashdata('error', 'Something went wrong.');
        return redirect()->back();
    }

    // ------------------ DELETE ------------------ //
    public function deleteInstructor()
    {
        $id = $this->request->getPost('deleteId');

        if (!$id) {
            $this->session->setFlashdata('error', 'Invalid instructor.');
            return redirect()->back();
        }

        $old = $this->commonModel->fs('pp_course_instructors', ['id' => $id]);
        if ($this->commonModel->deleteData('pp_course_instructors', ['id' => $id])) {
            if (!empty($old->image)) {
                $s3 = new S3Uploader();
                $s3->deleteByName('uploads/instructors/' . $old->image);
            }
            $this->session->setFlashdata('success', 'Instructor deleted successfully.');
        } else {
            $this->session->setFlashdata('error', 'Delete failed.');
        }

        return redirect()->to(base_url('admin/instructors'));
    }
}
