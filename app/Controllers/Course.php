<?php

namespace App\Controllers;

use App\Models\CommonModel;

class Course extends BaseController
{
    protected $db;
    protected $commonModel;

    public function __construct()
    {
        $this->db = \Config\Database::connect();
        $this->commonModel = new CommonModel();
        helper(['general', 'slug', 'form']);
    }

    public function index()
    {
        return $this->renderCourseList();
    }

    public function category($slug)
    {
        return $this->renderCourseList($slug);
    }

    private function renderCourseList($categorySlug = null)
    {
        $data = [];
        $data['menus'] = $this->loadMenu();
        $data['courseCategories'] = $this->loadCourseCategories();
        $data['s3Base'] = rtrim(getenv('AWS_S3_URL'), '/');
        
        // Fetch Admin as Instructor
        $data['admin'] = $this->db->table('pp_admin')
            ->select('username, email, profile_image')
            ->where('id', 1)
            ->get()->getRow();

        $builder = $this->db->table('pp_courses c')
            ->select('c.*, cat.name as category_name, cat.slug as category_slug')
            ->join('pp_course_categories cat', 'cat.id = c.category_id')
            ->where('c.status', 1);

        if ($categorySlug) {
            $category = $this->db->table('pp_course_categories')
                ->where('slug', $categorySlug)
                ->where('status', 1)
                ->get()
                ->getRow();

            if (!$category) {
                return redirect()->to(base_url('courses'));
            }

            $builder->where('c.category_id', $category->id);
            $data['category'] = $category;
        }

        $allCourses = $builder->orderBy('c.created_at', 'DESC')->get()->getResult();

        // Attach ratings (Simplified for now, similar to how blogs attach related data)
        foreach ($allCourses as $course) {
            // Placeholder for ratings if you have a ratings table later
            $course->rating = 5; 
            $course->total_reviews = 0;
        }

        $data['courses'] = $allCourses;
        $data['first'] = !empty($allCourses) ? $allCourses[0] : null;
        
        // Exclude first from the rest of the list for the grid
        $data['otherCourses'] = count($allCourses) > 1 ? array_slice($allCourses, 1) : [];
        
        $data['totalCourses'] = count($allCourses);
        $data['menuSlug'] = 'courses';
        
        // Metadata
        $data['meta_title'] = ($categorySlug ? $data['category']->name : 'All Courses') . ' | Parent Purpose';
        $data['meta_description'] = 'Explore our premium courses on parenting, child care, and more at Parent Purpose.';

        return view('frontend/courses/list', $data);
    }
}
