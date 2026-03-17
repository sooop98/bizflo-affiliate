<?php

namespace App\Models;

use CodeIgniter\Model;

class AuthIdentitiesModel extends Model
{
    protected $table            = 'auth_identities';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['user_id', 'type', 'name', 'secret', 'secret2', 'expires', 'extra', 'force_reset', 'last_used_at'];

    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = true;

    protected array $casts = [];
    protected array $castHandlers = [];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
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

    // 아이디 찾기 처리
    public function getUsernameByInfo(string $representative_name, string $mobile_number)
    {
        $result = $this->select('secret as username')
            ->join('user_details', 'user_details.user_id = auth_identities.user_id', 'left')
            ->where('representative_name', $representative_name)
            ->where('mobile_number', $mobile_number)
            //->where('approval_status', 1)
            ->first();
            
        
        if (isset($result['username'])) {
            return $result['username'];
        }
        return null;
    }

    // 비밀번호 변경 처리
    public function updatePassword($updateFields)
    {
        $user_id = $updateFields['user_id'];
        $password = $updateFields['password'];

        // 트랜잭션 시작
        $this->db->transStart(); // 트랜잭션 시작

        $updateFields = [
            'secret2' => password_hash($password, PASSWORD_DEFAULT),
        ];

        // auth_identities 테이블 수정
        $this->set($updateFields)->where('user_id', $user_id)->update();

        $this->db->transComplete(); // 트랜잭션 완료

        return $this->db->transStatus(); // 트랜잭션 상태 반환
    }
}
