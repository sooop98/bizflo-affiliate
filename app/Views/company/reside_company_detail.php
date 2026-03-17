<?= $this->extend('layouts/main_layout'); ?>
<?= $this->section('content'); ?>
<?php helper('company'); ?>
<form id="formUpdateCompany" method="post" action="<?= site_url('company/reside-update/' . $company['id']) ?>" enctype="multipart/form-data">
    <?= csrf_field() ?>
    <div class="br-pagebody pd-x-20 pd-sm-x-30" data-save-result="<?= session('save_result') ?>" data-delete-result="<?= esc(session('delete_result') ?? '') ?>">
        <div class="br-section-wrapper">
            <!-- 1. 상단 요약 정보 -->
            <div class="d-flex justify-content-between align-items-start mb-4">
                <?php
                $request = service('request');
                $from = (string) $request->getGet('from'); // extension / reside / virtual 등

                if ($from === 'extension') {
                    $back = session('extension_list_back') ?? site_url('company/extension');
                } elseif ($from === 'reside') {
                    $back = session('reside_list_back') ?? site_url('company/reside');
                } elseif ($from === 'virtual') {
                    $back = session('virtual_list_back') ?? site_url('company/virtual');
                } elseif ($from === 'receivable') {
                    $back = session('receivable_list_back') ?? site_url('company/receivable');
                } elseif ($from === 'terminated') {
                    $back = session('terminated_list_back') ?? site_url('company/terminated');
                } elseif ($from === 'monthcont') {
                    $back = session('monthcont_list_back') ?? site_url('company/monthcont');
                } else {
                    $back = session('extension_list_back')
                        ?? session('reside_list_back')
                        ?? session('virtual_list_back')
                        ?? session('receivable_list_back')
                        ?? session('terminated_list_back')
                        ?? session('monthcont_list_back')
                        ?? site_url('company/virtual');
                }
                ?>
                <a href="<?= esc($back) ?>" class="btn btn-secondary btn-sm">목록 보기</a>
                <div id="editControls" class="d-flex gap-2 edit-top">
                    <button type="button" class="btn btn-warning btn-sm" id="btnEditCompany">정보 수정</button>
                    <button type="button" class="btn btn-success btn-sm" id="btnOpenExtendModal"
                        data-company-id="<?= esc($company['id']) ?>">
                        + 계약 추가
                    </button>
                    <button type="button" class="btn btn-primary btn-sm d-none" id="btnSaveCompany">저장</button>
                    <button type="button" class="btn btn-secondary btn-sm d-none" id="btnCancelEdit">취소</button>
                </div>
            </div>

            <!-- 2. 상세 정보 섹션 -->
            <div class="row row-sm mb-4">
                <!-- 업체 정보 -->
                <div class="col-sm-4">
                    <div class="card custom-card pd-20">
                        <div class="companytop view-mode">
                            <h5 class="tx-bold"><?= esc($company['company_name']) ?></h5>
                            <?php
                            $contractTypeKey = $latestContractType ?? $company['contract_type'] ?? '';
                            ?>
                            <!-- 보기 모드 라벨 -->
                            <span class="status-badge <?= esc(class_contract_type_top($contractTypeKey)) ?>">
                                <?= esc(label_contract_type_top($contractTypeKey)) ?>
                            </span>
                        </div>
                        <div class="edit-mode d-none company_nametop">
                            <div class="col-sm-6 mb-2">
                                <input type="text" class="form-control" name="company_name" value="<?= esc($company['company_name']) ?>">
                            </div>
                            <?php
                            $contractTypeKey = $latestContractType ?? $company['contract_type'] ?? '';
                            ?>
                            <!-- 보기 모드 라벨 -->
                            <span class="status-badge <?= esc(class_contract_type_top($contractTypeKey)) ?>">
                                <?= esc(label_contract_type_top($contractTypeKey)) ?>
                            </span>

                            <div class="edit-mode d-none ml-auto">
                                <button type="button" class="btn btn-danger mg-b-10" id="btnSoftDelete" data-toggle="modal" data-target="#softDeleteConfirm">업체정보 삭제</button>
                            </div>
                        </div>
                        <hr class="modalline">
                        <!-- 보기 모드 -->
                        <div class="view-mode">
                            <div class="row">
                                <div class="col-sm-6 mb-2">입주룸: <?= esc($company['room_number']) ?> -
                                    <?= esc($company['room_type']) ?></div>
                                <div class="col-sm-6 mb-2">호수: <?= esc($company['company_room']) ?></div>
                                <div class="col-sm-6 mb-2">사업자 유형:
                                    <?= esc(label_company_type($company['company_type'] ?? null)) ?></div>
                                <div class="col-sm-6 mb-2">대표자명: <?= esc($company['ceo_name']) ?></div>

                                <div class="col-sm-6 mb-2">사업자등록번호: <?= esc($company['company_businessnum']) ?: '-' ?>
                                </div>
                                <div class="col-sm-6 mb-2">법인등록번호: <?= esc($company['corporation_number']) ?></div>

                                <div class="col-sm-6 mb-2">대표자 연락처: <?= esc($company['ceo_number']) ?></div>
                                <div class="col-sm-6 mb-2">주민등록번호: <?= esc($company['resident_number']) ?: '-' ?></div>

                                <div class="col-sm-6 mb-2">업태: <?= esc($company['company_industry']) ?></div>
                                <div class="col-sm-6 mb-2">업종: <?= esc($company['company_item']) ?></div>

                                <div class="col-sm-6 mb-2">신규 계약 주소: <?= esc($company['company_address']) ?></div>
                                <div class="col-sm-6 mb-2">층수: <?= esc($company['floor_no']) ?></div>

                                <div class="col-sm-6 mb-2">보증금: <?= number_format($company['security_deposit'] ?? 0) ?></div>
                                <div class="col-sm-6 mb-2">관리비: <?= number_format($company['maintenance_fee'] ?? 0) ?></div>

                            </div>
                        </div>

                        <!-- 편집 모드 -->
                        <div class="edit-mode d-none">
                            <div class="row">
                                <div class="col-sm-6 mb-2">
                                    <label>입주룸</label>
                                    <select name="room_id" class="form-control" required>
                                        <option value="">:: 선택하세요 ::</option>
                                        <?php foreach ($roomList as $room): ?>
                                            <option value="<?= $room['id'] ?>"
                                                <?= $room['id'] == $company['room_id'] ? 'selected' : '' ?>>
                                                <?= esc($room['room_number'] . ' - ' . $room['room_type']) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>

                                <div class="col-sm-6 mb-2">
                                    <label>호수</label>
                                    <input type="text" class="form-control" name="company_room"
                                        value="<?= esc($company['company_room']) ?>">
                                </div>
                                <div class="col-sm-6 mb-2">
                                    <label>사업자 유형</label>
                                    <select class="form-control" name="company_type">
                                        <option value="C" <?= $company['company_type'] === 'C' ? 'selected' : '' ?>>
                                            법인사업자</option>
                                        <option value="P" <?= $company['company_type'] === 'P' ? 'selected' : '' ?>>
                                            개인사업자</option>
                                        <option value="E" <?= $company['company_type'] === 'E' ? 'selected' : '' ?>>기타
                                        </option>
                                    </select>
                                </div>

                                <div class="col-sm-6 mb-2">
                                    <label>대표자명</label>
                                    <input type="text" class="form-control" name="ceo_name"
                                        value="<?= esc($company['ceo_name']) ?>">
                                </div>

                                <div class="col-sm-6 mb-2">
                                    <label>사업자등록번호</label>
                                    <input type="text" class="form-control" name="company_businessnum"
                                        value="<?= esc($company['company_businessnum']) ?>">
                                </div>
                                <div class="col-sm-6 mb-2">
                                    <label>법인등록번호</label>
                                    <input type="text" class="form-control" name="corporation_number"
                                        value="<?= esc($company['corporation_number']) ?>">
                                </div>

                                <div class="col-sm-6 mb-2">
                                    <label>대표자 연락처</label>
                                    <input type="text" class="form-control" name="ceo_number"
                                        value="<?= esc($company['ceo_number']) ?>">
                                </div>
                                <div class="col-sm-6 mb-2">
                                    <label>주민등록번호</label>
                                    <input type="text" class="form-control" name="resident_number"
                                        value="<?= esc($company['resident_number']) ?>">
                                </div>

                                <div class="col-sm-6 mb-2">
                                    <label>업태</label>
                                    <input type="text" class="form-control" name="company_industry"
                                        value="<?= esc($company['company_industry']) ?>">
                                </div>

                                <div class="col-sm-6 mb-2">
                                    <label>업종</label>
                                    <input type="text" class="form-control" name="company_item"
                                        value="<?= esc($company['company_item']) ?>">
                                </div>

                                <div class="col-sm-6 mb-2">
                                    <label>신규 계약 주소</label>
                                    <input type="text" class="form-control" name="company_address"
                                        value="<?= esc($company['company_address']) ?>">
                                </div>

                                <div class="col-sm-6 mb-2">
                                    <label>층수</label>
                                    <input type="text" class="form-control" name="floor_no"
                                        value="<?= esc($company['floor_no']) ?>">
                                </div>

                                <div class="col-sm-6 mb-2">
                                    <label>보증금</label>
                                    <input type="text" class="form-control" name="security_deposit"
                                        value="<?= number_format($company['security_deposit'] ?? 0) ?>">

                                </div>

                                <div class="col-sm-6 mb-2">
                                    <label>관리비</label>
                                    <input type="text" class="form-control" name="maintenance_fee"
                                        value="<?= number_format($company['maintenance_fee'] ?? 0) ?>">

                                </div>
                            </div>
                        </div>

                    </div>
                </div>


                <!-- 담당자 정보 -->
                <div class="col-sm-4">
                    <div class="card custom-card pd-20">
                        <h5 class="tx-bold">담당자 정보</h5>
                        <hr class="hrline">
                        <!-- 보기 모드 -->
                        <div class="view-mode">
                            <?php if (!empty($staffs)): ?>
                                <?php foreach ($staffs as $staff): ?>
                                    <p>
                                        <?= esc($staff['costaff_name']) ?><br>
                                        (<?= esc($staff['costaff_email']) ?>, <?= esc($staff['costaff_mobile']) ?>)
                                    </p>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <p>-</p>
                            <?php endif; ?>
                        </div>

                        <!-- 편집 모드 -->
                        <div class="edit-mode d-none">
                            <div id="managerArea">
                                <?php foreach ($staffs as $i => $staff): ?>
                                    <div class="manager-item mb-4">
                                        <div class="form-group row mb-2">
                                            <label class="col-sm-3 col-form-label tx-bold">담당자명</label>
                                            <div class="col-sm-9">
                                                <input type="text" name="costaff_name_<?= $i ?>" class="form-control"
                                                    value="<?= esc($staff['costaff_name']) ?>">
                                            </div>
                                        </div>

                                        <div class="form-group row mb-2">
                                            <label class="col-sm-3 col-form-label tx-bold">이메일</label>
                                            <div class="col-sm-9">
                                                <input type="email" name="costaff_email_<?= $i ?>" class="form-control"
                                                    value="<?= esc($staff['costaff_email']) ?>">
                                            </div>
                                        </div>

                                        <div class="form-group row mb-2">
                                            <label class="col-sm-3 col-form-label tx-bold">휴대폰</label>
                                            <div class="col-sm-9">
                                                <input type="text" name="costaff_mobile_<?= $i ?>" class="form-control"
                                                    value="<?= esc($staff['costaff_mobile']) ?>">
                                            </div>
                                        </div>

                                        <span class="tx-danger tx-13 remove-manager ms-3 mancursor" role="button">담당자
                                            삭제</span>
                                    </div>
                                <?php endforeach; ?>
                            </div>

                            <span class="tx-primary tx-bold add-manager mancursor" role="button">담당자 추가하기 +</span>
                        </div>


                    </div>
                </div>

                <!-- 메모 -->
                <div class="col-sm-4">
                    <div class="card custom-card card-scroll pd-20">
                        <h5 class="tx-bold">메모</h5>
                        <hr class="hrline">

                        <!-- 보기 모드 -->
                        <div class="view-mode">
                            <p><?= nl2br(esc($company['memo'])) ?: '-' ?></p>
                        </div>

                        <!-- 수정 모드 -->
                        <div class="edit-mode d-none">
                            <textarea name="memo" class="form-control" rows="8"><?= esc($company['memo']) ?></textarea>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 계약 상태 필터 -->
            <div id="contractSection" class="mb-3" data-company-id="<?= esc($company['id']) ?>">
                <label for="contract_status" class="d-block mb-1 tx-bold ">상태</label>
                <div class="d-flex gap-2 bot-search">
                    <select id="contract_status" class="form-control form-control-sm wd-120 constatus">
                        <option value="">전체</option>
                        <option value="1" <?= $filterStatus == '1' ? 'selected' : '' ?>>신규</option>
                        <option value="2" <?= $filterStatus == '2' ? 'selected' : '' ?>>이전</option>
                        <option value="3" <?= $filterStatus == '3' ? 'selected' : '' ?>>연장</option>
                        <option value="4" <?= $filterStatus == '4' ? 'selected' : '' ?>>재계약</option>
                        <option value="5" <?= $filterStatus == '5' ? 'selected' : '' ?>>종료</option>
                    </select>
                    <button type="button" id="btnContractFilter" class="btn btn-primary btn-sm">적용</button>
                    <!-- 계약 삭제-->
                    <div class="edit-mode d-none ml-auto">
                        <button type="button" class="btn btn-danger btn-sm mg-b-10" id="btnOpenContractDeleteModal">선택 삭제</button>
                    </div>
                </div>
            </div>


            <!-- 3. 계약 목록 (단건 또는 반복문 가능) -->
            <div class="table-responsive">
                <table class="table table-bordered mg-b-0 contable">
                    <thead class="thead-colored bg-gray-200">
                        <tr>
                            <!--<th>계약 ID</th>-->
                            <th>상태</th>
                            <th>계약일</th>
                            <th>계약 시작일</th>
                            <th>계약 만료일</th>
                            <th>계약 기간(월)</th>
                            <th>결제금액</th>
                            <th>결제수단</th>
                            <th>계산서/현금영수증 발행</th>
                            <th>결제일</th>
                            <th>매출구분</th>
                            <th>중개수수료</th>
                            <th>제휴지점</th>
                            <th>계약서</th>
                            <th class="edit-mode d-none">파일첨부</th>
                            <th>선택</th>
                        </tr>
                    </thead>
                    <tbody class="view-mode">
                        <?php foreach ($contracts as $contract): ?>
                            <?php $rowType = (int)($contract['contract_type'] ?? 0); ?>
                            <tr>
                                <td>
                                    <span class="contract-badge <?= esc(class_contract_type_top($rowType)) ?>">
                                        <?= esc(label_contract_type_top($rowType)) ?>
                                    </span>
                                </td>
                                <td><?= esc($contract['contract_day']) ?></td>
                                <td><?= esc($contract['start_contract']) ?></td>
                                <td><?= esc($contract['end_contract']) ?></td>
                                <td><?= esc($contract['contract_month']) ?>개월</td>
                                <td><?= number_format($contract['contract_money']) ?> 원</td>
                                <td><?= esc(label_payment_method($contract['payment_method'] ?? null)) ?></td>
                                <td><?= esc(label_payment_receipt($contract['payment_receipt'] ?? null)) ?></td>
                                <td><?= esc($contract['payment_day']) ?></td>
                                <td><?= esc(label_sales_type($contract['sales_type'] ?? null)) ?></td>
                                <td><?= number_format($contract['intro_money']) ?></td>
                                <td><?= esc($contract['coalition_company']) ?></td>
                                <td>
                                    <?php
                                    $docType = $contract['document_type'] ?? null;
                                    $url = public_doc_url($contract['document_file'] ?? null);
                                    ?>

                                    <?php if ($docType === 'P' && $url): ?>
                                        <a href="<?= esc($url) ?>" target="_blank" rel="noopener">서면계약</a>
                                    <?php else: ?>
                                        <?= esc(label_document_type($docType)) ?>
                                    <?php endif; ?>
                                </td>

                                <td><input type="checkbox" disabled></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                    <?php $total = count($contracts); ?>
                    <!-- 편집 모드 -->
                    <tbody class="edit-mode d-none">
                        <?php foreach ($contracts as $i => $c): ?>
                            <?php $isLast = ($i === $total - 1); ?>
                            <tr>
                                <input type="hidden" name="contracts[<?= $i ?>][id]" value="<?= esc($c['id']) ?>">

                                <!-- 상태 -->
                                <td>
                                    <select name="contracts[<?= $i ?>][contract_type]"
                                        class="form-control form-control-sm contract-type-select"
                                        data-last="<?= $isLast ? '1' : '0' ?>">
                                        <option value="1" <?= $c['contract_type'] == '1' ? 'selected' : '' ?>>신규</option>
                                        <option value="2" <?= $c['contract_type'] == '2' ? 'selected' : '' ?>>이전</option>
                                        <option value="3" <?= $c['contract_type'] == '3' ? 'selected' : '' ?>>연장</option>
                                        <option value="4" <?= $c['contract_type'] == '4' ? 'selected' : '' ?>>재계약</option>
                                        <?php if ($isLast): ?>
                                            <!-- 마지막 계약에서만 선택 가능 -->
                                            <option value="5" <?= $c['contract_type'] == '5' ? 'selected' : '' ?>>종료</option>
                                            <option value="6" <?= $c['contract_type'] == '6' ? 'selected' : '' ?>>미수</option>
                                        <?php endif; ?>
                                    </select>
                                </td>

                                <!-- 날짜류 -->
                                <td><input type="date" name="contracts[<?= $i ?>][contract_day]"
                                        class="form-control form-control-sm" value="<?= esc($c['contract_day']) ?>"></td>
                                <td><input type="date" name="contracts[<?= $i ?>][start_contract]"
                                        class="form-control form-control-sm" value="<?= esc($c['start_contract']) ?>"></td>
                                <td><input type="date" name="contracts[<?= $i ?>][end_contract]"
                                        class="form-control form-control-sm" value="<?= esc($c['end_contract']) ?>"></td>

                                <!-- 숫자 -->
                                <td><input type="number" name="contracts[<?= $i ?>][contract_month]"
                                        class="form-control form-control-sm" value="<?= esc($c['contract_month']) ?>"></td>
                                <td><input type="text" name="contracts[<?= $i ?>][contract_money]"
                                        class="form-control form-control-sm money-input" value="<?= esc($c['contract_money']) ?>"></td>

                                <!-- 결제/증빙 -->
                                <td>
                                    <select name="contracts[<?= $i ?>][payment_method]"
                                        class="form-control form-control-sm">
                                        <option value="A" <?= $c['payment_method'] == 'A' ? 'selected' : '' ?>>자동이체</option>
                                        <option value="B" <?= $c['payment_method'] == 'B' ? 'selected' : '' ?>>계좌이체</option>
                                        <option value="C" <?= $c['payment_method'] == 'C' ? 'selected' : '' ?>>카드</option>
                                        <option value="V" <?= $c['payment_method'] == 'V' ? 'selected' : '' ?>>방문카드</option>
                                        <option value="S" <?= $c['payment_method'] == 'S' ? 'selected' : '' ?>>스마트스토어</option>
                                        <option value="J" <?= $c['payment_method'] == 'J' ? 'selected' : '' ?>>자사몰</option>
                                        <option value="O" <?= $c['payment_method'] == 'O' ? 'selected' : '' ?>>외부결제</option>
                                    </select>
                                </td>
                                <td>
                                    <select name="contracts[<?= $i ?>][payment_receipt]"
                                        class="form-control form-control-sm">
                                        <option value="1" <?= $c['payment_receipt'] == '1' ? 'selected' : '' ?>>미발행</option>
                                        <option value="2" <?= $c['payment_receipt'] == '2' ? 'selected' : '' ?>>세금계산서발행</option>
                                        <option value="3" <?= $c['payment_receipt'] == '3' ? 'selected' : '' ?>>현금영수증발행</option>
                                    </select>
                                </td>

                                <!-- 결제일 -->
                                <td>
                                    <input type="text" name="contracts[<?= $i ?>][payment_day]"
                                        class="form-control form-control-sm" value="<?= esc($c['payment_day']) ?>">
                                </td>

                                <!-- 매출구분/수수료/제휴 -->
                                <td>
                                    <select name="contracts[<?= $i ?>][sales_type]" class="form-control form-control-sm">
                                        <option value="IP" <?= $c['sales_type'] == 'IP' ? 'selected' : '' ?>>외부로소개(개인)</option>
                                        <option value="IC" <?= $c['sales_type'] == 'IC' ? 'selected' : '' ?>>외부로소개(법인)</option>
                                        <option value="RP" <?= $c['sales_type'] == 'RP' ? 'selected' : '' ?>>외부소개(개인)</option>
                                        <option value="RC" <?= $c['sales_type'] == 'RC' ? 'selected' : '' ?>>외부소개(법인)</option>
                                        <option value="SF" <?= $c['sales_type'] == 'SF' ? 'selected' : '' ?>>자체</option>
                                        <option value="SE" <?= $c['sales_type'] == 'SE' ? 'selected' : '' ?>>부가서비스</option>
                                    </select>
                                </td>
                                <td><input type="text" name="contracts[<?= $i ?>][intro_money]"
                                        class="form-control form-control-sm money-input" value="<?= esc($c['intro_money']) ?>"></td>
                                <td><input type="text" name="contracts[<?= $i ?>][coalition_company]"
                                        class="form-control form-control-sm" value="<?= esc($c['coalition_company']) ?>">
                                </td>
                                <td>
                                    <select name="contracts[<?= $i ?>][document_type]" class="form-control form-control-sm doc-type-select">
                                        <option value="E" <?= $c['document_type'] == 'E' ? 'selected' : '' ?>>전자계약</option>
                                        <option value="P" <?= $c['document_type'] == 'P' ? 'selected' : '' ?>>서면계약</option>
                                        <option value="N" <?= $c['document_type'] == 'N' ? 'selected' : '' ?>>미작성</option>
                                    </select>
                                </td>
                                <td class="text-center">
                                    <div class="file-attach-area <?= ($c['document_type'] == 'P' ? '' : 'd-none') ?>"
                                        data-existing="<?= !empty($c['document_file']) ? '1' : '0' ?>">

                                        <!-- 기존 파일 경로 -->
                                        <input type="hidden"
                                            name="contracts[<?= $i ?>][document_file_old]"
                                            value="<?= esc($c['document_file'] ?? '') ?>">

                                        <!-- 교체 의사 -->
                                        <input type="hidden"
                                            name="contracts[<?= $i ?>][document_replace]"
                                            value="0">

                                        <!-- + 버튼 -->
                                        <label class="btn btn-outline-secondary btn-sm mb-0">
                                            +
                                            <input type="file"
                                                class="d-none contract-file-input"
                                                name="contracts[<?= $i ?>][document_file]"
                                                accept=".jpg,.jpeg,.png,.pdf"
                                                <?= ($c['document_type'] == 'P' ? '' : 'disabled') ?>>
                                        </label>

                                        <!-- 선택된 파일명 -->
                                        <span class="text-muted small ms-1 selected-file-name">
                                            <?php if (!empty($c['document_file'])): ?>
                                                <?= esc(basename($c['document_file'])) ?>
                                            <?php endif; ?>
                                        </span>

                                        <!-- 기존 파일 보기 -->
                                        <?php if (!empty($c['document_file']) && ($url = public_doc_url($c['document_file']))): ?>
                                            <a href="<?= esc($url) ?>" target="_blank" rel="noopener" class="btn btn-link btn-sm">보기</a>
                                        <?php endif; ?>
                                    </div>
                                </td>

                                <td>
                                    <input type="checkbox" name="delete_ids[]" value="<?= esc($c['id']) ?>" form="formDeleteContracts" <?= ($i === 0 ? 'disabled' : '') ?>>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</form>

<!-- 업체 정보 삭제 버튼 -->
<form id="formSoftDelete" method="post"
    action="<?= site_url('company/reside-delete/' . $company['id'] . '?from=' . urlencode($from ?: 'reside')) ?>">
    <?= csrf_field() ?>
</form>

<!-- 계약 정보 선택 삭제 버튼-->
<form id="formDeleteContracts" method="post" action="<?= site_url('contract/delete') ?>">
    <?= csrf_field() ?>
    <input type="hidden" name="company_id" value="<?= esc($company['id']) ?>">
    <input type="hidden" name="from" value="<?= esc($from ?? '') ?>">
</form>

<!-- 파일 교체 확인 모달 -->
<div class="modal fade" id="modalFileReplaceConfirm" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header py-2">
                <h6 class="modal-title">첨부파일 교체</h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="mb-2 small text-muted">기존 파일이 이미 등록되어 있습니다.</div>
                <div class="border rounded p-2 mb-2">
                    <div class="small">기존 파일: <strong id="oldFileName">(없음)</strong></div>
                    <div class="small">새 파일: <strong id="newFileName">(선택됨)</strong></div>
                </div>
                <div>기존 파일을 삭제하고 <span class="font-weight-bold">새 파일로 교체</span>하시겠습니까?</div>
            </div>
            <div class="modal-footer py-2">
                <button type="button" class="btn btn-secondary btn-sm" id="btnFileReplaceCancel" data-dismiss="modal">취소</button>
                <button type="button" class="btn btn-primary btn-sm" id="btnFileReplaceOk">확인</button>
            </div>
        </div>
    </div>
</div>

<?= $this->include('modal/reside_contract_add') ?>
<?= $this->include('modal/reside_contract_end') ?>
<?= $this->include('modal/company_detail') ?>
<?= $this->include('modal/company_delete_confirm') ?>
<?= $this->endSection(); ?>


<?= $this->section('script_add'); ?>
<script src="<?= base_url('js/company/company_detail.js'); ?>"></script>
<script src="<?= base_url('js/company/company_delete.js'); ?>"></script>
<script src="<?= base_url('js/contract/reside_contract_add.js'); ?>"></script>
<script src="<?= base_url('js/company/reside_contract_end.js'); ?>"></script>
<script src="<?= base_url('js/contract/receivable_contract.js'); ?>"></script>
<script src="<?= base_url('js/contract/filter.js'); ?>"></script>
<script src="<?= base_url('js/contract/delete.js'); ?>"></script>
<script src="<?= base_url('js/contract/image_upload.js'); ?>"></script>

<?= $this->endSection(); ?>