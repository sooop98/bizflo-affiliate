document.addEventListener('DOMContentLoaded', function () {
  const checkboxes = document.querySelectorAll('#columnSettingsModalReside .column-toggle');

  // ✅ 기본 고정 컬럼 (항상 체크 + 수정 불가)
  const defaultCheckedReside = [
    'room_number', 'room_type', 'room_status', 'company_name',
    'contract_type', 'start_contract', 'end_contract',
    'contract_month', 'contract_money', 'memo', 'column_setting'
  ];

  // ✅ 저장된 항목 있으면 체크박스 상태 반영
  const savedColumns = JSON.parse(localStorage.getItem('visibleColumnsReside') || '[]');
  checkboxes.forEach(cb => {
    const col = cb.dataset.column;

    if (defaultCheckedReside.includes(col)) {
      cb.checked = true;
      cb.disabled = true; // ✅ 고정
    } else {
      cb.checked = savedColumns.includes(col);
      cb.disabled = false; // ✅ 사용자 수정 가능
    }
  });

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

  // ✅ 적용 버튼 클릭 시
  const applyBtn = document.getElementById('applyColumnsReside');
  if (applyBtn) {
    applyBtn.addEventListener('click', function () {
      const table = document.querySelector('table');
      if (table) applyColumns(table);
      $('#columnSettingsModalReside').modal('hide');

      const visibleColumns = Array.from(checkboxes)
        .filter(cb => cb.checked && !cb.disabled) // ✅ 사용자 선택 항목만 저장
        .map(cb => cb.dataset.column);

      localStorage.setItem('visibleColumnsReside', JSON.stringify(visibleColumns));
    });
  }

  // ✅ 기본값으로 재설정
  const resetBtn = document.getElementById('resetColumnsReside');
  if (resetBtn) {
    resetBtn.addEventListener('click', function () {
      checkboxes.forEach(cb => {
        const col = cb.dataset.column;

        if (defaultCheckedReside.includes(col)) {
          cb.checked = true;
          cb.disabled = true;
        } else {
          cb.checked = false;
          cb.disabled = false;
        }
      });

      localStorage.removeItem('visibleColumnsReside');

      const table = document.querySelector('table');
      if (table) applyColumns(table);
    });
  }

  // ✅ 초기 테이블 컬럼 적용
  const initTable = document.querySelector('table');
  if (initTable) applyColumns(initTable);

  // 🔄 AJAX 검색 결과에도 적용
  const form = document.getElementById('resideSearchForm');
  const searchBtn = document.getElementById('btnSearchReside');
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
            if (updatedTable) applyColumns(updatedTable);
          }
        })
        .catch(error => {
          console.error('AJAX 검색 실패:', error);
        });
    });
  }
});
