<?= $this->extend('layouts/main_layout'); ?>

<?= $this->section('content'); ?>
<?php helper('company'); ?>
<div class="br-section-wrapper" data-delete-result="<?= esc(session('delete_result') ?? '') ?>">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="tx-gray-800 tx-uppercase tx-bold mg-b-0">상주 업체 관리</h4>
    </div>
    <input type="hidden" id="csrfTokenField" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>">
    <div id="searchFilterArea" class="mg-t-20">
        <form id="virtualSearchForm" method="get" action="<?= site_url('company/reside') ?>">
            <!-- 검색박스 줄 -->
            <div class="form-group">
                <div class="d-flex align-items-center bd bd-gray-300 rounded-3 pd-10 shadow-bottom">
                    <input type="text" id="keywordInput" name="keyword"
                        class="form-control mg-l-10 ht-40 vir_keyword"
                        placeholder="이름, 사업자, 호수명을 입력하세요."
                        value="<?= esc($keyword ?? '') ?>">
                    <img src="/assets/img/clear.png" alt="Clear" id="clearBtn" class="clearBtn">
                    <button type="submit" class="btn btn-primary vir_search" id="btnSearchCompany">검색</button>
                    <a href="<?= site_url('company/reside') ?>" class="btn btn-secondary mg-r-5"
                        id="btnResetFilters">초기화</a>

                    <div class="d-flex ml-auto gap-2 edit-top">
                        <button class="btn btn-success btn-sm roomset">+ 룸 세팅</button>
                        <button type="button" class="btn btn-success btn-sm reside_excel">+ 엑셀 대량 등록</button>
                        <button type="button" class="btn btn-primary btn-sm" id="btnOpenResideModal"
                            data-url="<?= site_url('company/reside-modal') ?>">+ 상주 업체 신규 등록</button>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <div class="br-section-wrapper shadow-bottom">
        <div class="table-responsive" id="companyTableWrapper">
            <table class="table table-bordered table-hover tx-center vir-table">
                <thead class="custom-bg-gray">
                    <tr>
                        <th data-col="column_setting" class="columnth">
                            <button class="btn btn-light btn-sm" data-toggle="modal"
                                data-target="#columnSettingsModalReside">
                                <i class="fa fa-gear"></i>
                            </button>
                        </th>
                        <th data-col="room_number">룸번호</th>
                        <th data-col="room_type">룸타입</th>
                        <th data-col="room_capacity">수용인원</th>
                        <th data-col="room_status">룸상태</th>
                        <th data-col="company_name">사업자명</th>
                        <th data-col="contract_type">계약상태</th>
                        <th data-col="start_contract"
                            class="sortable <?= ($sort === 'start_contract') ? ($order === 'asc' ? 'sorted-asc' : 'sorted-desc') : '' ?>">
                            <a
                                href="<?= site_url('company/reside') . '?' . http_build_query(array_merge($_GET, ['sort' => 'start_contract', 'order' => ($sort === 'start_contract' && $order === 'asc') ? 'desc' : 'asc'])) ?>">
                                계약 시작일
                            </a>
                        </th>
                        <th data-col="end_contract"
                            class="sortable <?= ($sort === 'end_contract') ? ($order === 'asc' ? 'sorted-asc' : 'sorted-desc') : '' ?>">
                            <a
                                href="<?= site_url('company/reside') . '?' . http_build_query(array_merge($_GET, ['sort' => 'end_contract', 'order' => ($sort === 'end_contract' && $order === 'asc') ? 'desc' : 'asc'])) ?>">
                                계약 만료일
                            </a>
                        </th>
                        <th data-col="company_number">고유번호</th>
                        <th data-col="company_type">사업자유형</th>
                        <th data-col="payment_day">결제일</th>
                        <th data-col="contract_money">결제금액</th>
                        <th data-col="payment_method">결제수단</th>
                        <th data-col="payment_receipt">계산서발행</th>
                        <th data-col="contract_month">계약기간(월)</th>
                        <th data-col="company_industry">업태</th>
                        <th data-col="company_item">업종</th>
                        <th data-col="company_businessnum">사업자등록번호</th>
                        <th data-col="corporation_number">법인등록번호</th>
                        <th data-col="ceo_name">대표자명</th>
                        <th data-col="ceo_number">대표자연락처</th>
                        <th data-col="company_address">신규계약주소</th>
                        <th data-col="sales_type">매출구분</th>
                        <th data-col="intro_money">중개수수료</th>
                        <th data-col="memo">메모</th>
                        <th data-col="company_room">호수</th>
                        <th data-col="contract_day">계약일</th>
                        <th data-col="document_type">계약서</th>
                        <th data-col="coalition_company">제휴지점</th>
                        <th data-col="floor_no">층수</th>
                        <th data-col="security_deposit">보증금</th>
                        <th data-col="maintenance_fee">관리비</th>
                        <th data-col="costaff_name_1">담당자1</th>
                        <th data-col="costaff_name_2">담당자2</th>
                        <th data-col="costaff_name_3">담당자3</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($resideCompanies)): ?>
                        <?php foreach ($resideCompanies as $company): ?>
                            <tr>
                                <td data-col="column_setting"></td>
                                <td data-col="room_number"><?= esc($company['room_number'] ?? '-') ?></td>
                                <td data-col="room_type"><?= esc($company['room_type'] ?? '-') ?></td>
                                <td data-col="room_capacity"><?= esc($company['room_capacity'] ?? '-') ?>인</td>
                                <td data-col="room_status">
                                    <?= esc(label_room_status($company['room_status'] ?? null)) ?>
                                </td>
                                <td data-col="company_name" class="company_name">
                                    <a href="<?= site_url('company/reside-detail/' . $company['company_id']) . '?from=reside' ?>"><?= esc($company['company_name']) ?></a>
                                </td>
                                <td data-col="contract_type">
                                    <?= esc(label_contract_type($company['contract_type'] ?? null)) ?>
                                </td>
                                <td data-col="start_contract"><?= esc($company['start_contract']) ?></td>
                                <td data-col="end_contract"><?= esc($company['end_contract']) ?></td>

                                <td data-col="company_number"><?= esc($company['company_number']) ?></td>
                                <td data-col="company_type">
                                    <?= esc(label_company_type($company['company_type'] ?? null)) ?>
                                </td>
                                <td data-col="payment_day"><?= esc($company['payment_day']) ?></td>
                                <td data-col="contract_money"><?= number_format($company['contract_money'] ?? 0) ?></td>
                                <td data-col="payment_method">
                                    <?= esc(label_payment_method($company['payment_method'] ?? null)) ?>
                                </td>
                                <td data-col="payment_receipt">
                                    <?= esc(label_payment_receipt($company['payment_receipt'] ?? null)) ?>
                                </td>
                                <td data-col="contract_month"><?= esc($company['contract_month']) ?></td>
                                <td data-col="company_industry"><?= esc($company['company_industry']) ?></td>
                                <td data-col="company_item"><?= esc($company['company_item']) ?></td>
                                <td data-col="company_businessnum"><?= esc($company['company_businessnum']) ?></td>
                                <td data-col="corporation_number"><?= esc($company['corporation_number']) ?></td>
                                <td data-col="ceo_name"><?= esc($company['ceo_name']) ?></td>
                                <td data-col="ceo_number"><?= esc($company['ceo_number']) ?></td>
                                <td data-col="company_address"><?= esc($company['company_address']) ?></td>
                                <td data-col="sales_type">
                                    <?= esc(label_sales_type($company['sales_type'] ?? null)) ?>
                                </td>
                                <td data-col="intro_money"><?= esc($company['intro_money']) ?></td>
                                <?php
                                $memo = trim($company['memo'] ?? '');
                                $display = $memo === '' ? '+' : short_memo($memo, 16);
                                ?>
                                <td class="open-memo-cell"
                                    data-id="<?= $company['company_id'] ?>"
                                    data-memo="<?= esc($company['memo'] ?? '') ?>"
                                    data-col="memo">
                                    <?= esc($display) ?>
                                </td>
                                <td data-col="company_room"><?= esc($company['company_room']) ?></td>
                                <td data-col="contract_day"><?= esc($company['contract_day']) ?></td>
                                <td data-col="document_type"><?= esc(label_document_type($company['document_type'] ?? null)) ?></td>
                                <td data-col="coalition_company"><?= esc($company['coalition_company']) ?></td>
                                <td data-col="floor_no"><?= esc($company['floor_no'] ?? null) ?></td>
                                <td data-col="security_deposit"><?= number_format($company['security_deposit'] ?? 0) ?></td>
                                <td data-col="maintenance_fee"><?= number_format($company['maintenance_fee'] ?? 0) ?></td>

                                <td><?= esc($company['costaff_name_1']) ?></td>
                                <td><?= esc($company['costaff_name_2']) ?></td>
                                <td><?= esc($company['costaff_name_3']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="18">검색 결과가 없습니다.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
            <div class="dataTables_paginate paging_simple_numbers">
                <?= $pager->links('default', 'pagenation') ?>
            </div>
        </div>
    </div>
</div>

<div id="modalContainer"></div>

<?= $this->include('modal/room_setting'); ?>
<?= $this->include('modal/room_setting_confirm'); ?>
<?= $this->include('modal/reside_column_setting'); ?>
<?= $this->include('modal/reside_excel_upload'); ?>
<?= $this->include('modal/company_register_confirm'); ?>
<?= $this->include('modal/excel_upload_confirm'); ?>
<?= $this->include('modal/company_delete_confirm'); ?>
<?= $this->endSection(); ?>

<?= $this->section('script_add'); ?>
<script src="<?= base_url('js/company/reside_company_modal.js'); ?>"></script>
<script src="<?= base_url('js/company/reside_company_search.js'); ?>"></script>
<script src="<?= base_url('js/company/company_search.js'); ?>"></script>
<script src="<?= base_url('js/company/reside_company_column_setting.js'); ?>"></script>
<script src="<?= base_url('js/company/reside_room_setting.js'); ?>"></script>
<script src="<?= base_url('js/company/company_reside.js'); ?>"></script>
<script src="<?= base_url('js/company/excel_reside_upload.js'); ?>"></script>
<script src="<?= base_url('js/company/company_modal.js'); ?>"></script>
<script src="<?= base_url('js/company/company_delete.js'); ?>"></script>

<?= $this->endSection(); ?>