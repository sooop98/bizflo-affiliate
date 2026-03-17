<?= $this->extend('layouts/login_layout'); ?><!-- 레이아웃을 확장 -->
<?= $this->section('style_add'); ?><!-- style_add 섹션을 시작 -->

<?= $this->endSection(); ?><!-- style_add 섹션을 종료 -->

<?= $this->section('content'); ?><!-- content 섹션을 시작 -->

<div class="d-flex align-items-center justify-content-center bg-br-primary ht-100v">

    <div class="login-wrapper pd-25 pd-xs-40 bg-white rounded shadow-base">

        <div class="tx-center"><img src="<?= base_url('img/logo.png'); ?>" alt="Bizflo Logo" class="wd-50"></div>

        <div class="modal-body tx-center pd-y-20 pd-x-20">
            <i class="icon ion-ios-checkmark-outline tx-100 tx-info lh-1 mg-t-20 d-inline-block"></i>
            <h4 class="tx-info mg-b-20">회원 가입 신청이 완료되었습니다.</h4>
            <p class="mg-b-20 mg-x-20">회원가입 정보 검토 후, 승인 완료 알림을 보내드리겠습니다.</p>
            <button type="button" class="btn btn-info wd-150" id="btnOK">확인</button>
        </div>


    </div><!-- login-wrapper -->
</div><!-- d-flex -->

<?= $this->endSection(); ?><!-- content 섹션을 종료 -->

<?= $this->section('script_add'); ?><!-- script_add 섹션을 시작 -->

<script src="<?= base_url('js/auth/register_complete.js'); ?>"></script>

<?= $this->endSection(); ?><!-- script_add 섹션을 종료 -->
