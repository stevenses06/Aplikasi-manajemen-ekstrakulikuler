<?= $this->extend('layouts/matrix') ?>

<?= $this->section('content') ?>
<div class="page-breadcrumb">
    <div class="row">
        <div class="col-12 d-flex no-block align-items-center">
            <h4 class="page-title">Data Nilai</h4>
            <div class="ms-auto text-end">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?= base_url('/dashboard') ?>">Home</a></li>
                        <li class="breadcrumb-item"><a href="<?= base_url('/siswa/nilai') ?>">Nilai</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Daftar Nilai</li>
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
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="card-title">Nilai Ekstrakurikuler - <?= esc($siswa['nama_lengkap']) ?></h5>
                        <a href="<?= base_url('/siswa/cetak-nilai') ?>" class="btn btn-primary" target="_blank">
                            <i class="mdi mdi-printer"></i> Cetak Nilai
                        </a>
                    </div>
                    
                    <?php if (empty($nilai)): ?>
                        <div class="alert alert-info">
                            <i class="mdi mdi-information"></i> Belum ada data nilai.
                        </div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-striped table-bordered">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Ekstrakurikuler</th>
                                        <th>Hari</th>
                                        <th>Waktu</th>
                                        <th>Nilai</th>
                                        <th>Predikat</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $no = 1; $totalNilai = 0; foreach ($nilai as $row): ?>
                                    <?php $totalNilai += $row['nilai']; ?>
                                    <tr>
                                        <td><?= $no++ ?></td>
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
                                        <td><?= $row['nilai'] ?></td>
                                        <td>
                                            <?php
                                            $predikat = '';
                                            if ($row['nilai'] >= 90) $predikat = 'A';
                                            elseif ($row['nilai'] >= 80) $predikat = 'B';
                                            elseif ($row['nilai'] >= 70) $predikat = 'C';
                                            elseif ($row['nilai'] >= 60) $predikat = 'D';
                                            else $predikat = 'E';
                                            ?>
                                            <span class="badge <?= $predikat === 'A' ? 'badge-success' : ($predikat === 'B' ? 'badge-info' : 'badge-warning') ?>"><?= $predikat ?></span>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                                <tfoot>
                                    <tr class="table-primary">
                                        <td colspan="4"><strong>Rata-rata</strong></td>
                                        <td><strong><?= round($totalNilai / count($nilai), 2) ?></strong></td>
                                        <td>
                                            <?php
                                            $rataRata = $totalNilai / count($nilai);
                                            $predikatRata = '';
                                            if ($rataRata >= 90) $predikatRata = 'A';
                                            elseif ($rataRata >= 80) $predikatRata = 'B';
                                            elseif ($rataRata >= 70) $predikatRata = 'C';
                                            elseif ($rataRata >= 60) $predikatRata = 'D';
                                            else $predikatRata = 'E';
                                            ?>
                                            <strong><?= $predikatRata ?></strong>
                                        </td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
