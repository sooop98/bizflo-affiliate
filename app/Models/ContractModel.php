<?php

namespace App\Models;

use CodeIgniter\Model;

class ContractModel extends Model
{
    protected $table = 'contract_info';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'company_id',
        'contract_day',
        'start_contract',
        'end_contract',
        'contract_money',
        'payment_method',
        'payment_day',
        'payment_receipt',
        'contract_type',
        'contract_month',
        'document_type',
        'document_file',
        'sales_type',
        'intro_money',
        'contract_id',
        'receivable_date',
        'coalition_company',
        'end_reason',
        'created_at',
        'updated_at',
        'deleted_at'
    ];
    public $timestamps = false;


    // 상주 / 비상주 상세페이지 계약 필터링
    public function getFilteredForUserCompany(int $companyId, int $userId, ?int $status = null): array
    {
        $builder = $this->select('contract_info.*')
            ->join('company_info', 'company_info.id = contract_info.company_id', 'inner')
            ->where('contract_info.company_id', $companyId)
            ->where('company_info.user_id', $userId);

        if ($status !== null) {
            $builder->where('contract_info.contract_type', $status);
        }

        return $builder->orderBy('contract_info.contract_day', 'DESC')
            ->orderBy('contract_info.id', 'DESC')
            ->findAll();
    }

    // 계약 ID 생성
    public function getNextContractSequenceForCompany(string $companyNumber): string
    {
        $builder = $this->builder();
        $builder->select("MAX(CAST(SUBSTRING_INDEX(contract_id, '-', -1) AS UNSIGNED)) AS max_seq");
        $builder->where("contract_id LIKE", $companyNumber . "-%");

        $regex = "^" . preg_quote($companyNumber, '/') . "-[0-9]{3}$";
        $builder->where("contract_id REGEXP '{$regex}'");

        $row = $builder->get()->getRow();

        $next = isset($row->max_seq) ? (int)$row->max_seq + 1 : 1;
        return str_pad((string) $next, 3, '0', STR_PAD_LEFT);
    }

    public function getLatestContractByCompany($companyId)
    {
        return $this->where('company_id', $companyId)
            ->orderBy('contract_id', 'ASC')
            ->first();
    }

    // 대시보드 매출현황
    public function getSalesByPeriod($userId, string $period): int
    {
        $builder = \Config\Database::connect()->table('contract_info')
            ->select('COALESCE(SUM(contract_info.contract_money), 0) AS total')
            ->join('company_info', 'company_info.id = contract_info.company_id', 'inner')
            ->where('company_info.company_status !=', 9)    // 삭제 업체 제외
            ->where('contract_info.contract_type !=', 9)    // 삭제 계약 제외
            ->where('company_info.user_id', $userId);

        switch ($period) {
            case 'today':
                $builder->where('contract_info.contract_day', date('Y-m-d'));
                break;
            case 'week':
                $builder->where('contract_info.contract_day >=', date('Y-m-d', strtotime('monday this week')))
                    ->where('contract_info.contract_day <=', date('Y-m-d', strtotime('sunday this week')));
                break;
            case 'month':
                $builder->where('contract_info.contract_day >=', date('Y-m-01'))
                    ->where('contract_info.contract_day <=', date('Y-m-t'));
                break;
            case 'year':
                $builder->where('YEAR(contract_info.contract_day)', date('Y'));
                break;
            default:
                return 0;
        }

        $row = $builder->get()->getRow();
        return (int) ($row->total ?? 0);
    }

    // 대시보드 계약 현황 (이번 달 신규 계약 건수)
    public function getNewContractsByCompanyType(int $userId, string $occupancy): int
    {
        $start = date('Y-m-01');
        $end   = date('Y-m-t');

        return (int) $this->db->table('contract_info')
            ->select('COUNT(DISTINCT contract_info.company_id) AS cnt')
            ->join('company_info', 'company_info.id = contract_info.company_id', 'inner')
            ->where('company_info.user_id', $userId)
            ->where('company_info.company_occupancy', $occupancy)
            ->whereIn('contract_info.contract_type', [1, 2]) // 신규, 이전 계약만
            ->where('contract_info.contract_day >=', $start)
            ->where('contract_info.contract_day <=', $end)
            ->where('company_info.company_status !=', 9)  // 삭제 업체 제외
            ->where('contract_info.contract_type !=', 9)  // 삭제 계약 제외
            ->get()->getRow('cnt');
    }

    // 대시보드 계약 현황 (이번 달 미수 업체 건수)
    public function getUnpaidContractsThisMonth(int $userId, string $occupancy): int
    {
        return $this->db->table('contract_info')
            ->select('COUNT(DISTINCT company_info.id) AS total')
            ->join('company_info', 'company_info.id = contract_info.company_id')
            ->where('company_info.user_id', $userId)
            ->where('company_info.company_occupancy', $occupancy)
            ->where('company_info.company_status !=', 9)  // 삭제 업체 제외
            ->where('contract_type !=', 9)  // 삭제 계약 제외
            ->where('contract_type', 6) // 미수 상태
            ->where('YEAR(receivable_date)', date('Y'))
            ->where('MONTH(receivable_date)', date('m'))
            ->get()
            ->getRow()
            ->total ?? 0;
    }

    // 대시보드 계약 현황 (계약 업체 유형별 현황)
    public function getCompanyTypeStats(int $userId): array
    {
        $builder = $this->db->table('contract_info')
            ->select('company_info.company_type, COUNT(DISTINCT company_info.id) as total')
            ->join('company_info', 'company_info.id = contract_info.company_id', 'inner')
            ->where('company_info.user_id', $userId)
            ->where('company_info.company_status !=', 9)  // 삭제 업체 제외
            ->whereNotIn('contract_info.contract_type', [5, 9]) // 종료, 삭제 계약 제외
            ->groupBy('company_info.company_type')
            ->get();

        $results = [
            'type_p' => 0,
            'type_c' => 0,
            'type_e' => 0,
        ];

        foreach ($builder->getResult() as $row) {
            switch ($row->company_type) {
                case 'P':
                    $results['type_p'] = (int)$row->total;
                    break;
                case 'C':
                    $results['type_c'] = (int)$row->total;
                    break;
                case 'E':
                    $results['type_e'] = (int)$row->total;
                    break;
            }
        }

        return $results;
    }

    // 대시보드 계약 현황 (계약 업체 현황)
    public function getCompanyOccupancyStats(int $userId): array
    {
        $builder = $this->select('company_info.company_occupancy, COUNT(*) as total')
            ->select('company_info.company_occupancy, COUNT(DISTINCT company_info.id) as total')
            ->join('company_info', 'company_info.id = contract_info.company_id', 'inner')
            ->where('company_info.user_id', $userId)
            ->where('company_info.company_status !=', 9)  // 삭제 업체 제외
            ->whereNotIn('contract_info.contract_type', [5, 9]) // 종료, 삭제 업체 제외
            ->groupBy('company_info.company_occupancy')
            ->get();

        $results = [
            'resideCompanyCount'  => 0, // 상주
            'virtualCompanyCount' => 0, // 비상주
        ];

        foreach ($builder->getResult() as $row) {
            if ($row->company_occupancy === 'Y') {
                $results['resideCompanyCount'] = (int) $row->total;
            } elseif ($row->company_occupancy === 'N') {
                $results['virtualCompanyCount'] = (int) $row->total;
            }
        }

        return $results;
    }

    // 대시보드 계약 현황 (이번 달 연장 완료 건수)
    public function getMonthlyExtendedCount(int $userId, string $occupancy): int
    {
        return $this->select('DISTINCT contract_info.id')
            ->join('company_info', 'company_info.id = contract_info.company_id')
            ->where('company_info.user_id', $userId)
            ->where('contract_info.contract_type', 3)  // 연장 계약 존재하는 업체
            ->where('company_info.company_status !=', 9)  // 삭제 업체 제외
            ->where('company_info.company_occupancy', $occupancy)
            ->where('YEAR(contract_info.contract_day)', date('Y'))
            ->where('MONTH(contract_info.contract_day)', date('m'))
            ->countAllResults();
    }

    // 대시보드 계약 현황 (연장 대상 업체 건수)
    public function getExtendCompanyCount(int $userId, string $baseDate): array
    {
        $db = $this->db;

        // 업체의 가장 최근 계약
        $sub = $db->table('contract_info')
            ->select('company_id, MAX(id) AS latest_id')
            ->groupBy('company_id');
        $subSql = $sub->getCompiledSelect();

        $rows = $db->table('contract_info c')
            ->select('ci.company_occupancy, COUNT(*) AS count')
            ->join("({$subSql}) latest", 'c.id = latest.latest_id', 'inner')
            ->join('company_info ci', 'ci.id = c.company_id', 'inner')
            ->where('ci.user_id', $userId)
            ->where('DATE(c.end_contract) <=', $baseDate)
            ->where('ci.company_status !=', 9)  // 삭제 업체 제외
            ->where('c.contract_type !=', 9)    // 삭제 계약 제외
            ->whereNotIn('c.contract_type', [5, 6]) // 종료, 미수 계약 제외
            ->groupBy('ci.company_occupancy')
            ->get()->getResultArray();

        $out = ['in' => 0, 'out' => 0];
        foreach ($rows as $r) {
            if ($r['company_occupancy'] === 'Y') $out['in']  = (int) $r['count'];
            if ($r['company_occupancy'] === 'N') $out['out'] = (int) $r['count'];
        }
        return $out;
    }

    // 당월 신규 계약
    public function thisMonthCompany(int $userId, array $filters = [], int $perPage = 10)
    {
        $db    = $this->db;
        $start = date('Y-m-01');
        $end   = date('Y-m-t');

        // 1) 회사별 이번 달 마지막 계약일 (신규, 이전)
        $subMaxDay = $db->table('contract_info')
            ->select('company_id, MAX(contract_day) AS max_day')
            ->where('contract_day >=', $start)
            ->where('contract_day <=', $end)
            ->whereIn('contract_type', [1, 2])   // 신규/이전만
            ->groupBy('company_id')
            ->getCompiledSelect();

        // 2) 그 날짜의 계약 중 가장 최신 id 1건 (신규, 이전)
        $subMaxId = $db->table('contract_info c1')
            ->select('c1.company_id, MAX(c1.id) AS max_id')
            ->join("($subMaxDay) md", "md.company_id = c1.company_id AND c1.contract_day = md.max_day", 'inner', false)
            ->whereIn('c1.contract_type', [1, 2])  // 신규/이전만
            ->groupBy('c1.company_id')
            ->getCompiledSelect();

        // 3) 회사별 최신 (신규/이전) 계약 1건만 조인
        $builder = $this->select(
            'contract_info.*,
                company_info.company_name, company_info.company_type, company_info.company_room, company_info.memo,
                company_info.company_occupancy, company_info.company_businessnum, company_info.corporation_number, company_info.ceo_name,
                company_info.ceo_number, company_info.ceo_email, company_info.company_item, company_info.company_industry, company_info.company_address, company_info.floor_no,
                company_info.security_deposit, company_info.maintenance_fee,
                room_info.room_number, room_info.room_type, room_info.room_status'
        )
            ->join("($subMaxId) mx", 'mx.max_id = contract_info.id', 'inner', false)
            ->join('company_info', 'company_info.id = contract_info.company_id', 'inner')
            ->join('room_info', 'room_info.id = company_info.room_id', 'left')
            ->join('company_staff', 'company_staff.company_id = company_info.id', 'left')
            ->where('company_info.user_id', $userId)
            ->whereIn('contract_info.contract_type', [1, 2])
            ->where('company_info.company_status !=', 9);       // 삭제 업체 제외

        //  검색 (담당자/대표자/사업자명/호수) 
        $q = trim((string)($filters['q'] ?? ''));
        if ($q !== '') {
            $builder->groupStart()
                ->like('company_staff.costaff_name', $q)
                ->orLike('company_info.ceo_name', $q)
                ->orLike('company_info.company_name', $q)
                ->orLike('company_info.company_room', $q)
                ->groupEnd();
        }

        $builder->groupBy('contract_info.id')
            ->orderBy('contract_info.contract_day', 'DESC');

        return $builder->paginate($perPage, 'thismonth');
    }

    // 계약 정보 선택 삭제
    public function deleteContracts(int $companyId, array $ids, string $now): bool
    {
        $db = $this->db;
        $db->transBegin();

        try {
            $db->table($this->table)
                ->where('company_id', $companyId)
                ->whereIn('id', $ids)
                ->update([
                    'contract_type' => 9,
                    'deleted_at'    => $now,
                ]);

            $db->transCommit();
            return true;
        } catch (\Throwable $e) {
            $db->transRollback();
            log_message('error', 'softDeleteByIds: {err}', ['err' => $e->getMessage()]);
            return false;
        }
    }
}
