<?php
namespace App\Http\Controllers;

use App\Models\Pago;
use Illuminate\Http\Request;

class PagoController extends Controller
{
    public function index()
    {
        return Pago::with('suscripcion')->get();
    }

    public function store(Request $r)
    {
        $r->validate([
            'id_suscripcion' => 'required|exists:suscripcion,id_suscripcion',
            'monto' => 'required|numeric|min:0',
            'metodo' => 'required|in:efectivo,tarjeta,qr'
        ]);

        return Pago::create($r->all());
    }

    public function show($id)
    {
        return Pago::with('suscripcion')->findOrFail($id);
    }

    public function update(Request $r, $id)
    {
        $p = Pago::findOrFail($id);
        $p->update($r->all());
        return $p;
    }

    public function destroy($id)
    {
        Pago::findOrFail($id)->delete();
        return response()->json(['message' => 'Pago eliminado']);
    }
}
