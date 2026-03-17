document.addEventListener('DOMContentLoaded', function () {
    const checkboxes = document.querySelectorAll('#columnSettingsModalMonthCont .column-toggle');
    const STORAGE_KEY = 'visibleColumnsMonthCont';

    const defaultChecked = [
        'memo', 'company_room', 'company_name', 'company_occupancy', 'contract_day',
        'end_contract', 'contract_money', 'start_contract', 'document_type',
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
    checkboxes.forEach(cb => {
        const colKey = cb.dataset.column;

        // 저장된 게 있으면 그걸로 체크 설정, 없으면 기본값 적용
        if (savedColumns.length) {
            cb.checked = savedColumns.includes(colKey);
        } else {
            cb.checked = defaultChecked.includes(colKey);
        }

        // ✅ 기본 컬럼은 체크 해제 못하게 비활성화
        if (defaultChecked.includes(colKey)) {
            cb.disabled = true;
        }
    });

    // ✅ 적용 버튼
    document.getElementById('applyColumnsMonthCont')?.addEventListener('click', function () {
        const table = document.querySelector('#MonthConttable');
        if (table) applyColumns(table);

        const visibleColumns = Array.from(checkboxes)
            .filter(cb => cb.checked)
            .map(cb => cb.dataset.column);

        localStorage.setItem(STORAGE_KEY, JSON.stringify(visibleColumns));
        $('#columnSettingsModalMonthCont').modal('hide');
    });

    // ✅ 기본값 버튼
    document.getElementById('resetColumnsMonthCont')?.addEventListener('click', function () {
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