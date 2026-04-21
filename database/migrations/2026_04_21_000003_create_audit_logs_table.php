<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('audit_logs', function (Blueprint $table) {
            $table->id();

            $table->foreignId('actor_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('actor_email')->nullable()->index();

            // Examples: page.created, page.updated, page.deleted, user.created, user.updated, user.deleted
            $table->string('action')->index();

            // "subject_*" describes the thing that changed.
            $table->string('subject_type')->nullable()->index(); // e.g. App\Models\Page, App\Models\User
            $table->unsignedBigInteger('subject_id')->nullable()->index();
            $table->string('subject_name')->nullable();

            // Human-friendly description for quick scanning.
            $table->text('message')->nullable();

            // Arbitrary structured data (diffs, request ids, etc.)
            $table->json('meta')->nullable();

            $table->timestamps();

            $table->index(['subject_type', 'subject_id']);
            $table->index(['action', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('audit_logs');
    }
};

