<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('aportaciones', function (Blueprint $table) {
            $table->id('id_aportacion');
            $table->foreignId('id_persona')->constrained('personas', 'id_persona');
            $table->year('anio');
            $table->enum('mes', [
                'Enero','Febrero','Marzo','Abril','Mayo','Junio',
                'Julio','Agosto','Septiembre','Octubre','Noviembre','Diciembre'
            ]);
            $table->decimal('monto', 10, 2)->default(240.00);
            $table->decimal('multa', 10, 2)->default(0.00);
            $table->date('fecha_pago')->nullable();
            $table->enum('estado_pago', ['Pagado', 'Pendiente', 'Multa'])->default('Pendiente');
            $table->boolean('estado')->default(1);
            $table->foreignId('creado_por')->nullable()->constrained('users');
            $table->timestamp('fecha_creacion')->useCurrent();
            $table->foreignId('actualizado_por')->nullable()->constrained('users');
            $table->timestamp('fecha_actualizacion')->nullable()->useCurrentOnUpdate();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('aportaciones');
    }
};
