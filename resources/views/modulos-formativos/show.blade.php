<x-layout :titulo="'Vista detalle Modulo Formativo ' . $id">
    @isset($moduloFormativo)
        <ul class="grid gap-4 sm:grid-cols-2">
        <x-tarjeta-modulo-formativo-detalle :moduloFormativo="$moduloFormativo" :codigoCiclo="$codigoCiclo" :id="$id" />
        </ul>
        <dl class="mt-6">
            <dt class="font-semibold">Ciclo formativo</dt>
            <dd>{{ $codigoCiclo }} — {{ $nombreCiclo }}</dd>
            <dt class="mt-2 font-semibold">Docente</dt>
            <dd>{{ $nombreDocente }}</dd>
        </dl>
    @endisset
</x-layout>