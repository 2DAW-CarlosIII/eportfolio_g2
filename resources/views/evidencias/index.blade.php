
<x-layout titulo="Listado de evidencias">
    <p>Aquí aparecerá el listado de evidencias.</p>
    <p>{{ $evidencias->count() }} evidencias</p>
    <x-boton-filtros />
    @forelse ($evidencias as $evidencia)
        
        <x-tarjeta-evidencia-listado :id="$evidencia->id" :evidencia="$evidencia" />
    @empty
        <p>No hay evidencias disponibles.</p>
    @endforelse
    @auth
        <x-bookme.boton :href="route('evidencias.create')" primario>
            Crear nueva evidencia
        </x-bookme.boton>
    @endauth
</x-layout>
