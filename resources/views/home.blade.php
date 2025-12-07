@extends('layouts.app')

@section('title', 'Inicio')

@section('content')
<div class="text-center py-20 animate-fade-in-up">
    <h1 class="text-5xl md:text-7xl font-bold mb-6 tracking-tight">
        <span class="bg-clip-text text-transparent bg-gradient-to-r from-primary via-purple-500 to-secondary animate-gradient-x">
            Bienvenido al Lab
        </span>
    </h1>
    <p class="text-xl text-slate-400 max-w-2xl mx-auto mb-12 leading-relaxed">
        Una plataforma moderna para la gestión de estudiantes y cursos, construida con Laravel y diseñada con pasión.
    </p>
    
    <div class="flex flex-col sm:flex-row justify-center gap-4">
        <a href="/cursos" class="group relative px-8 py-4 bg-primary text-white font-bold rounded-full shadow-lg shadow-primary/30 hover:shadow-primary/50 transition-all hover:-translate-y-1">
            <span class="relative z-10">Gestionar Cursos</span>
            <div class="absolute inset-0 h-full w-full rounded-full bg-gradient-to-r from-primary to-secondary opacity-0 group-hover:opacity-100 transition-opacity"></div>
        </a>
        <a href="/vista-estudiantes" class="px-8 py-4 bg-white/5 text-white font-semibold rounded-full border border-white/10 hover:bg-white/10 hover:border-white/20 transition-all hover:-translate-y-1">
            Ver Estudiantes
        </a>
    </div>

    <!-- Stats Grid (Mockup created with CSS grid) -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-24 text-left">
        <div class="glass-card p-8 rounded-3xl relative overflow-hidden group">
            <div class="absolute top-0 right-0 p-4 opacity-10 group-hover:opacity-20 transition-opacity">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-24 w-24" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                </svg>
            </div>
            <div class="text-5xl font-bold text-white mb-2">120+</div>
            <div class="text-slate-400 font-medium">Estudiantes Activos</div>
        </div>
        <div class="glass-card p-8 rounded-3xl relative overflow-hidden group">
             <div class="absolute top-0 right-0 p-4 opacity-10 group-hover:opacity-20 transition-opacity">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-24 w-24" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                </svg>
            </div>
            <div class="text-5xl font-bold text-white mb-2">15</div>
            <div class="text-slate-400 font-medium">Cursos Disponibles</div>
        </div>
        <div class="glass-card p-8 rounded-3xl relative overflow-hidden group">
             <div class="absolute top-0 right-0 p-4 opacity-10 group-hover:opacity-20 transition-opacity">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-24 w-24" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
            <div class="text-5xl font-bold text-white mb-2">98%</div>
            <div class="text-slate-400 font-medium">Satisfacción</div>
        </div>
    </div>
</div>

<style>
    @keyframes fade-in-up {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    .animate-fade-in-up {
        animation: fade-in-up 0.8s ease-out forwards;
    }
</style>
@endsection
