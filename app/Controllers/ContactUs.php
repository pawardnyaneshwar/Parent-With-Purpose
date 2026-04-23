<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\CommonModel;

class ContactUs extends BaseController
{
    protected $commonModel;
    protected $db;

    public function __construct()
    {
        helper(['general', 'form']);

        $this->commonModel = new CommonModel();
        $this->db = \Config\Database::connect();
                      $footerBlogs = $this->loadFooterBlogs();
    $this->footerBooksRecco = $footerBlogs['footerBooksRecco'];
    $this->footerMealPlans  = $footerBlogs['footerMealPlans'];
       
    }

    public function index(): string
    {
        $data['menus'] = $this->loadMenu();
        $data['footerBooksRecco'] = $this->footerBooksRecco;
        $data['footerMealPlans']  = $this->footerMealPlans;
        $data['play_music'] = true;
        /* ======================================================
           META : CONTACT US PAGE
        ====================================================== */
        $data['meta_title'] = 'Contact Us | Parent Purpose';
        
        $data['meta_description'] = 'Get in touch with Parent Purpose for questions, feedback, or collaboration. We are here to support parents with trusted guidance and resources.';
        
        $data['meta_keywords'] = 'contact parent purpose, parenting support, parenting help';


        return view('frontend/contact-us', $data);
    }

 // ✅ SAVE CONTACT ENQUIRY (MAIN + FOOTER)
public function save()
{
    $source = $this->request->getPost('source'); // main | footer

    // 🎯 FIELD MAPPING BASED ON SOURCE
    if ($source === 'footer') {
        $fields = [
            'first_name' => 'footer_first_name',
            'last_name'  => 'footer_last_name',
            'email'      => 'footer_email',
            'phone'      => 'footer_phone',
            'message'    => 'footer_message',
        ];
    } else {
        $fields = [
            'first_name' => 'first_name',
            'last_name'  => 'last_name',
            'email'      => 'email',
            'phone'      => 'phone',
            'message'    => 'message',
        ];
    }

    // VALIDATION RULES (USING DYNAMIC FIELD NAMES)
    $rules = [
        $fields['first_name'] => 'required|min_length[2]',
        $fields['last_name']  => 'required|min_length[2]',
        $fields['email']      => 'required|valid_email',
        $fields['phone']      => 'required|regex_match[/^[6-9][0-9]{9}$/]',
    ];

    // VALIDATION MESSAGES
    $messages = [
        $fields['first_name'] => [
            'required' => 'First name is required.',
            'min_length' => 'First name must be at least 2 characters long.'
        ],
        $fields['last_name'] => [
            'required' => 'Last name is required.',
            'min_length' => 'Last name must be at least 2 characters long.'
        ],
        $fields['email'] => [
            'required' => 'Email address is required.',
            'valid_email' => 'Please enter a valid email address.'
        ],
        $fields['phone'] => [
            'required' => 'Phone number is required.',
            'regex_match' => 'Please enter a valid 10-digit mobile number.'
        ],
    ];

    // ❌ VALIDATION FAIL
    if (!$this->validate($rules, $messages)) {

    if ($source === 'footer') {
        return redirect()->to(previous_url() . '#footer11')
            ->withInput()
            ->with('footer_error', $this->validator->listErrors());
    }

    return redirect()->back()
        ->withInput()
        ->with('error', $this->validator->listErrors());
}


    // ✅ PREPARE DATA FOR DB
    $data = [
        'first_name' => trim($this->request->getPost($fields['first_name'])),
        'last_name'  => trim($this->request->getPost($fields['last_name'])),
        'email'      => trim($this->request->getPost($fields['email'])),
        'phone'      => trim($this->request->getPost($fields['phone'])),
        'message'    => trim($this->request->getPost($fields['message'])),
        'created_at' => date('Y-m-d H:i:s'),
    ];

    $this->commonModel->insertData('pp_enquiries', $data);

    // ✅ SUCCESS FLASH
    if ($source === 'footer') {
    return redirect()->to(previous_url() . '#footer11')
        ->with('footer_success', 'Thank you! Your message has been sent successfully.');
}


    return redirect()->back()
        ->with('success', 'Thank you! Your enquiry has been submitted successfully.');
}


}
