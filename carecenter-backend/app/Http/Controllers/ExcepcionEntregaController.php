<?php
namespace App\Http\Controllers;

use App\Models\ExcepcionEntrega;
use Illuminate\Http\Request;

class ExcepcionEntregaController extends Controller
{
    public function index()
    {
        return ExcepcionEntrega::with(['suscripcion', 'direccionNueva'])->get();
    }

    public function store(Request $r)
    {
        $r->validate([
            'id_suscripcion' => 'required|exists:suscripcion,id_suscripcion',
            'fecha' => 'required|date',
            'motivo' => 'required',
            'accion' => 'required|in:reprogramar,omitir,cambiar_direccion'
        ]);

        return ExcepcionEntrega::create($r->all());
    }

    public function show($id)
    {
        return ExcepcionEntrega::with(['suscripcion', 'direccionNueva'])->findOrFail($id);
    }

    public function update(Request $r, $id)
    {
        $e = ExcepcionEntrega::findOrFail($id);
        $e->update($r->all());
        return $e;
    }

    public function destroy($id)
    {
        ExcepcionEntrega::findOrFail($id)->delete();
        return response()->json(['message' => 'Excepción eliminada']);
    }
}
