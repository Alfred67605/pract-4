@extends('layouts.app')

@section('title', 'Listado de Estudiantes')

@section('content')
<div class="space-y-8">
    
    <!-- Heaeder -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h1 class="text-3xl font-bold bg-clip-text text-transparent bg-gradient-to-r from-primary to-secondary">
                Estudiantes
            </h1>
            <p class="text-slate-400 mt-1">
                Gestión y visualización de matriculados
            </p>
        </div>
        
        {{-- Assuming /crear-estudiante is the route for creation based on routes file --}}
        <a href="/crear-estudiante" class="inline-flex items-center justify-center gap-2 bg-white text-dark hover:bg-slate-200 font-semibold py-3 px-6 rounded-xl transition-all shadow-lg shadow-white/5 disabled:opacity-50 disabled:cursor-not-allowed">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd" d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z" clip-rule="evenodd" />
            </svg>
            Nuevo Estudiante
        </a>
    </div>

    <!-- Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
        @foreach($estudiantes as $e)
            <div class="glass-card p-6 rounded-2xl group hover:-translate-y-1 transition-transform duration-300">
                <div class="flex items-start justify-between">
                    <div class="h-12 w-12 rounded-full bg-gradient-to-br from-indigo-500/20 to-pink-500/20 flex items-center justify-center text-white font-bold text-lg border border-white/5 group-hover:border-primary/50 transition-colors">
                        {{ substr($e->nombre, 0, 1) }}
                    </div>
                    {{-- ID might not exist on the object depending on query, checking safety --}}
                    <span class="text-xs font-mono text-slate-500 bg-black/20 px-2 py-1 rounded">ID: {{ $e->id ?? '#' }}</span>
                </div>
                
                <h3 class="mt-4 text-xl font-semibold text-white group-hover:text-primary transition-colors">
                    {{ $e->nombre }}
                </h3>
                
                <div class="mt-4 flex items-center justify-between text-sm">
                    <div class="flex items-center text-slate-400 gap-1">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                        <span>{{ $e->edad }} años</span>
                    </div>
                </div>
                
                <!-- Action Bar (Optional, assuming no delete logic for now based on file) -->
                <div class="mt-6 pt-4 border-t border-white/5 flex gap-2">
                    <button class="flex-1 py-2 rounded-lg bg-white/5 hover:bg-white/10 text-xs font-medium text-slate-300 transition-colors">
                        Ver Perfil
                    </button>
                </div>
            </div>
        @endforeach
    </div>

    @if(count($estudiantes) == 0)
        <div class="text-center py-20 bg-white/5 rounded-3xl border border-white/5 border-dashed">
            <h3 class="text-xl font-medium text-white">No hay estudiantes registrados</h3>
            <p class="text-slate-500 mt-2 mb-6">Comienza agregando el primero a la base de datos.</p>
            <a href="/crear-estudiante" class="text-primary hover:text-secondary transition-colors font-medium">
                Registrar primer estudiante &rarr;
            </a>
        </div>
    @endif
</div>
@endsection
