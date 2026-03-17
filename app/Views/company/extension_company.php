<?= $this->extend('layouts/main_layout'); ?>
<?= $this->section('content'); ?>
<?php helper('company'); ?>

<div class="br-section-wrapper">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="tx-gray-800 tx-uppercase tx-bold mg-b-0">연장 업체 관리</h4>
    </div>
    <!-- 검색 필터 영역 -->
    <!-- 검색 + 연장 기준 설정 박스 -->
    <div class="card border rounded p-3 mb-3 bg-white shadow-bottom">
        <div class="tx-gray-800 tx-bold">업체 유형</div>
        <div class="d-flex justify-content-between flex-wrap align-items-start gap-3">

            <!-- 왼쪽: 검색 필터 -->
            <form method="get" action="<?= site_url('company/extension') ?>"
                class="d-flex align-items-center flex-wrap gap-2 mb-2 mb-lg-0" id="virtualSearchForm">
                <meta name="csrf-token" content="<?= csrf_hash() ?>">
                <meta name="csrf-header" content="<?= csrf_header() ?>">
                <input type="hidden" name="period" value="<?= esc($period ?? 'week1') ?>">
                <input type="hidden" name="extend_months" value="<?= esc($filters['extend_months'] ?? 1) ?>">

                <select name="company_occupancy" class="form-control wd-150">
                    <option value="">전체</option>
                    <option value="Y" <?= esc($filters['company_occupancy'] ?? '') === 'Y' ? 'selected' : '' ?>>상주
                    </option>
                    <option value="N" <?= esc($filters['company_occupancy'] ?? '') === 'N' ? 'selected' : '' ?>>비상주
                    </option>
                </select>

                <input type="text" id="keywordInput" name="keyword"
                    class="form-control wd-300"
                    placeholder="이름, 사업자, 호수명을 입력하세요."
                    value="<?= esc($keyword ?? '') ?>">
                <img src="/assets/img/clear.png" alt="Clear" id="clearBtn" class="clearBtn">
                <button type="submit" class="btn btn-primary vir_search">검색</button>
                <a href="<?= site_url('company/extension') ?>" class="btn btn-secondary">초기화</a>
            </form>

            <!-- 오른쪽: 연장 기준 설정 -->
            <div class="d-flex flex-column">
                <div class="tx-bold mb-1">연장 대상 기준일 설정 <small class="tx-gray-600">(계약 만료 N개월 전)</small></div>
                <div class="d-flex align-items-center gap-2">
                    <input type="number" min="0" class="form-control form-control-sm wd-60" id="extendMonth"
                        value="<?= esc($filters['extend_months'] ?? 1) ?>">
                    <span class="ml-2">개월 전</span>
                    <button class="btn btn-success btn-sm ml-2" id="btnSaveExtendMonth">설정 저장</button>
                </div>
            </div>
        </div>
    </div>


    <!-- 탭 필터 -->
    <ul class="nav nav-line flex-nowrap mg-b-20 weekfilter">
        <?php for ($i = 1; $i <= $totalWeeks; $i++): ?>
            <?php
            $key = 'week' . $i;
            $active = ($period ?? 'week1') === $key ? 'active' : '';
            $url    = site_url('company/extension') . '?period=' . $key . '&extend_months=' . ($filters['extend_months'] ?? 1) . '&company_occupancy=' . urlencode($filters['company_occupancy'] ?? '');
            ?>
            <li class="nav-item"><a href="<?= $url ?>" class="nav-link custom-nav-link <?= $active ?>"><?= $i ?>주 후 만료</a>
            </li>
        <?php endfor; ?>
    </ul>

    <div class="br-section-wrapper shadow-bottom">
        <!-- 테이블 -->
        <div class="table-responsive">
            <table id="extensionTable" class="table table-hover table-bordered mg-b-0 vir-table">
                <thead class="custom-bg-gray">
                    <tr>
                        <th data-col="column_setting" class="columnth">
                            <button class="btn btn-light btn-sm columnicon" data-toggle="modal"
                                data-target="#columnSettingsModalExtension">
                                <i class="fa fa-gear"></i>
                            </button>
                        </th>
                        <th data-col="company_room">호수</th>
                        <th data-col="memo">메모</th>
                        <th data-col="company_name">사업자명</th>
                        <th data-col="company_occupancy">업체 유형</th>
                        <th data-col="end_contract">계약 만료일</th>
                        <th data-col="contract_month">계약 기간(월)</th>
                        <th data-col="contract_money">결제 금액</th>
                        <th data-col="ceo_name">대표자</th>
                        <th data-col="ceo_number">대표자 연락처</th>
                        <th data-col="room_number">룸 번호</th>
                        <th data-col="room_type">룸 타입</th>
                        <th data-col="room_status">룸 상태</th>
                        <th data-col="contract_type">계약상태</th>
                        <th data-col="start_contract">계약 시작일</th>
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
                        <th data-col="document_type">계약서</th>
                        <th data-col="coalition_company">제휴지점</th>
                        <th data-col="floor_no">층수</th>
                        <th data-col="security_deposit">보증금</th>
                        <th data-col="maintenance_fee">관리비</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($companies)): ?>
                        <?php foreach ($companies as $company): ?>
                            <tr>
                                <td class="text-center"></td>
                                <td data-col="company_room"><?= esc($company['company_room'] ?? '-') ?></td>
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

                                <td data-col="company_name" class="company_name">
                                    <?php
                                    $occupancy = $company['company_occupancy'] ?? '';
                                    $companyId = $company['company_id'];
                                    $companyName = esc($company['company_name'] ?? '-');
                                    $detailUrl = ($occupancy === 'Y')
                                        ? site_url("company/reside-detail/{$companyId}")
                                        : site_url("company/detail/{$companyId}");
                                    ?>
                                    <a href="<?= esc($detailUrl) . '?from=extension' ?>">
                                        <?= $companyName ?>
                                    </a>
                                </td>
                                <td data-col="company_occupancy">
                                    <?php
                                    $typeLabel = ($company['company_occupancy'] ?? '') === 'Y' ? '상주' : '비상주';
                                    $badge = ($typeLabel === '상주') ? 'badge-outline-primary statusbadge inr' : 'badge-success statusbadge outr';
                                    ?>
                                    <span class="badge <?= $badge ?>"><?= $typeLabel ?></span>
                                </td>
                                <td data-col="end_contract"><?= esc($company['end_contract'] ?? '-') ?></td>
                                <td data-col="contract_month"><?= esc($company['contract_month'] ?? '-') ?></td>
                                <td data-col="contract_money"><?= number_format($company['contract_money'] ?? 0) ?></td>
                                <td data-col="ceo_name"><?= esc($company['ceo_name'] ?? '-') ?></td>
                                <td data-col="ceo_number"><?= esc($company['ceo_number'] ?? '-') ?></td>

                                <td data-col="room_number"><?= esc($company['room_number'] ?? '-') ?></td>
                                <td data-col="room_type"><?= esc($company['room_type'] ?? '-') ?></td>
                                <td data-col="room_status">
                                    <?= esc(label_room_status($company['room_status'] ?? null)) ?>
                                </td>
                                <td data-col="contract_type">
                                    <?= esc(label_contract_type($company['contract_type'] ?? null)) ?>
                                </td>
                                <td data-col="start_contract"><?= esc($company['start_contract'] ?? '-') ?></td>
                                <td data-col="company_type">
                                    <?= esc(label_company_type($company['company_type'] ?? null)) ?>
                                </td>
                                <td data-col="payment_day"><?= esc($company['payment_day'] ?? '-') ?></td>
                                <td data-col="payment_method">
                                    <?= esc(label_payment_method($company['payment_method'] ?? null)) ?>
                                </td>
                                <td data-col="payment_receipt">
                                    <?= esc(label_payment_receipt($company['payment_receipt'] ?? null)) ?>
                                </td>
                                <td data-col="company_industry"><?= esc($company['company_industry'] ?? '-') ?></td>
                                <td data-col="company_item"><?= esc($company['company_item'] ?? '-') ?></td>
                                <td data-col="company_businessnum"><?= esc($company['company_businessnum'] ?? '-') ?></td>
                                <td data-col="corporation_number"><?= esc($company['corporation_number'] ?? '-') ?></td>
                                <td data-col="company_address"><?= esc($company['company_address'] ?? '-') ?></td>
                                <td data-col="sales_type">
                                    <?= esc(label_sales_type($company['sales_type'] ?? null)) ?>
                                </td>
                                <td data-col="intro_money"><?= esc($company['intro_money'] ?? '-') ?></td>
                                <td data-col="document_type"><?= esc(label_document_type($company['document_type'] ?? null)) ?></td>
                                <td data-col="coalition_company"><?= esc($company['coalition_company'] ?? '-') ?></td>
                                <td data-col="floor_no"><?= esc($company['floor_no']) ?></td>
                                <td data-col="security_deposit"><?= number_format($company['security_deposit'] ?? 0) ?></td>
                                <td data-col="maintenance_fee"><?= number_format($company['maintenance_fee'] ?? 0) ?></td>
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
                <?= $pager->links('default', 'pagenation') ?>
            </div>
        </div>
    </div>
</div>

<div id="modalContainer"></div>
<?= $this->include('modal/extension_column_setting'); ?>
<?= $this->endSection(); ?>

<?= $this->section('script_add'); ?>
<script src="<?= base_url('js/company/company_search.js'); ?>"></script>
<script src="<?= base_url('js/company/extension_company.js'); ?>"></script>
<script src="<?= base_url('js/company/extension_column_setting.js'); ?>"></script>
<script src="<?= base_url('js/company/company_modal.js'); ?>"></script>

<?= $this->endSection(); ?>
