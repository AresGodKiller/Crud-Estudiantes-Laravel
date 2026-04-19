<?php

namespace App\Http\Controllers;

use App\Models\Estudiante;
use App\Models\Carrera;
use Illuminate\Http\Request;

class EstudianteController extends Controller
{
    // Aqui muestro la lista de todos los estudiantes, pero usando eager loading para cargar también la información de la carrera a la que pertenecen y evitar el problema N+1. Luego paso los estudiantes a la vista para que se muestren en una tabla.
    public function index()
    {
        // este esta para evitar el problema N+1 al cargar la carrera de cada estudiante, usando eager loading con el método 'with' para cargar la relación 'carrera' junto con los estudiantes en una sola consulta.
        $estudiantes = Estudiante::with('carrera')->get();
        return view('estudiantes.index', compact('estudiantes'));
    }

    // Con este muestro el formulario para crear un nuevo estudiante, pero también necesito cargar la lista de carreras para mostrarla en un select y que el usuario pueda asignar una carrera al estudiante. Por eso obtengo todas las carreras y las paso a la vista junto con el formulario.
    public function create()
    {
        $carreras = Carrera::all();
        return view('estudiantes.create', compact('carreras'));
    }

    // este es para guardar el nuevo estudiante, validando que el nombre sea obligatorio, el correo sea obligatorio, tenga un formato de correo válido y sea único en la tabla de estudiantes. También valido que se seleccione una carrera válida y que el semestre sea un número entero entre 1 y 12. Si la validación falla, se mostrarán los mensajes de error personalizados.
    public function store(Request $request)
    {
        $request->validate([
            'nombre'     => 'required|string|max:100',
            'correo'     => 'required|email|unique:estudiantes,correo',
            'carrera_id' => 'required|exists:carreras,id',
            'semestre'   => 'required|integer|min:1|max:12',
        ], [
            'nombre.required'     => 'El nombre es obligatorio.',
            'correo.required'     => 'El correo es obligatorio.',
            'correo.email'        => 'El correo no tiene un formato válido.',
            'correo.unique'       => 'Este correo ya está registrado.',
            'carrera_id.required' => 'Debes seleccionar una carrera.',
            'carrera_id.exists'   => 'La carrera seleccionada no existe.',
            'semestre.required'   => 'El semestre es obligatorio.',
            'semestre.min'        => 'El semestre mínimo es 1.',
            'semestre.max'        => 'El semestre máximo es 12.',
        ]);

        Estudiante::create($request->only('nombre', 'correo', 'carrera_id', 'semestre'));

        return redirect()->route('estudiantes.index')
                         ->with('success', 'Estudiante registrado correctamente.');
    }

    // muestro todos los datos del estudiante a editar, pero también necesito cargar la lista de carreras para mostrarla en un select y que el usuario pueda cambiar la carrera asignada al estudiante. Por eso obtengo todas las carreras y las paso a la vista junto con el estudiante a editar.
    public function edit(Estudiante $estudiante)
    {
        $carreras = Carrera::all();
        return view('estudiantes.edit', compact('estudiante', 'carreras'));
    }

    // aqui hago la accion de actualizar el estudiante, validando que el nombre sea obligatorio, el correo sea obligatorio, tenga un formato de correo válido y sea único en la tabla de estudiantes pero permitiendo que el mismo correo se mantenga si no se cambia. Para eso uso la regla 'unique' con el ID del estudiante actual para excluirlo de la validación de unicidad. También valido que se seleccione una carrera válida y que el semestre sea un número entero entre 1 y 12. Si la validación falla, se mostrarán los mensajes de error personalizados.
    public function update(Request $request, Estudiante $estudiante)
    {
        $request->validate([
            'nombre'     => 'required|string|max:100',
            'correo'     => 'required|email|unique:estudiantes,correo,' . $estudiante->id,
            'carrera_id' => 'required|exists:carreras,id',
            'semestre'   => 'required|integer|min:1|max:12',
        ], [
            'nombre.required'     => 'El nombre es obligatorio.',
            'correo.required'     => 'El correo es obligatorio.',
            'correo.email'        => 'El correo no tiene un formato válido.',
            'correo.unique'       => 'Este correo ya está registrado.',
            'carrera_id.required' => 'Debes seleccionar una carrera.',
            'semestre.required'   => 'El semestre es obligatorio.',
        ]);

        $estudiante->update($request->only('nombre', 'correo', 'carrera_id', 'semestre'));

        return redirect()->route('estudiantes.index')
                         ->with('success', 'Estudiante actualizado correctamente.');
    }

    // esta es la accion para eliminar el estudiante, simplemente llamo al método delete del modelo para eliminarlo de la base de datos y luego redirijo a la lista de estudiantes con un mensaje de éxito.
    public function destroy(Estudiante $estudiante)
    {
        $estudiante->delete();

        return redirect()->route('estudiantes.index')
                         ->with('success', 'Estudiante eliminado correctamente.');
    }
}