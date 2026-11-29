<x-layout titulo="Módulos formativos">
    <p class="mb-6">
        <a href="{{ route('modulos-formativos.create') }}" class="font-semibold text-blue-700 underline">Añadir módulo formativo</a>
    </p>
    <ul class="grid gap-4 sm:grid-cols-2">
    @forelse ($modulosFormativos as $id => $moduloFormativo)
    <x-tarjeta-modulo-formativo-listado :moduloFormativo="$moduloFormativo" :id="$id" />
    @empty
        <li>Todavía no hay Módulos formativos.</li>
    @endforelse
    </ul>
</x-layout>
