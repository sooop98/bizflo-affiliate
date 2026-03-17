document.addEventListener('DOMContentLoaded', function () {
  const searchBtn = document.getElementById('btnSearchCompany');
  const tableWrapper = document.getElementById('companyTableWrapper');
  const select = document.getElementById('searchTypeSelect');
  const input = document.getElementById('keywordInput');

  // 🔄 placeholder 자동 변경
  const placeholders = {
    'name_all': '이름을 입력해주세요.',
    'company_name': '사업자명을 입력해주세요.',
    'company_room': '룸호수를 입력해주세요.'
  };

  function updatePlaceholder() {
    const selected = select?.value;
    if (input && selected) {
      input.placeholder = placeholders[selected] || '';
    }
  }

  if (select && input) {
    updatePlaceholder();
    select.addEventListener('change', updatePlaceholder);
  }

  // ✅ 컬럼 설정 적용 함수
  function applyColumnSettings() {
  const visibleColumns = JSON.parse(localStorage.getItem('visibleColumnsReside') || '[]'); // 키 통일
  const wrapper = document.getElementById('companyTableWrapper');
  if (!wrapper) return;

  // thead
  wrapper.querySelectorAll('thead th[data-col]').forEach(th => {
    const colKey = th.dataset.col;
    th.style.display = colKey === 'column_setting' || visibleColumns.includes(colKey) ? '' : 'none';
  });

  // tbody
  wrapper.querySelectorAll('tbody tr').forEach(tr => {
    Array.from(tr.children).forEach((td, idx) => {
      const colKey = wrapper.querySelector(`thead th:nth-child(${idx + 1})`)?.dataset.col;
      if (colKey) {
        td.style.display = colKey === 'column_setting' || visibleColumns.includes(colKey) ? '' : 'none';
      }
    });
  });
}

  // ✅ 검색 버튼 클릭 (form 없이)
  if (searchBtn && tableWrapper) {
    searchBtn.addEventListener('click', function () {
      const searchType = select?.value || '';
      const keyword = input?.value.trim() || '';
      const baseUrl = window.location.href.split('?')[0];
      const params = new URLSearchParams();

      if (searchType) params.append('search_type', searchType);
      if (keyword) params.append('keyword', keyword);

      const url = `${baseUrl}?${params.toString()}`;

      fetch(url, {
        method: 'GET',
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
      })
        .then(res => res.text())
        .then(html => {
          const parser = new DOMParser();
          const newDoc = parser.parseFromString(html, 'text/html');
          const newWrapper = newDoc.querySelector('#companyTableWrapper');
          if (newWrapper) {
            tableWrapper.replaceWith(newWrapper);
            applyColumnSettings(); // 컬럼 설정 다시 적용
          }
        })
        .catch(err => console.error('AJAX 실패:', err));
    });
  }

  // ✅ 초기 컬럼 적용
  applyColumnSettings();
});
