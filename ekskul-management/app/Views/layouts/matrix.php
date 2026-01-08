<!DOCTYPE html>
<html dir="ltr" lang="id">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($title ?? 'Dashboard') ?></title>
    <link rel="icon" type="image/png" sizes="16x16" href="<?= base_url('matrix/assets/images/favicon.png') ?>">
    <link href="<?= base_url('matrix/assets/libs/flot/css/float-chart.css') ?>" rel="stylesheet">
    <link href="<?= base_url('matrix/dist/css/style.min.css') ?>" rel="stylesheet">
    <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
    <!--[if lt IE 9]>
    <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
    <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
<![endif]-->
</head>
<body>
    <div class="preloader">
        <div class="lds-ripple">
            <div class="lds-pos"></div>
            <div class="lds-pos"></div>
        </div>
    </div>
    <div id="main-wrapper" data-layout="vertical" data-navbarbg="skin5" data-sidebartype="full" data-sidebar-position="absolute" data-header-position="absolute" data-boxed-layout="full">
        <?= $this->include('layouts/partials/matrix_topbar') ?>
        <?= $this->include('layouts/partials/matrix_sidebar') ?>

        <div class="page-wrapper">
            <div class="container-fluid">
                <?= $this->renderSection('content') ?>
            </div>
        </div>
    </div>

    <script src="<?= base_url('matrix/assets/libs/jquery/dist/jquery.min.js') ?>"></script>
    <script src="<?= base_url('matrix/assets/libs/bootstrap/dist/js/bootstrap.bundle.min.js') ?>"></script>
    <script src="<?= base_url('matrix/assets/libs/perfect-scrollbar/dist/perfect-scrollbar.jquery.min.js') ?>"></script>
    <script src="<?= base_url('matrix/assets/extra-libs/sparkline/sparkline.js') ?>"></script>
    <script src="<?= base_url('matrix/dist/js/waves.js') ?>"></script>
    <script src="<?= base_url('matrix/dist/js/sidebarmenu.js') ?>"></script>
    <script src="<?= base_url('matrix/dist/js/custom.min.js') ?>"></script>
    <script>
        $(window).on('load', function() {
            setTimeout(function() {
                $('.preloader').fadeOut();
            }, 100);
        });
    </script>
    <?= $this->renderSection('scripts') ?>
</body>
</html>
