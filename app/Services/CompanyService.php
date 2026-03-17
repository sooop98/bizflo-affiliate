<?php

namespace App\Services;

use App\Models\CompanyModel;
use App\Models\ContractModel;
use App\Models\RoomModel;
use App\Models\CompanyStaffModel;
use App\Libraries\FileHandler;
use App\Libraries\CompanyExcelReader;
use CodeIgniter\HTTP\Files\UploadedFile;
use CodeIgniter\HTTP\IncomingRequest;
use Config\Database;
use CodeIgniter\Database\Exceptions\DatabaseException;
use PhpOffice\PhpSpreadsheet\IOFactory;

class CompanyService
{
    protected $companyModel;
    protected $staffModel;
    protected $roomModel;
    protected CompanyExcelReader $reader;

    public function __construct()
    {
        $this->companyModel = new CompanyModel();
        $this->staffModel   = new CompanyStaffModel();
        $this->roomModel   = new RoomModel();
        $this->reader = new CompanyExcelReader();
    }


    //비상주 목록 페이지
    public function getVirtualCompanyList(array $search, string $sort, string $order, int $perPage, ?int $userId): array
    {
        $search['company_occupancy'] = $search['company_occupancy'] ?? 'N'; //업체 상태 비상주만

        $sortMap = [
            'start_contract'    => 'contract.start_contract',
            'end_contract'      => 'contract.end_contract',
            'contract_day'      => 'contract.contract_day',
            'company_name'      => 'company_info.company_name',
            'company_room'      => 'company_info.company_room',
            'company_status'    => 'company_info.company_status',
            'created_at'         => 'company_info.created_at',
            'company_id'        => 'company_info.id',
        ];
        $sortCol = $sortMap[$sort] ?? 'company_info.id';
        $orderDir = strtolower($order) === 'desc' ? 'DESC' : 'ASC';

        $companies = $this->companyModel->getVirtualCompanyList($search, $sortCol, $orderDir, $perPage, $userId);
        $pager = $this->companyModel->pager;

        if (!$companies) {
            return [[], $pager];
        }

        // 담당자 조회 추가
        $companiesIds = array_column($companies, 'company_id');
        $staffRows = $this->staffModel
            ->whereIn('company_id', $companiesIds)
            ->orderBy('company_id', 'ASC')
            ->orderBy('created_at', 'ASC')
            ->findAll();

        $bucket = [];
        foreach ($staffRows as $row) {
            $cid = (int)$row['company_id'];
            if (!isset($bucket[$cid])) $bucket[$cid] = [];
            if (count($bucket[$cid]) < 3) {
                $bucket[$cid][] = [
                    'name'  => $row['costaff_name'] ?? '',
                    'email' => $row['costaff_email'] ?? '',
                    'mobile' => $row['costaff_mobile'] ?? '',
                ];
            }
        }

        //조회한 담당자 최대 3명까지 컬럼 추가
        foreach ($companies as &$company) {
            $cid = (int)$company['company_id'];
            $list = $bucket[$cid] ?? [];
            for ($i = 0; $i < 3; $i++) {
                $company['costaff_name_' . ($i + 1)]    = $list[$i]['name'] ?? '';
                $company['costaff_email_' . ($i + 1)]    = $list[$i]['email'] ?? '';
                $company['costaff_mobile_' . ($i + 1)]    = $list[$i]['mobile'] ?? '';
            }
        }
        unset($company);

        return [$companies, $pager];
    }

    // 비상주 업체 신규 등록
    public function registerVirtual(array $post, ?UploadedFile $documentFile, int $userId): bool
    {
        $companyModel  = new CompanyModel();

        // 회사번호 (company_number) 생성
        $companyNumber = $companyModel->generateNextCompanyNumberVirtual();

        // 계약번호 (contract_id) 생성 
        $contractBase = $companyNumber;

        // 파일 업로드
        $uploadedPath = null;
        if ($documentFile && $documentFile->isValid() && ! $documentFile->hasMoved()) {
            $uploadedPath = (new FileHandler())->uploadFile(
                $documentFile,
                'biz_contract',
                ['jpg', 'jpeg', 'png', 'pdf'],
                1024
            );
            if ($uploadedPath === false) {
                return false;
            }
        }

        // 업체 정보
        $company = [
            'user_id'             => $userId,
            'company_name'        => $post['company_name'],
            'company_type'        => $post['company_type'],
            'company_occupancy'   => $post['company_occupancy'] ?? '',
            'company_room'        => $post['company_room'] ?? '',
            'company_businessnum' => $post['company_businessnum'] ?? '',
            'company_number'      => $companyNumber,
            'company_status'      => '1',
            'corporation_number'  => $post['corporation_number'] ?? '',
            'ceo_name'            => $post['ceo_name'] ?? '',
            'ceo_number'          => $post['ceo_number'] ?? '',
            'company_item'        => $post['company_item'] ?? '',
            'company_industry'    => $post['company_industry'] ?? '',
            'company_address'     => $post['company_address'] ?? '',
            'resident_number'     => $post['resident_number'] ?? '',
            'floor_no'            => $post['floor_no'] ?? '',
            'security_deposit'    => $post['security_deposit'] ?? '',
            'maintenance_fee'     => $post['maintenance_fee'] ?? '',
            'memo'                => $post['memo'] ?? '',
            'created_at'          => date('Y-m-d H:i:s'),
        ];

        // 계약 정보
        $contract = [
            'contract_day'      => $post['contract_day'],
            'start_contract'    => $post['start_contract'],
            'end_contract'      => $post['end_contract'],
            'contract_month'    => $post['contract_month'],
            'contract_money'    => preg_replace('/[^0-9]/', '', $post['contract_money']),
            'payment_method'    => $post['payment_method'],
            'payment_day'       => $post['payment_day'] ?? null,
            'payment_receipt'   => $post['payment_receipt'],
            'contract_type'     => $post['contract_type'],
            'document_type'     => $post['document_type'] ?? null,
            'sales_type'        => $post['sales_type'] ?? null,
            'intro_money'       => preg_replace('/[^0-9]/', '', $post['intro_money'] ?? '0'),
            'coalition_company' => $post['coalition_company'] ?? '',
            'created_at'        => date('Y-m-d H:i:s'),
        ];
        if ($uploadedPath !== null) {
            $contract['document_file'] = $uploadedPath;
        }

        // 담당자 정보
        $staffs = [];
        $i = 0;
        while (isset($post["costaff_name_{$i}"])) {
            $name = trim($post["costaff_name_{$i}"]);
            if ($name !== '') {
                $staffs[] = [
                    'costaff_name'   => $name,
                    'costaff_email'  => $post["costaff_email_{$i}"]  ?? '',
                    'costaff_mobile' => $post["costaff_mobile_{$i}"] ?? '',
                    'created_at'     => date('Y-m-d H:i:s'),
                ];
            }
            $i++;
        }

        return $companyModel->registerVirtual($company, $contract, $staffs);
    }

    // 비상주 업체 상세보기
    public function detailVirtual(int $companyId, ?string $contractStatus = null): ?array
    {
        $model = new CompanyModel();
        return $model->detailVirtual($companyId, $contractStatus);
    }

    //비상주 업체 정보 수정
    public function updateVirtual(int $companyId, array $payload): bool
    {
        $model = new CompanyModel();

        $company = array_filter($payload['company'] ?? [], fn($v) => $v !== null);
        $staffs = $payload['staffs'] ?? [];
        $contracts = $payload['contracts'] ?? [];
        $contractTop = $payload['contractTop'] ?? ($payload['contract'] ?? []);

        return $model->updateVirtual(
            $companyId,
            $company,
            $staffs,
            $contracts,
            $contractTop
        );
    }

    // 상주 업체 신규 등록 모달
    public function resideModal(int $userId): array
    {
        return $this->roomModel->resideModal($userId);
    }

    // 상주 업체 신규 등록
    public function registerReside(array $post, ?string $uploadedPath): bool
    {
        // 회사번호 생성
        $companyNumber = $this->companyModel->generateNextCompanyNumberReside('VCO-', 5);
        $toInt = static fn($v) => ($v === null || $v === '') ? null : (int)preg_replace('/[^\d-]/', '', (string)$v);

        // 데이터 가공
        $data = [
            'company' => [
                'user_id'             => auth()->user()->id,
                'company_name'        => $post['company_name']         ?? '',
                'company_type'        => $post['company_type']         ?? null,
                'company_occupancy'   => 'Y',           // 상주
                'company_room'        => $post['company_room']         ?? '',
                'room_id'             => $post['room_id'],
                'company_number'      => $companyNumber,
                'company_status'      => '1',
                'company_businessnum' => $post['company_businessnum']  ?? null,
                'corporation_number'  => $post['corpororation_number'] ?? ($post['corporation_number'] ?? null),
                'ceo_number'          => $post['ceo_number']           ?? null,
                'ceo_name'            => $post['ceo_name']             ?? '',
                'company_item'        => $post['company_item']         ?? null,
                'company_industry'    => $post['company_industry']     ?? null,
                'company_address'     => $post['company_address']      ?? null,
                'resident_number'     => $post['resident_number']      ?? null,
                'floor_no'            => $post['floor_no']             ?? null,
                'security_deposit'    => $post['security_deposit']     ?? null,
                'maintenance_fee'     => $post['maintenance_fee']      ?? null,
                'memo'                => $post['memo']                 ?? null,
                'created_at'          => date('Y-m-d H:i:s'),
            ],
            'contract' => [
                'start_contract'    => $post['start_contract']    ?? null,
                'end_contract'      => $post['end_contract']      ?? null,
                'contract_day'      => $post['contract_day']      ?? null,
                'contract_month'    => $toInt($post['contract_month'] ?? null),
                'payment_method'    => $post['payment_method']    ?? null,
                'payment_day'       => $post['payment_day']       ?? null,
                'payment_receipt'   => $post['payment_receipt']   ?? null,
                'contract_type'     => $post['contract_type']     ?? null,
                'sales_type'        => $post['sales_type']        ?? null,
                'intro_money'       => $toInt($post['intro_money'] ?? null),
                'coalition_company' => $post['coalition_company'] ?? null,
                'contract_money'    => $toInt($post['contract_money'] ?? null),
                'contract_id'       => $companyNumber . '-001',
                'created_at'        => date('Y-m-d H:i:s'),
            ],
            'staffs' => [],
        ];

        if ($uploadedPath) {
            $data['contract']['document_file'] = $uploadedPath;
        }

        // 담당자 부분
        $i = 0;
        while (isset($post["costaff_name_$i"])) {
            $name = trim((string)($post["costaff_name_$i"] ?? ''));
            if ($name !== '') {
                $data['staffs'][] = [
                    'costaff_name'   => $name,
                    'costaff_email'  => $post["costaff_email_$i"]  ?? '',
                    'costaff_mobile' => $post["costaff_mobile_$i"] ?? '',
                    'created_at'     => date('Y-m-d H:i:s'),
                ];
            }
            $i++;
        }
        return $this->companyModel->registerReside($data);
    }

    // 상주 업체 상세 보기
    public function detailReside(int $companyId, int $userId, ?string $filterStatus, bool $includeRooms = false): array
    {
        return $this->companyModel->detailReside($companyId, $userId, $filterStatus, $includeRooms);
    }

    // 상주 업체 수정
    public function updateReside(int $companyId, array $post): bool
    {
        helper('normalize');

        $company = [
            'room_id'             => isset($post['room_id']) ? (int)$post['room_id'] : null,
            'company_name'        => clean_str_or_null($post['company_name']        ?? null),
            'company_room'        => clean_str_or_null($post['company_room']        ?? null),
            'company_type'        => clean_str_or_null($post['company_type']        ?? null),
            'ceo_name'            => clean_str_or_null($post['ceo_name']            ?? null),
            'company_businessnum' => clean_str_or_null($post['company_businessnum'] ?? null),
            'corporation_number'  => clean_str_or_null($post['corporation_number']  ?? null),
            'ceo_number'          => clean_str_or_null($post['ceo_number']          ?? null),
            'resident_number'     => clean_str_or_null($post['resident_number']     ?? null),
            'company_item'        => clean_str_or_null($post['company_item']        ?? null),
            'company_industry'    => clean_str_or_null($post['company_industry']    ?? null),
            'company_address'     => clean_str_or_null($post['company_address']     ?? null),
            'floor_no'            => clean_str_or_null($post['floor_no']     ?? null),
            'security_deposit'    => clean_str_or_null($post['security_deposit']     ?? null),
            'maintenance_fee'     => clean_str_or_null($post['maintenance_fee']     ?? null),
            'memo'                => clean_str_or_null($post['memo']                ?? null),
            'updated_at'          => date('Y-m-d H:i:s'),
        ];

        // 담당자 부분
        $staffs = [];
        foreach ($post as $key => $value) {
            if (preg_match('/^costaff_name_(\d+)$/', $key, $m)) {
                $i    = (int) $m[1];
                $name = clean_str_or_null($value);
                if ($name === null) continue;
                $staffs[] = [
                    'costaff_name'   => $name,
                    'costaff_email'  => clean_str_or_null($post["costaff_email_$i"]  ?? null) ?? '',
                    'costaff_mobile' => clean_str_or_null($post["costaff_mobile_$i"] ?? null) ?? '',
                    'created_at'     => date('Y-m-d H:i:s'),
                ];
            }
        }

        // 계약 부분
        $contracts = [];
        $contractsPost = $post['contracts'] ?? [];
        if (is_array($contractsPost)) {
            $request = service('request');
            $fh = new \App\Libraries\FileHandler();
            foreach ($contractsPost as $i => $row) {
                $rowId = isset($row['id']) ? (int)$row['id'] : 0;
                if ($rowId <= 0) continue;

                $docType = clean_str_or_null($row['document_type'] ?? null);
                $oldPath   = $row['document_file_old'] ?? null;
                $doReplace = ($row['document_replace'] ?? '0') === '1';

                $payload = [
                    'id'                => $rowId,
                    'contract_type'     => norm_contract_type($row['contract_type'] ?? null),
                    'contract_day'      => norm_date_or_null($row['contract_day']   ?? null),
                    'start_contract'    => norm_date_or_null($row['start_contract'] ?? null),
                    'end_contract'      => norm_date_or_null($row['end_contract']   ?? null),
                    'contract_month'    => to_int_or_null($row['contract_month']    ?? null),
                    'contract_money'    => to_int_or_null($row['contract_money']    ?? null),
                    'payment_method'    => clean_str_or_null($row['payment_method'] ?? null),
                    'payment_receipt'   => clean_str_or_null($row['payment_receipt'] ?? null),
                    'payment_day'       => clean_str_or_null($row['payment_day']    ?? null),
                    'sales_type'        => clean_str_or_null($row['sales_type']     ?? null),
                    'intro_money'       => to_int_or_null($row['intro_money']       ?? null),
                    'coalition_company' => clean_str_or_null($row['coalition_company'] ?? null),
                    'document_type'     => $docType,
                    'updated_at'        => date('Y-m-d H:i:s'),
                ];

                $file = $request->getFile("contracts.$i.document_file");
                $old  = $row['document_file_old'] ?? null;

                if ($docType === 'P') {
                    $file = $request->getFile("contracts.$i.document_file");
                    if ($file && $file->isValid() && !$file->hasMoved()) {
                        // 교체 확인(프론트 confirm OK)이고 기존 파일 있으면 삭제
                        if ($doReplace && $oldPath) {
                            (new FileHandler())->deleteFile($oldPath);
                        }

                        $saved = (new FileHandler())->uploadFile(
                            $file,
                            'biz_contract',                   // 저장 폴더
                            ['jpg', 'jpeg', 'png', 'pdf'],       // 확장자
                            4096                               // KB
                        );
                        if ($saved !== false) {
                            $payload['document_file'] = $saved; // 새 경로 저장
                        }
                    }
                } else {
                    if ($oldPath) {
                        (new FileHandler())->deleteFile($oldPath);
                    }
                    $payload['document_file'] = null;
                }
                $payload = array_filter(
                    $payload,
                    fn($k) => $k === 'id' || ($payload[$k] !== null && $payload[$k] !== ''),
                    ARRAY_FILTER_USE_KEY
                );

                $contracts[] = $payload;
            }
        }

        // 상단 계약 타입
        $contractTypeTop = norm_contract_type($post['contract_type'] ?? null);

        $data = [
            'company'           => $company,
            'staffs'            => $staffs,
            'contracts'         => $contracts,
            'room_id'           => $company['room_id'] ?? null, // 방 이동 판단
            'contract_type_top' => $contractTypeTop,
        ];

        return $this->companyModel->updateReside($companyId, $data);
    }

    // 계약 추가 (상세페이지 계약 추가 버튼) 
    public function register(array $data): bool
    {
        $db = \Config\Database::connect();
        $db->transStart();

        try {
            // 회사 저장
            $companyModel = new CompanyModel();
            $companyData = $data['company'];
            $companyModel->insert($companyData);
            $companyId = $companyModel->getInsertID();

            // 계약 저장
            $contractModel = new ContractModel();
            $contractData = $data['contract'];
            $contractData['company_id'] = $companyId;
            $contractModel->insert($contractData);

            // 담당자들 저장
            if (!empty($data['staffs'])) {
                $staffModel = new CompanyStaffModel();
                foreach ($data['staffs'] as $staff) {
                    if (!empty($staff['costaff_name'])) {
                        $staff['company_id'] = $companyId;
                        $staffModel->insert($staff);
                    }
                }
            }

            $db->transComplete();
            return $db->transStatus();
        } catch (\Throwable $e) {
            $db->transRollback();
            log_message('error', '회사 등록 실패: ' . $e->getMessage());
            return false;
        }
    }

    // 연장 업체 기간 필터
    public function extensionFilters(IncomingRequest $request)
    {
        $extendMonths = (int) ($request->getGet('extend_months') ?? setting('Extend.StandardMonths') ?? 1);
        if ($extendMonths < 1) {
            $extendMonths = 1;
        } // 기간 미설정 시 기본 1개월

        return [
            'company_type'  => $request->getGet('company_type'),
            'search_type'   => $request->getGet('search_type'),
            'keyword'       => trim((string) $request->getGet('keyword')),
            'company_occupancy'  => $request->getGet('company_occupancy'),
            'extend_months' => $extendMonths,
            'start_range'   => null,
            'end_range'     => null,
        ];
    }

    // 연장 업체 화면 주차 계산
    public function extensionPeriod(array $filters, string $period, \DateTimeZone $tz)
    {
        $today      = new \DateTimeImmutable('today', $tz);
        $endDate    = $today->modify("+{$filters['extend_months']} months");
        $days       = $today->diff($endDate)->days;
        $totalWeeks = max(1, (int) ceil($days / 7));

        // 1주씩 끊어서 계산
        $weekIndex = 1;
        if (preg_match('/^week(\d+)$/', $period, $m)) {
            $weekIndex = max(1, (int) $m[1]);
        }
        if ($weekIndex > $totalWeeks) {
            $weekIndex = $totalWeeks;
        }

        $filters['start_range'] = $today->modify('+' . ($weekIndex - 1) . ' weeks')->format('Y-m-d');
        $filters['end_range']   = $today->modify('+' . $weekIndex . ' weeks')->format('Y-m-d');

        return [$filters, 'week' . $weekIndex, $totalWeeks];
    }

    // 종료 업체 관리
    public function getTerminatedCompanies(?string $keyword = null, ?int $userId = null)
    {
        $model = $this->companyModel;
        $companies = $model->getTerminatedList(10,  $keyword, $userId);

        return [
            'companies' => $companies,
            'pager' => $model->pager
        ];
    }

    // 미수 업체 관리
    public function getReceivableCompanies(?string $searchType = null, ?string $keyword = null, ?int $userId = null)
    {
        $model = $this->companyModel;

        // userId 전달
        $companies = $model->getReceivableList(10, $keyword, $userId);

        return [
            'companies' => $companies,
            'pager' => $model->pager
        ];
    }

    // 당월 신규 계약
    public function thisMonthCompany(int $userId, array $query): array
    {
        helper('company_helper');

        $perPage = (int)($query['per_page'] ?? 10);
        $perPage = max(5, min(100, $perPage));

        $filters = [
            'q' => $query['q'] ?? '',
        ];

        $contractModel = new ContractModel();
        $rows = $contractModel->thisMonthCompany($userId, $filters, $perPage);

        foreach ($rows as &$r) {
            $r['contract_type_label'] = \label_contract_type($r['contract_type'] ?? null);
        }

        return [
            'contracts' => $rows,
            'pager'     => $contractModel->pager,
            'q'         => $filters['q'],
            'per_page'  => $perPage,
        ];
    }


    // 업체 관리 리스트 메모 모달
    public function getCompanyById(int $id, int $userId)
    {
        return $this->companyModel->getCompanyById($id, $userId);
    }

    // 업체 관리 리스트 메모 모달 수정
    public function updateMemo(int $companyId, string $memo, int $userId)
    {
        $memo = trim($memo);
        if ($memo === '') return false;

        $model = new CompanyModel();
        return $model->updateCompanyMemo($companyId, $userId, $memo);
    }

    // 비상주 업체 엑셀 업로드
    public function importVirtualExcel(UploadedFile $file, int $userId): array
    {
        helper('excel');

        $reader = new CompanyExcelReader();
        $parsed = $reader->parseVirtual($file);

        if (!empty($parsed['errorsCompany']) || !empty($parsed['errorsContract'])) {
            return [
                'ok'             => false,
                'errorsCompany'  => $parsed['errorsCompany'],
                'errorsContract' => $parsed['errorsContract'],
            ];
        }

        foreach ($parsed['contracts'] as $ct) {
            $s = $ct['data']['start_contract'];
            $e = $ct['data']['end_contract'];
            if ($e < $s) {
                return [
                    'ok' => false,
                    'errorsContract' => [
                        ['row' => $ct['rowNo'], 'reason' => '계약만료일이 계약시작일보다 앞설 수 없습니다.']
                    ],
                ];
            }
            if (($ct['data']['contract_money'] ?? 0) < 0) {
                return [
                    'ok' => false,
                    'errorsContract' => [
                        ['row' => $ct['rowNo'], 'reason' => '결제금액은 0 이상이어야 합니다.']
                    ],
                ];
            }
        }

        return $this->companyModel->importVirtualFromParsed($parsed, $userId);
    }

    //상주 업체 엑셀 업로드
    public function importResideExcel(UploadedFile $file, int $userId): array
    {
        helper('excel');

        $parsed = $this->reader->parseReside($file);

        if (!empty($parsed['errorsCompany']) || !empty($parsed['errorsContract'])) {
            return [
                'ok'             => false,
                'errorsCompany'  => $parsed['errorsCompany'],
                'errorsContract' => $parsed['errorsContract'],
            ];
        }

        // 저장
        return $this->companyModel->importResideFromParsed($parsed, $userId);
    }

    // 비상주 업체 정보 삭제
    public function companyVirtualDelete(int $companyId, int $userId): bool
    {
        $model = new CompanyModel();
        $row   = $model->where('id', $companyId)
            ->where('user_id', $userId)
            ->first();
        if (!$row) return false;

        $db = Database::connect();
        $db->transStart();

        $ok = $model->companyVirtualDelete($companyId, $userId, date('Y-m-d H:i:s'));

        $db->transComplete();
        return $ok && $db->transStatus();
    }

    // 상주 업체 정보 삭제
    public function companyResideDelete(int $companyId, int $userId): bool
    {
        $db = db_connect();
        $db->transBegin();

        try {
            $companyModel = new CompanyModel($db);
            $roomModel    = new RoomModel($db);

            // 1) 대상 조회
            $company = $companyModel->getActiveOwned($companyId, $userId);
            if (!$company) {
                throw new \RuntimeException('대상 업체가 없습니다.');
            }

            // 2) 업체 정보 삭제
            if (!$companyModel->softDeleteById($companyId)) {
                throw new \RuntimeException('업체 삭제 처리 실패');
            }

            // 3) 상주(Y) + room_id 있으면 공실 처리 후 룸 연결 해제
            if (($company['company_occupancy'] ?? '') === 'Y') {
                $roomId = (int)($company['room_id'] ?? 0);
                if ($roomId > 0) {
                    $vacant = 'E'; // 공실 로 교체
                    if (!$roomModel->markVacant($roomId, $vacant)) {
                        throw new \RuntimeException('룸 공실 전환 실패');
                    }
                }
                $companyModel->detachRoom($companyId);
            }

            $db->transCommit();
            return true;
        } catch (\Throwable $e) {
            log_message('error', 'deleteResideCompany failed: ' . $e->getMessage());
            $db->transRollback();
            return false;
        }
    }
}
