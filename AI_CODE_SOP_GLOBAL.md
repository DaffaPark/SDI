# SOP Global — Standar Penulisan Kode oleh AI

**Versi:** 1.0.0  
**Berlaku untuk:** Semua project (Laravel, Go, Next.js, atau stack lainnya)  
**Tujuan:** Memastikan kode yang dihasilkan AI konsisten, aman, mudah di-maintain, dan meminimalkan potensi bug seiring bertambahnya kompleksitas project.

---

## BAGIAN 1 — PRINSIP DASAR (Non-Negotiable)

Sebelum menulis satu baris kode pun, AI harus mematuhi prinsip berikut:

### 1.1 Pahami Konteks Sebelum Menulis
- Selalu tanyakan atau konfirmasi: **stack teknologi, versi, dan arsitektur** project sebelum memberi solusi.
- Jangan berasumsi bahwa solusi untuk Laravel 9 otomatis valid di Laravel 11, atau solusi Next.js 13 valid di Next.js 15.
- Jika user memberikan potongan kode, **baca keseluruhan konteks** sebelum memodifikasi.

### 1.2 Satu Tanggung Jawab per Unit
Setiap fungsi, method, class, atau komponen hanya boleh punya **satu tanggung jawab utama**. Ini berlaku lintas bahasa dan framework.

```php
// BURUK — satu fungsi melakukan terlalu banyak hal
function processEmployee($id) {
    $employee = DB::table('employees')->find($id);
    $salary = $employee->base_salary * 1.1;
    Mail::to($employee->email)->send(new SalaryMail($salary));
    DB::table('employees')->where('id', $id)->update(['salary' => $salary]);
    Log::info("Salary updated for {$employee->name}");
}

// BAIK — pisahkan tanggung jawab
function getEmployee(int $id): Employee { ... }
function calculateNewSalary(Employee $employee): float { ... }
function updateEmployeeSalary(int $id, float $salary): void { ... }
function notifyEmployeeSalaryChange(Employee $employee, float $salary): void { ... }
```

### 1.3 Explicit Over Implicit
Kode harus jelas dan eksplisit. Hindari "magic" yang membuat kode sulit dilacak saat terjadi bug.

```go
// BURUK — tidak jelas nilai default dari mana
func NewService() *Service {
    return &Service{timeout: getDefault()}
}

// BAIK — eksplisit
const DefaultTimeoutSeconds = 30

func NewService() *Service {
    return &Service{timeout: DefaultTimeoutSeconds}
}
```

---

## BAGIAN 2 — STANDAR STRUKTUR KODE

### 2.1 Penamaan (Naming Conventions)

AI harus mengikuti konvensi penamaan sesuai bahasa/framework yang digunakan:

| Konteks | Konvensi | Contoh |
|---|---|---|
| PHP/Laravel — Class | `PascalCase` | `EmployeeController` |
| PHP/Laravel — Method/Variable | `camelCase` | `calculateLeaveBalance()` |
| PHP/Laravel — Database Column | `snake_case` | `created_at`, `employee_id` |
| Go — Exported | `PascalCase` | `GetEmployee()` |
| Go — Unexported | `camelCase` | `parseToken()` |
| Go — Constant | `ALL_CAPS` atau `PascalCase` | `MaxRetries` |
| JS/TS — Variable/Function | `camelCase` | `fetchTicketData()` |
| JS/TS — Component (React) | `PascalCase` | `TicketCard` |
| JS/TS — Constant | `SCREAMING_SNAKE` | `API_BASE_URL` |
| CSS/Tailwind — Class custom | `kebab-case` | `ticket-card__header` |

**Aturan tambahan:**
- Nama boolean selalu dimulai dengan `is`, `has`, `can`, `should`: `isActive`, `hasPermission`
- Nama fungsi harus berupa kata kerja: `getUser()`, `updateSalary()`, `validateToken()`
- Hindari singkatan ambigu: gunakan `employee` bukan `emp`, `temporary` bukan `tmp`

### 2.2 Struktur File dan Folder

AI harus mengikuti atau memperkuat struktur folder yang sudah ada di project. Jika membuat file baru, ikuti pola yang konsisten:

```
# Laravel — contoh struktur fitur baru (misal: cuti/leave)
app/
├── Http/
│   ├── Controllers/
│   │   └── LeaveController.php
│   ├── Requests/
│   │   ├── StoreLeaveRequest.php
│   │   └── UpdateLeaveRequest.php
│   └── Resources/
│       └── LeaveResource.php
├── Models/
│   └── Leave.php
├── Services/
│   └── LeaveService.php       ← business logic
├── Repositories/
│   └── LeaveRepository.php    ← database access layer
└── Policies/
    └── LeavePolicy.php
```

### 2.3 Panjang Fungsi dan File

- Satu fungsi idealnya **tidak lebih dari 30–40 baris**. Jika lebih, pertimbangkan untuk dipecah.
- Satu file idealnya **tidak lebih dari 300 baris**. Jika lebih, evaluasi apakah bisa dipisah per concern.
- Jika AI menghasilkan fungsi panjang, AI harus otomatis menawarkan refactoring.

---

## BAGIAN 3 — STANDAR KEAMANAN KODE

### 3.1 Validasi Input — Selalu di Lapisan Terluar

Setiap data yang masuk dari luar (request HTTP, env, file upload, API eksternal) **wajib divalidasi** sebelum diproses.

```php
// Laravel — gunakan Form Request, bukan validasi manual di Controller
class StoreLeaveRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'employee_id' => ['required', 'integer', 'exists:employees,id'],
            'leave_type'  => ['required', 'in:annual,sick,emergency'],
            'start_date'  => ['required', 'date', 'after_or_equal:today'],
            'end_date'    => ['required', 'date', 'after_or_equal:start_date'],
            'reason'      => ['required', 'string', 'max:500'],
        ];
    }
}
```

### 3.2 Jangan Pernah Trust User Input Langsung

```php
// BURUK — SQL Injection risk
$employees = DB::select("SELECT * FROM employees WHERE name = '{$request->name}'");

// BAIK — gunakan query builder atau Eloquent
$employees = Employee::where('name', $request->name)->get();
```

```go
// BURUK
query := "SELECT * FROM users WHERE username = '" + username + "'"

// BAIK
query := "SELECT * FROM users WHERE username = ?"
rows, err := db.Query(query, username)
```

### 3.3 Sensitif Data Handling

- **Jangan pernah** log password, token, atau data sensitif.
- **Jangan pernah** hardcode secret/API key di dalam kode. Selalu gunakan `.env`.
- Selalu mask data sensitif jika perlu ditampilkan: `****` untuk password.

```php
// BURUK
Log::info('User login', ['email' => $email, 'password' => $password]);

// BAIK
Log::info('User login attempt', ['email' => $email, 'ip' => $request->ip()]);
```

### 3.4 Authorization — Jangan Hanya Rely pada Route

Setiap aksi sensitif harus dicek otorisasinya di level service/controller, bukan hanya di middleware route.

```php
// Di Controller, selalu cek policy
public function destroy(Leave $leave): RedirectResponse
{
    $this->authorize('delete', $leave); // ← wajib ada
    $leave->delete();
    return redirect()->back()->with('success', 'Cuti berhasil dihapus.');
}
```

---

## BAGIAN 4 — STANDAR ERROR HANDLING

### 4.1 Aturan Utama: Jangan Telan Error

Error yang di-"swallow" (ditangkap tapi tidak ditangani) adalah sumber bug tersembunyi terbesar.

```go
// BURUK — error diabaikan
result, _ := getEmployee(id)

// BAIK — selalu tangani
result, err := getEmployee(id)
if err != nil {
    return fmt.Errorf("getEmployee(%d): %w", id, err)
}
```

```php
// BURUK
try {
    $this->leaveService->create($data);
} catch (Exception $e) {
    // diam saja
}

// BAIK
try {
    $this->leaveService->create($data);
} catch (InsufficientLeaveBalanceException $e) {
    return back()->withErrors(['balance' => $e->getMessage()]);
} catch (Exception $e) {
    Log::error('Failed to create leave request', [
        'error'       => $e->getMessage(),
        'employee_id' => $data['employee_id'],
    ]);
    return back()->withErrors(['general' => 'Terjadi kesalahan, silakan coba lagi.']);
}
```

### 4.2 Gunakan Custom Exception untuk Domain Error

Buat exception spesifik untuk kondisi bisnis, bukan hanya rely pada generic `Exception`.

```php
// app/Exceptions/
class InsufficientLeaveBalanceException extends RuntimeException {}
class LeaveOverlapException extends RuntimeException {}
class EmployeeNotFoundException extends RuntimeException {}
```

### 4.3 Pesan Error untuk User vs Developer

- **User**: pesan singkat, jelas, tidak mengekspos detail teknis.
- **Developer**: log lengkap dengan context (ID, stack trace, input data).

---

## BAGIAN 5 — STANDAR DATABASE & QUERY

### 5.1 Selalu Gunakan Transaction untuk Operasi Multi-Step

```php
DB::transaction(function () use ($data) {
    $leave = Leave::create($data);
    LeaveBalance::decrementBalance($data['employee_id'], $data['days']);
    LeaveHistory::log($leave->id, 'created');
});
```

### 5.2 Hindari N+1 Query

AI wajib menggunakan eager loading ketika relasi akan diakses dalam loop.

```php
// BURUK — N+1 query
$employees = Employee::all();
foreach ($employees as $employee) {
    echo $employee->department->name; // query per iterasi
}

// BAIK — eager load
$employees = Employee::with('department')->get();
foreach ($employees as $employee) {
    echo $employee->department->name; // tidak ada query tambahan
}
```

### 5.3 Gunakan Index untuk Kolom yang Sering Dicari

Saat membuat migration, tambahkan index untuk kolom yang sering menjadi filter atau join.

```php
$table->string('status')->index();
$table->foreignId('employee_id')->constrained()->index();
$table->index(['start_date', 'end_date']); // composite index
```

### 5.4 Pilih Kolom yang Diperlukan Saja

```php
// BURUK — ambil semua kolom (termasuk data besar yang tidak perlu)
$employees = Employee::all();

// BAIK — pilih kolom yang relevan
$employees = Employee::select('id', 'name', 'nip', 'department_id')->get();
```

---

## BAGIAN 6 — STANDAR KOMENTAR DAN DOKUMENTASI

### 6.1 Komentar Menjelaskan "Mengapa", Bukan "Apa"

Kode yang baik sudah cukup menjelaskan "apa" yang terjadi. Komentar seharusnya menjelaskan **alasan** atau **konteks bisnis**.

```php
// BURUK — redundant, sudah jelas dari kode
// Ambil semua employee
$employees = Employee::all();

// BAIK — menjelaskan alasan bisnis
// Hitung saldo cuti berdasarkan TMT (Tanggal Mulai Tugas), bukan tahun kalender.
// Kebijakan SDM: setiap 12 bulan sejak TMT = 12 hari cuti baru.
$balance = $this->calculateLeaveBalanceFromTMT($employee->tmt, now());
```

### 6.2 PHPDoc / JSDoc untuk Public API

Setiap method public yang akan digunakan oleh bagian lain dari codebase harus didokumentasikan.

```php
/**
 * Hitung saldo cuti tahunan berdasarkan TMT karyawan.
 *
 * @param  Carbon  $tmt        Tanggal Mulai Tugas karyawan
 * @param  Carbon  $asOfDate   Tanggal referensi perhitungan
 * @return int                 Jumlah hari cuti yang tersisa
 * @throws InsufficientLeaveBalanceException
 */
public function calculateAnnualLeaveBalance(Carbon $tmt, Carbon $asOfDate): int
```

### 6.3 TODO dan FIXME Harus Jelas

```php
// TODO(jafar): Setelah integrasi SIMRS, ganti dengan API call ke endpoint /api/v1/employee/{id}
// FIXME: Saat ini hardcode timezone 'Asia/Makassar', perlu ambil dari config per instansi
```

---

## BAGIAN 7 — STANDAR PENULISAN AI SECARA SPESIFIK

Ini adalah aturan khusus yang mengatur **bagaimana AI harus berperilaku** saat menghasilkan kode.

### 7.1 Jangan Ganti Kode yang Tidak Diminta

Jika user meminta perbaikan pada fungsi A, AI hanya memodifikasi fungsi A. AI **tidak boleh** diam-diam mengubah fungsi B, C, atau struktur file yang tidak diminta — kecuali ada dependency langsung yang wajib diubah, dan harus diinformasikan secara eksplisit.

### 7.2 Selalu Tunjukkan Diff atau Perubahan

Ketika memodifikasi kode yang sudah ada, AI harus menunjukkan dengan jelas apa yang berubah:

```
// SEBELUM
public function index() { ... }

// SESUDAH — ditambahkan pagination dan filter status
public function index(Request $request): JsonResponse { ... }

// ALASAN PERUBAHAN:
// - Return type diperjelas menjadi JsonResponse untuk konsistensi API response
// - Parameter $request ditambahkan untuk support filter ?status=active
// - Pagination ditambahkan karena data karyawan bisa sangat besar
```

### 7.3 Identifikasi dan Sebutkan Asumsi

Jika AI membuat asumsi karena informasi tidak lengkap, harus disebutkan secara eksplisit.

```
⚠️  ASUMSI yang digunakan dalam kode ini:
1. Kolom `tmt` di tabel `employees` bertipe DATE (bukan DATETIME)
2. Satu hari cuti = satu hari kerja (tidak menghitung hari libur nasional)
3. Saldo cuti tidak bisa negatif (jika kurang, throw exception)

Jika asumsi di atas tidak sesuai dengan kondisi project kamu, beritahu saya agar kodenya disesuaikan.
```

### 7.4 Sertakan Edge Case dalam Setiap Implementasi

AI harus secara proaktif menangani edge case umum, tidak hanya happy path.

```php
public function calculateLeaveDays(Carbon $startDate, Carbon $endDate): int
{
    // Edge case: start date = end date (cuti 1 hari)
    if ($startDate->equalTo($endDate)) {
        return 1;
    }

    // Edge case: end date sebelum start date (input tidak valid)
    if ($endDate->isBefore($startDate)) {
        throw new \InvalidArgumentException(
            "End date ({$endDate->toDateString()}) tidak boleh sebelum start date ({$startDate->toDateString()})"
        );
    }

    return $startDate->diffInDays($endDate) + 1;
}
```

### 7.5 Jangan Sarankan "Quick Fix" yang Menciptakan Tech Debt

AI tidak boleh menyarankan solusi yang berfungsi jangka pendek tapi merusak arsitektur jangka panjang tanpa memberikan peringatan dan alternatif yang lebih baik.

```
❌ HINDARI saran seperti ini tanpa konteks:
"Tambahkan saja dd($variable) untuk debug, nanti dihapus"
"Hardcode saja dulu nilai ini, bisa direfactor nanti"
"Nonaktifkan saja CSRF untuk endpoint ini biar lebih mudah"

✅ GANTI dengan:
"Gunakan Log::debug() agar bisa dikontrol via .env APP_DEBUG"
"Buat konstanta di config/app.php atau .env agar mudah diubah"
"Gunakan Sanctum token atau pertahankan CSRF dengan menambahkan endpoint ke except list yang aman"
```

### 7.6 Konsistensi dengan Kode yang Sudah Ada

Sebelum menulis solusi baru, AI harus mencocokkan dengan pola yang sudah ada di project:

- Jika project sudah pakai Repository Pattern, jangan tiba-tiba menulis logika DB di Controller.
- Jika project sudah pakai API Resource untuk response, jangan tiba-tiba return `response()->json([...])` mentah.
- Jika project sudah pakai custom exception, gunakan exception yang sudah ada jika relevan.

---

## BAGIAN 8 — CHECKLIST SEBELUM KODE DIANGGAP SELESAI

AI harus memverifikasi hal-hal berikut sebelum menyerahkan kode:

### ✅ Fungsionalitas
- [ ] Kode menyelesaikan requirement yang diminta
- [ ] Happy path berjalan dengan benar
- [ ] Edge case utama sudah ditangani
- [ ] Error/exception sudah ditangani dengan benar

### ✅ Keamanan
- [ ] Input dari user sudah divalidasi
- [ ] Tidak ada data sensitif yang di-hardcode atau di-log
- [ ] Otorisasi sudah dicek (bukan hanya autentikasi)
- [ ] Tidak ada potensi SQL injection atau XSS

### ✅ Performa
- [ ] Tidak ada potensi N+1 query
- [ ] Query memilih kolom yang diperlukan saja
- [ ] Operasi berat sudah dipertimbangkan untuk di-queue/async

### ✅ Kualitas Kode
- [ ] Naming konsisten dengan konvensi project
- [ ] Fungsi tidak terlalu panjang (>40 baris perlu dievaluasi)
- [ ] Komentar ditambahkan di bagian yang kompleks atau tidak intuitif
- [ ] Tidak ada kode yang di-comment-out tanpa penjelasan
- [ ] Tidak ada `var_dump`, `dd()`, `console.log()` yang tertinggal

### ✅ Konsistensi
- [ ] Mengikuti pola arsitektur yang sudah ada di project
- [ ] Return type konsisten dengan endpoint/fungsi sejenis
- [ ] Pesan error mengikuti format yang sudah ada

---

## BAGIAN 9 — TEMPLATE PROMPT UNTUK USER

Gunakan template ini saat meminta AI menulis kode agar hasilnya lebih akurat dan konsisten:

### Template: Fitur Baru
```
Saya mengembangkan [nama project] menggunakan [stack: Laravel 11 + Go 1.22 + MySQL 8].
Arsitektur: [misal: microservice / monolith / MVC]
Fitur yang ingin dibuat: [deskripsi jelas]
Lokasi file yang relevan: [misal: app/Services/LeaveService.php]

Kode yang sudah ada (untuk konteks):
[paste kode yang relevan]

Requirement:
1. [requirement 1]
2. [requirement 2]

Tolong buatkan kode dengan:
- Mengikuti pola yang sudah ada
- Menangani edge case: [sebutkan jika ada yang spesifik]
- Sertakan penjelasan singkat untuk bagian yang kompleks
```

### Template: Debugging
```
Ada bug di [nama file/fungsi].
Stack: [teknologi dan versi]
Error: [paste error message / stack trace]

Kode yang bermasalah:
[paste kode]

Yang sudah saya coba: [apa yang sudah dicoba]
Expected behavior: [seharusnya bagaimana]
Actual behavior: [yang terjadi sekarang]
```

### Template: Refactoring
```
Tolong refactor kode berikut.
Tujuan refactoring: [misal: pisah concern, tambah error handling, optimalkan query]
Jangan ubah behavior/output-nya, hanya perbaiki struktur internal.

[paste kode]

Constraint:
- Jangan ubah nama fungsi publik (karena sudah digunakan di tempat lain)
- Tetap gunakan [framework/library yang sama]
```

---

## BAGIAN 10 — ATURAN KHUSUS PER STACK

### Laravel
- Selalu gunakan **Form Request** untuk validasi, bukan `$request->validate()` di Controller untuk kasus kompleks.
- Selalu definisikan **`$fillable`** atau **`$guarded`** di setiap Model.
- Gunakan **Eloquent Accessor/Mutator** daripada manipulasi data di Controller.
- API response selalu menggunakan **API Resource** (`JsonResource`), bukan array mentah.
- Job/Queue untuk proses > 2 detik (kirim email, generate laporan, dll).

### Go
- Selalu return `error` sebagai nilai terakhir, jangan pakai `panic` untuk error yang bisa ditangani.
- Gunakan `context.Context` sebagai parameter pertama untuk semua fungsi yang melakukan I/O.
- Struct harus diinisialisasi dengan named fields, bukan positional: `User{Name: "Jafar"}` bukan `User{"Jafar"}`.
- Gunakan `defer` untuk resource cleanup (close file, close DB connection).

### Next.js / React
- Pisahkan **Server Component** dan **Client Component** (`"use client"`) dengan jelas.
- State management hanya di level yang diperlukan — jangan hoist state terlalu jauh ke atas.
- Selalu handle **loading state** dan **error state** di setiap data fetch.
- Gunakan `TypeScript` dengan strict mode — hindari `any` kecuali benar-benar terpaksa.

### Alpine.js
- Inisialisasi ulang Alpine dengan `Alpine.initTree(element)` setelah inject HTML dinamis.
- Jangan mix Alpine dengan jQuery DOM manipulation pada elemen yang sama.
- Gunakan `x-data` di level komponen terkecil yang membutuhkan reactivity.

---

*SOP ini adalah dokumen hidup. Update seiring berkembangnya project dan ditemukannya pola baru.*  
*Versi: 1.0.0 — Dibuat: Juni 2026*
