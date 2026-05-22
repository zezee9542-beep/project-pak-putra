<?php

namespace Database\Seeders;

use App\Models\Reminder;
use App\Models\Subject;
use App\Models\Task;
use App\Models\TaskStatus;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // === USERS (Guru) ===
        $guru1 = User::create([
            'name' => 'Pak Budi Santoso',
            'email' => 'budi@sekolah.com',
            'password' => bcrypt('password'),
            'role' => 'guru',
        ]);

        $guru2 = User::create([
            'name' => 'Bu Siti Rahayu',
            'email' => 'siti@sekolah.com',
            'password' => bcrypt('password'),
            'role' => 'guru',
        ]);

        $guru3 = User::create([
            'name' => 'Pak Ahmad Hidayat',
            'email' => 'ahmad@sekolah.com',
            'password' => bcrypt('password'),
            'role' => 'guru',
        ]);

        $guru4 = User::create([
            'name' => 'Bu Dewi Lestari',
            'email' => 'dewi@sekolah.com',
            'password' => bcrypt('password'),
            'role' => 'guru',
        ]);

        // === USERS (Siswa) ===
        $siswa1 = User::create([
            'name' => 'Andi Pratama',
            'email' => 'andi@siswa.com',
            'password' => bcrypt('password'),
            'role' => 'siswa',
        ]);

        $siswa2 = User::create([
            'name' => 'Rina Wulandari',
            'email' => 'rina@siswa.com',
            'password' => bcrypt('password'),
            'role' => 'siswa',
        ]);

        $siswa3 = User::create([
            'name' => 'Dimas Aditya',
            'email' => 'dimas@siswa.com',
            'password' => bcrypt('password'),
            'role' => 'siswa',
        ]);

        // === SUBJECTS ===
        $matematika = Subject::create([
            'subject_name' => 'Matematika',
            'teacher_name' => 'Pak Budi Santoso',
        ]);

        $bIndonesia = Subject::create([
            'subject_name' => 'Bahasa Indonesia',
            'teacher_name' => 'Bu Siti Rahayu',
        ]);

        $fisika = Subject::create([
            'subject_name' => 'Fisika',
            'teacher_name' => 'Pak Ahmad Hidayat',
        ]);

        $bInggris = Subject::create([
            'subject_name' => 'Bahasa Inggris',
            'teacher_name' => 'Bu Dewi Lestari',
        ]);

        $biologi = Subject::create([
            'subject_name' => 'Biologi',
            'teacher_name' => 'Pak Budi Santoso',
        ]);

        $sejarah = Subject::create([
            'subject_name' => 'Sejarah',
            'teacher_name' => 'Bu Siti Rahayu',
        ]);

        // === TASKS ===
        $task1 = Task::create([
            'title' => 'PR Persamaan Kuadrat Bab 3',
            'description' => 'Kerjakan soal halaman 45-48, nomor 1-20. Gunakan rumus abc dan cara faktorisasi. Tulis langkah-langkah penyelesaiannya dengan jelas.',
            'deadline' => now()->addDays(2)->setHour(23)->setMinute(59),
            'status' => 'belum_dikerjakan',
            'user_id' => $guru1->id,
            'subject_id' => $matematika->id,
        ]);

        $task2 = Task::create([
            'title' => 'Essay Bahasa Indonesia - Teks Eksposisi',
            'description' => 'Buatlah essay teks eksposisi dengan tema "Dampak Teknologi terhadap Pendidikan". Minimal 500 kata, gunakan struktur tesis-argumentasi-penegasan.',
            'deadline' => now()->addDays(5)->setHour(14)->setMinute(0),
            'status' => 'sedang_dikerjakan',
            'user_id' => $guru2->id,
            'subject_id' => $bIndonesia->id,
        ]);

        $task3 = Task::create([
            'title' => 'Laporan Praktikum Hukum Newton',
            'description' => 'Buat laporan praktikum tentang Hukum Newton I, II, dan III. Sertakan data pengamatan, analisis, dan kesimpulan. Format PDF.',
            'deadline' => now()->subDays(1)->setHour(23)->setMinute(59),
            'status' => 'belum_dikerjakan',
            'user_id' => $guru3->id,
            'subject_id' => $fisika->id,
        ]);

        $task4 = Task::create([
            'title' => 'English Presentation - My Dream Job',
            'description' => 'Prepare a 5-minute presentation about your dream job. Include slides (minimum 8 slides) and practice your pronunciation.',
            'deadline' => now()->addDays(7)->setHour(10)->setMinute(0),
            'status' => 'belum_dikerjakan',
            'user_id' => $guru4->id,
            'subject_id' => $bInggris->id,
        ]);

        $task5 = Task::create([
            'title' => 'Tugas Biologi - Sistem Pencernaan',
            'description' => 'Gambar dan jelaskan organ-organ sistem pencernaan manusia. Sertakan fungsi masing-masing organ.',
            'deadline' => now()->addDays(3)->setHour(16)->setMinute(0),
            'status' => 'sedang_dikerjakan',
            'user_id' => $guru1->id,
            'subject_id' => $biologi->id,
        ]);

        $task6 = Task::create([
            'title' => 'Makalah Sejarah - Proklamasi Kemerdekaan',
            'description' => 'Buat makalah tentang peristiwa proklamasi kemerdekaan Indonesia 17 Agustus 1945. Minimal 10 halaman, sertakan daftar pustaka.',
            'deadline' => now()->addDays(10)->setHour(12)->setMinute(0),
            'status' => 'belum_dikerjakan',
            'user_id' => $guru2->id,
            'subject_id' => $sejarah->id,
        ]);

        $task7 = Task::create([
            'title' => 'Latihan Soal UTS Matematika',
            'description' => 'Kerjakan paket latihan soal UTS dari halaman 100-110. Kumpulkan jawaban dalam format yang rapi.',
            'deadline' => now()->addDays(1)->setHour(8)->setMinute(0),
            'status' => 'sedang_dikerjakan',
            'user_id' => $guru1->id,
            'subject_id' => $matematika->id,
        ]);

        $task8 = Task::create([
            'title' => 'Reading Comprehension Chapter 5',
            'description' => 'Read chapter 5 and answer the comprehension questions on page 78-80.',
            'deadline' => now()->subDays(2)->setHour(23)->setMinute(59),
            'status' => 'selesai',
            'user_id' => $guru4->id,
            'subject_id' => $bInggris->id,
        ]);

        $task9 = Task::create([
            'title' => 'Rangkuman Fisika - Gelombang',
            'description' => 'Buat rangkuman materi gelombang mekanik dan elektromagnetik. Sertakan rumus-rumus penting beserta contoh soal.',
            'deadline' => now()->addDays(4)->setHour(15)->setMinute(30),
            'status' => 'belum_dikerjakan',
            'user_id' => $guru3->id,
            'subject_id' => $fisika->id,
        ]);

        $task10 = Task::create([
            'title' => 'Puisi Bahasa Indonesia - Tema Alam',
            'description' => 'Tulis puisi dengan tema keindahan alam Indonesia. Minimal 4 bait, masing-masing 4 baris. Perhatikan majas dan diksi.',
            'deadline' => now()->addDays(6)->setHour(23)->setMinute(59),
            'status' => 'selesai',
            'user_id' => $guru2->id,
            'subject_id' => $bIndonesia->id,
        ]);

        // === TASK STATUSES (History) ===
        $allTasks = [$task1, $task2, $task3, $task4, $task5, $task6, $task7, $task8, $task9, $task10];
        foreach ($allTasks as $task) {
            TaskStatus::create([
                'task_id' => $task->id,
                'status' => 'belum_dikerjakan',
                'created_at' => $task->created_at,
                'updated_at' => $task->created_at,
            ]);
        }

        // Extra status changes for tasks that progressed
        TaskStatus::create([
            'task_id' => $task2->id,
            'status' => 'sedang_dikerjakan',
            'created_at' => now()->subHours(12),
            'updated_at' => now()->subHours(12),
        ]);

        TaskStatus::create([
            'task_id' => $task5->id,
            'status' => 'sedang_dikerjakan',
            'created_at' => now()->subHours(6),
            'updated_at' => now()->subHours(6),
        ]);

        TaskStatus::create([
            'task_id' => $task7->id,
            'status' => 'sedang_dikerjakan',
            'created_at' => now()->subHours(3),
            'updated_at' => now()->subHours(3),
        ]);

        TaskStatus::create([
            'task_id' => $task8->id,
            'status' => 'sedang_dikerjakan',
            'created_at' => now()->subDays(3),
            'updated_at' => now()->subDays(3),
        ]);

        TaskStatus::create([
            'task_id' => $task8->id,
            'status' => 'selesai',
            'created_at' => now()->subDays(2),
            'updated_at' => now()->subDays(2),
        ]);

        TaskStatus::create([
            'task_id' => $task10->id,
            'status' => 'sedang_dikerjakan',
            'created_at' => now()->subDays(1),
            'updated_at' => now()->subDays(1),
        ]);

        TaskStatus::create([
            'task_id' => $task10->id,
            'status' => 'selesai',
            'created_at' => now()->subHours(5),
            'updated_at' => now()->subHours(5),
        ]);

        // === REMINDERS ===
        Reminder::create([
            'task_id' => $task1->id,
            'reminder_date' => now()->addDay()->setHour(8)->setMinute(0),
            'message' => 'Jangan lupa kerjakan PR Matematika! Deadline besok malam.',
        ]);

        Reminder::create([
            'task_id' => $task1->id,
            'reminder_date' => now()->addDays(2)->setHour(18)->setMinute(0),
            'message' => 'URGENT: PR Matematika harus dikumpulkan hari ini!',
        ]);

        Reminder::create([
            'task_id' => $task3->id,
            'reminder_date' => now()->subHours(6),
            'message' => 'Laporan praktikum Fisika sudah melewati deadline!',
        ]);

        Reminder::create([
            'task_id' => $task4->id,
            'reminder_date' => now()->addDays(5)->setHour(9)->setMinute(0),
            'message' => 'Siapkan slide presentasi Bahasa Inggris, 2 hari lagi presentasi!',
        ]);

        Reminder::create([
            'task_id' => $task5->id,
            'reminder_date' => now()->addDays(2)->setHour(10)->setMinute(0),
            'message' => 'Selesaikan gambar sistem pencernaan untuk tugas Biologi.',
        ]);

        Reminder::create([
            'task_id' => $task6->id,
            'reminder_date' => now()->addDays(7)->setHour(8)->setMinute(0),
            'message' => 'Mulai cari referensi untuk makalah Sejarah, deadline 3 hari lagi.',
        ]);

        Reminder::create([
            'task_id' => $task7->id,
            'reminder_date' => now()->setHour(20)->setMinute(0),
            'message' => 'Latihan soal UTS Matematika deadline besok pagi!',
        ]);

        Reminder::create([
            'task_id' => $task9->id,
            'reminder_date' => now()->addDays(3)->setHour(14)->setMinute(0),
            'message' => 'Reminder: rangkuman Fisika tentang Gelombang deadline lusa.',
        ]);
    }
}
