<?= $this->extend('layouts/login_layout'); ?><!-- 레이아웃을 확장 -->
<?= $this->section('style_add'); ?><!-- style_add 섹션을 시작 -->

<link rel="stylesheet" href="<?= base_url('css/auth/resetpassword.css'); ?>">

<?= $this->endSection(); ?><!-- style_add 섹션을 종료 -->

<?= $this->section('content'); ?><!-- content 섹션을 시작 -->

<div class="d-flex align-items-center justify-content-center bg-br-primary ht-100v">

    <div class="login-wrapper wd-300 wd-xs-350 pd-25 pd-xs-40 bg-white rounded shadow-base">

        <form id="resetpasswordform" action="<?= url_to('resetpassword') ?>" method="post" data-parsley-validate>
        <input type="hidden" name="user_id" value="<?= $user_id ?>">
        <?= csrf_field() ?>

        <div class="tx-center"><img src="<?= base_url('img/logo.png'); ?>" alt="Bizflo Logo" class="wd-50"></div>
        <div class="signin-logo tx-center tx-28 tx-bold tx-inverse mg-b-50">비밀번호 재설정</div>

        <?php if (session('error') !== null) : ?>
            <div class="alert alert-danger" role="alert"><?= session('error') ?></div>
        <?php elseif (session('errors') !== null) : ?>
            <div class="alert alert-danger" role="alert">
                <?php if (is_array(session('errors'))) : ?>
                    <?php foreach (session('errors') as $error) : ?>
                        <?= $error ?>
                        <br>
                    <?php endforeach ?>
                <?php else : ?>
                    <?= session('errors') ?>
                <?php endif ?>
            </div>
        <?php endif ?>

        <?php if (session('message') !== null) : ?>
            <div class="alert alert-success" role="alert"><?= session('message') ?></div>
        <?php endif ?>

        <div class="form-group">
            <label class="col-sm-6 form-control-label pd-l-0">새 비밀번호</label>
            <div class="input-group-append overlay">
                <input type="password" class="form-control" placeholder="새 비밀번호" id="floatingPasswordInput" name="password" required data-parsley-required-message="새 비밀번호를 입력해 주세요.">
                <span class="input-group-text" id="togglePassword">
                    <i class="fa fa-eye-slash fa-lg" aria-hidden="true"></i>
                </span>
            </div>
        </div>
        <div class="form-group">
            <label class="col-sm-6 form-control-label pd-l-0">새 비밀번호 확인</label>
            <div class="input-group-append overlay">
                <input type="password" class="form-control" placeholder="비밀번호 확인" id="floatingPasswordConfirmInput" name="password_confirm" required data-parsley-required-message="새 비밀번호 확인을 입력해 주세요.">
                <span class="input-group-text" id="togglePasswordConfirm">
                    <i class="fa fa-eye-slash fa-lg" aria-hidden="true"></i>
                </span>
            </div>
        </div>
        <button type="submit" class="btn btn-info btn-block">비밀번호 변경</button>

        </form>

    </div><!-- login-wrapper -->
</div><!-- d-flex -->

<?= $this->endSection(); ?><!-- content 섹션을 종료 -->

<?= $this->section('script_add'); ?><!-- script_add 섹션을 시작 -->

<script src="<?= base_url('js/auth/resetpassword.js'); ?>"></script>

<?= $this->endSection(); ?><!-- script_add 섹션을 종료 -->
