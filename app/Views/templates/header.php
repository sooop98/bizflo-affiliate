<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Meta -->
    <meta name="description" content="비즈플로는 공유오피스 운영 관리를 혁신적으로 관리할 수 있는 통합 ERP 솔루션입니다.">
    <meta name="author" content="Bizflo">

    <title><?= isset($title) ? $title : 'Bizflo' ?></title>

    <link rel="icon" href="/img/favicon.png" type="image/png">

    <!-- vendor css -->
    <link href="<?= base_url('assets/lib/font-awesome/css/font-awesome.css'); ?>" rel="stylesheet">
    <link href="<?= base_url('assets/lib/Ionicons/css/ionicons.css'); ?>" rel="stylesheet">
    <link href="<?= base_url('assets/lib/perfect-scrollbar/css/perfect-scrollbar.css'); ?>" rel="stylesheet">
    <link href="<?= base_url('assets/lib/jquery-switchbutton/jquery.switchButton.css'); ?>" rel="stylesheet">
    <link href="<?= base_url('assets/lib/highlightjs/github.css'); ?>" rel="stylesheet">
    <link href="<?= base_url('assets/lib/SpinKit/spinkit.css'); ?>" rel="stylesheet">
    <link href="<?= base_url('assets/lib/select2/css/select2.min.css'); ?>" rel="stylesheet">
    <link href="<?= base_url('assets/lib/jquery-toggles/toggles-full.css'); ?>" rel="stylesheet">
    <link href="<?= base_url('assets/lib/jt.timepicker/jquery.timepicker.css'); ?>" rel="stylesheet">
    <!-- <link href="<?= base_url('assets/lib/spectrum/spectrum.css'); ?>" rel="stylesheet"> -->
    <!-- <link href="<?= base_url('assets/lib/bootstrap-tagsinput/bootstrap-tagsinput.css'); ?>" rel="stylesheet"> -->
    <!-- <link href="<?= base_url('assets/lib/ion.rangeSlider/css/ion.rangeSlider.css'); ?>" rel="stylesheet"> -->
    <!-- <link href="<?= base_url('assets/lib/ion.rangeSlider/css/ion.rangeSlider.skinFlat.css'); ?>" rel="stylesheet"> -->

    <!-- Bracket CSS -->
    <link rel="stylesheet" href="<?= base_url('assets/css/bracket.css'); ?>">

    <!-- common css -->
    <link rel="stylesheet" href="<?= base_url('css/common.css'); ?>">

    <?= $this->renderSection('style_add'); ?>
</head>

<?php
$bodyClass = auth()->loggedIn() ? 'bg-br-primary main' : '';
$registerSuccess = session()->getFlashdata('success') ? 'data-register-success="1"' : '';
$registerFail = session()->getFlashdata('error') ? 'data-register-fail="1"' : '';
?>

<body class="<?= $bodyClass ?>" <?= $registerSuccess ?> <?= $registerFail ?>>
    <div class="loading" id="loading">
        <div class="d-flex">
            <div class="sk-circle">
                <div class="sk-circle1 sk-child"></div>
                <div class="sk-circle2 sk-child"></div>
                <div class="sk-circle3 sk-child"></div>
                <div class="sk-circle4 sk-child"></div>
                <div class="sk-circle5 sk-child"></div>
                <div class="sk-circle6 sk-child"></div>
                <div class="sk-circle7 sk-child"></div>
                <div class="sk-circle8 sk-child"></div>
                <div class="sk-circle9 sk-child"></div>
                <div class="sk-circle10 sk-child"></div>
                <div class="sk-circle11 sk-child"></div>
                <div class="sk-circle12 sk-child"></div>
            </div>
        </div>
    </div>