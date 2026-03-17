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

		<!-- Bracket CSS -->
		<link rel="stylesheet" href="<?= base_url('assets/css/bracket.css'); ?>">
	</head>

	<body class="pos-relative">

<?= $this->renderSection('content'); ?> <!-- 개별 페이지의 콘텐츠 -->

    <script src="<?= base_url('assets/lib/jquery/jquery.js'); ?>"></script>
    <script src="<?= base_url('assets/lib/popper.js/popper.js'); ?>"></script>
    <script src="<?= base_url('assets/lib/bootstrap/bootstrap.js'); ?>"></script>

  </body>
</html>
