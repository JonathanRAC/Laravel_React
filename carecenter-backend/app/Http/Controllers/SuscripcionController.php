<?php
namespace App\Http\Controllers;

use App\Models\Suscripcion;
use Illuminate\Http\Request;

class SuscripcionController extends Controller
{
    public function index()
    {
        return Suscripcion::with(['paciente', 'plan', 'direccion'])->get();
    }

    public function store(Request $r)
    {
        $r->validate([
            'id_paciente' => 'required|exists:paciente,id_paciente',
            'id_plan' => 'required|exists:plan,id_plan',
            'fecha_inicio' => 'required|date',
            'fecha_fin' => 'required|date|after_or_equal:fecha_inicio',
            'id_direccion_entrega' => 'required|exists:direccion,id_direccion'
        ]);

        return Suscripcion::create($r->all());
    }

    public function show($id)
    {
        return Suscripcion::with(['paciente', 'plan', 'entregas', 'pagos'])->findOrFail($id);
    }

    public function update(Request $r, $id)
    {
        $s = Suscripcion::findOrFail($id);
        $s->update($r->all());
        return $s;
    }

    public function destroy($id)
    {
        Suscripcion::findOrFail($id)->delete();
        return response()->json(['message' => 'Suscripción eliminada']);
    }
}
