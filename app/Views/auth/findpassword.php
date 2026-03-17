<?= $this->extend('layouts/login_layout'); ?><!-- 레이아웃을 확장 -->
<?= $this->section('style_add'); ?><!-- style_add 섹션을 시작 -->

<link rel="stylesheet" href="<?= base_url('css/auth/findpassword.css'); ?>">

<?= $this->endSection(); ?><!-- style_add 섹션을 종료 -->

<?= $this->section('content'); ?><!-- content 섹션을 시작 -->

<div class="d-flex align-items-center justify-content-center bg-br-primary ht-100v">

    <div class="login-wrapper wd-300 wd-xs-350 pd-25 pd-xs-40 bg-white rounded shadow-base">

        <form id="findpasswordform" action="<?= url_to('findpassword') ?>" method="post" data-parsley-validate>
        <?= csrf_field() ?>

        <div class="tx-center"><img src="<?= base_url('img/logo.png'); ?>" alt="Bizflo Logo" class="wd-50"></div>
        <div class="signin-logo tx-center tx-28 tx-bold tx-inverse mg-b-50">비밀번호 찾기</div>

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
            <label class="col-sm-4 form-control-label pd-l-0">아이디</label>
            <input type="text" class="form-control" placeholder="아이디 입력" id="floatingUsernameInput" name="username" inputmode="text" autocomplete="username" value="<?= old('username') ?>" pattern="^[a-z][a-z0-9]{5,14}$" required data-parsley-required-message="아이디를 입력해 주세요." data-parsley-pattern-message="아이디를 정확하게 입력해 주세요.">
        </div>
        <div class="form-group">
            <label class="col-sm-4 form-control-label pd-l-0">휴대폰</label>
            <div class="mobile-area">
                <input type="tel" class="form-control" id="floatingMobileNumberInput" placeholder="숫자만 입력해 주세요." name="mobile_number" inputmode="tel" value="<?= old('mobile_number') ?>" required data-parsley-required-message="휴대폰 번호를 입력해 주세요.">
                <button type="button" id="btnReceiveVerifyNumber" class="btn btn-info disabled" disabled>인증번호 받기</button>
            </div>
        </div>
        <div class="form-group">
            <label class="col-sm-4 form-control-label pd-l-0">인증번호</label>
            <div class="verification-area">
                <input type="number" class="form-control" disabled id="floatingVerificationNumberInput" name="verification_number" inputmode="numeric" placeholder="인증번호 입력">
                <span id="count_area" class="d-none">3:00</span>
            </div>
        </div>
        <button type="submit" class="btn btn-info btn-block disabled" disabled>확인</button>

        </form>

    </div><!-- login-wrapper -->
</div><!-- d-flex -->

<?= $this->endSection(); ?><!-- content 섹션을 종료 -->

<?= $this->section('script_add'); ?><!-- script_add 섹션을 시작 -->

<script src="<?= base_url('js/auth/findpassword.js'); ?>"></script>

<?= $this->endSection(); ?><!-- script_add 섹션을 종료 -->
