# Audit Keamanan Repo UTS

## Cara memeriksa
Sudut pandang penyerang: baca kode, riwayat git, Dockerfile, dan compose.
Alat: git grep, git log -S, gitleaks v8.24.2, Trivy 0.69.3 (via Docker).

## Temuan
| No | Temuan | Tingkat | Bukti |
|----|--------|---------|-------|
| 1 | Password tertulis di Postman Collection (tersimpan di riwayat git) | Tinggi | git grep, git log -S |
| 2 | Seeder memberi password bawaan jika ADMIN_PASSWORD kosong | Sedang | DatabaseSeeder.php |
| 3 | Container backend dan frontend berjalan sebagai root | Tinggi | whoami = root, Trivy config |
| 4 | Port backend terbuka ke host, mengekspos /health dan /metrics | Sedang | docker compose ps |
| 5 | Frontend terbuka ke semua antarmuka tanpa TLS | Sedang | docker-compose.yml |
| 6 | [temuan lain yang benar-benar kamu temukan] | | |

## Yang diperbaiki
(satu baris per temuan: nilai diganti dulu, lalu kode dibersihkan, dst.)

## Yang sengaja dibiarkan, dan alasannya
- Riwayat git tidak ditulis ulang: nilai sudah diganti ...
- cAdvisor memasang docker.sock dan / : ...
- Kredensial lewat environment variable (terlihat di docker inspect): ...
- HTTP tanpa TLS: ...
- Port 9090 dan 3000 dipertahankan: ...
- Kode aplikasi dimiliki appuser (COPY --chown): ...
- Temuan Trivy tanpa tambalan dan tingkat MEDIUM/LOW tidak diperiksa: ...
- Trivy memakai container versi dikunci, bukan trivy-action: ...

## Bukti pemeriksaan
(daftar perintah dan hasilnya, termasuk bila hasilnya bersih)