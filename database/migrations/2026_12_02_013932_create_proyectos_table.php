
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('proyectos', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->text('descripcion');

            $table->enum('status', [
                'agendado',
                'en_proceso',
                'finalizado'
            ])->default('agendado');

            $table->foreignId('encargado_id')
                ->constrained('users')
                ->restrictOnDelete();

            $table->date('fecha_inicio');
            $table->date('fecha_limite');
            $table->timestamp('fecha_finalizacion')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('proyectos');
    }
};
