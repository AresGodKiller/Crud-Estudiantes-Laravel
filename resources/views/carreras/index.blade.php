@extends('layouts.app')
@section('title', 'Carreras')

@section('content')


<div class="flex items-end justify-between mb-8">
    <div>
        <p class="text-slate-400 text-xs uppercase tracking-widest mb-1">Catálogo</p>
        <h1 class="font-display text-3xl font-700 text-slate-800">Carreras</h1>
    </div>
    <a href="{{ route('carreras.create') }}"
       class="flex items-center gap-2 bg-slate-900 text-white px-5 py-2.5 rounded-xl text-sm font-500
              hover:bg-slate-700 transition-colors duration-200 shadow-md">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
        </svg>
        Nueva Carrera
    </a>
</div>


<div class="grid grid-cols-2 gap-4">
    @forelse($carreras as $carrera)
    <div class="bg-white rounded-2xl border border-stone-200 shadow-sm p-6 flex flex-col gap-4 hover:shadow-md transition-shadow duration-200">
        
        <div class="flex items-start gap-4">
            <div class="w-10 h-10 bg-slate-900 rounded-xl flex items-center justify-center flex-shrink-0">
                <svg class="w-5 h-5 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                </svg>
            </div>
            <div class="flex-1 min-w-0">
                <h3 class="font-display font-600 text-slate-800 text-base leading-tight">{{ $carrera->nombre }}</h3>
                <p class="text-slate-400 text-xs mt-1 truncate">{{ $carrera->descripcion ?? 'Sin descripción' }}</p>
            </div>
        </div>

    
        <div class="flex items-center justify-between pt-3 border-t border-stone-100">
            <span class="text-xs text-slate-400">
                <span class="font-500 text-slate-700">{{ $carrera->estudiantes()->count() }}</span>
                estudiante(s)
            </span>
            <div class="flex items-center gap-2">
                <a href="{{ route('carreras.edit', $carrera) }}"
                   class="text-xs border border-stone-200 text-slate-600 px-3 py-1.5 rounded-lg
                          hover:border-slate-900 hover:text-slate-900 transition-colors duration-150">
                    Editar
                </a>
                <form action="{{ route('carreras.destroy', $carrera) }}" method="POST"
                      onsubmit="return confirm('¿Eliminar la carrera {{ $carrera->nombre }}?')">
                    @csrf @method('DELETE')
                    <button type="submit"
                            class="text-xs border border-red-100 text-red-400 px-3 py-1.5 rounded-lg
                                   hover:bg-red-50 hover:border-red-300 hover:text-red-600 transition-colors duration-150">
                        Eliminar
                    </button>
                </form>
            </div>
        </div>
    </div>
    @empty
    <div class="col-span-2 bg-white rounded-2xl border border-stone-200 py-16 flex flex-col items-center gap-2">
        <svg class="w-10 h-10 text-stone-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
        </svg>
        <p class="text-slate-400 text-sm">No hay carreras registradas</p>
        <a href="{{ route('carreras.create') }}" class="text-amber-600 text-sm underline mt-1">Agregar la primera</a>
    </div>
    @endforelse
</div>
@endsection