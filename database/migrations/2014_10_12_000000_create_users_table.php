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
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('lastname');
            $table->string('phone');
            $table->enum('niveau', ['ابتدائي', 'متوسط', 'ثانوي'])->nullable();
            $table->string('etablissement')->nullable(); // Modifié pour éviter l'accent
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->rememberToken();
            $table->string('wilaya_id')->nullable(); // Clé étrangère avec cascade
            $table->string('commune_id')->nullable(); // Clé étrangère avec cascade
            $table->string('receipt_path')->nullable();
            $table->enum('receipt_status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};