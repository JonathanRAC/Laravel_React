<?php
namespace App\Http\Controllers;

use App\Models\Nutricionista;
use App\Models\Paciente;
use App\Models\Suscripcion;
use Illuminate\Http\Request;

class NutricionistaController extends Controller
{
    // =====================================================
    // CRUD BÁSICO
    // =====================================================
    public function index()
    {
        return Nutricionista::with('usuario')->get();
    }

    public function store(Request $r)
    {
        return Nutricionista::create($r->all());
    }

    public function show($id)
    {
        return Nutricionista::with(['usuario'])->findOrFail($id);
    }

    public function update(Request $r, $id)
    {
        $n = Nutricionista::findOrFail($id);
        $n->update($r->all());
        return $n;
    }

    public function destroy($id)
    {
        Nutricionista::findOrFail($id)->delete();
        return response()->json(['message' => 'Nutricionista eliminado']);
    }

    // =====================================================
    // 🔹 Asignar plan a paciente
    // =====================================================
    public function asignarPlan(Request $r)
    {
        try {
            $r->validate([
                'id_paciente' => 'required|exists:paciente,id_paciente',
                'id_plan' => 'required|exists:plan,id_plan',
                'fecha_inicio' => 'required|date',
                'fecha_fin' => 'required|date|after:fecha_inicio',
                'id_direccion_entrega' => 'nullable|exists:direccion,id_direccion'
            ]);

            $paciente = Paciente::find($r->id_paciente);
            $direccion = $r->id_direccion_entrega ?? $paciente->id_direccion ?? 1;

            $suscripcion = Suscripcion::create([
                'id_paciente' => $r->id_paciente,
                'id_plan' => $r->id_plan,
                'fecha_inicio' => $r->fecha_inicio,
                'fecha_fin' => $r->fecha_fin,
                'id_direccion_entrega' => $direccion,
                'estado' => 'activa',
            ]);

            return response()->json([
                'message' => '✅ Plan asignado correctamente',
                'suscripcion' => $suscripcion
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'message' => '❌ Error al asignar plan',
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(), // 👈 agrega esta línea
            ], 500);
        }
    }

    // =====================================================
    // 🔹 Listar pacientes
    // =====================================================
    public function listarPacientes()
    {
        return Paciente::with(['usuario', 'direccion'])->get();
    }
}
