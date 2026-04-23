<?php

namespace App\Filters;

use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\Filters\FilterInterface;

class IsStudentLoggedIn implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        if (!session()->get('isStudentLoggedIn')) {

            // If AJAX request
            if ($request->isAJAX()) {
                return service('response')->setJSON([
                    'status' => 0,
                    'msg' => 'Unauthorized access'
                ])->setStatusCode(401);
            }

            // Normal request
            return redirect()->to(base_url('login'));
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // nothing
    }
}
