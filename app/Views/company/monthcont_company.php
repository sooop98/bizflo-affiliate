<?= $this->extend('layouts/main_layout'); ?>

<?= $this->section('content') ?>
<?php helper('company'); ?>
<div class="br-section-wrapper">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="tx-gray-800 tx-uppercase tx-bold mg-b-0">당월 신규 업체</h4>
    </div>
    <div id="searchFilterArea" class="mg-t-20">
        <form id="virtualSearchForm" method="get" action="<?= site_url('company/monthcont') ?>">
            <!-- 검색박스 줄 -->
            <div class="form-group">
                <div class="d-flex align-items-center bd bd-gray-300 rounded-3 pd-10 shadow-bottom">
                    <input type="text" id="keywordInput" name="keyword"
                        class="form-control mg-l-10 ht-40 vir_keyword"
                        placeholder="이름, 사업자, 호수명을 입력하세요."
                        value="<?= esc($keyword ?? '') ?>">
                    <img src="/assets/img/clear.png" alt="Clear" id="clearBtn" class="clearBtn">
                    <button type="submit" class="btn btn-primary vir_search">검색</button>
                    <a href="<?= site_url('company/monthcont') ?>" class="btn btn-secondary mg-r-5"
                        id="btnResetFilters">초기화</a>
                </div>
            </div>
        </form>
    </div>
    <div class="br-section-wrapper shadow-bottom">
        <div class="table-responsive">
            <table id="MonthConttable" class="table table-hover table-bordered mg-b-0 vir-table">
                <thead class="custom-bg-gray">
                    <tr>

                        <th data-col="column_setting" class="columnth">
                            <button class="btn btn-light btn-sm columnicon" data-toggle="modal"
                                data-target="#columnSettingsModalMonthCont">
                                <i class="fa fa-gear"></i>
                            </button>
                        </th>
                        <th data-col="company_room">호수</th>
                        <th data-col="memo">메모</th>
                        <th data-col="company_name">사업자명</th>
                        <th data-col="company_occupancy">업체 유형</th>
                        <th data-col="contract_day">계약일</th>
                        <th data-col="start_contract">계약 시작일</th>
                        <th data-col="end_contract">계약 만료일</th>
                        <th data-col="receivable_date">미수 업체 등록일</th>
                        <th data-col="contract_month">계약 기간(월)</th>
                        <th data-col="contract_money">결제 금액</th>
                        <th data-col="ceo_name">대표자</th>
                        <th data-col="ceo_number">대표자 연락처</th>
                        <th data-col="document_type">계약서</th>
                        <th data-col="room_number">룸 번호</th>
                        <th data-col="room_type">룸 타입</th>
                        <th data-col="room_status">룸 상태</th>
                        <th data-col="contract_type">계약상태</th>

                        <th data-col="company_type">사업자 유형</th>
                        <th data-col="payment_day">결제일</th>
                        <th data-col="payment_method">결제수단</th>
                        <th data-col="payment_receipt">계산서발행</th>
                        <th data-col="company_industry">업태</th>
                        <th data-col="company_item">업종</th>
                        <th data-col="company_businessnum">사업자등록번호</th>
                        <th data-col="corporation_number">법인등록번호</th>
                        <th data-col="company_address">신규계약주소</th>
                        <th data-col="sales_type">매출구분</th>
                        <th data-col="intro_money">중개수수료</th>

                        <th data-col="coalition_company">제휴지점</th>
                        <th data-col="floor_no">층수</th>
                        <th data-col="security_deposit">보증금</th>
                        <th data-col="maintenance_fee">관리비</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($contracts)): ?>
                        <?php foreach ($contracts as $row): ?>
                            <tr>
                                <td class="text-center"></td>
                                <td data-col="company_room"><?= esc($row['company_room'] ?? '-') ?></td>
                                <?php
                                $memo = trim($row['memo'] ?? '');
                                $display = $memo === '' ? '+' : short_memo($memo, 16);
                                ?>
                                <td class="open-memo-cell"
                                    data-id="<?= $row['company_id'] ?>"
                                    data-memo="<?= esc($row['memo'] ?? '') ?>"
                                    data-col="memo">
                                    <?= esc($display) ?>
                                </td>
                                <td data-col="company_name" class="company_name">
                                    <?php
                                    $occupancy = $row['company_occupancy'] ?? '';
                                    $companyId = $row['company_id'];
                                    $companyName = esc($row['company_name'] ?? '-');
                                    $detailUrl = ($occupancy === 'Y')
                                        ? site_url("company/reside-detail/{$companyId}")
                                        : site_url("company/detail/{$companyId}");
                                    ?>
                                    <a href="<?= esc($detailUrl) . '?from=monthcont' ?>" class="d-block">
                                        <?= $companyName ?>
                                    </a>
                                </td>
                                <td data-col="company_occupancy">
                                    <?php
                                    $typeLabel = ($row['company_occupancy'] ?? '') === 'Y' ? '상주' : '비상주';
                                    $badge = ($typeLabel === '상주') ? 'badge-outline-primary statusbadge inr' : 'badge-success statusbadge outr';
                                    ?>
                                    <span class="badge <?= $badge ?>"><?= $typeLabel ?></span>
                                </td>
                                <td data-col="contract_day"><?= esc($row['contract_day'] ?? '-') ?></td>
                                <td data-col="start_contract"><?= esc($row['start_contract'] ?? '-') ?></td>
                                <td data-col="end_contract"><?= esc($row['end_contract'] ?? '-') ?></td>
                                <td data-col="receivable_date"><?= esc($row['receivable_date'] ?? '-') ?></td>
                                <td data-col="contract_month"><?= esc($row['contract_month'] ?? '-') ?></td>
                                <td data-col="contract_money"><?= number_format($row['contract_money'] ?? 0) ?></td>
                                <td data-col="ceo_name"><?= esc($row['ceo_name'] ?? '-') ?></td>
                                <td data-col="ceo_number">
                                    <?php
                                    $rawPhone = $row['ceo_number'] ?? '';
                                    if (preg_match('/^01[016789][0-9]{3,4}[0-9]{4}$/', $rawPhone)) {
                                        // 번호 형식이 맞으면 하이픈 추가
                                        echo esc(preg_replace('/^(\d{3})(\d{3,4})(\d{4})$/', '$1-$2-$3', $rawPhone));
                                    } else {
                                        // 없거나 잘못된 형식이면 '-'
                                        echo '-';
                                    }
                                    ?>
                                </td>
                                <td data-col="document_type"><?= esc(label_document_type($row['document_type'] ?? null)) ?></td>
                                <td data-col="room_number"><?= esc($row['room_number'] ?? '-') ?></td>
                                <td data-col="room_type"><?= esc($row['room_type'] ?? '-') ?></td>
                                <td data-col="room_status">
                                    <?= esc(label_room_status($row['room_status'] ?? null)) ?>
                                </td>
                                <td data-col="contract_type">
                                    <?= esc(label_contract_type($row['contract_type'] ?? null)) ?>
                                </td>

                                <td data-col="company_type">
                                    <?= esc(label_company_type($row['company_type'] ?? null)) ?>
                                </td>
                                <td data-col="payment_day"><?= esc($row['payment_day'] ?? '-') ?></td>
                                <td data-col="payment_method">
                                    <?= esc(label_payment_method($row['payment_method'] ?? null)) ?>
                                </td>
                                <td data-col="payment_receipt">
                                    <?= esc(label_payment_receipt($row['payment_receipt'] ?? null)) ?>
                                </td>
                                <td data-col="company_industry"><?= esc($row['company_industry'] ?? '-') ?></td>
                                <td data-col="company_item"><?= esc($row['company_item'] ?? '-') ?></td>
                                <td data-col="company_businessnum"><?= esc($row['company_businessnum'] ?? '-') ?></td>
                                <td data-col="corporation_number"><?= esc($row['corporation_number'] ?? '-') ?></td>
                                <td data-col="company_address"><?= esc($row['company_address'] ?? '-') ?></td>
                                <td data-col="sales_type">
                                    <?= esc(label_sales_type($row['sales_type'] ?? null)) ?>
                                </td>
                                <td data-col="intro_money"><?= esc($row['intro_money'] ?? '-') ?></td>

                                <td data-col="coalition_company"><?= esc($row['coalition_company'] ?? '-') ?></td>
                                <td data-col="floor_no"><?= esc($row['floor_no'] ?? '-') ?></td>
                                <td data-col="security_deposit"><?= number_format($row['security_deposit'] ?? 0) ?></td>
                                <td data-col="maintenance_fee"><?= number_format($row['maintenance_fee'] ?? 0) ?></td>

                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="18" class="text-center">검색 결과가 없습니다.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
            <div class="dataTables_paginate paging_simple_numbers">
                <?= $pager->only(['keyword', 'per_page'])->links('thismonth', 'pagenation') ?>
            </div>
        </div>
    </div>
</div>
<div id="modalContainer"></div>
<?= $this->include('modal/monthcont_column_setting'); ?>
<?= $this->endSection(); ?>

<?= $this->section('script_add'); ?>
<script src="<?= base_url('js/company/company_search.js'); ?>"></script>
<script src="<?= base_url('js/company/company_modal.js'); ?>"></script>
<script src="<?= base_url('js/company/monthcont_column_setting.js'); ?>"></script>



<?= $this->endSection(); ?>