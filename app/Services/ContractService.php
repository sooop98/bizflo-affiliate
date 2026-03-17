<?php 

namespace App\Services;

use App\Models\ContractModel;
use App\Models\CompanyModel;
use CodeIgniter\I18n\Time; 

class ContractService
{
    protected $contractModel;

    public function __construct()
    {
        $this->contractModel = new ContractModel();
    }

    // 상주 / 비상주 상세페이지 계약 필터링
    public function getFilteredContractsForCompany(int $companyId, ?string $statusRaw, int $userId): array
    {
        $status = ($statusRaw === null || $statusRaw === '' || strtolower($statusRaw) === 'all')
            ? null : (int)$statusRaw;

        return $this->contractModel->getFilteredForUserCompany(
            $companyId,
            $userId,
            $status
        );
    }

    // 계약 정보 선택 삭제
    public function deleteContracts(int $companyId, array $ids, int $userId): array
    {
        // sanitize
        $ids = array_values(array_unique(array_map('intval', $ids)));

        // 회사 소유권 확인
        $company = (new CompanyModel())
            ->select('id,user_id')
            ->where('id', $companyId)
            ->first();
        if (!$company || (int)$company['user_id'] !== $userId) {
            return ['success' => false, 'message' => '권한이 없습니다.'];
        }

        $model = new ContractModel();

        // 첫 계약 보호: 계약일 ASC, 같으면 id ASC
        $first = $model->select('id')
            ->where('company_id', $companyId)
            ->orderBy('contract_day','ASC')->orderBy('id','ASC')
            ->first();
        $firstId = $first['id'] ?? null;

        // 이 회사에 속한 유효 id만
        $validIds = $model->select('id')
            ->where('company_id', $companyId)
            ->whereIn('id', $ids)
            ->findColumn('id');

        if (empty($validIds)) {
            return ['success' => false, 'message' => '삭제 대상이 없습니다.'];
        }

        // 첫 계약 제외(이중 방어)
        $idsToDelete = array_values(array_filter($validIds, fn($id) => (int)$id !== (int)$firstId));
        if (empty($idsToDelete)) {
            return ['success' => false, 'message' => '첫 번째 계약은 삭제할 수 없습니다.'];
        }

        // Model 호출(트랜잭션 포함)
        $now = Time::now(config('App')->appTimezone ?? 'Asia/Seoul')->toDateTimeString();
        $ok  = $model->deleteContracts($companyId, $idsToDelete, $now);

        // 불필요 데이터 정리 후 결과 리턴
        return [
            'success' => (bool)$ok,
            'deleted' => count($idsToDelete),
            'message' => $ok ? '선택한 계약이 삭제 처리되었습니다.' : '삭제 처리 중 오류가 발생했습니다.',
        ];
    }
}
