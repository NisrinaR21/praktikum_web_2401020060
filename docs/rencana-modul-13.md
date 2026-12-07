# Perencanaan Praktik Aplikasi Terintegrasi (Modul 13)

- **Nama:** Nisrina Retnosari
- **NIM:** 2401020060
- **Mata Kuliah:** Praktikum Pemrograman Web (INF11197)
- **Kasus:** Katalog Buku Laboratorium
- **Basis Proyek:** Lanjutan aplikasi katalog buku Modul 12 (penambahan filter `GET` untuk pencarian judul dan kategori)

---

## 1. Analisis Pengguna, Masalah, dan Kebutuhan Terukur

- **Admin (Petugas Laboratorium)**
  - **Masalah:** Daftar buku sulit ditelusuri saat jumlah data bertambah.
  - **Kebutuhan Terukur:** Dapat mencari judul buku dan memfilter berdasarkan kategori, serta tetap dapat menambah, mengubah, dan menghapus data buku.

- **Pembaca (Mahasiswa)**
  - **Masalah:** Tidak dapat menemukan buku yang dibutuhkan dengan cepat.
  - **Kebutuhan Terukur:** Dapat mencari judul buku dan memfilter berdasarkan kategori tanpa memiliki akses ke fungsi tulis.

---

## 2. Daftar Fitur dan Hak Akses

- **Login dan Logout**
  - **Admin:** Diizinkan
  - **Pembaca:** Diizinkan
  - **Kriteria Penerimaan:** Akun menggunakan kata sandi ber-hash; tombol keluar mengakhiri sesi aktif.

- **Daftar dan Pencarian Judul**
  - **Admin:** Diizinkan
  - **Pembaca:** Diizinkan
  - **Kriteria Penerimaan:** Permintaan `GET /buku?cari=Laravel` hanya menampilkan buku `BK002`.

- **Filter Kategori**
  - **Admin:** Diizinkan
  - **Pembaca:** Diizinkan
  - **Kriteria Penerimaan:** Filter kategori `Pemrograman` menampilkan buku `BK001` dan `BK002`.

- **Tambah, Ubah, dan Hapus Buku**
  - **Admin:** Diizinkan
  - **Pembaca:** Tidak diizinkan
  - **Kriteria Penerimaan:** Akses pembaca ditolak dengan status HTTP `403 Forbidden` meskipun mengetik URL secara langsung.

---

## 3. Batasan Rancangan

- Antarmuka tetap menggunakan HTML polos dan elemen kontrol bawaan browser tanpa CSS.
- Menggunakan satu aplikasi dan satu repositori individu lanjutan dari Modul 12 (bukan proyek kelompok).
- Tidak menambahkan fitur peminjaman atau tabel baru di luar `users`, `kategoris`, dan `bukus`.
- Fokus perubahan kode pada Modul 14 terbatas pada `BukuController@index`, `resources/views/buku/index.blade.php`, serta pengujian dan dokumentasi.

---

## 4. Skema Tiga Tabel

- **Tabel `users`**
  - **Atribut pokok:** `id`, `name`, `email`, `password`, `role`
  - **Relasi / aturan:** `email` bersifat unik; `role` bernilai `admin` atau `pembaca`.

- **Tabel `kategoris`**
  - **Atribut pokok:** `id`, `nama`
  - **Relasi / aturan:** `nama` kategori bersifat unik; satu kategori memiliki banyak buku (*one-to-many*).

- **Tabel `bukus`**
  - **Atribut pokok:** `id`, `kode`, `judul`, `kategori_id`
  - **Relasi / aturan:** `kode` buku bersifat unik; `kategori_id` merupakan *foreign key* yang merujuk ke `kategoris.id`.

---

## 5. Rancangan Alur MVC

1. **Pembaca memasukkan `cari=Laravel`**
   - **Komponen:** `GET /buku` -> `BukuController@index`
   - **Hasil:** Parameter kueri `cari` (dan `kategori_id`) tervalidasi.
2. **Penyaringan data**
   - **Komponen:** Model `Buku` dengan relasi `Kategori`
   - **Hasil:** Hanya data `BK002` yang ditemukan.
3. **Penyajian daftar**
   - **Komponen:** `resources/views/buku/index.blade.php`
   - **Hasil:** Tabel menampilkan satu baris (`BK002`) tanpa kolom Aksi.
4. **Pembaca mencoba mengakses `/buku/create`**
   - **Komponen:** Middleware `auth` dan `can:kelola-buku`
   - **Hasil:** Ditolak dengan status `403` sebelum mencapai controller CRUD.

---

## 6. Backlog Praktik Modul 14

1. **Validasi parameter `cari` (maksimal 100 karakter) dan `kategori_id` yang terdaftar.**
   - **Bukti selesai:** Input tidak valid ditolak; input valid diterima.
2. **Pembaruan `BukuController@index` untuk memfilter data menggunakan Eloquent.**
   - **Bukti selesai:** Pencarian `cari=Laravel` hanya menampilkan `BK002`.
3. **Pembaruan Blade daftar buku agar menampilkan form filter dan tetap membedakan peran.**
   - **Bukti selesai:** Admin tetap melihat kolom Aksi, sedangkan pembaca tidak.
4. **Pengujian CRUD admin, larangan akses pembaca, dan relasi filter kategori.**
   - **Bukti selesai:** Daftar pengujian terisi lengkap dan issue terkait ditutup.
5. **Commit perubahan dan penyusunan laporan.**
   - **Bukti selesai:** Riwayat Git dan bukti tangkapan layar browser asli terdokumentasi.

---

## 7. Kriteria Penerimaan

1. **Pencarian judul oleh pembaca:** Diberikan akun `pembaca` serta data `BK001` dan `BK002`; ketika mengakses `GET /buku?cari=Laravel`; maka hanya `BK002` yang tampil dan tidak ada kolom Aksi.
2. **Pencarian judul oleh admin:** Diberikan akun `admin` serta data `BK001` dan `BK002`; ketika mengakses `GET /buku?cari=Laravel`; maka hanya `BK002` yang tampil disertai tautan `Tambah Buku` dan kolom Aksi (`Ubah`/`Hapus`).
3. **Filter kategori:** Diberikan data `BK001` dan `BK002` pada kategori `Pemrograman`; ketika pengguna memilih kategori `Pemrograman` pada `GET /buku`; maka kedua buku tampil dan pilihan kategori pada dropdown tetap dipertahankan.
4. **Input kosong / tanpa filter:** Diberikan pengguna yang sudah login; ketika mengakses `GET /buku` tanpa mengisi `cari` maupun memilih kategori; maka seluruh data buku tampil berurutan beserta nama kategorinya.
5. **Input filter tidak valid:** Diberikan pengguna yang sudah login; ketika mengirim `cari` melebihi 100 karakter atau `kategori_id` yang tidak ada di tabel `kategoris`; maka validasi menolak masukan tanpa memunculkan error basis data.
6. **Akses URL tulis terlarang oleh pembaca:** Diberikan akun `pembaca`; ketika mengakses `GET /buku/create` atau mengirim `POST /buku`; maka middleware `can:kelola-buku` menolak dengan status `403 Forbidden` dan data buku tidak berubah.

---

## 8. Rencana Repository Git

- Mempertahankan branch utama (`main`) dalam keadaan stabil dari hasil Modul 12.
- Membuat branch baru `praktik/filter-buku` saat memulai implementasi kode pada Modul 14.

---

## 9. Catatan Konsultasi dan Revisi Rancangan

- **Masukan Konsultasi:** Pada rancangan awal form filter daftar buku belum tersedia tautan untuk mengembalikan hasil pencarian ke daftar penuh, serta belum ditegaskan pesan ketika hasil pencarian kosong.
- **Revisi Rancangan:** Menambahkan tautan `Reset` (mengarah ke `GET /buku`) di sebelah tombol `Terapkan` pada wireframe, serta menambahkan skenario keluaran pesan `Data buku tidak ditemukan.` apabila tidak ada judul yang cocok.