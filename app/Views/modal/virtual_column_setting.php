<!-- 비상주 업체 컬럼 설정 모달 -->
<div class="modal fade" id="columnSettingsModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-md virtual-column" role="document">
        <div class="modal-content bd-0 tx-14">
            <div class="modal-header pd-x-20">
                <h6 class="tx-14 mg-b-0 tx-bold">컬럼 설정</h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="닫기">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="modal-body pd-20">
                <div class="row">
                    <?php
                    $columns = [
                        //'column_setting' => '컬럼설정',
                        'company_room'        => '호수',
                        'company_name'        => '사업자명',
                        'company_type'        => '사업자유형',
                        'contract_type'       => '계약 상태',
                        'contract_day'        => '계약일',
                        'start_contract'      => '계약 시작일',
                        'end_contract'        => '계약 만료일',
                        'contract_month'      => '계약 기간(월)',
                        'memo'                => '메모',
                        'contract_money'      => '결제금액',
                        'payment_day'         => '결제일',
                        'payment_method'      => '결제수단',
                        'payment_receipt'     => '계산서발행',
                        'company_item'        => '업종',
                        'company_industry'    => '업태',
                        'company_businessnum' => '사업자등록번호',
                        'corporation_number'  => '법인등록번호',
                        'ceo_name'            => '대표자명',
                        'ceo_number'          => '대표자 연락처',
                        'company_address'     => '신규계약주소',
                        'sales_type'          => '매출구분',
                        'intro_money'         => '중개수수료',
                        'document_type'       => '계약서',
                        'coalition_company'   => '제휴지점',
                        'floor_no'            => '층수',
                        'security_deposit'    => '보증금',
                        'maintenance_fee'     => '관리비',
                        'costaff_name_1'      => '담당자1',
                        'costaff_name_2'      => '담당자2',
                        'costaff_name_3'      => '담당자3',
                    ];

                    // 기본적으로 체크 + 수정 불가 항목
                    $defaultChecked = [
                        'column_setting',
                        'company_room',
                        'company_name',
                        'contract_type',
                        'start_contract',
                        'end_contract',
                        'contract_month',
                        'company_status',
                        'memo'
                    ];

                    // 2열로 분할
                    $chunks = array_chunk($columns, ceil(count($columns) / 2), true);
                    ?>

                    <?php foreach ($chunks as $chunk): ?>
                        <div class="col-6 mb-2">
                            <?php foreach ($chunk as $colKey => $label): ?>

                                <label class="ckbox" for="col_<?= $colKey ?>">
                                    <input type="checkbox" class="column-toggle"
                                        id="col_<?= $colKey ?>" data-column="<?= $colKey ?>"
                                        <?= in_array($colKey, $defaultChecked) ? 'checked disabled' : '' ?>>
                                    <span><?= $label ?></span>
                                </label>

                            <?php endforeach; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-secondary btn-sm" id="resetColumns">기본값</button>
                <button type="button" class="btn btn-primary btn-sm" id="applyColumns">적용</button>
            </div>
        </div>
    </div>
</div>