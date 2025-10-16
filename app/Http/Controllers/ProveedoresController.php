<?php

namespace App\Http\Controllers;

use App\Models\Proveedores;
use Illuminate\Routing\Controller;
use Illuminate\Http\Request;

class ProveedoresController extends Controller
{
    //
    public function index(){
        return response()->json(Proveedores::all(), 200);
    }

        public function show($id)
    {
        $proveedor = Proveedores::find($id);
        if (!$proveedor) {
            return response()->json(['message' => 'Proveedor no encontrado'], 404);
        }
        return response()->json($proveedor, 200);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nombre' => 'required|string|max:100',
            'direccion' => 'nullable|string',
            'telefono' => 'nullable|string|max:20',
            'email' => 'required|email|unique:proveedores,email'
        ]);

        $proveedor = Proveedores::create($data);
        return response()->json($proveedor, 201);
    }

    public function update(Request $request, $id)
    {
        $proveedor = Proveedores::find($id);
        if (!$proveedor) {
            return response()->json(['message' => 'Proveedor no encontrado'], 404);
        }

        $data = $request->validate([
            'nombre' => 'sometimes|string|max:100',
            'direccion' => 'nullable|string',
            'telefono' => 'nullable|string|max:20',
            'email' => 'sometimes|email|unique:proveedores,email,' . $id . ',id_proveedor'
        ]);

        $proveedor->update($data);
        return response()->json($proveedor, 200);
    }

    public function destroy($id)
    {
        $proveedor = Proveedores::find($id);
        if (!$proveedor) {
            return response()->json(['message' => 'Proveedor no encontrado'], 404);
        }

        $proveedor->delete();
        return response()->json(['message' => 'Proveedor eliminado'], 200);
    }
}

