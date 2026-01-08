<?= $this->extend('layouts/matrix') ?>

<?= $this->section('content') ?>
<style>
    .clickable-card {
        transition: transform 0.2s ease-in-out, box-shadow 0.2s ease-in-out;
        cursor: pointer;
    }
    .clickable-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.19);
    }
    .text-decoration-none {
        text-decoration: none !important;
    }
</style>
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title">Dashboard</h4>
                <p class="text-muted mb-0">Selamat datang, <?= esc($nama_lengkap ?: $username) ?> (<?= esc($role) ?>)</p>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Menu sesuai Hak Akses</h5>

                <div class="row">
                    <?php if ($role === 'siswa'): ?>
                        <div class="col-md-6 col-lg-3">
                            <a href="<?= base_url('/siswa/absensi') ?>" class="text-decoration-none">
                                <div class="card card-hover clickable-card">
                                    <div class="box bg-cyan text-center">
                                        <h1 class="font-light text-white"><i class="mdi mdi-calendar-check"></i></h1>
                                        <h6 class="text-white">Lihat Absen</h6>
                                    </div>
                                </div>
                            </a>
                        </div>
                        <div class="col-md-6 col-lg-3">
                            <a href="<?= base_url('/siswa/nilai') ?>" class="text-decoration-none">
                                <div class="card card-hover clickable-card">
                                    <div class="box bg-success text-center">
                                        <h1 class="font-light text-white"><i class="mdi mdi-book-open"></i></h1>
                                        <h6 class="text-white">Lihat Nilai</h6>
                                    </div>
                                </div>
                            </a>
                        </div>
                        <div class="col-md-6 col-lg-3">
                            <a href="<?= base_url('/siswa/cetak-nilai') ?>" class="text-decoration-none" target="_blank">
                                <div class="card card-hover clickable-card">
                                    <div class="box bg-warning text-center">
                                        <h1 class="font-light text-white"><i class="mdi mdi-printer"></i></h1>
                                        <h6 class="text-white">Cetak Nilai</h6>
                                    </div>
                                </div>
                            </a>
                        </div>
                        <div class="col-md-6 col-lg-3">
                            <a href="<?= base_url('/siswa/daftar-ekskul') ?>" class="text-decoration-none">
                                <div class="card card-hover clickable-card">
                                    <div class="box bg-danger text-center">
                                        <h1 class="font-light text-white"><i class="mdi mdi-playlist-plus"></i></h1>
                                        <h6 class="text-white">Daftar Ekskul</h6>
                                    </div>
                                </div>
                            </a>
                        </div>
                    <?php elseif ($role === 'instruktur'): ?>
                        <div class="col-md-6 col-lg-3">
                            <a href="<?= base_url('/instruktur/absensi') ?>" class="text-decoration-none">
                                <div class="card card-hover clickable-card">
                                    <div class="box bg-cyan text-center">
                                        <h1 class="font-light text-white"><i class="mdi mdi-clipboard-check"></i></h1>
                                        <h6 class="text-white">Absensi</h6>
                                    </div>
                                </div>
                            </a>
                        </div>
                        <div class="col-md-6 col-lg-3">
                            <a href="<?= base_url('/instruktur/nilai') ?>" class="text-decoration-none">
                                <div class="card card-hover clickable-card">
                                    <div class="box bg-success text-center">
                                        <h1 class="font-light text-white"><i class="mdi mdi-pencil"></i></h1>
                                        <h6 class="text-white">Input Nilai</h6>
                                    </div>
                                </div>
                            </a>
                        </div>
                        <div class="col-md-6 col-lg-3">
                            <a href="<?= base_url('/instruktur/cetak-nilai') ?>" class="text-decoration-none" target="_blank">
                                <div class="card card-hover clickable-card">
                                    <div class="box bg-warning text-center">
                                        <h1 class="font-light text-white"><i class="mdi mdi-printer"></i></h1>
                                        <h6 class="text-white">Cetak Nilai</h6>
                                    </div>
                                </div>
                            </a>
                        </div>
                        <div class="col-md-6 col-lg-3">
                            <a href="<?= base_url('/instruktur/registrasi-ekskul') ?>" class="text-decoration-none">
                                <div class="card card-hover clickable-card">
                                    <div class="box bg-danger text-center">
                                        <h1 class="font-light text-white"><i class="mdi mdi-account-multiple"></i></h1>
                                        <h6 class="text-white">Registrasi Ekskul</h6>
                                    </div>
                                </div>
                            </a>
                        </div>
                    <?php elseif ($role === 'guru'): ?>
                        <div class="col-md-6 col-lg-3">
                            <a href="<?= base_url('/guru/lihat-ekskul-siswa') ?>" class="text-decoration-none">
                                <div class="card card-hover clickable-card">
                                    <div class="box bg-cyan text-center">
                                        <h1 class="font-light text-white"><i class="mdi mdi-account-search"></i></h1>
                                        <h6 class="text-white">Lihat Ekskul Siswa</h6>
                                    </div>
                                </div>
                            </a>
                        </div>
                        <div class="col-md-6 col-lg-3">
                            <a href="<?= base_url('/guru/input-master') ?>" class="text-decoration-none">
                                <div class="card card-hover clickable-card">
                                    <div class="box bg-success text-center">
                                        <h1 class="font-light text-white"><i class="mdi mdi-school"></i></h1>
                                        <h6 class="text-white">Input Kelas/Jurusan/Rombel</h6>
                                    </div>
                                </div>
                            </a>
                        </div>
                    <?php elseif ($role === 'admin'): ?>
                        <div class="col-md-6 col-lg-3">
                            <a href="<?= base_url('/admin/dashboard') ?>" class="text-decoration-none">
                                <div class="card card-hover clickable-card">
                                    <div class="box bg-danger text-center">
                                        <h1 class="font-light text-white"><i class="mdi mdi-shield-account"></i></h1>
                                        <h6 class="text-white">Admin (All)</h6>
                                    </div>
                                </div>
                            </a>
                        </div>
                        <div class="col-md-6 col-lg-3">
                            <a href="<?= base_url('/admin/master-data') ?>" class="text-decoration-none">
                                <div class="card card-hover clickable-card">
                                    <div class="box bg-cyan text-center">
                                        <h1 class="font-light text-white"><i class="mdi mdi-database"></i></h1>
                                        <h6 class="text-white">Master Data</h6>
                                    </div>
                                </div>
                            </a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
