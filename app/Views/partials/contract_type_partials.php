<?php foreach ($contracts as $contract): ?>
  <tr>
    <?php
      $contractTypeLabels = [1 => '신규', 2 => '이전', 3 => '연장', 4 => '재계약', 5 => '종료'];
      $contractTypeClasses = [1 => 'contract-new', 2 => 'contract-extend', 3 => 'contract-prev', 4 => 'contract-renew', 5 => 'contract-end'];
      $type = $contract['contract_type'];
    ?>
    <td>
      <span class="contract-badge <?= esc($contractTypeClasses[$type] ?? '') ?>">
        <?= esc($contractTypeLabels[$type] ?? '-') ?>
      </span>
    </td>
    <td><?= esc($contract['contract_day']) ?></td>
    <td><?= esc($contract['start_contract']) ?></td>
    <td><?= esc($contract['end_contract']) ?></td>
    <td><?= esc($contract['contract_month']) ?>개월</td>
    <td><?= number_format($contract['contract_money']) ?> 원</td>
    <td><?= esc($paymentmethod[$contract['payment_method']] ?? '-') ?></td>
    <td><?= esc($paymentReceipt[$contract['payment_receipt']] ?? '-') ?></td>
    <td><?= esc($contract['payment_day']) ?></td>
    <td><?= esc($salesTypes[$contract['sales_type']] ?? '-') ?></td>
    <td><?= number_format($contract['intro_money']) ?></td>
    <td><?= esc($contract['coalition_company']) ?></td>
  </tr>
<?php endforeach; ?>
