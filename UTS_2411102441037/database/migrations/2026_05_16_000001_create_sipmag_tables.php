<?php

/*
|--------------------------------------------------------------------------
| SIPMAG Table Design
|--------------------------------------------------------------------------
| Minimal 5 tabel yang diperlukan:
| 1) users
|    - id, name, email, password, role, remember_token, created_at, updated_at
| 2) companies
|    - id, name, email, contact_person, phone, sector, address, created_at, updated_at
| 3) internships
|    - id, student_id, company_id, supervisor_id, title, description,
|      admin_status, company_status, report_status, started_at, ended_at,
|      created_at, updated_at
| 4) reports
|    - id, internship_id, student_id, report, submitted_at, created_at, updated_at
| 5) roles (opsional)
|    - id, name, description, created_at, updated_at
|
| Migration ini membuat tabel companies, internships, reports, dan menambah kolom role
| pada tabel users.
|
| Relasi Eloquent:
| 1. User hasMany Internships (student_id)
| 2. User hasMany Internships (supervisor_id)
| 3. Company hasMany Internships
| 4. Internship belongsTo User (student_id)
| 5. Internship belongsTo Company (company_id)
| 6. Internship belongsTo User (supervisor_id)
| 7. Internship hasMany Reports
| 8. Report belongsTo Internship
| 9. Report belongsTo User (student_id)
*/

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('role')->default('mahasiswa')->after('email');
        });

        Schema::create('companies', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique()->nullable();
            $table->string('contact_person')->nullable();
            $table->string('phone')->nullable();
            $table->string('sector')->nullable();
            $table->text('address')->nullable();
            $table->timestamps();
        });

        Schema::create('internships', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('company_id')->constrained('companies')->cascadeOnDelete();
            $table->foreignId('supervisor_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('title');
            $table->text('description')->nullable();
            $table->enum('admin_status', ['menunggu', 'disetujui', 'ditolak'])->default('menunggu');
            $table->enum('company_status', ['menunggu', 'disetujui', 'ditolak'])->default('menunggu');
            $table->enum('report_status', ['belum', 'terkirim'])->default('belum');
            $table->timestamp('started_at')->nullable();
            $table->timestamp('ended_at')->nullable();
            $table->timestamps();
        });

        Schema::create('reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('internship_id')->constrained('internships')->cascadeOnDelete();
            $table->foreignId('student_id')->constrained('users')->cascadeOnDelete();
            $table->text('report');
            $table->timestamp('submitted_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reports');
        Schema::dropIfExists('internships');
        Schema::dropIfExists('companies');

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('role');
        });
    }
};
