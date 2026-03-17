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

            // 타이핑 중 6자리 연도 등 과입력 들어오면 잘라서 YYYY-MM-DD로 맞춤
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
            const digits = raw.replace(/\D/g, '').slice(0, 8); // YYYYMMDD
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

    // 🔹 등록 성공 flash 메시지 확인 후 성공 모달 띄우기
    const body = document.querySelector('body');
    //console.log('body dataset:', body?.dataset);
    if (body && body.dataset.registerSuccess === "1") {
        const successModal = document.getElementById('modalRegisterSuccess');
        if (successModal) {
            $('#modalRegisterSuccess').modal('show');
        }
    }

    // 🔹 모달 열린 후 초기화 작업
    $(document).on('shown.bs.modal', '#modalRegisterReside', function () {
        // ✅ "기타 정보" 섹션 기본적으로 접기
        const employeeSection = document.querySelector('#section-employee');
        const employeeToggleIcon = document.querySelector('[data-target="#section-employee"] .toggle-icon');
        if (employeeSection && employeeToggleIcon) {
            employeeSection.classList.add('collapsed');
            employeeToggleIcon.classList.remove('fa-angle-up');
            employeeToggleIcon.classList.add('fa-angle-down');
        }

        setupDateInputs(this);

        // 결제 금액, 수수료 자동 변환
        ['contract_money', 'intro_money' ,'security_deposit', 'maintenance_fee'].forEach(function (id) {
        const input = document.getElementById(id);
        if (!input) return;

            input.addEventListener('input', function (e) {
                let value = e.target.value.replace(/[^0-9]/g, '');
                if (value) {
                value = parseInt(value, 10).toLocaleString('ko-KR');
                }
                e.target.value = value;
            });
        });

        // ✅ 사업자등록번호 자동 하이픈
        const bizInput = document.getElementById('company_businessnum');
        if (bizInput) {
            bizInput.addEventListener('input', function () {
                let value = this.value.replace(/\D/g, '');
                if (value.length > 10) value = value.slice(0, 10);
                let formatted = '';
                if (value.length <= 3) {
                    formatted = value;
                } else if (value.length <= 5) {
                    formatted = `${value.slice(0, 3)}-${value.slice(3)}`;
                } else {
                    formatted = `${value.slice(0, 3)}-${value.slice(3, 5)}-${value.slice(5)}`;
                }
                this.value = formatted;
            });
        }

        // ✅ 법인등록번호 자동 하이픈
        const corpInput = document.getElementById('corporation_number');
        if (corpInput) {
            corpInput.addEventListener('input', function () {
                let value = this.value.replace(/\D/g, '');
                if (value.length > 13) value = value.slice(0, 13);
                let formatted = '';
                if (value.length <= 6) {
                    formatted = value;
                } else {
                    formatted = `${value.slice(0, 6)}-${value.slice(6)}`;
                }
                this.value = formatted;
            });
        }

        // ✅ 섹션 토글 바인딩
        document.querySelectorAll('.section-toggle').forEach(header => {
            header.addEventListener('click', function () {
                const target = document.querySelector(this.dataset.target);
                const icon = this.querySelector('.toggle-icon');
                if (!target || !icon) return;

                if (target.classList.contains('collapsed')) {
                    target.classList.remove('collapsed');
                    icon.classList.remove('fa-angle-down');
                    icon.classList.add('fa-angle-up');
                } else {
                    target.classList.add('collapsed');
                    icon.classList.remove('fa-angle-up');
                    icon.classList.add('fa-angle-down');
                }
            });
        });

        // ✅ 계약일 계산 함수 실행
        if (typeof initContractDateEvents === 'function') {
            initContractDateEvents();
        }

        // ✅ "취소" 버튼 클릭 시 확인 모달 표시
        const cancelBtn = document.getElementById('btnCancel');
        if (cancelBtn) {
            cancelBtn.addEventListener('click', function () {
                $('#modalCancelConfirm').modal('show');
            });
        }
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

    // ✅ "아니오" 클릭 시 등록 모달 다시 열기
    const btnCancelNo = document.getElementById('confirmCancel'); // "아니오" 버튼 ID
    if (btnCancelNo) {
        btnCancelNo.addEventListener('click', function () {
            $('#modalCancelConfirm').modal('hide');
            setTimeout(() => {
                $('#modalRegisterReside').modal('show');
            }, 300); // 모달 전환 자연스럽게
        });
    }
});

document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.open-memo-cell').forEach(cell => {
        cell.addEventListener('click', function () {
            const id = this.dataset.id;

            fetch(`/company/getMemoModal?id=${encodeURIComponent(id)}`)
                .then(res => res.text())
                .then(html => {
                    const container = document.getElementById('modalContainer');
                    container.innerHTML = html;

                    const memoModal = document.getElementById('memoModal');
                    if (!memoModal) return;

                    memoModal.classList.add('show');

                    // 🔸 모달 닫기 함수 정의
                    function closeModal() {
                        memoModal.classList.remove('show');
                        container.innerHTML = '';
                    }

                    // 🔹 취소 버튼 바인딩
                    const CancelBtn = memoModal.querySelector('#cancelMemoBtn');
                    if (CancelBtn) {
                        CancelBtn.addEventListener('click', closeModal);
                    }

                    // 🔹 메모 폼 바인딩
                    const MemoForm = memoModal.querySelector('#memoForm');
                    if (MemoForm) {
                        MemoForm.addEventListener('submit', function (e) {
                            e.preventDefault();

                            const memo = MemoForm.querySelector('#memoText')?.value;
                            const companyId = MemoForm.querySelector('#memoCompanyId')?.value;
                            const csrfInput = document.querySelector('input[name^="csrf_"]');

                            fetch('/company/updateMemo', {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/x-www-form-urlencoded',
                                    'X-CSRF-TOKEN': csrfInput.value,
                                },
                                body: `id=${encodeURIComponent(companyId)}&memo=${encodeURIComponent(memo)}`
                            })
                                .then(res => res.json())
                                .then(data => {
                                    if (data.success) {
                                        alert('메모가 저장되었습니다.');

                                        const targetCell = document.querySelector(`.open-memo-cell[data-id="${companyId}"]`);
                                        if (targetCell) {
                                            let displayText = memo.length > 20 ? memo.substring(0, 20) + '...' : memo;
                                            targetCell.textContent = displayText;
                                        }

                                        closeModal();
                                    } else {
                                        alert('저장 실패');
                                    }
                                })
                                .catch(() => alert('서버 오류가 발생했습니다.'));
                        });
                    } else {
                        console.warn('memoForm 요소를 찾을 수 없습니다.');
                    }
                });
        });
    });
});