<?php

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
        Schema::create('nm_users', function (Blueprint $table) {
            $table->id("nm_id");
            $table->string('nm_name');
            $table->string('nm_email')->unique();
            $table->string('nm_password');
            $table->enum('nm_role', ['admin', 'user'])->default('user');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('nm_users');
    }
};
