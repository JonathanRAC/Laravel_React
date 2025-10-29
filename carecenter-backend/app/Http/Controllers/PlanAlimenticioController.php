<?php

namespace App\Http\Controllers;

use App\Models\PlanAlimenticio;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class PlanAlimenticioController extends Controller
{
    // GET /planalimenticios
    // Listado general (con filtros opcionales)
    public function index(Request $request)
    {
        $query = PlanAlimenticio::with(['paciente', 'nutricionista']);

        if ($request->filled('id_paciente')) {
            $query->where('id_paciente', $request->id_paciente);
        }
        if ($request->filled('id_nutricionista')) {
            $query->where('id_nutricionista', $request->id_nutricionista);
        }

        return response()->json($query->orderByDesc('fecha_inicio')->get());
    }

    // POST /planalimenticios
    public function store(Request $request)
    {
        $data = $request->validate([
            'nombre' => 'required|string|max:255',
            'duracion' => 'nullable|string|max:50',
            'id_servicio' => 'nullable|integer',
            'descripcion' => 'nullable|string',
            'fecha_inicio' => 'required|date',
            'fecha_fin' => 'required|date|after_or_equal:fecha_inicio',
            'calorias_diarias' => 'nullable|integer|min:0',
            'id_paciente' => 'required|integer|exists:paciente,id_paciente',
            'id_nutricionista' => 'required|integer|exists:nutricionista,id_nutricionista',
        ]);

        $plan = PlanAlimenticio::create($data);

        return response()->json([
            'message' => 'Plan alimenticio creado correctamente',
            'plan' => $plan->load(['paciente', 'nutricionista'])
        ], 201);
    }

    // GET /planalimenticios/{id}
    public function show($id)
    {
        $plan = PlanAlimenticio::with(['paciente', 'nutricionista'])->findOrFail($id);
        return response()->json($plan);
    }

    // PUT/PATCH /planalimenticios/{id}
    public function update(Request $request, $id)
    {
        $plan = PlanAlimenticio::findOrFail($id);

        $data = $request->validate([
            'nombre' => 'sometimes|required|string|max:255',
            'duracion' => 'nullable|string|max:50',
            'id_servicio' => 'nullable|integer',
            'descripcion' => 'nullable|string',
            'fecha_inicio' => 'nullable|date',
            'fecha_fin' => 'nullable|date|after_or_equal:fecha_inicio',
            'calorias_diarias' => 'nullable|integer|min:0',
            'id_paciente' => 'nullable|integer|exists:paciente,id_paciente',
            'id_nutricionista' => 'nullable|integer|exists:nutricionista,id_nutricionista',
        ]);

        $plan->update($data);

        return response()->json([
            'message' => 'Plan alimenticio actualizado correctamente',
            'plan' => $plan->load(['paciente', 'nutricionista'])
        ]);
    }

    // DELETE /planalimenticios/{id}
    public function destroy($id)
    {
        $plan = PlanAlimenticio::findOrFail($id);
        $plan->delete();

        return response()->json(['message' => 'Plan alimenticio eliminado']);
    }

    // GET /pacientes/{id}/plan-actual
    // Devuelve el plan vigente (o el último) para el paciente
    public function planActualPorPaciente($idPaciente)
    {
        $hoy = Carbon::today()->toDateString();

        $plan = PlanAlimenticio::with('nutricionista')
            ->where('id_paciente', $idPaciente)
            ->where(function ($q) use ($hoy) {
                // vigente por fechas, o el más reciente si no hay vigente
                $q->where(function ($q2) use ($hoy) {
                    $q2->where('fecha_inicio', '<=', $hoy)
                        ->where('fecha_fin', '>=', $hoy);
                })
                    ->orWhereNull('fecha_inicio')
                    ->orWhereNull('fecha_fin');
            })
            ->orderByDesc('fecha_inicio')
            ->first();

        if (!$plan) {
            // si no hay vigente, devolvemos el último creado
            $plan = PlanAlimenticio::with('nutricionista')
                ->where('id_paciente', $idPaciente)
                ->orderByDesc('fecha_inicio')
                ->first();
        }

        if (!$plan) {
            return response()->json(null);
        }

        return response()->json([
            'id_plan' => $plan->id_plan,
            'nombre' => $plan->nombre,
            'descripcion' => $plan->descripcion,
            'duracion' => $plan->duracion,
            'calorias_diarias' => $plan->calorias_diarias,
            'fecha_inicio' => $plan->fecha_inicio,
            'fecha_fin' => $plan->fecha_fin,
            'nutricionista' => optional($plan->nutricionista)->nombre . ' ' . optional($plan->nutricionista)->apellido,
        ]);
    }

    // GET /nutricionistas/{id}/planes
    // Planes creados por un nutricionista (para su dashboard)
    public function planesPorNutricionista($idNutricionista)
    {
        $planes = PlanAlimenticio::with('paciente')
            ->where('id_nutricionista', $idNutricionista)
            ->orderByDesc('fecha_inicio')
            ->get();

        return response()->json($planes);
    }
}
