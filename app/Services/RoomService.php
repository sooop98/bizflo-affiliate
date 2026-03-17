<?php
namespace App\Services;

use App\Models\RoomModel;

class RoomService
{
    protected RoomModel $roomModel;

    public function __construct()
    {
        $this->roomModel = new RoomModel();
    }

    // 룸 추가
    public function createRoom(int $userId, array $data): array
    {
        if (empty($data['room_number'])) {
            return ['ok' => false, 'error' => 'invalid'];
        }

        if (isset($data['room_capacity']) && $data['room_capacity'] !== '' && !is_numeric($data['room_capacity'])) {
            return ['ok' => false, 'error' => 'invalid'];
        }

        if ($this->roomModel->existsByUserAndNumber($userId, $data['room_number'])) {
            return ['ok' => false, 'error' => 'duplicate'];
        }

        if (empty($data['room_area'])) {
            return ['ok' => false, 'error' => 'invalid'];
        }

        $saved = $this->roomModel->createRoom($userId, $data);
        return ['ok' => $saved, 'error' => $saved ? null : 'db'];
    }

    // 룸 리스트 불러오기
    public function listRoom(int $userId): array
    {
        return $this->roomModel->listRoom($userId);
    }

    // 룸 수정
    public function updateRoom(int $userId, int $roomId, array $data): array
    {
        if (isset($data['room_capacity']) && $data['room_capacity'] !== '' && !is_numeric($data['room_capacity'])) {
            return ['ok' => false, 'error' => 'invalid'];
        }

        return $this->roomModel->updateRoom($userId, $roomId, $data);
    }

    // 룸 삭제
    public function deleteRoom(int $userId, int $roomId): array
    {
        return $this->roomModel->deleteRoom($userId, $roomId);
    }
    
    //상주 업체 목록
    public function getResideCompanyList(array $q, int $userId): array
    {
        $allowedSort = [
            'room_number','company_room','company_name',
            'end_contract','contract_month','contract_money','updated_at','id'
        ];
        $sort  = in_array($q['sort'] ?? '', $allowedSort, true) ? $q['sort'] : 'room_number';

        $order = strtolower((string)($q['order'] ?? 'asc'));
        $order = in_array($order, ['asc','desc'], true) ? $order : 'asc';

        $searchType = $q['searchType'] ?? null;
        $keyword    = isset($q['keyword']) ? mb_substr(trim($q['keyword']), 0, 100) : null;

        $perPage = ($q['perPage'] ?? 10) ?: 10;
        if ($perPage < 5)   $perPage = 5;
        if ($perPage > 100) $perPage = 100;

        $filters = [
            'company_occupancy' => 'Y',   // 상주 업체만
        ];
        if ($keyword) {
            $filters['keyword']     = $keyword;
        }

        $list = $this->roomModel->getResideCompanyList($sort, $order, $perPage, $filters, $userId);

        return [$list, $this->roomModel->pager, [
            'sort'       => $sort,
            'order'      => $order,
            'keyword'    => $keyword,
            'perPage'    => $perPage,
        ]];
    }
}
