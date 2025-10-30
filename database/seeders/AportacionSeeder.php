<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Aportacion;
use App\Models\Persona;
use App\Models\User;

class AportacionSeeder extends Seeder
{
    public function run(): void
    {
        $personas = Persona::inRandomOrder()->take(5)->get();
        $user = User::first();

        foreach ($personas as $persona) {
            Aportacion::create([
                'id_persona' => $persona->id_persona,
                'anio' => now()->year,
                'mes' => 'Enero',
                'monto' => 240.00,
                'multa' => 0.00,
                'fecha_pago' => now(),
                'estado_pago' => 'Pagado',
                'estado' => 1,
                'creado_por' => $user?->id,
                'fecha_creacion' => now(),
            ]);
        }
    }
}
