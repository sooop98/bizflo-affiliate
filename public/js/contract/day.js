function parseDate(input) {
  if (!input) return null;
  const parts = input.split('-');
  if (parts.length !== 3) return null;
  const year = parseInt(parts[0], 10);
  const month = parseInt(parts[1], 10) - 1;
  const day = parseInt(parts[2], 10);
  return new Date(year, month, day);
}

function initContractDateEvents() {
  const startInput = document.querySelector('input[name="start_contract"]');
  const endInput = document.querySelector('input[name="end_contract"]');
  const periodInput = document.getElementById('contract_period');

  if (!startInput || !endInput || !periodInput) {
    //console.warn('[contract_day.js] 날짜 입력 요소를 찾을 수 없습니다.');
    return;
  }

  function calculatePeriod() {
  const startDate = parseDate(startInput.value);
  const endDate = parseDate(endInput.value);

  if (startInput.value && endInput.value && !isNaN(startDate) && !isNaN(endDate)) {
    const diffTime = endDate - startDate;
    const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24)) + 1;

    // 날짜 순서가 맞지 않으면 경고 or 무시
    if (diffDays < 1) {
      periodInput.value = '시작일이 종료일보다 이후입니다';

      const invalidModal = document.getElementById('modalInvalidContractDate');
      if (invalidModal) {
        $('#modalInvalidContractDate').modal('show');
      }
      return;
    }

    periodInput.value = diffDays + '일';
    //console.log(`[contract_day.js] 계약 기간 → ${diffDays}일`);
  } else {
    periodInput.value = '';
  }
}

  // 중복 방지 후 이벤트 등록
  startInput.removeEventListener('change', calculatePeriod);
  endInput.removeEventListener('change', calculatePeriod);
  startInput.removeEventListener('input', calculatePeriod);
  endInput.removeEventListener('input', calculatePeriod);

  startInput.addEventListener('change', calculatePeriod);
  endInput.addEventListener('change', calculatePeriod);
  startInput.addEventListener('input', calculatePeriod);
  endInput.addEventListener('input', calculatePeriod);

  // 강제로 한 번 더 실행 (모달 안에서 값이 이미 있을 경우 대응)
  setTimeout(calculatePeriod, 50);
}

// 전역 등록
window.initContractDateEvents = initContractDateEvents;

document.addEventListener('DOMContentLoaded', function () {
  const modal = document.getElementById('modalRegister');
  if (modal) {
    modal.addEventListener('shown.bs.modal', function () {
      //console.log('[contract_day.js] 모달 열림 → 계약일 이벤트 연결');
      initContractDateEvents();
    });
  } else {
    //console.warn('[contract_day.js] #modalRegister 를 찾을 수 없습니다.');
  }
});
