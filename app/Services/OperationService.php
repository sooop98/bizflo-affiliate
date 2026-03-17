<?php
namespace App\Services;

use App\Models\OperationModel;
use App\Models\UserDetailsModel;
use App\Models\UserStaffModel;
use CodeIgniter\Shield\Models\UserModel as ShieldUserModel;
use CodeIgniter\Shield\Entities\User;

class OperationService
{
    protected OperationModel $model;
    protected UserDetailsModel $detailmodel;

    public function __construct()
    {
        $this->model = new OperationModel();
        $this->detailModel   = new UserDetailsModel();
        helper('user_code');
    }

    // 본사/지점 리스트
    public function getOperationList(array $in): array
    {
        $loginUserId = (int)($in['login_user_id'] ?? 0);
        $keyword     = trim((string)($in['keyword'] ?? ''));
        $page        = max(1, (int)($in['page'] ?? 1));
        $perPage     = max(1, (int)($in['per_page'] ?? 10));
        $offset      = ($page - 1) * $perPage;

        // 현재 선택된 본사/지점 - Switch 기능에서 저장한 세션 사용
        $switch = session('current_switch') ?: ['user_type' => 'M', 'user_id' => $loginUserId];

        if (($switch['user_type'] ?? 'M') === 'S') {
            // ---------- 지점 전환 시: 지점 1줄만 ----------
            $br = $this->model->fetchBranchByUserId((int)$switch['user_id']);
            if (!$br) return ['groups' => [], 'pager' => service('pager')];

            $match = $this->model->branchMatchesKeyword((int)$switch['user_id'], $keyword);
            $total = $match ? 1 : 0;

            if ($match) {
                $br['remain_days'] = $this->remainDays($br['expire_day'] ?? null);
                $groups = [[
                    'hq'        => [],          
                    'show_hq'   => false,
                    'branches'  => [$br],       
                ]];
            } else {
                $groups = [];
            }

            $pager = service('pager');
            $pager->makeLinks($page, $perPage, $total, 'pagenation');

            return compact('groups', 'pager');
        }

        // ---------- 본사 전환 시: 본사 1줄 + 지점 목록 ----------
        $hq = $this->model->fetchHeadByLoginUser($loginUserId);
        if (!$hq) return ['groups' => [], 'pager' => service('pager')];

        $total    = $this->model->countBranchesByHeadCode($hq['user_code'], $keyword);
        $branches = $this->model->fetchBranchPageByHeadCode($hq['user_code'], $keyword, $perPage, $offset);

        $showHq = ($keyword === '') ? true : $this->model->headMatchesKeyword($loginUserId, $keyword);

        $hq['remain_days'] = $this->remainDays($hq['expire_day'] ?? null);
        foreach ($branches as &$br) { $br['remain_days'] = $this->remainDays($br['expire_day'] ?? null); }

        $pager = service('pager');
        $pager->makeLinks($page, $perPage, $total, 'pagenation');

        return [
            'groups' => [[ 'hq' => $hq, 'branches' => $branches, 'show_hq' => $showHq ]],
            'pager'  => $pager,
        ];
    }


    // 서비스 만료일 계산
    private function remainDays(?string $date): ?int
    {
        if (!$date) return null;
        $today = strtotime(date('Y-m-d'));
        $ts    = strtotime($date);
        return (int) floor(($ts - $today) / 86400);
    }

    
}
