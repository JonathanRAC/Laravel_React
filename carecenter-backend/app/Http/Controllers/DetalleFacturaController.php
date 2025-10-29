<?php
namespace App\Http\Controllers;

use App\Models\DetalleFactura;
use Illuminate\Http\Request;

class DetalleFacturaController extends Controller
{
    public function store(Request $r)
    {
        $r->validate([
            'id_factura' => 'required|integer|exists:factura,id_factura',
            'descripcion' => 'required|string|max:200',
            'cantidad' => 'required|integer|min:1',
            'precio_unitario' => 'required|numeric|min:0',
            'subtotal' => 'required|numeric|min:0'
        ]);

        $detalle = DetalleFactura::create($r->all());

        return response()->json([
            'message' => '✅ Detalle agregado correctamente',
            'detalle' => $detalle
        ], 201);
    }
}
