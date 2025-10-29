<?php
namespace App\Http\Controllers;

use App\Models\PlanDetalle;
use Illuminate\Http\Request;

class PlanDetalleController extends Controller
{
    public function index()
    {
        return PlanDetalle::with(['plan', 'receta'])->get();
    }

    public function store(Request $r)
    {
        $r->validate([
            'id_plan' => 'required|exists:plan,id_plan',
            'dia' => 'required|integer|min:1|max:30',
            'tipo_comida' => 'required|in:desayuno,almuerzo,cena,snack',
            'id_receta' => 'required|exists:receta,id_receta'
        ]);

        return PlanDetalle::create($r->all());
    }

    public function show($id)
    {
        return PlanDetalle::with(['plan', 'receta'])->findOrFail($id);
    }

    public function update(Request $r, $id)
    {
        $pd = PlanDetalle::findOrFail($id);
        $pd->update($r->all());
        return $pd;
    }

    public function destroy($id)
    {
        PlanDetalle::findOrFail($id)->delete();
        return response()->json(['message' => 'Detalle eliminado']);
    }
}
