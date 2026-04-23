<?php

namespace App\Controllers\AuthorLogin;

use App\Controllers\BaseController;
use App\Models\CommonModel;

class Admin extends BaseController
{
    protected $session;
    protected $commonModel;
    protected $loginid;

    public function __construct()
    {
        $this->session     = session();
        $this->commonModel = new CommonModel();
        helper(['form']);
        $this->sidebarData = $this->loadSidebarCounts();
             $footerBlogs = $this->loadFooterBlogs();
        $this->footerBooksRecco = $footerBlogs['footerBooksRecco'];
        $this->footerMealPlans  = $footerBlogs['footerMealPlans'];
        $this->loginid = session()->get('authorid');
    }

    /* ============================
       LOGIN PAGE
    ============================ */
   public function login()
{
    if ($this->session->get('isAuthorLoggedIn')) {
        return redirect()->to(base_url('author-login/dashboard'));
    }

   $data['footerBooksRecco'] = $this->footerBooksRecco;
        $data['footerMealPlans']  = $this->footerMealPlans;
        $data['menus']            = $this->loadMenu();
    
        // Page-specific meta
        $data['meta_title'] = 'Login | Parent Purpose – Your Parenting Companion';
    
        $data['meta_description'] = 'Log in to Parent Purpose to access personalized parenting resources, expert articles, podcasts, and tools designed to support every stage of parenthood.';
    
        $data['meta_keywords'] = 'parent purpose login, parenting platform login, parenting resources, parent account, parenting tips';
    
        return view('frontend/login', $data);
}


public function dashboard()
{
    $db = \Config\Database::connect();
    $authorId = session()->get('authorid'); // logged-in author

    if (!$authorId) {
        return redirect()->to(base_url('author-login/login'));
    }

    /* ===============================
       AUTHOR DASHBOARD COUNTS
    =============================== */

    // Approved posts
    $myApprovedBlogs = $db->table('pp_blogs')
        ->where('author_id', $authorId)
        ->where('author_type', 'author')
        ->where('status', 1)
        ->where('approval_status', 1)
        ->countAllResults();

    // Pending posts
    $myPendingBlogs = $db->table('pp_blogs')
        ->where('author_id', $authorId)
        ->where('author_type', 'author')
        ->where('approval_status', 0)
        ->countAllResults();

    // Rejected posts
    $myRejectedBlogs = $db->table('pp_blogs')
        ->where('author_id', $authorId)
        ->where('author_type', 'author')
        ->where('approval_status', 2)
        ->countAllResults();

    $data = [
        'metatitle'       => 'Dashboard',
        'myApprovedBlogs' => $myApprovedBlogs,
        'myPendingBlogs'  => $myPendingBlogs,
        'myRejectedBlogs' => $myRejectedBlogs,
    ];

    return view(
        'author-login/dashboard',
        array_merge($data, $this->sidebarData)
    );
}



    /* ============================
       SEND OTP (SMSAlert)
    ============================ */
public function sendOtp()
{
    $session = session();
    $phone = $this->request->getPost('phone');

    if (!$phone) {
        return $this->response->setJSON([
            'status' => 0,
            'msg' => 'Phone number is required'
        ]);
    }

    $user = $this->commonModel->fs('pp_authors', ['phone' => $phone]);

    if (!$user) {
        return $this->response->setJSON([
            'status' => 0,
            'msg' => 'Author with this phone number does not exist.'
        ]);
    }

    // ⏳ Pending approval
    if ((int)$user->admin_approved === 0) {
        return $this->response->setJSON([
            'status' => 0,
            'type'   => 'pending',
            'msg'    => 'Your account is awaiting admin approval.'
        ]);
    }

    // ❌ Rejected → allow re-approval
    if ((int)$user->admin_approved === 2) {
        return $this->response->setJSON([
            'status' => 0,
            'type'   => 'rejected',
            'msg' =>
                'Your account was rejected.' .
                (!empty($user->rejection_remark)
                    ? '<br><b>Reason:</b> ' . esc($user->rejection_remark)
                    : ''
                ) .
                '<br><br>
                <button
                    id="requestApprovalBtn"
                    class="btn btn-link p-0 fw-bold"
                    data-phone="' . esc($user->phone) . '">
                    Request Re-Approval
                </button>'
        ]);
    }

    // ✅ Approved → send OTP
    $otp = rand(1000, 9999);

    $session->set([
        'author_otp'   => $otp,
        'author_phone' => $phone,
        'author_id'    => $user->id
    ]);

    /* ===== SMS SEND (unchanged) ===== */

    $apiKey = '688b46f4dac30';
    $sender = 'FNBURY';
    $message = "$otp . is your OTP for registration. Please do not share this OTP with anyone - Finsbury";

    $postData = [
        'apikey'   => $apiKey,
        'sender'   => $sender,
        'mobileno' => $phone,
        'text'     => $message
    ];

    $ch = curl_init("https://www.smsalert.co.in/api/push.json");
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($postData));
    curl_setopt($ch, CURLOPT_TIMEOUT, 10);
    $response = curl_exec($ch);
    curl_close($ch);

    return $this->response->setJSON([
        'status' => 1,
        'msg'    => 'OTP sent successfully'
    ]);
}


    /* ============================
       VERIFY OTP
    ============================ */
public function verifyOtp()
{
    $inputOtp = $this->request->getPost('otp');

    $sessionOtp = $this->session->get('author_otp');
    $authorId   = $this->session->get('author_id');

    if (!$sessionOtp || !$authorId) {
        return $this->response->setJSON([
            'status' => 0,
            'msg' => 'Session expired. Please request OTP again.'
        ]);
    }

    if ((string)$inputOtp !== (string)$sessionOtp) {
        return $this->response->setJSON([
            'status' => 0,
            'msg' => 'Invalid OTP'
        ]);
    }

    // 🔐 Re-check approval before login
    $author = $this->commonModel->fs('pp_authors', ['id' => $authorId]);

    if ((int)$author->admin_approved !== 1) {
        return $this->response->setJSON([
            'status' => 0,
            'msg' => 'Your account is not approved yet.'
        ]);
    }

    // ✅ Login
    $this->session->set([
        'authorid'         => $authorId,
        'isAuthorLoggedIn' => true
    ]);

    $this->session->remove([
        'author_otp',
        'author_phone',
        'author_id'
    ]);

    return $this->response->setJSON([
        'status'   => 1,
        'msg'      => 'Login successful',
        'redirect' => base_url('author-login/dashboard')
    ]);
}


public function requestReApproval()
{
    if (!$this->request->isAJAX()) {
        return $this->response->setStatusCode(403);
    }

    $data  = $this->request->getJSON(true);
    $phone = $data['phone'] ?? null;

    if (!$phone) {
        return $this->response->setJSON([
            'status' => 0,
            'msg' => 'Invalid request'
        ]);
    }

    $author = $this->commonModel->fs('pp_authors', [
        'phone' => $phone,
        'admin_approved' => 2
    ]);

    if (!$author) {
        return $this->response->setJSON([
            'status' => 0,
            'msg' => 'Account not eligible for re-approval'
        ]);
    }

    $this->commonModel->updateData('pp_authors', [
        'admin_approved'   => 0,
        'rejection_remark' => null,
        'updated'          => date('Y-m-d H:i:s')
    ], ['id' => $author->id]);

    return $this->response->setJSON([
        'status' => 1,
        'msg' => 'Re-approval request sent. Please wait for admin approval.'
    ]);
}


    /* ============================
       LOGOUT
    ============================ */
   public function logout()
{
    // Remove all author-related session data
    session()->remove([
        'authorid',
        'author_name',
        'author_email',
        'author_role',
        'isAuthorLoggedIn'
    ]);

    // (Optional) destroy session completely for safety
    // session()->destroy();

    return redirect()->to(base_url('authors-login'));
}

  
}
