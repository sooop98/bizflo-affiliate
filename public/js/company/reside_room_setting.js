document.addEventListener('DOMContentLoaded', function () {
  const roomSetBtn = document.querySelector('.roomset');
  const btnSubmit = document.getElementById('btnSubmitRoom');
  const form = document.getElementById('roomSettingForm');
  const roomIdInput = document.getElementById('editRoomId');

  if (roomSetBtn) {
    roomSetBtn.addEventListener('click', function (e) {
      e.preventDefault();
      resetForm();
      loadRoomList();
      $('#roomSettingModal').modal('show');
    });
  }

  if (btnSubmit) {
    btnSubmit.addEventListener('click', function () {
      const formData = new FormData(form);
      const roomId = roomIdInput?.value || '';
      const roomNumber = formData.get('room_number')?.trim();
      const roomType = formData.get('room_type')?.trim();
      const roomCapacity = formData.get('room_capacity')?.trim();
      const roomArea = formData.get('room_area')?.trim();

      if (!roomNumber || !roomType || !roomCapacity) {
        alert('모든 항목을 입력해 주세요.');
        return;
      }

      const csrfInput = document.querySelector('input[name="csrf_bizflo_name"]');
      const csrfToken = csrfInput?.value;
      if (csrfInput) formData.append(csrfInput.name, csrfToken);

      const endpoint = roomId ? `/room/update/${roomId}` : '/room/create';

      fetch(endpoint, {
        method: 'POST',
        body: formData,
        credentials: 'same-origin',
        headers: {
          'X-Requested-With': 'XMLHttpRequest'
        }
      })
        .then(response => response.json())
        .then(data => {
          if (data.status === 'success') {
            //$('#roomSettingModal').modal('hide');
            form.reset();
            roomIdInput.value = '';
            btnSubmit.textContent = '룸 추가';

            const msgEl = document.getElementById('roomSuccessMessage');
            if (msgEl) {
              msgEl.textContent = `룸 [${roomNumber}] 가 ${roomId ? '수정' : '등록'}되었습니다.`;
            }

            $('#roomSuccessModal').modal('show');
            loadRoomList();
          } else {
            alert((roomId ? '수정' : '등록') + ' 실패: ' + JSON.stringify(data.message));
          }

          // ✅ CSRF 토큰 갱신
          if (data.token && csrfInput) csrfInput.value = data.token;
        })
        .catch(error => {
          console.error('룸 저장 오류:', error);
          alert('서버 오류가 발생했습니다.');
        });
    });
  }

  function loadRoomList() {
    fetch('/room/list')
      .then(res => res.json())
      .then(data => {
        const listEl = document.getElementById('roomListContainer');
        if (!listEl) return;

        if (data.status !== 'success' || !data.data.length) {
          listEl.innerHTML = '<p class="tx-gray-600">등록된 룸이 없습니다.</p>';
          return;
        }

        const html = data.data.map(room => {
          const statusBadge = room.room_status === 'F'
            ? '<span class="badge badge-primary roombadge inroom">입주 중</span>'
            : '<span class="badge badge-secondary roombadge emptyroom">공실</span>';
            const areaHtml = room.room_area
            ?`<span class="tx-12 tx-gray-600 ml-2">(${room.room_area})</span>`
            : '';

          return `
            <div class="d-flex justify-content-between align-items-center border-bottom py-2">
              <div>
                <strong>${room.room_number}</strong> - ${room.room_type} ${areaHtml} ${statusBadge}
              </div>
              <div>
                <a href="#" class="text-primary mr-2 edit-room"
                   data-id="${room.id}"
                   data-number="${room.room_number}"
                   data-type="${room.room_type}"
                   data-area="${room.room_area ?? ''}"
                   data-capacity="${room.room_capacity}">수정</a>
                <a href="#" class="text-danger delete-room" data-id="${room.id}">삭제</a>
              </div>
            </div>
          `;
        }).join('');

        listEl.innerHTML = html;

        bindEditEvents();
        bindDeleteEvents();
      });
  }

  function bindEditEvents() {
    document.querySelectorAll('.edit-room').forEach(btn => {
      btn.addEventListener('click', function (e) {
        e.preventDefault();

        resetForm();

        form.room_number.value = this.dataset.number;
        form.room_type.value = this.dataset.type;
        form.room_capacity.value = this.dataset.capacity;
        if (form.room_area) form.room_area.value = this.dataset.area || '';
        roomIdInput.value = this.dataset.id;
        btnSubmit.textContent = '룸 정보 저장';

        if (!$('#roomSettingModal').hasClass('show')) {
          $('#roomSettingModal').modal('show');
        }
      });
    });
  }

  function bindDeleteEvents() {
    document.querySelectorAll('.delete-room').forEach(btn => {
      btn.addEventListener('click', function (e) {
        e.preventDefault();

        const roomId = this.dataset.id;
        const roomNumber = this.closest('.d-flex').querySelector('strong')?.textContent;
        const roomStatus = this.closest('.d-flex').querySelector('.roombadge')?.classList.contains('inroom') ? 'F' : 'E';

        if (!roomId) return;

        if (roomStatus === 'F') {
          const msg = document.getElementById('roomDeleteBlockedMessage');
          if (msg) msg.textContent = `입주 중인 룸(${roomNumber})은 삭제할 수 없습니다.\n먼저 업체를 퇴실 처리해주세요.`;
          $('#modalRoomDeleteBlocked').modal('show');
          return;
        }

        const csrfInput = document.querySelector('input[name="csrf_bizflo_name"]');
        const csrfToken = csrfInput?.value;

        fetch(`/room/delete/${roomId}`, {
          method: 'POST',
          credentials: 'same-origin',
          headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': csrfToken
          },
          body: JSON.stringify({})
        })
          .then(res => res.json())
          .then(data => {
            if (data.status === 'success') {
              loadRoomList();
              const msg = document.getElementById('roomDeleteSuccessMessage');
              if (msg) msg.textContent = `룸 ${roomNumber}가 삭제되었습니다.`;
              $('#modalRoomDeleteSuccess').modal('show');
            } else {
              alert('삭제 실패: ' + data.message);
            }

            // ✅ CSRF 토큰 갱신
            if (data.token && csrfInput) csrfInput.value = data.token;
          })
          .catch(err => {
            console.error('삭제 오류:', err);
            alert('서버 오류가 발생했습니다.');
          });
      });
    });
  }

  function resetForm() {
    form.reset();
    roomIdInput.value = '';
    btnSubmit.textContent = '룸 추가';
  }

  $('#roomSettingModal').on('hidden.bs.modal', function () {
    resetForm();
  });
});
