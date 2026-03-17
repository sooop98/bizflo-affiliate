document.addEventListener('DOMContentLoaded', function () {
  // 전역 컨텍스트: 어떤 행의 어떤 input을 교체하려는지 저장
  const ctx = {
    input: null,       // <input type="file">
    row: null,         // 해당 <tr>
    nameEl: null,      // 파일명 표시 span
    replEl: null,      // hidden [document_replace]
    oldHas: false,     // 기존 파일 존재 여부
  };

  // 행의 첨부영역 on/off (이미 있던 함수면 그대로 두세요)
  function toggleAttachArea(row) {
    const typeSel = row.querySelector('.doc-type-select');
    const area    = row.querySelector('.file-attach-area');
    const fileInp = row.querySelector('.contract-file-input');
    const nameEl  = row.querySelector('.selected-file-name');
    if (!typeSel || !area || !fileInp) return;

    if (typeSel.value === 'P') {
      area.classList.remove('d-none');
      fileInp.disabled = false;
    } else {
      area.classList.add('d-none');
      fileInp.disabled = true;
      fileInp.value = '';
      if (nameEl) nameEl.textContent = '';
      const repl = row.querySelector('input[name$="[document_replace]"]');
      if (repl) repl.value = '0';
    }
  }

  // 초기 토글
  document.querySelectorAll('tbody.edit-mode tr').forEach(toggleAttachArea);

  // 계약서 타입 변경 시 토글
  document.addEventListener('change', function (e) {
    if (e.target.matches('tbody.edit-mode .doc-type-select')) {
      toggleAttachArea(e.target.closest('tr'));
    }
  });

  // 파일 선택 시 → 기존 파일 있으면 모달로 확인
  document.addEventListener('change', function (e) {
    if (!e.target.matches('tbody.edit-mode .contract-file-input')) return;

    const input  = e.target;
    const row    = input.closest('tr');
    const area   = input.closest('.file-attach-area');
    const nameEl = row?.querySelector('.selected-file-name');
    const replEl = row?.querySelector('input[name$="[document_replace]"]');

    const file = input.files && input.files[0];
    if (!file) {
      if (nameEl) nameEl.textContent = '';
      if (replEl) replEl.value = '0';
      return;
    }

    const hasExisting = area?.dataset.existing === '1';

    // 기존 파일 없으면 그냥 표시하고 replace=0
    if (!hasExisting) {
      if (nameEl) nameEl.textContent = file.name;
      if (replEl) replEl.value = '0';
      return;
    }

    // 기존 파일 있으면 모달로 확인
    ctx.input  = input;
    ctx.row    = row;
    ctx.nameEl = nameEl;
    ctx.replEl = replEl;
    ctx.oldHas = true;

    // 모달 내용 채우기
    const oldText = (nameEl?.textContent || '').trim() || '(기존 파일명 표시 없음)';
    document.getElementById('oldFileName').textContent = oldText;
    document.getElementById('newFileName').textContent = file.name;

    // 모달 표시
    $('#modalFileReplaceConfirm').modal('show');
  });

  // 모달: 취소 → 선택 취소(원복)
  document.getElementById('btnFileReplaceCancel')?.addEventListener('click', function () {
    if (!ctx.input) return;
    ctx.input.value = '';
    // 새 파일명 표시 안 함 (기존 표시 유지)
    // 교체 플래그도 0으로
    if (ctx.replEl) ctx.replEl.value = '0';
    // 컨텍스트 정리
    Object.keys(ctx).forEach(k => ctx[k] = (k === 'oldHas' ? false : null));
  });

  // 모달: 확인 → 교체 확정
  document.getElementById('btnFileReplaceOk')?.addEventListener('click', function () {
    if (!ctx.input) return;
    const f = ctx.input.files && ctx.input.files[0];
    if (ctx.nameEl && f) ctx.nameEl.textContent = f.name;
    if (ctx.replEl) ctx.replEl.value = '1';
    $('#modalFileReplaceConfirm').modal('hide');
    // 컨텍스트 정리
    Object.keys(ctx).forEach(k => ctx[k] = (k === 'oldHas' ? false : null));
  });
});
