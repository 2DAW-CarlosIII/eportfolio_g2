<x-layout :titulo="$id ? 'Perfil del usuario ' . $id : 'Mi perfil'">
    @if ($usuario)
        <h2>{{ $usuario->name }}</h2>

        <h3>Módulos matriculados</h3>
        @if ($usuario->modulosMatriculados->isEmpty())
            <p>No está matriculado en ningún módulo.</p>
        @else
            <ul>
                @foreach ($usuario->modulosMatriculados as $modulo)
                    <li>{{ $modulo->nombre }}</li>
                @endforeach
            </ul>
        @endif
    @else
        <p>No hay ningún usuario identificado.</p>
    @endif
</x-layout>
