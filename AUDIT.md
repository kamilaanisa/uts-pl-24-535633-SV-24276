# Audit Keamanan Repo UTS

## Cara memeriksa
Repositori diperiksa dari sudut pandang penyerang melalui kode, riwayat Git, Dockerfile, dan Compose. Alat yang digunakan adalah git grep, git log, gitleaks v8.24.2, dan Trivy 0.69.3.

## Temuan dan perbaikan
1. **Password tertulis di koleksi Postman dan data uji (Tinggi).** Password admin diganti, koleksi memakai variabel `admin_password`, dan data uji memakai password khusus pengujian.
2. **Password bawaan pada seeder (Sedang).** Seeder kini gagal jika `ADMIN_PASSWORD` kosong.
3. **Container berjalan sebagai root (Tinggi).** Backend kini berjalan sebagai `appuser` dan frontend sebagai `nginx`.
4. **Port backend terbuka ke host (Sedang).** Pemetaan port 8000 dihapus.
5. **Frontend terbuka di semua antarmuka tanpa TLS (Sedang).** Port 8080 kini hanya diikat ke `127.0.0.1`.
6. **Pustaka rentan (Tinggi).** `laravel/framework` dan `follow-redirects` diperbarui. Pemindaian repositori turun dari 3 temuan HIGH menjadi 0.

## Yang sengaja dibiarkan atau belum ditangani
1. Riwayat Git tidak ditulis ulang karena password lama sudah diganti.
2. Temuan image masih ada: backend 20 (19 HIGH, 1 CRITICAL) dan frontend 78 (75 HIGH, 3 CRITICAL). Image dasar perlu diperbarui.
3. Endpoint login belum membatasi jumlah percobaan.
4. Sebagian GitHub Actions masih memakai tag, belum SHA.
5. cAdvisor tetap memasang `docker.sock` dan `/` untuk pemantauan. Opsi baca saja tidak membatasi akses ke API Docker, sehingga risikonya tetap ada.
6. Kredensial masih diberikan lewat environment variable dan terlihat melalui `docker inspect`.
7. HTTP belum memakai TLS karena akses dibatasi ke komputer lokal.
8. Port 9090 dan 3000 dipertahankan untuk pemantauan, hanya pada `127.0.0.1`.
9. Kode aplikasi dimiliki `appuser`, sehingga proses aplikasi masih dapat mengubahnya.
10. Temuan tanpa perbaikan serta tingkat MEDIUM dan LOW tidak diperiksa.

## Bukti pemeriksaan
1. `whoami` sebelum: `root`. `id` sesudah: `appuser` (10001) dan `nginx` (101).
2. Trivy image: backend 372 menjadi 20, frontend 80 menjadi 78.
3. gitleaks: 33 commit dipindai, tidak ada kebocoran yang terdeteksi. Password lama tetap ada di riwayat Git.
4. `/api/books` pada port 8080 membalas 401, sedangkan port 8000 tidak dapat dihubungi.