<?php
namespace App\Http\Controllers;

use App\Models\EntregaRepartidor;
use Illuminate\Http\Request;

class EntregaRepartidorController extends Controller
{
    public function index()
    {
        return EntregaRepartidor::with(['entrega', 'repartidor'])->get();
    }

    public function store(Request $r)
    {
        $r->validate([
            'id_entrega' => 'required|exists:entrega,id_entrega',
            'id_repartidor' => 'required|exists:repartidor,id_repartidor',
            'estado_asignacion' => 'required'
        ]);

        return EntregaRepartidor::create($r->all());
    }

    public function show($id)
    {
        return EntregaRepartidor::with(['entrega', 'repartidor'])->findOrFail($id);
    }

    public function update(Request $r, $id)
    {
        $er = EntregaRepartidor::findOrFail($id);
        $er->update($r->all());
        return $er;
    }

    public function destroy($id)
    {
        EntregaRepartidor::findOrFail($id)->delete();
        return response()->json(['message' => 'Registro eliminado']);
    }
}
