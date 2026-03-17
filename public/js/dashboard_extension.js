document.addEventListener('DOMContentLoaded', function () {
  const extendMonths = localStorage.getItem('extension_extend_months') || '1';

  fetch(`/dashboard/extend-count?extend_months=${extendMonths}`)
    .then(res => res.json())
    .then(data => {
      document.querySelector('#extendInCount').innerText = data.in || 0;
      document.querySelector('#extendOutCount').innerText = data.out || 0;
    })
    .catch(() => {
      document.querySelector('#extendInCount').innerText = '0';
      document.querySelector('#extendOutCount').innerText = '0';
    });
});
