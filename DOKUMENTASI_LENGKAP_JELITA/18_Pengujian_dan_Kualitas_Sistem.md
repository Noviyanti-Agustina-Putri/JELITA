# Pengujian

Pada 4 Desember 2026 perintah php artisan test selesai **76 tes / 7491 assertions lulus** dalam lingkungan pengujian lokal SQLite in-memory. Ini bukan pengujian database MariaDB produksi atau uji visual browser.

| Skenario | Bukti | Status |
|---|---|---|
| Registrasi, login, pemisahan akun | tests/Feature/StudentAuthenticationTest.php | Lulus pada run di atas |
| Tambah siswa dan ekspor | TeacherStudentDirectoryTest.php | Lulus |
| Kuis, XP dan reset | LearningRewardsTest.php | Lulus untuk skenario yang diuji |
| Evaluasi dan dashboard | FinalAssessmentFlowTest.php | Lulus |
| Hunter, Ladder, Tebak Organ | BreathHunterProgressTest, BreathLadderFlowTest, TebakOrganTest | Lulus untuk skenario yang diuji |
| Kelotok/BUKAH | StudentGameProgressTest, KelotokIdentityTest | Endpoint/identitas diuji; permainan visual tidak terbukti |
| Excel | AssessmentExportTest, AssessmentSpreadsheetTest | Struktur dan isi diuji; tampilan di Excel belum diuji |
| Mobile, perangkat fisik, usability siswa dan guru | Tidak ada hasil uji menyeluruh tersedia | Perlu diuji |

Uji bersifat snapshot saat audit. Tidak mengklaim semua fitur sempurna.
