
<x-layout titulo="Modificar módulo formativo">
    <h1 class="mb-6 text-3xl font-bold">Modificar módulo formativo {{ $id }}</h1>

    <form method="POST" action="{{ route('modulos-formativos.update', $id) }}" class="max-w-2xl space-y-4">
        @csrf
        @method('PUT')
        @include('components.form', ['moduloFormativo' => $moduloFormativo, 'centroPorDefecto' => null, 'textoBoton' => 'Modificar módulo formativo'])
    </form>
</x-layout>
