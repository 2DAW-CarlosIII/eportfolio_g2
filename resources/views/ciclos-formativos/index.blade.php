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

    <h2 class="text-2xl font-semibold">Hay {{ count($ciclosFormativos) }} ciclos formativos</h2>
    
    <!-- Botones para filtrar por grado, ponemos la ruta y al lado los parámetros que queremos pasarle -->
    <div class="flex gap-3 pt-2">
        <x-bookme.boton :href="route('ciclos-formativos.index')">
            Todos
        </x-bookme.boton>
        <x-bookme.boton :href="route('ciclos-formativos.index', ['grado' => 'basico'])">
            Grado Básico
        </x-bookme.boton>
        <x-bookme.boton :href="route('ciclos-formativos.index', ['grado' => 'medio'])">
            Grado Medio
        </x-bookme.boton>
        <x-bookme.boton :href="route('ciclos-formativos.index', ['grado' => 'superior'])">
            Grado Superior
        </x-bookme.boton>
    </div>

    <ul class="grid gap-4 sm:grid-cols-2">
        @forelse ($ciclosFormativos as $id => $cicloFormativo)
            <x-tarjeta-ciclo-formativo-listado :cicloFormativo="$cicloFormativo" :id="$cicloFormativo->id" />
        @empty
            <li>Todavía no hay Ciclos Formativos.</li>
        @endforelse
    </ul>
</x-layout>
