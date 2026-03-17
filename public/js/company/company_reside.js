document.addEventListener('DOMContentLoaded', function () {
  const btnOpen = document.getElementById('btnOpenResideModal');
  const container = document.getElementById('modalContainer');

  if (btnOpen && container) {
    btnOpen.addEventListener('click', function () {
      const url = btnOpen.dataset.url;

      fetch(url)
        .then(res => {
          if (!res.ok) throw new Error('네트워크 응답 오류');
          return res.text();
        })
        .then(html => {
          container.innerHTML = html;
          $('#modalRegisterReside').modal('show');  // ← 모달 ID 정확히 확인 필요
        })
        .catch(err => {
          console.error('모달 로드 실패:', err);
          alert('모달을 불러오지 못했습니다.');
        });
    });
  }
});
