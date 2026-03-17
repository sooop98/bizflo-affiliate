(function () {
  function ready(fn){ document.readyState !== 'loading' ? fn() : document.addEventListener('DOMContentLoaded', fn); }

  ready(function () {
    var form = document.getElementById('formSoftDelete');   // 삭제 submit 대상(메인 폼 밖)
    var btn  = document.getElementById('btnSoftDelete');    // "업체정보 삭제" 버튼
    var hasModal = (typeof window.jQuery !== 'undefined') && jQuery.fn && jQuery.fn.modal;

    /* ---------------------------
     * A) 삭제 확인 플로우 (모달 또는 confirm 폴백)
     * --------------------------- */
    if (btn) {
      if (!hasModal) {
        btn.addEventListener('click', function (e) {
          e.preventDefault();
          if (!confirm('업체목록에서 업체정보가 삭제됩니다. 삭제하시겠습니까?')) return;
          if (!confirm('삭제된 기록은 복구 할 수 없습니다.\n확인을 누르시면 즉시 삭제됩니다.')) return;
          if (!form) { alert('삭제 요청 준비 중 오류가 발생했습니다.'); return; }
          form.submit();
        });
      } else {
        var $modal = $('#softDeleteConfirm');
        var $msg   = $('#softDeleteMsg');
        var $ok    = $('#softDeleteOk');
        var step   = 1;

        var msg1 = '업체목록에서 업체정보가 삭제됩니다. 삭제하시겠습니까?';
        var msg2 = '삭제된 기록은 복구 할 수 없습니다.<br>확인을 누르시면 즉시 삭제됩니다.';

        // 버튼 클릭 시 모달 1단계로 초기화
        $('#btnSoftDelete').on('click', function () {
          step = 1;
          $msg.text(msg1);
          $ok.prop('disabled', false).text('확인');
        });

        // 확인 버튼: 1단계 → 2단계 → 제출
        $(document).on('click', '#softDeleteOk', function () {
          if (step === 1) {
            step = 2;
            $msg.html(msg2);
            return;
          }
          if (!form) { alert('삭제 요청 준비 중 오류가 발생했습니다.'); return; }
          $ok.prop('disabled', true).text('처리 중...');
          form.submit();
        });

        // 모달 닫힐 때 상태 리셋
        $modal.on('hidden.bs.modal', function () {
          step = 1;
          $msg.text(msg1);
          $ok.prop('disabled', false).text('확인');
        });
      }
    }

    /* ---------------------------
     * B) 삭제 완료 모달 자동 표시
     *   - 컨트롤러에서 with('delete_result','soft_deleted') 전달
     *   - .br-pagebody 에 data-delete-result 로 들어옴
     * --------------------------- */
    var container = document.querySelector('[data-delete-result]') || document.body;
    var deleteResult = (container.getAttribute('data-delete-result') || '').trim();
    if (deleteResult === 'soft_deleted' || deleteResult === 'deleted') {
    if (hasModal && $('#modalDeleteSuccess').length) {
        $('#modalDeleteSuccess').modal('show');
    } else {
        alert('업체 정보가 삭제(숨김) 처리되었습니다.');
    }
    }
  });
})();
