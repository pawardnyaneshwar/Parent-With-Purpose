<?php

namespace App\Models;

use CodeIgniter\Model;

class AdminModel extends Model
{
    protected $table      = 'pp_admin';
    protected $primaryKey = 'id';
    protected $allowedFields = ['emailid', 'passwordd'];
}

?>