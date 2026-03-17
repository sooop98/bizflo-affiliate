<!-- 종료업체 컬럼설정 모달 -->
<div class="modal fade" id="columnSettingsModalMonthCont" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-md" role="document">
        <div class="modal-content bd-0 tx-14">
            <div class="modal-header pd-x-20">
                <h6 class="tx-14 mg-b-0 tx-bold">컬럼 설정</h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="modal-body pd-20">
                <div class="row">
                    <?php
                    $columns = [
                        'room_number' => '룸 번호',
                        'room_type' => '룸 타입',
                        'room_status' => '룸 상태',
                        'company_name' => '사업자명',
                        'contract_type' => '계약 상태',
                        'contract_day' => '계약일',
                        'start_contract' => '계약 시작일',
                        'end_contract' => '계약 만료일',
                        'contract_month' => '계약 기간(월)',
                        'contract_money' => '결제금액',
                        'memo' => '메모',
                        'company_occupancy' => '업체 유형',
                        'company_type' => '사업자유형',
                        'company_room' => '호수',
                        'payment_day' => '결제일',
                        'payment_method' => '결제수단',
                        'payment_receipt' => '계산서발행',
                        'company_industry'   => '업태',
                        'company_item'       => '업종',
                        'company_businessnum'   => '사업자등록번호',
                        'corporation_number'   => '법인등록번호',
                        'ceo_name'           => '대표자명',
                        'ceo_number'         => '대표자 연락처',
                        'company_address'    => '신규계약주소',
                        'sales_type'         => '매출구분',
                        'intro_money'        => '중개수수료',
                        'document_type'  => '계약서',
                        'coalition_company'  => '제휴지점',
                        'floor_no'  => '층수',
                        'security_deposit'  => '보증금',
                        'maintenance_fee'  => '관리비',
                    ];
                    $defaultCheckedMonthCont = [
                        'memo',
                        'company_room',
                        'company_name',
                        'contract_day',
                        'start_contract',
                        'company_occupancy',
                        'end_contract',
                        'contract_money',
                        'ceo_name',
                        'ceo_number',
                        'document_type',
                        'column_setting'
                    ];
                    ?>
                    <?php foreach ($columns as $key => $label): ?>
                        <div class="col-6 mb-2">
                            <label class="ckbox">
                                <input type="checkbox" class="column-toggle" data-column="<?= esc($key) ?>"
                                    <?= in_array($key, $defaultCheckedMonthCont) ? 'checked' : '' ?>>
                                <span><?= esc($label) ?></span>
                            </label>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="modal-footer">
                <button type="button" id="resetColumnsMonthCont" class="btn btn-secondary btn-sm">기본값</button>
                <button type="button" id="applyColumnsMonthCont" class="btn btn-primary btn-sm">적용</button>
            </div>
        </div>
    </div>
</div>