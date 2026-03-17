document.addEventListener('DOMContentLoaded', function () {
  // 저장 결과 모달
  const result = document.querySelector('.br-pagebody')?.dataset.saveResult;
  if (result === 'success') { $('#saveSuccessModal').modal('show'); }
  else if (result === 'fail') { $('#saveErrorModal').modal('show'); }

  // 버튼 및 모드 요소
  const btnEdit   = document.getElementById('btnEditCompany');
  const btnSave   = document.getElementById('btnSaveCompany');
  const btnCancel = document.getElementById('btnCancelEdit');

  const viewModes = document.querySelectorAll('.view-mode');
  const editModes = document.querySelectorAll('.edit-mode');

  // 계약 상태 필터 (편집 중 비활성화)
  const contractFilterWrap   = document.getElementById('contractSection');
  const contractFilterSelect = document.getElementById('contract_status');
  const contractFilterBtn    = document.getElementById('btnContractFilter');

  // 편집/보기 전환 공통 함수
  function setEditingUI(isEditing) {
    viewModes.forEach(el => el.classList.toggle('d-none', isEditing));
    editModes.forEach(el => el.classList.toggle('d-none', !isEditing));

    btnEdit?.classList.toggle('d-none', isEditing);
    btnSave?.classList.toggle('d-none', !isEditing);
    btnCancel?.classList.toggle('d-none', !isEditing);

    // 계약 필터 잠금(선택)
    if (contractFilterWrap) {
      if (contractFilterSelect) contractFilterSelect.disabled = isEditing;
      if (contractFilterBtn)    contractFilterBtn.disabled    = isEditing;
    }
  }

  // 편집 시작/취소
  btnEdit?.addEventListener('click', () => setEditingUI(true));
  btnCancel?.addEventListener('click', () => setEditingUI(false));

  // 저장: 제출 전 숫자 정규화(콤마 제거)
  btnSave?.addEventListener('click', function () {
    const form = document.getElementById('formUpdateCompany');
    if (!form) { alert('폼을 찾을 수 없습니다.'); return; }

    // data-money 달린 입력값에서 콤마/문자 제거
    form.querySelectorAll('input[data-money]').forEach(inp => {
      inp.value = (inp.value || '').replace(/[^\d.-]/g, '');
    });

    // 혹시 비활성화된 입력이 있으면 제출 전에 잠시 활성화
    const disabled = form.querySelectorAll(':disabled');
    disabled.forEach(el => el.dataset._disabled = '1');
    disabled.forEach(el => el.disabled = false);

    form.submit();
  });

  // 수정 시 계약금 자동 변환
  document.addEventListener('input', function (e) {
    if (e.target.classList.contains('money-input')) {
      let value = e.target.value.replace(/[^0-9]/g, '');
      if (value) {
        value = parseInt(value, 10).toLocaleString('ko-KR');
      }
      e.target.value = value;
    }
  });

  // ────────────────────────────────────────────────────────────────
  // 계약 ID 클릭 시 수정 모달 열기
  document.querySelectorAll('.open-edit-contract').forEach(el => {
    el.addEventListener('click', function (e) {
      e.preventDefault();
      const contractId = this.dataset.contractId;
      // 필요 시 contractId로 내용 로딩
      $('#modalEditContract').modal('show');
    });
  });

  // 계약서 다운로드
  document.querySelectorAll('.btn-contract-download').forEach(btn => {
    btn.addEventListener('click', function () {
      const file = this.dataset.file;
      if (file) window.open(file, '_blank');
      else alert('첨부된 계약서가 없습니다.');
    });
  });

  // ────────────────────────────────────────────────────────────────
  // 담당자 추가/삭제
  let managerIndex = document.querySelectorAll('#managerArea .manager-item').length;

  document.querySelectorAll('.add-manager').forEach(addBtn => {
    addBtn.addEventListener('click', function () {
      const managerArea = this.closest('.card').querySelector('#managerArea');
      if (!managerArea) return;

      const item = document.createElement('div');
      item.classList.add('manager-item', 'mb-4');
      item.innerHTML = `
        <div class="form-group row mb-2">
          <label class="col-sm-3 col-form-label tx-bold">담당자명</label>
          <div class="col-sm-9">
            <input type="text" name="costaff_name_${managerIndex}" class="form-control" placeholder="담당자명을 입력해주세요.">
          </div>
        </div>
        <div class="form-group row mb-2">
          <label class="col-sm-3 col-form-label tx-bold">이메일</label>
          <div class="col-sm-9">
            <input type="email" name="costaff_email_${managerIndex}" class="form-control" placeholder="이메일을 입력해주세요.">
          </div>
        </div>
        <div class="form-group row mb-2">
          <label class="col-sm-3 col-form-label tx-bold">휴대폰</label>
          <div class="col-sm-9">
            <input type="text" name="costaff_mobile_${managerIndex}" class="form-control" placeholder="휴대폰 번호를 입력해주세요.">
          </div>
        </div>
        <span class="tx-danger tx-13 remove-manager ms-3 mancursor" role="button">담당자 삭제</span>
      `;
      managerArea.appendChild(item);
      managerIndex++;
    });
  });

  document.addEventListener('click', function (e) {
    if (e.target.classList.contains('remove-manager')) {
      const targetItem = e.target.closest('.manager-item');
      if (targetItem) targetItem.remove();
    }
  });

  // ────────────────────────────────────────────────────────────────
  // 상단 상태 셀렉트가 '연장(3)'일 때 연장 모달
  const contractTypeSelect = document.querySelector('select[name="contract_type"]');
  if (contractTypeSelect) {
    contractTypeSelect.addEventListener('change', function () {
      if (this.value === '3') {
        $('#modalContractExtendReside').modal('show');
      }
    });
  }

  // ────────────────────────────────────────────────────────────────
  // 금액 입력 포맷팅(편집 모드에서만): data-money 가진 input에 한해 표시용 콤마 처리
  // 입력 중엔 숫자만 유지, 포커스 아웃 시 콤마 표시
  function formatNumber(n) {
    if (n === '' || n === null || n === undefined) return '';
    const num = String(n).replace(/[^\d.-]/g, '');
    if (num === '' || isNaN(Number(num))) return '';
    return Number(num).toLocaleString();
  }

  // 위임: edit-mode가 표시될 때 동작
  document.body.addEventListener('input', function (e) {
    const el = e.target;
    if (el.matches('input[data-money]')) {
      // 입력 중엔 숫자/.- 외 제거
      el.value = el.value.replace(/[^\d.-]/g, '');
    }
  });

  document.body.addEventListener('blur', function (e) {
    const el = e.target;
    if (el.matches('input[data-money]')) {
      // 표시용 콤마
      el.value = formatNumber(el.value);
    }
  }, true);

 let pendingSelect = null;
  let prevValue = null;

  // 포커스 시 현재값 저장
  document.body.addEventListener('focusin', function (e) {
    if (e.target.matches('.contract-type-select')) {
      prevValue = e.target.value;
    }
  });

  // 변경 시 모달 표시
  document.body.addEventListener('change', function (e) {
    if (!e.target.matches('.contract-type-select')) return;

    const isLast = e.target.dataset.last === '1';
    const val = e.target.value;
    if (!isLast) return;

    pendingSelect = e.target;
    if (val === '6') {
      $('#modalToUnpaid').modal('show');
    } else if (val === '5') {
      $('#modalToEnded').modal('show');
    }
  });

  // 모달 버튼
  $('#btnUnpaidCancel').on('click', function () {
    if (pendingSelect) pendingSelect.value = prevValue;
    pendingSelect = null;
  });
  $('#btnUnpaidOk').on('click', function () {
    $('#nextManage').val('unpaid');
    $('#modalToUnpaid').modal('hide');
  });

  $('#btnEndedCancel').on('click', function () {
    if (pendingSelect) pendingSelect.value = prevValue;
    pendingSelect = null;
  });
  $('#btnEndedOk').on('click', function () {
    $('#nextManage').val('ended');
    $('#modalToEnded').modal('hide');
  });
});
