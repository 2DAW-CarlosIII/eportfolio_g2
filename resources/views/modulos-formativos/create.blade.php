<x-layout titulo="Nuevo módulo formativo">
    <h1 class="mb-6 text-3xl font-bold">Nuevo módulo formativo</h1>

    <form method="POST" action="{{ route('modulos-formativos.store') }}" class="max-w-2xl space-y-4">
        @csrf
        @include('modulos-formativos._form', ['moduloFormativo' => [], 'centroPorDefecto' => config('eportfolio.centro'), 'textoBoton' => 'Añadir módulo formativo'])
    </form>
</x-layout>
