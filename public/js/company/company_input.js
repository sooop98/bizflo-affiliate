document.addEventListener('DOMContentLoaded', function () {
  const btn = document.getElementById('btnOpenRegisterModal');
  const container = document.getElementById('modalContainer');
  if (!btn || !container) return;

  const modalUrl = btn.dataset.url;
  if (!modalUrl) return;

  btn.addEventListener('click', function () {
    fetch(modalUrl)
      .then(res => res.text())
      .then(html => {
        container.innerHTML = html;
        $('#modalRegister').modal('show');
      })
      .catch(err => console.error('모달 로딩 실패:', err));
  });

  // ✅ 모달 중첩 시 스크롤 복원
  $(document).on('hidden.bs.modal', function () {
    if ($('.modal.show').length > 0) {
      $('body').addClass('modal-open');
    }
  });
});
