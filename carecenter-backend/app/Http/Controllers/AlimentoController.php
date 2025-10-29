<?php
namespace App\Http\Controllers;

use App\Models\Alimento;
use Illuminate\Http\Request;

class AlimentoController extends Controller
{
    public function index()
    {
        return Alimento::all();
    }

    public function store(Request $r)
    {
        $r->validate([
            'nombre' => 'required|unique:alimento',
            'unidad_base' => 'required',
            'kcal_x_unidad' => 'required|numeric|min:0'
        ]);

        return Alimento::create($r->all());
    }

    public function show($id)
    {
        return Alimento::findOrFail($id);
    }

    public function update(Request $r, $id)
    {
        $a = Alimento::findOrFail($id);
        $a->update($r->all());
        return $a;
    }

    public function destroy($id)
    {
        Alimento::findOrFail($id)->delete();
        return response()->json(['message' => 'Alimento eliminado correctamente']);
    }
}
