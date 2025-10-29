<?php
namespace App\Http\Controllers;

use App\Models\Factura;
use App\Models\Paciente;
use Illuminate\Http\Request;

class FacturaController extends Controller
{
    // ✅ Listar todas las facturas
    public function index()
    {
        return Factura::with(['paciente', 'detalles'])->get();
    }

    // ✅ Mostrar una factura específica
    public function show($id)
    {
        return Factura::with(['paciente', 'detalles'])->findOrFail($id);
    }

    // ✅ Crear nueva factura (cabecera + detalles)
    public function store(Request $r)
    {
        $r->validate([
            'id_paciente' => 'required|integer|exists:paciente,id_paciente',
            'total' => 'required|numeric|min:0',
            'metodo_pago' => 'required|in:efectivo,tarjeta,qr',
            'estado' => 'required|in:emitida,pagada,anulada',
            'detalles' => 'required|array|min:1'
        ]);

        $factura = Factura::create([
            'id_paciente' => $r->id_paciente,
            'fecha_emision' => now(),
            'total' => $r->total,
            'metodo_pago' => $r->metodo_pago,
            'estado' => $r->estado,
            'observacion' => $r->observacion ?? null
        ]);

        foreach ($r->detalles as $d) {
            $factura->detalles()->create($d);
        }

        return response()->json([
            'message' => '✅ Factura creada exitosamente',
            'factura' => $factura->load('detalles')
        ], 201);
    }

    // ✅ Facturas por usuario (para el paciente logueado)
    public function facturasPorUsuario($id_usuario)
    {
        $paciente = Paciente::where('id_usuario', $id_usuario)->first();

        if (!$paciente) {
            return response()->json(['error' => 'Paciente no encontrado'], 404);
        }

        $facturas = Factura::with('detalles')
            ->where('id_paciente', $paciente->id_paciente)
            ->orderByDesc('fecha_emision')
            ->get();

        return response()->json([
            'paciente' => $paciente->nombre . ' ' . $paciente->apellido,
            'facturas' => $facturas
        ]);
    }
}
