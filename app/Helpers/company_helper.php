<?php

if (! function_exists('label_contract_type')) {
    function label_contract_type(?int $code): string {
        $map = [
            1 => '신규',
            2 => '이전',
            3 => '연장',
            4 => '재계약',
            5 => '종료',
            6 => '미수',
        ];
        return $map[$code] ?? '-';
    }
}

if (! function_exists('label_company_type')) {
    function label_company_type(?string $code): string {
        $map = [
            'P' => '개인사업자',
            'C' => '법인사업자',
            'E' => '기타',
        ];
        return $map[$code] ?? '-';
    }
}

if (! function_exists('label_room_status')) {
    function label_room_status(?string $code): string {
        $map = [
            'F' => '입주중',
            'E' => '공실',
        ];
        return $map[$code] ?? '-';
    }
}

if (! function_exists('label_payment_method')) {
    function label_payment_method(?string $code): string {
        $map = [
            'A' => '자동이체',
            'C' => '카드',
            'B' => '계좌이체',
            'V' => '방문카드',
            'S' => '스마트스토어',
            'J' => '자사몰',
            'O' => '외부결제',
        ];
        return $map[$code] ?? '-';
    }
}

if (! function_exists('label_payment_receipt')) {
    function label_payment_receipt(?int $code): string {
        $map = [
            1 => '미발행',
            2 => '세금계산서발행',
            3 => '현금영수증발행',
        ];
        return $map[$code] ?? '-';
    }
}

if (! function_exists('label_sales_type')) {
    function label_sales_type(?string $code): string {
        $map = [
            'IP' => '외부로소개(개인)',
            'IC' => '외부로소개(법인)',
            'RP' => '외부소개(개인)',
            'RC' => '외부소개(법인)',
            'SF' => '자체',
            'SE' => '부가서비스',
        ];
        return $map[$code] ?? '-';
    }
}

if (! function_exists('label_document_type')) {
    function label_document_type(?string $code): string {
        $map = [
            'E' => '전자계약',
            'P' => '서면계약',
            'N' => '미작성',
        ];
        return $map[$code] ?? '-';
    }
}

if (! function_exists('label_document_type_with_link')) {
    function label_document_type_with_link(?string $code, ?string $filePath): string {
        switch ($code) {
            case 'E': return '전자계약';
            case 'P': 
                if ($filePath) {
                    return '<a href="' . esc($filePath) . '" target="_blank">서면계약</a>';
                }
                return '서면계약';
            case 'N': return '미작성';
            default:  return '-';
        }
    }
}

if (! function_exists('public_doc_url')) {
    function public_doc_url(?string $storedPath): ?string {
        if (!$storedPath) return null;                       // ex) 'biz_contract/xxx.png'
        return base_url('uploads/' . ltrim($storedPath, '/'));// → 절대 URL
    }
}

if (! function_exists('short_memo')) {
    function short_memo(?string $memo, int $limit = 16): string {
        $memo = trim((string)$memo);
        if ($memo === '') return '-';
        return (mb_strlen($memo) > $limit)
            ? mb_strimwidth($memo, 0, $limit, '...')
            : $memo;
    }
}

if (! function_exists('label_contract_type_bottom')) {
    function label_contract_type_bottom(?string $type): string
    {
        $labels = [
            '1' => '신규',
            '2' => '이전',
            '3' => '연장',
            '4' => '재계약',
            '5' => '종료',
            '6' => '미수',
        ];
        return $labels[$type] ?? '-';
    }
}

if (! function_exists('label_contract_type_top')) {
    function label_contract_type_top(?string $type): string
    {
        $labels = [
            '1' => '신규',
            '2' => '이전',
            '3' => '연장',
            '4' => '재계약',
            '5' => '종료',
            '6' => '미수',
        ];
        return $labels[$type] ?? '-';
    }
}

if (! function_exists('class_contract_type_top')) {
    function class_contract_type_top(?string $type): string
    {
        $classes = [
            '1' => 'contract-newtop',
            '2' => 'contract-extendtop',
            '3' => 'contract-prevtop',
            '4' => 'contract-renewtop',
            '5' => 'contract-endtop',
            '6' => 'contract-nometop',
        ];
        return $classes[$type] ?? '';
    }
}

// 주민등록번호 하이픈 포맷 (마스킹 없음)
if (! function_exists('format_resident_number')) {
    function format_resident_number(?string $value): string {
        $v = (string) $value;
        $digits = preg_replace('/\D+/', '', $v);
        if (strlen($digits) !== 13) {
            return $v;
        }
        return substr($digits, 0, 6) . '-' . substr($digits, 6, 7);
    }
}