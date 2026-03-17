document.addEventListener('DOMContentLoaded', function () {
  const btnSave = document.getElementById('btnSaveExtendMonth');
  const inputMonth = document.getElementById('extendMonth');

  const EXTEND_KEY = 'extension_extend_months';
  const PERIOD_KEY = 'extension_selected_period';

  // ✅ 1. extend_months 저장값이 있으면 input에 반영
  const savedMonths = localStorage.getItem(EXTEND_KEY);
  if (savedMonths && inputMonth) {
    inputMonth.value = savedMonths;
  }

  // ✅ 2. 저장 버튼 클릭 시 → LocalStorage + URL 갱신 후 새로고침
  btnSave?.addEventListener('click', function () {
    const extendMonths = inputMonth.value.trim() || '1';
    localStorage.setItem(EXTEND_KEY, extendMonths);

    const url = new URL(window.location.href);
    url.searchParams.set('extend_months', extendMonths);
    url.searchParams.delete('page'); // 페이징 초기화

    window.location.href = url.toString();
  });

  // ✅ 3. 초기화 버튼 클릭 시 → 저장된 값 제거
  const resetBtn = document.querySelector('a.btn-secondary');
  if (resetBtn) {
    resetBtn.addEventListener('click', function () {
      localStorage.removeItem(EXTEND_KEY);
      localStorage.removeItem(PERIOD_KEY);
    });
  }

  // ✅ 4. 탭 클릭 시 → period 값 저장
  document.querySelectorAll('.nav-link').forEach(link => {
    link.addEventListener('click', function () {
      const url = new URL(this.href);
      const period = url.searchParams.get('period') || 'week1';
      localStorage.setItem(PERIOD_KEY, period);
    });
  });

  // ✅ 5. 진입 시 period 쿼리 없으면 → localStorage 값으로 복원
  const currentUrl = new URL(window.location.href);
  const currentPeriod = currentUrl.searchParams.get('period');
  const savedPeriod = localStorage.getItem(PERIOD_KEY);

  // ✅ extend_months 쿼리 없을 때도 localStorage로 복원
  const currentMonths = currentUrl.searchParams.get('extend_months');

  if ((!currentPeriod && savedPeriod) || (!currentMonths && savedMonths)) {
    if (!currentPeriod && savedPeriod) {
      currentUrl.searchParams.set('period', savedPeriod);
    }
    if (!currentMonths && savedMonths) {
      currentUrl.searchParams.set('extend_months', savedMonths);
    }
    currentUrl.searchParams.delete('page');
    window.location.replace(currentUrl.toString());
  }

  // ✅ 6. 메모 모달 처리 (교체용)
  const memoModal = $('#memoModal');
  const memoTextarea = document.getElementById('memoTextarea');
  const memoCompanyId = document.getElementById('memoCompanyId');
  const saveMemoBtn = document.getElementById('btnSaveMemo');
  const memoCharCount = document.getElementById('memoCharCount');
  const MAX_LENGTH = 50000;

  document.querySelectorAll('td[data-company-id]').forEach(cell => {
    cell.addEventListener('click', function () {
      const companyId = this.dataset.companyId;
      const memo = this.dataset.memo || '';

      memoTextarea.value = memo;
      memoCompanyId.value = companyId;
      if (memoCharCount) memoCharCount.textContent = memo.length;
      memoModal.modal('show');
    });
  });

    if (memoTextarea && memoCharCount) {
    memoTextarea.addEventListener('input', function () {
      const length = memoTextarea.value.length;
      memoCharCount.textContent = length;

      if (length > MAX_LENGTH) {
        memoCharCount.classList.add('text-danger');
      } else {
        memoCharCount.classList.remove('text-danger');
      }
    });
  }

  saveMemoBtn?.addEventListener('click', function () {
    const id = memoCompanyId.value;
    const memo = memoTextarea.value.trim();

    if (!id || memo === '') return alert('메모를 입력해주세요.');

    const csrfName = document.getElementById('csrfName').value; // 예: csrf_token 이름
    const csrfHash = document.getElementById('csrfHash').value; // 예: csrf_hash 값

    const fd = new FormData();
    fd.append(csrfName, csrfHash);
    fd.append('memo', memo);

    fetch(`/company/updatextensionMemo/${encodeURIComponent(id)}`, {
      method: 'POST',
      headers: { 'X-Requested-With': 'XMLHttpRequest' }, // ❗ Content-Type 지정하지 않기
      body: fd
    })
    .then(res => res.json())
    .then(res => {
      if (res.csrf) {
        // 다음 요청을 위해 CSRF 갱신
        document.getElementById('csrfName').value = res.csrf.name;
        document.getElementById('csrfHash').value = res.csrf.hash;
      }

      if (res.status === 'success') {
        // 화면 즉시 반영하고 싶으면 dataset도 갱신
        const cell = document.querySelector(`td[data-company-id="${id}"]`);
        if (cell) cell.dataset.memo = memo;

        // 필요 시 새로고침
        location.reload();
      } else {
        alert(res.message || '메모 저장에 실패했습니다.');
      }
    })
    .catch(() => alert('요청 중 오류가 발생했습니다.'));
  });
});
