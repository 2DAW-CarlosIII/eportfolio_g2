@props(['messages', 'cicloFormativo', 'id'])
<x-layout :titulo="'Modificar ciclo formativo ' . $id">
    <x-formulario-ciclos-formativos-edit :id="$id" :ciclo-formativo="$cicloFormativo"/>
</x-layout>
