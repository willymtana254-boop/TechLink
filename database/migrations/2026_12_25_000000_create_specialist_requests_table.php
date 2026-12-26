<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('specialist_requests', function (Blueprint $table) {
            $table->id();
            $table->string('role');
            $table->string('name', 100);
            $table->string('contact', 150);
            $table->text('need');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('specialist_requests');
    }
};
