// company_search.js
document.addEventListener('DOMContentLoaded', function () {
  // ===== 공통 엘리먼트 =====
  const form          = document.getElementById('resideSearchForm');
  const searchBtn     = document.getElementById('btnSearchCompany');
  const tableWrapper  = document.getElementById('companyTableWrapper');
  const select        = document.getElementById('searchTypeSelect');
  const input         = document.getElementById('keywordInput');
  const clearBtn      = document.getElementById('clearBtn');

  // placeholder 사전
  const placeholders = {
    'name_all': '이름을 입력해주세요.',
    'company_name': '사업자명을 입력해주세요.',
    'company_room': '호수를 입력해주세요.'
  };

  // ===== 유틸 =====
  function updatePlaceholder() {
    const selected = select?.value;
    if (input && selected) input.placeholder = placeholders[selected] || '';
  }

  function applyColumnSettings() {
    const hiddenCols = JSON.parse(localStorage.getItem('reside_column_settings') || '[]');
    document.querySelectorAll('th[data-col], td[data-col]').forEach(el => {
      const col = el.getAttribute('data-col');
      el.style.display = hiddenCols.includes(col) ? 'none' : '';
    });
  }

  // AJAX 로드 이후 새로 생성된 요소에 다시 바인딩하기 위한 함수
  function bindDynamicElements(scope = document) {
    const sel = scope.querySelector('#searchTypeSelect');
    const inp = scope.querySelector('#keywordInput');
    const clr = scope.querySelector('#clearBtn');

    // placeholder 업데이트
    if (sel && inp) {
      // 중복 바인딩 방지 위해 기존 리스너 제거 불가하니 옵션체이닝으로 안전하게
      sel.addEventListener('change', updatePlaceholder);
      updatePlaceholder();
    }

    // 지우기 버튼 (있을 때만)
    if (clr && inp) {
      clr.addEventListener('click', function () {
        inp.value = '';
        updatePlaceholder();
        inp.focus();
      });
    }
  }

  // ===== 초기 바인딩 =====
  // 검색 버튼
  if (form && searchBtn && tableWrapper) {
    searchBtn.addEventListener('click', function () {
      const formData = new FormData(form);
      const params   = new URLSearchParams(formData).toString();
      const action   = form.getAttribute('action') || window.location.pathname;
      const url      = action + (params ? '?' + params : '');

      fetch(url, {
        method: 'GET',
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
      })
        .then(res => {
          if (!res.ok) throw new Error('네트워크 오류');
          return res.text();
        })
        .then(html => {
          const parser  = new DOMParser();
          const newDoc  = parser.parseFromString(html, 'text/html');
          const newWrap = newDoc.querySelector('#companyTableWrapper');

          if (newWrap) {
            tableWrapper.innerHTML = newWrap.innerHTML;

            // 새로 들어온 DOM에 다시 바인딩 + 컬럼 설정 재적용
            bindDynamicElements(tableWrapper);
            applyColumnSettings();
          }
        })
        .catch(err => {
          console.error('AJAX 검색 실패:', err);
        });
    });
  }

  // 최초 1회 바인딩/적용
  bindDynamicElements(document);
  applyColumnSettings();
});
