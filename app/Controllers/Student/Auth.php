<?php

namespace App\Controllers\Student;

use App\Controllers\BaseController;
use App\Models\CommonModel;

class Auth extends BaseController
{
    protected $commonModel;

    public function __construct()
    {
        helper(['form', 'general']);
        $this->commonModel = new CommonModel();
        
        $footerBlogs = $this->loadFooterBlogs();
        $this->footerBooksRecco = $footerBlogs['footerBooksRecco'];
        $this->footerMealPlans  = $footerBlogs['footerMealPlans'];
    }

    public function login()
    {
        if (session()->get('isStudentLoggedIn')) {
            return redirect()->to(base_url());
        }

        $data = [
            'meta_title'       => 'Student Login | Parent Purpose',
            'meta_description' => 'Log in to your Parent Purpose student account.',
            'menus'            => $this->loadMenu(),
            'footerBooksRecco' => $this->footerBooksRecco,
            'footerMealPlans'  => $this->footerMealPlans,
        ];

        return view('student/auth/login', $data);
    }

    public function register()
    {
        if (session()->get('isStudentLoggedIn')) {
            return redirect()->to(base_url());
        }

        $data = [
            'meta_title'       => 'Student Register | Parent Purpose',
            'meta_description' => 'Create your Parent Purpose student account.',
            'menus'            => $this->loadMenu(),
            'footerBooksRecco' => $this->footerBooksRecco,
            'footerMealPlans'  => $this->footerMealPlans,
        ];

        return view('student/auth/register', $data);
    }

    public function registerSave()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(403);
        }

        $rules = [
            'name'     => 'required|min_length[3]',
            'email'    => 'required|valid_email|is_unique[pp_users.email]',
            'phone'    => 'required|min_length[10]|is_unique[pp_users.phone]',
            'password' => 'required|min_length[6]',
        ];

        if (!$this->validate($rules)) {
            return $this->response->setJSON([
                'status' => 0,
                'msg'    => implode('<br>', $this->validator->getErrors())
            ]);
        }

        $save = [
            'name'     => trim($this->request->getPost('name')),
            'email'    => trim($this->request->getPost('email')),
            'phone'    => trim($this->request->getPost('phone')),
            'password' => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
            'status'   => 1,
            'created_at' => date('Y-m-d H:i:s'),
        ];

        $insertId = $this->commonModel->insertData('pp_users', $save);

        if (!$insertId) {
            return $this->response->setJSON(['status' => 0, 'msg' => 'Registration failed.']);
        }

        return $this->response->setJSON([
            'status' => 1,
            'msg'    => 'Registration successful! You can now log in.'
        ]);
    }

    public function loginSave()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(403);
        }

        $email    = trim($this->request->getPost('email'));
        $password = $this->request->getPost('password');

        $user = $this->commonModel->fs('pp_users', ['email' => $email]);

        if (!$user || !password_verify($password, $user->password)) {
            return $this->response->setJSON(['status' => 0, 'msg' => 'Invalid email or password.']);
        }

        if ((int)$user->status !== 1) {
            return $this->response->setJSON(['status' => 0, 'msg' => 'Your account is disabled.']);
        }

        session()->set([
            'studentid'        => $user->id,
            'studentName'      => $user->name,
            'studentEmail'     => $user->email,
            'isStudentLoggedIn' => true,
        ]);

        return $this->response->setJSON([
            'status'   => 1,
            'msg'      => 'Login successful!',
            'redirect' => base_url() // redirect to home or dashboard
        ]);
    }

    public function logout()
    {
        session()->remove(['studentid', 'studentName', 'studentEmail', 'isStudentLoggedIn']);
        return redirect()->to(base_url('login'));
    }
}
