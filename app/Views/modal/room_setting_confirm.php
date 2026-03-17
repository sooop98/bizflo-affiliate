<!-- 룸 등록 성공 모달 -->
<div class="modal fade" id="roomSuccessModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-sm modal-dialog-centered" role="document">
        <div class="modal-content roommo">
            <div class="modal-body text-center pd-20">
                <p id="roomSuccessMessage" class="mb-3">룸이 등록되었습니다.</p>
                <button type="button" class="btn btn-primary btn-sm px-4" data-dismiss="modal">확인</button>
            </div>
        </div>
    </div>
</div>

<!-- 룸 삭제 성공 모달 -->
<div class="modal fade" id="modalRoomDeleteSuccess" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-sm" role="document">
        <div class="modal-content bd-0 tx-14 roommo">
            <div class="modal-body pd-20">
                <p class="mg-b-5" id="roomDeleteSuccessMessage">룸이 삭제되었습니다.</p>
            </div>
            <div class="modal-footer justify-content-center">
                <button type="button" class="btn btn-primary" data-dismiss="modal">확인</button>
            </div>
        </div>
    </div>
</div>

<!--  입주 중일 경우 삭제 제한 모달 -->
<div class="modal fade" id="modalRoomDeleteBlocked" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-sm" role="document">
        <div class="modal-content bd-0 tx-14">
            <div class="modal-body pd-20">
                <p class="mg-b-5" id="roomDeleteBlockedMessage">입주 중인 룸은 삭제할 수 없습니다.</p>
            </div>
            <div class="modal-footer justify-content-center">
                <button type="button" class="btn btn-primary" data-dismiss="modal">확인</button>
            </div>
        </div>
    </div>
</div>