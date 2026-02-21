<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
// Importamos el modelo de estudiantes: 
use App\Models\Estudiantes; 
// Importa El Validator: 
use Illuminate\Support\Facades\Validator; 

class estudiantesController extends Controller
{
    
    public function index(){
        $estudiantes = Estudiantes::all();
        if ($estudiantes->empty()){
            $data = ['message' => 'No se encontraron estudiantes', 'status' => 200];
            return respose()->json($data, 404);
        }

        $data = ['estudiantes' => $estudiantes, 'status' => 200];
        return response()->json($data, 200);
    }

    public function store(Request $request){

        $validator = Validator::make($request->all(), 
          [
            'Nombre' => 'required', 
            'Correo' => 'required|email', 
            'Telefono' => 'required', 
            'Idioma(s)' => 'required'
          ]);
        
        if ($validator->fails()){

           $data = ['message' => 'Error en la validación de datos', 
             'errors' => $validator->errors(), 
             'status' => 400
            ];

            return response()->json($data, 400);
        }

        $estudiantes = Estudiantes::create([
            'Nombre' => $request->Nombre, 
            'Correo' => $request->Correo, 
            'Telefono' => $request->Telefono, 
            'Idioma(s)' => $request->Idioma
        ]);

        if (!$estudiantes){
            $data = ['message' => 'Error al crear estudiante', 'status' => 500];
            return response()->json($data, 500); 
        } 

        $data = ['Estudiante' => $estudiantes, 'status' => 201];
        return response()->json($data, 201);
    }

    public function show($id){
        $estudiantes = Estudiantes::find($id);

        if (!$estudiantes){
            $data = ['message' => 'Estudiante no encontrado', 'status' => 404]; 
            return response()-json($data, 404);
        } 

        $data = ['Estudiante' => '$estudiantes', 'status' => 200];
        return response()->json($data, 200);
    } 

    public function destroy($id){
        $estudiante = Estudiantes::find($id); 

        if (!$estudiantes){
            $data = ['message' => 'Estudiante no encontrado', 'status' => 404];
            return response()->json($data, 404);
        }

        $estudiante->delete();
        $data = ['message' => 'Estudiante eliminado', 'status' => 200];
        return respose()-json($data, 200);
    } 

    public function update(Request $request, $id){
        $estudiante = Estudiantes::find($id); 

        if (!$estudiante){
            $data = ['message' => 'Estudiante no encontrado', 'status' => 404];
            return response()->json($data, 404);
        }

        $validator = Validator::make($request->all(), [
            'Nombre' => 'required|max:255', 
            'Correo' => 'required|email|unique:estudiante', 
            'Telefono' => 'required|digits:10', 
            'Idioma(s)' => 'required|in: Español, Portugués, Italiano, Francés'
        ]);

        if ($validator->fails()){
            $data = ['message' => 'Error en la validación de datos', 
              'errors' => $validator->errors(), 
              'status' => 400
            ];
            return response()->json($data, 400);
        }

        $estudiante->Nombre = $request->Nombre;
        $estudiante->Correo = $request->Correo;
        $estudiante->Telefono = $request->Telefono;
        $estudiante->Idioma = $request->Idioma;
        $estudiante->save();

        $data = ['message' => 'Estudiante actualizado correctamente', 'status' => 200];
        return response()->json($data, 200);
    }

    public function partialUpdate(Request $request, $id){
        $estudiante = Estudiantes::find($id); 

        if (!$estudiante){
            $data = ['message' => 'Estudiante no encontrado', 'status' => 404];
            return response()->json($data, 404);
        }

        $validator = Validator::make($request->all(), [
            'Nombre' => 'max:255', 
            'Correo' => 'email|unique:estudiante', 
            'Telefono' => 'digits:10', 
            'Idioma(s)' => 'in: Español, Portugués, Italiano, Francés'
        ]);

        if ($validator->fails()){
            $data = ['message' => 'Error en la validación de datos', 
              'errors' => $validator->errors(), 
              'status' => 400
            ];
            return response()->json($data, 400);
        }

        if ($request->has('Nombre')){
            $estudiante->Nombre = $request->Nombre;
        }
        if ($request->has('Correo')){
            $estudiante->Correo = $request->Correo;
        }
        if ($request->has('Telefono')){
            $estudiante->Telefono = $request->Telefono;
        }
        if ($request->has('Idioma(s)')){
            $estudiante->Idioma = $request->Idioma;
        }

        $estudiante->save();

        $data = ['message' => 'Estudiante actualizado correctamente',
        'Estudiante' => $estudiante, 'status' => 200]; 
        
        return response()->json($data, 200);
    }
}
