<div class="modal fade" id="modalExcelUpload" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-md modal-dialog-centered" role="document">
    <div class="modal-content">
      <form id="excelUploadForm"
            action="<?= site_url('company/excel-upload') ?>"
            method="post"
            enctype="multipart/form-data">
        <?= csrf_field() ?>

        <div class="modal-header">
          <h6 class="modal-title">엑셀 대량 등록</h6>
          <button type="button" class="close" data-dismiss="modal" aria-label="닫기">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>

        <div class="modal-body">
          <p class="text-muted mb-3">대량 등록을 위한 엑셀 파일을 업로드 해주세요.</p>

          <!-- 엑셀 양식 다운로드 -->
          <a href="<?= site_url('company/template') ?>"
             class="btn btn-outline-primary btn-block mb-3">
            엑셀 양식 다운로드
          </a>

          <!-- 드래그&드롭 업로드 영역 -->
          <div id="dropZone" class="upload-dropzone text-center">
            <div class="font-weight-bold mb-1">파일 선택 또는 드래그 앤 드롭</div>
            <small class="text-muted d-block" id="fileName">선택된 파일 없음</small>

            <!-- 실제 파일 인풋: 기존 name 그대로 -->
            <input id="excelFile" type="file" name="excel_file" accept=".xlsx,.xls" class="d-none">
          </div>
        </div>

        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-dismiss="modal">취소</button>
          <button type="submit" class="btn btn-primary">업로드</button>
        </div>
      </form>
    </div>
  </div>
</div>
