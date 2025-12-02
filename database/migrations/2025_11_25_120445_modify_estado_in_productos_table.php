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
        Schema::table('productos', function (Blueprint $table) {
            // Modificamos la columna 'estado' para incluir 'Vendido'
            // Nota: En MySQL, modificar un ENUM puede ser tricky. 
            // La forma más segura en Laravel raw es usar DB::statement si change() no funciona bien con enums.
            // Pero intentaremos el método estándar primero, o DB::statement para asegurar.
            
            // Opción robusta para MySQL:
            DB::statement("ALTER TABLE productos MODIFY COLUMN estado ENUM('Nuevo', 'Como nuevo', 'Buen estado', 'Usado', 'Vendido') NOT NULL");
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('productos', function (Blueprint $table) {
            // Revertir al estado original (cuidado si hay productos vendidos, esto podría fallar o truncar datos)
            // Por seguridad, en down() podríamos no hacer nada o intentar revertir si no hay datos 'Vendido'.
            // DB::statement("ALTER TABLE productos MODIFY COLUMN estado ENUM('Nuevo', 'Como nuevo', 'Buen estado', 'Usado') NOT NULL");
        });
    }
};
