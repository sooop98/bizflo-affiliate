<?php
namespace App\Controllers\Switch;

use App\Controllers\BaseController;
use App\Services\OperationService;

class SwitchController extends BaseController
{
    public function __construct(private ?OperationService $service = null)
    {
        $this->service ??= new OperationService();
    }

    // 상단 지점 변경 셀렉트 박스
    public function change()
    {
        $this->validate(['target' => 'required|string']); // "M:123" | "S:456"

        [$type, $uid] = array_pad(explode(':', (string)$this->request->getPost('target'), 2), 2, null);
        $type = ($type === 'S') ? 'S' : 'M';
        $uid  = (int)$uid;

        $loginUserId = (int)(auth()->user()->id ?? 0);

        $service = new \App\Services\SwitchService();
        $payload = $service->changeSwitch($loginUserId, $uid, $type);

        if (!$payload) {
            // 실패해도 무조건 본사/지점 관리로 이동
            return redirect()
                ->to(site_url('operation/manage'))
                ->with('error', '선택할 수 없는 조직입니다.');
        }

        session()->set('current_switch', $payload);

        // 성공 후에도 무조건 본사/지점 관리로 이동
        return redirect()
            ->to(site_url('operation/manage'))
            ->with('message', '조직이 전환되었습니다.');
    }

}
