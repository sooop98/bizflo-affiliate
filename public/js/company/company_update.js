document.addEventListener('DOMContentLoaded', function () {
  const statusMap = {
    '1': '정상',
    '2': '종료',
    '3': '연장 대상',
    '4': '미수 업체'
  };

  const confirmMsg = {
    '5': '업체 상태를 “종료”로 변경 시 해당 업체는 종료 업체 관리로 이동됩니다. 계속하시겠습니까?',
    //'4': '업체 상태를 “미수 업체”로 변경 시 해당 업체는 미수 업체 관리로 이동됩니다. 계속하시겠습니까?'
  };

  const alertMsg = {
    '1': '업체 상태가 “정상”으로 변경되었습니다.'
    // '3': '업체 상태가 “연장 대상”으로 변경되었습니다.'
  };

  const select = document.getElementById('companyStatusSelect');
  const modal = $('#statusChangeModal');
  const alertModal = $('#statusAlertModal');
  const messageEl = document.getElementById('statusChangeMessage');
  const alertMessageEl = document.getElementById('statusAlertMessage');
  const confirmBtn = document.getElementById('statusConfirmBtn');

  if (select) {
    let prevValue = select.value || '';
    let pendingValue = null;

    select.addEventListener('change', function () {
      const newValue = this.value;

      if (confirmMsg[newValue]) {
        pendingValue = newValue;
        select.value = prevValue;
        if (messageEl) messageEl.textContent = confirmMsg[newValue];
        if (modal) modal.modal('show');
      } else if (alertMsg[newValue]) {
        select.value = newValue;
        prevValue = newValue;
        if (alertMessageEl) alertMessageEl.textContent = alertMsg[newValue];
        if (alertModal) alertModal.modal('show');
      } else {
        prevValue = newValue;
      }
    });

    if (confirmBtn) {
      confirmBtn.addEventListener('click', function () {
        select.value = pendingValue;
        prevValue = pendingValue;
        if (modal) modal.modal('hide');

        if (alertMsg[pendingValue] && alertMessageEl && alertModal) {
          alertMessageEl.textContent = alertMsg[pendingValue];
          alertModal.modal('show');
        }
      });
    }
  }

  // ✅ 저장 성공/실패 모달 트리거 (CSP-safe)
  const pageBody = document.querySelector('.br-pagebody');
  const saveResult = pageBody?.dataset.saveResult;
  if (saveResult === 'success') {
    $('#saveSuccessModal').modal('show');
  } else if (saveResult === 'fail') {
    $('#saveFailModal').modal('show');
  }

  // ✅ 취소 버튼 처리
  const cancelBtn = document.getElementById('btnCancel');
  const confirmCancelBtn = document.getElementById('btnConfirmCancel');

  if (cancelBtn && confirmCancelBtn) {
    cancelBtn.addEventListener('click', function (e) {
      e.preventDefault();
      $('#cancelConfirmModal').modal('show');
    });

    confirmCancelBtn.addEventListener('click', function () {
      const redirectUrl = cancelBtn.getAttribute('data-redirect');
      if (redirectUrl) {
        window.location.href = redirectUrl;
      }
    });
  }
});
