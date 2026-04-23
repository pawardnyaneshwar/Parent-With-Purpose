<?php

namespace App\Controllers;

use App\Models\CommonModel;

class AskRequest extends BaseController
{
    protected $commonModel;

    public function __construct()
    {
            $this->commonModel = new CommonModel();
        $this->db = \Config\Database::connect();
                      $footerBlogs = $this->loadFooterBlogs();
    $this->footerBooksRecco = $footerBlogs['footerBooksRecco'];
    $this->footerMealPlans  = $footerBlogs['footerMealPlans'];
       
    }

  
    
    public function index(): string
    {
        helper(['form']);
            $data['menus'] = $this->loadMenu();
       // ✅ Footer blog sections (FROM CONSTRUCTOR)
       
        $data['footerBooksRecco'] = $this->footerBooksRecco;
        $data['footerMealPlans']  = $this->footerMealPlans;

       
         $data['meta_title'] = 'ASk Ruchira | Parent Purpose';
    
        $data['meta_description'] = 'Learn more about Parent Purpose, our mission, values, and the vision behind helping parents with trusted guidance, articles, and podcasts.';
    
        $data['meta_keywords'] = 'about parent purpose, parenting platform, parenting guidance';

        // Fetch Dynamic FAQs
        $data['featuredQuestions'] = $this->commonModel->allFetchd('pp_featured_questions', ['status' => 1]);

        return view('frontend/ask-ruchira',$data);
        
    }
    
    /**
     * Handle "Ask for Parent" form submission (AJAX)
     */
    public function submitParent()
{
    if (!$this->request->isAJAX()) {
        return $this->response->setJSON(['status'=>'error','message'=>'Invalid request']);
    }

    $rules = [
        'name' => 'required|max_length[255]',
        'email' => 'required|valid_email',
        'question' => 'required'
    ];

    if (!$this->validate($rules)) {
        return $this->response->setJSON([
            'status'=>'error',
            'errors' => $this->validator->getErrors()
        ]);
    }

    $data = [
        'name' => $this->request->getPost('name'),
        'email' => $this->request->getPost('email'),
        'city' => $this->request->getPost('city'),
        'kids_count' => $this->request->getPost('kids_count'),
        'kids_age' => $this->request->getPost('kids_age'),
        'challenge' => $this->request->getPost('challenge'),
        'question' => $this->request->getPost('question'),
    ];

    $this->commonModel->insertData('pp_parent_request', $data);
    $email = \Config\Services::email();
    
    $email->setTo('dpawar8530@gmail.com');
    $email->setSubject('New Parent Ask Request');
    
    $message = view('frontend/emails/ask_request_template', [
        'type' => 'parent',
        'data' => $data
    ]);
    
    $email->setMessage($message);
    
    $email->send();
    return $this->response->setJSON(['status'=>'success']);
}
    /**
     * Handle "Ask for Child" form submission (AJAX)
     */
 public function submitChild()
{
    if (!$this->request->isAJAX()) {
        return $this->response->setJSON(['status'=>'error','message'=>'Invalid request']);
    }

    $rules = [
        'name' => 'required|max_length[255]',
        'email' => 'required|valid_email',
        'question' => 'required'
    ];

    if (!$this->validate($rules)) {
        return $this->response->setJSON([
            'status'=>'error',
            'errors' => $this->validator->getErrors()
        ]);
    }

    $data = [
        'name' => $this->request->getPost('name'),
        'email' => $this->request->getPost('email'),
        'age' => $this->request->getPost('age'),
        'question' => $this->request->getPost('question'),
    ];

    $this->commonModel->insertData('pp_child_request', $data);
    $email = \Config\Services::email();
    
    $email->setTo('dpawar8530@gmail.com');
    $email->setSubject('New Child Ask Request');
    
    $message = view('frontend/emails/ask_request_template', [
        'type' => 'child',
        'data' => $data
    ]);
    
    $email->setMessage($message);
    
    $email->send();
    return $this->response->setJSON(['status'=>'success']);
}
}
