# PRD: Daftar Bacaan Favorit

## Masalah
Katalog Buku menampilkan semua buku dalam satu tabel. Pengguna yang ingin
membaca beberapa buku tertentu harus mencarinya lagi setiap kali masuk.
Mereka butuh daftar pendek berisi buku yang ingin dibaca lebih dulu.

## Penggunanya siapa
Pengguna yang sudah login ke aplikasi. Setiap pengguna hanya mengelola
daftar favoritnya sendiri.

## Out of scope
- Berbagi atau melihat daftar favorit pengguna lain
- Mengurutkan ulang daftar secara manual
- Catatan atau rating pada buku favorit
- Notifikasi

## Acceptance criteria
- AC-1. Pengguna yang login memfavoritkan buku yang ada: respons 201 dan
  satu baris tersimpan di tabel favorites.
- AC-2. Permintaan tanpa token: respons 401.
- AC-3. Satu pengguna maksimal 5 buku favorit. Permintaan ke-6 ditolak
  dengan 422, dan jumlah favorit pengguna itu tetap 5.
- AC-4. Buku yang sama difavoritkan dua kali oleh pengguna yang sama:
  respons 409 dan hanya ada satu baris.
- AC-5. book_id yang tidak ada di tabel books: respons 422.
- AC-6. Daftar favorit hanya memuat favorit milik pengguna yang sedang login.
- AC-7. Buku dihapus: favorit yang menunjuk buku itu ikut terhapus.