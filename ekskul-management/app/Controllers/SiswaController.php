<?php

namespace App\Controllers;

use App\Models\AbsensiModel;
use App\Models\SiswaModel;
use App\Models\JadwalEkskulModel;

class SiswaController extends BaseController
{
    public function absensi()
    {
        $siswaModel = new SiswaModel();
        $absensiModel = new AbsensiModel();
        
        // Get current logged in siswa
        $username = session()->get('username');
        $siswa = $siswaModel->where('username', $username)->first();
        
        if (!$siswa) {
            return redirect()->to('/dashboard')->with('error', 'Data siswa tidak ditemukan');
        }
        
        // Get absensi data for this siswa ONLY (filter by siswa_id)
        $absensi = $absensiModel
            ->select('absensi.*, jadwal_ekskul.hari, jadwal_ekskul.jam_mulai, jadwal_ekskul.jam_selesai, ekskul.nama_ekskul')
            ->join('jadwal_ekskul', 'jadwal_ekskul.id = absensi.jadwal_ekskul_id', 'left')
            ->join('ekskul', 'ekskul.id = jadwal_ekskul.ekskul_id', 'left')
            ->where('absensi.siswa_id', $siswa['id'])
            ->where('absensi.siswa_id IS NOT NULL') // Only show records with valid siswa_id
            ->orderBy('absensi.tanggal', 'DESC')
            ->findAll();
        
        $data = [
            'title' => 'Data Absensi',
            'siswa' => $siswa,
            'absensi' => $absensi
        ];
        
        return view('siswa/absensi', $data);
    }
    
    public function nilai()
    {
        $siswaModel = new SiswaModel();
        $absensiModel = new AbsensiModel();
        
        // Get current logged in siswa
        $username = session()->get('username');
        $siswa = $siswaModel->where('username', $username)->first();
        
        if (!$siswa) {
            return redirect()->to('/dashboard')->with('error', 'Data siswa tidak ditemukan');
        }
        
        // Get nilai data (using absensi table for now, assuming nilai is stored there)
        $nilai = $absensiModel
            ->select('absensi.*, jadwal_ekskul.hari, jadwal_ekskul.jam_mulai, jadwal_ekskul.jam_selesai, ekskul.nama_ekskul')
            ->join('jadwal_ekskul', 'jadwal_ekskul.id = absensi.jadwal_ekskul_id', 'left')
            ->join('ekskul', 'ekskul.id = jadwal_ekskul.ekskul_id', 'left')
            ->where('absensi.siswa_id', $siswa['id'])
            ->where('absensi.nilai IS NOT NULL')
            ->orderBy('absensi.tanggal', 'DESC')
            ->findAll();
        
        $data = [
            'title' => 'Data Nilai',
            'siswa' => $siswa,
            'nilai' => $nilai
        ];
        
        return view('siswa/nilai', $data);
    }
    
    public function cetakNilai()
    {
        $siswaModel = new SiswaModel();
        $absensiModel = new AbsensiModel();
        
        // Get current logged in siswa
        $username = session()->get('username');
        $siswa = $siswaModel->where('username', $username)->first();
        
        if (!$siswa) {
            return redirect()->to('/dashboard')->with('error', 'Data siswa tidak ditemukan');
        }
        
        // Get nilai data for printing
        $nilai = $absensiModel
            ->select('absensi.*, jadwal_ekskul.hari, jadwal_ekskul.jam_mulai, jadwal_ekskul.jam_selesai, ekskul.nama_ekskul')
            ->join('jadwal_ekskul', 'jadwal_ekskul.id = absensi.jadwal_ekskul_id', 'left')
            ->join('ekskul', 'ekskul.id = jadwal_ekskul.ekskul_id', 'left')
            ->where('absensi.siswa_id', $siswa['id'])
            ->where('absensi.nilai IS NOT NULL')
            ->orderBy('ekskul.nama_ekskul', 'ASC')
            ->findAll();
        
        $data = [
            'title' => 'Cetak Nilai',
            'siswa' => $siswa,
            'nilai' => $nilai
        ];
        
        return view('siswa/cetak_nilai', $data);
    }
    
    public function daftarEkskul()
    {
        $siswaModel = new SiswaModel();
        $jadwalModel = new JadwalEkskulModel();
        
        // Get current logged in siswa
        $username = session()->get('username');
        $siswa = $siswaModel->where('username', $username)->first();
        
        if (!$siswa) {
            return redirect()->to('/dashboard')->with('error', 'Data siswa tidak ditemukan');
        }
        
        // Get all available ekskul with jadwal
        $ekskul = $jadwalModel
            ->select('jadwal_ekskul.*, ekskul.nama_ekskul, ekskul.deskripsi, users.nama_lengkap as nama_instruktur')
            ->join('ekskul', 'ekskul.id = jadwal_ekskul.ekskul_id', 'left')
            ->join('users', 'users.id = ekskul.guru_id', 'left')
            ->orderBy('jadwal_ekskul.hari', 'ASC')
            ->orderBy('jadwal_ekskul.jam_mulai', 'ASC')
            ->findAll();
        
        $data = [
            'title' => 'Daftar Ekstrakurikuler',
            'siswa' => $siswa,
            'ekskul' => $ekskul
        ];
        
        return view('siswa/daftar_ekskul', $data);
    }
}
