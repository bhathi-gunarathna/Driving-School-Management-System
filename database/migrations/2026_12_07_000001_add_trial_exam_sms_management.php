<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('trial_category_results', function (Blueprint $table): void {
            $table->foreignId('examiner_id')->nullable()->after('recorded_by')->constrained('users')->restrictOnDelete();
            $table->date('result_date')->nullable()->after('recorded_at');
        });
        Schema::table('trial_result_histories', function (Blueprint $table): void {
            $table->string('previous_notes', 2000)->nullable()->after('previous_result');
            $table->foreignId('examiner_id')->nullable()->after('changed_by')->constrained('users')->restrictOnDelete();
        });
        Schema::table('system_settings', function (Blueprint $table): void {
            $table->string('sms_provider', 40)->nullable();
            $table->string('sms_endpoint', 500)->nullable();
            $table->text('sms_api_token')->nullable();
            $table->string('sms_sender', 40)->nullable();
            $table->text('trial_sms_template')->nullable();
            $table->text('result_sms_template')->nullable();
            $table->decimal('written_exam_pass_mark', 8, 2)->nullable();
        });
        Schema::create('sms_messages', function (Blueprint $table): void {
            $table->id();
            $table->string('dedupe_key', 190)->unique();
            $table->foreignId('student_id')->nullable()->constrained()->restrictOnDelete();
            $table->string('phone', 30);
            $table->text('body');
            $table->string('kind', 40)->default('announcement');
            $table->string('status', 20)->default('queued')->index();
            $table->unsignedSmallInteger('attempts')->default(0);
            $table->string('provider_message_id')->nullable();
            $table->text('provider_response')->nullable();
            $table->text('error_message')->nullable();
            $table->timestamp('sent_at')->nullable();
            $table->timestamps();
            $table->index(['student_id', 'status']);
        });
        Schema::create('written_exams', function (Blueprint $table): void {
            $table->id();
            $table->string('name', 180);
            $table->date('exam_date')->index();
            $table->decimal('total_marks', 8, 2)->nullable();
            $table->decimal('pass_mark', 8, 2)->nullable();
            $table->string('status', 20)->default('scheduled')->index();
            $table->foreignId('created_by')->constrained('users')->restrictOnDelete();
            $table->timestamps();
        });
        Schema::create('written_exam_participants', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('written_exam_id')->constrained()->restrictOnDelete();
            $table->foreignId('student_id')->constrained()->restrictOnDelete();
            $table->decimal('marks', 8, 2)->nullable();
            $table->string('result', 20)->default('pending')->index();
            $table->text('notes')->nullable();
            $table->timestamp('published_at')->nullable();
            $table->timestamps();
            $table->unique(['written_exam_id', 'student_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('written_exam_participants');
        Schema::dropIfExists('written_exams');
        Schema::dropIfExists('sms_messages');
        Schema::table('system_settings', function (Blueprint $table): void {
            $table->dropColumn(['sms_provider', 'sms_endpoint', 'sms_api_token', 'sms_sender', 'trial_sms_template', 'result_sms_template', 'written_exam_pass_mark']);
        });
        Schema::table('trial_result_histories', function (Blueprint $table): void {
            $table->dropConstrainedForeignId('examiner_id');
            $table->dropColumn('previous_notes');
        });
        Schema::table('trial_category_results', function (Blueprint $table): void {
            $table->dropConstrainedForeignId('examiner_id');
            $table->dropColumn('result_date');
        });
    }
};
