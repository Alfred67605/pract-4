@extends('layouts.app')

@section('title', 'Gestión de Cursos')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    
    <!-- Form Section -->
    <div class="lg:col-span-1">
        <div class="glass-card rounded-2xl p-6 sticky top-24">
            <h2 class="text-2xl font-bold bg-clip-text text-transparent bg-gradient-to-r from-primary to-secondary mb-6">
                {{ isset($curso) ? 'Editar Curso' : 'Nuevo Curso' }}
            </h2>
            
            <form action="{{ isset($curso) ? '/cursos/' . $curso->id : '/cursos' }}" method="POST" class="space-y-5">
                @csrf
                @if(isset($curso))
                    @method('PUT')
                @endif
                
                <div>
                    <label class="block text-sm font-medium text-slate-400 mb-2">Nombre</label>
                    <input type="text" name="nombre" value="{{ $curso->nombre ?? '' }}" 
                        class="w-full bg-dark/50 border border-slate-700 rounded-xl px-4 py-3 text-white placeholder-slate-500 focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary transition-all"
                        placeholder="Ej. Laravel Avanzado" required>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-slate-400 mb-2">Descripción</label>
                    <textarea name="descripcion" rows="4" 
                        class="w-full bg-dark/50 border border-slate-700 rounded-xl px-4 py-3 text-white placeholder-slate-500 focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary transition-all"
                        placeholder="Detalles sobre el curso...">{{ $curso->descripcion ?? '' }}</textarea>
                </div>
                
                <div class="flex gap-3 pt-2">
                    <button type="submit" class="flex-1 bg-gradient-to-r from-primary to-secondary hover:opacity-90 text-white font-semibold py-3 px-6 rounded-xl shadow-lg shadow-primary/20 transition-all transform active:scale-95">
                        {{ isset($curso) ? 'Actualizar' : 'Guardar Curso' }}
                    </button>
                    
                    @if(isset($curso))
                        <a href="/cursos" class="px-6 py-3 rounded-xl border border-slate-600 text-slate-300 hover:bg-white/5 hover:text-white transition-all text-center">
                            Cancelar
                        </a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    <!-- List Section -->
    <div class="lg:col-span-2">
        <div class="glass-card rounded-2xl p-6">
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-xl font-semibold text-white">Lista de Cursos</h2>
                <span class="px-3 py-1 rounded-full bg-primary/20 text-primary text-xs font-medium border border-primary/20">
                    {{ count($cursos) }} Cursos
                </span>
            </div>

            <div class="space-y-4">
                @foreach($cursos as $c)
                    <div class="group relative bg-dark/40 hover:bg-white/5 border border-white/5 hover:border-primary/30 rounded-xl p-5 transition-all duration-300">
                        <div class="flex justify-between items-start">
                            <div>
                                <h3 class="text-lg font-medium text-white group-hover:text-primary transition-colors">
                                    {{ $c->nombre }}
                                </h3>
                                <p class="text-slate-400 text-sm mt-1 leading-relaxed">
                                    {{ $c->descripcion }}
                                </p>
                            </div>
                            
                            <div class="flex items-center gap-2 opacity-0 group-hover:opacity-100 transition-opacity absolute top-4 right-4 sm:static sm:opacity-100">
                                <a href="/cursos?editar={{ $c->id }}" class="p-2 text-slate-400 hover:text-primary hover:bg-primary/10 rounded-lg transition-colors" title="Editar">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                    </svg>
                                </a>
                                
                                <form action="/cursos/eliminar/{{ $c->id }}" method="POST" onsubmit="return confirm('¿Estás seguro?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-2 text-slate-400 hover:text-red-500 hover:bg-red-500/10 rounded-lg transition-colors" title="Eliminar">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @endforeach
                
                @if(count($cursos) == 0)
                    <div class="text-center py-12">
                        <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-slate-800 mb-4">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                            </svg>
                        </div>
                        <h3 class="text-lg font-medium text-white">No hay cursos aún</h3>
                        <p class="text-slate-500 mt-2">Empieza creando uno nuevo en el formulario.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
