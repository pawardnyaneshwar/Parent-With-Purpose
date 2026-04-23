<?php

namespace App\Controllers;
use App\Models\CommonModel;

class Shop extends BaseController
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

    // Footer sections
    $data['footerBooksRecco'] = $this->footerBooksRecco;
    $data['footerMealPlans']  = $this->footerMealPlans;

    // Page settings
    $data['play_music'] = true;

    // SEO Meta (SHOP PAGE)
    $data['meta_title'] = 'Shop Parenting Essentials | Parent Purpose';
    $data['meta_description'] = 'Shop trusted parenting essentials, books, learning resources, and family-friendly products curated by Parent Purpose to support parents and children.';
    $data['meta_keywords'] = 'parenting shop, parenting products, parenting books, family products, child care products, parent purpose shop';

    return view('frontend/shop/shop', $data);
}

    
   
}
