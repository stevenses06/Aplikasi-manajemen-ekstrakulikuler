<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Cetak Nilai - <?= esc($siswa['nama_lengkap']) ?></title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            line-height: 1.6;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #000;
            padding-bottom: 20px;
        }
        .header h2 {
            margin: 0;
            color: #000;
        }
        .header h3 {
            margin: 5px 0;
            color: #666;
        }
        .student-info {
            margin-bottom: 20px;
        }
        .student-info strong {
            display: inline-block;
            width: 120px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        table, th, td {
            border: 1px solid #000;
        }
        th, td {
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f0f0f0;
            font-weight: bold;
            text-align: center;
        }
        td:nth-child(5), td:nth-child(6) {
            text-align: center;
        }
        .footer {
            margin-top: 50px;
            text-align: right;
        }
        .signature {
            display: inline-block;
            text-align: center;
            margin-left: 50px;
        }
        .signature-line {
            border-bottom: 1px solid #000;
            width: 200px;
            margin-top: 50px;
        }
        @media print {
            body { margin: 0; }
            .no-print { display: none; }
        }
    </style>
</head>
<body>
    <div class="header">
        <h2>LAPORAN NILAI EKSTRAKURIKULER</h2>
        <h3>Tahun Ajaran 2025/2026</h3>
    </div>

    <div class="student-info">
        <p><strong>Nama Siswa:</strong> <?= esc($siswa['nama_lengkap']) ?></p>
        <p><strong>NIS:</strong> <?= esc($siswa['nis'] ?? '-') ?></p>
        <p><strong>Kelas:</strong> <?= esc($siswa['kelas_id'] ?? '-') ?></p>
        <p><strong>Tanggal Cetak:</strong> <?= date('d/m/Y H:i') ?></p>
    </div>

    <?php if (empty($nilai)): ?>
        <p><strong>Belum ada data nilai.</strong></p>
    <?php else: ?>
        <table>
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
                    <td><?= esc($row['nama_ekskul']) ?></td>
                    <td><?= esc($row['hari']) ?></td>
                    <td><?= esc($row['waktu']) ?></td>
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
                        <?= $predikat ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
            <tfoot>
                <tr>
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
    <?php endif; ?>

    <div class="footer">
        <div class="signature">
            <p>Mengetahui,</p>
            <p>Kepala Sekolah</p>
            <div class="signature-line"></div>
            <p>(_________________________)</p>
        </div>
        
        <div class="signature">
            <p>Wali Kelas</p>
            <div class="signature-line"></div>
            <p>(_________________________)</p>
        </div>
    </div>

    <div class="no-print" style="margin-top: 20px;">
        <button onclick="window.print()" class="btn btn-primary">Cetak</button>
        <button onclick="window.close()" class="btn btn-secondary">Tutup</button>
    </div>
</body>
</html>
