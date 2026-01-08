<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aplikasi Manajemen Ekstrakurikuler</title>
    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            margin: 0;
            background: #f6f7fb;
            color: #111827;
        }
        .container {
            max-width: 980px;
            margin: 0 auto;
            padding: 32px 16px;
        }
        .card {
            background: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            padding: 24px;
            box-shadow: 0 8px 24px rgba(0,0,0,0.06);
        }
        h1 {
            margin: 0 0 8px;
            font-size: 28px;
        }
        p {
            margin: 0 0 16px;
            color: #374151;
            line-height: 1.6;
        }
        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 12px;
            margin-top: 16px;
        }
        .feature {
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            padding: 14px;
            background: #fafafa;
        }
        .feature h3 {
            margin: 0 0 6px;
            font-size: 16px;
        }
        .feature p {
            margin: 0;
            font-size: 14px;
        }
        .footer {
            margin-top: 16px;
            font-size: 13px;
            color: #6b7280;
        }
        a.button {
            display: inline-block;
            padding: 10px 14px;
            background: #2563eb;
            color: #fff;
            border-radius: 10px;
            text-decoration: none;
            font-weight: 600;
        }
        a.button:visited { color: #fff; }
    </style>
</head>
<body>
    <div class="container">
        <div class="card">
            <h1>Aplikasi Manajemen Ekstrakurikuler</h1>
            <p>
                Halaman ini adalah beranda aplikasi kamu. Berikut modul yang akan kita bangun:
            </p>

            <div class="grid">
                <div class="feature">
                    <h3>Data Ekskul</h3>
                    <p>Nama, instruktur, jam mulai, jam selesai, dan jadwal per hari.</p>
                </div>
                <div class="feature">
                    <h3>Absensi</h3>
                    <p>Ekskul, nama siswa, tanggal, dan keterangan.</p>
                </div>
                <div class="feature">
                    <h3>Nilai</h3>
                    <p>Input & cetak nilai per ekskul/siswa.</p>
                </div>
                <div class="feature">
                    <h3>Hak Akses</h3>
                    <p>Siswa, Instruktur, Guru/Wali Kelas, Admin.</p>
                </div>
            </div>

            <div style="margin-top: 16px;">
                <a class="button" href="/">Refresh Beranda</a>
            </div>

            <div class="footer">
                Berikutnya kita buat halaman login + hak akses, lalu CRUD master data dan modul absensi.
            </div>
        </div>
    </div>
</body>
</html>
