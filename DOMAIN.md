# Domain - Semija Sekisah (Proyek CF)

Nama domain yang diinginkan John: semijasekisah
Ekstensi/TLD belum dipilih final. Pilihan yang dibahas: semijasekisah.com atau semijasekisah.id

## Penting
File ini adalah panduan persiapan domain, bukan bukti domain sudah terdaftar.
Domain custom tidak bisa dibuat hanya dengan mengupload file ke GitHub.
Domain harus didaftarkan/dibeli di registrar atas nama pemilik, lalu diarahkan ke hosting.

GitHub Pages tidak mendukung PHP, jadi website PHP Semija Sekisah ini butuh hosting PHP.

## Langkah pendaftaran domain
1. Pilih ekstensi final, misalnya .com atau .id.
2. Cek ketersediaan nama semijasekisah di registrar domain.
3. Daftarkan domain dengan data pemilik dan pembayaran pemilik.
4. Siapkan hosting yang mendukung PHP.
5. Deploy kode dari repo ini (gigus101098-star/gigus, branch main) ke public_html hosting, atau hubungkan hosting ke GitHub bila tersedia.
6. Di DNS registrar, arahkan domain ke hosting:
   - A record @ -> IP hosting (isi sesuai hosting)
   - CNAME www -> domain utama / alamat hosting (isi sesuai hosting)
7. Aktifkan SSL/HTTPS di hosting.
8. Tes buka domain dari HP dan laptop.

## Catatan
Jangan menambahkan file CNAME GitHub Pages untuk domain yang belum dimiliki, dan jangan mengarahkan domain PHP ini hanya ke GitHub Pages karena PHP tidak akan berjalan di sana.
