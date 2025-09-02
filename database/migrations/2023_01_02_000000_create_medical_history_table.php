<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::create('medical_history', function (Blueprint $table) {
        $table->id();
        $table->foreignId('client_id')->constrained()->onDelete('cascade');
        $table->foreignId('id_oftalmologo')->constrained('ophthalmologists')->onDelete('cascade');
        $table->dateTime('date');
        $table->string('patient_name', 100)->nullable();
        $table->integer('patient_age')->nullable();
        $table->string('patient_phone', 20)->nullable();
        $table->string('patient_occupation', 100)->nullable();
        $table->text('reason')->nullable();

        $table->enum('hipertension', ['si', 'no'])->nullable();
        $table->enum('hipertension_estado', ['controlada', 'no_controlada'])->nullable();
        $table->enum('diabetes', ['si', 'no'])->nullable();
        $table->enum('diabetes_estado', ['controlada', 'no_controlada'])->nullable();
        $table->enum('catarata', ['si', 'no'])->nullable();

        $table->boolean('dolor_cabeza')->nullable();
        $table->boolean('dolor_ocular')->nullable();
        $table->boolean('cansancio_visual')->nullable();
        $table->boolean('hiperemia')->nullable();
        $table->boolean('epifora')->nullable();
        $table->boolean('secrecion')->nullable();

        $table->string('cejas_od', 50)->nullable();
        $table->string('cejas_oi', 50)->nullable();
        $table->string('parpados_od', 50)->nullable();
        $table->string('parpados_oi', 50)->nullable();
        $table->string('pestanas_od', 50)->nullable();
        $table->string('pestanas_oi', 50)->nullable();
        $table->string('conjuntiva_od', 50)->nullable();
        $table->string('conjuntiva_oi', 50)->nullable();
        $table->string('aparato_lagrimal_od', 50)->nullable();
        $table->string('aparato_lagrimal_oi', 50)->nullable();

        $table->timestamps();
        $table->softDeletes();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('medical_histories');
    }
};
