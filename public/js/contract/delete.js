document.addEventListener('DOMContentLoaded', function () {
  const openBtn    = document.getElementById('btnOpenContractDeleteModal');
  const confirmBtn = document.getElementById('btnConfirmContractDelete');
  const form       = document.getElementById('formDeleteContracts');

  if (!openBtn || !confirmBtn || !form) return;

  // 삭제 버튼 → 확인 모달 열기
  openBtn.addEventListener('click', function () {
    const checked = document.querySelectorAll('tbody.edit-mode input[name="delete_ids[]"]:checked');
    if (checked.length === 0) {
      if (window.toastr) toastr.warning('삭제할 계약을 선택하세요.');
      else alert('삭제할 계약을 선택하세요.');
      return;
    }
    $('#modalContractDeleteConfirm').modal('show');
  });

  // 확인 → 폼 제출
  confirmBtn.addEventListener('click', function () {
    const fd = new FormData(form);
    console.log('company_id:', fd.get('company_id'));
    console.log('delete_ids[]:', fd.getAll('delete_ids[]')); // 배열 확인

    confirmBtn.disabled = true;
    if (typeof form.requestSubmit === 'function') form.requestSubmit();
    else form.submit();
  });

  // ===== 리다이렉트 후 플래시 처리 분리 =====
  const wrap = document.querySelector('.br-pagebody');
  if (!wrap) return;

  // 1) 삭제 결과만 모달로
  const deleteMsg = (wrap.dataset.deleteResult || '').trim();
  if (deleteMsg) {
    const msgEl = document.getElementById('resultModalMsg');
    if (msgEl) msgEl.textContent = deleteMsg;
    $('#resultModal').modal('show'); // ← 삭제 성공/실패 모달
  }

  // 2) 저장 결과는 모달 NO (토스트나 콘솔)
  const saveMsg = (wrap.dataset.saveResult || '').trim();
  if (saveMsg) {
    if (window.toastr) toastr.success(saveMsg);
    else console.log(saveMsg);
  }
});
