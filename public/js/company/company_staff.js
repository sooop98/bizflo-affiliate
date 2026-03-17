document.addEventListener('DOMContentLoaded', function () {
  let managerIndex = 0;

  // 모달 열릴 때 1회만 설정
  $(document).on('shown.bs.modal', '#modalRegister', function () {
    const addBtn = document.querySelector('.add-manager');
    const managerArea = document.getElementById('managerArea');

    if (!addBtn || !managerArea) return;

    // ✅ 현재 존재하는 매니저 수 기준으로 인덱스 설정
    managerIndex = document.querySelectorAll('.manager-item').length;

    // 기존 이벤트 제거 후 재등록 (중복 방지)
    addBtn.replaceWith(addBtn.cloneNode(true));
    const newAddBtn = document.querySelector('.add-manager');

    newAddBtn.addEventListener('click', function () {
      const html = `
        <div class="manager-item mb-4 border-top pt-3">
          <div class="form-group row mb-2">
            <label class="col-sm-2 col-form-label tx-bold">담당자명</label>
            <div class="col-sm-10">
              <input type="text" name="costaff_name_${managerIndex}" class="form-control" placeholder="담당자명을 입력해주세요.">
            </div>
          </div>

          <div class="form-group row mb-2">
            <label class="col-sm-2 col-form-label tx-bold">이메일</label>
            <div class="col-sm-10">
              <input type="email" name="costaff_email_${managerIndex}" class="form-control" placeholder="이메일을 입력해주세요.">
            </div>
          </div>

          <div class="form-group row mb-2">
            <label class="col-sm-2 col-form-label tx-bold">휴대폰</label>
            <div class="col-sm-10 d-flex justify-content-between align-items-center">
              <input type="text" name="costaff_mobile_${managerIndex}" class="form-control" placeholder="휴대폰 번호를 입력해주세요.">
            </div>
          </div>

          <span class="tx-danger tx-13 remove-manager ms-3" role="button" style="cursor:pointer;">담당자 삭제</span>
        </div>
      `;
      managerArea.insertAdjacentHTML('beforeend', html);
      managerIndex++;
    });
  });

  // ✅ 삭제는 DOM 위임 방식으로 항상 바깥에서 처리
  document.addEventListener('click', function (e) {
    if (e.target.classList.contains('remove-manager')) {
      const item = e.target.closest('.manager-item');
      if (item) item.remove();
    }
  });
});
