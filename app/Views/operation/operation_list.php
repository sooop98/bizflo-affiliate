<?= $this->extend('layouts/main_layout'); ?>
<?= $this->section('content'); ?>
<?= $this->section('style_add'); ?>
<link rel="stylesheet" href="<?= base_url('css/operation/list.css'); ?>">
<?= $this->endSection() ?>
<div class="pd-30">
  <h2 class="tx-gray-800 mg-b-10">본사/지점 관리</h2>
</div>

<div class="br-pagebody pd-x-20 pd-sm-x-30">

  <!-- 검색 -->
  <div class="d-flex justify-content-between align-items-center mb-3">
    <form method="get" class="d-flex align-items-center">
      <div class="input-group operation-search">
        <input type="text" name="keyword" value="<?= esc($keyword) ?>" class="form-control" placeholder="검색어를 입력하세요.">
        <div class="input-group-append search-btn">
          <button class="btn btn-primary" type="submit">검색</button>
          <a href="<?= current_url() ?>" class="btn btn-outline-secondary">초기화</a>
        </div>
      </div>
    </form>

    <!-- 본사일 때만 추가 버튼 노출 -->
    <?php if (!empty($isHeadContext) && $isHeadContext): ?>  
      <a href="<?= site_url('operation/registerOperation') ?>"
        class="btn btn-purple mg-l-10">
        + 직영점 추가
      </a>
    <?php endif; ?>
  </div>

  <div class="br-section-wrapper">
    <div class="table-wrapper">
      <table class="table table-bordered table-hover">
        <thead class="thead-light operation-head">
          <tr class="text-center">
            <th>No.</th>
            <th>본사/직영점명</th>
            <th>ID</th>
            <th>주소</th>
            <th>담당자1</th>
            <th>담당자2</th>
            <th>서비스</th>
            <th>만료일</th>
            <th>서비스 연장</th>
          </tr>
        </thead>
        <tbody>
        <?php if (empty($groups)): ?>
          <tr><td colspan="9" class="text-center">데이터가 없습니다.</td></tr>
        <?php else: ?>
          <?php foreach ($groups as $g): ?>
            <?php 
              $hq = $g['hq']; 
              $showHq  = $g['show_hq'] ?? true;
            ?>

            <?php if ($showHq): ?> 
            <!-- 본사 행: No 칸에 "본사" -->
            <tr>
              <td class="text-center tx-bold">본사</td>
              <td class="tx-bold"><?= esc($hq['business_name'] ?? '-') ?></td>
              <td><?= esc($hq['user_login'] ?? '-') ?></td>
              <td><?= esc($hq['address'] ?? '-') ?></td>
              <td>
                <?= esc($hq['staff1_name'] ?? '-') ?><br>
                <small><?= esc($hq['staff1_mobile'] ?? '-') ?></small><br>
                <small><?= esc($hq['staff1_email'] ?? '-') ?></small>
              </td>
              <td>
                <?= esc($hq['staff2_name'] ?? '-') ?><br>
                <small><?= esc($hq['staff2_mobile'] ?? '-') ?></small><br>
                <small><?= esc($hq['staff2_email'] ?? '-') ?></small>
              </td>
              <td class="text-center">
                <?php
                  $svc = (string)($hq['service_ing'] ?? '1');
                  $svcText  = ['0'=>'이용중지','1'=>'서비스 중','2'=>'입금대기'][$svc] ?? '-';
                ?>
                <span><?= $svcText ?></span>
              </td>
              <td class="text-center">
                <?php $ex = $hq['expire_day'] ?? null; $remain = $hq['remain_days']; ?>
                <?= $ex ? esc(date('y.m.d', strtotime($ex))) : '-' ?>
                <?php if ($ex): ?>
                  <div><small>(<?= $remain>=0 ? $remain.'일 남음' : (abs($remain).'일 지남') ?>)</small></div>
                <?php endif; ?>
              </td>
              <td class="text-center">
                <?php $hqUid = (int)($hq['user_id'] ?? 0); ?>
                <?php if ($hqUid > 0): ?>
                  <a class="btn btn-purple mg-l-10"
                    href="<?= site_url('operation/extend?uid='.$hqUid.'&type=M') ?>">
                    연장 신청
                  </a>
                <?php else: ?>
                  <span class="tx-gray-500">-</span>
                <?php endif; ?>
              </td>
            </tr>
            <?php endif; ?>
            
            <!-- 지점들: No는 1부터 -->
            <?php if (!empty($g['branches'])): ?>
              <?php $i = 1; foreach ($g['branches'] as $br): ?>
                <tr>
                  <td class="text-center"><?= $i++ ?></td> <!-- 1부터 증가 -->
                  <td><?= esc($br['business_name'] ?? '-') ?></td>
                  <td><?= esc($br['user_login'] ?? '-') ?></td>
                  <td><?= esc($br['address'] ?? '-') ?></td>
                  <td>
                    <?= esc($br['staff1_name'] ?? '-') ?><br>
                    <small><?= esc($br['staff1_mobile'] ?? '-') ?></small><br>
                    <small><?= esc($br['staff1_email'] ?? '-') ?></small>
                  </td>
                  <td>
                    <?= esc($br['staff2_name'] ?? '-') ?><br>
                    <small><?= esc($br['staff2_mobile'] ?? '-') ?></small><br>
                    <small><?= esc($br['staff2_email'] ?? '-') ?></small>
                  </td>
                  <td class="text-center">
                    <?php
                      $svc = (string)($br['service_ing'] ?? '1');
                      $svcText  = ['0'=>'이용중지','1'=>'서비스 중','2'=>'입금대기'][$svc] ?? '-';
                    ?>
                    <span><?= $svcText ?></span>
                  </td>
                  <td class="text-center">
                    <?php $ex = $br['expire_day'] ?? null; $remain = $br['remain_days']; ?>
                    <?= $ex ? esc(date('y.m.d', strtotime($ex))) : '-' ?>
                    <?php if ($ex): ?>
                      <div><small>(<?= $remain>=0 ? $remain.'일 남음' : (abs($remain).'일 지남') ?>)</small></div>
                    <?php endif; ?>
                  </td>
                  <td class="text-center">
                    <?php $brUid = (int)($br['user_id'] ?? 0); ?>
                    <?php if ($brUid > 0): ?>
                      <a class="btn btn-purple mg-l-10"
                        href="<?= site_url('operation/extend?uid='.$brUid.'&type=S') ?>">
                        연장 신청
                      </a>
                    <?php else: ?>
                      <span class="tx-gray-500">-</span>
                    <?php endif; ?>
                  </td>
                </tr>
              <?php endforeach; ?>
            <?php endif; ?>

          <?php endforeach; ?>
        <?php endif; ?>
        </tbody>
      </table>
    </div>

    <div class="dataTables_paginate paging_simple_numbers">
      <?= $pager->links('default', 'pagenation') ?>
    </div>
  </div>
</div>

<?= $this->endSection(); ?>
