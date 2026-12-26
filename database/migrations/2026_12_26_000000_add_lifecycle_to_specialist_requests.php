<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('specialist_requests', function (Blueprint $table) {
            $table->string('status')->default('new')->index();
            $table->string('assigned_to', 100)->nullable();
            $table->uuid('idempotency_key')->nullable()->unique();
        });

        Schema::create('status_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('specialist_request_id')->constrained()->cascadeOnDelete();
            $table->string('from_status')->nullable();
            $table->string('to_status');
            $table->string('assigned_to', 100)->nullable();
            $table->string('changed_by')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('status_histories');
        Schema::table('specialist_requests', function (Blueprint $table) {
            $table->dropUnique(['idempotency_key']);
            $table->dropIndex(['status']);
            $table->dropColumn(['status', 'assigned_to', 'idempotency_key']);
        });
    }
};
