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

    //Gestionar los usuarios. 
    public function buscarPorNombre(Request $request)
    {
        //aqui

    function servicioUsuarios() {
    header("Content-Type: application/json; charset=UTF-8");

    // Detectar el método HTTP
    $metodo = $_SERVER['REQUEST_METHOD'];

    if ($metodo == 'GET') {
        // Listado simulado de usuarios
        $usuarios = [
            ["id" => 1, "nombre" => "Ana García", "email" => "ana@cliente.com", "tipo" => "cliente"],
            ["id" => 2, "nombre" => "Carlos López", "email" => "carlos@cliente.com", "tipo" => "cliente"],
            ["id" => 3, "nombre" => "Admin Sistema", "email" => "admin@empresa.com", "tipo" => "administrador"]
        ];

        echo json_encode($usuarios, JSON_PRETTY_PRINT);

    } elseif ($metodo == 'POST') {
        // Registrar nuevo usuario
        $data = json_decode(file_get_contents('php://input'), true);

        $respuesta = [
            "mensaje" => "Usuario registrado exitosamente",
            "id_asignado" => 4, // valor simulado
            "datos" => $data
        ];

        echo json_encode($respuesta, JSON_PRETTY_PRINT);

    } else {
        // Método no permitido
        http_response_code(405);
        echo json_encode(["error" => "Método no permitido"]);
    }
}

// Ejecutar la función (solo si se llama directamente este archivo)
servicioUsuarios();



//hasta aqui 
    }
}

