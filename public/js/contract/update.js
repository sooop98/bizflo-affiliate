document.addEventListener('DOMContentLoaded', function () {

  // 날짜 타이핑 입력 시 년도 4자리까지만
  function setupDateInputs(root) {
    const fields = root.querySelectorAll(
      'input[name="contract_day"], input[name="start_contract"], input[name="end_contract"]'
    );

    fields.forEach(input => {
      if (input.type !== 'date') return;         
      if (input.dataset.bound === '1') return;
      input.dataset.bound = '1';

      if (!input.hasAttribute('min')) input.min = '1900-01-01';
      if (!input.hasAttribute('max')) input.max = '2099-12-31';

      // 타이핑 중 연도 5~6자리 등 과입력 들어오면 자리수 맞춰서 YYYY-MM-DD로 정리
      input.addEventListener('input', (e) => {
        const digits = e.target.value.replace(/\D/g, '');
        if (digits.length > 8) {
          const y = digits.slice(0, 4);
          const m = digits.slice(4, 6);
          const d = digits.slice(6, 8);
          e.target.value = `${y}-${m}-${d}`;
        }
      });

      input.addEventListener('change', (e) => {
        const raw = e.target.value;
        const digits = raw.replace(/\D/g, '').slice(0, 8); 
        if (!/^\d{4}-\d{2}-\d{2}$/.test(raw)) {
          if (digits.length === 8) {
            const y = digits.slice(0, 4);
            const m = digits.slice(4, 6);
            const d = digits.slice(6, 8);
            e.target.value = `${y}-${m}-${d}`;
          } else {
            e.target.value = ''; 
          }
        }
        if (e.target.min && e.target.value && e.target.value < e.target.min) e.target.value = e.target.min;
        if (e.target.max && e.target.value && e.target.value > e.target.max) e.target.value = e.target.max;
      });
    });
  }
  
  const statusSelect = document.getElementById('companyStatusSelect');
  const statusAlertModal = $('#statusAlertModal');
  const statusAlertMessage = document.getElementById('statusAlertMessage');
  const form = document.getElementById('formReContract'); // ✅ 변경


  

  statusSelect?.addEventListener('change', function () {
    if (this.value === '3') {
        $('#modalReContract').modal('show');
    }
    });

  $(document).on('shown.bs.modal', '#modalReContract', function () {
    setupDateInputs(this);

    // 전자계약(E) 선택시에만 파일 업로드 노출
    (function bindDocumentFileToggle() {
      const select = document.getElementById('document_type');
      const fileInput = document.getElementById('document_file');
      if (!select || !fileInput) return;

      const toggle = () => {
        if (select.value === 'E') {
          fileInput.style.display = 'block';
        } else {
          fileInput.style.display = 'none';
          fileInput.value = ''; // 숨길 때 파일 선택 초기화
        }
      };

      toggle();
      select.removeEventListener('change', toggle); 
      select.addEventListener('change', toggle);
    })();
  });

  if (form) {
    form.addEventListener('submit', function (e) {
      e.preventDefault();

      const submitBtn = form.querySelector('button[type="submit"]');
      submitBtn.disabled = true;
      submitBtn.textContent = '저장 중...';

      const formData = new FormData(form);

      fetch('/contract/register', {
        method: 'POST',
        body: formData,
      })
        .then(res => res.json())
        .then(data => {
          console.log('[응답 결과]', data);
          if (data.status === 'success') {
            $('#modalSuccessRegisterContract').modal('show');
            $('#modalReContract').modal('hide');
          } else {
            console.error('[등록 실패]', data);
            alert(data.message || '등록에 실패했습니다.');
          }
        })
        .catch(err => {
          console.error(err);
          alert('서버 오류가 발생했습니다.');
        })
        .finally(() => {
          submitBtn.disabled = false;
          submitBtn.textContent = '저장';
        });
    });
  }

  document.getElementById('btnSuccessRegConfirm')?.addEventListener('click', function () {
  $('#modalSuccessRegisterContract').modal('hide');
  location.reload(); // ✅ 확인 버튼 클릭 시 새로고침
});
});
