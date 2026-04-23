<?php

namespace App\Controllers;
use App\Models\CommonModel;

class AboutUs extends BaseController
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
    
    public function index(): string
    {
        helper(['form']);
            $data['menus'] = $this->loadMenu();
       // ✅ Footer blog sections (FROM CONSTRUCTOR)
       
        $data['footerBooksRecco'] = $this->footerBooksRecco;
        $data['footerMealPlans']  = $this->footerMealPlans;

        $data['play_music'] = true;
         $data['meta_title'] = 'About Us | Parent Purpose';
    
        $data['meta_description'] = 'Learn more about Parent Purpose, our mission, values, and the vision behind helping parents with trusted guidance, articles, and podcasts.';
    
        $data['meta_keywords'] = 'about parent purpose, parenting platform, parenting guidance';
        return view('frontend/about-us',$data);
        
    }
    
   
}
