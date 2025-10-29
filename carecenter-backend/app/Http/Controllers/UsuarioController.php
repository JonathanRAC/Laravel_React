<?php
namespace App\Http\Controllers;

use App\Models\Usuario;
use Illuminate\Http\Request;

class UsuarioController extends Controller
{
    public function index()
    {
        return Usuario::all();
    }

    public function store(Request $r)
    {
        $r->validate([
            'username' => 'required|unique:usuario',
            'email' => 'required|email|unique:usuario',
            'password_hash' => 'required',
            'rol' => 'required|in:paciente,nutricionista,repartidor,admin'
        ]);

        return Usuario::create([
            'username' => $r->username,
            'email' => $r->email,
            'password_hash' => $r->password_hash,
            'rol' => $r->rol,
            'estado' => 'activo' // 👈 añadido
        ]);
    }

    public function show($id)
    {
        return Usuario::findOrFail($id);
    }

    public function update(Request $r, $id)
    {
        $u = Usuario::findOrFail($id);
        $u->update($r->all());
        return $u;
    }

    public function destroy($id)
    {
        Usuario::findOrFail($id)->delete();
        return response()->json(['message' => 'Usuario eliminado']);
    }
}
