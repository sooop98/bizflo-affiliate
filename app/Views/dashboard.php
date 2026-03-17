<?= $this->extend('layouts/main_layout'); ?>
<!-- 레이아웃을 확장 -->

<?= $this->section('style_add'); ?>
<link rel="stylesheet" href="<?= base_url('css/dashboard.css'); ?>">
<?= $this->endSection() ?>
<?= $this->section('content'); ?>
<!-- content 섹션을 시작 -->

<div class="pd-30">
    <h2 class="tx-gray-800 mg-b-5">대시보드</h2>
</div>

<div class="br-pagebody pd-x-20 pd-sm-x-30">

    <!-- 1. 매출 현황 + 오피스 현황 한 줄 배치 -->
    <div class="row row-sm">

        <!-- 매출 현황 -->
        <div class="col-md-9 maindash">
            <h6 class="tx-bold custom-bg-dash mb-3">매출 현황</h6>
            <div class="br-section-wrapper h-100 shadow-bottom">

                <div class="row">
                    <div class="col-6 col-lg-3 mb-3">
                        <div class="bg-white rounded shadow-sm p-3 text-center">
                            <p class="tx-semibold mb-1">오늘 매출</p>
                            <h5 class="tx-bold tx-dark dashcost"><?= esc($todaySales ?? '0') ?>원</h5>
                        </div>
                    </div>
                    <div class="col-6 col-lg-3 mb-3">
                        <div class="bg-white rounded shadow-sm p-3 text-center">
                            <p class="tx-semibold mb-1">이번 주 매출</p>
                            <h5 class="tx-bold tx-dark dashcost"><?= esc($weekSales ?? '0') ?>원</h5>
                        </div>
                    </div>
                    <div class="col-6 col-lg-3 mb-3">
                        <div class="bg-white rounded shadow-sm p-3 text-center">
                            <p class="tx-semibold mb-1">이번 달 매출</p>
                            <h5 class="tx-bold tx-dark dashcost"><?= esc($monthSales ?? '0') ?>원</h5>
                        </div>
                    </div>
                    <div class="col-6 col-lg-3 mb-3">
                        <div class="bg-white rounded shadow-sm p-3 text-center">
                            <p class="tx-semibold mb-1">이번 년도 매출</p>
                            <h5 class="tx-bold tx-dark dashcost"><?= esc($yearSales ?? '0') ?>원</h5>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- 오피스 현황 -->
        <div class="col-md-3">
            <h6 class="tx-bold custom-bg-dash mb-3">오피스 현황</h6>
            <div class="br-section-wrapper d-flex flex-column justify-content-between h-74 shadow-bottom">

                <div class="bg-white rounded shadow-sm p-3 text-center">
                    <p class="tx-semibold mb-1">상주 업체 현황</p>
                    <h4 class="tx-bold daoff tx-dark"><?= $usedRooms ?> / <?= $totalRooms ?></h4>
                    <p class="tx-success mb-0">사용중 / 총 사무실</p>
                </div>
            </div>
        </div>
    </div>


    <h6 class="tx-bold custom-bg-dash mb-3">계약 현황</h6>

    <!-- 1줄 상단 카드 4개 (우측 카드가 2칸 차지) -->
    <div class="row row-sm">
        <!-- 카드 1: 신규 계약 -->
        <div class="col-md-3 mb-3 tx-dark">
            <div class="bg-white shadow-sm rounded p-3 h-100 dashcard shadow-bottom">
                <p class="tx-semibold mb-2 justify-content-between">이번 달 신규 계약 건수
                    <a href="<?= site_url('company/monthcont') ?>"
                        class="btn btn-sm btn-light tx-black d-inline-flex align-items-center">
                        자세히 보기 <i class="fa fa-arrow-right ml-1"></i>
                    </a>
                </p>
                <p class="justify-content-between">상주 <span class="tx-primary"><?= esc($resideNewContracts) ?></span>
                </p>
                <hr class="modalline">
                <p class="justify-content-between">비상주 <span class="tx-primary"><?= esc($virtualNewContracts) ?></span>
                </p>
            </div>
        </div>
        <!-- 카드 2: 연장 대상 업체 -->
        <div class="col-md-3 mb-3 tx-dark">
            <div class="bg-white shadow-sm rounded p-3 h-100 dashcard shadow-bottom">
                <p class="tx-semibold mb-2 justify-content-between">연장 대상 업체 건수
                    <a href="<?= site_url('company/extension') ?>"
                        class="btn btn-sm btn-light tx-black d-inline-flex align-items-center">
                        자세히 보기 <i class="fa fa-arrow-right ml-1"></i>
                    </a>
                </p>
                <p class="justify-content-between">상주 <span class="tx-primary" id="extendInCount">-</span></p>
                <hr class="modalline">
                <p class="justify-content-between">비상주 <span class="tx-primary" id="extendOutCount">-</span></p>
            </div>
        </div>

        <!-- 카드 3: 미수 업체 -->
        <div class="col-md-3 mb-3 tx-dark">
            <div class="bg-white shadow-sm rounded p-3 h-100 dashcard shadow-bottom">
                <p class="tx-semibold mb-2 justify-content-between">이번 달 미수 업체 건수
                    <a href="<?= site_url('company/receivable') ?>"
                        class="btn btn-sm btn-light tx-black d-inline-flex align-items-center">
                        자세히 보기 <i class="fa fa-arrow-right ml-1"></i>
                    </a>
                </p>
                <p class="justify-content-between">상주 <span
                        class="tx-primary"><?= esc($resideUnpaidContracts) ?></span></p>
                <hr class="modalline">
                <p class="justify-content-between">비상주 <span
                        class="tx-primary"><?= esc($virtualUnpaidContracts) ?></span></p>
            </div>
        </div>

        <!-- 카드 4: 계약 업체 유형별 현황 (두 칸 차지) -->
        <div class="col-md-3 mb-3 tx-dark">
            <div class="bg-white shadow-sm rounded custom-p-3 h-100 dashcard shadow-bottom">
                <p class="tx-semibold mb-2">계약 업체 유형별 현황</p>
                <p class="justify-content-between">개인사업자 <span class="tx-primary"><?= esc($type_p) ?></span></p>
                <hr class="modalline">
                <p class="justify-content-between">법인사업자 <span class="tx-primary"><?= esc($type_c) ?></span></p>
                <hr class="modalline">
                <p class="justify-content-between">기타 <span class="tx-primary"><?= esc($type_e) ?></span></p>
            </div>
        </div>

    </div>

    <!-- 2줄 하단 카드 2개 -->
    <div class="row row-sm dashdown">

        <!-- 카드 5: 계약 업체 현황 -->
        <div class="col-md-6 mb-3 tx-dark">
            <div class="bg-white shadow-sm rounded p-3 h-100 dashcard-down shadow-bottom">
                <p class="tx-semibold mb-2">계약 업체 현황</p>

                <div class="d-flex justify-content-between align-items-center border-bottom py-1">
                    <span>상주</span>
                    <a href="<?= site_url('company/reside') ?>" class="tx-primary align-items-center">
                        <span><?= esc($resideCompanyCount) ?>
                            <i class="fa fa-arrow-right ml-1"></i>
                    </a>
                </div>
                <hr class="modalline">
                <div class="d-flex justify-content-between align-items-center pt-1">
                    <span>비상주</span>
                    <a href="<?= site_url('company/virtual') ?>" class="tx-primary align-items-center">
                        <?= esc($virtualCompanyCount) ?>
                        <i class="fa fa-arrow-right ml-1"></i>
                    </a>
                </div>

            </div>
        </div>
        <!-- 카드 6: 이번 달 연장 완료 건수 -->
        <div class="col-md-6 mb-3 tx-dark">
            <div class="bg-white shadow-sm rounded p-3 h-100 dashcard-down shadow-bottom">
                <p class="tx-semibold mb-2">이번 달 연장 완료 건수</p>

                <div class="d-flex justify-content-between align-items-center border-bottom py-1">
                    상주
                    <span class="tx-primary"><?= esc($resideExtendedContracts) ?></span>
                </div>
                <hr class="modalline">
                <div class="d-flex justify-content-between align-items-center pt-1">
                    비상주
                    <span class="tx-primary"><?= esc($virtualExtendedContracts) ?></span>
                </div>
            </div>
        </div>
    </div>
</div>


<?= $this->endSection(); ?>
<!-- content 섹션을 종료 -->

<?= $this->section('script_add'); ?>
<!-- script_add 섹션을 시작 -->

<script src="<?= base_url('js/dashboard.js'); ?>"></script>
<script src="<?= base_url('js/dashboard_extension.js'); ?>"></script>

<?= $this->endSection(); ?>
<!-- script_add 섹션을 종료 -->