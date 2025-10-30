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
            Schema::create('communes', function (Blueprint $table) {
                $table->id(); // Clé primaire
                $table->string('name');
                $table->string('ar_name');
                $table->string('post_code');
                $table->integer('wilaya_id');
                $table->string('longitude');
                $table->string('latitude');
                $table->timestamps(); // Ajoute created_at et updated_at
            });
        }
    
        /**
         * Reverse the migrations.
         */
        public function down(): void
        {
            Schema::dropIfExists('communes');
        }
    };
    
