# Pilkasis Laravel

Aplikasi pemilihan Ketua dan Wakil Ketua OSIS. Siswa masuk dengan NISN, sedangkan guru dapat memakai NIP/NUPTK atau kode internal. Setiap pemilih hanya dapat memilih sekali dan identitas pemilih tidak disimpan pada tabel surat suara.

## Menjalankan aplikasi

```bash
php artisan migrate --seed
php artisan storage:link
php artisan serve
```

- Pemilih: `http://127.0.0.1:8000/login`
- Admin: `http://127.0.0.1:8000/admin/login`
- Akun awal: `admin@pilkasis.test` / `admin123`
- Contoh siswa: `0012345678`, `0012345679`
- Contoh guru: `GR-001`

Ganti password admin dan data contoh sebelum digunakan dalam pemilihan sebenarnya.
