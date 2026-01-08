<?= $this->extend('layouts/matrix') ?>

<?= $this->section('content') ?>
<div class="page-breadcrumb">
    <div class="row">
        <div class="col-12 d-flex no-block align-items-center">
            <h4 class="page-title">Daftar Ekstrakurikuler</h4>
            <div class="ms-auto text-end">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?= base_url('/dashboard') ?>">Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Ekstrakurikuler</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</div>

<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Daftar Ekstrakurikuler Tersedia</h5>
                    <p class="text-muted">Berikut adalah daftar ekstrakurikuler yang tersedia untuk semester ini:</p>
                    
                    <?php if (empty($ekskul)): ?>
                        <div class="alert alert-info">
                            <i class="mdi mdi-information"></i> Belum ada data ekstrakurikuler.
                        </div>
                    <?php else: ?>
                        <div class="row">
                            <?php foreach ($ekskul as $row): ?>
                            <div class="col-lg-4 col-md-6 mb-4">
                                <div class="card border-primary">
                                    <div class="card-header bg-primary text-white">
                                        <h6 class="mb-0"><?= esc($row['nama_ekskul']) ?></h6>
                                    </div>
                                    <div class="card-body">
                                        <p class="card-text">
                                            <strong>Instruktur:</strong> <?= esc($row['nama_instruktur']) ?><br>
                                            <strong>Hari:</strong> <?= esc($row['hari']) ?><br>
                                            <strong>Waktu:</strong> <?= esc($row['waktu']) ?><br>
                                            <strong>Tempat:</strong> <?= esc($row['tempat'] ?? '-') ?>
                                        </p>
                                        <?php if (!empty($row['deskripsi'])): ?>
                                            <small class="text-muted"><?= esc($row['deskripsi']) ?></small>
                                        <?php endif; ?>
                                    </div>
                                    <div class="card-footer">
                                        <button class="btn btn-sm btn-outline-primary" disabled>
                                            <i class="mdi mdi-check"></i> Terdaftar
                                        </button>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
