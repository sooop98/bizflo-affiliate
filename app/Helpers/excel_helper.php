<?php

if (! function_exists('xl_norm')) {
    function xl_norm($v): string {
          $s = (string)$v;

        // 제로폭/nbsp 제거
        $s = preg_replace('/[\x{FEFF}\x{00A0}\x{200B}-\x{200D}]/u', '', $s);
        $s = trim($s);

        // 전각→반각
        if (function_exists('mb_convert_kana')) {
            $s = mb_convert_kana($s, 'asKV', 'UTF-8');
        }

        // (주)/㈜/주식회사 통일: 완전히 제거
        $s = preg_replace('/^\s*(?:\(주\)|㈜|주식회사)\s*/u', '', $s);

        // 특수문자 주변 공백 정리 & 공백 제거
        $s = preg_replace('/\s*&\s*/u', '&', $s);
        $s = preg_replace('/\s+/u', '', $s);

        // 대문자화
        $s = mb_strtoupper($s, 'UTF-8');

        return $s;
    }
}
if (! function_exists('xl_s')) {
    function xl_s(array $row, int $i): string { return trim((string)($row[$i] ?? '')); }
}
if (! function_exists('xl_only_digits')) {
    function xl_only_digits($s): string { return preg_replace('/\D+/', '', (string)$s); }
}
if (! function_exists('xl_is_email')) {
    function xl_is_email(?string $s): bool { return $s !== '' && filter_var($s, FILTER_VALIDATE_EMAIL); }
}
if (! function_exists('xl_norm_room')) {
    function xl_norm_room(?string $s): string {
        $s = trim((string)$s);
        if (function_exists('mb_convert_kana')) $s = mb_convert_kana($s, 'as', 'UTF-8');
        $s = preg_replace('/\s+/', '', $s);
        return preg_replace('/(호실|호수|호)$/u', '', $s);
    }
}
if (! function_exists('xl_to_int')) {
    function xl_to_int($val): int { return (int) str_replace([',','₩'], '', trim((string)$val)); }
}
if (! function_exists('xl_to_date')) {
    function xl_to_date($val): ?string { return !empty($val) ? date('Y-m-d', strtotime($val)) : null; }
}

/** 시트 헤더(한 행)에서 라벨→열인덱스 맵 생성 */
if (! function_exists('xl_map_header')) {
    function xl_map_header($sheet, int $headerRow, array $wanted): array {
        $map = [];
        $max = Coordinate::columnIndexFromString($sheet->getHighestColumn());
        for ($c = 1; $c <= $max; $c++) {
            $title = trim((string) $sheet->getCellByColumnAndRow($c, $headerRow)->getValue());
            foreach ($wanted as $label => $key) {
                if ($title === $label && ! isset($map[$key])) $map[$key] = $c;
            }
        }
        return $map;
    }
}

/** 일반 셀 값을 문자열로 정규화해서 읽기 */
if (! function_exists('xl_cell')) {
    function xl_cell($sheet, int $row, ?int $col): string {
        if (! $col) return '';
        $v = $sheet->getCellByColumnAndRow($col, $row)->getValue();
        return xl_norm($v); // 이미 쓰고 있는 정규화 함수
    }
}

/** 날짜 셀 읽기: serial/포맷문자열 모두 지원 → 'Y-m-d' 또는 null */
if (! function_exists('xl_cell_date')) {
    function xl_cell_date($sheet, int $row, ?int $col): ?string {
        if (! $col) return null;
        $cell = $sheet->getCellByColumnAndRow($col, $row);
        $v    = $cell->getValue();

        if ($v !== null && $v !== '' && is_numeric($v)) {
            try { return XlsDate::excelToDateTimeObject((float)$v)->format('Y-m-d'); } catch (\Throwable $e) {}
        }
        $s = trim((string) $cell->getFormattedValue());
        if ($s === '') $s = trim((string) $v);
        $s = str_replace(['.','/','년','월','일'], ['-','-','-','-',''], $s);
        $s = trim($s, '- ');
        $ts = strtotime($s);
        return $ts ? date('Y-m-d', $ts) : null;
    }
}

if (! function_exists('xl_clean_email')) {
    function xl_clean_email(?string $s): string {
        $s = (string) $s;
        // 제로폭/비가시 공백 제거
        $s = preg_replace('/\x{FEFF}|\x{00A0}|\x{200B}|\x{200C}|\x{200D}/u', '', $s);
        // mailto: 제거
        if (stripos($s, 'mailto:') === 0) $s = substr($s, 7);
        // 전각 -> 반각
        if (function_exists('mb_convert_kana')) $s = mb_convert_kana($s, 'as', 'UTF-8');
        // 공백/개행 제거
        return trim(preg_replace('/\s+/', '', $s));
    }
}

if (!function_exists('xl_norm_company')) {
    function xl_norm_company(?string $s): string {
        $s = (string) $s;
        // 제로폭/nbsp류 제거
        $s = preg_replace('/\x{FEFF}|\x{00A0}|\x{200B}|\x{200C}|\x{200D}/u', '', $s);
        $s = trim($s);

        // 전각 → 반각, 공백 정리
        if (function_exists('mb_convert_kana')) {
            // a:영숫자 s:공백 k/K:카나 v:반점 기호 정규화 (과하지만 안전)
            $s = mb_convert_kana($s, 'asKV', 'UTF-8');
        }
        $s = preg_replace('/\s+/u', ' ', $s); // 다중 공백 하나로

        // 법인 표기 통일: 매칭용으로는 아예 제거
        $s = preg_replace('/\((주|유|사|재)\)|㈜|주식회사|유한회사|사단법인|재단법인|합자회사|합명회사/u', '', $s);

        // 자잘한 구분점 제거
        $s = preg_replace('/[·・ㆍ\.\-_,]/u', '', $s);

        return trim($s);
    }
}

if (!function_exists('xl_norm_roomnum')) {
    /** room_info.room_number 정규화: 전각→반각, 공백/보이지않는문자 제거 */
    function xl_norm_roomnum(string $v): string
    {
        if (function_exists('mb_convert_kana')) $v = mb_convert_kana($v, 'as', 'UTF-8');
        $v = preg_replace('/\x{FEFF}|\x{00A0}|\x{200B}|\x{200C}|\x{200D}/u', '', $v);
        return trim(preg_replace('/\s+/', '', $v));
    }
}


/** 전달한 값들이 모두 빈 값인지 체크 */
if (! function_exists('xl_all_empty')) {
    function xl_all_empty(array $vals): bool {
        foreach ($vals as $v) if ($v !== '' && $v !== null) return false;
        return true;
    }
}

// ===== 매핑 =====
if (! function_exists('xl_map_company_type')) {
    function xl_map_company_type($v): ?string {
        return match(trim((string)$v)) { '법인사업자'=>'C','개인사업자'=>'P','기타'=>'E', default=>null };
    }
}
if (! function_exists('xl_map_payment_method')) {
    function xl_map_payment_method($v): ?string {
        return match(trim((string)$v)) { '자동이체'=>'A','카드'=>'C','계좌이체'=>'B','방문카드'=>'V','자사몰'=>'J','스마트스토어'=>'S', '외부결제'=>'O', default=>null };
    }
}
if (! function_exists('xl_map_contract_type')) {
    function xl_map_contract_type($v): ?int {
        return match(trim((string)$v)) { '신규'=>1,'이전'=>2,'연장'=>3,'재계약'=>4,'종료'=>5,'미수'=>6, default=>null };
    }
}
if (! function_exists('xl_map_receipt')) {
    function xl_map_receipt($v): ?int {
        return match(trim((string)$v)) { '세금계산서'=>2,'현금영수증'=>3,'미발행'=>1, default=>null };
    }
}
if (! function_exists('xl_map_doc_type')) {
    function xl_map_doc_type($v): ?string {
        return match(trim((string)$v)) { '전자계약'=>'E','서면계약'=>'P','미작성'=>'N', default=>null };
    }
}
if (! function_exists('xl_map_sales_type')) {
    function xl_map_sales_type($v): ?string {
        return match(trim((string)$v)) { '외부로소개(개인)'=>'IP','외부로소개(법인)'=>'IC','외부소개(개인)'=>'RP','외부소개(법인)'=>'RC','자체'=>'SF','부가서비스'=>'SE', default=>null };
    }
}
