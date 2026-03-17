<?php

namespace App\Controllers\Company;

use App\Controllers\BaseController;
use App\Services\CompanyService;
use App\Services\ContractService;
use App\Services\RoomService;
use App\Models\CompanyModel;
use App\Models\ContractModel;
use App\Models\RoomModel;
use App\Models\CompanyStaffModel;
use App\Libraries\FileHandler;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\Shield\Models\UserModel;
use function auth;
use PhpOffice\PhpSpreadsheet\IOFactory;

helper(['auth', 'form']);
class CompanyController extends BaseController
{
    protected $companyService;
    protected $companyModel;

    protected $contractService;
    protected $roomService;

    public function __construct()
    {
        $this->companyService = new CompanyService();
        $this->contractService = new ContractService();
        $this->roomService = new RoomService();
    }

    // 비상주 업체 목록
    public function getVirtualCompanyList()
    {
        $search = [
            'search_type'      => $this->request->getGet('search_type'),
            'keyword'          => trim($this->request->getGet('keyword')),
            'company_type'     => $this->request->getGet('company_type'),
            'contract_type'    => $this->request->getGet('contract_type'),
            'sales_type'       => $this->request->getGet('sales_type'),
            'payment_receipt'  => $this->request->getGet('payment_receipt'),
            'payment_method'   => $this->request->getGet('payment_method'),
            'company_status'   => $this->request->getGet('company_status'),
            'date_filter_type' => $this->request->getGet('date_filter_type'),
            'date_start'       => $this->request->getGet('date_start'),
            'date_end'         => $this->request->getGet('date_end'),
            'company_occupancy' => 'N',
        ];

        $sort  = $this->request->getGet('sort') ?? 'company_id';
        $order = $this->request->getGet('order') === 'asc' ? 'asc' : 'desc';

        $userId = auth()->user()->id ?? null;
        $perPage     = 10;

        [$companies, $pager] = $this->companyService
            ->getVirtualCompanyList($search, $sort, $order, $perPage, $userId);

        $data = [
            'companies'     => $companies,
            'pager'         => $pager,
            'sort'          => $sort,
            'order'         => $order,
            'success'       => session()->getFlashdata('success'),
        ] + $search;

        // 상세페이지 목록보기 session 저장
        if (!$this->request->isAJAX()) {
            $qs = $this->request->getGet();
            $listUrl = current_url() . ($qs ? ('?' . http_build_query($qs)) : '');
            session()->set('company_list_back', $listUrl);
        }

        if ($this->request->isAJAX()) {
            return view('partials/virtual_company_partials', $data);
        }
        return view('company/virtual_company', $data);
    }

    // 비상주 업체 등록 모달
    public function virtualregisterModal()
    {
        return view('modal/virtual_register');
    }

    // 비상주 업체 신규 등록
    public function registerVirtual()
    {
        $rules = [
            'company_name'    => 'required|min_length[2]|max_length[100]',
            'company_type'    => 'required|in_list[P,C,E]',
            'contract_day'    => 'required|valid_date[Y-m-d]',
            'start_contract'  => 'required|valid_date[Y-m-d]',
            'end_contract'    => 'required|valid_date[Y-m-d]',
            'contract_money'  => 'required'
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', '유효성 검사 실패');
        }

        $post       = $this->request->getPost();
        $documentFile = $this->request->getFile('document_file');

        $ok = $this->companyService->registerVirtual($post, $documentFile, auth()->user()->id);

        if ($ok) {
            return redirect()
                ->to(site_url('company/virtual'))
                ->with('success', 1);
        }

        return redirect()
            ->to(site_url('company/virtual'))
            ->withInput()
            ->with('error', 1);
    }

    // 비상주 업체 상세보기
    public function detailVirtual($id)
    {
        $filterStatus = $this->request->getGet('contract_status') ?: null;

        $detail = $this->companyService->detailVirtual($id, $filterStatus);
        if (!$detail) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('해당 업체를 찾을 수 없습니다.');
        }

        return view('company/virtual_company_detail', [
            'company'            => $detail['company'],
            'contracts'          => $detail['contracts'],
            'latestContract'     => $detail['latestContract'],
            'latestContractType' => $detail['latestContractType'],
            'staffs'             => $detail['staffs'],
            'filterStatus'       => $filterStatus,
        ]);
    }

    // 비상주 업체 정보 수정
    public function updateVirtual($id)
    {
        helper('text');

        $post = $this->request->getPost();

        // 담당자 파싱 
        $staffs = [];
        foreach ($post as $key => $value) {
            if (preg_match('/^costaff_name_(\d+)$/', $key, $m)) {
                $i = (int)$m[1];
                $name = trim($post["costaff_name_$i"] ?? '');
                if ($name !== '') {
                    $staffs[] = [
                        'costaff_name'   => $name,
                        'costaff_email'  => $post["costaff_email_$i"]  ?? '',
                        'costaff_mobile' => $post["costaff_mobile_$i"] ?? '',
                    ];
                }
            }
        }

        $contractsPost = $post['contracts'] ?? [];
        $fileHandler   = new \App\Libraries\FileHandler();

        if (is_array($contractsPost)) {
            foreach ($contractsPost as $i => &$row) {
                $docType   = $row['document_type']    ?? null;
                $replace   = (int)($row['document_replace'] ?? 0);
                $oldPath   = $row['document_file_old'] ?? null;

                // 업로드된 파일 객체 
                $file = $this->request->getFile("contracts.$i.document_file");

                // 서면계약일 때만 업로드 허용
                if ($docType === 'P' && $file && $file->isValid() && !$file->hasMoved()) {
                    // 교체 의사 있으면 이전 파일 삭제
                    if ($replace === 1 && $oldPath) {
                        $fileHandler->deleteFile($oldPath);
                    }
                    // 업로드 (경로는 uploads/biz_contract/...)
                    $uploaded = $fileHandler->uploadFile(
                        $file,
                        'biz_contract',
                        ['jpg', 'jpeg', 'png', 'pdf'],
                        4096 // KB
                    );
                    if ($uploaded !== false) {
                        $row['document_file'] = $uploaded; // 모델까지 전달
                    }
                } else {
                    if ($docType === 'P') {
                        // 서면유지 + 새 업로드 X → 기존 파일 유지
                        if (!empty($oldPath)) {
                            $row['document_file'] = $oldPath;
                        }
                    } else {
                        $row['document_file'] = null;
                        // 기존 파일까지 지우려면 아래 주석 해제
                        // if (!empty($oldPath)) $fileHandler->deleteFile($oldPath);
                    }
                }
            }
            unset($row);
        }

        $payload = [
            'company' => [
                'company_name'        => $post['company_name']        ?? null,
                'company_type'        => $post['company_type']        ?? null,
                'company_businessnum' => $post['company_businessnum'] ?? null,
                'corporation_number'  => $post['corporation_number']  ?? null,
                'ceo_name'            => $post['ceo_name']            ?? null,
                'ceo_number'          => $post['ceo_number']          ?? null,
                'company_item'        => $post['company_item']        ?? null,
                'company_industry'    => $post['company_industry']    ?? null,
                'resident_number'     => $post['resident_number']     ?? null,
                'floor_no'            => $post['floor_no']     ?? null,
                'security_deposit'    => $post['security_deposit']     ?? null,
                'maintenance_fee'     => $post['maintenance_fee']     ?? null,
                'memo'                => $post['memo']                ?? null,
                'updated_at'          => date('Y-m-d H:i:s'),
            ],
            'staffs'      => $staffs,
            'contractTop' => [
                'contract_type' => $post['contract_type'] ?? null,
            ],
            'contracts'   => $contractsPost,
        ];

        $ok = $this->companyService->updateVirtual((int)$id, $payload);

        return $ok
            ? redirect()->to("/company/detail/{$id}")->with('save_result', 'success')
            : redirect()->back()->withInput()->with('save_result', 'fail');
    }


    // 상주 / 비상주 상세페이지 계약부분 필터링
    public function getFilteredContracts(int $companyId)
    {
        $statusRaw = $this->request->getGet('contract_status');
        $userId    = (int)(auth()->id() ?? 0);

        $contracts = $this->contractService
            ->getFilteredContractsForCompany($companyId, $statusRaw, $userId);

        return view('partials/contract_type_partials', ['contracts' => $contracts]);
    }

    // 상주 업체 목록
    public function getResideCompanyList()
    {
        $q = [
            'sort'       => $this->request->getGet('sort') ?? 'room_number',
            'order'      => $this->request->getGet('order') ?? 'asc',
            'keyword'    => trim((string)$this->request->getGet('keyword')),
            'perPage'    => (int)($this->request->getGet('per_page') ?? 10),
        ];

        $userId = (int)(auth()->id() ?? 0);

        [$rows, $pager, $norm] = $this->roomService->getResideCompanyList($q, $userId);

        $data = [
            'resideCompanies' => $rows,
            'pager'           => $pager,
            'sort'            => $norm['sort'],
            'order'           => $norm['order'],
            'keyword'         => $norm['keyword'],
            'perPage'         => $norm['perPage'],
        ];

        // 상세페이지 목록보기 session 저장
        if (!$this->request->isAJAX()) {
            $qs = $this->request->getGet();
            $listUrl = current_url() . ($qs ? ('?' . http_build_query($qs)) : '');
            session()->set('reside_list_back', $listUrl);
        }

        if ($this->request->isAJAX()) {
            return view('partials/reside_company_partials', $data);
        }
        return view('company/reside_company', $data);
    }

    // 상주 업체 신규 등록 모달
    public function resideModal()
    {
        $userId = (int)(auth()->id() ?? 0);

        $userId = auth()->user()->id ?? null;
        $rooms = $this->companyService->resideModal($userId);

        return view('modal/reside_register', [
            'rooms' => $rooms
        ]);
    }

    // 상주 업체 신규 등록
    public function registerReside()
    {
        $post = $this->request->getPost();
        $fileHandler = new \App\Libraries\FileHandler();
        $service = new \App\Services\CompanyService();

        // 파일 업로드
        $uploadedPath = null;
        $documentFile = $this->request->getFile('document_file');
        if ($documentFile && $documentFile->isValid() && !$documentFile->hasMoved()) {
            $uploadedPath = $fileHandler->uploadFile($documentFile, 'biz_contract', ['jpg', 'jpeg', 'png', 'pdf'], 1024);
            if ($uploadedPath === false) {
                return redirect()->back()->withInput()->with('error', '파일 업로드 실패');
            }
        }

        // 필수값
        if (empty($post['room_id'])) {
            return redirect()->back()->withInput()->with('error', '입주 룸을 선택하세요.');
        }

        // 단일 메서드 호출 (가공 + 저장)
        $ok = $service->registerReside($post, $uploadedPath);

        if ($ok) {
            return redirect()
                ->to(site_url('company/reside'))
                ->with('success', 1);
        }

        return redirect()
            ->to(site_url('company/reside'))
            ->withInput()
            ->with('error', 1);
    }


    // 상주 업체 상세보기
    public function detailReside($id)
    {
        $userId       = auth()->user()->id ?? null;
        $filterStatus = $this->request->getGet('contract_status');

        $service = new \App\Services\CompanyService();

        [$company, $contracts, $latestContract, $staffs, $roomList] =
            $service->detailReside($id, $userId, $filterStatus, true); // true → 공실도 포함

        if (!$company) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound("해당 상주 업체를 찾을 수 없습니다.");
        }

        return view('company/reside_company_detail', [
            'company'            => $company,
            'contracts'          => $contracts,
            'filterStatus'       => $filterStatus,
            'latestContract'     => $latestContract,
            'latestContractType' => $latestContract['contract_type'] ?? null,
            'staffs'             => $staffs,
            'roomList'           => $roomList,
        ]);
    }

    //상주 업체 수정
    public function updateReside(int $id)
    {
        $post    = $this->request->getPost();
        $service = new \App\Services\CompanyService();

        $ok = $service->updateReside($id, $post);

        if ($ok) {
            $resp = redirect()->to(site_url('company/reside-detail/' . $id))
                ->with('save_result', 'success');
            return $resp;
        }

        return redirect()->back()->withInput()->with('save_result', 'fail');
    }

    // 연장 업체 목록
    public function getExtensionCompanyList()
    {
        $request = service('request');
        $timezone = new \DateTimeZone(config('App')->appTimezone ?? 'Asia/Seoul');

        $filters = $this->companyService->extensionFilters($request);

        if (!array_key_exists('company_occupancy', $filters)) {
            $filters['company_occupancy'] = (string) ($request->getGet('company_occupancy') ?? '');
        }

        // 연장 업체 기간 설정
        [$filters, $period, $totalWeeks] = $this->companyService->extensionPeriod(
            $filters,
            (string) ($request->getGet('period') ?? 'week1'),
            $timezone
        );

        $perPage = 10;
        $userId  = auth()->user()->id ?? null;

        $model      = new CompanyModel();
        $companies  = $model->getExtensionCompanyList($filters, $perPage, $userId);
        $pager      = $model->pager;

        // 상세페이지 목록보기 session 저장
        if (!$request->isAJAX()) {
            $qs = $request->getGet();
            $listUrl = current_url() . ($qs ? ('?' . http_build_query($qs)) : '');
            session()->set('extension_list_back', $listUrl);
        }

        return view('company/extension_company', [
            'companies'   => $companies,
            'pager'       => $pager,
            'filters'     => $filters,
            'period'      => $period,
            'totalWeeks'  => $totalWeeks,
        ]);
    }

    // 종료 업체 관리 리스트
    public function terminatedList()
    {
        $searchType = $this->request->getGet('search_type');
        $keyword = $this->request->getGet('keyword');

        // 로그인한 사용자 ID 가져오기
        $userId = auth()->user()->id ?? null;

        // 서비스에서 로그인한 사용자에 맞는 데이터 받아옴
        $data = $this->companyService->getTerminatedCompanies($keyword, $userId);

        // 필요하면 그대로 변수 넣어줌
        $data['keyword'] = $keyword;

        // 상세페이지 목록보기 session 저장
        if (!$this->request->isAJAX()) {
            $qs = $this->request->getGet();
            $listUrl = current_url() . ($qs ? ('?' . http_build_query($qs)) : '');
            session()->set('terminated_list_back', $listUrl);
        }

        return view('company/terminated_company', $data);
    }

    // 당월 신규 업체 
    public function thisMonthCompany()
    {
        $userId  = auth()->user()->id ?? null;

        // 뷰에서 오는 파라미터 이름 맞춤: keyword -> q 로 전달
        $keyword = $this->request->getGet('keyword');
        $perPage = $this->request->getGet('per_page');

        $data = $this->companyService->thisMonthCompany($userId, [
            'q'        => $keyword,
            'per_page' => $perPage,
        ]);

        // 뷰에서 그대로 쓰던 변수명도 유지
        $data['keyword']  = $keyword;
        $data['per_page'] = $data['per_page'] ?? ($perPage ?? 10);

        // 상세페이지 목록보기 session 저장
        if (!$this->request->isAJAX()) {
            $qs = $this->request->getGet();
            $listUrl = current_url() . ($qs ? ('?' . http_build_query($qs)) : '');
            session()->set('monthcont_list_back', $listUrl);
        }

        return view('company/monthcont_company', $data);
    }


    // 업체 관리 리스트 메모 모달 받아오기
    public function getMemoModal()
    {
        $id = $this->request->getGet('id');
        $userId    = auth()->user()->id ?? null;
        $company = $this->companyService->getCompanyById($id, $userId);

        // alias 처리 (필요 없으면 생략 가능)
        if (!isset($company['id']) && isset($company['company_id'])) {
            $company['id'] = $company['company_id'];
        }

        return view('modal/memo', ['row' => $company]);
    }

    // 업체 관리 리스트 메모 모달 수정
    public function updateMemo()
    {
        $companyId = (int) $this->request->getPost('id');
        $memo      = (string) $this->request->getPost('memo');
        $userId    = auth()->user()->id ?? null;

        if (!$companyId || $userId === null) {
            return $this->response->setJSON(['success' => false, 'message' => 'invalid']);
        }

        // 글자수 제한(50,000)
        $memo = mb_substr(trim($memo), 0, 50000);

        $ok = $this->companyService->updateMemo($companyId, $memo, $userId);

        return $this->response->setJSON(['success' => (bool) $ok]);
    }

    // 미수 업체 관리 리스트
    public function receivableList()
    {
        $searchType = $this->request->getGet('search_type');
        $keyword = $this->request->getGet('keyword');

        // 로그인한 사용자 ID 가져오기
        $userId = auth()->user()->id ?? null;

        // 서비스에서 로그인한 사용자에 맞는 데이터 받아옴
        $data = $this->companyService->getReceivableCompanies($searchType, $keyword, $userId);

        // 필요하면 그대로 변수 넣어줌
        $data['keyword'] = $keyword;

        if (!$this->request->isAJAX()) {
            $qs = $this->request->getGet();
            $listUrl = current_url() . ($qs ? ('?' . http_build_query($qs)) : '');
            session()->set('receivable_list_back', $listUrl);
        }

        return view('company/receivable_company', $data);
    }

    // 비상주 엑셀 업로드
    public function excelUploadVirtual(): ResponseInterface
    {
        $file = $this->request->getFile('excel_file');

        if (!$file || !$file->isValid()) {
            return redirect()->back()
                ->with('excel_status', 'system_error')
                ->with('excel_message', '엑셀 파일이 유효하지 않습니다.');
        }
        // 확장자 체크
        $ext = strtolower($file->getClientExtension());
        if (!in_array($ext, ['xlsx', 'xls'], true)) {
            return redirect()->back()
                ->with('excel_status', 'system_error')
                ->with('excel_message', '지원하지 않는 파일 형식입니다. xlsx/xls만 업로드하세요.');
        }

        try {
            $service = new CompanyService();
            $res = $service->importVirtualExcel($file, auth()->id());

            if (!($res['ok'] ?? false)) {
                return redirect()->back()
                    ->with('excel_status', 'excel_error')
                    ->with('excel_error_company_detail',  $res['errorsCompany']  ?? [])
                    ->with('excel_error_contract_detail', $res['errorsContract'] ?? [])
                    ->with('excel_message', $res['message'] ?? null);
            }

            return redirect()->back()
                ->with('excel_status', 'success')
                ->with('excel_count', $res['inserted'] ?? 0);
        } catch (\Throwable $e) {
            log_message('error', 'excelUpload failed: ' . $e->getMessage());
            return redirect()->back()
                ->with('excel_status', 'system_error')
                ->with('excel_message', '엑셀 업로드 오류: ' . $e->getMessage());
        }
    }

    // 상주 엑셀 업로드
    public function excelUploadReside(): ResponseInterface
    {
        $file = $this->request->getFile('excel_file');

        if (!$file || !$file->isValid()) {
            return redirect()->back()
                ->with('excel_status', 'system_error')
                ->with('excel_message', '엑셀 파일이 유효하지 않습니다.');
        }

        try {
            $service = new CompanyService();
            $res = $service->importResideExcel($file, auth()->id());

            if (!($res['ok'] ?? false)) {
                return redirect()->back()
                    ->with('excel_status', 'excel_error')
                    ->with('excel_error_company_detail',  $res['errorsCompany']  ?? [])
                    ->with('excel_error_contract_detail', $res['errorsContract'] ?? [])
                    ->with('excel_message', $res['message'] ?? null);
            }

            return redirect()->back()
                ->with('excel_status', 'success')
                ->with('excel_count', $res['inserted'] ?? 0);
        } catch (\Throwable $e) {
            log_message('error', 'excelUploadReside failed: ' . $e->getMessage());
            return redirect()->back()
                ->with('excel_status', 'system_error')
                ->with('excel_message', '엑셀 업로드 오류: ' . $e->getMessage());
        }
    }

    // 비상주 엑셀 양식 다운로드 
    public function downloadTemplateVirtual(): ResponseInterface
    {
        $path = FCPATH.'assets/templates/(양식)_공유오피스_비상주_업체목록_등록.xlsx';
        if (!is_file($path)) {
            return redirect()->back()->with('error', '양식 파일을 찾을 수 없습니다.');
        }
        return $this->response->download($path, null);
    }

    // 상주 엑셀 양식 다운로드
    public function downloadTemplateReside(): ResponseInterface
    {
        $path = FCPATH.'assets/templates/(양식)_공유오피스_상주_업체목록_등록.xlsx';
        if (!is_file($path)) {
            return redirect()->back()->with('error', '양식 파일을 찾을 수 없습니다.');
        }
        return $this->response->download($path, null);
    }

    // 비상주 업체 정보 삭제
    public function companyVirtualDelete(int $id)
    {
        $userId = auth()->user()->id ?? null;
        if (!$userId || $id <= 0) {
            return redirect()->back()->with('error', '잘못된 요청입니다.');
        }

        $ok   = $this->companyService->companyVirtualDelete((int)$id, (int)$userId);
        $from = (string) $this->request->getGet('from');

        // 삭제 후 이전 리스트 목록으로 돌아가기
        $routeMap = [
            'extension'  => 'company/extension',
            'reside'     => 'company/reside',
            'virtual'    => 'company/virtual',
            'receivable' => 'company/receivable',
            'terminated' => 'company/terminated',
            'monthcont'  => 'company/monthcont',
        ];

        $sessionKey  = $from ? "{$from}_list_back" : null;
        $defaultBack = isset($routeMap[$from]) ? site_url($routeMap[$from]) : site_url('company/virtual');
        $back        = $sessionKey ? (session($sessionKey) ?? $defaultBack) : $defaultBack;

        return $ok
            ? redirect()->to($back)->with('delete_result', 'soft_deleted')
            : redirect()->back()->with('error', '삭제 처리에 실패했습니다.');
    }

    // 상주 업체 정보 삭제
    public function companyResideDelete(int $id)
    {
        $userId = auth()->user()->id ?? null;
        if (!$userId || $id <= 0) {
            return redirect()->back()->with('error', '잘못된 요청입니다.');
        }

        $ok   = $this->companyService->companyResideDelete($id, $userId);
        $from = (string) $this->request->getGet('from');

        // 삭제 후 이전 리스트 목록으로 돌아가기
        $routeMap = [
            'extension'  => 'company/extension',
            'reside'     => 'company/reside',
            'virtual'    => 'company/virtual',
            'receivable' => 'company/receivable',
            'terminated' => 'company/terminated',
            'monthcont'  => 'company/monthcont',
        ];
        $sessionKey  = $from ? "{$from}_list_back" : null;
        $defaultBack = isset($routeMap[$from]) ? site_url($routeMap[$from]) : site_url('company/reside');
        $back        = $sessionKey ? (session($sessionKey) ?? $defaultBack) : $defaultBack;

        return $ok
            ? redirect()->to($back)->with('delete_result', 'soft_deleted')
            : redirect()->back()->with('error', '삭제 처리에 실패했습니다.');
    }
}
