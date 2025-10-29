<?php
namespace App\Http\Controllers;

use App\Models\Direccion;
use Illuminate\Http\Request;

class DireccionController extends Controller
{
    public function index()
    {
        return Direccion::all();
    }
    public function store(Request $r)
    {
        return Direccion::create($r->all());
    }
    public function show($id)
    {
        return Direccion::findOrFail($id);
    }
    public function update(Request $r, $id)
    {
        $d = Direccion::findOrFail($id);
        $d->update($r->all());
        return $d;
    }
    public function destroy($id)
    {
        Direccion::findOrFail($id)->delete();
        return response()->json(['message' => 'Direccion eliminada']);
    }
}
