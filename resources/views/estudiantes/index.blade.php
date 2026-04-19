@extends('layouts.app')
@section('title', 'Estudiantes')

@section('content')


<div class="flex items-end justify-between mb-8">
    <div>
        <p class="text-slate-400 text-xs uppercase tracking-widest mb-1">Módulo</p>
        <h1 class="font-display text-3xl font-700 text-slate-800">Estudiantes</h1>
    </div>
    <a href="{{ route('estudiantes.create') }}"
       class="flex items-center gap-2 bg-slate-900 text-white px-5 py-2.5 rounded-xl text-sm font-500
              hover:bg-slate-700 transition-colors duration-200 shadow-md">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
        </svg>
        Nuevo Estudiante
    </a>
</div>


<div class="grid grid-cols-3 gap-4 mb-8">
    <div class="bg-white rounded-2xl border border-stone-200 px-6 py-5 shadow-sm">
        <p class="text-slate-400 text-xs uppercase tracking-widest mb-1">Total</p>
        <p class="font-display text-3xl font-600 text-slate-800">{{ $estudiantes->count() }}</p>
        <p class="text-slate-400 text-xs mt-1">estudiantes registrados</p>
    </div>
</div>

<div class="bg-white rounded-2xl border border-stone-200 shadow-sm overflow-hidden">
    <table class="w-full text-sm">
        <thead>
            <tr class="border-b border-stone-100">
                <th class="px-6 py-4 text-left text-xs uppercase tracking-widest text-slate-400 font-500">Nombre</th>
                <th class="px-6 py-4 text-left text-xs uppercase tracking-widest text-slate-400 font-500">Correo</th>
                <th class="px-6 py-4 text-left text-xs uppercase tracking-widest text-slate-400 font-500">Carrera</th>
                <th class="px-6 py-4 text-left text-xs uppercase tracking-widest text-slate-400 font-500">Semestre</th>
                <th class="px-6 py-4 text-right text-xs uppercase tracking-widest text-slate-400 font-500">Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse($estudiantes as $estudiante)
            <tr class="border-b border-stone-50 hover:bg-stone-50 transition-colors duration-150">
                <td class="px-6 py-4">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 bg-slate-900 rounded-full flex items-center justify-center flex-shrink-0">
                            <span class="text-white text-xs font-500">
                                {{ strtoupper(substr($estudiante->nombre, 0, 1)) }}
                            </span>
                        </div>
                        <span class="font-500 text-slate-800">{{ $estudiante->nombre }}</span>
                    </div>
                </td>
                <td class="px-6 py-4 text-slate-500">{{ $estudiante->correo }}</td>
                <td class="px-6 py-4">
                    <span class="bg-amber-50 text-amber-800 text-xs px-3 py-1 rounded-full border border-amber-200 font-500">
                        {{ $estudiante->carrera->nombre }}
                    </span>
                </td>
                <td class="px-6 py-4 text-slate-600">{{ $estudiante->semestre }}° semestre</td>
                <td class="px-6 py-4 text-right">
                    <div class="flex items-center justify-end gap-2">
                        <a href="{{ route('estudiantes.edit', $estudiante) }}"
                           class="text-xs border border-slate-200 text-slate-600 px-3 py-1.5 rounded-lg
                                  hover:border-slate-900 hover:text-slate-900 transition-colors duration-150">
                            Editar
                        </a>
                        <form action="{{ route('estudiantes.destroy', $estudiante) }}" method="POST"
                              onsubmit="return confirm('¿Eliminar a {{ $estudiante->nombre }}?')">
                            @csrf @method('DELETE')
                            <button type="submit"
                                    class="text-xs border border-red-100 text-red-400 px-3 py-1.5 rounded-lg
                                           hover:bg-red-50 hover:border-red-300 hover:text-red-600 transition-colors duration-150">
                                Eliminar
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="px-6 py-16 text-center">
                    <div class="flex flex-col items-center gap-2">
                        <svg class="w-10 h-10 text-stone-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                        <p class="text-slate-400 text-sm">No hay estudiantes registrados</p>
                        <a href="{{ route('estudiantes.create') }}" class="text-amber-600 text-sm underline mt-1">Agregar el primero</a>
                    </div>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection