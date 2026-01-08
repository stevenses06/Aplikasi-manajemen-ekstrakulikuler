<?= $this->extend('layouts/matrix_auth') ?>

<?= $this->section('content') ?>
<div class="text-center pt-3 pb-3">
    <span class="db">
        <h3 class="text-white font-weight-bold">Ekskul Sekolah</h3>
    </span>
</div>

<?php if (session()->getFlashdata('error')): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <?= esc(session()->getFlashdata('error')) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>

<?php if (session()->getFlashdata('success')): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <?= esc(session()->getFlashdata('success')) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>

<form class="form-horizontal mt-3" method="post" action="<?= base_url('/login') ?>">
    <div class="row pb-4">
        <div class="col-12">
            <div class="input-group mb-3">
                <div class="input-group-prepend">
                    <span class="input-group-text bg-success text-white h-100"><i class="ti-user"></i></span>
                </div>
                <input type="text" class="form-control form-control-lg" name="username" placeholder="Username" value="<?= old('username') ?>" required>
            </div>
            <div class="input-group mb-3">
                <div class="input-group-prepend">
                    <span class="input-group-text bg-warning text-white h-100"><i class="ti-pencil"></i></span>
                </div>
                <input type="password" class="form-control form-control-lg" name="password" placeholder="Password" required>
            </div>
        </div>
    </div>

    <div class="row border-top border-secondary">
        <div class="col-12">
            <div class="form-group">
                <div class="pt-3 d-grid gap-2">
                    <button class="btn btn-success btn-lg" type="submit">Login</button>
                    <a href="<?= base_url('register') ?>" class="btn btn-outline-light btn-sm">Belum punya akun? Daftar</a>
                </div>
            </div>
        </div>
    </div>
</form>

<div class="text-center mt-3">
    <a href="<?= base_url('/beranda') ?>" class="text-muted small">Kembali ke beranda</a>
</div>

<div class="text-center mt-4 small text-muted">
    <strong>Akun Demo:</strong><br>
    admin/admin123 | guru/guru123<br>
    instruktur/instruktur123 | siswa/siswa123
</div>
<?= $this->endSection() ?>
