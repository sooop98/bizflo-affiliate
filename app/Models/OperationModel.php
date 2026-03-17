<?php
namespace App\Models;

use CodeIgniter\Model;

class OperationModel extends Model
{
    protected $table      = 'user_details';
    protected $primaryKey = 'id';
    protected $returnType = 'array';

    public function getHeadByLoginUser(int $loginUserId): ?array
    {
        return $this->db->table('user_details ud')
            ->select('ud.*, u.username AS user_login')
            ->join('users u', 'u.id = ud.user_id', 'left')
            ->where('ud.user_type', 'M')
            ->where('ud.user_id', $loginUserId)
            ->get()->getRowArray() ?: null;
    }

    // 해당 본사의 모든 지점(S) (드롭다운 옵션용)
    public function getAllBranchesByHeadCode(string $headCode): array
    {
        return $this->db->table('user_details b')
            ->select('b.*, u.username AS user_login')
            ->join('users u', 'u.id = b.user_id', 'left')
            ->where('b.user_type', 'S')
            ->where('b.service_ing', 1) 
            ->like('b.user_code', $headCode . '-', 'after') // 예: 26-%
            ->orderBy('b.user_code', 'ASC')
            ->get()->getResultArray();
    }

    public function resolveSwitchTarget(int $loginUserId, int $targetUserId, string $targetType): ?array
    {
        $head = $this->getHeadByLoginUser($loginUserId);
        if (!$head) return null;

        if ($targetType === 'M') {
            // 본인 본사로 전환인지 확인
            return ((int)$head['user_id'] === $targetUserId) ? $head : null;
        }

        // 지점은 내 본사코드로 시작하는지 확인
        $branch = $this->db->table('user_details b')
            ->select('b.*, u.username AS user_login')
            ->join('users u', 'u.id = b.user_id', 'left')
            ->where('b.user_type', 'S')
            ->where('b.user_id', $targetUserId)
            ->like('b.user_code', $head['user_code'] . '-', 'after')
            ->get()->getRowArray();

        return $branch ?: null;
    }

    // 로그인한 본사 정보
    public function fetchHeadByLoginUser(int $loginUserId): ?array
    {
        $rankSQL = "
          SELECT * FROM (
            SELECT
              us.user_id,
              us.staff_name,
              us.staff_mobile,
              us.staff_email,
              @rn := IF(@prev = us.user_id, @rn + 1, 1) AS rn,
              @prev := us.user_id
            FROM user_staff us
            CROSS JOIN (SELECT @prev := 0, @rn := 0) vars
            WHERE us.deleted_at IS NULL
            ORDER BY us.user_id, us.id ASC
          ) ranked
        ";

        $b = $this->db->table('user_details ud')
            ->select("
                ud.*,
                u.username AS user_login,
                s1.staff_name  AS staff1_name,  s1.staff_mobile  AS staff1_mobile,  s1.staff_email  AS staff1_email,
                s2.staff_name  AS staff2_name,  s2.staff_mobile  AS staff2_mobile,  s2.staff_email  AS staff2_email
            ")
            ->join('users u', 'u.id = ud.user_id', 'left')
            ->join("($rankSQL) s1", 's1.user_id = ud.user_id AND s1.rn = 1', 'left')
            ->join("($rankSQL) s2", 's2.user_id = ud.user_id AND s2.rn = 2', 'left')
            ->where('ud.user_type', 'M')
            ->where('ud.user_id', $loginUserId);

        $row = $b->get()->getRowArray();
        return $row ?: null;
    }

    // 지점 총 개수
    public function countBranchesByHeadCode(string $headCode, string $keyword = ''): int
    {
        $rankSQL = "
          SELECT * FROM (
            SELECT
              us.user_id,
              us.staff_name,
              @rn := IF(@prev = us.user_id, @rn + 1, 1) AS rn,
              @prev := us.user_id
            FROM user_staff us
            CROSS JOIN (SELECT @prev := 0, @rn := 0) vars
            WHERE us.deleted_at IS NULL
            ORDER BY us.user_id, us.id ASC
          ) ranked
        ";

        $b = $this->db->table('user_details b')
            ->select('COUNT(DISTINCT b.id) AS cnt')
            ->join('users ub', 'ub.id = b.user_id', 'left')
            ->join("($rankSQL) s1", 's1.user_id = b.user_id AND s1.rn = 1', 'left')
            ->join("($rankSQL) s2", 's2.user_id = b.user_id AND s2.rn = 2', 'left')
            ->where('b.user_type', 'S')
            ->like('b.user_code', $headCode.'-', 'after'); // 26-%

        if ($keyword !== '') {
            $b->groupStart()
              ->like('b.business_name', $keyword)
              ->orLike('b.address', $keyword)
              ->orLike('ub.username', $keyword)
              ->orLike('s1.staff_name', $keyword)
              ->orLike('s2.staff_name', $keyword)
            ->groupEnd();
        }

        return (int)($b->get()->getRow('cnt') ?? 0);
    }

    // 지점 데이터
    public function fetchBranchPageByHeadCode(string $headCode, string $keyword, int $limit, int $offset): array
    {
        $rankSQL = "
          SELECT * FROM (
            SELECT
              us.user_id,
              us.staff_name,
              us.staff_mobile,
              us.staff_email,
              @rn := IF(@prev = us.user_id, @rn + 1, 1) AS rn,
              @prev := us.user_id
            FROM user_staff us
            CROSS JOIN (SELECT @prev := 0, @rn := 0) vars
            WHERE us.deleted_at IS NULL
            ORDER BY us.user_id, us.id ASC
          ) ranked
        ";

        $b = $this->db->table('user_details b')
            ->select("
                b.*,
                ub.username AS user_login,
                s1.staff_name AS staff1_name, s1.staff_mobile AS staff1_mobile, s1.staff_email AS staff1_email,
                s2.staff_name AS staff2_name, s2.staff_mobile AS staff2_mobile, s2.staff_email AS staff2_email
            ")
            ->join('users ub', 'ub.id = b.user_id', 'left')
            ->join("($rankSQL) s1", 's1.user_id = b.user_id AND s1.rn = 1', 'left')
            ->join("($rankSQL) s2", 's2.user_id = b.user_id AND s2.rn = 2', 'left')
            ->where('b.user_type', 'S')
            ->like('b.user_code', $headCode.'-', 'after');

        if ($keyword !== '') {
            $b->groupStart()
              ->like('b.business_name', $keyword)
              ->orLike('b.address', $keyword)
              ->orLike('ub.username', $keyword)
              ->orLike('s1.staff_name', $keyword)
              ->orLike('s2.staff_name', $keyword)
            ->groupEnd();
        }

        return $b->orderBy('b.user_code', 'ASC')
                 ->limit($limit, $offset)
                 ->get()->getResultArray();
    }

    // 본사 검색
    public function headMatchesKeyword(int $loginUserId, string $keyword): bool
    {
        if ($keyword === '') return true; // 검색어 없으면 본사 보이기

        $b = $this->db->table('user_details ud')
            ->select('1', false)                       // 존재 여부만 체크
            ->join('users u', 'u.id = ud.user_id', 'left')
            // 담당자 이름 매칭을 위해 user_staff 한 번만 조인(중복 행은 LIMIT 1로 무시)
            ->join(
                'user_staff us',
                'us.user_id = ud.user_id AND us.deleted_at IS NULL',
                'left'
            )
            ->where('ud.user_type', 'M')
            ->where('ud.user_id', $loginUserId)
            ->groupStart()
                ->like('ud.business_name', $keyword)   // 본사명
                ->orLike('ud.address', $keyword)       // 본사 주소
                ->orLike('u.username', $keyword)       // 로그인 ID
                ->orLike('us.staff_name', $keyword)    // 담당자 이름(아무 명이나 매칭되면 OK)
            ->groupEnd()
            ->limit(1);

        return (bool) $b->get()->getRowArray();
    }

    // 검색 지점 데이터
    public function fetchBranchByUserId(int $branchUserId): ?array
    {
        $rankSQL = "
        SELECT * FROM (
            SELECT us.user_id, us.staff_name, us.staff_mobile, us.staff_email,
                @rn := IF(@prev = us.user_id, @rn + 1, 1) AS rn,
                @prev := us.user_id
            FROM user_staff us
            CROSS JOIN (SELECT @prev := 0, @rn := 0) v
            WHERE us.deleted_at IS NULL
            ORDER BY us.user_id, us.id ASC
        ) ranked
        ";

        return $this->db->table('user_details b')
            ->select("
            b.*,
            u.username AS user_login,
            s1.staff_name AS staff1_name, s1.staff_mobile AS staff1_mobile, s1.staff_email AS staff1_email,
            s2.staff_name AS staff2_name, s2.staff_mobile AS staff2_mobile, s2.staff_email AS staff2_email
            ")
            ->join('users u', 'u.id = b.user_id', 'left')
            ->join("($rankSQL) s1", 's1.user_id = b.user_id AND s1.rn = 1', 'left')
            ->join("($rankSQL) s2", 's2.user_id = b.user_id AND s2.rn = 2', 'left')
            ->where('b.user_type', 'S')
            ->where('b.user_id', $branchUserId)
            ->get()->getRowArray() ?: null;
    }

    // 지점 검색 결과
    public function branchMatchesKeyword(int $branchUserId, string $keyword): bool
    {
        if ($keyword === '') return true;

        return (bool) $this->db->table('user_details b')
            ->select('1', false)
            ->join('users u', 'u.id = b.user_id', 'left')
            ->join('user_staff us', 'us.user_id = b.user_id AND us.deleted_at IS NULL', 'left')
            ->where('b.user_type', 'S')
            ->where('b.user_id', $branchUserId)
            ->groupStart()
                ->like('b.business_name', $keyword)
                ->orLike('b.address', $keyword)
                ->orLike('u.username', $keyword)
                ->orLike('us.staff_name', $keyword)
            ->groupEnd()
            ->limit(1)
            ->get()->getRowArray();
    }

}
