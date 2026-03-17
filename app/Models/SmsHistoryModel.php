<?php

namespace App\Models;

use CodeIgniter\Model;

class SmsHistoryModel extends Model
{
    protected $table            = 'sms_history';
    protected $primaryKey       = 'sms_id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['sender_phone', 'recipient_phone', 'send_msg', 'sms_type', 'status', 'etc_msg'];
    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = true;

    protected array $casts = [];
    protected array $castHandlers = [];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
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

    // 문자발송내역 저장
    public function saveSMSLog($updatedFields)
    {
        if ($updatedFields) {
            // 트랜잭션 시작
            $this->db->transStart(); // 트랜잭션 시작
            
            $this->insert($updatedFields);
        
            $this->db->transComplete(); // 트랜잭션 완료

            return $this->db->transStatus(); // 트랜잭션 상태 반환
        } else {
            return null;
        }
    }
}
