<?php
namespace App\Http\Controllers;

use App\Models\Repartidor;
use Illuminate\Http\Request;

class RepartidorController extends Controller
{
    public function index()
    {
        return Repartidor::with('usuario')->get();
    }
    public function store(Request $r)
    {
        return Repartidor::create($r->all());
    }
    public function show($id)
    {
        return Repartidor::with('entregas')->findOrFail($id);
    }
    public function update(Request $r, $id)
    {
        $rep = Repartidor::findOrFail($id);
        $rep->update($r->all());
        return $rep;
    }
    public function destroy($id)
    {
        Repartidor::findOrFail($id)->delete();
        return response()->json(['message' => 'Repartidor eliminado']);
    }
}
