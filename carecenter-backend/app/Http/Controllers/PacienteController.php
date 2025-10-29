<?php
namespace App\Http\Controllers;

use App\Models\Paciente;
use App\Models\Suscripcion;
use App\Models\Plan;
use App\Models\PlanDetalle;
use Illuminate\Http\Request;
use Carbon\Carbon;

class PacienteController extends Controller
{
    // =====================================================
    // CRUD BÁSICO
    // =====================================================
    public function index()
    {
        return Paciente::with(['usuario', 'direccion'])->get();
    }

    public function store(Request $r)
    {
        $paciente = Paciente::create([
            'id_usuario' => $r->id_usuario,
            'nombre' => $r->nombre,
            'apellido' => $r->apellido,
            'telefono' => $r->telefono,
            'id_direccion' => $r->id_direccion ?? null,
        ]);

        return response()->json($paciente, 201);
    }

    public function show($id)
    {
        return Paciente::with(['usuario', 'direccion', 'suscripciones'])->findOrFail($id);
    }

    public function update(Request $r, $id)
    {
        $p = Paciente::findOrFail($id);
        $p->update($r->all());
        return $p;
    }

    public function destroy($id)
    {
        Paciente::findOrFail($id)->delete();
        return response()->json(['message' => 'Paciente eliminado']);
    }

    // =====================================================
    // 🔹 MÉTODO: Menú diario del paciente
    // =====================================================
    public function menuHoy($id_usuario)
    {
        $paciente = Paciente::where('id_usuario', $id_usuario)->first();

        if (!$paciente) {
            return response()->json(['error' => 'Paciente no encontrado'], 404);
        }

        $suscripcion = Suscripcion::where('id_paciente', $paciente->id_paciente)
            ->where('estado', 'activa')
            ->latest()
            ->first();

        if (!$suscripcion) {
            return response()->json([
                'paciente' => $paciente->nombre . ' ' . $paciente->apellido,
                'plan' => null,
                'dia_actual' => null,
                'menu' => [],
            ]);
        }

        $plan = Plan::find($suscripcion->id_plan);

        // ✅ Calcular día actual correctamente (sin decimales)
        $fechaInicio = Carbon::parse($suscripcion->fecha_inicio)->startOfDay();
        $hoy = Carbon::now()->startOfDay();
        $diaActual = $fechaInicio->diffInDays($hoy) + 1;

        // Evitar que exceda la duración del plan
        if ($plan && isset($plan->tipo_dias) && $diaActual > (int) $plan->tipo_dias) {
            $diaActual = (int) $plan->tipo_dias;
        }

        // ✅ Cargar los detalles desde la BD directamente (más confiable)
        $detalles = PlanDetalle::with(['receta.alimentos'])
            ->where('id_plan', $plan->id_plan)
            ->where('dia', $diaActual)
            ->get();

        // ✅ Mapear los datos para el frontend
        $menu = $detalles->map(function ($detalle) {
            return [
                'tipo_comida' => ucfirst($detalle->tipo_comida),
                'receta' => [
                    'nombre' => $detalle->receta->nombre ?? '',
                    'descripcion' => $detalle->receta->descripcion ?? '',
                    'kcal_total' => $detalle->receta->kcal_total ?? 0,
                    'alimentos' => collect($detalle->receta->alimentos ?? [])->map(function ($a) {
                        return [
                            'nombre' => $a->nombre,
                            'cantidad' => $a->pivot->cantidad,
                            'unidad' => $a->pivot->unidad,
                        ];
                    }),
                ],
            ];
        });

        return response()->json([
            'paciente' => $paciente->nombre . ' ' . $paciente->apellido,
            'plan' => $plan->nombre ?? 'Sin plan asignado',
            'fecha_inicio' => $suscripcion->fecha_inicio,
            'dia_actual' => $diaActual,
            'menu' => $menu,
        ]);
    }
}
