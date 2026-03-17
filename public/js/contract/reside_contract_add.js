// /public/js/company/contract_extend_reside.js
(function ($) {
  'use strict';

  // 간단 모달 유틸
  function showModal(id) { $('#' + id).modal('show'); }
  function hideModal(id) { $('#' + id).modal('hide'); }

  function clearErrors($form) {
    $form.find('.is-invalid').removeClass('is-invalid');
    $form.find('.invalid-feedback').remove();
  }

  // 필드명에 [] 있을 대비
  function selByName(name) {
    return `[name="${name.replace(/([:\\.\\[\\],=])/g, '\\$1')}"]`;
  }
  function showError($form, field, msg) {
    const $f = $form.find(selByName(field));
    if (!$f.length) return;
    $f.addClass('is-invalid');
    const $fb = $('<div/>', { class: 'invalid-feedback', text: msg });
    ($f.parent().length ? $f.parent() : $f).append($fb);
  }

  $(function () {
    const MODAL_ID         = 'modalContractExtendReside';
    const SUCCESS_MODAL_ID = 'modalSuccessRegisterContract';
    const $form            = $('#formReContract');

    // 1) "+ 계약 추가" 버튼 → 모달 열기 (company_id 주입)
    //  - 단일 버튼: #btnOpenExtendModal
    //  - 필요 시 다건 대응: .btnOpenExtendModal
    $('#btnOpenExtendModal, .btnOpenExtendModal')
      .off('click.contract-add')
      .on('click.contract-add', function () {
        const companyId = $(this).data('company-id') || '';

        // hidden 세팅
        const $modal = $('#' + MODAL_ID);
        $modal.find('input[name="company_id"]').val(companyId);

        // (선택) 폼 초기화가 필요하면 여기서 처리
        // $form[0].reset();
        // const today = new Date().toISOString().slice(0,10);
        // $modal.find('input[name="contract_day"]').val(today);

        showModal(MODAL_ID);
      });

    // 2) 모달 폼 제출 → 등록
    $form.off('submit.contract-add').on('submit.contract-add', function (e) {
      e.preventDefault();

      const $submit = $form.find('button[type="submit"]');
      $submit.prop('disabled', true).data('txt', $submit.text()).text('저장 중...');
      clearErrors($form);

      const formData = new FormData(this); // CI4 csrf_field() 포함되어 있으면 자동 포함

      fetch('/contract/register', {
        method: 'POST',
        body: formData,
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
      })
      .then(res => res.json().catch(() => ({})).then(json => ({ ok: res.ok, status: res.status, json })))
      .then(({ ok, status, json }) => {
        if (!ok) throw new Error(json?.message || `요청 실패(${status})`);

        if (json.status === 'success') {
          hideModal(MODAL_ID);
          showModal(SUCCESS_MODAL_ID);
        } else {
          if (json.errors) {
            Object.keys(json.errors).forEach(k => showError($form, k, json.errors[k]));
          }
          (window.toastr?.error || alert)(json.message || '등록에 실패했습니다.');
        }
      })
      .catch(err => {
        console.error(err);
        (window.toastr?.error || alert)(err.message || '서버 오류가 발생했습니다.');
      })
      .finally(() => {
        $submit.prop('disabled', false).text($submit.data('txt') || '저장');
      });
    });

    // 3) 성공 모달 확인 → 새로고침
    $('#btnSuccessRegConfirm')
      .off('click.contract-add')
      .on('click.contract-add', function () {
        hideModal(SUCCESS_MODAL_ID);
        location.reload();
      });

    // (선택) 모달 표시 시 첫 입력 포커스
    $('#' + MODAL_ID).on('shown.bs.modal', function () {
      $(this).find('input,select,textarea').filter(':visible:first').trigger('focus');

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
  });
})(jQuery);
