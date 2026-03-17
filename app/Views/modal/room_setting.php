<div class="modal fade" id="roomSettingModal" tabindex="-1" role="dialog" aria-labelledby="roomSettingModalLabel" aria-hidden="true">

  <div class="modal-dialog roomodal" role="document">
    <div class="modal-content">

      <div class="modal-header">
        <h6 class="modal-title tx-bold" id="roomSettingModalLabel">룸 세팅</h6>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>

      <div class="modal-body">
        <p class="tx-gray-600 mg-b-20">새로운 룸 정보를 설정하거나 기존 룸을 수정/삭제할 수 있습니다.</p>

        <form id="roomSettingForm">
        <?= csrf_field() ?>
        <input type="hidden" name="room_id" id="editRoomId">
          <div class="form-group">
            <label>룸 번호</label>
            <input type="text" name="room_number" class="form-control" placeholder="예: 101호" required>
          </div>
          <div class="form-group">
            <label>룸 타입</label>
            <input type="text" name="room_type" class="form-control" placeholder="예: 내측(1인), 창측(2인)" required>
          </div>
          <div class="form-group">
            <label>수용 인원</label>
            <input type="number" name="room_capacity" class="form-control" placeholder="예: 1" required>
          </div>

          <div class="form-group">
            <label>임대 면적</label>
            <input type="text" name="room_area" class="form-control" placeholder="예: 3 ㎡" required>
          </div>
        </form>

        <div class="room-list mt-4">
            <h6 class="tx-bold">등록된 룸 목록</h6>
            <div id="roomListContainer" class="roomListContainer">
                
            </div>
        </div>
      </div>

      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">취소</button>
        <button type="button" class="btn btn-primary" id="btnSubmitRoom" data-mode="create">룸 추가</button>
      </div>


    </div>
  </div>
</div>
