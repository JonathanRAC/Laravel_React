<?php
namespace App\Http\Controllers;

use App\Models\Administrador;
use Illuminate\Http\Request;

class AdministradorController extends Controller
{
    public function index()
    {
        return Administrador::with('usuario')->get();
    }
    public function store(Request $r)
    {
        return Administrador::create($r->all());
    }
    public function show($id)
    {
        return Administrador::findOrFail($id);
    }
    public function update(Request $r, $id)
    {
        $a = Administrador::findOrFail($id);
        $a->update($r->all());
        return $a;
    }
    public function destroy($id)
    {
        Administrador::findOrFail($id)->delete();
        return response()->json(['message' => 'Administrador eliminado']);
    }
}
