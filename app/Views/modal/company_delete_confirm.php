<!-- 삭제 버튼 클릭 시 -->
<div class="modal fade" id="softDeleteConfirm" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
      <div class="modal-header py-2">
        <h6 class="modal-title">확인</h6>
        <button type="button" class="close" data-dismiss="modal" aria-label="닫기">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body" id="softDeleteMsg">
        업체목록에서 업체정보가 삭제됩니다. 삭제하시겠습니까?
      </div>
      <div class="modal-footer py-2">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">취소</button>
        <button type="button" class="btn btn-danger" id="softDeleteOk">확인</button>
      </div>
    </div>
  </div>
</div>


<!-- 삭제 완료 모달 -->
<div class="modal fade" id="modalDeleteSuccess" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content text-center">
      <div class="modal-header">
        <h6 class="tx-bold">Bizflo</h6>
        <button type="button" class="close" data-dismiss="modal" aria-label="닫기">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <p>업체 정보가 삭제 처리되었습니다.</p>
      </div>
      <div class="modal-footer justify-content-center">
        <button type="button" class="btn btn-primary" data-dismiss="modal">확인</button>
      </div>
    </div>
  </div>
</div>

<!-- 계약 선택 삭제 확인 모달 -->
<div class="modal fade" id="modalContractDeleteConfirm" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-sm modal-dialog-centered" role="document">
    <div class="modal-content">
      <div class="modal-header pd-y-10 pd-x-15">
        <h6 class="modal-title">선택 삭제</h6>
        <button type="button" class="close" data-dismiss="modal" aria-label="닫기">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body pd-20">
        <p class="mb-2">선택한 계약을 삭제하시겠습니까?</p>
        <p class="mb-0 tx-danger">삭제한 계약은 복구할 수 없습니다.</p>
        <p class="mt-2 tx-gray-600" id="contractDeleteSelectedCount" style="display:none;"></p>
      </div>
      <div class="modal-footer pd-10">
        <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">취소</button>
        <button type="button" class="btn btn-danger btn-sm" id="btnConfirmContractDelete">확인</button>
      </div>
    </div>
  </div>
</div>

<!-- 계약 선택 삭제 완료 모달 -->
<div class="modal fade" id="resultModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-sm modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header pd-y-10 pd-x-15">
        <h6 class="modal-title">알림</h6>
        <button type="button" class="close" data-dismiss="modal" aria-label="닫기">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body pd-20">
        <p class="mb-0" id="resultModalMsg"></p>
      </div>
      <div class="modal-footer pd-10">
        <button type="button" class="btn btn-primary btn-sm" data-dismiss="modal">확인</button>
      </div>
    </div>
  </div>
</div>