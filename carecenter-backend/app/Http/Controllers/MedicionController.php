<?php
namespace App\Http\Controllers;

use App\Models\Medicion;
use Illuminate\Http\Request;

class MedicionController extends Controller
{
    public function index()
    {
        return Medicion::with('paciente')->get();
    }

    public function store(Request $r)
    {
        $r->validate([
            'id_paciente' => 'required|exists:paciente,id_paciente',
            'fecha' => 'required|date',
            'peso_kg' => 'nullable|numeric',
            'altura_m' => 'nullable|numeric'
        ]);

        return Medicion::create($r->all());
    }

    public function show($id)
    {
        return Medicion::with('paciente')->findOrFail($id);
    }

    public function update(Request $r, $id)
    {
        $m = Medicion::findOrFail($id);
        $m->update($r->all());
        return $m;
    }

    public function destroy($id)
    {
        Medicion::findOrFail($id)->delete();
        return response()->json(['message' => 'Medición eliminada']);
    }
}
