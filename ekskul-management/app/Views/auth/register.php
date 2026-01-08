<?= $this->extend('layouts/matrix_auth') ?>

<?= $this->section('content') ?>
<div class="text-center pt-3 pb-3">
    <span class="db">
        <h3 class="text-white font-weight-bold">Ekskul Sekolah</h3>
    </span>
</div>

<?php if (session()->getFlashdata('error')): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <?= session()->getFlashdata('error') ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>

<form class="form-horizontal mt-3" method="post" action="<?= base_url('/register') ?>">
    <div class="row pb-4">
        <div class="col-12">
            <div class="input-group mb-3">
                <div class="input-group-prepend">
                    <span class="input-group-text bg-info text-white h-100"><i class="ti-user"></i></span>
                </div>
                <input type="text" class="form-control form-control-lg" name="nama_lengkap" 
                       placeholder="Nama Lengkap" value="<?= old('nama_lengkap') ?>" required>
            </div>
            
            <div class="input-group mb-3">
                <div class="input-group-prepend">
                    <span class="input-group-text bg-primary text-white h-100"><i class="ti-id-badge"></i></span>
                </div>
                <input type="text" class="form-control form-control-lg" name="username" 
                       placeholder="Username" value="<?= old('username') ?>" required>
            </div>

            <div class="input-group mb-3">
                <div class="input-group-prepend">
                    <span class="input-group-text bg-warning text-white h-100"><i class="ti-lock"></i></span>
                </div>
                <input type="password" class="form-control form-control-lg" name="password" 
                       placeholder="Password (min. 6 karakter)" required>
            </div>

            <div class="input-group mb-3">
                <div class="input-group-prepend">
                    <span class="input-group-text bg-success text-white h-100"><i class="ti-settings"></i></span>
                </div>
                <select name="role" class="form-control form-control-lg" required>
                    <option value="">Pilih Role</option>
                    <option value="siswa" <?= old('role') == 'siswa' ? 'selected' : '' ?>>Siswa</option>
                    <option value="guru" <?= old('role') == 'guru' ? 'selected' : '' ?>>Guru</option>
                    <option value="instruktur" <?= old('role') == 'instruktur' ? 'selected' : '' ?>>Instruktur</option>
                </select>
            </div>
        </div>
    </div>

    <div class="row border-top border-secondary">
        <div class="col-12">
            <div class="form-group">
                <div class="pt-3 d-grid gap-2">
                    <button class="btn btn-info btn-lg" type="submit">Daftar Sekarang</button>
                    <a href="<?= base_url('login') ?>" class="btn btn-outline-light btn-sm">Sudah punya akun? Login</a>
                </div>
            </div>
        </div>
    </div>
</form>

<div class="text-center mt-3">
    <a href="<?= base_url('/beranda') ?>" class="text-muted small">Kembali ke beranda</a>
</div>
<?= $this->endSection() ?>
