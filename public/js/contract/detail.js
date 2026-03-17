document.addEventListener('DOMContentLoaded', function () {
  const contractForm = document.getElementById('formEditContract');

  // ✅ 0. 계약 ID 클릭 → 계약 정보 조회 & 모달 오픈
  $(document).on('click', '.open-edit-contract', function (e) {
    e.preventDefault();
    const contractId = $(this).data('contract-id');

    $.ajax({
      url: `/contract/get/${contractId}`,
      type: 'GET',
      dataType: 'json',
      success: function (res) {
        if (res.status === 'success') {
          const c = res.data;

          const $form = $('#formEditContract');
          $form.attr('data-contract-id', c.contract_id);
          $form.attr('data-company-id', c.company_id);

          $form.find('#contractCompanyName').text(c.company_name);
          $form.find('#contractInfoText').text(`(${c.contract_id})`);
          $form.find('[name="contract_type"]').val(c.contract_type);
          $form.find('[name="contract_day"]').val(c.contract_day);
          $form.find('[name="start_contract"]').val(c.start_contract);
          $form.find('[name="end_contract"]').val(c.end_contract);
          $form.find('[name="contract_month"]').val(c.contract_month);
          $form.find('[name="contract_money"]').val(Number(c.contract_money).toLocaleString());
          $form.find('[name="payment_method"]').val(c.payment_method);
          $form.find('[name="payment_day"]').val(c.payment_day);
          $form.find('[name="payment_receipt"]').val(c.payment_receipt);
          $form.find('[name="document_type"]').val(c.document_type);
          $form.find('[name="sales_type"]').val(c.sales_type);
          $form.find('[name="coalition_company"]').val(c.coalition_company);
          $form.find('[name="intro_money"]').val(Number(c.intro_money).toLocaleString());

          $('#modalEditContract').modal('show');
        } else {
          alert('계약 정보를 불러올 수 없습니다.');
        }
      },
      error: function () {
        alert('계약 정보 요청 실패');
      }
    });
  });

  // 1. 계약 수정 모달 → 취소 클릭 시 확인 모달
  document.querySelector('#modalEditContract .btn-secondary')?.addEventListener('click', function () {
    $('#modalConfirmCancel').modal('show');
  });

  // 2. 취소 확인 → 수정 모달 닫기
  document.getElementById('btnCancelConfirm')?.addEventListener('click', function () {
    $('#modalConfirmCancel').modal('hide');
    $('#modalEditContract').modal('hide');
  });

  document.getElementById('btnCancelDismiss')?.addEventListener('click', function () {
  $('#modalConfirmCancel').modal('hide');
  $('#modalEditContract').modal('show');
  });
  
  // 3. 정보 수정 클릭 → 필수값 검증 + Ajax
  document.getElementById('btnContractUpdate')?.addEventListener('click', function (e) {
    e.preventDefault();

    const requiredFields = contractForm.querySelectorAll('[required]');
    let valid = true;

    requiredFields.forEach(field => {
      if (!field.value || field.value.trim() === '') {
        valid = false;
      }
    });

    if (!valid) {
      $('#modalValidationError').modal('show');
      return;
    }

    const contractId = contractForm.dataset.contractId;
    const formData = new FormData(contractForm);

    fetch(`/contract/update/${contractId}`, {
      method: 'POST',
      body: formData,
    })
      .then(res => {
        const contentType = res.headers.get("content-type");
        if (contentType && contentType.includes("application/json")) {
          return res.json();
        } else {
          throw new Error("JSON 응답이 아님");
        }
      })
      .then(data => {
        if (data.success) {
          $('#modalEditContract').modal('hide');
          $('#modalUpdateSuccess').modal('show');
        } else {
          $('#modalValidationError').modal('show');
        }
      })
      .catch(error => {
        console.error("Ajax 오류:", error);
        $('#modalValidationError').modal('show');
      });
  });

  // 4. 수정 성공 후 → 상세 페이지 이동
  document.getElementById('btnSuccessConfirm')?.addEventListener('click', function () {
    const companyId = contractForm?.dataset.companyId;
    if (companyId) {
      window.location.href = `/company/detail/${companyId}`;
    } else {
      window.location.href = '/company/virtual';
    }
  });

  document.getElementById('btnExtendContract')?.addEventListener('click', function (e) {
    e.preventDefault();

    const $m  = $('#modalReContract');
    const cid = this.dataset.companyId; // 버튼에 data-company-id 있어야 함

    // 폼 초기화
    const f = document.getElementById('formReContract');
    if (f) f.reset();

    // 회사ID/계약타입(연장=3) 주입
    if (cid) $m.find('input[name="company_id"]').val(cid);
    $m.find('input[name="contract_type"]').val('3');

    // 모달 표시
    $m.modal({ backdrop: 'static' }).modal('show');
  });

  // 7. 계약서 다운로드 버튼 → 파일 유무 확인
  const downloadButtons = document.querySelectorAll('.btn-contract-download');
  downloadButtons.forEach(btn => {
    btn.addEventListener('click', function () {
      const fileUrl = this.dataset.file;

      if (!fileUrl) {
        $('#modalNoContractFile').modal('show');
      } else {
        window.open(fileUrl, '_blank');
      }
    });
  });
});
