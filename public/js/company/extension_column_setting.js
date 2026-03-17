document.addEventListener('DOMContentLoaded', function () {
  const checkboxes = document.querySelectorAll('#columnSettingsModalExtension .column-toggle');
  const STORAGE_KEY = 'visibleColumnsExtension';

  const defaultChecked = [
    'memo', 'company_room', 'company_name', 'company_occupancy',
    'end_contract', 'contract_month', 'contract_money',
    'ceo_name', 'ceo_number', 'column_setting'
  ];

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

  // ✅ 저장된 값이 있으면 그것 기준, 없으면 defaultChecked 적용
  const savedColumns = JSON.parse(localStorage.getItem(STORAGE_KEY) || '[]');
  if (savedColumns.length) {
    checkboxes.forEach(cb => {
      if (!cb.disabled) {
        cb.checked = savedColumns.includes(cb.dataset.column);
      }
    });
  } else {
    checkboxes.forEach(cb => {
      cb.checked = defaultChecked.includes(cb.dataset.column);
    });
  }

  // ✅ 적용 버튼
  document.getElementById('applyColumnsExtension')?.addEventListener('click', function () {
    const table = document.querySelector('#extensionTable');
    if (table) applyColumns(table);

    const visibleColumns = Array.from(checkboxes)
      .filter(cb => cb.checked)
      .map(cb => cb.dataset.column);

    localStorage.setItem(STORAGE_KEY, JSON.stringify(visibleColumns));
    $('#columnSettingsModalExtension').modal('hide');
  });

  // ✅ 기본값 버튼
  document.getElementById('resetColumnsExtension')?.addEventListener('click', function () {
    checkboxes.forEach(cb => {
      cb.checked = defaultChecked.includes(cb.dataset.column);
    });
    localStorage.removeItem(STORAGE_KEY);
    const table = document.querySelector('table');
    if (table) applyColumns(table);
  });

  // ✅ 페이지 진입 시 적용
  const initTable = document.querySelector('table');
  if (initTable) applyColumns(initTable);
});
