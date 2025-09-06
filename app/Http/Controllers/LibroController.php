<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Libro;

use Carbon\Carbon;

class LibroController extends Controller
{
    public function index()
    {
        $datosLibro = Libro::all();
        return response()->json($datosLibro);
    }
    public function guardar(Request $request)
{
    $datosLibro = new Libro();

    if ($request->hasFile('imagen')) {
        $nombreArchivoOriginal = $request->file('imagen')->getClientOriginalName();
        $nuevoNombre = Carbon::now()->timestamp . '_' . $nombreArchivoOriginal;

        $carpetaDestino = './upload/';
        $request->file('imagen')->move($carpetaDestino, $nuevoNombre);

        // Primero asignar todos los campos
        $datosLibro->titulo = $request->titulo;
        $datosLibro->imagen = ltrim($carpetaDestino, '.') . $nuevoNombre;

        // Luego guardar en la base de datos
        $datosLibro->save();

        // Retornar una respuesta con el libro guardado
        return response()->json($datosLibro);
    }

    // En caso de que no se haya subido imagen
    return response()->json(['error' => 'No se subió ninguna imagen'], 400);
}

    public function ver($id)
    {
        $datosLibro = new Libro();
        $datosEncontrados = $datosLibro->find($id);
        return response()->json($datosEncontrados);
    }

    public function eliminar($id)
    {
        $datosLibro = Libro::find($id);

        if ($datosLibro) {
            $rutaArchivo = base_path('public') . $datosLibro->imagen;
            if (file_exists($rutaArchivo)) {
                unlink($rutaArchivo);
            }
            $datosLibro->delete();
        }

        return response()->json('Regsitro Borrado');
    }

    public function actualizar(Request $request, $id)
    {
        $datosLibro = Libro::find($id);

         if ($request->hasFile('imagen')) {
            $nombreArchivoOriginal = $request->file('imagen')->getClientOriginalName();
            $nuevoNombre = Carbon::now()->timestamp . '_' . $nombreArchivoOriginal;

            $carpetaDestino = './upload/';
            $request->file('imagen')->move($carpetaDestino, $nuevoNombre);



            $datosLibro->imagen = ltrim($carpetaDestino, '.') . $nuevoNombre;

            $datosLibro->save();
        }

        if ($request->input('titulo')) {
            $datosLibro->titulo = $request->input('titulo');
        }

        $datosLibro->save();

        return response()->json("Datos actualizados ");
    }
}
