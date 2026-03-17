 <!-- 계약 연장 선택 시 출력 모달 -->
    <div class="modal fade" id="modalReContract" tabindex="-1" role="dialog" aria-labelledby="modalRegisterContractLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content bd-0 tx-14">
        <div class="modal-header pd-x-20">
            <h6 class="tx-16 mg-b-0 tx-bold" id="modalRegisterContractLabel">계약 정보 등록</h6>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
            </button>
        </div>

        <form id="formReContract" enctype="multipart/form-data">
            <?= csrf_field() ?>
            <div class="modal-body pd-20">
            <p class="mb-3">
                <strong class="tx-primary">"<?= esc($company['company_name']) ?>"</strong>에 대한 계약 정보를 등록합니다.
            </p>

            <div class="row row-sm">
                <div class="col-sm-6 form-group">
                <label>계약일 *</label>
                <input type="date" name="contract_day" class="form-control" required>
                </div>
                <div class="col-sm-6 form-group">
                <label>계약 기간(월) *</label>
                <input type="number" name="contract_month" class="form-control" required>
                </div>

                <div class="col-sm-6 form-group">
                <label>계약 시작일 *</label>
                <input type="date" name="start_contract" class="form-control" required>
                </div>
                <div class="col-sm-6 form-group">
                <label>계약 만료일 *</label>
                <input type="date" name="end_contract" class="form-control" required>
                </div>

                <div class="col-sm-6 form-group">
                <label>결제금액 *</label>
                <input type="text" name="contract_money" class="form-control" required>
                </div>
                <div class="col-sm-6 form-group">
                <label>결제수단 *</label>
                <select name="payment_method" class="form-control" required>
                    <option value="">선택</option>
                    <option value="A">자동이체</option>
                    <option value="C">카드</option>
                    <option value="B">계좌이체</option>
                    <option value="V">방문카드</option>
                    <option value="S">스마트스토어</option>
                    <option value="J">자사몰</option>
                    <option value="O">외부결제</option>
                </select>
                </div>

                <div class="col-sm-6 form-group">
                <label>계산서/현금영수증 발행</label>
                <select name="payment_receipt" class="form-control">
                    <option value="1">미발행</option>
                    <option value="2">세금계산서발행</option>
                    <option value="3">현금영수증발행</option>
                </select>
                </div>
                <div class="col-sm-6 form-group">
                <label>결제일</label>
                <input type="text" name="payment_day" class="form-control" placeholder="예: 매월 1일">
                </div>

                <div class="col-sm-6 form-group">
                <label>매출구분</label>
                <select name="sales_type" class="form-control">
                    <option value="">선택</option>
                    <option value="IP">외부로소개(개인)</option>
                    <option value="IC">외부로소개(법인)</option>
                    <option value="RP">외부소개(개인)</option>
                    <option value="RC">외부소개(법인)</option>
                    <option value="SF">자체</option>
                    <option value="SE">부가서비스</option>
                </select>
                </div>

                <div class="col-sm-6 form-group">
                <label>계약서</label>
                <select name="document_type" class="form-control" id="document_type">
                    <option value="">선택</option>
                    <option value="E">전자계약</option>
                    <option value="P">서면계약</option>
                    <option value="N">미작성</option>
                </select>
                <input type="file" name="document_file" id="document_file" style="display: none;">
                </div>

                <div class="col-sm-6 form-group">
                <label>중개수수료</label>
                <input type="text" name="intro_money" class="form-control" placeholder="예: 100,000">
                </div>
                <div class="col-sm-6 form-group">
                <label>제휴지점</label>
                <input type="text" name="coalition_company" class="form-control">
                </div>

                <input type="hidden" name="company_id" value="<?= esc($company['id']) ?>">
                <div class="col-sm-6 form-group">
                    <label>계약 유형 *</label>
                        <select name="contract_type" class="form-control" required>
                            <option value="3" selected>연장</option> 
                            <option value="4">재계약</option>
                        </select>
                </div>
            </div>
        </div>

            <div class="modal-footer justify-content-end">
            <button type="button" class="btn btn-secondary" data-dismiss="modal">취소</button>
            <button type="submit" class="btn btn-primary">저장</button>
            </div>
        </form>
        </div>
    </div>
    </div>