<x-layout titulo="Módulos formativos">
    <p>¿Quieres añadir un nuevo módulo formativo?</p>
    <div class="flex gap-3 pt-2">
        <x-bookme.boton primario :href="route('modulos-formativos.create')">
            Añadir un nuevo módulo formativo
        </x-bookme.boton>
    </div>

    <ul class="grid gap-4 sm:grid-cols-2">
    @forelse ($modulosFormativos as $id => $moduloFormativo)
    <x-tarjeta-modulo-formativo-listado :moduloFormativo="$moduloFormativo" :id="$id" />
    @empty
        <li>Todavía no hay Módulos formativos.</li>
    @endforelse
    </ul>
</x-layout>
