<?php

namespace App\Http\Controllers;

use App\Models\Carrera;
use Illuminate\Http\Request;

class CarreraController extends Controller
{
    // Aqui esta la lista de todas las carreras, simplemente obtengo todas las carreras de la base de datos y las paso a la vista para que se muestren en una tabla.
    public function index()
    {
        $carreras = Carrera::all();
        return view('carreras.index', compact('carreras'));
    }

    // aqui muestro el formulario para crear una nueva carrera, simplemente retorno la vista correspondiente.
    public function create()
    {
        return view('carreras.create');
    }

    // Aqui guardo la nueva carrera, validando que el nombre sea obligatorio, no exceda los 100 caracteres y sea único en la tabla de carreras. La descripción es opcional pero no puede exceder los 255 caracteres. Si la validación falla, se mostrarán los mensajes de error personalizados.
    public function store(Request $request)
    {
        // aqui valido los datos ingresados por el usuario, asegurándome de que el nombre de la carrera sea obligatorio, no exceda los 100 caracteres y sea único en la tabla de carreras. La descripción es opcional pero no puede exceder los 255 caracteres. Si la validación falla, se mostrarán los mensajes de error personalizados.
        $request->validate([
            'nombre'      => 'required|string|max:100|unique:carreras,nombre',
            'descripcion' => 'nullable|string|max:255',
        ], [
            'nombre.required' => 'El nombre de la carrera es obligatorio.',
            'nombre.unique'   => 'Ya existe una carrera con ese nombre.',
        ]);

        Carrera::create($request->only('nombre', 'descripcion'));

        return redirect()->route('carreras.index')
                         ->with('success', 'Carrera registrada correctamente.');
    }

    // con este muestro el formulario para editar la carrera, pasando la carrera a editar a la vista para que se muestren los datos actuales en el formulario.
    public function edit(Carrera $carrera)
    {
        return view('carreras.edit', compact('carrera'));
    }

    // Aqui actualizo la carrera, validando que el nombre sea único pero permitiendo que el mismo nombre se mantenga si no se cambia. Para eso uso la regla 'unique' con el ID de la carrera actual para excluirla de la validación de unicidad.
    public function update(Request $request, Carrera $carrera)
    {
        $request->validate([
            'nombre'      => 'required|string|max:100|unique:carreras,nombre,' . $carrera->id,
            'descripcion' => 'nullable|string|max:255',
        ], [
            'nombre.required' => 'El nombre de la carrera es obligatorio.',
            'nombre.unique'   => 'Ya existe una carrera con ese nombre.',
        ]);

        $carrera->update($request->only('nombre', 'descripcion'));

        return redirect()->route('carreras.index')
                         ->with('success', 'Carrera actualizada correctamente.');
    }

    // Aqui elimino la carrera, pero antes verifico si tiene estudiantes asociados para evitar eliminar una carrera que aún tiene estudiantes asignados. Si tiene estudiantes, redirijo con un mensaje de error. Si no tiene estudiantes, procedo a eliminarla y redirijo con un mensaje de éxito.
    public function destroy(Carrera $carrera)
    {
        // Verificar si tiene estudiantes asociados antes de eliminar
        if ($carrera->estudiantes()->count() > 0) {
            return redirect()->route('carreras.index')
                             ->with('error', 'No se puede eliminar: la carrera tiene estudiantes asignados.');
        }

        $carrera->delete();

        return redirect()->route('carreras.index')
                         ->with('success', 'Carrera eliminada correctamente.');
    }
}