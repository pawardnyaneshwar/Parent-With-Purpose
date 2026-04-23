<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\CommonModel;

class CourseCoupon extends BaseController
{
    public function __construct()
    {
        $this->session     = \Config\Services::session();
        $this->commonModel = new CommonModel();
        $this->sidebarData = $this->loadSidebarCounts();
    }

    // LIST - joins course titles from comma-separated course_ids
    public function index()
    {
        $db = \Config\Database::connect();
        $data['metatitle'] = "Coupons";
        $data['alldata']   = $db->table('pp_course_coupons')
            ->orderBy('created_at', 'DESC')
            ->get()->getResult();

        // Attach course title labels for each coupon
        foreach ($data['alldata'] as &$c) {
            if (!empty($c->course_ids)) {
                $ids    = explode(',', $c->course_ids);
                $titles = $db->table('pp_courses')
                    ->select('title')
                    ->whereIn('id', $ids)
                    ->get()->getResult();
                $c->course_labels = implode(', ', array_column($titles, 'title'));
            } else {
                $c->course_labels = null; // All Courses
            }
        }

        return view('admin/course-coupons/all-coupon', array_merge($data, $this->sidebarData));
    }

    // ADD FORM
    public function addCoupon()
    {
        $data['metatitle'] = "Add Coupon";
        $data['courses']   = $this->commonModel->allFetchd('pp_courses', ['status' => 1]);
        return view('admin/course-coupons/add-coupon', array_merge($data, $this->sidebarData));
    }

    // CREATE
    public function createCoupon()
    {
        $db   = \Config\Database::connect();
        $code = strtoupper(trim($this->request->getPost('code')));

        if ($db->table('pp_course_coupons')->where('code', $code)->countAllResults()) {
            $this->session->setFlashdata('error', 'Coupon code already exists.');
            return redirect()->back()->withInput();
        }

        // scope = 'all' or 'specific'
        $scope     = $this->request->getPost('scope');
        $ids       = $this->request->getPost('course_ids'); // array from checkboxes
        $courseIds = ($scope === 'specific' && !empty($ids) && is_array($ids))
            ? implode(',', $ids)
            : null;

        $save = [
            'code'           => $code,
            'discount_type'  => $this->request->getPost('discount_type'),
            'discount_value' => $this->request->getPost('discount_value'),
            'course_ids'     => $courseIds,
            'valid_from'     => $this->request->getPost('valid_from')  ?: null,
            'valid_until'    => $this->request->getPost('valid_until') ?: null,
            'status'         => $this->request->getPost('status'),
        ];

        $this->commonModel->insertData('pp_course_coupons', $save);
        $this->session->setFlashdata('success', 'Coupon created.');
        return redirect()->to(base_url('admin/course-coupons'));
    }

    // EDIT FORM
    public function editCoupon($id)
    {
        $data['metatitle']   = "Edit Coupon";
        $data['det']         = $this->commonModel->fs('pp_course_coupons', ['id' => $id]);
        $data['courses']     = $this->commonModel->allFetchd('pp_courses', ['status' => 1]);

        if (!$data['det']) {
            $this->session->setFlashdata('error', 'Coupon not found.');
            return redirect()->to(base_url('admin/course-coupons'));
        }

        // Pre-select checkboxes in the edit view
        $data['selectedIds'] = !empty($data['det']->course_ids)
            ? explode(',', $data['det']->course_ids)
            : [];

        return view('admin/course-coupons/edit-coupon', array_merge($data, $this->sidebarData));
    }

    // UPDATE
    public function updateCoupon()
    {
        $id        = $this->request->getPost('id');
        $scope     = $this->request->getPost('scope');
        $ids       = $this->request->getPost('course_ids');
        $courseIds = ($scope === 'specific' && !empty($ids) && is_array($ids))
            ? implode(',', $ids)
            : null;

        $save = [
            'discount_type'  => $this->request->getPost('discount_type'),
            'discount_value' => $this->request->getPost('discount_value'),
            'course_ids'     => $courseIds,
            'valid_from'     => $this->request->getPost('valid_from')  ?: null,
            'valid_until'    => $this->request->getPost('valid_until') ?: null,
            'status'         => $this->request->getPost('status'),
        ];

        $this->commonModel->updateData('pp_course_coupons', $save, ['id' => $id]);
        $this->session->setFlashdata('success', 'Coupon updated.');
        return redirect()->to(base_url('admin/course-coupons'));
    }

    // DELETE
    public function deleteCoupon()
    {
        $id = $this->request->getPost('deleteId');
        $this->commonModel->deleteData('pp_course_coupons', ['id' => $id]);
        $this->session->setFlashdata('success', 'Coupon deleted.');
        return redirect()->to(base_url('admin/course-coupons'));
    }
}
