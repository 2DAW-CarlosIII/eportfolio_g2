@props(['usuario', 'id'])
<x-layout :titulo="$id ? 'Perfil del usuario ' . $id : 'Mi perfil'">
    @if ($usuario)
            <h1 class="text-2xl font-bold mb-4">{{ $usuario->name }}</h1>
            <h2 class="text-xl font-semibold mb-2">Módulos Matriculados:</h2>
            <ul class="grid gap-4 sm:grid-cols-2">
                @forelse ($usuario->modulosMatriculados as $modulo)
                    <li class="text-lg font-semibold">{{ $modulo->nombre }}</li>  
                @empty
                    <li>Todavía no hay Módulos Matriculados.</li>
                @endforelse
            </ul>
    @else
        <p>No hay ningún usuario identificado.</p>
    @endif
</x-layout>
