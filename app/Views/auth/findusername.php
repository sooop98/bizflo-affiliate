<?= $this->extend('layouts/login_layout'); ?><!-- 레이아웃을 확장 -->
<?= $this->section('style_add'); ?><!-- style_add 섹션을 시작 -->

<link rel="stylesheet" href="<?= base_url('css/auth/findusername.css'); ?>">

<?= $this->endSection(); ?><!-- style_add 섹션을 종료 -->

<?= $this->section('content'); ?><!-- content 섹션을 시작 -->

<div class="d-flex align-items-center justify-content-center bg-br-primary ht-100v">

    <div class="login-wrapper wd-300 wd-xs-350 pd-25 pd-xs-40 bg-white rounded shadow-base">

        <form id="findusernameform" action="<?= url_to('findusername') ?>" method="post" data-parsley-validate>
        <?= csrf_field() ?>

        <div class="tx-center"><img src="<?= base_url('img/logo.png'); ?>" alt="Bizflo Logo" class="wd-50"></div>
        <div class="signin-logo tx-center tx-28 tx-bold tx-inverse mg-b-50">아이디 찾기</div>

        <div id="input_area">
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

            <div class="form-group">
                <label class="col-sm-4 form-control-label pd-l-0">대표자명</label>
                <input type="text" class="form-control" placeholder="대표자명을 입력해 주세요." name="representative_name" inputmode="text" value="<?= old('representative_name') ?>" pattern="^[가-힣a-zA-Z]{2,20}$" required data-parsley-required-message="대표자명을 입력해 주세요." data-parsley-pattern-message="대표자명을 정확하게 입력해 주세요.">
            </div>
            <div class="form-group">
                <label class="col-sm-4 form-control-label pd-l-0">휴대폰</label>
                <input type="tel" class="form-control" placeholder="숫자만 입력해 주세요." name="mobile_number" inputmode="tel" value="<?= old('mobile_number') ?>" required data-parsley-required-message="휴대폰 번호를 입력해 주세요.">
            </div>
            <button type="submit" class="btn btn-info btn-block disabled" disabled>확인</button>
        </div>

        </form>
        <div id="result_area" class="d-none">
            <div class="tx-center">
                <label class="form-control-label">아이디 : <span id="val_username"></span></label>
            </div>
            <div>
                <button type="button" class="btn btn-info btn-block" id="btnGoFindPassword">비밀번호 찾기</button>
            </div>
        </div>

    </div><!-- login-wrapper -->
</div><!-- d-flex -->

<?= $this->endSection(); ?><!-- content 섹션을 종료 -->

<?= $this->section('script_add'); ?><!-- script_add 섹션을 시작 -->

<script src="<?= base_url('js/auth/findusername.js'); ?>"></script>

<?php if (session('message') !== null) : ?>
    <script <?=csp_script_nonce()?>>
        openResultArea('<?= session('message') ?>');
    </script>
<?php endif ?>

<?= $this->endSection(); ?><!-- script_add 섹션을 종료 -->
