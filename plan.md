# Rencana Kerja: Daftar Bacaan Favorit

Tiap langkah menghasilkan satu commit. Urutan commit di git log sama dengan urutan di bawah.

## Langkah 1: Tabel favorites dan model
- Kerjakan: migrasi tabel favorites (user_id, book_id, unique, foreign key
  cascade), model Favorite, relasi User::favorites.
- Selesai jika: `php artisan migrate:fresh --seed` berhasil dan
  `php artisan db:table favorites` menampilkan index unik pada
  (user_id, book_id).
- Gagal jika: migrasi error atau index unik tidak ada.
- Commit: feat(db): tambah tabel favorites dengan unique dan foreign key cascade

## Langkah 2: Tes merah untuk AC-3 (batas 5 favorit)
- Kerjakan: tulis FavoriteLimitTest, belum ada kodenya.
- Selesai jika: `php artisan test --filter=FavoriteLimitTest` GAGAL karena
  endpoint belum ada (respons 404 pada permintaan pertama).
- Gagal jika: tes sudah hijau, atau merah karena alasan lain (misalnya
  error sintaks).
- Commit: test(favorites): tulis tes batas 5 favorit (merah)

## Langkah 3: Endpoint POST /api/favorites
- Kerjakan: validasi book_id, cek duplikat (409), batas 5 (422) di dalam
  transaksi, log terstruktur, dan tes AC-1, AC-2, AC-4, AC-5.
- Selesai jika: FavoriteLimitTest hijau tanpa mengubah berkas tesnya, dan
  seluruh tes lama tetap hijau.
- Gagal jika: ada tes yang merah.
- Commit: feat(favorites): tambah endpoint POST /api/favorites dengan batas 5 dan cek duplikat

## Langkah 4: Endpoint GET dan DELETE
- Kerjakan: daftar favorit milik sendiri, hapus favorit milik sendiri,
  tes AC-6, tes hapus milik orang lain (404), tes cascade AC-7.
- Selesai jika: semua tes baru hijau.
- Gagal jika: pengguna bisa melihat atau menghapus favorit orang lain.
- Commit: feat(favorites): tambah endpoint GET dan DELETE favorit milik sendiri

## Langkah 5: Tombol favorit di frontend
- Kerjakan: tombol bintang pada tabel buku, daftar favorit, penghitung n/5,
  pesan penolakan.
- Selesai jika: di http://localhost:8080 (docker compose) favorit bisa
  ditambah dan dihapus, penghitung tampil, dan percobaan ke-6 menampilkan
  pesan penolakan.
- Gagal jika: salah satu tidak bekerja.
- Commit: feat(frontend): tambah tombol favorit dan daftar bacaan