@props(['messages', 'cicloFormativo', 'id'])
<x-layout :titulo="'Modificar ciclo formativo ' . $id">
    <x-formulario-ciclos-formativos 
        :id="$id"
        :ciclo-formativo="$cicloFormativo"
        {{-- Le pasamos la familia para usar su código, igual que en show --}}
        :familia-profesional="$cicloFormativo->familia"
        :metodo="'PUT'"
        :textoBoton="'Modificar ciclo formativo'" 
        :route="route('ciclos-formativos.update', $id)"
        :titulo="'Editar el ciclo formativo'" 
        :subtitulo="'Cambia los datos que necesites y guarda los cambios.'" />
</x-layout>
