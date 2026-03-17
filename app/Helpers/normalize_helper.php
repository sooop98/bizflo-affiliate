<?php

if (! function_exists('to_int_or_null')) {
    function to_int_or_null($v): ?int {
        if ($v === null || $v === '') return null;
        return (int) preg_replace('/[^\d-]/', '', (string) $v);
    }
}

if (! function_exists('clean_str_or_null')) {
    function clean_str_or_null($v): ?string {
        if ($v === null) return null;
        $v = trim((string) $v);
        return $v === '' ? null : $v;
    }
}

if (! function_exists('norm_date_or_null')) {
    function norm_date_or_null(?string $v): ?string {
        if ($v === null || $v === '') return null;
        $v = preg_replace('/[.\/]/', '-', trim($v));
        if (!preg_match('/^\d{4}-\d{1,2}-\d{1,2}$/', $v)) return null;
        [$y, $m, $d] = array_map('intval', explode('-', $v));
        if (!checkdate($m, $d, $y)) return null;
        return sprintf('%04d-%02d-%02d', $y, $m, $d);
    }
}

if (! function_exists('norm_contract_type')) {
    function norm_contract_type($v): ?int {
        $allow = [1,2,3,4,5,6];
        if ($v === null || $v === '') return null;
        $v = (int) $v;
        return in_array($v, $allow, true) ? $v : null;
    }
}
