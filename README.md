# Profil Dev

**Nama Proyek**: Sistem Pengelolaan Kerja Kelompok

**Nama Dev**: Ammar

---

## Deskripsi Proyek
### Latar Belakang

Dalam lingkungan kampus, mahasiswa sering diberi tugas atau proyek kelompok. Namun, masalah yang muncul antara lain:

- Sulit membagi tugas secara adil dan jelas

- Minimnya komunikasi antaranggota, sehingga progres tidak terpantau

- Beberapa anggota tidak aktif atau tidak tahu perkembangan terakhir

- Kesulitan mendokumentasikan kontribusi setiap anggota

Untuk itu, saya mengembangkan aplikasi Sistem Pengelolaan Kerja Kelompok berbasis Laravel, yang membantu mencatat, membagi, dan memonitor tugas secara digital, sehingga kerja kelompok lebih terstruktur, transparan, dan efisien.

### Tujuan Proyek

1. Mempermudah pembagian tugas dalam kelompok secara terorganisir.

2. Mencatat setiap progres pekerjaan anggota kelompok.

3. Memberikan notifikasi dan pengingat deadline tugas.

4. Memastikan semua anggota terlibat sesuai peran masing-masing.

5. Menyediakan laporan aktivitas sebagai bahan evaluasi kerja kelompok.

### Fitur Proyek

- Autentikasi Pengguna: Login & register untuk ketua dan anggota.

- Manajemen Kelompok: Ketua membuat kelompok, menambahkan anggota.

- Manajemen Proyek: Buat project baru, kelola deskripsi & timeline.

- Task Management: Tambah tugas, tetapkan deadline, assign ke anggota tertentu.

- Progress Tracking: Status tugas (To-Do, In Progress, Done) & persentase progress project.

- Komentar & Diskusi: Forum per tugas agar komunikasi terarah.

- File Sharing: Upload dokumen/lampiran terkait project.

- Dashboard & Laporan: Grafik progress dan laporan kontribusi tiap anggota.

### Manfaat

- Membantu kelompok bekerja lebih teratur dan profesional.

- Mengurangi miskomunikasi antaranggota.

- Meningkatkan produktivitas dengan pembagian tugas yang jelas.

- Mempermudah monitoring oleh ketua kelompok.

- Menyediakan data riil untuk evaluasi kerja sama tim.

---

## ERD
### Database
1. **Users**  
Semua pengguna (ketua & anggota).  
Atribut penting:  
    - id
    - name
    - email
    - password
    - timestamps
    
2. **Groups(Project)**
Satu kelompok = satu project  
Atribut:
    - id
    - name
    - description
    - created_by (user_id → ketua)
    - timestamps

3. **group_user** (Memberships)  
Pivot untuk hubungan many-to-many antara user & group.  
Atribut:
    - id
    - group_id
    - user_id
    - role → (leader / member)
    - timestamps

4. **Tasks**  
Inti dari sistem.  
Atribut:
    - id
    - group_id
    - created_by (yang membuat task → bisa ketua/member)
    - assigned_to (yang dikerjain)
    - title
    - description
    - deadline
    - status →
        - waiting_approval (member buat tugas)
        - todo (diapprove create sama ketua)
        - in_progress (sedang dikerjakan)
        - done_pending (member submit tugas)
        - done_verified (diapprove done sama ketua)
    - progress_percent
    - timestamps

5. Task Comments  
Komentar + diskusi tiap task.  
Atribut:
    - id
    - task_id
    - user_id
    - comment
    - timestamps

6. Files  
File upload untuk tiap task.  
Atribut:
    - id
    - task_id
    - uploaded_by
    - file_path
    - original_name
    - timestamps

7. Activity Logs  
Untuk catatan histori aktivitas.  
Atribut:
    - id
    - user_id
    - group_id
    - task_id
    - action
    - timestamps

### Relationship
| **Relasi**                      | **Kardinalitas** | **Keterangan**                                                         |
| :------------------------------ | :--------------- |:---------------------------------------------------------------------- |
| Users ↔ Groups (via group_user) | M : N            | Satu user bisa ikut banyak group, satu group bisa punya banyak anggota |
| Groups → Tasks                  | 1 : M            | Satu group (project) memiliki banyak task                              |
| Users → Tasks (created_by)      | 1 : M            | Satu user dapat membuat banyak task                                    |
| Users → Tasks (assigned_to)     | 1 : M            | Satu user dapat menerima/mengerjakan banyak task                       |
| Tasks → Task_Comments           | 1 : M            | Satu task memiliki banyak komentar                                     |
| Tasks → Files                   | 1 : M            | Satu task memiliki banyak file lampiran                                |
| Users → Activity_Logs           | 1 : M            | Satu user dapat menghasilkan banyak aktivitas                          |
| Groups → Activity_Logs          | 1 : M            | Satu group memiliki banyak log aktivitas                               |
| Tasks → Activity_Logs           | 1 : M            | Satu task memiliki banyak log aktivitas                                |

#### Diagram
```mermaid
erDiagram
    USERS ||--o{ TASKS : ""
    USERS ||--o{ GROUP_USER : ""
    GROUP_USER }o--|| GROUPS : ""
    GROUPS ||--o{ TASKS : ""
    USERS ||--o{ TASK_COMMENTS : ""
    TASKS ||--o{ TASK_COMMENTS : ""
    USERS ||--o{ FILES : ""
    TASKS ||--o{ FILES : ""
    TASKS ||--o{ ACTIVITY_LOGS : ""
    GROUPS ||--o{ ACTIVITY_LOGS : ""
    USERS ||--o{ ACTIVITY_LOGS : ""
```

## Lingkup Proyek
<!-- 
### Non Functional requirement
#### Performance
- Sistem harus dapat handling 10–15 anggota per grup dengan load ringan.

#### Security
* Password disimpan dengan hashing (default Laravel).  
* Hanya ketua yang boleh assign.

#### Usability
* UI sederhana agar mahasiswa mudah pakai.

#### Reliability
* Backup file upload disimpan di storage Laravel. 
-->

<!--
### Constraint dan Assumption
#### Assumptions
* Satu project = satu group
* Jumlah anggota maksimal 10
* Ketua tidak bisa leave group
* Member hanya bisa join lewat invite

#### Constraints
* File upload maksimal 10 MB
* Deadline task wajib tanggal valid 
-->

<!-- 
- **Output**: Aplikasi berbasis web untuk mengelola kerja kelompok.
- **Batasan**: Fokus untuk kerja kelompok skala kecil-menengah (3–10 orang). 
-->

### User Use Case
1. **Use Case Ketua**
    - Use Case Ketua
    - Membuat group
    - Menambah/menghapus anggota
    - Membuat & assign task
    - Review “done_pending” → memverifikasi task
    - Melihat laporan kontribusi

2. **Use Case Member**
    - Mengerjakan task
    - Mengupdate progress
    - Menandai task selesai
    - Komentar
    - Upload file

<!--
- Leader dapat assign task
- Member dapat membuat task tapi harus approval
- Member tidak dapat meng-assign task ke orang lain
- Leader dapat mengubah status manual jika darurat -->

### Alur Kerja Sistem (Konsep)

1. **User Login**
    - User login melalui form Breeze
    - Request ke `/login` → AuthController
    - Laravel Auth memeriksa email + password
    - Jika valid → session dibuat 
    - User diarahkan ke dashboard sesuai peran

2. **Ketua Membuat Group**
    - User klik Create Group
    - Controller menerima input dan validasi
    - GroupService membuat group
    - ActivityLogService mencatat "membuat group"
    - User otomatis masuk sebagai leader di tabel group_user

3. **Menambah Anggota**
    - Leader memasukkan email anggota
    - Controller cek apakah user ada
    - Menambah ke tabel group_user
    - Log aktivitas: "menambah anggota"

4. **Membuat Task**
    - User buka form "create task"
    - Controller validasi data
    - TaskService menyimpan task:
      - status = `waiting_approval` jika member
      - status = `todo` jika leader membuat langsung
    - Log aktivitas disimpan

5. **Meng-assign Task (Leader)**
    - Leader memilih assigned user
    - Task diperbarui di database
    - Log: "Assign task ke User X"

6. **Update Progress**
    - Hanya assigned_to user bisa update
    - Assigned user update progress (0–100%)
    - Status berubah otomatis: `todo` → `in_progress`
    - Jika user klik "selesaikan tugas": status = `done_pending` (menunggu verifikasi leader)

7. **Verifikasi Tugas**
    - Leader menerima pemberitahuan
    - Leader klik "Verify"
    - Status task = `done_verified`
    - Progress project dihitung ulang
    - Log aktivitas disimpan

8. **Komentar pada Task**
    - User menulis komentar
    - Controller menyimpan komentar
    - Log: "meninggalkan komentar pada task #id"

9. **File Upload**
    - User upload file
    - File disimpan di storage
    - Model File menyimpan path
    - Log dicatat

10. **Dashboard & Laporan**
     - Controller mengambil semua group + tasks
     - TaskService hitung progress project (total verified vs total tasks)
     - Chart.js menampilkan grafik: task distribution, progress per anggota, aktivitas terakhir

### Teknologi
- Laravel 12
- Laravel Breeze
- MySQL
- TailwindCSS
- Chart.js
- Composer + NPM
- PHP 8.4
- Storage Laravel (file upload)

### Arsitektur
<!-- 
#### 1. Presentation Layer (Frontend)
Bagian yang berinteraksi langsung dengan pengguna:  

- Blade / TailwindCSS
- Form login/register (dari Laravel Breeze)
- Halaman dashboard
- Halaman groups, tasks, komentar, laporan
- Chart.js untuk visualisasi progress/kontribusi

Fungsi layer ini:

- Menampilkan data dari backend
- Menerima input dari user
- Mengirim request ke server

#### 2. Application Layer (Controller Layer)
Di Laravel = Controller.   
Contoh controller:

- GroupController (create, store, show, update, destroy, addMember, removeMember)
- TaskController (index, create, store, show, update, destroy, updateStatus, updateProgress)
- CommentController (store, destroy)
- ActivityLogController (index, show)

Fungsinya:
- Memproses request dari user
- Validasi input
- Memanggil model atau service
- Memilih view yang ditampilkan
- Controller tidak boleh berisi logika bisnis yang berat

#### 3. Domain / Business Logic Layer (Service Layer)

Ini opsional, tapi sangat rapi untuk project besar.   
**Contoh Service:**
- TaskService (createTask, assignTask, updateStatus, verifyTask)
- GroupService (createGroup, addMember, removeMember)
- ActivityLogService (logActivity, getActivityHistory)

**Fungsinya:**
- Mengatur aturan kerja sistem
- Menentukan siapa yang boleh membuat task
- Menentukan bagaimana status task berubah
- Mengatur log aktivitas
- Memberi tahu apakah user boleh meng-edit group
- Alur progress (todo → in_progress → done_pending → done_verified)

Service membuat controller tetap clean.

#### 4. Data Layer (Model / Repository / Eloquent ORM)
Model berhubungan langsung ke database:

- User
- Group
- Task
- Comment
- File
- ActivityLog

Tugas layer:

- Menjalankan query
- Relasi antar tabel (hasMany, belongsTo, belongsToMany)
- Mengelola data (create, update, delete)

Laravel Eloquent memudahkan operasi CRUD tanpa SQL manual.

#### 5. Storage Layer

Tempat menyimpan file:

- File lampiran dari task (images/documents)
- Foto profile (opsional)
- Log file system

Laravel menyediakan Storage untuk:

- upload file
- delete file
- mengatur path & visibility

#### 6. Authentication Layer

Disediakan oleh Laravel Breeze:

- Login
- Register
- Middleware auth
- Proteksi route
- Session management

Tanpa Breeze, kamu harus buat manual. Dengan Breeze, praktis dan aman.

#### 7. Authorization Layer

Untuk menentukan siapa boleh apa.

Contoh rule:
- hanya leader boleh meng-assign task
- member boleh membuat task tapi harus di-approve
- hanya assigned user boleh update progress
- hanya leader boleh verifikasi tugas

Laravel punya:
- Gate
- Policy

Struktur otorisasi kamu cocok pakai Policy. 
-->

#### Diagram
```mermaid
flowchart TD

%% ===============================
%%          PRESENTATION
%% ===============================
subgraph Presentation_Layer["Presentation Layer (Frontend)"]
    A1[Blade Templates]
    A2[TailwindCSS]
    A3["Laravel Breeze Auth Views<br/>(Login/Register)"]
    A4[Dashboard, Groups, Tasks, Comments Pages]
    A5[Chart.js Visualizations]
end

%% ===============================
%%          CONTROLLER
%% ===============================
subgraph Controller_Layer["Application Layer (Controller)"]
    B1[GroupController]
    B2[TaskController]
    B3[CommentController]
    B4[ActivityLogController]
end

%% ===============================
%%          SERVICE
%% ===============================
subgraph Service_Layer["Domain / Business Logic Layer (Service)"]
    C1[GroupService]
    C2[TaskService]
    C3[ActivityLogService]
end

%% ===============================
%%          DATA
%% ===============================
subgraph Data_Layer["Data Layer (Model / Eloquent ORM)"]
    D1[User Model]
    D2[Group Model]
    D3[Task Model]
    D4[Comment Model]
    D5[File Model]
    D6[ActivityLog Model]
end

%% ===============================
%%          STORAGE
%% ===============================
subgraph Storage_Layer["Storage Layer"]
    E1["Local Storage<br/>/storage/app"]
    E2["Public Storage<br/>/storage/app/public"]
end

%% ===============================
%%       AUTHENTICATION
%% ===============================
subgraph Auth_Layer["Authentication Layer (Laravel Breeze)"]
    F1[Login & Register]
    F2[Middleware auth]
    F3[Session Management]
end

%% ===============================
%%       AUTHORIZATION
%% ===============================
subgraph Authorization_Layer["Authorization Layer (Policy + Gate)"]
    G1[GroupPolicy]
    G2[TaskPolicy]
    G3[Admin/Leader Role Rules]
end

%% ===== FLOW ARROWS ======

A1 --> B1
A1 --> B2
A1 --> B3
A1 --> B4
A3 --> F1

B1 --> C1
B2 --> C2
B3 --> C2
B4 --> C3

C1 --> D2
C1 --> D1

C2 --> D3
C2 --> D4
C2 --> D5
C2 --> D1

C3 --> D6

B2 --> G2
B1 --> G1
B4 --> G3

D5 --> E1
D5 --> E2
```