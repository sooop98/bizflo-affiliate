<?php
namespace App\Controllers\Operation;

use App\Controllers\BaseController;
use App\Services\OperationService;
use App\Services\SwitchService;

class OperationController extends BaseController
{
    protected OperationService $service;

    public function __construct()
    {
        $this->service = new OperationService();
    }

    // 본사/지점 관리 리스트
    public function index()
    {
        $page        = max(1, (int)($this->request->getGet('page') ?? 1));
        $perPage     = max(1, (int)($this->request->getGet('per_page') ?? 10));
        $keyword     = trim((string)$this->request->getGet('keyword'));
        $loginUserId = (int)(auth()->user()->id ?? 0);
        
        $result = $this->service->getOperationList([
            'login_user_id' => $loginUserId,
            'keyword'       => $keyword,
            'page'          => $page,
            'per_page'      => $perPage,
        ]);

        // 현재 셀렉트 박스가 본사인지 확인 (직영점 추가 버튼 관련)
        $sw = session('current_switch') ?: ['user_type' => 'M', 'user_id' => $loginUserId];
        $isHeadContext = (($sw['user_type'] ?? 'M') === 'M');

        $switchData = (new SwitchService())->getSwitchOptions($loginUserId);

        return view('operation/operation_list', [
            'keyword' => $keyword,
            'groups'  => $result['groups'] ?? [],
            'pager'   => $result['pager']  ?? service('pager'),
            'switch' => $switchData,
            'isHeadContext' => $isHeadContext,
        ]);
    }

    // 직영점 추가 등록 폼
    public function registerOperation()
    {
        $loginUserId = (int)(auth()->user()->id ?? 0);

        // 현재 스위치 상태(본사/지점) 확인
        $curr = session('current_switch');
        $isHead = (!$curr || (($curr['user_type'] ?? 'M') === 'M'));

        if (!$isHead) {
            return redirect()
                ->to(site_url('operation/manage'))
                ->with('error', '본사에서만 직영점을 추가할 수 있습니다.');
        }

        // 페이지에 필요한 데이터 전달
        $data = [
            'switch'         => (new \App\Services\SwitchService())->getSwitchOptions($loginUserId),
            'breadcrumb'     => ['본사/지점 관리', '직영점 등록 및 서비스 신청'],
        ];

        return view('operation/register_operation', $data);
    }

    
}
