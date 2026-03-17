/* public/js/register_operation.js */
(function () {
  'use strict';

  function q(sel, ctx)  { return (ctx || document).querySelector(sel); }
  function qa(sel, ctx) { return Array.prototype.slice.call((ctx || document).querySelectorAll(sel)); }

  document.addEventListener('DOMContentLoaded', function () {
    var wrap   = q('#staffWrap');
    var addBtn = q('#btnAddStaff');
    var dupBtn = q('#btnDup');
    var idInput = q('input[name="username"]');

    if (wrap && addBtn) {
      addBtn.addEventListener('click', onAddStaff);
      updateDelButtons();
    }

    if (dupBtn && idInput) {
      dupBtn.addEventListener('click', onCheckDuplicate);
    }

    // ========== 담당자 추가/삭제 ==========
    function onAddStaff() {
      var items = qa('.staff-item', wrap);
      if (items.length >= 2) return;      // 최대 2명

      var idx = items.length;
      var tpl =
        '<div class="staff-item bd pd-15 mg-b-15 rounded-5">' +
        '  <div class="form-group row">' +
        '    <label class="col-sm-2 form-control-label">담당자명</label>' +
        '    <div class="col-sm-2">' +
        '      <input type="text" name="staff[' + idx + '][name]" class="form-control" placeholder="담당자명">' +
        '    </div>' +
        '  </div>' +
        '  <div class="form-group row">' +
        '    <label class="col-sm-2 form-control-label">휴대폰</label>' +
        '    <div class="col-sm-2">' +
        '      <input type="text" name="staff[' + idx + '][mobile]" class="form-control" placeholder="010-0000-0000">' +
        '    </div>' +
        '  </div>' +
        '  <div class="form-group row mg-b-0">' +
        '    <label class="col-sm-2 form-control-label">이메일</label>' +
        '    <div class="col-sm-2">' +
        '      <input type="email" name="staff[' + idx + '][email]" class="form-control" placeholder="email@example.com">' +
        '    </div>' +
        '    <div class="col-sm-2 text-right">' +
        '      <button type="button" class="btn btn-outline-danger btn-sm btn-del-staff">담당자 삭제</button>' +
        '    </div>' +
        '  </div>' +
        '</div>';

      wrap.insertAdjacentHTML('beforeend', tpl);
      updateDelButtons();
    }

    function updateDelButtons() {
    var items = qa('.staff-item', wrap);
    items.forEach(function (el) {
        var btn = q('.btn-del-staff', el);
        if (!btn) return;

        // ✅ 1개여도 항상 보이게
        btn.style.display = '';

        btn.onclick = function () {
        el.remove();
        updateDelButtons();
        };
    });
    }

    // ========== 아이디 중복확인 ==========
    function onCheckDuplicate() {
      var val = (idInput.value || '').trim();
      if (!val) {
        alert('아이디를 입력하세요.');
        idInput.focus();
        return;
      }

      // 형식 간단 체크 (영소문자 + 숫자, 6~15자)
      var ok = /^[a-z][a-z0-9]{5,14}$/.test(val);
      if (!ok) {
        alert('아이디는 영문 소문자 시작, 영소문자+숫자 조합 6~15자입니다.');
        idInput.focus();
        return;
      }

      // TODO: 실제 중복확인 API 연결 시 아래 예시 사용
      // const csrfName = q('input[name="<?= csrf_token() ?>"]')?.name;
      // const csrfValue = q('input[name="<?= csrf_token() ?>"]')?.value;
      //
      // fetch('<?= site_url('operation/check-id') ?>', {
      //   method: 'POST',
      //   headers: { 'Content-Type': 'application/json' },
      //   body: JSON.stringify({ username: val, [csrfName]: csrfValue })
      // })
      // .then(r => r.json())
      // .then(res => {
      //   if (res.ok) alert('사용 가능한 아이디입니다.');
      //   else alert('이미 사용 중인 아이디입니다.');
      // })
      // .catch(() => alert('중복확인 중 오류가 발생했습니다.'));

      // 지금은 안내만
      alert('중복확인 API 연결 예정입니다.');
    }
  });
})();
