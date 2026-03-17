<!-- app/Views/ops/supply_statement.php -->

<?= $this->extend('layouts/main_layout'); ?>
<?= $this->section('content'); ?>
<?php helper('company'); ?>

<div class="br-section-wrapper">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="tx-gray-800 tx-uppercase tx-bold mg-b-0">공급가액 명세서</h4>
    </div>

    <div id="searchFilterArea" class="mg-t-20">
        <form id="virtualSearchForm" method="get" action="#">
            <div class="form-group">
                <div class="d-flex align-items-center bd bd-gray-300 rounded-3 pd-10 shadow-bottom gap-2">
                    <select id="yearSelect" class="form-control wd-100" aria-label="연도"></select>

                    <select id="periodSelect" class="form-control mg-l-10 ops-supply-keyword" aria-label="기간">
                        <option value="">선택</option>
                        <option value="Q1">1분기</option>
                        <option value="Q2">2분기</option>
                        <option value="Q3">3분기</option>
                        <option value="Q4">4분기</option>
                        <option value="H1">상반기</option>
                        <option value="H2">하반기</option>
                    </select>

                    <button type="submit" class="btn btn-primary vir_search" id="btnSearchSupply">검색</button>

                    <div class="d-flex ml-auto gap-2 edit-top">
                        <button type="button" class="btn btn-success btn-sm" id="btnExcel">+ 엑셀 다운로드</button>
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
                        <th data-col="floor_no">층</th>
                        <th data-col="company_room">호</th>
                        <th data-col="room_area">면적(㎡)</th>
                        <th data-col="company_name">사업자명</th>
                        <th data-col="ceo_name">대표자명</th>
                        <th data-col="company_businessnum">사업자등록번호</th>
                        <th data-col="resident_number">주민등록번호</th>
                        <th data-col="start_contract">계약 시작일</th>
                        <th data-col="end_contract">계약 종료일</th>
                        <th data-col="contract_month">계약 기간(월)</th>
                        <th data-col="contract_money">총 임대료</th>
                        <th>월 임대료</th>
                        <th data-col="security_deposit">보증금</th>
                        <th data-col="maintenance_fee">관리비</th>
                        <th>세금계산서</th>
                    </tr>
                </thead>
                <tbody id="supplyTbody">
                    <tr>
                        <td colspan="15">검색 결과가 없습니다.</td>
                    </tr>
                </tbody>
            </table>
        </div>
        <div id="supplyPager" class="ht-80 bd d-flex align-items-center justify-content-center"></div>
    </div>
</div>

<?= $this->endSection(); ?>

<?= $this->section('script_add'); ?>
<script src="<?= base_url('js/ops/supply_statement.js'); ?>"></script>
<?= $this->endSection(); ?>