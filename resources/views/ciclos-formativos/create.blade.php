@props(['messages'])
<x-layout titulo="Nuevo ciclo formativo">
    <x-formulario-ciclos-formativos 
        :route="route('ciclos-formativos.store')" 
        :metodo="'POST'" 
        :textoBoton="'Añadir ciclo formativo'" 
        :titulo="'Datos del ciclo formativo'" 
        :subtitulo="'Rellena los campos para crear un nuevo ciclo formativo.'" />
</x-layout>
