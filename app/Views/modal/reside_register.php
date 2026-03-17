<div class="modal fade" id="modalRegisterReside" tabindex="-1" role="dialog" data-backdrop="static" data-keyboard="false">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content bd-0 tx-14">
            <div class="modal-header pd-x-20">
                <h6 class="tx-16 mg-b-0 tx-bold">상주 업체 신규 등록</h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="modal-body pd-20">
                <form id="formRegisterReside" action="<?= site_url('/company/reg_reside') ?>" method="post"
                    enctype="multipart/form-data">
                    <?= csrf_field() ?>
                    <h5 class="tx-gray-800 tx-bold mb-3 d-flex justify-content-between align-items-center section-toggle"
                        data-target="#section-basic">
                        기본 정보
                        <i class="fa fa-angle-up toggle-icon"></i>
                    </h5>

                    <hr class="modalline">
                    <div id="section-basic" class="section-content">
                        <div class="row row-sm input_company">
                            <!-- 사업자명 -->
                            <div class="col-md-6 mb-3">
                                <label for="company_name" class="tx-bold">사업자명 <span class="tx-danger">*</span></label>
                                <input type="text" class="form-control" name="company_name" placeholder="예 : (주)미래기술연구소"
                                    required>
                            </div>

                            <!-- 입주구분 (비상주) -->
                            <div class="col-md-6 mb-3">
                                <label for="company_occupancy" class="tx-bold">입주구분</label>
                                <input type="text" class="form-control bg-gray-200" value="상주" disabled>
                                <input type="hidden" name="company_occupancy" value="Y">
                            </div>

                            <!-- 사업자 유형 -->
                            <div class="col-md-6 mb-3">
                                <label for="company_type" class="tx-bold">사업자 유형 <span
                                        class="tx-danger">*</span></label>
                                <select class="form-control" name="company_type" required>
                                    <option value="">선택</option>
                                    <option value="P">개인사업자</option>
                                    <option value="C">법인사업자</option>
                                    <option value="E">기타</option>
                                </select>
                            </div>

                            <!-- 입주 룸 선택 -->
                            <div class="form-group">
                                <label>입주 룸 선택<span class="tx-danger">*</span></label>
                                <select name="room_id" class="form-control" required>
                                    <option value="">선택</option>
                                    <?php foreach ($rooms as $room): ?>
                                        <option value="<?= esc($room['id']) ?>">
                                            <?= esc($room['room_number']) ?> (<?= esc($room['room_type']) ?>,
                                            <?= esc($room['room_capacity']) ?>인)
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <!-- 선택한 방 번호를 표기용으로 저장 -->
                            <input type="hidden" name="company_room" id="selectedRoomNumber">

                            <!-- 호수 -->
                            <div class="col-md-6 mb-3">
                                <label for="floor_no" class="tx-bold">호수</label>
                                <input type="text" class="form-control" name="company_room"
                                    placeholder="예 : 101호, A-101호">
                            </div>

                            <!-- 층수 -->
                            <div class="col-md-6 mb-3">
                                <label for="floor_no" class="tx-bold">층수</label>
                                <input type="text" class="form-control" name="floor_no"
                                    placeholder="예 : 1">
                            </div>

                            <!-- 보증금 -->
                            <div class="col-md-6 mb-3">
                                <label for="security_deposit" class="tx-bold">보증금</label>
                                <input type="text" class="form-control" name="security_deposit" id="security_deposit" placeholder="예 : 300,000">
                            </div>

                            <!-- 관리비 -->
                            <div class="col-md-6 mb-3">
                                <label for="maintenance_fee" class="tx-bold">관리비</label>
                                <input type="text" class="form-control" name="maintenance_fee" id="maintenance_fee" placeholder="예 : 50,000">
                            </div>
                        </div>
                    </div>

                    <h5 class="tx-gray-800 tx-bold mb-3 d-flex justify-content-between align-items-center section-toggle"
                        data-target="#section-contract">
                        계약 정보
                        <i class="fa fa-angle-up toggle-icon"></i>
                    </h5>

                    <hr class="modalline">
                    <div id="section-contract" class="section-content">
                        <div class="row row-sm input_company">
                            <!-- 계약일 -->
                            <div class="col-md-6 mb-3">
                                <label for="contract_day" class="tx-bold">계약일 <span class="tx-danger">*</span></label>
                                <input type="date" class="form-control" name="contract_day" required>
                            </div>

                            <!-- 계약 시작일 -->
                            <div class="col-md-6 mb-3">
                                <label for="start_contract" class="tx-bold">계약 시작일 <span
                                        class="tx-danger">*</span></label>
                                <input type="date" class="form-control" name="start_contract" required>
                            </div>

                            <!-- 계약 만료일 -->
                            <div class="col-md-6 mb-3">
                                <label for="end_contract" class="tx-bold">계약 만료일 <span
                                        class="tx-danger">*</span></label>
                                <input type="date" class="form-control" name="end_contract" required>
                            </div>

                            <!-- 결제금액 -->
                            <div class="col-md-6 mb-3">
                                <label for="contract_money" class="tx-bold">결제금액<span class="tx-danger">*</span></label>
                                <input type="text" class="form-control" name="contract_money" id="contract_money"
                                    placeholder="예 : 1,500,000원">
                            </div>

                            <!-- 계약 기간(월) -->
                            <div class="col-md-6 mb-3">
                                <label for="contract_month" class="tx-bold">계약 기간(월)<span class="tx-danger">*</span></label>
                                <input type="text" class="form-control" name="contract_month"
                                    placeholder="숫자만 입력: 예: 3" required>
                            </div>

                            <!-- 결제수단 -->
                            <div class="col-md-6 mb-3">
                                <label for="payment_method" class="tx-bold">결제 수단 <span
                                        class="tx-danger">*</span></label>
                                <select class="form-control" name="payment_method" required>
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

                            <!-- 결제일 -->
                            <div class="col-md-6 mb-3">
                                <label for="payment_day" class="tx-bold">결제일</label>
                                <input type="text" class="form-control" name="payment_day" placeholder="예 : 매월 1일">
                            </div>

                            <!-- 계산서/현금영수증 발행 -->
                            <div class="col-md-6 mb-3">
                                <label for="payment_receipt" class="tx-bold">계산서/현금영수증 발행</label>
                                <select class="form-control" name="payment_receipt">
                                    <option value="">선택</option>
                                    <option value="2">세금계산서발행</option>
                                    <option value="3">현금영수증발행</option>
                                    <option value="1">미발행</option>
                                </select>
                            </div>

                            <!-- 계약 상태 -->
                            <div class="col-md-6 mb-3">
                                <label for="contract_type" class="tx-bold">계약 상태</label>
                                <select class="form-control" name="contract_type" required>
                                    <option value="1">신규</option>
                                    <option value="2">이전</option>
                                    <!--<option value="3">연장</option>-->
                                    <option value="4">재계약</option>
                                </select>
                            </div>

                            <!-- 계약서 -->
                            <div class="col-md-6 mb-3">
                                <label for="document_type" class="tx-bold">계약서</label>
                                <select class="form-control" name="document_type" id="document_type">
                                    <option value="">선택</option>
                                    <option value="E">전자계약</option>
                                    <option value="P">서면계약</option>
                                    <option value="N">미작성</option>
                                </select>
                                <input type="file" name="document_file" id="document_file" style="display: none;">
                            </div>

                            <!-- 매출 구분 -->
                            <div class="col-md-6 mb-3">
                                <label for="sales_type" class="tx-bold">매출구분</label>
                                <select class="form-control" name="sales_type">
                                    <option value="">선택</option>
                                    <option value="IP">외부로소개(개인)</option>
                                    <option value="IC">외부로소개(법인)</option>
                                    <option value="RP">외부소개(개인)</option>
                                    <option value="RC">외부소개(법인)</option>
                                    <option value="SF">자체</option>
                                    <option value="SE">부가서비스</option>
                                </select>
                            </div>

                            <!-- 중개수수료 -->
                            <div class="col-md-6 mb-3">
                                <label for="intro_money" class="tx-bold">중개수수료</label>
                                <input type="text" class="form-control" name="intro_money" id="intro_money" placeholder="예 : 100,000">
                            </div>

                            <!-- 제휴지점 -->
                            <div class="col-md-6 mb-3">
                                <label for="coalition_company" class="tx-bold">제휴지점</label>
                                <input type="text" class="form-control" name="coalition_company"
                                    placeholder="예 : 영등포지점">
                            </div>
                        </div>
                    </div>

                    <h5 class="tx-gray-800 tx-bold mb-3 d-flex justify-content-between align-items-center section-toggle"
                        data-target="#section-company">
                        사업자 정보
                        <i class="fa fa-angle-up toggle-icon"></i>
                    </h5>

                    <hr class="modalline">
                    <div id="section-company" class="section-content">
                        <div class="row row-sm input_company">
                            <!-- 사업자등록번호 -->
                            <div class="col-md-6 mb-3">
                                <label for="company_businessnum" class="tx-bold">사업자등록번호</label>
                                <input type="text" class="form-control" name="company_businessnum"
                                    id="company_businessnum" placeholder="예 : 1234567890">
                            </div>

                            <!-- 법인등록번호 -->
                            <div class="col-md-6 mb-3">
                                <label for="corporation_number" class="tx-bold">법인등록번호</label>
                                <input type="text" class="form-control" name="corporation_number"
                                    id="corporation_number" placeholder="예 : 1101111234567">
                            </div>

                            <!-- 대표자명 -->
                            <div class="col-md-6 mb-3">
                                <label for="ceo_name" class="tx-bold">대표자명<span class="tx-danger">*</span></label>
                                <input type="text" class="form-control" name="ceo_name" placeholder="예 : 홍길동">
                            </div>

                            <!-- 대표자 연락처 -->
                            <div class="col-md-6 mb-3">
                                <label for="ceo_number" class="tx-bold">대표자 연락처<span class="tx-danger">*</span></label>
                                <input type="text" class="form-control" name="ceo_number" placeholder="예 : 01012345678">
                            </div>

                            <!-- 업태 -->
                            <div class="col-md-6 mb-3">
                                <label for="company_industry" class="tx-bold">업태</label>
                                <input type="text" class="form-control" name="company_industry"
                                    placeholder="예 : 솔루션 개발">
                            </div>

                            <!-- 업종 -->
                            <div class="col-md-6 mb-3">
                                <label for="company_item" class="tx-bold">업종</label>
                                <input type="text" class="form-control" name="company_item" placeholder="예 : IT">
                            </div>

                            <!-- 신규계약주소 -->
                            <div class="col-md-6 mb-3">
                                <label for="company_address" class="tx-bold">신규계약주소</label>
                                <input type="text" class="form-control" name="company_address"
                                    placeholder="예 : 서울 강남구 테헤란로 123">
                            </div>

                            <!-- 주민등록번호 -->
                            <div class="col-md-6 mb-3">
                                <label for="resident_number" class="tx-bold">주민등록번호</label>
                                <input type="text" class="form-control" name="resident_number"
                                    placeholder="예 : 0000000000000">
                            </div>
                        </div>
                    </div>
                    <h5 class="tx-gray-800 tx-bold mb-3 d-flex justify-content-between align-items-center section-toggle"
                        data-target="#section-employee">
                        기타 정보
                        <i class="fa fa-angle-up toggle-icon"></i>
                    </h5>

                    <hr class="modalline">
                    <div id="section-employee" class="section-content">
                        <span class="tx-primary tx-bold add-manager mancursor" role="button">담당자 추가하기 +</span>
                        <div id="managerArea">
                            <div class="manager-item mb-4">
                                <div class="form-group row mb-2">
                                    <label for="costaff_name" class="col-sm-2 col-form-label tx-bold">담당자명</label>
                                    <div class="col-sm-10">
                                        <input type="text" name="costaff_name_0" class="form-control"
                                            placeholder="담당자명을 입력해주세요.">
                                    </div>
                                </div>

                                <div class="form-group row mb-2">
                                    <label for="costaff_email" class="col-sm-2 col-form-label tx-bold">이메일</label>
                                    <div class="col-sm-10">
                                        <input type="email" name="costaff_email_0" class="form-control"
                                            placeholder="이메일을 입력해주세요.">
                                    </div>
                                </div>

                                <div class="form-group row mb-2">
                                    <label for="costaff_mobile" class="col-sm-2 col-form-label tx-bold">휴대폰</label>
                                    <div class="col-sm-10 d-flex justify-content-between align-items-center">
                                        <input type="text" name="costaff_mobile_0" class="form-control"
                                            placeholder="휴대폰 번호를 입력해주세요.">
                                    </div>
                                </div>
                                <span class="tx-danger tx-13 remove-manager ms-3 mancursor" role="button">담당자 삭제</span>
                            </div>
                        </div>
                    </div>
                    <div class="form-group mt-4">
                        <label for="memo" class="tx-bold">메모</label>
                        <textarea name="memo" rows="4" class="form-control"
                            placeholder="업체 관련 특이사항이나 추가 정보를 입력하세요."></textarea>
                    </div>

                    <div class="text-right mt-4">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal" id="btnCancel">취소</button>
                        <button type="submit" class="btn btn-primary" id="btnSubmit">등록</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>