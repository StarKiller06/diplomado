<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Clientes; 
use Illuminate\Routing\Controller;// Make sure this matches your model name
//use App\Http\Controllers\Controller;
//use Illuminate\Routing\Controller as RoutingController;

class ClientesController extends Controller  //Se debe de llmamar igual que el archivo
{
    //Get/API/clientes

    public function index(){
        return response()->json(Clientes::all(), 200); //Este método retorna todos los clientes en formato JSON cuando se accede a la ruta correspondiente.
    }
    
    //Get /API/clientes/{id}
    public function show($id){
        $Clientes=Clientes::find($id);

        if(!$Clientes){
             return response()->json(['message' => 'Cliente no encontrado'], 404);

        }
        return response()->json($Clientes,200);

    }
    //Post /API/Clientes
    public function store(Request $request){ //valida los datos, guarda un nuevo cliente en la base de datos y responde con el cliente creado.
        $data = $request->validate([
            'nombre'=>'required|string|max:100',
            'apellido'=>'nullable|string|max:100',
            'direccion'=>'nullable|string|max:200',
            'email'=>'required|email|unique:clientes,email',
            'telefono'=>'required|string|max:15'
        ]);

        $Clientes=Clientes::create($data);
        return response()->json($Clientes,201);

    }

    //Put /API/clientes/{id}
    public function update(Request $request, $id){
        $Cliente = Clientes::find($id);
        if (!$Cliente) {
            return response()->json(['message' => 'Cliente no encontrado'], 404);
        }

        $data = $request->validate([
            'nombre' => 'sometimes|string|max:100',
            'apellido' => 'nullable|string|max:100',
            'direccion' => 'nullable|string',
            'telefono' => 'nullable|string|max:20',
            'email' => 'sometimes|email|unique:clientes,email,' . $id . ',id_cliente'
        ]);

        $Cliente->update($data);
        return response()->json($Cliente, 200);
    }

    // DELETE /api/clientes/{id}
    public function destroy($id)
    {
        $Cliente = Clientes::find($id);
        if (!$Cliente) {
            return response()->json(['message' => 'Cliente no encontrado'], 404);
        }

        $Cliente->delete();
        return response()->json(['message' => 'Cliente eliminado'], 200);
    }

}
