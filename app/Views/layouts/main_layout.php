<?= $this->include('templates/header'); ?>

<?= $this->include('templates/left_panel'); ?>

<?= $this->include('templates/head_panel'); ?>

<!-- ########## START: MAIN PANEL ########## -->
<div class="br-mainpanel">

<?= $this->renderSection('content'); ?> <!-- 개별 페이지의 콘텐츠 -->

<footer class="br-footer">
    <div class="footer-left">
        <div class="mg-b-2">Copyright &copy; 2025. Bizflo. All Rights Reserved.</div>
        <div>Attentively and carefully made by DaonSNC.</div>
    </div>
</footer>

</div><!-- br-mainpanel -->
<!-- ########## END: MAIN PANEL ########## -->

<?= $this->include('templates/footer'); ?>