# Laporan Pengujian REST API Buku

## 1. Pengujian 3 Skenario dengan cURL

### Skenario 1: Ambil Semua Data Buku (GET + API Key)
```bash
curl -i "http://localhost/api/buku.php" -H "X-API-Key: abc123"
```
**Hasil:**
```http
HTTP/1.1 200 OK
Content-Type: application/json; charset=UTF-8

[{"id":"1","judul":"Laskar Pelangi","penulis":"Andrea Hirata","tahun":"2005"},{"id":"2","judul":"Bumi Manusia","penulis":"Pramoedya Ananta Toer","tahun":"1980"},{"id":"3","judul":"Negeri 5 Menara","penulis":"Ahmad Fuadi","tahun":"2009"},{"id":"4","judul":"Filosofi Teras","penulis":"Henry Manampiring","tahun":"2018"},{"id":"5","judul":"Clean Code","penulis":"Robert C. Martin","tahun":"2008"}]
```

### Skenario 2: Tambah Data Buku (POST + Token Bearer)
```bash
curl -i -X POST "http://localhost/api/buku.php" -H "Content-Type: application/json" -H "Authorization: Bearer b7c0dbd0d03cbf51ff1cd672c8909374dcde8f4ad9008f3b15fb2291bcd1d653" -d "{\"judul\":\"Atomic Habits\",\"penulis\":\"James Clear\",\"tahun\":2018}"
```
**Hasil:**
```http
HTTP/1.1 201 Created
Content-Type: application/json; charset=UTF-8

{"id":6,"pesan":"Data buku dibuat"}
```

# Skenario 3: Hapus Data Buku (DELETE + Token Bearer)
```bash
curl -i -X DELETE "http://localhost/api/buku.php?id=6" -H "Authorization: Bearer b7c0dbd0d03cbf51ff1cd672c8909374dcde8f4ad9008f3b15fb2291bcd1d653"
```
**Hasil:**
```http
HTTP/1.1 200 OK
Content-Type: application/json; charset=UTF-8

{"pesan":"Data buku dihapus"}
```

---

## 2. Tabel Hasil Uji

| Skenario | Hasil Diharapkan | Hasil Aktual |
| :--- | :--- | :--- |
| Login valid (`POST /login.php`) | Status `200`, token JSON tampil | Status `200`, token berhasil didapat |
| Ambil semua data (`GET /buku.php` + API Key) | Status `200`, daftar buku tampil | Status `200`, daftar buku tampil |
| ID tidak ada (`GET /buku.php?id=999`) | Status `404`, pesan `Data buku tidak ditemukan` | Status `404`, pesan error tampil |
| Tambah data lengkap (`POST /buku.php` + Token) | Status `201`, pesan `Data buku dibuat` | Status `201`, data buku tersimpan |
| Tambah tanpa judul (`POST` tanpa `judul`) | Status `400`, pesan `judul wajib diisi` | Status `400`, validasi berhasil menolak |
| Tahun bukan 4 digit (`POST` dengan `tahun: 24`) | Status `422`, pesan validasi tahun | Status `422`, input tahun ditolak |
| Tanpa API key (`GET /buku.php` tanpa header) | Status `401`, pesan `API key tidak valid` | Status `401`, akses ditolak |
| Method tidak didukung (`PATCH /buku.php`) | Status `405`, pesan `Method tidak diizinkan` | Status `405`, method ditolak |
