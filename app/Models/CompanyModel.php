<?php

namespace App\Models;

use CodeIgniter\Model;

class CompanyModel extends Model
{
    protected $table = 'company_info';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'room_id',
        'user_id',
        'company_name',
        'company_type',
        'company_occupancy',
        'company_room',
        'company_status',
        'company_businessnum',
        'corporation_number',
        'ceo_name',
        'company_number',
        'ceo_number',
        'company_item',
        'company_industry',
        'company_address',
        'room_number',
        'resident_back',
        'floor_no',
        'security_deposit',
        'maintenance_fee',
        'memo',
        'created_at',
        'updated_at',
        'deleted_at'
    ];
    public $timestamps = false;
    protected $useSoftDeletes = true;
    protected $deletedField   = 'deleted_at';

    // 비상주 업체 목록
    public function getVirtualCompanyList(array $search = [], string $sort = 'company_info.id', string $order = 'DESC', int $perPage = 10, ?int $userId = null)
    {
        // 목록에서 계약 정보 노출은 가장 최신계약만 나오도록
        $contractSub = $this->db->table('contract_info ci1')
            ->select('*')
            ->where('ci1.id = (SELECT MAX(id) FROM contract_info ci2 WHERE ci2.company_id = ci1.company_id)');

        $builder = $this->select('
            company_info.id AS company_id,
            company_info.company_name,
            company_info.company_type,
            company_info.company_occupancy,
            company_info.company_room,
            company_info.company_status,
            company_info.company_businessnum,
            company_info.corporation_number,
            company_info.ceo_name,
            company_info.company_number,
            company_info.ceo_number,
            company_info.company_item,
            company_info.company_industry,
            company_info.company_address,
            company_info.floor_no,
            company_info.security_deposit,
            company_info.maintenance_fee,
            company_info.memo,
            company_info.created_at,
            company_info.updated_at,

            contract.contract_id AS contract_identifier,
            contract.contract_day,
            contract.start_contract,
            contract.end_contract,
            contract.contract_month,
            contract.contract_money,
            contract.payment_method,
            contract.payment_day,
            contract.payment_receipt,
            contract.contract_type,
            contract.document_type,
            contract.document_file,
            contract.sales_type,
            contract.intro_money,
            contract.coalition_company
        ')
            ->join("({$contractSub->getCompiledSelect()}) contract", 'contract.company_id = company_info.id', 'left');

        if ($userId !== null) {
            $builder->where('company_info.user_id', $userId);
        }

        // 계약상태가 미수, 종료는 비노출
        $builder->groupStart()
            ->where('contract.contract_type', null)
            ->orWhereNotIn('contract.contract_type', ['5', '6'])
            ->groupEnd();

        // 삭제업체 비노출
        $builder->where('company_info.company_status !=', 9);

        $builder->where('company_info.company_occupancy', 'N'); // 비상주인 업체만 노출

        // 비상주 목록 검색
        $keyword = trim((string)($search['keyword'] ?? ''));
        if ($keyword !== '') {
            $kw        = $this->db->escapeLikeString($keyword);
            $likeParam = '%' . $kw . '%';

            $builder->groupStart()
                ->like('company_info.company_name',  $keyword)   // 사업자명
                ->orLike('company_info.ceo_name',    $keyword)   // 대표자명
                ->orLike('company_info.company_room', $keyword)  // 호수
                ->orWhere(                                                     // 담당자
                    "EXISTS (
                        SELECT 1
                        FROM company_staff cs
                        WHERE cs.company_id = company_info.id
                        AND cs.costaff_name LIKE " . $this->db->escape($likeParam) . "
                    )",
                    null,
                    false
                )
                ->groupEnd();
        }

        $builder->orderBy($sort, (strtoupper($order) === 'DESC' ? 'DESC' : 'ASC'));

        return $builder->paginate($perPage);
    }

    // 비상주 업체 신규 등록 시 회사 고유 번호 (company_number) 등록
    public function generateNextCompanyNumberVirtual(): string
    {
        $builder = $this->db->table('company_info');
        $builder->select("MAX(CAST(SUBSTRING(company_number, 5) AS UNSIGNED)) AS max_num")
            ->like('company_number', 'VCO-', 'after')
            ->where("company_number REGEXP " . $this->db->escape('^VCO-[0-9]{5}$'), null, false);

        $row  = $builder->get()->getRow();
        $next = ($row && $row->max_num !== null) ? ((int)$row->max_num + 1) : 1;

        return 'VCO-' . str_pad((string)$next, 5, '0', STR_PAD_LEFT);
    }

    // 비상주 업체 신규 등록 시 계약 번호 (contract_id) 등록
    public function getNextContractSequenceForBase(string $companyNumber): string
    {
        $builder = $this->db->table('contract_info');
        $regex   = '^' . preg_quote($companyNumber, '/') . '-[0-9]{3}$';

        $builder->select("MAX(CAST(SUBSTRING_INDEX(contract_id, '-', -1) AS UNSIGNED)) AS max_seq")
            ->like('contract_id', $companyNumber . '-', 'after')
            ->where("contract_id REGEXP " . $this->db->escape($regex), null, false);

        $row  = $builder->get()->getRow();
        $next = ($row && $row->max_seq !== null) ? ((int)$row->max_seq + 1) : 1;

        return str_pad((string)$next, 3, '0', STR_PAD_LEFT);
    }

    // 비상주 업체 신규 등록
    public function registerVirtual(array $company, array $contract, array $staffs): bool
    {
        $this->db->transBegin();

        try {
            // 호수 중복 체크
            if (!empty($company['company_room'])) {
                $dup = $this->builder()
                    ->select('id')
                    ->where('user_id', $company['user_id'])
                    ->where('company_room', $company['company_room'])
                    ->where('deleted_at', null)
                    ->groupStart()
                    ->where('company_status !=', 9)       // 삭제 처리된 업체 제외
                    ->groupEnd()
                    ->get(1)->getRowArray();

                if ($dup) {
                    throw new \RuntimeException('이미 등록된 호수');
                }
            }
            // 회사 저장
            $companyId = $this->insert($company, true);
            if (! $companyId) {
                throw new \RuntimeException('회사 저장 실패');
            }

            // 계약번호 생성
            $seq = $this->getNextContractSequenceForBase($company['company_number']);
            $contract['company_id']  = $companyId;
            $contract['contract_id'] = "{$company['company_number']}-{$seq}";

            // 계약 저장
            $contractModel = new ContractModel($this->db);
            if (! $contractModel->insert($contract, true)) {
                throw new \RuntimeException('계약 저장 실패');
            }

            // 담당자 저장
            if (! empty($staffs)) {
                $staffModel = new CompanyStaffModel($this->db);
                foreach ($staffs as &$s) {
                    $s['company_id'] = $companyId;
                }
                if ($staffModel->insertBatch($staffs) === false) {
                    throw new \RuntimeException('담당자 저장 실패');
                }
            }

            $this->db->transCommit();
            return true;
        } catch (\Throwable $e) {
            $this->db->transRollback();
            log_message('error', 'CompanyModel::registerVirtual failed: ' . $e->getMessage());
            return false;
        }
    }


    // 비상주 업체 상세보기
    public function detailVirtual(int $id, ?string $contractStatus = null): ?array
    {
        // 1) 회사 기본 정보 (없으면 null)
        $company = $this->asArray()->where('id', $id)->first();
        if (!$company) {
            return null;
        }

        // 2) 담당자 목록
        $staffs = $this->db->table('company_staff')
            ->where('company_id', $id)
            ->orderBy('id', 'ASC')
            ->get()->getResultArray();

        // 3) 계약 목록 (필터 적용)
        $cqb = $this->db->table('contract_info')
            ->where('company_id', $id)
            ->where('contract_type !=', 9);
        if ($contractStatus !== null && $contractStatus !== '') {
            $cqb->where('contract_type', $contractStatus);
        }
        $contracts = $cqb->orderBy('contract_id', 'ASC')->get()->getResultArray();

        // 4) 최신 계약 (created_at 기준)
        $latestContract = $this->db->table('contract_info')
            ->where('company_id', $id)
            ->orderBy('created_at', 'DESC')
            ->limit(1)
            ->get()->getRowArray();

        return [
            'company'            => $company,
            'staffs'             => $staffs,
            'contracts'          => $contracts,
            'latestContract'     => $latestContract,
            'latestContractType' => $latestContract['contract_type'] ?? null,
        ];
    }

    // 비상주 상세페이지 업체 수정
    public function updateVirtual(int $companyId, array $company, array $staffs, array $contracts, array $contractTop = [])
    {
        $toInt = static function ($v) {
            if ($v === null || $v === '') return null;
            return (int) preg_replace('/[^\d-]/', '', (string) $v);
        };

        $db = $this->db;
        $db->transBegin();

        try {
            $companyRow = $this->asArray()->where('id', $companyId)->first();
            if (!$companyRow) {
                throw new \RuntimeException('회사 없음');
            }

            // 업데이트
            if (!empty($company)) {
                $company['updated_at'] = $company['updated_at'] ?? date('Y-m-d H:i:s');
                $db->table('company_info')->where('id', $companyId)->update($company);
            }

            // 담당자 부분
            $db->table('company_staff')->where('company_id', $companyId)->delete();
            if (!empty($staffs)) {
                foreach ($staffs as &$s) {
                    if (empty($s['costaff_name'])) continue;
                    $s['company_id'] = $companyId;
                    $s['created_at'] = $s['created_at'] ?? date('Y-m-d H:i:s');
                }
                // 빈 항목 제거
                $staffs = array_values(array_filter($staffs, fn($s) => !empty($s['costaff_name'])));
                if ($staffs) {
                    $db->table('company_staff')->insertBatch($staffs);
                }
            }

            // 계약 수정
            $contractTbl = $db->table('contract_info');

            foreach ((array)$contracts as $row) {
                $rowId = $row['id'] ?? null;
                if (!is_numeric($rowId) || (int)$rowId <= 0) {
                    continue;
                }
                $rowId = (int)$rowId;

                $existing = $contractTbl
                    ->select('id, contract_type')
                    ->where('id', $rowId)
                    ->where('company_id', $companyId)
                    ->get()->getRowArray();

                if (!$existing) {
                    throw new \RuntimeException("권한 없는 계약 수정 시도: {$rowId}");
                }

                $payload = [
                    'contract_type'     => $row['contract_type']     ?? null,
                    'contract_day'      => $row['contract_day']      ?? null,
                    'start_contract'    => $row['start_contract']    ?? null,
                    'end_contract'      => $row['end_contract']      ?? null,
                    'contract_month'    => $toInt($row['contract_month'] ?? null),
                    'contract_money'    => $toInt($row['contract_money'] ?? null),
                    'payment_method'    => $row['payment_method']    ?? null,
                    'payment_receipt'   => $row['payment_receipt']   ?? null,
                    'payment_day'       => $row['payment_day']       ?? null,
                    'sales_type'        => $row['sales_type']        ?? null,
                    'intro_money'       => $toInt($row['intro_money'] ?? null),
                    'coalition_company' => $row['coalition_company'] ?? null,
                    'document_type'     => $row['document_type']     ?? null,
                    'updated_at'        => date('Y-m-d H:i:s'),
                ];
                if (array_key_exists('document_file', $row)) {
                    $payload['document_file'] = $row['document_file'];
                }
                // 미수(6)로 변경될 때 미수 등록일 설정
                $oldType = (int) ($existing['contract_type'] ?? 0);
                $newType = isset($row['contract_type']) ? (int) $row['contract_type'] : $oldType;
                if ($oldType !== 6 && $newType === 6) {
                    $payload['receivable_date'] = date('Y-m-d');
                }

                $contractTbl
                    ->where('id', $rowId)
                    ->where('company_id', $companyId)
                    ->update($payload);
            }
            // 상단 업체명 옆 계약 상태(최신 계약 타입 변경)
            if (!empty($contractTop['contract_type'])) {
                $latest = $contractTbl
                    ->select('id')
                    ->where('company_id', $companyId)
                    ->orderBy('created_at', 'DESC')
                    ->limit(1)
                    ->get()->getRowArray();
                if ($latest) {
                    $contractTbl->where('id', (int)$latest['id'])
                        ->update(['contract_type' => (int)$contractTop['contract_type']]);
                }
            }

            $db->transCommit();
            return true;
        } catch (\Throwable $e) {
            $db->transRollback();
            log_message('error', 'CompanyModel::updateVirtual failed: ' . $e->getMessage());
            return false;
        }
    }

    // 상주 업체 신규 등록
    public function registerReside(array $data): bool
    {
        $db = $this->db;
        $db->transBegin();

        try {
            $ok1 = $db->table('company_info')->insert($data['company']);
            if (!$ok1) {
                $err = $db->error();
                throw new \RuntimeException('company insert fail: ' . $err['message']);
            }
            $companyId = $db->insertID();

            // 2) contract_info
            $contract = $data['contract'];
            $contract['company_id'] = $companyId;

            $ok2 = $db->table('contract_info')->insert($contract);
            if (!$ok2) {
                $err = $db->error();
                throw new \RuntimeException('contract insert fail: ' . $err['message']);
            }

            if (!empty($data['staffs'])) {
                foreach ($data['staffs'] as &$s) {
                    $s['company_id'] = $companyId;
                    $s['created_at'] = $s['created_at'] ?? date('Y-m-d H:i:s');
                }
                $ok3 = $db->table('company_staff')->insertBatch($data['staffs']);
                if (!$ok3) {
                    $err = $db->error();
                    throw new \RuntimeException('staff insert fail: ' . $err['message']);
                }
            }

            // 룸 입주중 상태로 변경 (F)
            $ok4 = $db->table('room_info')
                ->where('id', $data['company']['room_id'])
                ->update(['room_status' => 'F', 'updated_at' => date('Y-m-d H:i:s')]);
            if (!$ok4) {
                $err = $db->error();
                throw new \RuntimeException('room update fail: ' . $err['message']);
            }

            $db->transCommit();
            return true;
        } catch (\Throwable $e) {
            $db->transRollback();
            //log_message('error', 'registerReside failed: '.$e->getMessage());
            if (method_exists($db, 'getLastQuery')) {
                log_message('error', 'last query: ' . $db->getLastQuery());
            }
            return false;
        }
    }

    // 상주 업체 상세 보기
    public function detailReside(int $companyId, int $userId, ?string $status, bool $includeRooms): array
    {
        // 1) 회사 + 현재 룸 정보
        $company = $this->select('company_info.*, room_info.room_number, room_info.room_type, room_info.room_status')
            ->join('room_info', 'room_info.id = company_info.room_id', 'left')
            ->where('company_info.id', $companyId)
            ->where('company_info.company_occupancy', 'Y')
            ->first();

        if (!$company) {
            return [null, [], null, [], []];
        }

        // 2) 담당자 목록
        $staffs = $this->db->table('company_staff')
            ->where('company_id', $companyId)
            ->orderBy('id', 'ASC')
            ->get()
            ->getResultArray();

        // 3) 계약 목록 (+ 상태 필터)
        $qb = $this->db->table('contract_info')
            ->where('company_id', $companyId)
            ->where('contract_type !=', 9)
            ->orderBy('contract_id', 'ASC');

        if (!empty($status)) {
            $qb->where('contract_type', $status);
        }

        $contracts = $qb->get()->getResultArray();

        // 4) 최신 계약
        $latest = $this->db->table('contract_info')
            ->where('company_id', $companyId)
            ->orderBy('contract_day', 'DESC')
            ->orderBy('id', 'DESC')
            ->get()
            ->getRowArray();

        // 5) 공실 + 현재 업체 사용중인 룸 (수정 시 필요)
        $roomList = [];
        if ($includeRooms) {
            $roomList = $this->db->table('room_info')
                ->where('user_id', $userId)
                ->groupStart()
                ->where('room_status', 'E')               // 공실
                ->orWhere('id', $company['room_id'])      // 현재 업체 방
                ->groupEnd()
                ->orderBy('room_number', 'ASC')
                ->get()
                ->getResultArray();
        }

        return [$company, $contracts, $latest, $staffs, $roomList];
    }

    // 상주 업체 수정
    public function updateReside(int $companyId, array $data): bool
    {
        $db = $this->db;
        $db->transBegin();

        try {
            // 기존 회사 정보
            $original = $this->find($companyId);
            if (!$original || ($original['company_occupancy'] ?? '') !== 'Y') {
                throw new \RuntimeException('상주 업체가 아니거나 존재하지 않음');
            }
            $originalRoomId = $original['room_id'] ?? null;
            $newRoomId      = $data['room_id'] ?? null;

            // 1) 회사 업데이트
            if (!empty($data['company'])) {
                if ($this->update($companyId, $data['company']) === false) {
                    throw new \RuntimeException('회사 업데이트 실패');
                }
            }

            // 1-1) 방 이동: 기존 방 → E(공실), 새 방 → F(입주중)
            if ((string)$originalRoomId !== (string)$newRoomId) {
                $roomTbl = $db->table('room_info');
                if (!empty($originalRoomId)) {
                    $roomTbl->where('id', $originalRoomId)->update([
                        'room_status' => 'E', // 공실
                        'updated_at'  => date('Y-m-d H:i:s'),
                    ]);
                }
                if (!empty($newRoomId)) {
                    $roomTbl->where('id', $newRoomId)->update([
                        'room_status' => 'F', // 입주중
                        'updated_at'  => date('Y-m-d H:i:s'),
                    ]);
                }
            }

            // 2) 담당자 전량 교체
            $db->table('company_staff')->where('company_id', $companyId)->delete();
            if (!empty($data['staffs'])) {
                foreach ($data['staffs'] as &$s) {
                    $s['company_id'] = $companyId;
                }
                $db->table('company_staff')->insertBatch($data['staffs']);
            }

            // 3) 계약 수정 (id 있는 행만)
            if (!empty($data['contracts']) && is_array($data['contracts'])) {
                $contractTbl = $db->table('contract_info');

                foreach ($data['contracts'] as $row) {
                    $rowId = (int) $row['id'];
                    if ($rowId <= 0) continue;

                    $payload = $row;
                    unset($payload['id']); // PK 분리

                    // 미수(6)면 미수 등록일 오늘
                    if (($payload['contract_type'] ?? null) === 6) {
                        $payload['receivable_date'] = date('Y-m-d');
                    }

                    // 종료(5)면 room_id 해제 + 해당 방을 공실(E)
                    if (($payload['contract_type'] ?? null) === 5) {
                        $curr       = $this->find($companyId);
                        $currRoomId = $curr['room_id'] ?? null;

                        $this->update($companyId, [
                            'room_id'    => null,
                            'updated_at' => date('Y-m-d H:i:s'),
                        ]);

                        if ($currRoomId) {
                            $db->table('room_info')->where('id', $currRoomId)->update([
                                'room_status' => 'E', // 공실
                                'updated_at'  => date('Y-m-d H:i:s'),
                            ]);
                        }
                    }

                    if ($payload) {
                        $ok = $contractTbl
                            ->where('id', $rowId)
                            ->where('company_id', $companyId)
                            ->update($payload);
                        if ($ok === false) {
                            throw new \RuntimeException("계약 업데이트 실패: {$rowId}");
                        }
                    }
                }
            }
            $db->transCommit();
            return true;
        } catch (\Throwable $e) {
            $db->transRollback();
            log_message('error', 'CompanyModel::updateReside failed: ' . $e->getMessage());
            return false;
        }
    }

    // 상주 업체 신규 등록 시 업체 고유번호 생성
    public function generateNextCompanyNumberReside(string $prefix = 'VCO-', int $width = 5): string
    {
        $start = strlen($prefix) + 1;

        $row = $this->db->query(
            "SELECT LPAD(COALESCE(MAX(CAST(SUBSTRING(company_number, ?) AS UNSIGNED)), 0) + 1, ?, '0') AS next
             FROM {$this->table}
             WHERE company_number LIKE ?",
            [$start, $width, $prefix . '%']
        )->getRowArray();

        $next = $row['next'] ?? str_pad('1', $width, '0', STR_PAD_LEFT);
        return $prefix . $next;
    }

    // 연장 업체 관리 목록
    public function getExtensionCompanyList(array $filters, int $perPage = 10, ?int $userId = null)
    {
        // 업체 별 가장 최신 계약 종료일
        $latestSql = $this->db->table('contract_info')
            ->select('company_id, MAX(end_contract) AS max_end')
            ->groupBy('company_id')
            ->getCompiledSelect();

        $this->select("
            company_info.id AS company_id,
            company_info.company_name,
            company_info.company_type,
            company_info.company_room,
            company_info.company_status,
            company_info.company_occupancy,
            company_info.user_id,
            company_info.memo,
            company_info.floor_no,
            company_info.security_deposit,
            company_info.maintenance_fee,

            ri.room_status,     
            ri.room_type,       

            ci.contract_id,
            ci.contract_day,
            ci.start_contract,
            ci.end_contract,
            ci.contract_month,
            ci.contract_money,
            ci.payment_method,
            ci.payment_receipt,
            ci.contract_type,
            ci.sales_type,
            ci.document_type
        ");

        $this->join('contract_info ci', 'ci.company_id = company_info.id', 'inner')
            ->join('room_info ri', 'ri.id = company_info.room_id', 'left')
            ->join("($latestSql) lc", 'lc.company_id = ci.company_id AND ci.end_contract = lc.max_end', 'inner', false);

        // 로그인 사용자 제한
        if ($userId !== null) {
            $this->where('company_info.user_id', $userId);
        }

        // 삭제 업체 제외
        $this->groupStart()
            ->where('company_info.company_status !=', 9)
            ->groupEnd();

        // 종료, 삭제 계약 제외
        $this->whereNotIn('ci.contract_type', [5, 9]);

        // 기간(종료일) 필터
        if (!empty($filters['start_range'])) {
            $this->where('ci.end_contract >=', $filters['start_range']);
        }
        if (!empty($filters['end_range'])) {
            $this->where('ci.end_contract <=', $filters['end_range']);
        }

        // 회사 타입 필터
        if (!empty($filters['company_type'])) {
            $this->where('company_info.company_type', $filters['company_type']);
        }

        if (isset($filters['company_occupancy']) && $filters['company_occupancy'] !== '') {
            $occ = strtoupper(trim((string)$filters['company_occupancy']));
            if ($occ === 'Y') {
                $this->where('company_info.company_occupancy', 'Y');
            } elseif ($occ === 'N') {
                $this->where('company_info.company_occupancy', 'N');
            }
        }

        // 검색         
        $keyword = trim((string)($filters['keyword'] ?? ''));
        if ($keyword !== '') {
            $escaped = $this->db->escapeLikeString($keyword);
            $like    = '%' . $escaped . '%';
            $this->groupStart()
                ->like('company_info.company_name', $keyword)   // 사업자명
                ->orLike('company_info.ceo_name', $keyword)       // 대표자명
                ->orLike('company_info.company_room', $keyword)   // 호수
                ->orWhere("EXISTS (SELECT 1 FROM company_staff cs WHERE cs.company_id = company_info.id         
                                    AND cs.costaff_name LIKE " . $this->db->escape($like) . ")", null, false)   // 담당자
                ->groupEnd();
        }

        // 정렬: 종료일 임박 우선
        $this->orderBy('ci.end_contract', 'ASC')
            ->orderBy('company_info.company_name', 'ASC');

        return $this->paginate($perPage);
    }

    // 종료 업체 관리    
    public function getTerminatedList($perPage = 10, ?string $keyword = null, ?int $userId = null)
    {
        $builder = $this->select('
        company_info.id AS company_id,
        company_info.memo,
        company_info.company_room,
        company_info.company_name,
        company_info.company_occupancy,
        company_info.ceo_name,
        company_info.ceo_number,
        company_info.company_type,
        company_info.company_item,
        company_info.company_industry,
        company_info.company_address,
        company_info.company_businessnum,
        company_info.corporation_number,
        company_info.company_number,
        company_info.updated_at,
        company_info.floor_no,
        company_info.security_deposit,
        company_info.maintenance_fee,
        
        contract_info.start_contract,
        contract_info.end_contract,
        contract_info.contract_month,
        contract_info.contract_money,
        contract_info.contract_type,
        contract_info.payment_day,
        contract_info.payment_method,
        contract_info.payment_receipt,
        contract_info.sales_type,
        contract_info.intro_money,
        contract_info.document_type,
        contract_info.coalition_company,
        
        room_info.room_number,
        room_info.room_type,
        room_info.room_status
    ')
            ->join('contract_info', 'contract_info.company_id = company_info.id', 'left')
            ->join('room_info', 'room_info.id = company_info.room_id', 'left')
            ->where('contract_info.contract_type', '5')
            ->groupBy('company_info.id');

        // 로그인한 사용자로 필터링
        if (!is_null($userId)) {
            $builder->where('company_info.user_id', $userId);
        }

        // 삭제 업체 제외
        $builder->groupStart()
            ->where('company_info.company_status !=', 9)
            ->groupEnd();

        // 검색 조건
        $kw = trim((string)$keyword);
        if ($kw !== '') {
            $escaped = $this->db->escapeLikeString($kw);
            $like    = '%' . $escaped . '%';

            $builder->groupStart()
                ->like('company_info.company_name',  $kw)  // 사업자명
                ->orLike('company_info.ceo_name',    $kw)  // 대표자명
                ->orLike('company_info.company_room', $kw)  // 호수
                ->orWhere(                                               // 담당자
                    "EXISTS (
                        SELECT 1
                        FROM company_staff cs
                        WHERE cs.company_id = company_info.id
                        AND cs.costaff_name LIKE " . $this->db->escape($like) . "
                    )",
                    null,
                    false
                )
                ->groupEnd();
        }

        return $builder->orderBy('company_info.id', 'desc')->paginate($perPage);
    }

    // 업체 관리 리스트 메모 모달 가져오기
    public function getCompanyById(int $id, int $userId): ?array
    {
        return $this->asArray()
            ->select('id, company_name, memo')
            ->where('id', $id)
            ->where('user_id', $userId)
            ->first() ?: null;
    }

    // 메모 수정
    public function updateCompanyMemo(int $companyId, int $userId, string $memo): bool
    {
        $builder = $this->db->table('company_info');

        $ok = $builder
            ->set('memo', $memo)
            ->set('updated_at', date('Y-m-d H:i:s'))
            ->where('id', $companyId)
            ->where('user_id', $userId)
            ->limit(1)
            ->update();

        return (bool) $ok;
    }

    // 미수 업체 리스트
    public function getReceivableList($perPage = 10, ?string $keyword = null, ?int $userId = null)
    {
        $builder = $this->select('
        company_info.id AS company_id,
        company_info.company_name,
        company_info.company_type,
        company_info.company_occupancy,
        company_info.company_room,
        company_info.company_status,
        company_info.company_businessnum,
        company_info.corporation_number,
        company_info.ceo_name,
        company_info.company_number,
        company_info.ceo_number,
        company_info.company_item,
        company_info.company_industry,
        company_info.company_address,
        company_info.memo,
        company_info.floor_no,
        company_info.security_deposit,
        company_info.maintenance_fee,
        company_info.created_at,
        company_info.updated_at,

        contract_info.contract_id,
        contract_info.contract_day,
        contract_info.start_contract,
        contract_info.end_contract,
        contract_info.contract_month,
        contract_info.contract_money,
        contract_info.payment_method,
        contract_info.payment_day,
        contract_info.payment_receipt,
        contract_info.contract_type,
        contract_info.document_type,
        contract_info.document_file,
        contract_info.sales_type,
        contract_info.intro_money,
        contract_info.coalition_company,
        contract_info.receivable_date,
        
        room_info.room_number,
        room_info.room_type,
        room_info.room_status
    ')
            ->join('contract_info', 'contract_info.company_id = company_info.id', 'left')
            ->join('room_info', 'room_info.id = company_info.room_id', 'left')
            ->where('contract_info.contract_type', '6')
            ->groupBy('company_info.id');

        // 로그인한 사용자로 필터링
        if (!is_null($userId)) {
            $builder->where('company_info.user_id', $userId);
        }

        // 삭제 업체 제외
        $builder->groupStart()
            ->where('company_info.company_status !=', 9)
            ->groupEnd();

        // 검색 조건
        $kw = trim((string) $keyword);
        if ($kw !== '') {
            $escaped = $this->db->escapeLikeString($kw);
            $like    = '%' . $escaped . '%';

            $builder->groupStart()
                ->like('company_info.company_name', $kw)        // 사업자명
                ->orLike('company_info.ceo_name',   $kw)        // 대표자명
                ->orLike('company_info.company_room', $kw)      // 비상주 호수
                ->orWhere(                                                    // 담당자
                    "EXISTS (
                        SELECT 1
                        FROM company_staff cs
                        WHERE cs.company_id = company_info.id
                        AND cs.costaff_name LIKE " . $this->db->escape($like) . "
                    )",
                    null,
                    false
                )
                ->groupEnd();
        }

        return $builder->orderBy('company_info.id', 'desc')->paginate($perPage);
    }

    // 비상주 엑셀 업로드 호수 중복 여부
    public function getExistingRoomsNorm(int $userId, array $roomsNorm): array
    {
        if (empty($roomsNorm)) return [];
        helper('excel');

        $roomsNorm = array_values(array_unique(array_map('xl_norm_room', $roomsNorm)));
        $want = array_flip($roomsNorm); 

        $rows = $this->db->table($this->table)
            ->select('company_room')
            ->where('user_id', $userId)
            ->where('deleted_at IS NULL', null, false) // 미삭제만
            ->where('company_status !=', 9)            // 삭제 업체 제외
            ->get()->getResultArray();

        $out = [];
        foreach ($rows as $r) {
            $norm = xl_norm_room($r['company_room'] ?? '');
            if ($norm !== '' && isset($want[$norm])) {
                $out[$norm] = true;
            }
        }
        return $out;
    }

    // 비상주 엑셀 업로드
    public function importVirtualFromParsed(array $parsed, int $userId): array
    {
        helper('excel');

        // DB 중복 조회
        $existing = $this->getExistingRoomsNorm($userId, $parsed['roomsNorm'] ?? []);

        $staffModel    = new CompanyStaffModel($this->db);
        $contractModel = new ContractModel($this->db);

        $inserted       = 0;
        $keyToId        = [];   
        $seenInFile     = []; 
        $errorsCompany  = [];
        $errorsContract = [];

        $this->db->transBegin();

        try {
            // 1) 회사 + 담당자 저장
            foreach ($parsed['companies'] as $c) {
                $roomNorm = $c['roomNorm'];

                if (isset($existing[$roomNorm]) || isset($seenInFile[$roomNorm])) {
                    $errorsCompany[] = ['row' => $c['rowNo'], 'reason' => '중복: 호수(DB 또는 파일 내)'];
                    continue;
                }

                // 회사 insert
                $companyData = $c['company'] + [
                    'user_id'    => $userId,
                    'created_at' => date('Y-m-d H:i:s'),
                ];
                $companyId = $this->insert($companyData, true);
                if (!$companyId) {
                    throw new \RuntimeException('회사 저장 실패');
                }

                $inserted++;
                $seenInFile[$roomNorm]  = true;
                $keyToId[$c['key']]     = $companyId;

                // 담당자 insert
                foreach ($c['staffs'] as $s) {
                    $ok = $staffModel->insert([
                        'company_id'     => $companyId,
                        'costaff_name'   => $s['name'],
                        'costaff_email'  => $s['email'],
                        'costaff_mobile' => $s['mobile'],
                        'created_at'     => date('Y-m-d H:i:s'),
                    ]);
                    if ($ok === false) {
                        throw new \RuntimeException('담당자 저장 실패');
                    }
                }
            }

            // 2) 계약 저장
            foreach ($parsed['contracts'] as $ct) {
                $companyId = $keyToId[$ct['key']] ?? null;
                if (!$companyId) {
                    $errorsContract[] = ['row' => $ct['rowNo'], 'reason' => '형식 오류: 시트1과 업체 매칭 실패'];
                    continue;
                }

                $ok = $contractModel->insert($ct['data'] + [
                    'company_id' => $companyId,
                    'created_at' => date('Y-m-d H:i:s'),
                ]);
                if ($ok === false) {
                    throw new \RuntimeException('계약 저장 실패');
                }
            }

            // 3) 에러 있으면 전체 롤백 후 상세 반환
            if ($errorsCompany || $errorsContract) {
                $this->db->transRollback();
                return [
                    'ok'             => false,
                    'errorsCompany'  => $errorsCompany,
                    'errorsContract' => $errorsContract,
                ];
            }

            $this->db->transCommit();
            return ['ok' => true, 'inserted' => $inserted];

        } catch (\Throwable $e) {
            $this->db->transRollback();
            return ['ok' => false, 'message' => $e->getMessage()];
        }
    }

    // 상주 업체 엑셀 업로드
    public function importResideFromParsed(array $parsed, int $userId): array
    {
        $db = $this->db;
        $db->transBegin();

        $staffModel    = new \App\Models\CompanyStaffModel($db);
        $contractModel = new \App\Models\ContractModel($db);

        $errorsCompany  = [];
        $errorsContract = [];
        $inserted       = 0;
        $keyToCompanyId = [];

        try {
            // room_number -> id 매핑 (정확 일치)
            $roomRows = $db->table('room_info')
                ->select('id, room_number')
                ->where('user_id', $userId)
                ->get()->getResultArray();

            $roomMap     = []; 
            $roomMapNorm = []; 
            foreach ($roomRows as $r) {
                $raw = trim((string)$r['room_number']);
                $roomMap[$raw] = (int)$r['id'];

                $norm = xl_norm_room($raw);
                $roomMapNorm[$norm] = (int)$r['id'];
            }

            $seenRoomIds = [];

            // 업체 저장
            foreach ($parsed['companies'] as $c) {
                $rowNo       = $c['rowNo'];
                $roomNumber  = trim((string)($c['roomNumber'] ?? ''));   
                $roomNumberN = xl_norm_room($roomNumber);              

                if ($roomNumber === '') {
                    $errorsCompany[] = ['row'=>$rowNo, 'reason'=>'룸번호 누락(시트1)'];
                    continue;
                }

                $roomId = $roomMap[$roomNumber] 
                    ?? ($roomMapNorm[$roomNumberN] ?? null);

                if (!$roomId) {
                    $errorsCompany[] = ['row'=>$rowNo, 'reason'=>"룸번호 매칭 실패: {$roomNumber}"];
                    continue;
                }
                // 해당 룸에 이미 입주중인 업체가 있는지
                $exists = $this->where('user_id', $userId)
                   ->where('room_id', $roomId)
                   ->where('deleted_at IS NULL', null, false)
                   ->groupStart()
                       ->where('company_status', 1)            // 활성
                       ->orWhere('company_occupancy', 'Y')     // 상주
                   ->groupEnd()
                   ->first();

                if ($exists) {
                    $errorsCompany[] = ['row'=>$rowNo, 'reason'=>'중복: 해당 룸번호에 기존 업체가 존재'];
                    continue;
                }

                $activeCompanies = $db->table('company_info')
                    ->select('id, company_room')
                    ->where('user_id', $userId)
                    ->where('deleted_at IS NULL', null, false) // 미삭제만
                    ->where('company_status !=', 9)            // 상태 9(삭제표시) 제외
                    ->get()->getResultArray();

                $companyRoomNormMap = [];
                foreach ($activeCompanies as $rc) {
                    $norm = xl_norm_room($rc['company_room'] ?? '');
                    if ($norm !== '') $companyRoomNormMap[$norm] = (int)$rc['id'];
                }

                // 방 자체가 이미 입주중 표시인지
                $roomRow = $db->table('room_info')->select('room_status')
                            ->where('id', $roomId)->get()->getRowArray();
                if (($roomRow['room_status'] ?? '') === 'F') {
                    $errorsCompany[] = ['row'=>$rowNo, 'reason'=>'중복: 해당 룸번호는 현재 입주중(room_status=F)'];
                    continue;
                }
                if (isset($seenRoomIds[$roomId])) {
                    $errorsCompany[] = ['row'=>$rowNo, 'reason'=>"중복: 동일 룸번호가 파일 내 여러 업체에 매핑됨"];
                    continue;
                }

                $companyData = $c['company'] + [
                    'user_id'    => $userId,
                    'room_id'    => $roomId,
                    'created_at' => date('Y-m-d H:i:s'),
                ];

                $companyId = $this->insert($companyData, true);
                if (!$companyId) {
                    $errorsCompany[] = ['row'=>$rowNo, 'reason'=>"회사 저장 실패(룸번호: {$roomNumber})"];
                    continue;
                }

                // 방 상태: 입주중(F)
                $db->table('room_info')->where('id', $roomId)->update([
                    'room_status' => 'F',
                    'updated_at'  => date('Y-m-d H:i:s'),
                ]);

                $seenRoomIds[$roomId]   = true;
                $keyToCompanyId[$c['key']] = $companyId;
                $inserted++;

                // 담당자
                foreach ($c['staffs'] as $s) {
                    if (empty($s['name'])) continue;
                    $staffModel->insert([
                        'company_id'     => $companyId,
                        'costaff_name'   => $s['name'],
                        'costaff_email'  => $s['email'] ?? null,
                        'costaff_mobile' => $s['mobile'] ?? null,
                        'created_at'     => date('Y-m-d H:i:s'),
                    ]);
                }
            }

            // 계약들 저장
            foreach ($parsed['contracts'] as $ct) {
                $companyId = $keyToCompanyId[$ct['key']] ?? null;
                if (!$companyId) {
                    $errorsContract[] = ['row'=>$ct['rowNo'], 'reason'=>'시트1과 업체 매칭 실패'];
                    continue;
                }
                $ok = $contractModel->insert($ct['data'] + [
                    'company_id' => $companyId,
                    'created_at' => date('Y-m-d H:i:s'),
                ], true);
                if (!$ok) {
                    $errorsContract[] = ['row'=>$ct['rowNo'], 'reason'=>'계약 저장 실패'];
                }
            }

            if ($errorsCompany || $errorsContract) {
                $db->transRollback();
                return ['ok'=>false, 'errorsCompany'=>$errorsCompany, 'errorsContract'=>$errorsContract];
            }

            $db->transCommit();
            return ['ok'=>true, 'inserted'=>$inserted];

        } catch (\Throwable $e) {
            $db->transRollback();
            return ['ok'=>false, 'message'=>$e->getMessage()];
        }
    }

    // 비상주 업체 정보 삭제
    public function companyVirtualDelete(int $companyId, int $userId, string $now): bool
    {
        return (bool) $this->where('id', $companyId)
            ->where('user_id', $userId)
            ->where('deleted_at', null)
            ->set(['company_status' => 9, 'deleted_at' => $now])
            ->update();
    }

    // 본인 소유 룸 확인
    public function getActiveOwned(int $id, int $userId): ?array
    {
        return $this->where('id', $id)
            ->where('user_id', $userId)
            ->where('deleted_at', null)
            ->first();
    }

    // 상주 업체 정보 삭제
    public function softDeleteById(int $id): bool
    {
        return (bool) $this->update($id, [
            'company_status' => 9,
            'deleted_at'     => date('Y-m-d H:i:s'),
            'updated_at'     => date('Y-m-d H:i:s'),
        ]);
    }

    // 룸 연결 해제
    public function detachRoom(int $id): bool
    {
        return (bool) $this->update($id, [
            'room_id'    => null,
            'updated_at' => date('Y-m-d H:i:s'),
        ]);
    }
}
