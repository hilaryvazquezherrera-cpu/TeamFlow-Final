
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tareas', function (Blueprint $table) {
            $table->id();

            $table->foreignId('proyecto_id')
                ->constrained('proyectos')
                ->cascadeOnDelete();

            $table->string('nombre');
            $table->text('descripcion');

            $table->foreignId('encargado_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->enum('status', [
                'agendado',
                'en_proceso',
                'en_revision',
                'finalizado'
            ])->default('agendado');

            $table->decimal('horas_estimadas', 8, 2);
            $table->decimal('horas_reales', 8, 2)->nullable();

            $table->date('fecha_inicio');
            $table->date('fecha_limite');
            $table->timestamp('fecha_finalizacion')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tareas');
    }
};
