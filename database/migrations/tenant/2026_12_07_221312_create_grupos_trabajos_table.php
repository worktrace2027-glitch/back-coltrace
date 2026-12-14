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
       Schema::create('grupos_trabajos', function (Blueprint $table) {
            $table->id();
            $table->string('grupo', 100)->unique();
            $table->boolean('activo')->default(false); // false (0) = habilitado
            $table->foreignId('id_usuario')      // usuario que creó el registro
                  ->constrained('usuarios')
                  ->restrictOnDelete();
            $table->timestamps();                // created_at y updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('grupos_trabajos');
    }
};
