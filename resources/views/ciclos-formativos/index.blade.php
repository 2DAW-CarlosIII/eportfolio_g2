@props(['ciclosFormativos'])
<x-layout titulo="Ciclos formativos">
    @auth
        <p>¿Quieres añadir un nuevo ciclo formativo?</p>
        <div class="flex gap-3 pt-2">
            <x-bookme.boton primario :href="route('ciclos-formativos.create')">
                Añadir un nuevo ciclo formativo
            </x-bookme.boton>
        </div>
    @endauth

    <ul class="grid gap-4 sm:grid-cols-2">
        @forelse ($ciclosFormativos as $id => $cicloFormativo)
            <x-tarjeta-ciclo-formativo-listado :cicloFormativo="$cicloFormativo" :id="$cicloFormativo->id" />
        @empty
            <li>Todavía no hay Ciclos Formativos.</li>
        @endforelse
    </ul>
</x-layout>
