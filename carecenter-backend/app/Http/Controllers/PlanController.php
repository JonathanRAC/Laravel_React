<?php
namespace App\Http\Controllers;

use App\Models\Plan;
use Illuminate\Http\Request;

class PlanController extends Controller
{
    public function index()
    {
        return Plan::with(['nutricionista', 'detalles'])->get();
    }

    public function store(Request $r)
    {
        $r->validate([
            'nombre' => 'required|unique:plan',
            'tipo_dias' => 'required|in:15,30',
            'creado_por' => 'nullable|exists:nutricionista,id_nutricionista'
        ]);

        return Plan::create($r->all());
    }

    public function show($id)
    {
        return Plan::with(['detalles', 'nutricionista'])->findOrFail($id);
    }

    public function update(Request $r, $id)
    {
        $plan = Plan::findOrFail($id);
        $plan->update($r->all());
        return $plan;
    }

    public function destroy($id)
    {
        Plan::findOrFail($id)->delete();
        return response()->json(['message' => 'Plan eliminado']);
    }
}
