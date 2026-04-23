<?php
namespace App\Controllers;
use App\Models\CommonModel;
use App\Libraries\S3Uploader;

class Login extends BaseController
{
     public function __construct()
    {
    helper('general');

        $this->commonModel = new CommonModel();
        $this->db = db_connect();
        $this->db = \Config\Database::connect();
        $footerBlogs = $this->loadFooterBlogs();
        $this->footerBooksRecco = $footerBlogs['footerBooksRecco'];
        $this->footerMealPlans  = $footerBlogs['footerMealPlans'];
    }

    public function login(): string
    {
        helper(['form']);
    
        /* ======================================================
           META
        ====================================================== */
        $data['footerBooksRecco'] = $this->footerBooksRecco;
        $data['footerMealPlans']  = $this->footerMealPlans;
        $data['menus']            = $this->loadMenu();
    
        // Page-specific meta
        $data['meta_title'] = 'Login | Parent Purpose – Your Parenting Companion';
    
        $data['meta_description'] = 'Log in to Parent Purpose to access personalized parenting resources, expert articles, podcasts, and tools designed to support every stage of parenthood.';
    
        $data['meta_keywords'] = 'parent purpose login, parenting platform login, parenting resources, parent account, parenting tips';
    
        return view('frontend/login', $data);
    }


    public function register()
    {
        helper(['form']);
        $data['footerBooksRecco'] = $this->footerBooksRecco;
        $data['footerMealPlans']  = $this->footerMealPlans;
        $data['meta_title'] = 'Register | Parent Purpose';
        $data['meta_description'] = 'Create your Parent Purpose account to access personalized parenting resources.';
        $data['menus'] = $this->loadMenu();
    
        return view('frontend/register', $data);
    }
  public function registerSave()
{
    // Allow only AJAX requests
    if (!$this->request->isAJAX()) {
        return $this->response->setStatusCode(403);
    }

    $rules = [
        'name' => [
            'rules'  => 'required|min_length[3]',
            'errors' => [
                'required'   => 'Name is required',
                'min_length' => 'Name must be at least 3 characters'
            ]
        ],
        'email' => [
            'rules'  => 'required|valid_email|is_unique[pp_authors.email]',
            'errors' => [
                'required'    => 'Email is required',
                'valid_email' => 'Enter a valid email address',
                'is_unique'   => 'Email already exists'
            ]
        ],
        'phone' => [
            'rules'  => 'required|min_length[10]|is_unique[pp_authors.phone]',
            'errors' => [
                'required'   => 'Mobile number is required',
                'min_length' => 'Mobile number must be at least 10 digits',
                'is_unique'  => 'Mobile number already exists'
            ]
        ],
        'password' => [
            'rules'  => 'required|min_length[6]',
            'errors' => [
                'required'   => 'Password is required',
                'min_length' => 'Password must be at least 6 characters'
            ]
        ],
    ];

    // ❌ Validation failed
    if (!$this->validate($rules)) {
        return $this->response->setJSON([
            'status' => 0,
            'msg'    => implode('<br>', $this->validator->getErrors())
        ]);
    }

    $data = [
        'name'           => $this->request->getPost('name'),
        'email'          => $this->request->getPost('email'),
        'phone'          => $this->request->getPost('phone'),
        'password'       => password_hash(
            $this->request->getPost('password'),
            PASSWORD_DEFAULT
        ),
        'role'           => 'Author',
        'admin_approved' => 0,
        'created'        => date('Y-m-d H:i:s'),
    ];

    $insertId = $this->commonModel->insertData('pp_authors', $data);

    if (!$insertId) {
        return $this->response->setJSON([
            'status' => 0,
            'msg'    => 'Registration failed. Please try again.'
        ]);
    }

    // Store raw password for email
    $data['rawPassword'] = $this->request->getPost('password');

    // Send email
     $this->sendRegisterEmail($data);

    return $this->response->setJSON([
        'status' => 1,
        'msg'    => 'Registration successful! Your account is awaiting admin approval.'
    ]);
}
  
private function sendRegisterEmail(array $save)
{
    try {
        $apiKey = env('BREVO_API_KEY');

        // Variables
        $imgpath = 'https://parentwithpurpose.in/public/front/images/logo_1.png';
        $email   = esc($save['email']);
        $mobile  = esc($save['phone']);
        $name    = esc($save['name']);
        $pass    = esc($save['rawPassword']);
        $authorLoginUrl = 'https://parentwithpurpose.in/author-login';


       $message = "
<!DOCTYPE html>
<html>
<head>
<meta charset='UTF-8'>
<title>Author Registration</title>
</head>

<body style='margin:0; padding:0; background:#f3f4f6; font-family:Arial, Helvetica, sans-serif;'>

<table width='100%' cellpadding='0' cellspacing='0'>
<tr>
<td align='center' style='padding:40px 15px;'>

<table width='600' cellpadding='0' cellspacing='0' 
style='max-width:600px; background:#ffffff; border-radius:10px; overflow:hidden;
box-shadow:0 8px 20px rgba(0,0,0,0.08);'>

<!-- HEADER -->
<tr>
<td style='padding:25px; text-align:center;'>
<img src='{$imgpath}' style='max-width:140px;'>
</td>
</tr>

<!-- BODY -->
<tr>
<td style='padding:0 30px 30px'>

<p style='font-size:18px; font-weight:bold;margin-top:0px; margin-bottom:10px;'>
Dear {$name},
</p>

<p style='font-size:15px; line-height:1.7; color:#444;'>
Welcome to <strong>Parent with Purpose</strong> 🎉<br><br>
Your <strong>Author Account</strong> has been successfully created and is currently 
<span style='color:#e67e22; font-weight:bold;'>awaiting admin approval</span>.
</p>

<!-- LOGIN BOX -->
<table width='100%' cellpadding='0' cellspacing='0' 
style='background:#f9fafb; border-radius:8px; margin:25px 0;'>

<tr>
<td style='padding:20px; font-size:14px; line-height:1.8; color:#333;'>

<strong style='font-size:15px;'>Login Details</strong><br><br>

Email:
<span style='font-weight:bold; color:#111;'>{$email}</span><br><br>

Password:
<span style='font-weight:bold; color:#111;'>{$pass}</span><br><br>

</td>
</tr>

</table>

<!-- BUTTON -->
<div style='text-align:center; margin:30px 0;'>
<a href='{$authorLoginUrl}' 
style='background:#4b0082; color:#fff; padding:12px 28px; 
text-decoration:none; border-radius:6px; font-size:14px; font-weight:bold;'>
Login to Author Panel
</a>
</div>

<p style='font-size:14px; color:#555; line-height:1.6;'>
You will be notified once your account is approved by the admin.
</p>

<p style='font-size:14px; margin-top:25px;'>
Warm regards,<br>
<strong>Parent with Purpose Team</strong>
</p>

</td>
</tr>

<!-- FOOTER -->
<tr>
<td style='text-align:center; font-size:12px; color:#999; padding:20px; background:#fafafa;'>
This is an automated email. Please do not reply.<br>
© 2026 Parent with Purpose
</td>
</tr>

</table>

</td>
</tr>
</table>

</body>
</html>";

        // API payload
        $data = [
            "sender" => [
                "name" => "Parent with Purpose",
                "email" => "hello@parentwithpurpose.in"
            ],
            "to" => [
                [
                    "email" => $email,
                    "name" => $name
                ]
            ],
            "subject" => "Registration Received – Awaiting Admin Approval",
            "htmlContent" => $message
        ];

        // CURL request
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, "https://api.brevo.com/v3/smtp/email");
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            "accept: application/json",
            "api-key: $apiKey",
            "content-type: application/json"
        ]);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));

        $response = curl_exec($ch);

        // Error handling
        if (curl_errno($ch)) {
            log_message('error', 'Curl Error: ' . curl_error($ch));
        } else {
            $result = json_decode($response, true);

            if (!isset($result['messageId'])) {
                log_message('error', 'Brevo API Error: ' . $response);
            }
        }

        curl_close($ch);

    } catch (\Exception $e) {
        log_message('error', 'Email Exception: ' . $e->getMessage());
    }
}

// private function sendRegisterEmail(array $save)
// {
//     try {
//         $emailService = \Config\Services::email();
//         $emailService->initialize(config('Email'));

//         $emailService->setFrom(
//             'hello@parentwithpurpose.in',
//             'Parent with Purpose'
//         );
//         $emailService->setTo($save['email']);
//         $emailService->setSubject('Registration Received – Awaiting Admin Approval');
//         $emailService->setMailType('html');

//         // Variables
//         $imgpath = 'https://parentwithpurpose.in/public/front/images/logo_1.png';
//         $email   = esc($save['email']);
//         $mobile  = esc($save['phone']);
//         $pass    = esc($save['rawPassword']);
//         $name    = esc($save['name']);
//         $authorLoginUrl = 'https://parentwithpurpose.in/author-login';

//         // ================= EMAIL BODY =================
//         $message = "
// <!DOCTYPE html>
// <html>
// <head>
//     <meta charset='UTF-8'>
//     <title>Registration Received</title>
// </head>

// <body style='margin:0; padding:0; background-color:#ffffff;
//              font-family:Arial, Helvetica, sans-serif; color:#000000;'>

// <table width='100%' cellpadding='0' cellspacing='0'>
// <tr>
// <td align='center' style='padding:40px 20px;'>

//     <img src='{$imgpath}'
//          alt='Parent with Purpose Logo'
//          style='max-width:150px; margin-bottom:30px; display:block;'>

//     <table width='600' cellpadding='0' cellspacing='0' style='max-width:600px;'>

//         <tr>
//             <td style='font-size:18px; font-weight:bold; padding-bottom:15px;'>
//                 Dear {$name},
//             </td>
//         </tr>

//         <tr>
//             <td style='font-size:15px; line-height:1.6; padding-bottom:20px;'>
//                 Welcome to <strong>Parent with Purpose</strong>!<br><br>
//                 Your account has been created successfully and is currently
//                 <strong>awaiting admin approval</strong>.
//             </td>
//         </tr>

//         <tr>
//             <td style='font-size:15px; line-height:1.6; padding-bottom:20px;'>
//                 <strong>Your Registered Details:</strong><br>
//                 Email: {$email}<br>
//                 Password: {$pass}<br>
//                 Mobile: {$mobile}
//             </td>
//         </tr>

//         <tr>
//             <td style='font-size:15px; line-height:1.6; padding-bottom:20px;'>
//                 <strong>Author Login:</strong><br>
//                 <a href='{$authorLoginUrl}'
//                   style='color:#1a73e8; text-decoration:none; font-weight:bold;'>
//                     {$authorLoginUrl}
//                 </a>
//             </td>
//         </tr>

//         <tr>
//             <td style='font-size:15px; padding-top:15px;'>
//                 Warm regards,<br>
//                 <strong>Parent with Purpose Team</strong>
//             </td>
//         </tr>

//     </table>

//     <div style='font-size:12px; color:#666; margin-top:40px; text-align:center;'>
//         This is an automated email. Please do not reply.<br>
//         © 2026 Parent with Purpose. All rights reserved.
//     </div>

// </td>
// </tr>
// </table>

// </body>
// </html>";

//         $emailService->setMessage($message);
// if ($emailService->send()) {
//     echo "✅ Email sent successfully";
//     die;
// } else {
//     echo $emailService->printDebugger(['headers']);
//     die;
// }
//         if (!$emailService->send()) {
//             log_message(
//                 'error',
//                 'Register email failed: ' . $emailService->printDebugger()
//             );
//         }

//     } catch (\Exception $e) {
//         log_message('error', 'Register email exception: ' . $e->getMessage());
//     }
// }


public function loginSave()
{
    // ✅ Validation rules
    $rules = [
        'email' => [
            'rules'  => 'required|valid_email',
            'errors' => [
                'required'    => 'Email is required',
                'valid_email' => 'Enter a valid email address',
            ],
        ],
        'password' => [
            'rules'  => 'required',
            'errors' => [
                'required' => 'Password is required',
            ],
        ],
    ];

    // ❌ Validation failed
    if (!$this->validate($rules)) {
        return $this->response->setJSON([
            'status' => 0,
            'errors' => $this->validator->getErrors(),
        ]);
    }

    $email    = trim($this->request->getPost('email'));
    $password = $this->request->getPost('password');

    // 🔍 Fetch user by email
    $user = $this->commonModel->fs('pp_authors', [
        'email' => $email,
    ]);

    // ❌ Invalid email OR password
    if (!$user || !password_verify($password, $user->password)) {
        return $this->response->setJSON([
            'status' => 0,
            'msg'    => 'Invalid email or password.',
        ]);
    }

         // ⏳ Pending approval
        if ((int) $user->admin_approved === 0) {
            return $this->response->setJSON([
                'status' => 0,
                'msg'    => 'Your account is awaiting admin approval.',
            ]);
        }
        
        // ❌ Rejected → allow request re-approval
      
       if ((int) $user->admin_approved === 2) {
            return $this->response->setJSON([
                'status' => 0,
                'type'   => 'rejected22', // 🔥 IMPORTANT FLAG
                'msg' =>
                    'Your account was rejected.' .
                    (!empty($user->rejection_remark)
                        ? '<br><b>Reason:</b> ' . esc($user->rejection_remark)
                        : ''
                    ) .
                    '<br><br>
                    <button
                        id="requestApprovalBtn"
                        class="text-blue-600 underline font-semibold"
                        data-email="' . esc($user->email) . '">
                        Request Re-Approval
                    </button>',
            ]);
        }


    // ✅ Set session
    session()->set([
        'authorid'      => $user->id,
        'user_name'    => $user->name,
        'user_email'   => $user->email,
        'user_role'    => 'author',
        'isAuthorLoggedIn' => true,
    ]);

    // ✅ Success response
    return $this->response->setJSON([
        'status' => 1,
        'msg'    => 'Login successful.',
        'redirect' => base_url('author-login/dashboard')

    ]);
}

public function logout()
{
    session()->remove([
        'authorid',
        'user_name',
        'user_email',
        'user_role',
        'isAuthorLoggedIn'
    ]);

    return redirect()->to(base_url('user-login'));
}

// public function forgotPassword()
// {
//     $email = $this->request->getPost('email');

//     if (!$email || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
//         return $this->response->setJSON([
//             'status' => 0,
//             'msg' => 'Enter a valid email address'
//         ]);
//     }

//     $user = $this->commonModel->fs('pp_authors', ['email' => $email]);

//     if (!$user) {
//         return $this->response->setJSON([
//             'status' => 0,
//             'msg' => 'Email not found'
//         ]);
//     }

//     $otp = rand(100000, 999999);
//     $expiry = date('Y-m-d H:i:s', strtotime('+10 minutes'));

//   $this->commonModel->updateData(
//         'pp_authors',
//         [
//             'forgot_otp' => (string) $otp,
//             'otp_expires_at' => $expiry
//         ],
//         ['email' => $email]
//     );


//     // SEND EMAIL
//     $emailService = \Config\Services::email();
//     $emailService->setTo($email);
//     $emailService->setSubject('Password Reset OTP');
//     $emailService->setMessage("Your OTP is: <b>$otp</b><br>Valid for 10 minutes.");
//     $emailService->send();

//     return $this->response->setJSON([
//         'status' => 1,
//         'msg' => 'OTP sent to your email'
//     ]);
// }


public function forgotPassword()
{
    $email = $this->request->getPost('email');

    if (!$email || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return $this->response->setJSON([
            'status' => 0,
            'msg' => 'Enter a valid email address'
        ]);
    }

    $user = $this->commonModel->fs('pp_authors', ['email' => $email]);

    if (!$user) {
        return $this->response->setJSON([
            'status' => 0,
            'msg' => 'Email not found'
        ]);
    }

    // ✅ Better OTP (secure)
    $otp = random_int(100000, 999999);
    $expiry = date('Y-m-d H:i:s', strtotime('+10 minutes'));

    $this->commonModel->updateData(
        'pp_authors',
        [
            'forgot_otp' => (string)$otp,
            'otp_expires_at' => $expiry
        ],
        ['email' => $email]
    );

    // ================= EMAIL USING BREVO =================
    $apiKey = env('BREVO_API_KEY');
    $name = $user->name ?? 'User';

    $message = "
    <html>
    <body style='margin:0;background:#f3f4f6;font-family:Arial'>

    <table width='100%' cellpadding='0' cellspacing='0'>
    <tr>
    <td align='center' style='padding:40px;'>

    <table width='600' style='background:#fff;border-radius:10px;padding:30px;
    box-shadow:0 8px 20px rgba(0,0,0,0.08);'>

    <tr>
    <td style='text-align:center;'>
    <img src='https://parentwithpurpose.in/public/front/images/logo_1.png' style='max-width:130px;'>
    </td>
    </tr>

    <tr>
    <td>

    <h3>Hello {$name},</h3>

    <p>We received a request to reset your password.</p>

    <div style='text-align:center;margin:30px 0;'>
    <span style='font-size:28px;font-weight:bold;color:#4f46e5;letter-spacing:5px;'>{$otp}</span>
    </div>

    <p>This OTP is valid for <b>10 minutes</b>.</p>

    <p>If you did not request this, ignore this email.</p>

    <p>Regards,<br><b>Parent with Purpose Team</b></p>

    </td>
    </tr>

    </table>

    </td>
    </tr>
    </table>

    </body>
    </html>
    ";

    $data = [
        "sender" => [
            "name" => "Parent with Purpose",
            "email" => "hello@parentwithpurpose.in"
        ],
        "to" => [
            [
                "email" => $email,
                "name" => $name
            ]
        ],
        "subject" => "Password Reset OTP",
        "htmlContent" => $message
    ];

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, "https://api.brevo.com/v3/smtp/email");
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        "accept: application/json",
        "api-key: $apiKey",
        "content-type: application/json"
    ]);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));

    $response = curl_exec($ch);

    if (curl_errno($ch)) {
        log_message('error', curl_error($ch));
    } else {
        $result = json_decode($response, true);
        if (!isset($result['messageId'])) {
            log_message('error', 'Brevo OTP Error: ' . $response);
        }
    }

    curl_close($ch);
    // ================= END EMAIL =================

    return $this->response->setJSON([
        'status' => 1,
        'msg' => 'OTP sent to your email'
    ]);
}
public function verifyOtp()
{
    $email = trim($this->request->getPost('email'));
    $otp   = trim($this->request->getPost('otp'));

    if (!$email || !$otp) {
        return $this->response->setJSON([
            'status' => 0,
            'msg' => 'Email and OTP are required'
        ]);
    }

    $user = $this->commonModel->fs('pp_authors', [
        'email' => $email
    ]);

    if (!$user) {
        return $this->response->setJSON([
            'status' => 0,
            'msg' => 'Invalid email'
        ]);
    }

    if ((string)$user->forgot_otp !== (string)$otp) {
        return $this->response->setJSON([
            'status' => 0,
            'msg' => 'Invalid OTP'
        ]);
    }

    if (strtotime($user->otp_expires_at) < time()) {
        return $this->response->setJSON([
            'status' => 0,
            'msg' => 'OTP expired'
        ]);
    }

    // 🔥 THIS LINE WAS MISSING
    session()->set('reset_user_id', $user->id);

    return $this->response->setJSON([
        'status' => 1,
        'msg' => 'OTP verified successfully'
    ]);
}


public function resetPassword()
{
    $userId = session()->get('reset_user_id');
    $password = $this->request->getPost('password');

    if (!$userId) {
        return $this->response->setJSON([
            'status' => 0,
            'msg' => 'Session expired. Please try again.'
        ]);
    }

    if (strlen($password) < 6) {
        return $this->response->setJSON([
            'status' => 0,
            'msg' => 'Password must be at least 6 characters'
        ]);
    }

    $this->commonModel->updateData(
        'pp_authors',
        [
            'password' => password_hash($password, PASSWORD_DEFAULT),
            'forgot_otp' => null,
            'otp_expires_at' => null
        ],
        ['id' => $userId]
    );

    // Clear reset session
    session()->remove('reset_user_id');

    return $this->response->setJSON([
        'status' => 1,
        'msg' => 'Password updated successfully'
    ]);
}

  public function myProfile()
{
    // 🔒 Only logged-in users (extra safety, route filter already applied)
    if (!session()->get('isAuthorLoggedIn')) {
        return redirect()->to(base_url('user-login'));
    }

    helper(['form']);

    $userId = session()->get('authorid');

    // Fetch logged-in user data
    $data['user'] = $this->commonModel->fs('pp_authors', [
        'id' => $userId
    ]);

    // Footer & menu data (same pattern as register)
    $data['footerBooksRecco'] = $this->footerBooksRecco;
    $data['footerMealPlans']  = $this->footerMealPlans;
    $data['menus']            = $this->loadMenu();

    // Meta data
    $data['meta_title'] = 'My Profile | Parent Purpose';
    $data['meta_description'] = 'Manage your Parent Purpose profile details and social links.';

    return view('frontend/profile', $data);
}


public function updateProfile()
{
    // 🔒 Safety
    if (!session()->get('isAuthorLoggedIn')) {
        return $this->response->setJSON([
            'status' => 0,
            'msg' => 'Unauthorized access'
        ]);
    }

    helper(['form']);

    $userId = session()->get('authorid');

    // ======================
    // EMAIL VALIDATION
    // ======================
    $email = trim($this->request->getPost('email'));

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return $this->response->setJSON([
            'status' => 0,
            'msg' => 'Enter a valid email address'
        ]);
    }

    // Unique email check (exclude current user)
    $existing = $this->commonModel->fs('pp_authors', ['email' => $email]);
    if ($existing && $existing->id != $userId) {
        return $this->response->setJSON([
            'status' => 0,
            'msg' => 'Email already exists'
        ]);
    }

    // ======================
    // FETCH OLD DATA (FOR IMAGE DELETE)
    // ======================
    $oldData = $this->commonModel->fs('pp_authors', ['id' => $userId]);

    // ======================
    // COLLECT FORM DATA
    // ======================
    $save = [
        'name'      => trim($this->request->getPost('name')),
        'email'     => $email,
        'phone'     => trim($this->request->getPost('phone')),
        'linkedin'  => trim($this->request->getPost('linkedin')),
        'twitter'   => trim($this->request->getPost('twitter')),
        'facebook'  => trim($this->request->getPost('facebook')),
        'instagram' => trim($this->request->getPost('instagram')),
        'youtube'   => trim($this->request->getPost('youtube')),
        'biography' => trim($this->request->getPost('biography')),
        'updated'   => date('Y-m-d H:i:s'),
    ];

    // ======================
    // PROFILE IMAGE UPLOAD (S3)
    // ======================
    $img = $this->request->getFile('profile_image');

    if ($img && $img->isValid() && !$img->hasMoved()) {

        // Validate image
        if (!in_array($img->getClientMimeType(), [
            'image/jpeg', 'image/png', 'image/jpg', 'image/webp'
        ])) {
            return $this->response->setJSON([
                'status' => 0,
                'msg' => 'Invalid image format'
            ]);
        }

        $s3 = new S3Uploader();

        // Delete old image from S3
        if (!empty($oldData->profile_image)) {
            $s3->deleteByName('uploads/authors/' . $oldData->profile_image);
        }

        // New file
        $newName   = $img->getRandomName();
        $localPath = 'uploads/authors/' . $newName;

        // Temporary local upload
        $img->move('uploads/authors', $newName);

        // Upload to S3
        $s3->upload($localPath, $localPath);

        // Remove local file
        unlink($localPath);

        // Save filename only
        $save['profile_image'] = $newName;
    }

    // ======================
    // UPDATE DATABASE
    // ======================
    $this->commonModel->updateData(
        'pp_authors',
        $save,
        ['id' => $userId]
    );

    // Update session email
    session()->set('user_email', $email);

    return $this->response->setJSON([
        'status' => 1,
        'msg' => 'Profile updated successfully'
    ]);
}
public function requestReApproval()
{
    if (!$this->request->isAJAX()) {
        return $this->response->setStatusCode(403);
    }

    $data  = $this->request->getJSON(true);
    $email = $data['email'] ?? null;

    if (!$email) {
        return $this->response->setJSON([
            'status' => 0,
            'msg' => 'Invalid request.'
        ]);
    }

    $user = $this->commonModel->fs('pp_authors', [
        'email' => $email,
        'admin_approved' => 2 // only rejected users
    ]);

    if (!$user) {
        return $this->response->setJSON([
            'status' => 0,
            'msg' => 'Account not eligible for re-approval.'
        ]);
    }

    // 🔄 Reset to Pending
    $this->commonModel->updateData('pp_authors', [
        'admin_approved'   => 0,
        'rejection_remark' => null,
        'approved_at'      => null,
        'approved_by'      => null,
        'updated'          => date('Y-m-d H:i:s')
    ], ['id' => $user->id]);

    return $this->response->setJSON([
        'status' => 1,
        'msg' => 'Your request has been sent to admin. Please wait for approval.'
    ]);
}


}
