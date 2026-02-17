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
        Schema::create('nm_events', function (Blueprint $table) {
            $table->id('nm_id');
            $table->string('nm_title');
            $table->text('nm_description')->nullable();
            $table->dateTime('nm_start_date');
            $table->dateTime('nm_end_date');
            $table->string('nm_place');
            $table->integer('nm_price');
            $table->foreignId('nm_category_id')
                    ->constrained('nm_categories', 'nm_id')//constraint : expliqation : lie la clé étrangère nm_category_id à la clé primaire nm_id de la table nm_categories
                    ->onDelete('cascade');
            $table->integer('nm_capacity');
            $table->string('nm_image')->nullable();
            $table->boolean('nm_is_free')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('nm_events');
    }
};
