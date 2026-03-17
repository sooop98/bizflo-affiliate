<?php

namespace App\Models;

use CodeIgniter\Model;

class RoomModel extends Model
{
    protected $table = 'room_info';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'room_number',
        'room_type',
        'room_capacity',
        'room_status',
        'user_id',
        'room_area',
        'created_at',
        'updated_at',
        'deleted_at'
    ];
    protected $useTimestamps = true;

    // 룸번호 중복 확인
    public function existsByUserAndNumber(int $userId, string $roomNumber): bool
    {
        return $this->where('user_id', $userId)
            ->where('room_number', $roomNumber)
            ->countAllResults() > 0;
    }

    // 룸 추가
    public function createRoom(int $userId, array $data): bool
    {
        $insert = [
            'room_number'   => $data['room_number'],
            'room_type'     => ($data['room_type'] ?? '') !== '' ? trim((string)$data['room_type']) : null,
            'room_capacity' => ($data['room_capacity'] ?? '') !== '' ? (int)$data['room_capacity'] : null,
            'room_area'   => $data['room_area'],
            'room_status'   => 'E',
            'user_id'       => $userId,
        ];
        return (bool) $this->insert($insert);
    }

    // 룸 리스트 불러오기
    public function listRoom(int $userId): array
    {
        return $this->where('user_id', $userId)->findAll();
    }

    // 룸 수정
    public function updateRoom(int $userId, int $roomId, array $data): array
    {
        $upd = [
            'room_number'   => isset($data['room_number']) && $data['room_number'] !== '' ? trim((string)$data['room_number']) : null,
            'room_type'     => isset($data['room_type'])   && $data['room_type']   !== '' ? trim((string)$data['room_type'])   : null,
            'room_area'     => isset($data['room_area'])   && $data['room_area']   !== '' ? trim((string)$data['room_area'])   : null,
            'room_capacity' => isset($data['room_capacity']) && $data['room_capacity'] !== '' ? (int)$data['room_capacity'] : null,
        ];

        try {
            $ok = $this->where('id', $roomId)
                ->where('user_id', $userId)   // 로그인 한 유저가 등록한 방인지 확인
                ->set($upd)
                ->update();

            if (!$ok) {
                return ['ok' => false, 'error' => 'db'];
            }

            return $this->db->affectedRows() > 0
                ? ['ok' => true, 'error' => null]
                : ['ok' => false, 'error' => 'forbidden_or_nochange'];
        } catch (\CodeIgniter\Database\Exceptions\DatabaseException $e) {
            if (strpos($e->getMessage(), 'Duplicate') !== false || $e->getCode() === 1062) {
                return ['ok' => false, 'error' => 'duplicate'];
            }
            return ['ok' => false, 'error' => 'db'];
        }
    }

    // 룸 삭제
    public function deleteRoom(int $userId, int $roomId): array
    {
        $this->where('id', $roomId)
            ->where('user_id', $userId)
            ->where('room_status !=', 'F');

        $ok = $this->delete(); // useSoftDeletes=true면 deleted_at 갱신

        if ($ok && $this->db->affectedRows() > 0) {
            return ['ok' => true, 'error' => null];
        }

        $row = $this->where('id', $roomId)
            ->where('user_id', $userId)
            ->first();

        // 룸 입주중(F)이면 삭제 불가
        if (($row['room_status'] ?? null) === 'F') {
            return ['ok' => false, 'error' => 'blocked'];
        }

        // 기타 DB 문제
        return ['ok' => false, 'error' => 'db'];
    }

    // 상주 업체 목록
    public function getResideCompanyList(string $sort = 'room_number', string $order = 'asc', int $perPage = 10, array $filters = [], ?int $userId = null)
    {
        $sortMap = [
            'room_number'    => 'room_info.room_number',
            'company_room'   => 'ci.company_room',
            'company_name'   => 'ci.company_name',
            'end_contract'   => 'ct.end_contract',
            'contract_month' => 'ct.contract_month',
            'contract_money' => 'ct.contract_money',
            'updated_at'     => 'ci.updated_at',
            'id'             => 'room_info.id',
        ];
        $sortCol = $sortMap[$sort] ?? 'room_info.room_number';
        $order   = strtolower($order) === 'desc' ? 'DESC' : 'ASC';

        // 최신 계약: contract_day DESC, 동일일자면 id DESC
        $latestIds = $this->db->table('contract_info t')
            ->select('t.company_id, MAX(t.id) AS max_id')
            ->join(
                '(SELECT company_id, MAX(contract_day) AS max_day FROM contract_info GROUP BY company_id) d',
                'd.company_id = t.company_id AND d.max_day = t.contract_day',
                'inner'
            )
            ->groupBy('t.company_id');
        $latestIdsSql = $latestIds->getCompiledSelect(false);

        $lastSub = $this->db->table('contract_info ci2')
            ->select('ci2.*')
            ->join("($latestIdsSql) lid", 'lid.company_id = ci2.company_id AND lid.max_id = ci2.id', 'inner');
        $lastSql = $lastSub->getCompiledSelect(false);

        $builder = $this->select([
            'room_info.*',
            'ci.id AS company_id',
            'ci.user_id',
            'ci.company_name',
            'ci.company_status',
            'ci.company_occupancy',
            'ci.company_number',
            'ci.company_type',
            'ci.company_item',
            'ci.company_industry',
            'ci.company_businessnum',
            'ci.corporation_number',
            'ci.company_room',
            'ci.ceo_name',
            'ci.ceo_number',
            'ci.company_address',
            'floor_no',
            'security_deposit',
            'maintenance_fee',
            'ci.memo',
            'ci.updated_at',
            'ct.contract_type',
            'ct.start_contract',
            'ct.end_contract',
            'ct.contract_day',
            'ct.contract_money',
            'ct.contract_month',
            'ct.payment_method',
            'ct.coalition_company',
            'ct.document_type',
            'ct.payment_receipt',
            'ct.payment_day',
            'ct.sales_type',
            'ct.intro_money'
        ])
            ->join('company_info ci', 'ci.room_id = room_info.id', 'left')
            ->join("($lastSql) ct", 'ct.company_id = ci.id', 'left');

        // 로그인 한 아이디가 등록한 룸만
        if ($userId) {
            $builder->where('room_info.user_id', $userId);
        }

        // 상주 업체만, 공실도 포함
        if (!empty($filters['company_occupancy']) && strtoupper($filters['company_occupancy']) === 'Y') {
            $builder->groupStart()
                ->where('ci.company_status !=', 9) // 삭제 업체 제외
                ->where('ci.company_occupancy', 'Y')  // 상주 업체
                ->orWhere('ci.id IS NULL')            // 공실
                ->groupEnd();
        }

        // 검색
        $keyword = trim((string)($filters['keyword'] ?? ''));
        if ($keyword !== '') {
            $builder->groupStart()
                ->like('ci.company_name', $keyword)        // 사업자명
                ->orLike('ci.ceo_name', $keyword)          // 대표자명
                ->orLike('room_info.room_number', $keyword) // 호수
                ->groupEnd();
        }

        $builder->orderBy($sortCol, $order);

        $results = $builder->paginate($perPage);

        // 담당자 3명까지 조회 가능
        $companyIds = array_values(array_filter(array_column($results, 'company_id')));
        $staffByCompany = [];
        if ($companyIds) {
            $staffRows = $this->db->table('company_staff')
                ->select('company_id, costaff_name, costaff_email, costaff_mobile, created_at')
                ->whereIn('company_id', $companyIds)
                ->orderBy('company_id', 'ASC')
                ->orderBy('created_at', 'ASC')
                ->get()->getResultArray();

            foreach ($staffRows as $r) {
                $cid = (int)$r['company_id'];
                if (!isset($staffByCompany[$cid])) $staffByCompany[$cid] = [];
                if (count($staffByCompany[$cid]) < 3) $staffByCompany[$cid][] = $r;
            }
        }

        foreach ($results as &$row) {
            $cid    = (int)($row['company_id'] ?? 0);
            $staffs = $cid && isset($staffByCompany[$cid]) ? $staffByCompany[$cid] : [];
            for ($i = 0; $i < 3; $i++) {
                $row["costaff_name_" . ($i + 1)]   = $staffs[$i]['costaff_name']   ?? '';
                $row["costaff_email_" . ($i + 1)]  = $staffs[$i]['costaff_email']  ?? '';
                $row["costaff_mobile_" . ($i + 1)] = $staffs[$i]['costaff_mobile'] ?? '';
            }
        }
        unset($row);

        return $results;
    }

    // 상주 업체 신규 등록 모달
    public function resideModal(int $userId): array
    {
        return $this->where('room_status', 'E') // 사용 가능한 룸만
            ->where('user_id', $userId)
            ->findAll();
    }

    // 상주 업체 정보 삭제 시 룸 공실로 전환
    public function markVacant(int $roomId, string $vacantCode = 'E'): bool
    {
        return (bool) $this->update($roomId, [
            'room_status' => $vacantCode,
            'updated_at'  => date('Y-m-d H:i:s'),
        ]);
    }
}
