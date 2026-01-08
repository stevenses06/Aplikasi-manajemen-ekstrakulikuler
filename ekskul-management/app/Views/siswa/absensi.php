<?= $this->extend('layouts/matrix') ?>

<?= $this->section('content') ?>
<div class="page-breadcrumb">
    <div class="row">
        <div class="col-12 d-flex no-block align-items-center">
            <h4 class="page-title">Data Absensi</h4>
            <div class="ms-auto text-end">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?= base_url('/dashboard') ?>">Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Absensi</li>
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
                    <h5 class="card-title">Riwayat Absensi - <?= esc($siswa['nama_lengkap']) ?></h5>
                    
                    <?php if (empty($absensi)): ?>
                        <div class="alert alert-info">
                            <i class="mdi mdi-information"></i> Belum ada data absensi.
                        </div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-striped table-bordered">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Tanggal</th>
                                        <th>Ekstrakurikuler</th>
                                        <th>Hari</th>
                                        <th>Waktu</th>
                                        <th>Status</th>
                                        <th>Keterangan</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $no = 1; foreach ($absensi as $row): ?>
                                    <tr>
                                        <td><?= $no++ ?></td>
                                        <td><?= date('d/m/Y', strtotime($row['tanggal'])) ?></td>
                                        <td><?= esc($row['nama_ekskul'] ?? '-') ?></td>
                                        <td><?= esc(ucfirst($row['hari'] ?? '-')) ?></td>
                                        <td>
                                            <?php 
                                            if ($row['jam_mulai'] && $row['jam_selesai']) {
                                                echo date('H:i', strtotime($row['jam_mulai'])) . ' - ' . date('H:i', strtotime($row['jam_selesai']));
                                            } else {
                                                echo '-';
                                            }
                                            ?>
                                        </td>
                                        <td>
                                            <?php
                                            $statusClass = '';
                                            switch($row['status']) {
                                                case 'hadir': $statusClass = 'badge-success'; break;
                                                case 'izin': $statusClass = 'badge-warning'; break;
                                                case 'sakit': $statusClass = 'badge-info'; break;
                                                case 'alpa': $statusClass = 'badge-danger'; break;
                                                default: $statusClass = 'badge-secondary';
                                            }
                                            ?>
                                            <span class="badge <?= $statusClass ?>"><?= ucfirst($row['status']) ?></span>
                                        </td>
                                        <td><?= esc($row['keterangan'] ?? '-') ?></td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
