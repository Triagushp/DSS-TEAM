<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('data_testing', function (Blueprint $table) {
            $table->id();
            $table->text('komentar');
            $table->enum('label', ['positif', 'negatif', 'netral']);


            $table->enum('prediksi_svm', ['positif', 'negatif', 'netral'])->nullable();
            $table->enum('prediksi_nbc', ['positif', 'negatif', 'netral'])->nullable();

            $table->boolean('is_evaluated')->default(false);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('data_testing');
    }
};