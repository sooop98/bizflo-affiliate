<!-- ########## START: HEAD PANEL ########## -->
<div class="br-header">
  <div class="br-header-left">
    <div class="navicon-left navicon-menu hidden-md-down"><a id="btnLeftMenu" href=""><i class="icon ion-navicon-round"></i></a></div>
    <div class="navicon-left navicon-menu-mobile hidden-lg-up"><a id="btnLeftMenuMobile" href=""><i class="icon ion-navicon-round"></i></a></div>
  </div><!-- br-header-left -->
  <div class="br-header-right">
    <nav class="nav select-nav">
      <?php if (!empty($switch['head'])): ?>
        <select id="switchSelect" class="form-control select-operation">
          <?php
            $curr = $switch['current'];
            $head = $switch['head'];
            $branches = $switch['branches'] ?? [];
            $sel = fn($t,$id) => ($curr && $curr['user_type']===$t && (int)$curr['user_id']===(int)$id) ? 'selected' : '';
          ?>
          <option value="M:<?= (int)$head['user_id'] ?>" <?= $sel('M',$head['user_id']) ?>>
              <?= esc($head['business_name'] ?? '-') ?>
          </option>
          <?php foreach ($branches as $br): ?>
            <option value="S:<?= (int)$br['user_id'] ?>" <?= $sel('S',$br['user_id']) ?>>
              <?= esc($br['business_name'] ?? '-') ?>
            </option>
          <?php endforeach; ?>
        </select>
      <?php endif; ?>

      <div class="dropdown">
        <a href="" class="nav-link nav-link-profile" data-toggle="dropdown">
          <span class="logged-name hidden-md-down tx-black"><?= auth()->user()->username ?></span>
        </a>
        <div class="dropdown-menu dropdown-menu-header wd-200">
          <ul class="list-unstyled user-profile-nav">
            <!-- <li><a href=""><i class="icon ion-ios-person"></i> 정보 수정</a></li> -->
            <li><a href="/logout"><i class="icon ion-power"></i> 로그아웃</a></li>
          </ul>
        </div><!-- dropdown-menu -->
      </div><!-- dropdown -->
    </nav>
  </div><!-- br-header-right -->
</div><!-- br-header -->
<!-- ########## END: HEAD PANEL ########## -->
 <form id="switchPostForm" method="post" action="<?= site_url('switch/change') ?>" class="d-none">
  <?= csrf_field() ?>
  <input type="hidden" name="target" id="switchTargetHidden">
</form>