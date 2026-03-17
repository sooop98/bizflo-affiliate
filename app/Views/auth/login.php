<?= $this->extend('layouts/login_layout'); ?><!-- 레이아웃을 확장 -->
<?= $this->section('style_add'); ?><!-- style_add 섹션을 시작 -->

<link rel="stylesheet" href="<?= base_url('css/auth/login.css'); ?>">

<?= $this->endSection(); ?><!-- style_add 섹션을 종료 -->

<?= $this->section('content'); ?><!-- content 섹션을 시작 -->

<div class="d-flex align-items-center justify-content-center bg-br-primary ht-100v">

    <div class="login-wrapper wd-300 wd-xs-350 pd-25 pd-xs-40 bg-white rounded shadow-base">

        <form id="loginform" action="<?= url_to('login') ?>" method="post" data-parsley-validate>
        <?= csrf_field() ?>

        <?php if (session('message') !== null) : ?>
            <div class="alert alert-success" role="alert"><?= session('message') ?></div>
        <?php endif ?>

        <div class="tx-center"><img src="<?= base_url('img/logo.png'); ?>" alt="Bizflo Logo" class="wd-50"></div>
        <div class="signin-logo tx-center tx-28 tx-bold tx-inverse mg-b-50">로그인</div>

        <div class="form-group">
            <label class="col-sm-4 form-control-label pd-l-0">아이디</label>
            <input type="text" class="form-control" id="floatingUsernameInput" name="username" inputmode="text" autocomplete="username" placeholder="<?= lang('Auth.username') ?> 입력" value="<?= old('username') ?>" pattern="^[a-z][a-z0-9]{5,14}$" required data-parsley-required-message="아이디를 입력해 주세요." data-parsley-pattern-message="아이디를 정확하게 입력해 주세요.">
        </div>
        <div class="form-group overlay">
            <label class="col-sm-4 form-control-label pd-l-0">비밀번호</label>
            <div class="input-group-append">
                <span class="input-group-text" id="togglePassword">
                    <i class="fa fa-eye-slash fa-lg" aria-hidden="true"></i>
                </span>
            </div>
            <input type="password" class="form-control" id="floatingPasswordInput" name="password" placeholder="<?= lang('Auth.password') ?> 입력" required data-parsley-required-message="비밀번호를 입력해 주세요.">
        </div>
        <button type="submit" class="btn btn-info btn-block"><?= lang('Auth.login') ?></button>

        </form>
            
        <div class="mg-t-20 tx-center">
            <div class="d-flex justify-content-center">
                <a href="<?= url_to('findusername') ?>" class="tx-info tx-12 mx-1"><?= lang('Auth.username') ?> 찾기</a>
                <span class="tx-info tx-12 mx-2">|</span>
                <a href="<?= url_to('findpassword') ?>" class="tx-info tx-12 mx-1"><?= lang('Auth.forgotPassword') ?></a>
            </div>
            <div class="tx-center mt-2">
                <a href="<?= url_to('register') ?>" class="tx-info tx-12">회원가입</a>
            </div>
        </div>

    </div><!-- login-wrapper -->
</div><!-- d-flex -->
<?= view('modal/login'); ?>     
<?= $this->endSection(); ?><!-- content 섹션을 종료 -->

<?= $this->section('script_add'); ?><!-- script_add 섹션을 시작 -->

<script src="<?= base_url('js/auth/login.js'); ?>"></script>

<?php if (session('error') !== null) : ?>
    <script <?=csp_script_nonce()?>>
        alertMsg('<?= session('error') ?>');
    </script>
<?php endif ?>

<?= $this->endSection(); ?><!-- script_add 섹션을 종료 -->
