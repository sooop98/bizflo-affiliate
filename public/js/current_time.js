  function updateCurrentTime() {
    const now = new Date();

    const year = now.getFullYear();
    const month = now.getMonth() + 1;
    const date = now.getDate();

    let hours = now.getHours();
    const minutes = now.getMinutes();

    const isAM = hours < 12;
    const ampm = isAM ? '오전' : '오후';
    hours = hours % 12 || 12;

    const pad = (n) => n.toString().padStart(2, '0');

    const formatted = `${year}년 ${pad(month)}월 ${pad(date)}일, ${ampm} ${pad(hours)}시 ${pad(minutes)}분`;

    const el = document.getElementById('currentTime');
    if (el) el.textContent = formatted;
  }

  document.addEventListener('DOMContentLoaded', function () {
    updateCurrentTime();
    setInterval(updateCurrentTime, 10000); // 10초 간격으로 갱신 (분 단위면 충분)
  });