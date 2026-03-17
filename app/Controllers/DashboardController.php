<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Services\DashboardService;

class DashboardController extends BaseController
{
    protected $dashboardService;

    public function __construct()
    {
        $this->dashboardService = new DashboardService();
    }

    public function index()
    {
        $userId = auth()->id();

        $salesData        = $this->dashboardService->getSalesData($userId); // 매출 현황
        $roomData         = $this->dashboardService->getRoomStatus($userId); // 오피스 현황
        $newContractCount = $this->dashboardService->getNewContractsThisMonth($userId); // 이번 달 신규 계약 건수
        $unpaidContractCnt = $this->dashboardService->getUnpaidContractCount($userId); // 이번 달 미수 업체 건수
        $companyTypeStats = $this->dashboardService->getCompanyTypeStats($userId); // 계약 업체 유형별 현황
        $occupancyStats = $this->dashboardService->getCompanyOccupancyStats($userId); // 계약 업체 현황
        $extendedContracts = $this->dashboardService->getExtendedContractsThisMonth($userId); // 이번 달 연장 대상 업체 건수

        return view('dashboard', array_merge(
            $salesData,
            $roomData,
            $newContractCount,
            $unpaidContractCnt,
            $companyTypeStats,
            $occupancyStats,
            $extendedContracts
        ));
    }
    
    // 연장계약 건수 기준일 가져오기
    public function extendCount()
    {
        $user = auth()->user();
        if (!$user) {
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => '로그인 정보가 없습니다.',
            ])->setStatusCode(401);
        }
        $userId = (int) $user->id;

        $extendMonths = (int) ($this->request->getGet('extend_months') ?? 1);
        if ($extendMonths < 1) {
            $extendMonths = 1;
        }

        $counts = $this->dashboardService->getExtendCompanyCount($userId, $extendMonths);

        return $this->response->setJSON($counts);
    }
}
