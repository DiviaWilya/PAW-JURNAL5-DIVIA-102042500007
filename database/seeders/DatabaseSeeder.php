<?php

namespace Database\Seeders;

use App\Models\Assignment;
use App\Models\MataKuliah;
use App\Models\Material;
use App\Models\Submission;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Dosen Pengampu Default
        $dosen = User::updateOrCreate(
            ['email' => 'dosen@celoe.test'],
            [
                'name' => 'Dr. Ir. Budi Santoso, M.T.',
                'password' => Hash::make('dosen123'),
                'role' => 'dosen',
                'nomor_induk' => '198501012015041001',
            ]
        );

        // 2. Akun Mahasiswa Default
        $mahasiswa1 = User::updateOrCreate(
            ['email' => 'mahasiswa@celoe.test'],
            [
                'name' => 'Ahmad Pratama',
                'password' => Hash::make('mahasiswa123'),
                'role' => 'mahasiswa',
                'nomor_induk' => '1301210001',
            ]
        );

        // 3. Mata Kuliah Dasar (Modul 3)
        $course1 = MataKuliah::updateOrCreate(
            ['kode_mk' => 'IF301'],
            [
                'nama_mk' => 'Pengembangan Aplikasi Website',
                'deskripsi' => 'Mata kuliah yang membahas arsitektur aplikasi web modern menggunakan framework Laravel, MVC, Eloquent ORM, dan keamanan web.',
                'sks' => 4,
                'semester' => 'Ganjil 2026/2027',
                'dosen_id' => $dosen->id,
            ]
        );

        // 4. Daftarkan Mahasiswa ke Mata Kuliah Pertama (status approved)
        $course1->students()->syncWithoutDetaching([
            $mahasiswa1->id => ['status' => 'approved'],
        ]);

        // 5. Tambahkan Materi Contoh
        Material::updateOrCreate(
            ['course_id' => $course1->id, 'minggu_ke' => 1, 'urutan' => 1],
            [
                'judul' => 'Pengenalan Arsitektur MVC & Routing di Laravel 12',
                'konten' => 'Mempelajari alur HTTP Request, Route Middleware, Controller, dan pembuatan View menggunakan Blade Template.',
            ]
        );

        // 6. Mahasiswa Tambahan
        $mahasiswa2 = User::updateOrCreate(
            ['email' => 'mahasiswa2@celoe.test'],
            [
                'name' => 'Siti Rahmawati',
                'password' => Hash::make('mahasiswa123'),
                'role' => 'mahasiswa',
                'nomor_induk' => '1301210002',
            ]
        );

        // 7. Mata Kuliah Tambahan (semester berbeda)
        $course2 = MataKuliah::updateOrCreate(
            ['kode_mk' => 'IF302'],
            [
                'nama_mk' => 'Basis Data Lanjut',
                'deskripsi' => 'Perancangan basis data relasional, normalisasi, optimasi query SQL, serta transaksi dan indeks.',
                'sks' => 3,
                'semester' => 'Genap 2026/2027',
                'dosen_id' => $dosen->id,
            ]
        );

        $course3 = MataKuliah::updateOrCreate(
            ['kode_mk' => 'IF303'],
            [
                'nama_mk' => 'Rekayasa Perangkat Lunak',
                'deskripsi' => 'Siklus hidup pengembangan perangkat lunak, analisis kebutuhan, perancangan, pengujian, dan manajemen proyek.',
                'sks' => 2,
                'semester' => 'Ganjil 2025/2026',
                'dosen_id' => $dosen->id,
            ]
        );

        // Daftarkan mahasiswa ke mata kuliah tambahan (status approved)
        $course1->students()->syncWithoutDetaching([
            $mahasiswa2->id => ['status' => 'approved'],
        ]);
        $course2->students()->syncWithoutDetaching([
            $mahasiswa1->id => ['status' => 'approved'],
            $mahasiswa2->id => ['status' => 'approved'],
        ]);

        // 8. Tugas (2 tugas pada mata kuliah berbeda)
        $tugas1 = Assignment::updateOrCreate(
            ['course_id' => $course1->id, 'judul' => 'Tugas 1: Membuat CRUD dengan Laravel'],
            [
                'deskripsi' => 'Buatlah aplikasi CRUD sederhana menggunakan Laravel, lengkap dengan validasi input dan relasi antar tabel. Jelaskan alur kerja aplikasi Anda.',
                'deadline' => now()->addDays(14),
            ]
        );

        $tugas2 = Assignment::updateOrCreate(
            ['course_id' => $course2->id, 'judul' => 'Tugas 1: Normalisasi Basis Data'],
            [
                'deskripsi' => 'Lakukan normalisasi tabel hingga bentuk normal ketiga (3NF) pada studi kasus sistem peminjaman buku dan jelaskan setiap tahapannya.',
                'deadline' => now()->addDays(21),
            ]
        );

        // 9. Contoh Data Submission (sebagian sudah dinilai, sebagian belum)
        Submission::updateOrCreate(
            ['assignment_id' => $tugas1->id, 'user_id' => $mahasiswa1->id],
            [
                'jawaban' => 'Aplikasi CRUD yang saya buat mengelola data buku. Controller menangani validasi, model Eloquent mengatur relasi, dan view Blade menampilkan data dalam tabel.',
                'nilai' => 85,
                'catatan_dosen' => 'Bagus, struktur kode rapi. Tambahkan pesan validasi dalam bahasa Indonesia.',
                'submitted_at' => now()->subDays(2),
            ]
        );

        Submission::updateOrCreate(
            ['assignment_id' => $tugas1->id, 'user_id' => $mahasiswa2->id],
            [
                'jawaban' => 'Saya membuat CRUD data anggota perpustakaan. Alur: route memanggil controller, controller memvalidasi lalu menyimpan ke database melalui model.',
                'nilai' => 65,
                'catatan_dosen' => 'Jelaskan lebih rinci bagian relasi antar tabel.',
                'submitted_at' => now()->subDay(),
            ]
        );

        Submission::updateOrCreate(
            ['assignment_id' => $tugas2->id, 'user_id' => $mahasiswa1->id],
            [
                'jawaban' => 'Tabel awal dipecah menjadi tabel anggota, buku, dan peminjaman agar tidak ada ketergantungan parsial maupun transitif sehingga memenuhi 3NF.',
                'nilai' => null,
                'catatan_dosen' => null,
                'submitted_at' => now()->subHours(5),
            ]
        );
    }
}
