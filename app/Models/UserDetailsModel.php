<?php

namespace App\Models;

use CodeIgniter\Model;

class UserDetailsModel extends Model
{
    protected $table            = 'user_details';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'user_id',
        'user_type',
        'user_code',
        'business_type',
        'business_name',
        'business_number',
        'business_file',
        'representative_name',
        'mobile_number',
        'email',
        'approval_status',
        'reject_reason',
        'approved_at',
        'marketing_consent',
        'active_status',
        'address'
    ];
    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = true;

    protected array $casts = [];
    protected array $castHandlers = [];

    // Dates
    protected $useTimestamps = false;
    protected $dateFormat    = 'datetime';
    protected $createdField  = '';
    protected $updatedField  = '';
    protected $deletedField  = '';

    // Validation
    // protected $validationRules      = [];
    // protected $validationMessages   = [];
    protected $skipValidation       = true;
    protected $cleanValidationRules = true;

    // Callbacks
    protected $allowCallbacks = false;
    // protected $beforeInsert   = [];
    // protected $afterInsert    = [];
    // protected $beforeUpdate   = [];
    // protected $afterUpdate    = [];
    // protected $beforeFind     = [];
    // protected $afterFind      = [];
    // protected $beforeDelete   = [];
    // protected $afterDelete    = [];

    protected $totalRows = 0;

    // 등록된 아이디 체크
    public function checkRegistration($username): array
    {
        $cnt = $this->join('users', 'users.id = user_details.user_id', 'left')
            ->where('username', $username)->countAllResults();

        return $cnt > 0 ? ['result' => true] : ['result' => false];
    }

    // 승인된 아이디 체크
    public function checkApproval($username): array
    {
        $cnt = $this->join('users', 'users.id = user_details.user_id', 'left')
            ->where('username', $username)->where('approval_status', 1)->countAllResults();

        return $cnt > 0 ? ['result' => true] : ['result' => false];
    }

    // 활성화된 아이디 체크
    public function checkActive($username): array
    {
        $cnt = $this->join('users', 'users.id = user_details.user_id', 'left')
            ->where('username', $username)->where('active_status', 1)->countAllResults();

        return $cnt > 0 ? ['result' => true] : ['result' => false];
    }

    // 존재하는 계정인지 체크
    public function getCheckByInfo($username, $mobile_number): bool
    {
        $cnt = $this->join('users', 'users.id = user_details.user_id', 'left')
            ->where('username', $username)->where('mobile_number', $mobile_number)->countAllResults();

        return $cnt > 0 ? true : false;
    }

    // 회원정보 키 값 가져오기
    public function getUserIDByInfo($username, $mobile_number): array
    {
        return $this->select('user_id')->join('users', 'user_details.user_id = users.id', 'left')
            ->where('username', $username)->where('mobile_number', $mobile_number)->first();
    }

    public function checkUsernameAndMobile(string $username, string $mobile_number): array
    {
        // 먼저 username 으로 조인된 user + user_details 정보 가져오기
        $row = $this->select('user_details.mobile_number')
            ->join('users', 'users.id = user_details.user_id', 'left')
            ->where('users.username', $username)
            ->get()
            ->getRowArray();

        $usernameMatched = $row !== null;
        $mobileMatched = $usernameMatched && ($row['mobile_number'] === $mobile_number);

        return [
            'usernameMatched' => $usernameMatched,
            'mobileMatched'   => $mobileMatched,
        ];
    }
}
