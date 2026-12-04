@props(['messages', 'cicloFormativo', 'id'])
<x-layout :titulo="'Modificar ciclo formativo ' . $id">
    <x-formulario-ciclos-formativos 
        :id="$id"
        :ciclo-formativo="$cicloFormativo"
        :metodo="'PUT'"
        :textoBoton="'Modificar ciclo formativo'" 
        :route="route('ciclos-formativos.update', $id)"
        :titulo="'Editar el ciclo formativo'" 
        :subtitulo="'Cambia los datos que necesites y guarda los cambios.'" />
</x-layout>
