<?php

namespace App\Services;

use App\Models\ContractModel;
use App\Models\RoomModel;
use CodeIgniter\Database\BaseConnection;
use Config\Database;

class DashboardService
{
    protected $contractModel;
    protected $roomModel;

    protected BaseConnection $db;

    public function __construct()
    {
        $this->contractModel = new ContractModel();
        $this->roomModel     = new RoomModel();
        $this->db = Database::connect();
    }

    // 대시보드 상단 매출 현황
    public function getSalesData(int $userId): array
    {
        return [
            'todaySales'  => number_format($this->contractModel->getSalesByPeriod($userId, 'today')),
            'weekSales'   => number_format($this->contractModel->getSalesByPeriod($userId, 'week')),
            'monthSales'  => number_format($this->contractModel->getSalesByPeriod($userId, 'month')),
            'yearSales'   => number_format($this->contractModel->getSalesByPeriod($userId, 'year')),
        ];
    }

    // 대시보드 상단 오피스 현황
    public function getRoomStatus(int $userId): array
    {
        $totalRooms = $this->roomModel->where('user_id', $userId)->countAllResults();
        $usedRooms  = $this->roomModel
            ->where('user_id', $userId)
            ->where('room_status', 'F')
            ->countAllResults();

        return [
            'totalRooms' => $totalRooms,
            'usedRooms'  => $usedRooms,
        ];
    }

    // 대시보드 계약 현황 (이번 달 신규 계약 건수)
    public function getNewContractsThisMonth(int $userId): array
    {
        return [
            'resideNewContracts'  => $this->contractModel->getNewContractsByCompanyType($userId, 'Y'),
            'virtualNewContracts' => $this->contractModel->getNewContractsByCompanyType($userId, 'N'),
        ];
    }

    // 대시보드 계약 현황 (이번 달 미수 업체 건수)
    public function getUnpaidContractCount(int $userId): array
    {
        return [
            'resideUnpaidContracts'  => $this->contractModel->getUnpaidContractsThisMonth($userId, 'Y'),
            'virtualUnpaidContracts' => $this->contractModel->getUnpaidContractsThisMonth($userId, 'N'),
        ];
    }

    // 대시보드 계약 현황 (계약 업체 유형별 현황)
    public function getCompanyTypeStats(int $userId): array
    {
        return $this->contractModel->getCompanyTypeStats($userId);
    }

    // 대시보드 계약 현황 (계약 업체 현황)
    public function getCompanyOccupancyStats(int $userId): array
    {
        return $this->contractModel->getCompanyOccupancyStats($userId);
    }

    // 대시보드 계약 현황 (이번 달 연장 완료 건수)
    public function getExtendedContractsThisMonth(int $userId): array
    {
        return [
            'resideExtendedContracts'  => $this->contractModel->getMonthlyExtendedCount($userId, 'Y'),
            'virtualExtendedContracts' => $this->contractModel->getMonthlyExtendedCount($userId, 'N'),
        ];
    }

    // 대시보드 계약 현황 (연장 대상 업체 건수)
    public function getExtendCompanyCount(int $userId, int $extendMonths): array
    {
        $baseDate = date('Y-m-d', strtotime("+{$extendMonths} months"));

        return $this->contractModel->getExtendCompanyCount($userId, $baseDate);
    }
}
