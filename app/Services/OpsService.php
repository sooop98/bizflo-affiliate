<?php

namespace App\Services;

use App\Models\OpsModel;

class OpsService
{
    protected $opsModel;

    public function __construct()
    {
        helper('company');
        $this->opsModel = new OpsModel();
    }

    // 공급가액 명세서 - 리스트 조회
    public function getSupplyStatementList(array $filters, int $page, int $perPage): array
    {
        [$dateFrom, $dateTo] = $this->getDateRangeByYearAndPeriod(
            (int)($filters['year'] ?? date('Y')),
            (string)($filters['period'] ?? '')
        );

        $params = [
            'keyword'  => trim((string)($filters['keyword'] ?? '')),
            'dateFrom' => $dateFrom,
            'dateTo'   => $dateTo,
            'userId'   => (int)($filters['userId'] ?? 0),
        ];
        $offset = max(0, ($page - 1) * $perPage);

        $result = $this->opsModel->getSupplyStatementList($params, $offset, $perPage);

        if (!isset($result['rows']) || !is_array($result['rows'])) {
            $result['rows'] = [];
        }
        $result['total'] = (int)($result['total'] ?? 0);

        foreach ($result['rows'] as $i => $row) {
            $contract_month = (int)($row['contract_month'] ?? 0);
            $contract_money = (int)($row['contract_money'] ?? 0);
            $monthly_rent   = $this->calculateMonthlyRent($contract_money, $contract_month);

            // 코드값
            $pmCode = strtoupper((string)($row['payment_method']  ?? ''));
            $prCode = (int)($row['payment_receipt'] ?? 0);
            // 표시용 라벨
            $taxLabel = $this->setTaxInvoice($pmCode, $prCode);

            $result['rows'][$i] = [
                'floor_no'            => esc((string)($row['floor_no'] ?? '')),
                'company_room'        => esc((string)($row['company_room'] ?? '')),
                'room_area'           => esc((string)($row['room_area'] ?? '')),
                'company_name'        => esc((string)($row['company_name'] ?? '')),
                'ceo_name'            => esc((string)($row['ceo_name'] ?? '')),
                'company_businessnum' => esc((string)($row['company_businessnum'] ?? '')),
                'resident_number'     => esc(format_resident_number($row['resident_number'] ?? '')),
                'start_contract'      => esc((string)($row['start_contract'] ?? '')),
                'end_contract'        => esc((string)($row['end_contract'] ?? '')),
                'contract_month'      => $contract_month,
                'contract_money'      => $contract_money,
                'monthly_rent'        => $monthly_rent,
                'security_deposit'    => (int)($row['security_deposit'] ?? 0),
                'maintenance_fee'     => (int)($row['maintenance_fee'] ?? 0),
                'payment_method'      => esc($pmCode),
                'payment_receipt'     => $prCode,
                'tax_invoice'         => esc($taxLabel),
                'company_occupancy'   => esc((string)($row['company_occupancy'] ?? '')),
                'company_status'      => (int)($row['company_status'] ?? 0),
            ];
        }

        return [
            'rows'    => $result['rows'] ?? [],
            'total'   => (int)($result['total'] ?? 0),
            'page'    => $page,
            'perPage' => $perPage,
        ];
    }

    // 공급가액 명세서 - 연도 + 기간 선택
    private function getDateRangeByYearAndPeriod(int $year, string $period): array
    {
        $period = strtoupper($period);
        switch ($period) {
            case 'Q1':
                $s = 1;
                $e = 3;
                break;
            case 'Q2':
                $s = 4;
                $e = 6;
                break;
            case 'Q3':
                $s = 7;
                $e = 9;
                break;
            case 'Q4':
                $s = 10;
                $e = 12;
                break;
            case 'H1':
                $s = 1;
                $e = 6;
                break;
            case 'H2':
                $s = 7;
                $e = 12;
                break;
            default:
                $s = 1;
                $e = 12;
                break; // 미선택=연도 전체
        }
        $from = sprintf('%04d-%02d-01', $year, $s);
        $last = cal_days_in_month(CAL_GREGORIAN, $e, $year);
        $to   = sprintf('%04d-%02d-%02d', $year, $e, $last);
        return [$from, $to];
    }

    // 공급가액 명세서 - 월 임대료 계산
    private function calculateMonthlyRent(int $totalRent, int $months): int
    {
        if ($months <= 0) return 0;
        return intdiv($totalRent, $months);
    }

    // 공급가액 명세서 - 세금계산서
    private function setTaxInvoice(string $method, int $receipt): string
    {
        // A=자동이체, B=계좌이체 → 영수증/계산서 상태 표시
        if ($method === 'A' || $method === 'B') {
            return $receipt === 2 ? '세금계산서'
                : ($receipt === 3 ? '현금영수증' : '미발행');
        }

        // 그 외 결제수단은 결제수단명 표시
        switch ($method) {
            case 'C':
                return '카드';
            case 'V':
                return '방문카드';
            case 'S':
                return '스마트스토어';
            case 'J':
                return '자사몰';
            case 'O':
                return '외부결제';
            case 'A':
                return '자동이체';
            case 'B':
                return '계좌이체';
            default:
                return '';
        }
    }
}
