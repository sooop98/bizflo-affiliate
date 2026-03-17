<?php

namespace App\Controllers\Ops;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use function auth;
use App\Services\OpsService;

helper(['auth', 'form']);
class OpsController extends BaseController
{
    protected $opsService;

    public function __construct()
    {
        $this->opsService = new OpsService();
    }

    // 공급가액 명세서 - 페이지 진입
    public function getSupplyStatementList()
    {
        return view('ops/supply_statement', [
            'initialEmpty' => true,
            'currentYear'  => (int) date('Y'),
        ]);
    }

    // 공급가액 명세서 - 리스트 파셜
    public function getSupplyStatementListPartial()
    {
        $page    = max(1, (int)($this->request->getGet('page') ?? 1));
        $perPage = defined('LIMITS_PER_PAGE') ? LIMITS_PER_PAGE : 10;

        $keyword = trim((string)($this->request->getGet('keyword') ?? ''));

        $year = (int)($this->request->getGet('year') ?? date('Y'));
        if ($year < 2000 || $year > 2100) {
            $year = (int) date('Y');
        }

        // 기간 선택 (분기/반기/미선택)
        $period = strtoupper((string)($this->request->getGet('period') ?? ''));
        $allowedPeriods = ['', 'Q1', 'Q2', 'Q3', 'Q4', 'H1', 'H2']; // 허용값: ''(전체), Q1,Q2,Q3,Q4,H1,H2
        if (!in_array($period, $allowedPeriods, true)) {
            $period = '';
        }

        $userId = auth()->user()->id ?? null;

        $filters = [
            'keyword' => $keyword,
            'year'    => $year,
            'period'  => $period,
            'userId'  => $userId,
        ];

        $result = $this->opsService->getSupplyStatementList($filters, $page, $perPage);

        return $this->response->setJSON([
            'status'  => 'success',
            'rows'    => $result['rows']    ?? [],
            'total'   => $result['total']   ?? 0,
            'page'    => $result['page']    ?? $page,
            'perPage' => $result['perPage'] ?? $perPage,
            'year'    => $year,
            'period'  => $period,
        ]);
    }
}
