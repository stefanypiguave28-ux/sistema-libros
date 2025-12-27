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
    Schema::create('autors', function (Blueprint $table) {
        $table->id();
        $table->string('nombre_real');
        $table->string('nombre_pluma')->nullable();
        $table->string('email')->unique();
        $table->string('pais')->nullable();
        $table->date('fecha_registro')->nullable();
        $table->unsignedBigInteger('editorial_id');
        $table->timestamps();

        $table->foreign('editorial_id')->references('id')->on('editorials')->onDelete('cascade');
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('autors');
    }
};
