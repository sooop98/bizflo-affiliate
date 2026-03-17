<div class="modal fade" id="modalEndContract" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document">
    <form id="formEndContract" method="post" action="<?= site_url('contract/end') ?>">
      <?= csrf_field() ?>
        <input type="hidden" name="company_id" value="<?= esc($company['id']) ?>">
        <input type="hidden" name="contract_id" value="<?= esc($latestContract['contract_id'] ?? '') ?>">
        <input type="hidden" name="contract_day" value="<?= esc($latestContract['contract_day'] ?? '') ?>">
        <input type="hidden" name="contract_month" value="<?= esc($latestContract['contract_month'] ?? '') ?>">
        <input type="hidden" name="contract_money" value="<?= esc($latestContract['contract_money'] ?? '') ?>">
        <input type="hidden" name="payment_method" value="<?= esc($latestContract['payment_method'] ?? '') ?>">
        <input type="hidden" name="payment_day" value="<?= esc($latestContract['payment_day'] ?? '') ?>">
        <input type="hidden" name="payment_receipt" value="<?= esc($latestContract['payment_receipt'] ?? '') ?>">
        <input type="hidden" name="document_type" value="<?= esc($latestContract['document_type'] ?? '') ?>">
        <input type="hidden" name="document_file" value="<?= esc($latestContract['document_file'] ?? '') ?>">
        <input type="hidden" name="sales_type" value="<?= esc($latestContract['sales_type'] ?? '') ?>">
        <input type="hidden" name="coalition_company" value="<?= esc($latestContract['coalition_company'] ?? '') ?>">
        <input type="hidden" name="intro_money" value="<?= esc($latestContract['intro_money'] ?? '') ?>">

      <div class="modal-content">
        <div class="modal-header">
          <h6 class="modal-title">계약 종료 처리</h6>
          <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
        </div>

        <div class="modal-body">
          <p class="tx-bold">종료할 계약의 만료일을 설정해주세요.</p>
          
          <div class="form-group d-flex gap-2">
            <input type="text" class="form-control" value="<?= esc($latestContract['start_contract'] ?? '-') ?>" readonly>
            <input type="hidden" name="start_contract" value="<?= esc($latestContract['start_contract'] ?? '') ?>">
            <input type="date" class="form-control" name="end_contract" required>
          </div>

          <div class="form-group">
            <label>종료 사유 (선택 사항)</label>
            <textarea name="end_reason" class="form-control" rows="3" placeholder="종료 사유를 입력하세요..."></textarea>
          </div>
        </div>

        <div class="modal-footer">
          <button type="submit" class="btn btn-danger">종료 처리</button>
          <button type="button" class="btn btn-secondary" data-dismiss="modal">취소</button>
        </div>
      </div>
    </form>
  </div>
</div>
