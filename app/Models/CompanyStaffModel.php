<?php

namespace App\Models;

use CodeIgniter\Model;

class CompanyStaffModel extends Model
{
    protected $table = 'company_staff';
    protected $primaryKey = 'id';
    protected $allowedFields = ['company_id', 'costaff_name', 'costaff_email', 'costaff_mobile', 'created_at', 'updated_at'];
    protected $useTimestamps = true;
    protected $useSoftDeletes = true;
}
