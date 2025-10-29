<?php
namespace App\Http\Controllers;

use App\Models\RecetaAlimento;
use Illuminate\Http\Request;

class RecetaAlimentoController extends Controller
{
    public function index()
    {
        return RecetaAlimento::with(['receta', 'alimento'])->get();
    }

    public function store(Request $r)
    {
        $r->validate([
            'id_receta' => 'required|exists:receta,id_receta',
            'id_alimento' => 'required|exists:alimento,id_alimento',
            'cantidad' => 'required|numeric|min:0',
            'unidad' => 'required'
        ]);

        return RecetaAlimento::create($r->all());
    }

    public function show($id)
    {
        return RecetaAlimento::with(['receta', 'alimento'])->findOrFail($id);
    }

    public function update(Request $r, $id)
    {
        $ra = RecetaAlimento::findOrFail($id);
        $ra->update($r->all());
        return $ra;
    }

    public function destroy($id)
    {
        RecetaAlimento::findOrFail($id)->delete();
        return response()->json(['message' => 'Relación eliminada']);
    }
}
