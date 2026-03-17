<?= $this->extend('layouts/main_layout'); ?>
<?= $this->section('content'); ?>
<?= $this->section('style_add'); ?>
<link rel="stylesheet" href="<?= base_url('css/operation/register.css'); ?>">
<?= $this->endSection() ?>
<div class="pd-30">
  <h2 class="tx-gray-800 mg-b-10">본사/지점 관리 <span class="tx-color-03"> &gt; </span> 직영점 등록 및 서비스 신청</h2>
</div>

<div class="br-pagebody pd-x-20 pd-sm-x-30">
  <div class="br-section-wrapper wd-100p">

    <form method="post" action="<?= site_url('operation/storeOperation') ?>" autocomplete="off">
      <?= csrf_field() ?>

      <h5 class="tx-bold mg-b-20">계정 정보</h5>

      <div class="form-group row">
        <label class="col-sm-2 form-control-label">아이디 <span class="tx-danger">*</span></label>
        <div class="col-sm-2 register-id">
          <input type="text" name="username" class="form-control" placeholder="6자이상 영문,숫자 조합 (공백 및 특수문자 금지)" required>
          <button type="button" class="btn btn-outline-secondary mg-l-10" id="btnDup">중복확인</button>
        </div>
      </div>

      <div class="form-group row">
        <label class="col-sm-2 form-control-label">비밀번호 <span class="tx-danger">*</span></label>
        <div class="col-sm-2">
          <input type="password" name="password" class="form-control" placeholder="8자 이상 최대16자, 영문,숫자,특수문자 중 3개 이상" required>
        </div>
      </div>

      <div class="form-group row">
        <label class="col-sm-2 form-control-label">비밀번호 확인 <span class="tx-danger">*</span></label>
        <div class="col-sm-2">
          <input type="password" name="password_confirm" class="form-control" placeholder="비밀번호를 한번 더 입력해 주세요." required>
        </div>
      </div>

      <hr class="mg-y-30">

      <h5 class="tx-bold mg-b-20">직영점 정보</h5>

      <div class="form-group row">
        <label class="col-sm-2 form-control-label">직영점명 <span class="tx-danger">*</span></label>
        <div class="col-sm-2">
          <input type="text" name="business_name" class="form-control" placeholder="직영점 이름을 입력해 주세요." required>
        </div>
      </div>

      <div class="form-group row">
        <label class="col-sm-2 form-control-label">주소</label>
        <div class="col-sm-2">
          <input type="text" name="address" class="form-control" placeholder="주소를 입력해주세요.">
        </div>
      </div>

      <hr class="mg-y-30">

      <h5 class="tx-bold mg-b-10">담당자 정보</h5>
      <p class="tx-gray-600 mg-b-20">최대 2명까지 등록 가능합니다.</p>
      <div class="mg-b-20">
        <button type="button" class="btn btn-outline-primary btn-sm" id="btnAddStaff">담당자 정보 추가하기 +</button>
      </div>

        <div id="staffWrap">
            <div class="staff-item bd pd-15 mg-b-15 rounded-5">
                <div class="form-group row">
                    <label class="col-sm-2 form-control-label">담당자명</label>
                    <div class="col-sm-2">
                        <input type="text" name="staff[0][name]" class="form-control" placeholder="담당자명을 입력해 주세요.">
                    </div>
                </div>
                <div class="form-group row">
                    <label class="col-sm-2 form-control-label">휴대폰</label>
                    <div class="col-sm-2">
                        <input type="text" name="staff[0][mobile]" class="form-control" placeholder="숫자만 입력해주세요.">
                    </div>
                </div>

                <div class="form-group row mg-b-0">
                    <label class="col-sm-2 form-control-label">이메일</label>
                    <div class="col-sm-2">
                        <input type="email" name="staff[0][email]" class="form-control" placeholder="이메일을 입력해주세요.">
                    </div>

                    <div class="col-sm-2 text-right">
                        <button type="button" class="btn btn-outline-danger btn-sm btn-del-staff">담당자 삭제</button>
                    </div>
                </div>
            </div>
        </div>

      <div class="d-flex mg-t-30">
        <a href="<?= site_url('operation/manage') ?>" class="btn btn-secondary mg-r-10">취소</a>
        <button type="submit" class="btn btn-purple">서비스 신청</button>
      </div>
    </form>
  </div>
</div>



<?= $this->endSection(); ?>
<?= $this->section('script_add'); ?>
  <script src="<?= base_url('js/operation/operation_register.js') ?>"></script>
<?= $this->endSection(); ?>