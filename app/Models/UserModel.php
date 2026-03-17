<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table            = 'users';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['username', 'status', 'status_message', 'active', 'last_active'];

    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = true;

    protected array $casts = [];
    protected array $castHandlers = [];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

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

    // 아이디 중복 체크
    public function checkDuplicateUsername(string $username): array
    {
        $cnt = $this->join('user_details', 'user_details.user_id = users.id', 'left')
            ->where('username', $username)->where('approval_status<>', 2)->countAllResults();

        return $cnt > 0 ? ['exists' => true] : ['exists' => false];
    }

    // 회원가입 신청 처리
    public function setUser($updatedFields)
    {
        $username = $updatedFields['username'];
        $password = $updatedFields['password'];
        $business_type = $updatedFields['business_type'];
        $business_name = $updatedFields['business_name'];
        $business_number = $updatedFields['business_number'];
        $business_file = $updatedFields['business_file'];
        $representative_name = $updatedFields['representative_name'];
        $mobile_number = $updatedFields['mobile_number'];
        $email = $updatedFields['email'];
        $address = $updatedFields['address'];
        $marketing_consent = $updatedFields['marketing_consent'];

        $staff_name = $updatedFields['staff_name'];
        $staff_mobile = $updatedFields['staff_mobile'];
        $staff_email = $updatedFields['staff_email'];

        // 트랜잭션 시작
        $this->db->transStart(); // 트랜잭션 시작

        $insertFields = [
            'username' => $username,
        ];

        // users 테이블 등록
        $this->insert($insertFields);

        $user_id = $this->db->insertID();
        $user_code = $user_id;

        $authGroupsUsersModel = new AuthGroupsUsersModel();

        // auth_groups_users 테이블 등록
        $insertFields = [
            'user_id' => $user_id,
            'group' => 'user',
        ];
        $authGroupsUsersModel->insert($insertFields);

        $authIdentitiesModel = new AuthIdentitiesModel();

        // auth_groups_users 테이블 등록
        $insertFields = [
            'user_id' => $user_id,
            'type' => 'email_password',
            'secret' => $username,
            'secret2' => password_hash($password, PASSWORD_DEFAULT),
        ];
        $authIdentitiesModel->insert($insertFields);

        $userDetailsModel = new UserDetailsModel();

        // user_details 테이블 등록
        $insertFields = [
            'user_id' => $user_id,
            'user_type' => 'M',
            'user_code' => $user_code,
            'business_type' => $business_type,
            'business_name' => $business_name,
            'business_number' => $business_number,
            'business_file' => $business_file,
            'representative_name' => $representative_name,
            'mobile_number' => $mobile_number,
            'email' => $email,
            'address' => $address,
            'marketing_consent' => ($marketing_consent) ? 1 : 0,
        ];
        $userDetailsModel->insert($insertFields);

        $userStaffModel = new UserStaffModel();

        // 담당자 저장(템플릿 값도 전달되서 마지막은 제외)
        for ($i = 0; $i < count($staff_name) - 1; $i++) {
            if ($staff_name[$i] !== '' || $staff_mobile[$i] !== '' || $staff_email[$i] !== '') {
                // user_staff 테이블 등록
                $insertFields = [
                    'user_id' => $user_id,
                    'staff_name' => $staff_name[$i],
                    'staff_mobile' => $staff_mobile[$i],
                    'staff_email' => $staff_email[$i],
                ];
                $userStaffModel->insert($insertFields);
            }
        }

        $this->db->transComplete(); // 트랜잭션 완료

        return $this->db->transStatus(); // 트랜잭션 상태 반환
    }
}
