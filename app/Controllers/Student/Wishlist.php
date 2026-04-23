<?php

namespace App\Controllers\Student;

use App\Controllers\BaseController;
use App\Models\CommonModel;

class Wishlist extends BaseController
{
    protected $commonModel;

    public function __construct()
    {
        helper(['form', 'general']);
        $this->commonModel = new CommonModel();
        
        $footerBlogs = $this->loadFooterBlogs();
        $this->footerBooksRecco = $footerBlogs['footerBooksRecco'];
        $this->footerMealPlans  = $footerBlogs['footerMealPlans'];
    }

    public function index()
    {
        $userId = session()->get('studentid');
        
        $data = [
            'meta_title'       => 'My Wishlist | Parent Purpose',
            'meta_description' => 'View and manage your wishlisted courses.',
            'menus'            => $this->loadMenu(),
            'footerBooksRecco' => $this->footerBooksRecco,
            'footerMealPlans'  => $this->footerMealPlans,
        ];

        // Fetch wishlisted courses
        $db = \Config\Database::connect();
        $data['wishlist'] = $db->table('pp_wishlist w')
            ->select('c.*, cat.name as category_name')
            ->join('pp_courses c', 'c.id = w.course_id')
            ->join('pp_course_categories cat', 'cat.id = c.category_id', 'left')
            ->where('w.user_id', $userId)
            ->get()
            ->getResult();

        return view('student/wishlist', $data);
    }

    public function toggle()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(403);
        }

        $userId   = session()->get('studentid');
        $courseId = $this->request->getPost('course_id');

        if (!$userId) {
            return $this->response->setJSON(['status' => 0, 'msg' => 'Please login to add to wishlist.']);
        }

        $exists = $this->commonModel->fs('pp_wishlist', [
            'user_id'   => $userId,
            'course_id' => $courseId
        ]);

        if ($exists) {
            $this->commonModel->deleteData('pp_wishlist', ['id' => $exists->id]);
            return $this->response->setJSON(['status' => 1, 'action' => 'removed', 'msg' => 'Removed from wishlist.']);
        } else {
            $this->commonModel->insertData('pp_wishlist', [
                'user_id'    => $userId,
                'course_id'  => $courseId,
                'created_at' => date('Y-m-d H:i:s')
            ]);
            return $this->response->setJSON(['status' => 1, 'action' => 'added', 'msg' => 'Added to wishlist.']);
        }
    }
}
