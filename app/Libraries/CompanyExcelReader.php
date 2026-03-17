<?php
namespace App\Libraries;

use PhpOffice\PhpSpreadsheet\IOFactory;
use CodeIgniter\HTTP\Files\UploadedFile;

use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Shared\Date as XlsDate;

class CompanyExcelReader
{
    // 비상주 업체 엑셀 대량 등록
    public function parseVirtual(UploadedFile $file): array
    {
        helper('excel');

        // 기본 반환 값 준비
        $companies = [];
        $contracts = [];
        $errorsCompany = [];
        $errorsContract = [];
        $roomsNorm = [];

        try {
            $spreadsheet = IOFactory::load($file->getTempName());

            /* ===== 시트1: 업체정보  ===== */
            $sheet1 = $spreadsheet->getSheet(0)->toArray();
            $seenRoom = [];

            foreach ($sheet1 as $i => $row) {
                if ($i < 7) continue;
                $rowNo = $i + 1;

                $room  = xl_s($row, 0);
                $ctypeL= xl_s($row, 4);
                $name  = xl_s($row, 5);

                if ($room === '' && $ctypeL === '' && $name === '') continue;

                $ctype = xl_map_company_type($ctypeL);
                $roomN = xl_norm_room($room);

                $missing = [];
                foreach ([0=>'호수',4=>'사업자유형',5=>'사업자명',6=>'대표자명'] as $idx=>$label) {
                    if (xl_s($row, $idx) === '') $missing[] = $label;
                }
                $bizRaw = xl_s($row, 7);
                $corp   = xl_s($row, 8);
                if ($ctype === null) $missing[] = '사업자유형(값 불일치)';
                

                if ($missing) {
                    $errorsCompany[] = ['row'=>$rowNo, 'reason'=>'필수값 누락: '.implode(', ', $missing)];
                    continue;
                }

                $email = xl_s($row, 13);
                if ($bizRaw !== '' && !preg_match('/^\d{3}-?\d{2}-?\d{5}$/', $bizRaw)) { $errorsCompany[]=['row'=>$rowNo,'reason'=>'형식 오류: 사업자등록번호']; continue; }
                if ($corp   !== '' && !preg_match('/^\d{4}-?\d{2}-?\d{6}-?\d$/', $corp))   { $errorsCompany[]=['row'=>$rowNo,'reason'=>'형식 오류: 법인등록번호']; continue; }
                if ($email  !== '' && !xl_is_email($email))                               { $errorsCompany[]=['row'=>$rowNo,'reason'=>'형식 오류: 대표자 이메일']; continue; }
                if (isset($seenRoom[$roomN])) { $errorsCompany[]=['row'=>$rowNo,'reason'=>'중복: 호수(파일 내)']; continue; }

                $seenRoom[$roomN] = true;
                $roomsNorm[$roomN] = true;

                $secRaw  = xl_s($row, 2); // 보증금
                $mntRaw  = xl_s($row, 3); // 관리비

                if ($secRaw !== '' && !preg_match('/^\d+(?:,\d{3})*$/', $secRaw)) {
                    $errorsCompany[] = ['row'=>$rowNo,'reason'=>'형식 오류: 보증금'];
                    continue;
                }
                if ($mntRaw !== '' && !preg_match('/^\d+(?:,\d{3})*$/', $mntRaw)) {
                    $errorsCompany[] = ['row'=>$rowNo,'reason'=>'형식 오류: 관리비'];
                    continue;
                }

                // 쉼표 제거 후 정수 변환
                $securityDeposit  = ($secRaw === '') ? null : (int) str_replace(',', '', $secRaw);
                $maintenanceFee   = ($mntRaw === '') ? null : (int) str_replace(',', '', $mntRaw);

                $companies[] = [
                    'rowNo'    => $rowNo,
                    'roomNorm' => $roomN,
                    'key'      => $roomN.'|'.xl_norm($name),
                    'company'  => [
                        'company_room'         => $room,
                        'company_type'         => $ctype,
                        'company_name'         => $name,
                        'ceo_name'             => xl_s($row, 6),
                        'floor_no'             => xl_s($row, 1),
                        'security_deposit'     => $securityDeposit,
                        'maintenance_fee'      => $maintenanceFee,
                        'company_businessnum'  => $bizRaw,
                        'corporation_number'   => $corp,
                        'resident_number'      => explode('-', (string)($row[9] ?? ''))[0] ?? null,
                        'resident_number_back' => explode('-', (string)($row[9] ?? ''))[1] ?? null,
                        'company_industry'     => xl_s($row, 10),
                        'company_item'         => xl_s($row, 11),
                        'ceo_number'           => xl_s($row, 12),
                        'ceo_email'            => $email,
                        'company_address'      => xl_s($row, 14),
                        'memo'                 => xl_s($row, 24),
                        'company_occupancy'    => 'N',
                        'company_status'       => 1,
                    ],
                    'staffs' => $this->collectStaffVirtual($row),
                ];
            }

            /* ===== 시트2: 계약정보  ===== */
            $sheet = $spreadsheet->getSheet(1);
            $start = 9; // 데이터 시작 행
            $lastA = $sheet->getHighestDataRow('A');
            $lastB = $sheet->getHighestDataRow('B');
            $last  = max($lastA, $lastB);

            $norm = static function($v) {
                $s = (string)$v;
                $s = preg_replace('/\x{FEFF}|\x{00A0}|\x{200B}|\x{200C}|\x{200D}/u', '', $s);
                return trim($s);
            };
            $normRoom = static function($v) use ($norm) {
                $s = $norm($v);
                if (function_exists('mb_convert_kana')) $s = mb_convert_kana($s, 'as', 'UTF-8');
                $s = preg_replace('/\s+/', '', $s);
                return preg_replace('/(호실|호수|호)$/u', '', $s);
            };
            $isEmptyRow = static function(array $fields): bool {
                foreach ($fields as $f) if ($f !== '') return false;
                return true;
            };

            for ($r = $start; $r <= $last; $r++) {
                $A = $norm($sheet->getCell("A{$r}")->getValue()); // 호수
                $B = $norm($sheet->getCell("B{$r}")->getValue()); // 사업자명
                $C = trim((string)$sheet->getCell("C{$r}")->getFormattedValue()); // 계약일
                $D = trim((string)$sheet->getCell("D{$r}")->getFormattedValue()); // 계약시작일
                $E = trim((string)$sheet->getCell("E{$r}")->getFormattedValue()); // 계약만료일
                $F = $norm($sheet->getCell("F{$r}")->getValue()); // 금액
                $G = $norm($sheet->getCell("G{$r}")->getValue()); // 결제수단
                $H = $norm($sheet->getCell("H{$r}")->getValue()); // 상태
                $I = $norm($sheet->getCell("I{$r}")->getValue()); // 계약기간(월)
                $J = $norm($sheet->getCell("J{$r}")->getValue()); // 계산서/영수증
                $K = $norm($sheet->getCell("K{$r}")->getValue()); // 계약서
                $L = $norm($sheet->getCell("L{$r}")->getValue()); // 매출구분
                $M = $norm($sheet->getCell("M{$r}")->getValue()); // 제휴지점
                $N = $norm($sheet->getCell("N{$r}")->getValue()); // 중개수수료

                // 완전 빈 행이면 스킵
                if ($isEmptyRow([$A,$B,$C,$D,$E,$F,$G,$H])) {
                    continue;
                }

                $rowNo = $r;

                // 필수값
                foreach ([[$A,'호수'],[$B,'사업자명'],[$C,'계약일'],[$D,'계약시작일'],[$E,'계약만료일'],[$F,'결제금액'],[$G,'결제수단'],[$H,'상태']] as [$val,$label]) {
                    if ($val === '') { $errorsContract[] = ['row'=>$rowNo,'reason'=>'필수값 누락: '.$label]; continue 2; }
                }

                $key = $normRoom($A).'|'.xl_norm($B);

                $contractDay = xl_to_date($C);
                $startDt     = xl_to_date($D);
                $endDt       = xl_to_date($E);
                if (!$contractDay || !$startDt || !$endDt) { $errorsContract[]=['row'=>$rowNo,'reason'=>'형식 오류: 날짜']; continue; }

                if (!preg_match('/^\d+(?:,\d{3})*$/', $F)) { $errorsContract[]=['row'=>$rowNo,'reason'=>'형식 오류: 결제금액']; continue; }

                $pay = xl_map_payment_method($G);
                $st  = xl_map_contract_type($H);
                if ($pay === null) { $errorsContract[]=['row'=>$rowNo,'reason'=>'형식 오류: 결제수단']; continue; }
                if ($st  === null) { $errorsContract[]=['row'=>$rowNo,'reason'=>'형식 오류: 상태'];     continue; }

                if ($I !== '' && !ctype_digit($I)) { $errorsContract[]=['row'=>$rowNo,'reason'=>'형식 오류: 계약기간(월)']; continue; }
                if ($N !== '' && !preg_match('/^\d+(?:,\d{3})*$/', $N)) { $errorsContract[]=['row'=>$rowNo,'reason'=>'형식 오류: 중개수수료']; continue; }

                $contracts[] = [
                    'rowNo' => $rowNo,
                    'key'   => $key,
                    'data'  => [
                        'contract_day'    => $contractDay,
                        'start_contract'  => $startDt,
                        'end_contract'    => $endDt,
                        'contract_money'  => (int)str_replace(',', '', $F),
                        'payment_method'  => $pay,
                        'contract_type'   => $st,
                        'contract_month'  => (int)($I ?: 0),
                        'payment_receipt' => xl_map_receipt($J),
                        'document_type'   => xl_map_doc_type($K),
                        'document_file'   => null,
                        'sales_type'      => xl_map_sales_type($L),
                        'coalition_company'=> $M,
                        'intro_money'     => (int)str_replace(',', '', $N ?: '0'),
                    ],
                ];
            }

        } catch (\Throwable $e) {
            $errorsCompany[] = ['row'=>0, 'reason'=>'파싱 오류: '.$e->getMessage()];
        }

        // 어떤 경우에도 반드시 배열 반환
        return [
            'companies'     => $companies,
            'contracts'     => $contracts,
            'errorsCompany' => $errorsCompany,
            'errorsContract'=> $errorsContract,
            'roomsNorm'     => array_keys($roomsNorm),
        ];
    }

    // 비상주 업체 엑셀 업로드 시 담당자 부분
    private function collectStaffVirtual(array $row): array
    {
        helper('excel');
        $out = [];
        if (xl_s($row,15) !== '') $out[] = ['name'=>xl_s($row,15),'email'=>xl_s($row,16),'mobile'=>xl_s($row,17)];
        if (xl_s($row,18) !== '') $out[] = ['name'=>xl_s($row,18),'email'=>xl_s($row,19),'mobile'=>xl_s($row,20)];
        if (xl_s($row,21) !== '') $out[] = ['name'=>xl_s($row,21),'email'=>xl_s($row,22),'mobile'=>xl_s($row,23)];
        return $out;
    }

    // 상주 업체 엑셀 업로드
    public function parseReside(UploadedFile $file): array
    {
        helper('excel');

        $companies     = [];
        $contracts     = [];
        $errorsCompany = [];
        $errorsContract= [];
        $roomsNorm     = [];

        try {
            $spreadsheet = IOFactory::load($file->getTempName());

            // 시트1: 업체정보  
            $sheet1 = $spreadsheet->getSheet(0)->toArray();
            $HEADER_ROW_1   = 4;  // 헤더 라인
            $DATA_START_1   = 7;  // 실제 데이터 시작 라인
            $seenRoom       = [];
            $seenRoomNo    = [];

            foreach ($sheet1 as $i => $row) {
                if ($i < $DATA_START_1) continue;
                $row = array_map(static fn($v) => is_null($v) ? '' : trim((string)$v), $row);
                $rowNo = $i + 1; 

                // 끝까지 빈 행이면 스킵
                if (implode('', $row) === '') continue;

                // 기본 필드
                $roomNo  = xl_s($row, 0); // 룸번호
                $room    = xl_s($row, 1); // 호수
                $ctypeL  = xl_s($row, 5);
                $cname   = xl_s($row, 6);
                $ceoName = xl_s($row, 7);

                // 모든 기본이 비면 스킵
                if ($roomNo === '' && $room === '' && $ctypeL === '' && $cname === '' && $ceoName === '') {
                    continue;
                }

                // 필수값 체크
                $missing = [];
                foreach ([0=>'룸번호', 1=>'호수', 5=>'사업자유형', 6=>'사업자명', 7=>'대표자명'] as $idx => $label) {
                    if (xl_s($row, $idx) === '') $missing[] = $label;
                }

                $bizRaw = xl_s($row, 8); // 사업자등록번호
                $corp   = xl_s($row, 9); // 법인등록번호
                $rrn    = xl_s($row, 10); // 주민등록번호

                $ctype  = xl_map_company_type($ctypeL);
                if ($ctype === null) $missing[] = '사업자유형(값 불일치)';

                if ($missing) {
                    $errorsCompany[] = ['row' => $rowNo, 'reason' => '필수값 누락: ' . implode(', ', $missing)];
                    continue;
                }

                // 형식 검증
                $email = xl_s($row, 14);
                if ($bizRaw !== '' && !preg_match('/^\d{3}-?\d{2}-?\d{5}$/', $bizRaw)) {
                    $errorsCompany[] = ['row' => $rowNo, 'reason' => '형식 오류: 사업자등록번호'];
                    continue;
                }
                if ($corp !== '' && !preg_match('/^\d{4}-?\d{2}-?\d{6}-?\d$/', $corp)) {
                    $errorsCompany[] = ['row' => $rowNo, 'reason' => '형식 오류: 법인등록번호'];
                    continue;
                }
                if ($email !== '' && !xl_is_email($email)) {
                    $errorsCompany[] = ['row' => $rowNo, 'reason' => '형식 오류: 대표자 이메일'];
                    continue;
                }

                $roomNorm = xl_norm_room($room);
                $roomNoNorm = xl_norm_room($roomNo);

                if ($roomNo !== '') {
                    if (isset($seenRoomNo[$roomNoNorm])) {
                        $errorsCompany[] = ['row' => $rowNo, 'reason' => '중복: 룸번호(파일 내)'];
                        continue;
                    }
                    $seenRoomNo[$roomNoNorm] = true;
                }

                if ($roomNorm === '') {
                    $errorsCompany[] = ['row' => $rowNo, 'reason' => '형식 오류: 호수'];
                    continue;
                }

                // 파일 내 중복 호수 방지
                if (isset($seenRoom[$roomNorm])) {
                    $errorsCompany[] = ['row' => $rowNo, 'reason' => '중복: 호수(파일 내)'];
                    continue;
                }
                $seenRoom[$roomNorm] = true;
                $roomsNorm[$roomNorm] = true;

                $secRaw  = xl_s($row, 3); // 보증금
                $mntRaw  = xl_s($row, 4); // 관리비

                if ($secRaw !== '' && !preg_match('/^\d+(?:,\d{3})*$/', $secRaw)) {
                    $errorsCompany[] = ['row'=>$rowNo,'reason'=>'형식 오류: 보증금'];
                    continue;
                }
                if ($mntRaw !== '' && !preg_match('/^\d+(?:,\d{3})*$/', $mntRaw)) {
                    $errorsCompany[] = ['row'=>$rowNo,'reason'=>'형식 오류: 관리비'];
                    continue;
                }

                // 쉼표 제거 후 정수 변환
                $securityDeposit  = ($secRaw === '') ? null : (int) str_replace(',', '', $secRaw);
                $maintenanceFee   = ($mntRaw === '') ? null : (int) str_replace(',', '', $mntRaw);

                // 주민등록번호 분리
                $rrnFront = null; $rrnBack = null;
                if ($rrn !== '') {
                    if (preg_match('/^(\d{6})-?(\d{7})$/', $rrn, $m)) {
                        $rrnFront = $m[1];
                        $rrnBack  = $m[2];
                    } else {
                        
                    }
                }

                // 회사 데이터 구성
                $companies[] = [
                    'rowNo'    => $rowNo,
                    'roomNorm' => $roomNorm,
                    'key'      => $roomNorm . '|' . xl_norm($cname),
                    'roomNumber'  => $roomNo,                     
                    'roomNumberN' => xl_norm_room($roomNo),       
                    'company'  => [
                        'company_room'         => $room,
                        'floor_no'             => xl_s($row, 2),   // 층수
                        'security_deposit'     => $securityDeposit,   // 보증금
                        'maintenance_fee'      => $maintenanceFee,   // 관리비           
                        'company_type'         => $ctype,
                        'company_name'         => $cname,
                        'ceo_name'             => $ceoName,
                        'company_businessnum'  => $bizRaw,
                        'corporation_number'   => $corp,
                        'resident_number'      => $rrnFront,
                        'resident_number_back' => $rrnBack,
                        'company_industry'     => xl_s($row, 11),   // 업태
                        'company_item'         => xl_s($row, 12),   // 업종
                        'ceo_number'           => xl_s($row,13),   // 대표자 연락처
                        'ceo_email'            => $email,          // 대표자 이메일
                        'company_address'      => xl_s($row,15),   // 신규계약주소
                        'memo'                 => xl_s($row,25),   // 메모
                        'company_occupancy'    => 'Y',
                        'company_status'       => 1,
                    ],

                    'staffs' => $this->collectStaffReside($row), // 담당자 수집
                ];
            }

            $names = [];

            $companyKeyMap = [];     
            $roomOnlyMap   = [];     
            $nameOnlyMap   = [];      
            foreach ($companies as $idx => $c) {
                $companyKeyMap[$c['key']] = $c['rowNo'];
                $roomOnlyMap[$c['roomNorm']][] = $idx;
                $nameOnlyMap[preg_replace('/^.*\|/','',$c['key'])][] = $idx; // key의 name 부분
            }

            // 시트2: 계약정보
            $sheet2 = $spreadsheet->getSheet(1);
            $HEADER_ROW_2 = 5;
            $DATA_START_2 = 9;

            $lastA = $sheet2->getHighestDataRow('A');
            $lastB = $sheet2->getHighestDataRow('B');
            $last  = max($lastA, $lastB);

            $norm = static function($v) {
                $s = (string)$v;
                $s = preg_replace('/\x{FEFF}|\x{00A0}|\x{200B}|\x{200C}|\x{200D}/u', '', $s);
                return trim($s);
            };
            $isEmptyRow = static function(array $fields): bool {
                foreach ($fields as $f) if ($f !== '') return false;
                return true;
            };

            for ($r = $DATA_START_2; $r <= $last; $r++) {
                $A = $norm($sheet2->getCell("A{$r}")->getValue());            // 호수
                $B = $norm($sheet2->getCell("B{$r}")->getValue());            // 사업자명
                $C = trim((string)$sheet2->getCell("C{$r}")->getFormattedValue()); // 계약일
                $D = trim((string)$sheet2->getCell("D{$r}")->getFormattedValue()); // 계약시작일
                $E = trim((string)$sheet2->getCell("E{$r}")->getFormattedValue()); // 계약만료일
                $F = $norm($sheet2->getCell("F{$r}")->getValue());            // 결제금액
                $G = $norm($sheet2->getCell("G{$r}")->getValue());            // 결제수단
                $H = $norm($sheet2->getCell("H{$r}")->getValue());            // 상태
                $I = $norm($sheet2->getCell("I{$r}")->getValue());            // 계약 기간(월)
                $J = $norm($sheet2->getCell("J{$r}")->getValue());            // 계산서/현금영수증
                $K = $norm($sheet2->getCell("K{$r}")->getValue());            // 계약서
                $L = $norm($sheet2->getCell("L{$r}")->getValue());            // 매출구분
                $M = $norm($sheet2->getCell("M{$r}")->getValue());            // 제휴지점
                $N = $norm($sheet2->getCell("N{$r}")->getValue());            // 중개수수료

                // 완전 빈 행이면 스킵
                if ($isEmptyRow([$A,$B,$C,$D,$E,$F,$G,$H,$I,$J,$K,$L,$M,$N])) continue;

                $rowNo = $r;

                // 필수값 체크
                foreach ([[$A,'호수'],[$B,'사업자명'],[$C,'계약일'],[$D,'계약시작일'],[$E,'계약만료일'],[$F,'결제금액'],[$G,'결제수단'],[$H,'상태']] as [$val,$label]) {
                    if ($val === '') { $errorsContract[] = ['row'=>$rowNo,'reason'=>'필수값 누락: '.$label]; continue 2; }
                }

                // 키(호수|사업자명) – 업체정보 시트와 동일 정규화
                $key = xl_norm_room($A) . '|' . xl_norm($B);

                // 날짜 변환
                $contractDay = xl_to_date($C);
                $startDt     = xl_to_date($D);
                $endDt       = xl_to_date($E);
                if (!$contractDay || !$startDt || !$endDt) {
                    $errorsContract[] = ['row'=>$rowNo,'reason'=>'형식 오류: 날짜'];
                    continue;
                }

                // 금액/수수료 숫자 검증(콤마 허용)
                if ($F !== '' && !preg_match('/^\d{1,3}(?:,\d{3})*$|^\d+$/', $F)) {
                    $errorsContract[] = ['row'=>$rowNo,'reason'=>'형식 오류: 결제금액'];
                    continue;
                }
                if ($N !== '' && !preg_match('/^\d{1,3}(?:,\d{3})*$|^\d+$/', $N)) {
                    $errorsContract[] = ['row'=>$rowNo,'reason'=>'형식 오류: 중개수수료'];
                    continue;
                }

                // 코드 매핑
                $pay = xl_map_payment_method($G);
                $st  = xl_map_contract_type($H);
                if ($pay === null) { $errorsContract[] = ['row'=>$rowNo,'reason'=>'형식 오류: 결제수단']; continue; }
                if ($st  === null) { $errorsContract[] = ['row'=>$rowNo,'reason'=>'형식 오류: 상태'];     continue; }

                if ($I !== '' && !ctype_digit($I)) {
                    $errorsContract[] = ['row'=>$rowNo,'reason'=>'형식 오류: 계약 기간(월)'];
                    continue;
                }

                if (!isset($companyKeyMap[$key])) {
                $roomOnly  = xl_norm_room($A);
                $nameOnly  = xl_norm($B);

                $candidatesByRoom = [];
                if (isset($roomOnlyMap[$roomOnly])) {
                    foreach ($roomOnlyMap[$roomOnly] as $idx) {
                        $candidatesByRoom[] = $companies[$idx]['key'];
                        if (count($candidatesByRoom) >= 10) break;
                    }
                }
                $candidatesByName = [];
                if (isset($nameOnlyMap[$nameOnly])) {
                    foreach ($nameOnlyMap[$nameOnly] as $idx) {
                        $candidatesByName[] = $companies[$idx]['key'];
                        if (count($candidatesByName) >= 10) break;
                    }
                }

                $errorsContract[] = [
                    'row'    => $rowNo,
                    'reason' => '시트1과 업체 매칭 실패',
                    'debug'  => [
                        'raw_room'        => $A,
                        'norm_room'       => $roomOnly,
                        'raw_name'        => $B,
                        'norm_name'       => $nameOnly,
                        'expected_key'    => $key,
                        'hint_room_keys'  => $candidatesByRoom,
                        'hint_name_keys'  => $candidatesByName, 
                    ],
                ];
                continue;
            }
            

                $contracts[] = [
                    'rowNo' => $rowNo,
                    'key'   => $key,
                    'data'  => [
                        'contract_day'     => $contractDay,
                        'start_contract'   => $startDt,
                        'end_contract'     => $endDt,
                        'contract_money'   => (int)str_replace(',', '', $F),
                        'payment_method'   => $pay,
                        'contract_type'    => $st,
                        'contract_month'   => (int)($I ?: 0),
                        'payment_receipt'  => xl_map_receipt($J),
                        'document_type'    => xl_map_doc_type($K),
                        'document_file'    => null,
                        'sales_type'       => xl_map_sales_type($L),
                        'coalition_company'=> $M,
                        'intro_money'      => (int)str_replace(',', '', $N ?: '0'),
                    ],
                ];
            }
        } catch (\Throwable $e) {
            $errorsCompany[] = ['row'=>0, 'reason'=>'파싱 오류: '.$e->getMessage()];
        }

        return [
            'companies'      => $companies,
            'contracts'      => $contracts,
            'errorsCompany'  => $errorsCompany,
            'errorsContract' => $errorsContract,
            'roomsNorm'      => array_keys($roomsNorm),
        ];
    }

    // 상주 엑셀 업로드 시 담당자 부분
    private function collectStaffReside(array $row): array
    {
        helper('excel');
        $out = [];
        if (xl_s($row,16) !== '') $out[] = ['name'=>xl_s($row,16),'email'=>xl_s($row,17),'mobile'=>xl_s($row,18)];
        if (xl_s($row,19) !== '') $out[] = ['name'=>xl_s($row,19),'email'=>xl_s($row,20),'mobile'=>xl_s($row,21)];
        if (xl_s($row,22) !== '') $out[] = ['name'=>xl_s($row,22),'email'=>xl_s($row,23),'mobile'=>xl_s($row,24)];
        return $out;
    }


    private function mapHeader($sheet, int $headerRow, array $wanted): array
    {
        $map = [];
        $maxC = Coordinate::columnIndexFromString($sheet->getHighestColumn());
        for ($c=1; $c<=$maxC; $c++) {
            $colLetter = Coordinate::stringFromColumnIndex($c);
            $title = trim((string) $sheet->getCell($colLetter.$headerRow)->getValue());
            foreach ($wanted as $label => $key) {
                if ($title === $label && !isset($map[$key])) $map[$key] = $c;
            }
        }
        return $map;
    }
}
