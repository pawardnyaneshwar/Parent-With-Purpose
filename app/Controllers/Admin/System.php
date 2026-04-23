<?php

namespace App\Controllers\Admin;
use App\Models\AdminModel;
use App\Models\CommonModel;
use App\Models\BookingModel;
use CodeIgniter\Files\File;
use CodeIgniter\Controller;
use App\Libraries\S3Uploader;

use CodeIgniter\I18n\Time;
use App\Controllers\BaseController;
class System extends BaseController
{
    public function __construct()
    {
        $this->session = \Config\Services::session();
        helper('general');
        $this->commonModel = new CommonModel();
        $this->loginid=session()->get('id');
        $this->sidebarData = $this->loadSidebarCounts();
    }
    public function users()
    {
        $data['metatitle']="All Users";
        $adminusers=$this->commonModel->allFetchd('pp_admin');
        $data['alldata'] = $adminusers;
        return view('admin/system/all-users', array_merge($data, $this->sidebarData));
    }
    public function addUser()
    {
        $data['metatitle']="Add User";
        return view('admin/system/add-user', array_merge($data, $this->sidebarData));
    }
    
    public function createUser()
    {
        // ✅ VALIDATION RULES
        $rules = [
            'username' => 'required',
           'email' => [
            'rules'  => 'required|valid_email|is_unique[pp_admin.email]',
            'errors' => [
                'is_unique' => 'Email already exists.'
            ]
        ],
            'password' => 'required|min_length[6]',
        ];
    
        if (!$this->validate($rules)) {
        $errors = $this->validator->getErrors();
        return redirect()
            ->back()
            ->withInput()
            ->with('error', reset($errors)); 
    }


    $save = [
        'username'        => $this->request->getVar('username'),
        'email'           => $this->request->getVar('email'),
        'password'        => md5($this->request->getVar('password')),
        'role'            => 'SuperAdmin',
        
        'linkedin'        => $this->request->getVar('linkedin'),
        'twitter'         => $this->request->getVar('twitter'),
        'facebook'        => $this->request->getVar('facebook'),
        'instagram'       => $this->request->getVar('instagram'),
        'youtube'         => $this->request->getVar('youtube'), // ✅ ADD THIS
        'whatsapp_number' => $this->request->getVar('whatsapp_number'),
        'biography'       => $this->request->getVar('biography'),
        'created'         => date('Y-m-d H:i:s'),
        'updated'         => date('Y-m-d H:i:s'),
    ];

    // Profile Image
   $img = $this->request->getFile('profile_image');
    if ($img && $img->isValid() && !$img->hasMoved()) {
    
        $s3 = new \App\Libraries\S3Uploader();
    
        $newName   = $img->getRandomName();
        $localPath = 'uploads/admin/' . $newName;
    
        $img->move('uploads/admin', $newName);
    
        // upload to S3
        $s3->upload($localPath, $localPath);
    
        // remove local file
        unlink($localPath);
    
        // store ONLY filename
        $save['profile_image'] = $newName;
    }


    $this->commonModel->insertData('pp_admin', $save);

    return redirect()->to(base_url('admin/system/users'))
        ->with('success', 'User Added Successfully');
}


public function editUser($userid)
    {
        $data['metatitle']="Add User";
        $data['userdet']=$this->commonModel->fs('pp_admin',array('id'=>$userid));
        return view('admin/system/edit-user', array_merge($data, $this->sidebarData));
    }
public function updateUser()
{
    $userid = $this->request->getVar('userid');

    // ✅ VALIDATION (email unique except current user)
    $rules = [
        'username' => 'required',
        'email' => [
            'rules'  => "required|valid_email|is_unique[pp_admin.email,id,{$userid}]",
            'errors' => [
                'is_unique' => 'Email already exists.'
            ]
        ]
    ];

    if (!$this->validate($rules)) {
        return redirect()
            ->back()
            ->withInput()
            ->with('error', reset($this->validator->getErrors())); // STRING only
    }

    // ✅ SAVE DATA
    $save = [
        'username'        => $this->request->getVar('username'),
        'email'           => $this->request->getVar('email'),
        'linkedin'        => $this->request->getVar('linkedin'),
        'twitter'         => $this->request->getVar('twitter'),
        'facebook'        => $this->request->getVar('facebook'),
        'instagram'       => $this->request->getVar('instagram'),
        'youtube'         => $this->request->getVar('youtube'), // ✅ NEW
        'whatsapp_number' => $this->request->getVar('whatsapp_number'),
        'biography'       => $this->request->getVar('biography'),
        'updated'         => date('Y-m-d H:i:s'),
    ];

    // ✅ Password update only if entered
    if ($password = $this->request->getVar('password')) {
        $save['password'] = md5($password);
    }

    // ✅ Profile Image Upload
    $img = $this->request->getFile('profile_image');
    if ($img && $img->isValid() && !$img->hasMoved()) {
    
        $s3 = new \App\Libraries\S3Uploader();
        $old = $this->commonModel->fs('pp_admin', ['id' => $userid]);
    
        // delete old image from S3
        if (!empty($old->profile_image)) {
            $s3->deleteByName('uploads/admin/' . $old->profile_image);
        }
    
        $newName   = $img->getRandomName();
        $localPath = 'uploads/admin/' . $newName;
    
        $img->move('uploads/admin', $newName);
    
        $s3->upload($localPath, $localPath);
        unlink($localPath);
    
        $save['profile_image'] = $newName;
    }


    // ✅ UPDATE
    $updated = $this->commonModel->updateData('pp_admin', $save, ['id' => $userid]);

    if ($updated) {
        return redirect()
            ->to(base_url('admin/system/users'))
            ->with('success', 'User updated successfully.');
    }

    return redirect()
        ->back()
        ->with('error', 'Something went wrong.');
}




// *****************FINANCE MANAGER*************************

public function author()
    {
        $data['metatitle']="All Authors";
        $adminusers=$this->commonModel->allFetchd('pp_authors');
        $data['alldata'] = $adminusers;
        return view('admin/system/all-authors', array_merge($data, $this->sidebarData));
    }
     public function addAuthor()
    {
        $data['metatitle']="Add Authors";
        return view('admin/system/add-author', array_merge($data, $this->sidebarData));
    }
public function createAuthor()
{
    // ✅ VALIDATION RULES
    $rules = [
    'email' => [
        'rules'  => 'required|valid_email|is_unique[pp_authors.email]',
        'errors' => [
            'is_unique' => 'Email already exists.'
        ]
    ],
    'phone' => [
        'rules'  => 'required|numeric|exact_length[10]|is_unique[pp_authors.phone]',
        'errors' => [
            'required'     => 'Phone number is required.',
            'numeric'      => 'Phone number must contain only digits.',
            'exact_length' => 'Phone number must be exactly 10 digits.',
            'is_unique'    => 'Phone number already exists.'
        ]
    ],
    'name'   => 'required',
    'status' => 'required'
];


    if (!$this->validate($rules)) {
        $errors = $this->validator->getErrors();
    
        return redirect()
            ->back()
            ->withInput()
            ->with('error', reset($errors));
    }


    // ✅ SAVE DATA
    $save = [
        'name'      => $this->request->getVar('name'),
        'email'     => $this->request->getVar('email'),
        'phone'     => $this->request->getVar('phone'),
        'status'    => $this->request->getVar('status'),
        'role'      => 'Author',
           // 🔥 IMPORTANT DEFAULTS
        'admin_approved' => 1,                     // Approved
        'approved_at'    => date('Y-m-d H:i:s'),    // Approval time
        'approved_by'    => $this->loginid ?? 0,    // Admin ID
        'linkedin'  => $this->request->getVar('linkedin'),
        'twitter'   => $this->request->getVar('twitter'),
        'facebook'  => $this->request->getVar('facebook'),
        'instagram' => $this->request->getVar('instagram'),
        'youtube'   => $this->request->getVar('youtube'),
        'biography' => $this->request->getVar('biography'),
        'created'   => date('Y-m-d H:i:s')
    ];

    // Image upload (unchanged)
    $img = $this->request->getFile('profile_image');
    if ($img && $img->isValid() && !$img->hasMoved()) {
    
        $s3 = new \App\Libraries\S3Uploader();
    
        $newName   = $img->getRandomName();
        $localPath = 'uploads/authors/' . $newName;
    
        // temp local upload
        $img->move('uploads/authors', $newName);
    
        // upload to S3
        $s3->upload($localPath, $localPath);
    
        // remove local file
        unlink($localPath);
    
        // store ONLY filename
        $save['profile_image'] = $newName;
    }


   $this->commonModel->insertData('pp_authors', $save);

/* ================= SEND DESCRIPTIVE WELCOME EMAIL ================= */

if (true) {

    /* ================= SEND AUTHOR WELCOME EMAIL ================= */
    try {

        $emailService = \Config\Services::email();

        $emailService->setFrom(
            'notifications@parentwithpurpose.in',
            'Parent with Purpose Team'
        );

        $emailService->setTo($save['email']);
        $emailService->setSubject('Welcome to Parent with Purpose – Author Access');
        $emailService->setMailType('html');

        // Variables
        $imgpath = base_url('public/front/images/logo_1.png');
        $name    = esc($save['name'] ?? 'Author');
        $loginUrl = 'https://yellow-coyote-619625.hostingersite.com/author-login';

        // Email Message
     $message = "
<!DOCTYPE html>
<html>
<head>
    <meta charset='UTF-8'>
    <title>Welcome to Parent with Purpose</title>
</head>
<body style='margin:0; padding:0; background-color:#ffffff; font-family:Arial, Helvetica, sans-serif; color:#000000;'>

<table width='100%' cellpadding='0' cellspacing='0'>
<tr>
<td align='center' style='padding:40px 20px;'>

    <!-- Logo (CENTERED) -->
    <img src='{$imgpath}'
         alt='Parent with Purpose Logo'
         style='max-width:150px; margin-bottom:30px; display:block; margin-left:auto; margin-right:auto;'>

    <!-- Email Body (LEFT ALIGNED) -->
    <table width='600' cellpadding='0' cellspacing='0' style='max-width:600px;'>
        <tr>
            <td style='font-size:18px; font-weight:bold; padding-bottom:15px; text-align:left;'>
                Dear {$name},
            </td>
        </tr>

        <tr>
            <td style='font-size:15px; line-height:1.6; padding-bottom:20px; text-align:left;'>
                Welcome to the <strong>Parent with Purpose</strong> family.
                <br><br>
                Your author account has been successfully created. You can now log in and start adding your blogs.
            </td>
        </tr>

        <tr>
            <td style='font-size:15px; line-height:1.6; padding-bottom:15px; text-align:left;'>
                To begin, please log in using the link below:
            </td>
        </tr>

        <tr>
            <td style='padding-bottom:25px; text-align:left;'>
                <a href='{$loginUrl}'
                   style='color:#1a73e8; text-decoration:none; font-weight:bold;'>
                    {$loginUrl}
                </a>
            </td>
        </tr>

        <tr>
            <td style='font-size:15px; line-height:1.6; padding-bottom:25px; text-align:left;'>
                If you need any assistance, our team is always here to support you.
            </td>
        </tr>

        <tr>
            <td style='font-size:15px; text-align:left;'>
                Warm regards,<br>
                <strong>Parent with Purpose Team</strong>
            </td>
        </tr>
    </table>

    <!-- Footer -->
    <div style='font-size:12px; color:#666666; margin-top:50px; text-align:center;'>
        This is an automated email. Please do not reply.
        <br><br>
        © 2026 Parent with Purpose. All rights reserved.
    </div>

</td>
</tr>
</table>

</body>
</html>";


        $emailService->setMessage($message);

        if (!$emailService->send()) {
            log_message(
                'error',
                'Author welcome email failed: ' .
                print_r($emailService->printDebugger(), true)
            );
        }

    } catch (\Exception $e) {
        log_message('error', 'Author welcome email exception: ' . $e->getMessage());
    }

    return redirect()->to(base_url('admin/system/authors'))
        ->with('success', 'Author added successfully.');
}
}

public function editAuthor($tableid)
{
    $data['metatitle']="Edit Authors";
    $data['det']=$this->commonModel->fs('pp_authors',array('id'=>$tableid));
    return view('admin/system/edit-author', array_merge($data, $this->sidebarData));
}
public function updateAuthor()
{
    $tableid = $this->request->getVar('tableid');

    // ✅ VALIDATION (ignore current author)
    $rules = [
        'email' => [
            'rules'  => "required|valid_email|is_unique[pp_authors.email,id,{$tableid}]",
            'errors' => [
                'is_unique' => 'Email already exists.'
            ]
        ],
         'phone' => [
        'rules'  => "required|numeric|exact_length[10]|is_unique[pp_authors.phone,id,{$tableid}]",
        'errors' => [
            'required'     => 'Phone number is required.',
            'numeric'      => 'Phone number must contain only digits.',
            'exact_length' => 'Phone number must be exactly 10 digits.',
            'is_unique'    => 'Phone number already exists.'
        ]
    ],
        'name'   => 'required',
        'status' => 'required'
    ];

    if (!$this->validate($rules)) {
        $errors = $this->validator->getErrors(); // ✅ store in variable
    
        return redirect()
            ->back()
            ->withInput()
            ->with('error', reset($errors)); // ✅ now valid
    }


    // Old data (for image delete)
    $oldData = $this->commonModel->fs('pp_authors', ['id' => $tableid]);

    // SAVE
    $save = [
        'name'      => $this->request->getVar('name'),
        'email'     => $this->request->getVar('email'),
        'phone'     => $this->request->getVar('phone'),
        'status'    => $this->request->getVar('status'),
        'linkedin'  => $this->request->getVar('linkedin'),
        'twitter'   => $this->request->getVar('twitter'),
        'facebook'  => $this->request->getVar('facebook'),
        'instagram' => $this->request->getVar('instagram'),
        'youtube'   => $this->request->getVar('youtube'),
        'biography' => $this->request->getVar('biography'),
        'updated'   => date('Y-m-d H:i:s')
    ];

    // Image upload
    $img = $this->request->getFile('profile_image');
    if ($img && $img->isValid() && !$img->hasMoved()) {
    
        $s3 = new \App\Libraries\S3Uploader();
    
        // delete old image from S3
        if (!empty($oldData->profile_image)) {
            $s3->deleteByName('uploads/authors/' . $oldData->profile_image);
        }
    
        $newName   = $img->getRandomName();
        $localPath = 'uploads/authors/' . $newName;
    
        // temp local upload
        $img->move('uploads/authors', $newName);
    
        // upload to S3
        $s3->upload($localPath, $localPath);
    
        // remove local file
        unlink($localPath);
    
        // store ONLY filename
        $save['profile_image'] = $newName;
    }


    $this->commonModel->updateData('pp_authors', $save, ['id' => $tableid]);

    return redirect()->to(base_url('admin/system/authors'))
        ->with('success', 'Author updated successfully.');
}



// **********End***************
}