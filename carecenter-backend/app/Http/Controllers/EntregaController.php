<?php
namespace App\Http\Controllers;

use App\Models\Entrega;
use Illuminate\Http\Request;

class EntregaController extends Controller
{
    public function index()
    {
        return Entrega::with(['paciente', 'repartidor', 'suscripcion', 'direccion'])->get();
    }

    public function store(Request $r)
    {
        $r->validate([
            'id_calendario_entrega' => 'required|exists:calendario_entrega,id_calendario_entrega',
            'id_suscripcion' => 'required|exists:suscripcion,id_suscripcion',
            'id_paciente' => 'required|exists:paciente,id_paciente',
            'id_direccion' => 'required|exists:direccion,id_direccion',
            'fecha' => 'required|date'
        ]);

        return Entrega::create($r->all());
    }

    public function show($id)
    {
        return Entrega::with(['paciente', 'repartidor', 'direccion'])->findOrFail($id);
    }

    public function update(Request $r, $id)
    {
        $e = Entrega::findOrFail($id);
        $e->update($r->all());
        return $e;
    }

    public function destroy($id)
    {
        Entrega::findOrFail($id)->delete();
        return response()->json(['message' => 'Entrega eliminada']);
    }
}
