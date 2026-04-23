<?php

namespace App\Controllers\Admin;
use App\Models\AdminModel;
use App\Models\CommonModel;
use App\Controllers\BaseController;  

use CodeIgniter\Files\File;
use CodeIgniter\Controller;
use ImageKit\ImageKit;

class Admin extends BaseController
{

    public function __construct()
    {
    // Load session service
    $this->session = \Config\Services::session();
    // Load the "general" helper
    helper('general');
    // Create an instance of the CommonModel
    $this->commonModel = new CommonModel();
    $this->loginid=session()->get('id');
    $this->sidebarData = $this->loadSidebarCounts();

    }

    public function login()
    {
        helper(['form']);
        $data['metatitle']="Admin Login";
        return view('admin/login',$data);
    } 
      public function dashboard()
    {
        $db = \Config\Database::connect();
    
        /* ===============================
           DASHBOARD COUNTS
        =============================== */
    
        // 1. Total Active Authors
        $totalActiveAuthors = $db->table('pp_authors')
            ->where('status', 'Active')
            ->countAllResults();
    
        // 2. Total Approved + Active Blogs
        $totalApprovedBlogs = $db->table('pp_blogs')
            ->where('status', 1)
            ->where('approval_status', 1)
            ->countAllResults();
    
        // 3. Total Rejected Blogs
        $totalRejectedBlogs = $db->table('pp_blogs')
            ->where('approval_status', 2)
            ->countAllResults();
    
        /* ===============================
           VIEW DATA
        =============================== */
        $data = [
            'metatitle'            => 'Dashboard',
            'totalActiveAuthors'   => $totalActiveAuthors,
            'totalApprovedBlogs'   => $totalApprovedBlogs,
            'totalRejectedBlogs'   => $totalRejectedBlogs,
        ];
    
        return view(
            'admin/dashboard',
            array_merge($data, $this->sidebarData)
        );
    }
    
    
    public function adminLogin()
    {
        $session = session();
        $userModel = new AdminModel();
        $email = $this->request->getVar('email');
        $password = $this->request->getVar('password');
        $password=md5($password);
        $arr=array();
         $data = $this->commonModel->fs('pp_admin',array('email'=>$email));
        if($data){
            $pass = $data->password;
          
            if($pass==$password){
                $ses_data = [
                    'id' => $data->id,
                    'email' => $data->email,
                    'isAdminLoggedIn' => TRUE
                ];
                $session->set($ses_data);
                $arr['status']=1;
                $arr['msg']='Login Successful';
                //  return redirect()->to(base_url('admin/dashboard'));
            
            }else{
                $arr['status']=0;
                $arr['msg']='Incorrect Password';
            }
        }else{
            $arr['status']=0;
            $arr['msg']='Email ID not registered';
        }
        echo json_encode($arr);
    }
    
    public function logout(){
         if( session()->has('isAdminLoggedIn') ){
            session()->remove('isAdminLoggedIn');
            return  redirect()->to(base_url('admin/'));
         }
    }
    
    // Enquiries
     public function enquiries()
    {
        $data['metatitle']="All Enquiries";
        $data['alldata'] = $this->commonModel->allFetchd(
            'pp_enquiries',
            [],          
            'id',
            'DESC'
        );

        return view('admin/enquiries', array_merge($data, $this->sidebarData));
    }

    public function deleteEnquiry()
    {
        $id = $this->request->getPost('deleteId');

        if ($id) {
            $this->commonModel->deleteData('pp_enquiries', ['id' => $id]);
            return redirect()->back()->with('success', 'Enquiry deleted successfully');
        }

        return redirect()->back()->with('error', 'Invalid request');
    }
}
