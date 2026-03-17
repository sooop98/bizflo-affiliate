document.addEventListener('DOMContentLoaded', function () {
  const contractTypeSelect = document.querySelector('select[name="contract_type"]');
  const form = document.getElementById('formUpdateCompany');
  const confirmBtn = document.getElementById('confirmNopayment');
  const cancelBtn = document.querySelector('.btn-cancel-nopayment');
  const closeBtn = document.querySelector('.btn-close-nopayment');

  if (!contractTypeSelect || !confirmBtn || !form) return;

  let prevValue = contractTypeSelect.value;
  let confirmed = false;

  contractTypeSelect.addEventListener('change', function (e) {
    const selected = this.value;

    if (selected === '6' && !confirmed) {
      // 선택 원복
      this.value = prevValue;

      // 모달 열기
      $('#modalNopayment').addClass('show').css('display', 'block');
      $('body').addClass('modal-open');
      if (!$('.modal-backdrop').length) {
        $('<div class="modal-backdrop fade show"></div>').appendTo(document.body);
      }
    } else {
      prevValue = selected;
    }
  });

  function closeModal() {
    $('#modalNopayment').removeClass('show').css('display', 'none');
    $('body').removeClass('modal-open');
    $('.modal-backdrop').remove();
  }

  confirmBtn.addEventListener('click', function () {
    confirmed = true;
    contractTypeSelect.value = '6'; // 다시 '미수' 선택
    prevValue = '6';
    closeModal();
  });

  [cancelBtn, closeBtn].forEach(btn => {
    btn?.addEventListener('click', function () {
      closeModal();
    });
  });
});
