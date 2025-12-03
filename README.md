# Aplikasi Pemesanan Kendaraan (Admin Dashboard)

Aplikasi ini adalah sistem manajemen pemesanan kendaraan untuk perusahaan, dibuat menggunakan **Laravel 11** dengan fitur:

- Manajemen Kendaraan
- Manajemen Driver
- Pemesanan kendaraan dengan approval berjenjang (2 level)
- Dashboard statistik dan grafik pemakaian kendaraan
- Laporan periodik dan export Excel
- Role & Permission menggunakan **Spatie Laravel Permission**

---

## 📌 Fitur Utama

1. **Dashboard**
   - Ringkasan jumlah kendaraan, driver, booking, dan status persetujuan
   - Grafik pemakaian kendaraan per bulan
   - Tabel booking terbaru

2. **Kendaraan**
   - CRUD kendaraan (Tambah, Edit, Hapus)
   - Jenis kendaraan: angkutan orang atau barang

3. **Driver**
   - CRUD driver
   - Informasi nama dan telepon driver

4. **Booking**
   - CRUD booking kendaraan
   - Persetujuan booking berjenjang (pending → approved/rejected)
   - Detail booking

5. **Laporan**
   - Filter berdasarkan tanggal, kendaraan, dan status
   - Export Excel

6. **Role & Permission**
   - Role: `admin`, `approver`
   - Admin bisa mengatur kendaraan, driver, dan booking
   - Approver bisa menyetujui atau menolak booking

---

## 🛠 Instalasi

1. Clone repository:

```bash
git clone <repository_url>
cd <project_folder>
# Aplikasi Pemesanan Kendaraan (Admin Dashboard)

Aplikasi ini adalah sistem manajemen pemesanan kendaraan untuk perusahaan, dibuat menggunakan **Laravel 11** dengan fitur:

- Manajemen Kendaraan
- Manajemen Driver
- Pemesanan kendaraan dengan approval berjenjang (2 level)
- Dashboard statistik dan grafik pemakaian kendaraan
- Laporan periodik dan export Excel
- Role & Permission menggunakan **Spatie Laravel Permission**

---

## 📌 Fitur Utama

1. **Dashboard**
   - Ringkasan jumlah kendaraan, driver, booking, dan status persetujuan
   - Grafik pemakaian kendaraan per bulan
   - Tabel booking terbaru

2. **Kendaraan**
   - CRUD kendaraan (Tambah, Edit, Hapus)
   - Jenis kendaraan: angkutan orang atau barang

3. **Driver**
   - CRUD driver
   - Informasi nama dan telepon driver

4. **Booking**
   - CRUD booking kendaraan
   - Persetujuan booking berjenjang (pending → approved/rejected)
   - Detail booking

5. **Laporan**
   - Filter berdasarkan tanggal, kendaraan, dan status
   - Export Excel

6. **Role & Permission**
   - Role: `admin`, `approver`
   - Admin bisa mengatur kendaraan, driver, dan booking
   - Approver bisa menyetujui atau menolak booking

---

## 🛠 Instalasi

1. Clone repository:

```bash
git clone <repository_url>
cd <project_folder>

   // Buat User Admin
        $admin = User::create([
            'name' => 'Admin',
            'email' => 'admin@test.com',
            'password' => bcrypt('password'),
        ]);

        $admin->assignRole($adminRole);

        // Buat User Approver 1
        $approver1 = User::create([
            'name' => 'Approver Level 1',
            'email' => 'approver1@test.com',
            'password' => bcrypt('password'),
        ]);

        $approver1->assignRole($approverRole);

        // Buat User Approver 2
        $approver2 = User::create([
            'name' => 'Approver Level 2',
            'email' => 'approver2@test.com',
            'password' => bcrypt('password'),
        ]);
