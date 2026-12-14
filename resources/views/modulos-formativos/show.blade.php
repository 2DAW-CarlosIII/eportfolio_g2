<x-layout :titulo="'Vista detalle Modulo Formativo ' . $id">
    @isset($moduloFormativo)
        <ul class="grid gap-4 sm:grid-cols-2">
        <x-tarjeta-modulo-formativo-detalle :moduloFormativo="$moduloFormativo" :codigoCiclo="$codigoCiclo" :id="$id" />
        </ul>
    @endisset
</x-layout>