<?= $this->extend('layouts/error_layout'); ?><!-- 레이아웃을 확장 -->

<?= $this->section('content'); ?><!-- content 섹션을 시작 -->

    <div class="ht-100v d-flex align-items-center justify-content-center">
        <div class="wd-lg-70p wd-xl-50p tx-center pd-x-40">
            <h1 class="tx-100 tx-xs-140 tx-normal tx-inverse tx-roboto mg-b-0">404!</h1>
            <h5 class="tx-xs-24 tx-normal tx-info mg-b-30 lh-5">
                요청하신 페이지를 찾을 수 없습니다.
            </h5>
        </div>
    </div><!-- ht-100v -->    

<?= $this->endSection(); ?><!-- content 섹션을 종료 -->
