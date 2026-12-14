<x-layout :id="$id">
    <x-formulario-modulos-formativos 
        :id="$id" 
        :moduloFormativo="$moduloFormativo" :codigoCiclo="$codigoCiclo" 
        :metodo="'PUT'" 
        :textoBoton="'Modificar módulo formativo'"
        :route="route('modulos-formativos.update', $id)"
        :titulo="'Modificar módulo formativo ' . $id"
        :subtitulo="'Cambia los datos que necesites y guarda los cambios.'"
    />
</x-layout>