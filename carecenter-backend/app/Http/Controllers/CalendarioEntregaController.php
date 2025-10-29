<?php
namespace App\Http\Controllers;

use App\Models\CalendarioEntrega;
use Illuminate\Http\Request;

class CalendarioEntregaController extends Controller
{
    public function index()
    {
        return CalendarioEntrega::with('suscripcion')->get();
    }

    public function store(Request $r)
    {
        $r->validate([
            'id_suscripcion' => 'required|exists:suscripcion,id_suscripcion',
            'fecha' => 'required|date'
        ]);

        return CalendarioEntrega::create($r->all());
    }

    public function show($id)
    {
        return CalendarioEntrega::with('suscripcion')->findOrFail($id);
    }

    public function update(Request $r, $id)
    {
        $c = CalendarioEntrega::findOrFail($id);
        $c->update($r->all());
        return $c;
    }

    public function destroy($id)
    {
        CalendarioEntrega::findOrFail($id)->delete();
        return response()->json(['message' => 'Calendario eliminado']);
    }
}
