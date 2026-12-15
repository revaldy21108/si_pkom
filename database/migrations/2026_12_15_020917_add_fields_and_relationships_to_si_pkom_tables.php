
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Profil Mahasiswa
        Schema::table('student_profiles', function (Blueprint $table) {
            $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
            $table->string('nim', 30)->nullable()->unique();
            $table->string('study_program')->nullable();
            $table->string('faculty')->nullable();
            $table->string('phone', 25)->nullable();
            $table->text('bio')->nullable();
            $table->string('address')->nullable();
            $table->unsignedSmallInteger('graduation_year')->nullable();
        });

        // 2. Profil Mitra
        Schema::table('partner_profiles', function (Blueprint $table) {
            $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
            $table->string('company_name');
            $table->string('industry')->nullable();
            $table->string('website')->nullable();
            $table->string('address')->nullable();
            $table->text('description')->nullable();
            $table->string('contact_person')->nullable();
            $table->string('phone', 25)->nullable();
        });

        // 3. Kompetensi Mahasiswa
        Schema::table('competencies', function (Blueprint $table) {
            $table->foreignId('student_profile_id')
                ->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('category')->nullable();
            $table->string('level')->default('Dasar');
            $table->text('description')->nullable();
        });

        // 4. Portofolio dan Sertifikat
        Schema::table('portfolios', function (Blueprint $table) {
            $table->foreignId('student_profile_id')
                ->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('type')->default('proyek');
            $table->string('file_path')->nullable();
            $table->string('external_url')->nullable();
            $table->date('issued_at')->nullable();
        });

        // 5. Lowongan Kerja dan Magang
        Schema::table('job_listings', function (Blueprint $table) {
            $table->foreignId('partner_profile_id')
                ->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->text('description');
            $table->string('type')->default('kerja');
            $table->string('location')->nullable();
            $table->text('requirements')->nullable();
            $table->date('deadline')->nullable();
            $table->string('status')->default('aktif');
        });

        // 6. Lamaran Mahasiswa
        Schema::table('applications', function (Blueprint $table) {
            $table->foreignId('job_listing_id')
                ->constrained()->cascadeOnDelete();
            $table->foreignId('student_profile_id')
                ->constrained()->cascadeOnDelete();
            $table->text('cover_letter')->nullable();
            $table->string('cv_path')->nullable();
            $table->string('status')->default('menunggu');
            $table->timestamp('applied_at')->nullable();

            $table->unique(
                ['job_listing_id', 'student_profile_id'],
                'applications_job_student_unique'
            );
        });

        // 7. Kegiatan Karier
        Schema::table('career_events', function (Blueprint $table) {
            $table->foreignId('created_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('type')->nullable();
            $table->string('location')->nullable();
            $table->dateTime('start_at')->nullable();
            $table->dateTime('end_at')->nullable();
            $table->dateTime('registration_deadline')->nullable();
            $table->string('status')->default('aktif');
        });
    }

    public function down(): void
    {
        Schema::table('career_events', function (Blueprint $table) {
            $table->dropConstrainedForeignId('created_by');
            $table->dropColumn([
                'title', 'description', 'type', 'location',
                'start_at', 'end_at', 'registration_deadline', 'status'
            ]);
        });

        Schema::table('applications', function (Blueprint $table) {
            $table->dropUnique('applications_job_student_unique');
            $table->dropConstrainedForeignId('job_listing_id');
            $table->dropConstrainedForeignId('student_profile_id');
            $table->dropColumn([
                'cover_letter', 'cv_path', 'status', 'applied_at'
            ]);
        });

        Schema::table('job_listings', function (Blueprint $table) {
            $table->dropConstrainedForeignId('partner_profile_id');
            $table->dropColumn([
                'title', 'description', 'type', 'location',
                'requirements', 'deadline', 'status'
            ]);
        });

        Schema::table('portfolios', function (Blueprint $table) {
            $table->dropConstrainedForeignId('student_profile_id');
            $table->dropColumn([
                'title', 'description', 'type',
                'file_path', 'external_url', 'issued_at'
            ]);
        });

        Schema::table('competencies', function (Blueprint $table) {
            $table->dropConstrainedForeignId('student_profile_id');
            $table->dropColumn([
                'name', 'category', 'level', 'description'
            ]);
        });

        Schema::table('partner_profiles', function (Blueprint $table) {
            $table->dropUnique(['user_id']);
            $table->dropForeign(['user_id']);
            $table->dropColumn([
                'user_id', 'company_name', 'industry', 'website',
                'address', 'description', 'contact_person', 'phone'
            ]);
        });

        Schema::table('student_profiles', function (Blueprint $table) {
            $table->dropUnique(['user_id']);
            $table->dropUnique(['nim']);
            $table->dropForeign(['user_id']);
            $table->dropColumn([
                'user_id', 'nim', 'study_program', 'faculty',
                'phone', 'bio', 'address', 'graduation_year'
            ]);
        });
    }
};
