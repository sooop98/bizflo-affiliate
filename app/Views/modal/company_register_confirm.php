<!-- 비상주 등록 취소 모달 (취소 버튼용) -->
<div class="modal fade" id="modalCancelConfirm" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content text-center">
            <div class="modal-header">
                <h6 class="tx-bold">Bizflo</h6>
            </div>
            <div class="modal-body">
                <p>지금까지 입력된 내용이 사라집니다.</p>
            </div>
            <div class="modal-footer justify-content-center">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">예</button>
                <button type="button" class="btn btn-primary" id="confirmCancel">아니오</button>
            </div>
        </div>
    </div>
</div>

<!-- 신규 등록 완료 모달 -->
<div class="modal fade" id="modalRegisterSuccess" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content text-center">
            <div class="modal-header">
                <h6 class="tx-bold">Bizflo</h6>
            </div>
            <div class="modal-body">
                <p>신규 업체 정보가 등록되었습니다.</p>
            </div>
            <div class="modal-footer justify-content-center">
                <button type="button" class="btn btn-primary" data-dismiss="modal">확인</button>
            </div>
        </div>
    </div>
</div>

<!-- 신규 등록 실패 모달 -->
 <div class="modal fade" id="modalRegisterFail" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document">
    <div class="modal-content text-center">
      <div class="modal-header bg-danger text-white">
        <h6 class="tx-bold mb-0">등록 실패</h6>
      </div>
      <div class="modal-body">
        <p id="registerFailMsg">등록에 실패했습니다.</p>
      </div>
      <div class="modal-footer justify-content-center">
        <button type="button" class="btn btn-danger" data-dismiss="modal">확인</button>
      </div>
    </div>
  </div>
</div>

<!-- 계약일 오류 모달 -->
<div class="modal fade" id="modalInvalidContractDate" tabindex="-1" role="dialog"
    aria-labelledby="contractDateModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content tx-center">
            <div class="modal-header">
                <h6 class="modal-title">Bizflo</h6>
            </div>
            <div class="modal-body">
                계약 만료일은 계약 시작일보다<br>이후 날짜여야 합니다.
            </div>
            <div class="modal-footer justify-content-center">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">확인</button>
            </div>
        </div>
    </div>
</div>