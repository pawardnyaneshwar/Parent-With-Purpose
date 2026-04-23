<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\CommonModel;

class AuthorApproval extends BaseController
{
    public function __construct()
    {
        $this->session = \Config\Services::session();
        helper('general');

        $this->commonModel = new CommonModel();
        $this->loginid = session()->get('id');
        $this->sidebarData = $this->loadSidebarCounts();
    }

    /* ===============================
       AUTHOR LOGIN APPROVAL LIST
    ================================ */
    public function approvalAuthors()
    {
        $data['metatitle'] = "Author Login Approval";

        $data['authors'] = $this->commonModel->allFetchd(
            'pp_authors',
            ['admin_approved' => 0]
        );

        return view(
            'admin/author-login-approval/login_approval',
            array_merge($data, $this->sidebarData)
        );
    }

    /* ===============================
       APPROVE AUTHOR + EMAIL
    ================================ */
    public function approveAuthor()
    {
        $authorId = $this->request->getPost('author_id');
        $adminId  = $this->session->get('id');

        if (!$authorId || !$adminId) {
            return redirect()->back()->with('error', 'Invalid approval request.');
        }

        // Fetch author
        $author = $this->commonModel->getSingleRow(
            'pp_authors',
            ['id' => $authorId]
        );

        if (!$author) {
            return redirect()->back()->with('error', 'Author not found.');
        }

        // Update DB
        $this->commonModel->updateData('pp_authors', [
            'admin_approved' => 1,
            'status'         => 'Active',
            'approved_at'    => date('Y-m-d H:i:s'),
            'approved_by'    => $adminId,
            'rejection_remark' => null,
            'updated'        => date('Y-m-d H:i:s')
        ], ['id' => $authorId]);

        // ✅ Send approval email
        $this->sendApprovalEmail($author);

        return redirect()->to(base_url('admin/login-approval'))
            ->with('success', 'Author approved & email sent.');
    }

    /* ===============================
       REJECT AUTHOR + REMARK + EMAIL
    ================================ */
    public function rejectAuthor()
    {
        $authorId = $this->request->getPost('author_id');
        $remark   = trim($this->request->getPost('remark'));
        $adminId  = $this->session->get('id');

        if (!$authorId || !$remark || !$adminId) {
            return redirect()->back()
                ->with('error', 'Rejection remark is required.');
        }

        // Fetch author
        $author = $this->commonModel->getSingleRow(
            'pp_authors',
            ['id' => $authorId]
        );

        if (!$author) {
            return redirect()->back()->with('error', 'Author not found.');
        }

        // Update DB
        $this->commonModel->updateData('pp_authors', [
            'admin_approved'   => 2,
            'status'           => 'Inactive',
            'rejection_remark' => $remark,
            'approved_at'      => date('Y-m-d H:i:s'),
            'approved_by'      => $adminId,
            'updated'          => date('Y-m-d H:i:s')
        ], ['id' => $authorId]);

        // ❌ Send rejection email with remark
        $this->sendRejectionEmail($author, $remark);

        return redirect()->to(base_url('admin/login-approval'))
            ->with('success', 'Author rejected & email sent.');
    }
    private function sendEmail($to, $name, $subject, $html)
{
    try {
        $apiKey = env('BREVO_API_KEY');

        if (!$apiKey) {
            log_message('error', 'Brevo API key missing');
            return;
        }

        $data = [
            "sender" => [
                "name" => "Parent with Purpose Team",
                "email" => "hello@parentwithpurpose.in"
            ],
            "to" => [
                [
                    "email" => $to,
                    "name" => $name
                ]
            ],
            "subject" => $subject,
            "htmlContent" => $html
        ];

        $ch = curl_init();
        curl_setopt_array($ch, [
            CURLOPT_URL => "https://api.brevo.com/v3/smtp/email",
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_HTTPHEADER => [
                "accept: application/json",
                "api-key: $apiKey",
                "content-type: application/json"
            ],
            CURLOPT_POSTFIELDS => json_encode($data),
        ]);

        $response = curl_exec($ch);

        if (curl_errno($ch)) {
            log_message('error', 'Curl Error: ' . curl_error($ch));
        } else {
            $result = json_decode($response, true);

            if (!isset($result['messageId'])) {
                log_message('error', 'Brevo Error: ' . $response);
            }
        }

        curl_close($ch);

    } catch (\Exception $e) {
        log_message('error', 'Email Exception: ' . $e->getMessage());
    }
}
private function sendApprovalEmail($author)
{
    $name = esc($author->name);
    $email = $author->email;
    $loginUrl = 'https://parentwithpurpose.in/author-login';
    $imgpath = base_url('public/front/images/logo_1.png');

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
    <img src='{$imgpath}' style='max-width:120px;margin-bottom:15px;'>
    </td>
    </tr>

    <tr>
    <td>

    <h3>Dear {$name},</h3>

    <p>Your <strong>Author Account has been approved</strong> 🎉</p>

    <p>You can now:</p>
    <ul>
        <li>Login to your dashboard</li>
        <li>Publish blogs & posts</li>
        <li>Manage your profile</li>
    </ul>

    <div style='text-align:center;margin:25px 0;'>
    <a href='{$loginUrl}' style='background:#4b0082;color:#fff;padding:12px 25px;
    text-decoration:none;border-radius:5px;font-weight:bold;'>
    Login to Author Panel
    </a>
    </div>

    <p>We look forward to your contributions.</p>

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

    $this->sendEmail($email, $name, 'Author Account Approved', $message);
}


private function sendRejectionEmail($author, $remark)
{
    $name   = esc($author->name);
    $email  = $author->email;
    $reason = nl2br(esc($remark)); // better formatting
    $loginUrl = 'https://parentwithpurpose.in/author-login';
    $imgpath  = base_url('public/front/images/logo_1.png');

    $message = "
    <html>
    <body style='margin:0;background:#f3f4f6;font-family:Arial'>

    <table width='100%' cellpadding='0' cellspacing='0'>
    <tr>
    <td align='center' style='padding:40px;'>

    <table width='600' style='background:#fff;border-radius:10px;padding:0;
    box-shadow:0 8px 20px rgba(0,0,0,0.08); overflow:hidden;'>

    <!-- 🔥 HEADER WITH LOGO -->
    <tr>
        <td style='text-align:center;padding:25px 20px;background:#ffffff;border-bottom:1px solid #eee;'>
            <img src='{$imgpath}' style='max-width:130px;'>
        </td>
    </tr>

    <!-- BODY -->
    <tr>
    <td style='padding:30px;'>

    <h3 style='margin-top:0;'>Dear {$name},</h3>

    <p>
        Your author account request has been 
        <strong style='color:#e11d48;'>rejected</strong>.
    </p>

    <p>
        <strong>Reason:</strong><br>
        {$reason}
    </p>

    <p>
        Please correct the issue and request approval again from your dashboard.
    </p>

    <!-- BUTTON -->
    <div style='text-align:center;margin:30px 0;'>
        <a href='{$loginUrl}' 
        style='background:#4b0082;color:#fff;padding:12px 25px;
        text-decoration:none;border-radius:6px;font-weight:bold;display:inline-block;'>
        Login & Re-Apply
        </a>
    </div>

    <p>
        Regards,<br>
        <b>Parent with Purpose Team</b>
    </p>

    </td>
    </tr>

    </table>

    </td>
    </tr>
    </table>

    </body>
    </html>
    ";

    $this->sendEmail($email, $name, 'Author Account Rejected', $message);
}
}