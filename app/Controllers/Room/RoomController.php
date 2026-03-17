<?php

namespace App\Controllers\Room;

use App\Controllers\BaseController;
use App\Models\RoomModel;
use App\Services\RoomService;
use CodeIgniter\Shield\Models\UserModel;
use function auth;

class RoomController extends BaseController
{
    protected $roomService;

    public function __construct()
    {
        $this->roomService = new RoomService();
    }

    // 룸 추가
    public function createRoom()
    {
        $user = auth()->user();
        if (!$user) {
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => '로그인 정보가 없습니다.',
                'token'   => csrf_hash()
            ])->setStatusCode(401);
        }

        $roomNumber = trim((string)($this->request->getPost('room_number') ?? ''));
        if ($roomNumber === '') {
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => '룸번호는 필수입니다.',
                'token'   => csrf_hash()
            ])->setStatusCode(422);
        }

        $payload = [
            'room_number'   => $roomNumber,
            'room_type'     => trim((string)($this->request->getPost('room_type') ?? '')),
            'room_capacity' => $this->request->getPost('room_capacity'),
            'room_area'   => trim((string)($this->request->getPost('room_area') ?? '')),
        ];

        $result = $this->roomService->createRoom((int)$user->id, $payload);

        if ($result['ok']) {
            return $this->response->setJSON([
                'status' => 'success',
                'token'  => csrf_hash(),
            ]);
        }

        // 에러 메시지 매핑
        $messages = [
            'invalid'   => '입력값이 올바르지 않습니다.',
            'duplicate' => '이미 존재하는 룸번호입니다.',
            'db'        => '저장 중 오류가 발생했습니다.',
        ];

        return $this->response->setJSON([
            'status'  => 'error',
            'message' => $messages[$result['error']] ?? '저장 실패',
            'token'   => csrf_hash(),
        ])->setStatusCode(400);
    }


    // 룸 리스트 불러오기
    public function listRoom()
    {
        // 로그인 한 사용자가 등록한 룸만
        $user = auth()->user();
        if (!$user) {
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => '로그인 정보가 없습니다.',
            ])->setStatusCode(401);
        }

        $rooms = $this->roomService->listRoom((int)$user->id);

        return $this->response->setJSON([
            'status' => 'success',
            'data'   => $rooms,
        ]);
    }

    // 룸 수정
    public function updateRoom(int $id)
    {
        $user = auth()->user();
        if (!$user) {
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => '로그인 정보가 없습니다.',
                'token'   => csrf_hash(),
            ])->setStatusCode(401);
        }

        $req = $this->request->getPost();
        $payload = [
            'room_number'   => trim((string)($req['room_number'] ?? '')),
            'room_type'     => trim((string)($req['room_type'] ?? '')),
            'room_area'     => trim((string)($req['room_area'] ?? '')),
            'room_capacity' => $req['room_capacity'] ?? null,
        ];

        // 1차 검증
        if ($payload['room_number'] === '') {
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => '룸번호는 필수입니다.',
                'token'   => csrf_hash(),
            ])->setStatusCode(422);
        }

        // 서비스 호출
        $result = $this->roomService->updateRoom((int)$user->id, $id, $payload);

        if ($result['ok']) {
            return $this->response->setJSON([
                'status' => 'success',
                'token'  => csrf_hash(),
            ]);
        }

        // 오류 메시지 매핑
        $messages = [
            'duplicate' => '이미 존재하는 룸번호입니다.',
            'invalid'   => '입력값이 올바르지 않습니다.',
            'db'        => '수정 실패',
        ];

        return $this->response->setJSON([
            'status'  => 'error',
            'message' => $messages[$result['error']] ?? '수정 실패',
            'token'   => csrf_hash(),
        ])->setStatusCode(400);
    }

    // 룸 삭제
    public function deleteRoom(int $id)
    {
        $user = auth()->user();
        if (!$user) {
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => '로그인 정보가 없습니다.',
                'token'   => csrf_hash(),
            ])->setStatusCode(401);
        }

        $result = $this->roomService->deleteRoom((int)$user->id, $id);

        if ($result['ok']) {
            return $this->response->setJSON(['status' => 'success', 'token' => csrf_hash()]);
        }

        // 에러 매핑
        $map = [
            'blocked'                => '입주 중인 룸은 삭제할 수 없습니다.',
            'db'                     => '삭제 실패',
        ];

        return $this->response->setJSON([
            'status'  => $result['error'] === 'blocked' ? 'blocked' : 'error',
            'message' => $map[$result['error']] ?? '삭제 실패',
            'token'   => csrf_hash(),
        ])->setStatusCode(400);
    }

}
