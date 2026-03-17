<?php

namespace App\Models;

use CodeIgniter\Model;

class OpsModel extends Model
{
    protected $table = 'company_info';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'room_id',
        'user_id',
        'floor_no',
        'company_room',
        'company_name',
        'ceo_name',
        'company_businessnum',
        'resident_number',
        'security_deposit',
        'maintenance_fee',
    ];

    protected $useSoftDeletes = true;
    protected $deletedField   = 'deleted_at';

    // 공급가액 명세서 - 리스트 조회
    public function getSupplyStatementList(array $params, int $offset, int $limit): array
    {
        $keyword  = trim((string)($params['keyword']  ?? ''));
        $dateFrom = (string)($params['dateFrom'] ?? '');
        $dateTo   = (string)($params['dateTo']   ?? '');
        $userId   = (int)($params['userId']     ?? 0);

        $builder = $this->db->table('company_info ci')
            ->join('contract_info ct', 'ct.company_id = ci.id', 'left')
            ->join('room_info ri',     'ri.id = ci.id',     'left')
            ->where('ci.user_id', $userId)
            ->whereIn('ci.company_occupancy', ['Y', 'N'])
            ->where('ci.deleted_at', null);

        if ($dateFrom !== '' && $dateTo !== '') {
            $builder->where('ct.start_contract >=', $dateFrom)
                ->where('ct.start_contract <=', $dateTo);
        }

        if ($keyword !== '') {
            $builder->groupStart()
                ->like('ci.company_name', $keyword)
                ->orLike('ci.ceo_name', $keyword)
                ->orLike('ci.company_businessnum', $keyword)
                ->orLike('ci.resident_number', $keyword)
                ->orLike('ci.company_room', $keyword)
                ->groupEnd();
        }

        // total
        $countBuilder = clone $builder;
        $totalRow = $countBuilder->select('COUNT(*) AS cnt', false)->get()->getFirstRow('array');
        $total = (int)($totalRow['cnt'] ?? 0);

        // rows
        $dataBuilder = clone $builder;
        $rows = $dataBuilder
            ->select([
                'ci.floor_no',
                'ci.company_room',
                'ci.company_name',
                'ci.ceo_name',
                'ci.company_businessnum',
                'ci.resident_number',
                'ci.security_deposit',
                'ci.maintenance_fee',
                'ci.company_occupancy',
                'ci.company_status',
                'ct.start_contract',
                'ct.end_contract',
                'ct.contract_month',
                'ct.contract_money',
                'ct.payment_method',
                'ct.payment_receipt',
                'ri.room_area',
            ])
            ->orderBy('ci.company_room', 'ASC')
            ->orderBy('ct.start_contract', 'ASC')
            ->limit($limit, $offset)
            ->get()
            ->getResultArray();

        return ['rows' => $rows, 'total' => $total];
    }
}
