<?php
// 직영점 추가 버튼으로 등록시 지점 user_code 생성
if (! function_exists('make_next_child_code')) {
    function make_next_child_code(string $parentCode, array $children): string
    {
        $max = 0;
        foreach ($children as $code) {
            if (preg_match('/^' . preg_quote($parentCode, '/') . '\-(\d+)$/', (string) $code, $m)) {
                $max = max($max, (int) $m[1]);
            }
        }
        return $parentCode . '-' . ($max + 1);
    }
}
