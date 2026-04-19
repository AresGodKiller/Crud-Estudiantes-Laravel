@extends('layouts.app')
@section('title', 'Editar Estudiante')

@section('content')

<div class="mb-8">
    <a href="{{ route('estudiantes.index') }}"
       class="flex items-center gap-1 text-slate-400 text-xs hover:text-slate-700 transition-colors duration-150 mb-3">
        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
        </svg>
        Volver a Estudiantes
    </a>
    <p class="text-slate-400 text-xs uppercase tracking-widest mb-1">Modificar</p>
    <h1 class="font-display text-3xl font-700 text-slate-800">Editar Estudiante</h1>
</div>

<div class="max-w-xl mb-5">
    <div class="flex items-center gap-4 bg-slate-900 text-white px-6 py-4 rounded-2xl">
        <div class="w-10 h-10 bg-amber-400 rounded-full flex items-center justify-center flex-shrink-0">
            <span class="text-slate-900 text-sm font-700">
                {{ strtoupper(substr($estudiante->nombre, 0, 1)) }}
            </span>
        </div>
        <div>
            <p class="font-500 text-sm">{{ $estudiante->nombre }}</p>
            <p class="text-slate-400 text-xs">Editando registro #{{ $estudiante->id }}</p>
        </div>
    </div>
</div>

<div class="max-w-xl bg-white rounded-2xl border border-stone-200 shadow-sm p-8">
    <form action="{{ route('estudiantes.update', $estudiante) }}" method="POST" class="space-y-6">
        @csrf @method('PUT')

        <div>
            <label class="block text-xs uppercase tracking-widest text-slate-400 font-500 mb-2">
                Nombre completo <span class="text-red-400">*</span>
            </label>
            <input type="text" name="nombre" value="{{ old('nombre', $estudiante->nombre) }}"
                   class="w-full bg-stone-50 border rounded-xl px-4 py-3 text-sm text-slate-800 placeholder-slate-300
                          focus:outline-none focus:ring-2 focus:ring-slate-900 focus:bg-white transition-all duration-200
                          @error('nombre') border-red-300 bg-red-50 @else border-stone-200 @enderror">
            @error('nombre')
                <p class="text-red-400 text-xs mt-1.5 flex items-center gap-1">
                    <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z"/>
                    </svg>
                    {{ $message }}
                </p>
            @enderror
        </div>

        <div>
            <label class="block text-xs uppercase tracking-widest text-slate-400 font-500 mb-2">
                Correo electrónico <span class="text-red-400">*</span>
            </label>
            <input type="email" name="correo" value="{{ old('correo', $estudiante->correo) }}"
                   class="w-full bg-stone-50 border rounded-xl px-4 py-3 text-sm text-slate-800 placeholder-slate-300
                          focus:outline-none focus:ring-2 focus:ring-slate-900 focus:bg-white transition-all duration-200
                          @error('correo') border-red-300 bg-red-50 @else border-stone-200 @enderror">
            @error('correo')
                <p class="text-red-400 text-xs mt-1.5 flex items-center gap-1">
                    <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z"/>
                    </svg>
                    {{ $message }}
                </p>
            @enderror
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-xs uppercase tracking-widest text-slate-400 font-500 mb-2">
                    Carrera <span class="text-red-400">*</span>
                </label>
                <select name="carrera_id"
                        class="w-full bg-stone-50 border border-stone-200 rounded-xl px-4 py-3 text-sm text-slate-800
                               focus:outline-none focus:ring-2 focus:ring-slate-900 focus:bg-white transition-all duration-200">
                    <option value="">Seleccionar...</option>
                    @foreach($carreras as $carrera)
                        <option value="{{ $carrera->id }}"
                            {{ old('carrera_id', $estudiante->carrera_id) == $carrera->id ? 'selected' : '' }}>
                            {{ $carrera->nombre }}
                        </option>
                    @endforeach
                </select>
                @error('carrera_id')
                    <p class="text-red-400 text-xs mt-1.5">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-xs uppercase tracking-widest text-slate-400 font-500 mb-2">
                    Semestre <span class="text-red-400">*</span>
                </label>
                <select name="semestre"
                        class="w-full bg-stone-50 border border-stone-200 rounded-xl px-4 py-3 text-sm text-slate-800
                               focus:outline-none focus:ring-2 focus:ring-slate-900 focus:bg-white transition-all duration-200">
                    @for($i = 1; $i <= 12; $i++)
                        <option value="{{ $i }}"
                            {{ old('semestre', $estudiante->semestre) == $i ? 'selected' : '' }}>
                            {{ $i }}° semestre
                        </option>
                    @endfor
                </select>
            </div>
        </div>

        <div class="border-t border-stone-100 pt-6 flex gap-3">
            <button type="submit"
                    class="bg-amber-400 text-slate-900 px-6 py-2.5 rounded-xl text-sm font-500
                           hover:bg-amber-300 transition-colors duration-200 shadow-md">
                Actualizar Datos
            </button>
            <a href="{{ route('estudiantes.index') }}"
               class="border border-stone-200 text-slate-500 px-6 py-2.5 rounded-xl text-sm
                      hover:bg-stone-50 hover:text-slate-700 transition-colors duration-200">
                Cancelar
            </a>
        </div>
    </form>
</div>
@endsection