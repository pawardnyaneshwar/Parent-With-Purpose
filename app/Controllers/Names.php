<?php

namespace App\Controllers;

use App\Models\CommonModel;

class Names extends BaseController
{
    protected $commonModel;

    public function __construct()
    {
        helper(['general', 'slug']);

        $this->commonModel = new CommonModel();
        $this->db = db_connect();
        $this->db = \Config\Database::connect();
            $footerBlogs = $this->loadFooterBlogs();
        $this->footerBooksRecco = $footerBlogs['footerBooksRecco'];
        $this->footerMealPlans  = $footerBlogs['footerMealPlans'];
    }

    public function index()
    {
        $data['metatitle'] = "Kids Names - Parent Purpose";
        $data['footerBooksRecco'] = $this->footerBooksRecco;
        $data['footerMealPlans']  = $this->footerMealPlans;
        $data['menus'] = $this->loadMenu();
        // Fetch active names
        $data['names'] = $this->commonModel->allFetchd('kids_names', ['status' => 1]);

        return view('frontend/names/index', $data);
    }
}
