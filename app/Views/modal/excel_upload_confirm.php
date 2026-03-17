    <!--엑셀 업로드 시 로딩 스피너-->
    <div class="modal fade" id="modalLoading" tabindex="-1" role="dialog"
            data-backdrop="static" data-keyboard="false" aria-hidden="true">
        <div class="modal-dialog modal-sm modal-dialog-centered" role="document">
            <div class="modal-content text-center p-4">
                <svg class="loading-ring mb-3" viewBox="0 0 44 44" aria-hidden="true" focusable="false">
                    <circle class="ring-track" cx="22" cy="22" r="18" fill="none" stroke-width="4"></circle>
                    <circle class="ring-spin"  cx="22" cy="22" r="18" fill="none" stroke-width="4"
                            stroke-linecap="round"></circle>
                </svg>
            <div class="spinner-border mb-3" role="status" aria-hidden="true"></div>
            <div class="h6 mb-0">처리 중...</div>
            <small class="text-muted d-block mt-1">잠시만 기다려주세요</small>
            </div>
        </div>
    </div>

    <?php
    $errCompany = session('excel_error_company_detail') ?? [];
    $errContract = session('excel_error_contract_detail') ?? [];
    $rowsOnly = [];

    foreach ($errCompany as $e) { if (isset($e['row'])) $rowsOnly[] = (int)$e['row']; }
    foreach ($errContract as $e) { if (isset($e['row'])) $rowsOnly[] = (int)$e['row']; }

    $rowsOnly = array_values(array_unique($rowsOnly));
    sort($rowsOnly);
    ?>
    <!-- 결과 상태를 전달받을 숨김 엘리먼트 -->
    <div id="excelResult"
        data-status="<?= session('excel_status') ?: '' ?>"
        data-count="<?= session('excel_count') ?: '' ?>"
        data-message="<?= session('excel_message') ?: '' ?>"
        data-rows-company='<?= htmlspecialchars(json_encode(session('excel_error_company_detail') ?? []), ENT_QUOTES, "UTF-8") ?>'
        data-rows-contract='<?= htmlspecialchars(json_encode(session('excel_error_contract_detail') ?? []), ENT_QUOTES, "UTF-8") ?>'
        hidden></div>

    <!-- 성공 모달 -->
    <div class="modal fade" id="modalExcelSuccess" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-md modal-dialog-centered" role="document">
            <div class="modal-content text-center p-4">
            <h5 class="text-success mb-3">업체 등록 완료</h5>
            <p class="mb-4">총 <b id="excelSuccessCount">0</b>건의 업체 정보가 성공적으로 등록되었습니다.</p>
            <button type="button" class="btn btn-primary" data-dismiss="modal">확인</button>
            </div>
        </div>
    </div>

    <!-- 시스템 오류 모달 -->
    <div class="modal fade" id="modalExcelSystemError" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-md modal-dialog-centered" role="document">
            <div class="modal-content text-center p-4">
            <h5 class="text-danger mb-3">업체 등록 실패</h5>
            <p id="excelSystemErrorMsg" class="mb-4">파일 처리 중 알 수 없는 오류가 발생했습니다.</p>
            <button type="button" class="btn btn-primary" data-dismiss="modal">확인</button>
            </div>
        </div>
    </div>

   <!-- 엑셀 형식 오류 모달 -->
    <div class="modal fade" id="modalExcelDataError" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-md modal-dialog-centered" role="document">
            <div class="modal-content p-4">
            <h5 class="text-danger text-center mb-3">업체 등록 실패</h5>
            <p class="text-center mb-2">엑셀 파일 내 데이터 형식이 올바르지 않습니다.</p>

            <!-- 시트1 오류 표시 영역 -->
            <div id="sheet1ErrorBlock" class="excel_error">
                <label class="small text-muted d-block mb-2">시트1 (업체정보)</label>
                <ul id="excelDataErrorListSheet1" class="text-left small mb-3">
                    <?php foreach ($errCompany as $e): ?>
                        <li><?= esc($e['row'] ?? '?') ?>행 — <?= esc($e['reason'] ?? '') ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <!-- 시트2 오류 표시 영역 -->
            <div id="sheet2ErrorBlock" class="excel_error">
                <label class="small text-muted d-block mb-2">시트2 (계약정보)</label>
                <ul id="excelDataErrorListSheet2" class="text-left small mb-3">
                    <?php foreach ($errContract as $e): ?>
                        <li><?= esc($e['row'] ?? '?') ?>행 — <?= esc($e['reason'] ?? '') ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <label class="small text-muted d-block mb-2">행 번호:</label>
            <textarea id="excelDataErrorRows" class="form-control mb-4" rows="4" readonly></textarea>

            <div class="text-center">
                <button type="button" class="btn btn-secondary" id="btnDownloadExcelErrorsTxt">
                    오류 내역 다운로드
                </button>
                <button type="button" class="btn btn-primary" data-dismiss="modal">확인</button>
            </div>
            </div>
        </div>
    </div>