document.addEventListener('DOMContentLoaded', function () {
  const contractSelect = document.querySelector('select[name="contract_type"]');
  const modal = $('#modalEndContract');

  if (contractSelect) {
    contractSelect.addEventListener('change', function () {
      if (this.value === '5') {
        this.value = '1'; // 종료 선택 무효화 (모달에서 처리)
        modal.modal('show');
      }
    });
  }
});
