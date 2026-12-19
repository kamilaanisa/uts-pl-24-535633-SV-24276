# ERD: Fitur Favorit

```mermaid
erDiagram
    users ||--o{ favorites : memiliki
    books ||--o{ favorites : difavoritkan

    users {
        bigint id PK
        string name
        string email
    }
    books {
        bigint id PK
        string title
        string author
        smallint year
        int stock
    }
    favorites {
        bigint id PK
        bigint user_id FK
        bigint book_id FK
        timestamp created_at
        timestamp updated_at
    }
```

## Aturan yang ditegakkan database
- UNIQUE (user_id, book_id): satu buku hanya bisa difavoritkan sekali per pengguna.
- FOREIGN KEY user_id dan book_id: tidak ada favorit yatim.
- ON DELETE CASCADE: hapus buku atau pengguna ikut menghapus favoritnya.
- NOT NULL pada kedua kolom kunci.

## Aturan yang ditegakkan aplikasi
- Maksimal 5 favorit per pengguna. MySQL tidak punya constraint
  "maksimal N baris per kelompok" tanpa trigger, jadi aturan ini ada di
  controller, di dalam transaksi dengan lockForUpdate pada baris pengguna.