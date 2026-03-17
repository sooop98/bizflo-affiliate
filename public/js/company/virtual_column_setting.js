document.addEventListener('DOMContentLoaded', function () {
  const checkboxes = document.querySelectorAll('.column-toggle');

  // ✅ 컬럼 적용 함수 (table 요소를 인자로 받음)
  function applyColumns(table) {
    const activeColumns = Array.from(checkboxes)
      .filter(cb => cb.checked)
      .map(cb => cb.dataset.column);

    const ths = table.querySelectorAll('thead th');
    const rows = table.querySelectorAll('tbody tr');

    ths.forEach((th, i) => {
      const colKey = th.getAttribute('data-col');

      if (colKey === 'column_setting') {
        th.style.display = '';
        rows.forEach(row => {
          const td = row.children[i];
          if (td) td.style.display = '';
        });
        return;
      }

      const visible = activeColumns.includes(colKey);
      th.style.display = visible ? '' : 'none';

      rows.forEach(row => {
        const td = row.children[i];
        if (td) td.style.display = visible ? '' : 'none';
      });
    });
  }

  // ✅ 저장된 항목 있으면 체크박스 상태 반영
  const savedColumns = JSON.parse(localStorage.getItem('visibleColumns') || '[]');
  if (savedColumns.length) {
    checkboxes.forEach(cb => {
      if (!cb.disabled) {
        cb.checked = savedColumns.includes(cb.dataset.column);
      }
    });
  }

  // ✅ 적용 버튼 클릭 시
  document.getElementById('applyColumns').addEventListener('click', function () {
    const table = document.querySelector('table');
    if (table) applyColumns(table);
    $('#columnSettingsModal').modal('hide');

    // ✅ 선택된 컬럼을 저장
    const visibleColumns = Array.from(checkboxes)
      .filter(cb => cb.checked)
      .map(cb => cb.dataset.column);

    localStorage.setItem('visibleColumns', JSON.stringify(visibleColumns));
  });

  // ✅ 기본값으로 재설정
  document.getElementById('resetColumns').addEventListener('click', function () {
    const defaultChecked = [
      'column_setting', 'company_room', 'company_name', 'contract_type',
      'start_contract', 'end_contract', 'contract_month', 'company_status', 'memo'
    ];

    // 기본값으로 체크 박스 재설정
    checkboxes.forEach(cb => {
      if (!cb.disabled) {
        cb.checked = defaultChecked.includes(cb.dataset.column);
      }
    });

    localStorage.removeItem('visibleColumns'); // ✅ 저장된 설정 제거

    const table = document.querySelector('table');
    if (table) applyColumns(table);
  });

  // ✅ 초기 테이블 컬럼 적용
  const initTable = document.querySelector('table');
  if (initTable) applyColumns(initTable);

  // 🔄 AJAX 검색 결과에도 적용
  const form = document.getElementById('virtualSearchForm');
  const searchBtn = document.getElementById('btnSearchCompany');
  const tableWrapper = document.getElementById('companyTableWrapper');

  if (form && searchBtn && tableWrapper) {
    searchBtn.addEventListener('click', function () {
      const formData = new FormData(form);
      const params = new URLSearchParams(formData).toString();
      const url = form.getAttribute('action') + '?' + params;

      fetch(url, {
        method: 'GET',
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
      })
        .then(response => {
          if (!response.ok) throw new Error('네트워크 오류');
          return response.text();
        })
        .then(html => {
          const parser = new DOMParser();
          const newDoc = parser.parseFromString(html, 'text/html');
          const newTable = newDoc.querySelector('#companyTableWrapper');

          if (newTable) {
            tableWrapper.innerHTML = newTable.innerHTML;

            const updatedTable = tableWrapper.querySelector('table');
            if (updatedTable) applyColumns(updatedTable); // ✅ 새 테이블에 컬럼 적용
          }
        })
        .catch(error => {
          console.error('AJAX 검색 실패:', error);
        });
    });
  }
});
