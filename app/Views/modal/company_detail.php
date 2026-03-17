<!-- 저장 성공 모달 -->
<div class="modal fade" id="saveSuccessModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content bd-0">
            <div class="modal-header">
                <h6 class="tx-14 tx-bold">Bizflo</h6>
            </div>
            <div class="modal-body tx-center">
                <p>업체 정보가 저장되었습니다.</p>
                <button type="button" class="btn btn-primary" data-dismiss="modal">확인</button>
            </div>
        </div>
    </div>
</div>

<!-- 저장 실패 모달 -->
<div class="modal fade" id="saveFailModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content bd-0">
            <div class="modal-header">
                <h6 class="tx-14 tx-bold">Bizflo</h6>
            </div>
            <div class="modal-body tx-center">
                <p>입력되지 않은 필수 항목이 있거나 유효하지 않은 값이 있습니다. 다시 확인해주세요.</p>
                <button type="button" class="btn btn-primary" data-dismiss="modal">확인</button>
            </div>
        </div>
    </div>
</div>

<!-- 계약서 등록 유효성 오류 모달 -->
<div class="modal fade" id="modalValidationError" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-sm" role="document">
        <div class="modal-content bd-0 tx-14">
            <div class="modal-header pd-x-20">
                <h6 class="tx-14 tx-bold">Bizflo</h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="닫기">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body pd-20">
                <p class="mg-b-5">입력되지 않은 필수 항목이 있거나 유효하지 않은 값이 있습니다. 다시 확인해주세요.</p>
            </div>
            <div class="modal-footer justify-content-center">
                <button type="button" class="btn btn-primary tx-13" data-dismiss="modal">확인</button>
            </div>
        </div>
    </div>
</div>

<!-- 계약 추가 등록 성공 모달 -->
<div class="modal fade" id="modalSuccessRegisterContract" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-sm" role="document">
        <div class="modal-content bd-0 tx-14">
            <div class="modal-header pd-x-20">
                <h6 class="tx-14 tx-bold">Bizflo</h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="닫기">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body pd-20">
                <p class="mg-b-5">계약 정보가 등록되었습니다.</p>
            </div>
            <div class="modal-footer justify-content-center">
                <button type="button" class="btn btn-primary tx-13" id="btnSuccessRegConfirm">확인</button>
            </div>
        </div>
    </div>
</div>

    <!-- 미수 선택 모달 -->
    <div class="modal fade" id="modalToUnpaid" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-sm modal-dialog-centered">
            <div class="modal-content">
            <div class="modal-header"><h6 class="modal-title">확인</h6></div>
            <div class="modal-body">
                계약 상태를 <b>'미수'</b>로 변경 시 업체 정보가<br>
                '미수 업체 관리' 메뉴로 이동합니다.
            </div>
            <div class="modal-footer">
                <!--<button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal" id="btnUnpaidCancel">취소</button>-->
                <button type="button" class="btn btn-primary btn-sm" id="btnUnpaidOk">확인</button>
            </div>
            </div>
        </div>
    </div>

    <!-- 종료 선택 모달 -->
    <div class="modal fade" id="modalToEnded" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-sm modal-dialog-centered">
            <div class="modal-content">
            <div class="modal-header"><h6 class="modal-title">확인</h6></div>
            <div class="modal-body">
                계약 상태를 <b>'종료'</b>로 변경 시 업체 정보가<br>
                '종료 업체 관리' 메뉴로 이동합니다.
            </div>
            <div class="modal-footer">
                <!--<button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal" id="btnEndedCancel">취소</button>-->
                <button type="button" class="btn btn-primary btn-sm" id="btnEndedOk">확인</button>
            </div>
            </div>
        </div>
    </div>