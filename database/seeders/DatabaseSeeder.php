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

        // 2. Akun Mahasiswa Pertama
        $mahasiswa1 = User::updateOrCreate(
            ['email' => 'mahasiswa@celoe.test'],
            [
                'name' => 'Ahmad Pratama',
                'password' => Hash::make('mahasiswa123'),
                'role' => 'mahasiswa',
                'nomor_induk' => '1301210001',
            ]
        );

        // 3. Mata Kuliah Pertama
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

        // 4. Daftarkan Mahasiswa Pertama ke Mata Kuliah Pertama
        $course1->students()->syncWithoutDetaching([
            $mahasiswa1->id => ['status' => 'approved'],
        ]);

        // 5. Tambahkan Materi Contoh
        Material::updateOrCreate(
            [
                'course_id' => $course1->id,
                'minggu_ke' => 1,
                'urutan' => 1,
            ],
            [
                'judul' => 'Pengenalan Arsitektur MVC & Routing di Laravel 12',
                'konten' => 'Mempelajari alur HTTP Request, Route Middleware, Controller, dan pembuatan View menggunakan Blade Template.',
            ]
        );

        // 6. Akun Mahasiswa Kedua
        $mahasiswa2 = User::updateOrCreate(
            ['email' => 'mahasiswa2@celoe.test'],
            [
                'name' => 'Siti Nurhaliza',
                'password' => Hash::make('mahasiswa123'),
                'role' => 'mahasiswa',
                'nomor_induk' => '1301210002',
            ]
        );

        // 7. Mata Kuliah Kedua (Semester Berbeda)
        $course2 = MataKuliah::updateOrCreate(
            ['kode_mk' => 'IF302'],
            [
                'nama_mk' => 'Basis Data',
                'deskripsi' => 'Mata kuliah yang membahas konsep basis data, perancangan ERD, SQL, normalisasi, dan pengelolaan database.',
                'sks' => 3,
                'semester' => 'Genap 2026/2027',
                'dosen_id' => $dosen->id,
            ]
        );

        // 8. Mata Kuliah Ketiga (Semester Berbeda)
        $course3 = MataKuliah::updateOrCreate(
            ['kode_mk' => 'IF303'],
            [
                'nama_mk' => 'Analisis dan Perancangan Sistem Informasi',
                'deskripsi' => 'Mata kuliah yang membahas analisis kebutuhan, pemodelan proses bisnis, UML, dan perancangan sistem informasi.',
                'sks' => 3,
                'semester' => 'Ganjil 2027/2028',
                'dosen_id' => $dosen->id,
            ]
        );

        // 9. Pendaftaran Mahasiswa ke Mata Kuliah
        $course1->students()->syncWithoutDetaching([
            $mahasiswa2->id => ['status' => 'approved'],
        ]);

        $course2->students()->syncWithoutDetaching([
            $mahasiswa1->id => ['status' => 'approved'],
            $mahasiswa2->id => ['status' => 'approved'],
        ]);

        // 10. Tugas Pertama
        $assignment1 = Assignment::updateOrCreate(
            [
                'course_id' => $course1->id,
                'judul' => 'Praktikum Dasar Laravel',
            ],
            [
                'deskripsi' => 'Buatlah aplikasi sederhana menggunakan Laravel dengan menerapkan konsep MVC, routing, controller, dan Blade Template.',
                'deadline' => now()->addDays(7),
            ]
        );

        // 11. Tugas Kedua
        $assignment2 = Assignment::updateOrCreate(
            [
                'course_id' => $course2->id,
                'judul' => 'Perancangan Database',
            ],
            [
                'deskripsi' => 'Buatlah rancangan database menggunakan ERD dan implementasikan tabel dengan relasi yang sesuai.',
                'deadline' => now()->addDays(14),
            ]
        );

        // 12. Contoh Pengumpulan Tugas Pertama oleh Mahasiswa
        Submission::updateOrCreate(
            [
                'assignment_id' => $assignment1->id,
                'user_id' => $mahasiswa1->id,
            ],
            [
                'jawaban' => 'Saya telah menyelesaikan praktikum Laravel dengan membuat routing, controller, model, dan tampilan Blade sesuai instruksi.',
                'submitted_at' => now(),
                'nilai' => 85,
                'catatan_dosen' => 'Pengerjaan sudah baik. Struktur MVC dan routing sudah diterapkan dengan benar.',
            ]
        );

        // 13. Contoh Pengumpulan Tugas Pertama oleh Mahasiswa Kedua
        Submission::updateOrCreate(
            [
                'assignment_id' => $assignment1->id,
                'user_id' => $mahasiswa2->id,
            ],
            [
                'jawaban' => 'Saya telah membuat aplikasi Laravel sederhana dengan menerapkan routing, controller, dan Blade Template.',
                'submitted_at' => now(),
                'nilai' => 75,
                'catatan_dosen' => 'Sudah memenuhi sebagian besar ketentuan. Perlu meningkatkan kerapian kode.',
            ]
        );

        // 14. Contoh Pengumpulan Tugas Kedua oleh Mahasiswa
        Submission::updateOrCreate(
            [
                'assignment_id' => $assignment2->id,
                'user_id' => $mahasiswa1->id,
            ],
            [
                'jawaban' => 'Saya telah membuat ERD dan mengimplementasikan tabel database beserta primary key, foreign key, dan relasinya.',
                'submitted_at' => now(),
                'nilai' => 90,
                'catatan_dosen' => 'Perancangan database sangat baik dan relasi antartabel sudah sesuai.',
            ]
        );
    }
}
