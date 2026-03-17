<?php helper('url'); ?>
<!-- 상단 로고 -->
<div class="br-logo"><a href="<?= site_url('dashboard') ?>"><span>[</span>Bizflo<span>]</span></a></div>
<?php
    // 현재 선택된 조직의 서비스 상태 계산 (기본값 1)
    $curr = $switch['current'] ?? null;
    $serviceIng = 1;

    if ($curr) {
      if (($curr['user_type'] ?? 'M') === 'M') {
        $serviceIng = (int)($switch['head']['service_ing'] ?? 1);
      } else {
        // 선택된 지점의 service_ing 찾기
        $bid = (int)($curr['user_id'] ?? 0);
        $serviceIng = 0;
        foreach (($switch['branches'] ?? []) as $br) {
          if ((int)($br['user_id'] ?? 0) === $bid) {
            $serviceIng = (int)($br['service_ing'] ?? 1);
            break;
          }
        }
      }
    }
    $serviceGateOpen = ($serviceIng === 1);
    ?>
<div class="br-sideleft overflow-y-auto" data-gate-open="<?= $serviceGateOpen ? 1 : 0 ?>" data-lock-modal="#serviceLockModal">
  <label class="sidebar-label pd-x-15 mg-t-20">Navigation</label>
  <div class="br-sideleft-menu">

    <!-- Dashboard -->
    <a href="<?= site_url('dashboard') ?>" class="br-menu-link <?= url_is('dashboard') ? 'active' : '' ?>">
      <div class="br-menu-item">
        <i class="menu-item-icon icon ion-ios-home-outline tx-22"></i>
        <span class="menu-item-label">Dashboard</span>
      </div>
    </a>

    <!-- 계약 업체 관리 (그룹 토글 링크) -->
    <?php $contractsOpen = true; ?>
    <a href="#" class="br-menu-link with-sub <?= $contractsOpen ? 'show-sub' : '' ?>">
      <div class="br-menu-item">
        <i class="fa fa-th-list"></i>
        <span class="menu-item-label">계약 업체 관리</span>
        <i class="menu-item-arrow fa fa-angle-down"></i>
      </div>
    </a>

    <!-- 하위 메뉴 -->
    <ul class="br-menu-sub nav flex-column">
      <li class="nav-item"><a href="<?= site_url('company/reside') ?>" class="nav-link <?= url_is('company/reside*')      ? 'active' : '' ?> menu-requires-service">상주 업체 관리</a></li>
      <li class="nav-item"><a href="<?= site_url('company/virtual') ?>" class="nav-link <?= url_is('company/virtual*')     ? 'active' : '' ?> menu-requires-service">비상주 업체 관리</a></li>
      <li class="nav-item"><a href="<?= site_url('company/monthcont') ?>" class="nav-link <?= url_is('company/monthcont*')     ? 'active' : '' ?> menu-requires-service">당월 신규 업체</a></li>
      <li class="nav-item"><a href="<?= site_url('company/extension') ?>" class="nav-link <?= url_is('company/extension*')   ? 'active' : '' ?> menu-requires-service">연장 업체 관리</a></li>
      <li class="nav-item"><a href="<?= site_url('company/receivable') ?>" class="nav-link <?= url_is('company/receivable*')  ? 'active' : '' ?> menu-requires-service">미수 업체 관리</a></li>
      <li class="nav-item"><a href="<?= site_url('company/terminated') ?>" class="nav-link <?= url_is('company/terminated*')  ? 'active' : '' ?> menu-requires-service">종료 업체 관리</a></li>
    </ul>

    <!-- 운영 관리 (그룹 토글 링크) -->
    <?php $contractsOpen = true; ?>
    <a href="#" class="br-menu-link with-sub <?= $contractsOpen ? 'show-sub' : '' ?>">
      <div class="br-menu-item">
        <i class="fa fa-edit"></i>
        <span class="menu-item-label">운영 관리</span>
        <i class="menu-item-arrow fa fa-angle-down"></i>
      </div>
    </a>

    <!-- 하위 메뉴 -->
    <ul class="br-menu-sub nav flex-column">
      <li class="nav-item"><a href="<?= site_url('ops/supply') ?>" class="nav-link <?= url_is('ops/supply*')      ? 'active' : '' ?> menu-requires-service">공급가액 명세서</a></li>
      <li class="nav-item"><a href="<?= site_url('operation/manage') ?>" class="nav-link <?= (url_is('operation/manage') || url_is('operation/manage/*')) ? 'active' : '' ?>">본사/지점 관리</a></li>
    </ul>
  </div>
</div>

<!-- 서비스 연장 안내 모달 -->
<div class="modal fade" id="serviceLockModal" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h6 class="modal-title">서비스 이용 안내</h6>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        현재 선택된 본사/지점은 <strong>서비스 중</strong> 상태가 아닙니다.<br>
        <span class="tx-gray-700">서비스 연장 후 이용 가능한 메뉴입니다.</span>
      </div>
      <div class="modal-footer">
        <a href="<?= site_url('operation/manage') ?>" class="btn btn-primary">연장 페이지로 이동</a>
        <button type="button" class="btn btn-secondary" data-dismiss="modal">닫기</button>
      </div>
    </div>
  </div>
</div>