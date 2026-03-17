document.addEventListener('DOMContentLoaded', function () {
  const applyBtn = document.getElementById('btnContractFilter');
  const contractSelect = document.getElementById('contract_status');
  const contractBody = document.querySelector('.contable tbody');
  const companyId = document.getElementById('contractSection').dataset.companyId;

  applyBtn.addEventListener('click', function () {
    const status = contractSelect.value;

    fetch(`/company/getFilteredContracts/${companyId}?contract_status=${encodeURIComponent(status)}`)
      .then(response => response.text())
      .then(html => {
        contractBody.innerHTML = html;
      })
      .catch(err => {
        console.error('계약 필터 로딩 실패:', err);
      });
  });
});
