<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\CommonModel;

class AskRequests extends BaseController
{
    protected $db;
    protected $commonModel;
    protected $sidebarData;

    public function __construct()
    {
        $this->db          = \Config\Database::connect();
        $this->commonModel = new CommonModel();

        // Sidebar badge counts
        $this->sidebarData = [
            'pendingBlogCount'   => $this->db->table('pp_blogs')->where('status', 'pending')->countAllResults(),
            'pendingAuthorCount' => $this->db->table('pp_authors')->where('status', 'Pending')->countAllResults(),
        ];
    }

    /*----------------------------------------------
       PARENT REQUESTS LIST
    ----------------------------------------------*/
    public function parentRequests()
    {
        $data['metatitle'] = 'Parent Requests';
        $data['alldata']   = $this->db->table('pp_parent_request')->orderBy('id', 'DESC')->get()->getResult();

        return view('admin/enquiry-request/parent', array_merge($data, $this->sidebarData));
    }

    /*----------------------------------------------
       DELETE PARENT REQUEST
    ----------------------------------------------*/
    public function deleteParentRequest()
    {
        $id = $this->request->getPost('deleteId');
        if ($id) {
            $this->db->table('pp_parent_request')->where('id', $id)->delete();
            return redirect()->to(base_url('admin/ask-requests/parent'))->with('success', 'Request deleted successfully.');
        }
        return redirect()->to(base_url('admin/ask-requests/parent'));
    }

    /*----------------------------------------------
       CHILD REQUESTS LIST
    ----------------------------------------------*/
    public function childRequests()
    {
        $data['metatitle'] = 'Child Requests';
        $data['alldata']   = $this->db->table('pp_child_request')->orderBy('id', 'DESC')->get()->getResult();

        return view('admin/enquiry-request/child', array_merge($data, $this->sidebarData));
    }

    /*----------------------------------------------
       DELETE CHILD REQUEST
    ----------------------------------------------*/
    public function deleteChildRequest()
    {
        $id = $this->request->getPost('deleteId');
        if ($id) {
            $this->db->table('pp_child_request')->where('id', $id)->delete();
            return redirect()->to(base_url('admin/ask-requests/child'))->with('success', 'Request deleted successfully.');
        }
        return redirect()->to(base_url('admin/ask-requests/child'));
    }
}
