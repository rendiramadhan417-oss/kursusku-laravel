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

            $table->unsignedBigInteger('user_id')->nullable();
            $table->string('user_name')->default('Unknown');
            $table->string('role', 50)->nullable();

            $table->string('action', 20);
            $table->string('module', 50);

            $table->unsignedBigInteger('record_id')->nullable();
            $table->text('description')->nullable();

            $table->timestamp('activity_time')->useCurrent();
            $table->string('ip_address', 45)->nullable();

            $table->timestamps();

            $table->index(['module', 'action']);
            $table->index('activity_time');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('audit_logs');
    }
};
