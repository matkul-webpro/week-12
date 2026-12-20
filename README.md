Nama: Muhammad Fikri Al Fathoni
NIM: 103092400074

# Tugas Pendahuluan Modul 13 — Laravel 12 (Update & Delete)

Aplikasi **To Do List / Task Management** berbasis **Laravel 12** dengan arsitektur **MVC (Model, View, Controller)**, tampilan responsif menggunakan **Bootstrap**, database **MySQL (`task_management`)**, serta **Soal Bonus** proteksi autentikasi menggunakan middleware **Laravel Sanctum (`auth:sanctum`)**.

---

## 1. Persiapan Proyek & Database (`task_management`)

- Project Laravel 12 dibuat di folder `task_management/`.
- Konfigurasi koneksi MySQL diatur pada `task_management/.env` (`DB_CONNECTION=mysql`, `DB_DATABASE=task_management`, `DB_PORT=3306`, `DB_USERNAME=root`).
- Migration tabel `tasks` (`task_management/database/migrations/2026_12_19_130639_create_tasks_table.php`) berisi atribut:
  - `id` (Primary Key, Auto Increment)
  - `name` (`string`)
  - `description` (`text`)
  - `status` (`enum('pending', 'completed')`, default `'pending'`)
  - `created_at` dan `updated_at` (`timestamps`)

![Terminal Pembuatan Project, Sanctum & Migrasi](screenshots/term_artisan_steps.png)

Verifikasi struktur tabel dan data `tasks` pada MySQL (`task_management`):

![Verifikasi MySQL Database task_management](screenshots/term_mysql_db.png)

---

## 2. Arsitektur MVC & Soal Bonus (Middleware Sanctum)

- **Model**: `task_management/app/Models/Task.php` mendefinisikan `$fillable = ['name', 'description', 'status']`, serta `User.php` menggunakan trait `HasApiTokens` dari Laravel Sanctum.
- **Controller**:
  - `task_management/app/Http/Controllers/TaskController.php` dengan method `index()`, `store(Request $request)`, `edit($id)`, `update(Request $request, $id)`, dan `delete($id)` menggunakan Eloquent ORM dan validasi input.
  - `task_management/app/Http/Controllers/AuthController.php` untuk proses Login, Register, dan Logout.
- **Routing (`task_management/routes/web.php`)**:
  - `GET /` → `TaskController@index`
  - `POST /tasks` → `TaskController@store`
  - `GET /tasks/{id}/edit` → `TaskController@edit`
  - `PUT /tasks/{id}` → `TaskController@update`
  - `DELETE /tasks/{id}` → `TaskController@delete`
  - Seluruh route CRUD di atas dilindungi oleh `Route::middleware('auth:sanctum')` sehingga hanya pengguna yang telah terautentikasi yang dapat mengakses dan melakukan operasi CRUD.
- **Views**:
  - `task_management/resources/views/index.blade.php`
  - `task_management/resources/views/edit.blade.php`
  - `task_management/resources/views/auth/login.blade.php`
  - `task_management/resources/views/auth/register.blade.php`

---

## 3. Hasil Tampilan & Pengujian Fungsionalitas

1. **Proteksi Middleware Sanctum (Halaman Login)**
   ![Halaman Login Sanctum](screenshots/01_login.png)

2. **Tampilan Awal Ketika Belum Ada Task**
   ![Tampilan Awal Kosong](screenshots/02_index_empty.png)

3. **Menambahkan Task Baru (Create) & Pesan Sukses**
   ![Create Task Berhasil](screenshots/03_create_success.png)

4. **Halaman Form Edit Tugas (`GET /tasks/{id}/edit`)**
   ![Form Edit Tugas](screenshots/04_edit_form.png)

5. **Memperbarui Task & Status Menjadi `completed` (Update)**
   ![Update Task Berhasil](screenshots/05_update_success.png)

6. **Menghapus Task (Delete) & Pesan Sukses**
   ![Delete Task Berhasil](screenshots/06_delete_success.png)
"# week-12" 
