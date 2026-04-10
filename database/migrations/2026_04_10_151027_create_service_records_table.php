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
        Schema::create('service_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('vehicle_id')->constrained('vehicles')->onDelete('cascade');
            $table->integer('km_tempuh');
            $table->string('gejala_code');
            $table->string('predicted_kerusakan')->nullable();
            $table->integer('predicted_waktu')->nullable();
            $table->string('actual_kerusakan')->nullable();
            $table->integer('actual_waktu')->nullable();
            $table->boolean('validated_by_mechanic')->default(false);
            $table->string('status')->default('pending'); // pending, diagnosed, repairing, done
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('service_records');
    }
};
