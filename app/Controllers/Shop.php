<?php

namespace App\Controllers;
use App\Models\CommonModel;

class Shop extends BaseController
{
    protected $db;

    public function __construct()
    {
        helper(['general', 'text']);

        $this->db = \Config\Database::connect();
$this->commonModel = new CommonModel();
        $footerBlogs = $this->loadFooterBlogs();
        $this->footerBooksRecco = $footerBlogs['footerBooksRecco'];
        $this->footerMealPlans  = $footerBlogs['footerMealPlans'];
    }

    public function index(): string
    {
        helper(['form']);

        $data['menus'] = $this->loadMenu();

        // Categories
        $data['categories'] = $this->db->table('product_categories')
            ->where('status', 1)
            ->orderBy('name', 'ASC')
            ->get()
            ->getResult();

        // Products + mapped categories
        $data['products'] = $this->db->table('pp_products p')
            ->select("
                p.id,
                p.name,
                p.image,
                p.description,
                p.product_url,
                p.price,
                p.gender,
                p.age_group,
                GROUP_CONCAT(c.name) AS category_names
            ")
            ->join('product_category_map pcm', 'pcm.product_id = p.id', 'left')
            ->join('product_categories c', 'c.id = pcm.category_id AND c.status = 1', 'left')
            ->where('p.status', 1)
            ->groupBy('p.id')
            ->orderBy('p.created_at', 'DESC')
            ->get()
            ->getResult();

        $data['footerBooksRecco'] = $this->footerBooksRecco;
        $data['footerMealPlans']  = $this->footerMealPlans;

        $data['play_music'] = true;

        $data['meta_title'] = 'Shop Parenting Essentials | Parent Purpose';
        $data['meta_description'] = 'Shop trusted parenting essentials curated by Parent Purpose.';
        $data['meta_keywords'] = 'parenting shop, parenting products';

        return view('frontend/shop/shop', $data);
    }
    
public function submitEnquiry()
{
    $ipAddress = $this->request->getIPAddress();

    $city = $region = $country = null;

    try {
        $res = @file_get_contents(
            "http://ip-api.com/json/{$ipAddress}?fields=status,country,regionName,city"
        );
        if ($res) {
            $geo = json_decode($res, true);
            if ($geo['status'] === 'success') {
                $country = $geo['country'] ?? null;
                $region  = $geo['regionName'] ?? null;
                $city    = $geo['city'] ?? null;
            }
        }
    } catch (\Throwable $e) {}

    $save = [
        'product_id' => $this->request->getPost('product_id'),
        'name'       => trim($this->request->getPost('name')),
        'email'      => trim($this->request->getPost('email')),
        'phone'      => trim($this->request->getPost('phone')),
        'ip_address' => $ipAddress,
        'city'       => $city,
        'region'     => $region,
        'country'    => $country,
        'created_at' => date('Y-m-d H:i:s'),
    ];

    $this->commonModel->insertData('product_enquiries', $save);

    return $this->response->setJSON([
        'status' => 'success',
        'url'    => $this->request->getPost('redirect_url')
    ]);
}



}
