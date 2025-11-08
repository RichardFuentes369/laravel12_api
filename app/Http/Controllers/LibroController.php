<?php

namespace App\Http\Controllers;

use App\Models\Libro;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class LibroController extends Controller
{

    public function get(Request $request){
        $rules = [
            'page' => 'required|integer|min:1', 
            'perPage' => 'required|integer|min:1',
            'orderBy' => 'required|string',
            'sortBy' => 'required|string',  
            'sortOrder' => 'required|in:asc,desc', 
        ];

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Error de validación de parámetros.',
                'errors' => $validator->errors() 
            ], 404); 
        }

        $data_paginada = $this->consultaPaginada('Libro', $request);
        return $data_paginada;
    }

    public function new(Request $request){
        $consulta_existente = Libro::where('name',$request->name)->first();
        if($consulta_existente){
            return response()->json([
                'success' => false,
                'message' => 'Error: El libro '.$request->name.' ya existe en nuestros registros ',
            ], 404); 
        }
        try{
            $newBook = new Libro();
            $newBook['name'] = $request->name;
            $newBook['author'] =  $request->author;
            $newBook['pages'] =  $request->pages;
            $newBook->save();
            return response()->json([
                'success' => true,
                'message' => 'El libro '.$newBook->name.' fue creado exitosamente ',
            ], 200); 
        }catch (\Exception $e){
            return $e;
        }
    }

    public function find(Request $request){
        $consulta_existente = Libro::find($request->idBook);
        if(!$consulta_existente){
            return response()->json([
                'success' => false,
                'message' => 'El libro con id '.$request->idBook.' no existe en nuestros registros ',
            ], 404); 
        }else{
            return response()->json([
                'success' => true,
                'message' => 'El libro '.$consulta_existente->name.' al que le pertenece el id '. $request->idBook .' se encontro con exito',
            ], 200); 
        }
    }

    public function put(Request $request){
        $consulta_existente = Libro::find($request->idBook);
         if(!$consulta_existente){
            return response()->json([
                'success' => false,
                'message' => 'El libro con id '.$request->idBook.' no existe en nuestros registros',
            ], 404); 
        }else{
            try{
                $consulta_existente['name'] = $request->name;
                $consulta_existente['author'] =  $request->author;
                $consulta_existente['pages'] =  $request->pages;
                $consulta_existente->save();
                return response()->json([
                    'success' => true,
                    'message' => 'El libro '.$consulta_existente->name.' fue actualizado exitosamente',
                ], 200); 
            }catch (\Exception $e){
                return $e;
            }
        }
    }

    public function delete(Request $request){
        $consulta_existente = Libro::find($request->idBook);
        if(!$consulta_existente){
            return response()->json([
                'success' => false,
                'message' => 'El libro '.$request->idBook.' no existe en nuestros registros ',
            ], 404); 
        }else{
            $consulta_existente->delete();
            return response()->json([
                'success' => true,
                'message' => 'El libro '.$request->name.' fue eliminado con exito',
            ], 200); 
        }
    }
}
