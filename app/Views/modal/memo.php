<div class="custom-modal" id="memoModal" tabindex="-1" role="dialog" aria-labelledby="memoModalLabel">
    <div class="custom-modal-dialog" role="document">
        <form id="memoForm" method="post" action="/Company/updateMemo">
            <?= csrf_field() ?>
            <div class="custom-modal-content">
                <div class="custom-modal-header">
                    <h5 class="custom-modal-title" id="memoModalLabel">메모</h5>
                </div>
                <div class="custom-modal-body">
                    <textarea id="memoText" name="memo" class="form-control"
                        rows="5"><?= esc($row['memo'] ?? '') ?></textarea>

                    <div class="text-right mt-2">
                        <small><span id="memoCharCount">0</span> / 50,000자</small>
                    </div>
                    <input type="hidden" id="memoCompanyId" name="company_id" value="<?= esc($row['id'] ?? '') ?>">
                </div>
                <div class="custom-modal-footer">
                    <button type="submit" class="btn btn-primary">저장</button>
                    <button type="button" class="btn btn-secondary" id="cancelMemoBtn">취소</button>
                </div>
            </div>
        </form>
    </div>
</div>