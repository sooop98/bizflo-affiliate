<?php
namespace App\Services;

use App\Models\OperationModel;

class SwitchService
{
    public function __construct(private ?OperationModel $model = null)
    {
        $this->model ??= new OperationModel();
    }

    // 상단 드롭다운 옵션과 현재 선택 상태
    public function getSwitchOptions(int $loginUserId): array
    {
        $head = $this->model->getHeadByLoginUser($loginUserId);
        if (!$head) return ['current' => null, 'head' => null, 'branches' => []];

        $branches = $this->model->getAllBranchesByHeadCode((string)$head['user_code']);

        // 현재 선택(세션 없으면 본사)
        $current = session('current_switch') ?: [
            'user_id'       => (int)$head['user_id'],
            'user_type'     => 'M',
            'user_code'     => (string)$head['user_code'],
            'business_name' => (string)($head['business_name'] ?? ''),
            'user_login'    => (string)($head['user_login'] ?? ''),
        ];

        return compact('current', 'head', 'branches');
    }

    // 전환 검증 + 세션에 저장할 페이로드 반환
    public function changeSwitch(int $loginUserId, int $targetUserId, string $targetType): ?array
    {
        $targetType = ($targetType === 'S') ? 'S' : 'M';
        $row = $this->model->resolveSwitchTarget($loginUserId, $targetUserId, $targetType);
        if (!$row) return null;

        return [
            'user_id'       => (int)$row['user_id'],
            'user_type'     => $targetType,
            'user_code'     => (string)$row['user_code'],
            'business_name' => (string)($row['business_name'] ?? ''),
            'user_login'    => (string)($row['user_login'] ?? ''),
        ];
    }
}
