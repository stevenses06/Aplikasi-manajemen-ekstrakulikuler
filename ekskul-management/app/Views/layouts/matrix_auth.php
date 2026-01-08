<!DOCTYPE html>
<html dir="ltr" lang="id">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($title ?? 'Login') ?></title>
    <link rel="icon" type="image/png" sizes="16x16" href="<?= base_url('matrix/assets/images/favicon.png') ?>">
    <link href="<?= base_url('matrix/dist/css/style.min.css') ?>" rel="stylesheet">
    <style>
        .preloader { display: none !important; }
    </style>
    <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
    <!--[if lt IE 9]>
    <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
    <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
<![endif]-->
</head>
<body>
    <div class="auth-wrapper d-flex no-block justify-content-center align-items-center bg-dark">
        <div class="auth-box bg-dark border-top border-secondary">
            <?= $this->renderSection('content') ?>
        </div>
    </div>

    <script src="<?= base_url('matrix/assets/libs/jquery/dist/jquery.min.js') ?>"></script>
    <script src="<?= base_url('matrix/assets/libs/bootstrap/dist/js/bootstrap.bundle.min.js') ?>"></script>
    <?= $this->renderSection('scripts') ?>
</body>
</html>
